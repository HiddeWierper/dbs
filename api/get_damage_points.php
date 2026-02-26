<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'damagePoints' => []];

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['license_plate'])) {
    try {
        $licensePlate = trim($_GET['license_plate']);
        $pdo = connectToDatabase();
        
        $stmt = $pdo->prepare("
            SELECT damage_points 
            FROM vehicle_registrations 
            WHERE UPPER(license_plate) = UPPER(?) 
            ORDER BY created_at DESC 
            LIMIT 1
        ");
        $stmt->execute([$licensePlate]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result && !empty($result['damage_points'])) {
            $damagePoints = json_decode($result['damage_points'], true);
            if (is_array($damagePoints)) {
                $response['success'] = true;
                $response['damagePoints'] = $damagePoints;
            }
        } else {
            $response['success'] = true;
            $response['damagePoints'] = [];
        }
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    }
}

echo json_encode($response);