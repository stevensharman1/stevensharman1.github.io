
<?php

// Start the project's session.
if (session_status() === PHP_SESSION_NONE) {

    session_name('VACATIONSESSID');

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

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

    if (
        !isset($_SESSION['vacations_csrf']) ||
        !is_string($_SESSION['vacations_csrf']) ||
        $_SESSION['vacations_csrf'] === ''
    ) {
        $_SESSION['vacations_csrf'] = bin2hex(random_bytes(32));

        error_log('VACATION DEBUG: New CSRF token generated.');
    }

    return $_SESSION['vacations_csrf'];
}

// Verify submitted forms and record diagnostic information.
function verifyCsrf(): void {

    $submittedToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['vacations_csrf'] ?? '';

    $submittedExists = is_string($submittedToken)
        && $submittedToken !== '';

    $sessionExists = is_string($sessionToken)
        && $sessionToken !== '';

    $tokensMatch = $submittedExists
        && $sessionExists
        && hash_equals($sessionToken, $submittedToken);

    error_log('VACATION DEBUG: POST received.');
    error_log('VACATION DEBUG: Session ID: ' . session_id());
    error_log('VACATION DEBUG: Submitted token exists: ' . ($submittedExists ? 'YES' : 'NO'));
    error_log('VACATION DEBUG: Session token exists: ' . ($sessionExists ? 'YES' : 'NO'));
    error_log('VACATION DEBUG: Tokens match: ' . ($tokensMatch ? 'YES' : 'NO'));

    if (!$tokensMatch) {

        http_response_code(403);

        exit(
            'Your session expired or the form was already outdated. ' .
            'Please refresh the page and try again.'
        );
    }
}

// Check login status.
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
