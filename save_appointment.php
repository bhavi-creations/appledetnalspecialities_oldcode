<?php
require_once __DIR__.'/contactform.php';
require_once __DIR__.'/includes/slots.php';

$input = formInput('appointment');
if (!validDay($input['appointment_date'])) {
    formResponse(422, 'Choose a valid date.', 'appointment_date');
}
try {
    require __DIR__.'/db.connection/db_connection.php';
    $saved = reserveAppointment($conn, $input);
} catch (Throwable $error) {
    error_log('Appointment schedule unavailable.');
    formResponse(503, 'Unable to save your request. Please try again or call reception.');
}
if (!$saved) {
    formResponse(409, 'This time is unavailable or already requested. Check your request or choose another time.', 'time_slot');
}

finishForm('appointment');
$message = 'Request received. Please check the clinic’s response before travelling.';
$when = $input['appointment_date'].' · '.$input['time_slot'].' (IST)';
sendClinicMail('New appointment request', "Preferred time: $when\nName: {$input['name']}\nPhone: {$input['phone']}\nEmail: {$input['email']}\nMessage: {$input['message']}");
sendClinicMail('Dental appointment request received', "$message\nPreferred time: $when\n".CLINIC_NAME, $input['email']);
formResponse(200, $message);
