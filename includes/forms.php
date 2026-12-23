<?php
require_once __DIR__.'/site.php';

session_start();
header('Cache-Control: private, no-store');

function formFields(string $type): void
{
    $token = bin2hex(random_bytes(24));
    $_SESSION['forms'][$type] = array_slice($_SESSION['forms'][$type] ?? [], -9, null, true);
    $_SESSION['forms'][$type][$token] = time();
    echo '<input type="hidden" name="request_token" value="'.$token.'">';
    echo '<input type="text" name="website" tabindex="-1" aria-hidden="true" autocomplete="off" hidden>';
    echo '<p class="form-status" role="status" aria-live="polite"></p>';
}

function formResponse(int $status, string $message, string $field = ''): void
{
    http_response_code($status);
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success'=>$status === 200, 'message'=>$message, 'field'=>$field]);
    } else {
        echo '<p>'.esc($message).'</p><a href="'.esc(sitePath('/Contact')).'">Contact reception</a>';
    }
    exit;
}

function formInput(string $type): array
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') formResponse(405, 'Please use the form.');
    $token = $_POST['request_token'] ?? '';
    if (!is_string($token) || !empty($_POST['website']) || !isset($_SESSION['forms'][$type][$token]) ||
        time() - $_SESSION['forms'][$type][$token] > 7200) {
        formResponse(403, 'This form has expired or was already sent. Refresh the page to start again.');
    }
    $data = [];
    $phone = $type === 'appointment' ? 'phone' : 'number';
    $fields = ['name'=>100, 'email'=>100, $phone=>20, 'message'=>2000];
    if ($type === 'appointment') $fields += ['appointment_date'=>10, 'time_slot'=>50];
    foreach ($fields as $field => $limit) {
        $value = $_POST[$field] ?? '';
        if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value) > $limit ||
            (trim($value) === '' && !($type === 'appointment' && $field === 'message'))) {
            formResponse(422, 'Please check this field.', $field);
        }
        $data[$field] = trim($value);
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) formResponse(422, 'Enter a valid email address.', 'email');
    if (!preg_match('/^\+?[0-9 ()-]+$/D', $data[$phone]) ||
        !preg_match('/^\d{7,15}$/D', preg_replace('/\D/', '', $data[$phone]))) {
        formResponse(422, 'Enter a valid phone number.', $phone);
    }
    return $data;
}

function finishForm(string $type): void
{
    unset($_SESSION['forms'][$type][$_POST['request_token']]);
    session_write_close();
}
