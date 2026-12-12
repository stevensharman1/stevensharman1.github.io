
<?php

/*
 * Vacation Spots - Shared Functions
 * Configure one consistent session for the entire application.
 */

// Use the persistent Wasmer volume for PHP sessions.
$sessionPath = '/data';

if (!is_dir($sessionPath) || !is_writable($sessionPath)) {
    error_log('VACATION ERROR: /data is missing or not writable.');
    http_response_code(500);
    exit('Session storage is unavailable.');
}

ini_set('session.save_handler', 'files');
ini_set('session.save_path', $sessionPath);
ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_trans_sid', '0');

// Detect HTTPS, including the forwarded protocol from a trusted proxy.
$isSecure = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (
        isset($_SERVER['HTTP_X_FORWARDED_PROTO'])
        && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https'
    )
);

// Start the application session.
if (session_status() === PHP_SESSION_NONE) {

    session_name('VACATIONSESSID');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/web250/vacations/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    if (!session_start()) {
        error_log('VACATION ERROR: Session could not start.');
        http_response_code(500);
        exit('Unable to start your session.');
    }
}

// Diagnostic information without exposing cookie values or session IDs.
// Diagnostic information without exposing cookie values or session IDs.
$sessionFile = session_save_path() . '/sess_' . session_id();

error_log('VACATION REQUEST: ' .
    ($_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN') . ' ' .
    ($_SERVER['REQUEST_URI'] ?? 'UNKNOWN'));

error_log('VACATION SESSION: Cookie received: ' .
    (isset($_COOKIE['VACATIONSESSID']) ? 'YES' : 'NO'));

error_log('VACATION SESSION: Fingerprint: ' .
    substr(hash('sha256', session_id()), 0, 12));

error_log('VACATION SESSION: File exists: ' .
    (file_exists($sessionFile) ? 'YES' : 'NO'));

error_log('VACATION SESSION: File readable: ' .
    (is_readable($sessionFile) ? 'YES' : 'NO'));

error_log('VACATION SESSION: File size: ' .
    (file_exists($sessionFile) ? filesize($sessionFile) : 0));

error_log('VACATION SESSION: Save path: ' . session_save_path());

error_log('VACATION SESSION: User ID present: ' .
    (isset($_SESSION['vacations_user_id']) ? 'YES' : 'NO'));

error_log('VACATION SESSION: CSRF present: ' .
    (isset($_SESSION['vacations_csrf']) ? 'YES' : 'NO'));

// Safely display text.
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Generate or retrieve the CSRF token.
function csrfToken(): string {

    if (
        !isset($_SESSION['vacations_csrf']) ||
        !is_string($_SESSION['vacations_csrf']) ||
        $_SESSION['vacations_csrf'] === ''
    ) {
        $_SESSION['vacations_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['vacations_csrf'];
}

// Verify submitted forms.
function verifyCsrf(): void {

    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['vacations_csrf'] ?? '';

    $tokensMatch =
        is_string($submittedToken) &&
        is_string($sessionToken) &&
        $submittedToken !== '' &&
        $sessionToken !== '' &&
        hash_equals($sessionToken, $submittedToken);

    if (!$tokensMatch) {
        http_response_code(403);
        exit('Your session expired. Refresh the page and try again.');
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

// Return current user ID.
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
