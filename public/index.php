<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// npx @tailwindcss/cli -i ./public/css/input.css -o ./public/css/output.css --watch

$configPath = __DIR__ . '/../config/config.json';
$basePath = '';
$config = null;

require_once __DIR__ . '/../config/version.php';

$version = getVersion();
$_SESSION['version'] = $version;
if (!file_exists($configPath)) {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
    $autoBasePath = dirname($scriptDir);
    if ($autoBasePath == "\\" || $autoBasePath == ".") $autoBasePath = "/";
    $autoConfig = [
        'basepath' => $autoBasePath,
        'sitename' => ''
    ];
    @mkdir(dirname($configPath), 0755, true);
    file_put_contents($configPath, json_encode($autoConfig, JSON_PRETTY_PRINT));
}

$config = json_decode(file_get_contents($configPath), true);
$basePath = $config['basepath'] ?? '';


$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (preg_match('#/setup/?$#', $requestUri)) {
    include __DIR__ . '/setup.php';
    exit;
}

if (empty($config['sitename'])) {
    include __DIR__ . '/setup.php';
    exit;
}


if (!empty($basePath)) {
    $requestUri = str_replace($basePath, '', $requestUri);
}

$relativeUri = rtrim($requestUri, '/');

$config = json_decode(file_get_contents($configPath), true);
$basePath = $config['basepath'] ?? '/';

$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$currentBasePath = dirname($scriptDir);
if ($currentBasePath == "\\" || $currentBasePath == ".") $currentBasePath = "/";

if ($currentBasePath !== $basePath) {
    $config['basepath'] = $currentBasePath;
    file_put_contents($configPath, json_encode($config, JSON_PRETTY_PRINT));
    $basePath = $currentBasePath;
    error_log("Basepath automatisch aangepast van '{$basePath}' naar '{$currentBasePath}'");
}

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($relativeUri === '' || $relativeUri === '/') {
    $page_content = __DIR__ . '/../pages/home.php';
    include __DIR__ . '/../components/layout.php';
    exit;
}

if (strpos($relativeUri, '/api/') === 0) {
    $apiFile = __DIR__ . '/..' . $relativeUri . '.php';
    if (file_exists($apiFile)) {
        include $apiFile;
        exit;
    }
}

if (strpos($relativeUri, '/uploads/files/') === 0) {
    $filePath = __DIR__ . '/..' . $relativeUri;
    if (file_exists($filePath) && is_file($filePath)) {
        $mimeType = mime_content_type($filePath);
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    } else {
        http_response_code(404);
        echo 'File not found';
        exit;
    }
}


if ($basePath === '/') {
    $basePath = '';
}

$pageName = ltrim($relativeUri, '/');
$pageFile = __DIR__ . '/../pages/' . $pageName . '.php';

if (file_exists($pageFile)) {
    $page_content = $pageFile;
    include __DIR__ . '/../components/layout.php';
    exit;
}

http_response_code(404);
echo '404 Not Found';