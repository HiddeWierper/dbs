<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_unset();
session_destroy();

// bepaal basispad van het project
$basePath = dirname(dirname($_SERVER['SCRIPT_NAME']));

// redirect
header('Location: ' . $basePath . '/');
exit;
