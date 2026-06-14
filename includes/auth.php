<?php
require_once __DIR__ . '/db.php';

function initAuth(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function isLoggedIn(): bool {
    initAuth();
    return isset($_SESSION['user_id']);
}

function isAdmin(): bool {
    initAuth();
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function currentUser(): ?array {
    initAuth();
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role'],
    ];
}

function safeRedirectPath(?string $path, string $fallback = 'index.php'): string {
    $path = trim((string)$path);
    if ($path === '' || preg_match('/[\r\n]/', $path)) {
        return $fallback;
    }

    $parts = parse_url($path);
    if ($parts === false || isset($parts['scheme']) || isset($parts['host']) || str_starts_with($path, '//')) {
        return $fallback;
    }

    $target = ltrim($path, '/');
    if ($target === '' || str_starts_with($target, '../') || str_contains($target, '/../')) {
        return $fallback;
    }

    return $target;
}

function loginUser(string $username, string $password): string {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if (!$user) return 'Invalid username or password.';
    if (!password_verify($password, $user['password'])) return 'Invalid username or password.';

    initAuth();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['username'];
    $_SESSION['user_role'] = $user['role'];
    return '';
}

function registerUser(string $username, string $email, string $password): string {
    if (strlen($username) < 3) return 'Username must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return 'Invalid email address.';
    if (strlen($password) < 4) return 'Password must be at least 4 characters.';

    $pdo = getDB();
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->execute([$username, $email]);
    if ($check->fetch()) return 'Username or email already exists.';

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'customer')");
    $stmt->execute([$username, $email, $hash]);

    $userId = $pdo->lastInsertId();
    initAuth();
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $username;
    $_SESSION['user_role'] = 'customer';
    return '';
}

function logoutUser(): void {
    initAuth();
    session_destroy();
}

function requireAdmin(): void {
    if (!isAdmin()) {
        header('Location: login.php');
        exit;
    }
}
