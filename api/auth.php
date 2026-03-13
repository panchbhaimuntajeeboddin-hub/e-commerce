<?php
require_once 'config.php';

$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = getJsonInput();

    // REGISTER
    if ($action === 'register') {
        $name = sanitize($data['name'] ?? '');
        $email = sanitize($data['email'] ?? '');
        $mobile = sanitize($data['mobile'] ?? '');
        $password = $data['password'] ?? '';

        if (!$name || !$email || !$password) {
            jsonError('All fields are required.');
        }

        // Check exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            jsonError('Email already registered.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, mobile, password_hash) VALUES (?, ?, ?, ?)");

        if ($stmt->execute([$name, $email, $mobile, $hash])) {
            jsonResponse(['message' => 'Registration successful']);
        } else {
            jsonError('Registration failed', 500);
        }
    }

    // LOGIN
    if ($action === 'login') {
        $email = sanitize($data['email'] ?? '');
        $password = $data['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            jsonResponse([
                'message' => 'Login successful',
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'role' => $user['role']
                ]
            ]);
        } else {
            jsonError('Invalid credentials', 401);
            
        }
    }

    // LOGOUT
    if ($action === 'logout') {
        session_unset();
        session_destroy();
        jsonResponse(['message' => 'Logged out']);
    }
}

// GET USER INFO
if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'user') {
    if (isset($_SESSION['user_id'])) {
        jsonResponse([
            'authenticated' => true,
            'user' => [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'role' => $_SESSION['user_role']
            ]
        ]);
    } else {
        jsonResponse(['authenticated' => false]);
    }
}

jsonError("Invalid endpoint or method", 404);
?>