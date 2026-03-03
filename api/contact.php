<?php
error_reporting(0);
ini_set('display_errors', 0);

ob_start();

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ob_end_clean();

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Ongeldige aanvraagmethode']);
    exit;
}

try {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        throw new Exception('Vul alle verplichte velden in');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Ongeldig e-mailadres');
    }

    $bodyHTML = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            td { padding: 12px; border-bottom: 1px solid #ecf0f1; }
            td:first-child { font-weight: bold; width: 40%; background: #f8f9fa; }
            .message-box { background: #f8f9fa; padding: 15px; border-left: 4px solid #3498db; margin: 20px 0; }
            .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #7f8c8d; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Nieuw Contactbericht</h2>
            <table>
                <tr><td>Naam</td><td>" . htmlspecialchars($name) . "</td></tr>
                <tr><td>E-mailadres</td><td>" . htmlspecialchars($email) . "</td></tr>
                " . (!empty($phone) ? "<tr><td>Telefoonnummer</td><td>" . htmlspecialchars($phone) . "</td></tr>" : "") . "
                <tr><td>Onderwerp</td><td>" . htmlspecialchars($subject) . "</td></tr>
            </table>
            <div class='message-box'>
                <strong>Bericht:</strong><br><br>
                " . nl2br(htmlspecialchars($message)) . "
            </div>
            <div class='footer'>
                <p>Verzonden via het contactformulier op de website</p>
                <p>Datum: " . date('Y-m-d H:i:s') . "</p>
            </div>
        </div>
    </body>
    </html>
    ";

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = $_ENV['SMTP_HOST'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $_ENV['SMTP_USER'];
    $mail->Password   = $_ENV['SMTP_PASS'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $_ENV['SMTP_PORT'];
    $mail->setFrom($_ENV['MAIL_FROM'], 'Dutch Bikes And Scooters');
    $mail->addAddress($_ENV['MAIL_FROM']);
    $mail->addReplyTo($email, $name);
    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->Subject = 'Contactformulier: ' . $subject;
    $mail->Body    = $bodyHTML;

    $mail->send();

    $response['success'] = true;
    $response['message'] = 'Uw bericht is succesvol verzonden. Wij nemen zo spoedig mogelijk contact met u op.';

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);