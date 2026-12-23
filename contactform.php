<?php
use PHPMailer\PHPMailer\PHPMailer;
require_once __DIR__.'/includes/forms.php';
require_once __DIR__.'/vendor/autoload.php';

// Shared by contact and appointment requests. The isolated test server overrides SMTP with a loopback inbox.
function sendClinicMail(string $subject, string $text, ?string $recipient = null): bool
{
    $mail = new PHPMailer(true);
    try {
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 10;
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'appledentalclinic2025@gmail.com'; // Your Gmail email address
        $mail->Password = 'cbnriaxzdvvhtwet'; // Your Gmail password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        if (getenv('CLINIC_TEST_SMTP_PORT')) {
            $port = (int)getenv('CLINIC_TEST_SMTP_PORT');
            if (!$port) return false;
            $mail->Host = '127.0.0.1';
            $mail->Port = $port;
            $mail->SMTPAuth = $mail->SMTPAutoTLS = false;
            $mail->SMTPSecure = '';
            $mail->Username = $mail->Password = '';
        }
        $mail->setFrom('appledentalclinic2025@gmail.com', CLINIC_NAME);
        $mail->addAddress($recipient ?? 'appledentalclinic2025@gmail.com');
        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body = $text;
        return $mail->send();
    } catch (Throwable $error) {
        error_log('Clinic notification delivery failed.');
        return false;
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    $input = formInput('contact');
    $text = "Name: {$input['name']}\nPhone: {$input['number']}\nEmail: {$input['email']}\nMessage: {$input['message']}";
    if (!sendClinicMail('New contact enquiry', $text)) {
        formResponse(503, 'Unable to send your message. Please try again or call reception.');
    }
    finishForm('contact');
    formResponse(200, 'Your message has been sent.');
}
