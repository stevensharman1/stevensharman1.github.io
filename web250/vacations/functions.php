
<?php

// Start the project's session using one consistent cookie.
if (session_status() === PHP_SESSION_NONE) {
    session_name('VACATIONSESSID');

    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Safely display text.
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Generate or retrieve the CSRF token.
function csrfToken(): string {
    if (empty($_SESSION['vacations_csrf'])) {
        $_SESSION['vacations_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['vacations_csrf'];
}

// Verify submitted forms.
function verifyCsrf(): void {
    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['vacations_csrf'] ?? '';

    if (
        !is_string($submittedToken) ||
        !is_string($sessionToken) ||
        $submittedToken === '' ||
        $sessionToken === '' ||
        !hash_equals($sessionToken, $submittedToken)
    ) {
        http_response_code(403);
        exit('Your session expired or the form was already outdated. Please refresh the page and try again.');
    }
}

// Check whether a user is logged in.
function isLoggedIn(): bool {
    return isset($_SESSION['vacations_user_id'])
        && (int)$_SESSION['vacations_user_id'] > 0;
}

// Require an authenticated user.
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Return the current user's ID.
function currentUserId(): int {
    return (int)($_SESSION['vacations_user_id'] ?? 0);
}

// Store a temporary message.
function setFlash(string $message): void {
    $_SESSION['vacations_flash'] = $message;
}

// Retrieve a temporary message.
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
