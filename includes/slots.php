<?php
require_once __DIR__.'/site.php';

function clinicNow(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone(CLINIC_TIMEZONE));
}

function validDay($date): bool
{
    if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) return false;
    [$year, $month, $day] = explode('-', $date);
    return checkdate((int)$month, (int)$day, (int)$year) && $date >= clinicNow()->format('Y-m-d');
}

function availability(mysqli $conn, string $date, bool $reserve = false): array
{
    $now = clinicNow();
    $day = new DateTimeImmutable($date, $now->getTimezone());
    $response = ['isHoliday'=>false, 'type'=>'', 'reason'=>'', 'slots'=>[]];
    $stmt = $conn->prepare('SELECT holiday_type, reason FROM holidays WHERE holiday_date=?'.($reserve ? ' FOR UPDATE' : ''));
    $stmt->bind_param('s', $date);
    $stmt->execute();
    $closed = [];
    foreach ($stmt->get_result() as $row) {
        $closed[$row['holiday_type']] = true;
        $response['isHoliday'] = true;
        $response['type'] = $row['holiday_type'];
        $response['reason'] = (string)$row['reason'];
    }
    $close = CLINIC_CLOSE[$day->format('N')];
    if (isset($closed['fullday']) || (isset($closed['morning']) && ($close <= 14 || isset($closed['afternoon'])))) {
        $response['type'] = 'fullday';
        return $response;
    }
    $stmt = $conn->prepare('SELECT time_slot, COUNT(*) AS total FROM appointments WHERE appointment_date=? GROUP BY time_slot');
    $stmt->bind_param('s', $date);
    $stmt->execute();
    $counts = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'total', 'time_slot');
    for ($hour = 9; $hour < $close; $hour++) {
        if (isset($closed[$hour < 14 ? 'morning' : 'afternoon'])) continue;
        $start = $day->setTime($hour, 0);
        if ($start <= $now) continue;
        $time = $start->format($hour === 9 ? 'g:i A' : 'h:i A').' - '.$start->modify('+1 hour')->format('h:i A');
        $response['slots'][] = ['time'=>$time, 'available'=>max(0, 3 - ($counts[$time] ?? 0))];
    }
    return $response;
}

// Serialize requests for a clinic day, including the first reservation for an empty slot.
function reserveAppointment(mysqli $conn, array $data): bool
{
    $date = $data['appointment_date'];
    $lock = 'apple-appointments-'.$date;
    $stmt = $conn->prepare('SELECT GET_LOCK(?, 5)');
    $stmt->bind_param('s', $lock);
    $stmt->execute();
    if ((int)$stmt->get_result()->fetch_row()[0] !== 1) throw new RuntimeException('Schedule busy');
    try {
        $conn->begin_transaction();
        $slots = array_column(availability($conn, $date, true)['slots'], 'available', 'time');
        $slot = $data['time_slot'];
        if (empty($slots[$slot])) {
            $conn->rollback();
            return false;
        }
        $stmt = $conn->prepare('SELECT phone, email FROM appointments WHERE appointment_date=? AND time_slot=?');
        $stmt->bind_param('ss', $date, $slot);
        $stmt->execute();
        foreach ($stmt->get_result() as $existing) {
            if (strcasecmp($existing['email'], $data['email']) === 0 &&
                substr(preg_replace('/\D/', '', $existing['phone']), -10) === substr(preg_replace('/\D/', '', $data['phone']), -10)) {
                $conn->rollback();
                return false;
            }
        }
        $stmt = $conn->prepare('INSERT INTO appointments (name,email,phone,appointment_date,time_slot,message) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param('ssssss', $data['name'], $data['email'], $data['phone'], $date, $slot, $data['message']);
        $stmt->execute();
        $conn->commit();
        return true;
    } catch (Throwable $error) {
        $conn->rollback();
        throw $error;
    } finally {
        $release = $conn->prepare('SELECT RELEASE_LOCK(?)');
        $release->bind_param('s', $lock);
        $release->execute();
        $release->close();
    }
}
