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
    if (!isset($_SESSION['user_id'])) {
        $response['message'] = 'Je moet ingelogd zijn';
        echo json_encode($response);
        exit;
    }

    try {
        $registrationId = $_POST['registration_id'] ?? '';
        $pointIndex = $_POST['point_index'] ?? '';
        
        if (empty($registrationId) || $pointIndex === '') {
            throw new Exception('Ongeldige parameters');
        }

        $pdo = connectToDatabase();
        
        $stmt = $pdo->prepare("SELECT damage_points FROM vehicle_registrations WHERE id = ?");
        $stmt->execute([$registrationId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            throw new Exception('Registratie niet gevonden');
        }

        $damagePoints = json_decode($result['damage_points'], true) ?: [];
        
        if (!isset($damagePoints[$pointIndex])) {
            throw new Exception('Schadepunt niet gevonden');
        }

        $removedPoint = $damagePoints[$pointIndex];
        $removedPoint['removed_by'] = $_SESSION['user_name'] ?? $_SESSION['user_email'];
        $removedPoint['removed_at'] = date('Y-m-d H:i:s');
        $removedPoint['removed_by_id'] = $_SESSION['user_id'];
        
        $stmt = $pdo->prepare("
            CREATE TABLE IF NOT EXISTS removed_damage_points (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                registration_id INTEGER NOT NULL,
                point_data TEXT NOT NULL,
                removed_by TEXT NOT NULL,
                removed_by_id INTEGER NOT NULL,
                removed_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
        $stmt->execute();
        
        $stmt = $pdo->prepare("
            INSERT INTO removed_damage_points (registration_id, point_data, removed_by, removed_by_id)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([
            $registrationId,
            json_encode($removedPoint),
            $removedPoint['removed_by'],
            $_SESSION['user_id']
        ]);

        array_splice($damagePoints, $pointIndex, 1);
        
        $stmt = $pdo->prepare("UPDATE vehicle_registrations SET damage_points = ? WHERE id = ?");
        $stmt->execute([json_encode($damagePoints), $registrationId]);

        $response['success'] = true;
        $response['message'] = 'Schadepunt verwijderd';
        $response['remainingPoints'] = $damagePoints;

    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
}

echo json_encode($response);