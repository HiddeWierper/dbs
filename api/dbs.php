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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $customerType = trim($_POST['customer_type'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $store = trim($_POST['store'] ?? '');
        $licensePlate = trim($_POST['license_plate'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $damagePoints = $_POST['damage_points'] ?? '[]';

        if (empty($customerType) || empty($location) || empty($store) || empty($licensePlate) || empty($email)) {
            throw new Exception('Alle velden zijn verplicht.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Ongeldig e-mailadres.');
        }

        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $maxFileSize = 10 * 1024 * 1024;
        $attachments = [];
        $uploadedFiles = [];

        $uploadDir = __DIR__ . '/../uploads/vehicles/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
            if (empty($tmpName)) continue;

            $fileSize = $_FILES['images']['size'][$key];
            $fileType = $_FILES['images']['type'][$key];
            $fileName = $_FILES['images']['name'][$key];
            $fileError = $_FILES['images']['error'][$key];

            if ($fileError !== UPLOAD_ERR_OK) {
                throw new Exception("Uploadfout voor bestand: {$fileName}");
            }

            if (!in_array($fileType, $allowedTypes)) {
                throw new Exception("Ongeldig bestandstype voor: {$fileName}. Alleen JPG, JPEG, PNG, WEBP toegestaan.");
            }

            if ($fileSize > $maxFileSize) {
                throw new Exception("Bestand te groot: {$fileName}. Maximaal 10MB per bestand.");
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $tmpName);
            finfo_close($finfo);

            if (!in_array($mimeType, $allowedTypes)) {
                throw new Exception("Ongeldige bestandsinhoud voor: {$fileName}");
            }

            $uniqueName = uniqid() . '_' . basename($fileName);
            $destination = $uploadDir . $uniqueName;

            if (!move_uploaded_file($tmpName, $destination)) {
                throw new Exception("Kan bestand niet opslaan: {$fileName}");
            }

            $attachments[] = [
                'path' => $destination,
                'name' => $fileName
            ];

            $uploadedFiles[] = 'uploads/vehicles/' . $uniqueName;
        }

        $pdo = connectToDatabase();

        $stmt = $pdo->prepare("
            CREATE TABLE IF NOT EXISTS vehicle_registrations (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                customer_type TEXT NOT NULL,
                location TEXT NOT NULL,
                store TEXT NOT NULL,
                license_plate TEXT NOT NULL,
                email TEXT NOT NULL,
                images TEXT NOT NULL,
                damage_points TEXT,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $stmt->execute();

        $stmt = $pdo->prepare("
            INSERT INTO vehicle_registrations
            (customer_type, location, store, license_plate, email, images, damage_points)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $customerType,
            $location,
            $store,
            $licensePlate,
            $email,
            json_encode($uploadedFiles),
            $damagePoints
        ]);

        $registrationId = $pdo->lastInsertId();

        $subject = "Nieuwe Voertuigregistratie – {$licensePlate}";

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
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 12px; color: #7f8c8d; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h2>Nieuwe Voertuigregistratie</h2>
                <table>
                    <tr><td>Registratie ID</td><td>#{$registrationId}</td></tr>
                    <tr><td>Klanttype</td><td>{$customerType}</td></tr>
                    <tr><td>Locatie</td><td>{$location}</td></tr>
                    <tr><td>Winkel</td><td>{$store}</td></tr>
                    <tr><td>Kenteken / Fietsnummer</td><td>{$licensePlate}</td></tr>
                    <tr><td>E-mailadres</td><td>{$email}</td></tr>
                    <tr><td>Bijgevoegde Afbeeldingen</td><td>" . count($attachments) . " bestand(en)</td></tr>
                </table>
                <div class='footer'>
                    <p>Verzonden via het Voertuigregistratieformulier</p>
                    <p>Datum: " . date('Y-m-d H:i:s') . "</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $_ENV['SMTP_HOST'];
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_USER'];
        $mail->Password = $_ENV['SMTP_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $_ENV['SMTP_PORT'];
        $mail->setFrom($_ENV['MAIL_FROM'], 'Dutch Bikes And Scooters');
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $bodyHTML;
        $mail->CharSet = 'UTF-8';

        foreach ($attachments as $attachment) {
            $mail->addAttachment($attachment['path'], $attachment['name']);
        }

        $mail->send();

        $response['success'] = true;
        $response['message'] = 'Registratie succesvol! Bevestigingsmail verzonden.';

    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
}

echo json_encode($response);