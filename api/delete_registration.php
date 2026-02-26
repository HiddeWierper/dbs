<?php
error_reporting(0);
ini_set('display_errors', 0);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_email'])) {
        $response['message'] = 'Je moet ingelogd zijn';
        echo json_encode($response);
        exit;
    }

    try {
        $registrationId = $_POST['registration_id'] ?? '';
        
        if (empty($registrationId)) {
            throw new Exception('Ongeldige parameters');
        }

        $pdo = connectToDatabase();
        
        $stmt = $pdo->prepare("SELECT email FROM vehicle_registrations WHERE id = ?");
        $stmt->execute([$registrationId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            throw new Exception('Registratie niet gevonden');
        }

        if ($result['email'] !== $_SESSION['user_email']) {
            throw new Exception('Je hebt geen toegang tot deze registratie');
        }

        $stmt = $pdo->prepare("DELETE FROM vehicle_registrations WHERE id = ?");
        $stmt->execute([$registrationId]);

        $response['success'] = true;
        $response['message'] = 'Registratie verwijderd';

    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
}

echo json_encode($response);