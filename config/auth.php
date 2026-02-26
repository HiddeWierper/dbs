<?php
require_once __DIR__ . '/../config/config.php';

function createUsersTable($pdo) {
    $stmt = $pdo->prepare("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            google_id TEXT UNIQUE,
            email TEXT UNIQUE NOT NULL,
            name TEXT,
            password TEXT,
            picture TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            last_login DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    $stmt->execute();
}

function saveOrUpdateUser($pdo, $googleId, $email, $name, $picture) {
    createUsersTable($pdo);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE google_id = ? OR email = ?");
    $stmt->execute([$googleId, $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, picture = ?, last_login = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$name, $picture, $user['id']]);
        return $user['id'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (google_id, email, name, picture) VALUES (?, ?, ?, ?)");
        $stmt->execute([$googleId, $email, $name, $picture]);
        return $pdo->lastInsertId();
    }
}

function authenticateUser($pdo, $email, $password) {
    createUsersTable($pdo);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password IS NOT NULL");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $stmt = $pdo->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$user['id']]);
        return $user;
    }
    
    return false;
}

function registerUser($pdo, $email, $password, $name) {
    createUsersTable($pdo);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return false;
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password, name) VALUES (?, ?, ?)");
    $stmt->execute([$email, $hashedPassword, $name]);
    return $pdo->lastInsertId();
}
?>