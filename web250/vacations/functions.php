
<?php

// Use one consistent session name throughout the application.
session_name('VACATIONSESSID');

if (session_status() === PHP_SESSION_NONE) {

    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    );

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    // Use the original root cookie path consistently.
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Safely display text.
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Create or retrieve a security token.
function csrfToken(): string {
    if (empty($_SESSION['vacations_csrf'])) {
        $_SESSION['vacations_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['vacations_csrf'];
}

// Verify submitted forms.
function verifyCsrf(): void {
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals(csrfToken(), $submittedToken)
    ) {
        http_response_code(403);
        exit('Invalid request. Please return and try again.');
    }
}

// Check login status.
function isLoggedIn(): bool {
    return isset($_SESSION['vacations_user_id'])
        && (int)$_SESSION['vacations_user_id'] > 0;
}

// Require authentication.
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Get current account ID.
function currentUserId(): int {
    return (int)($_SESSION['vacations_user_id'] ?? 0);
}

// Store temporary messages.
function setFlash(string $message): void {
    $_SESSION['vacations_flash'] = $message;
}

// Retrieve temporary messages.
function getFlash(): string {
    $message = $_SESSION['vacations_flash'] ?? '';
    unset($_SESSION['vacations_flash']);
    return $message;
}

// Validate optional dates.
function validDateOrBlank(string $date): bool {
    if ($date === '') {
        return true;
    }

    $parsed = DateTime::createFromFormat('Y-m-d', $date);

    return $parsed && $parsed->format('Y-m-d') === $date;
}
