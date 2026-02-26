<?php
header('Content-Type: application/json');

$remoteUrl = 'https://auth.dayteam.nl/api/colors.php'; 

try {
    $colors = file_get_contents($remoteUrl);
    
    if ($colors === false) {
        throw new Exception('Failed to fetch colors');
    }
    
    $colorData = json_decode($colors, true);
    
    if (!$colorData) {
        throw new Exception('Invalid color data');
    }
    
    // Update local colors.php
    $configPath = __DIR__ . '/../config/colors.php';
    $content = "<?php\n\nreturn " . var_export($colorData, true) . ";\n";
    
    if (file_put_contents($configPath, $content) === false) {
        throw new Exception('Failed to write colors.php');
    }
    
    echo json_encode(['success' => true, 'colors' => $colorData]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}