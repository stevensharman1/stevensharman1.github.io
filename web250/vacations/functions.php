
<?php

// Configure persistent PHP session storage.
$sessionPath = '/data';

if (is_dir($sessionPath) && is_writable($sessionPath)) {
    ini_set('session.save_handler', 'files');
    ini_set('session.save_path', $sessionPath);
} else {
    error_log('VACATION ERROR: Session directory unavailable.');
}

// Configure and start the project session.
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

    $sessionStarted = session_start();
error_log('VACATION SESSION CHECK: User ID after opening session: ' .
    (isset($_SESSION['vacations_user_id'])
        ? 'PRESENT'
        : 'MISSING'));

error_log('VACATION SESSION CHECK: Username after opening session: ' .
    (isset($_SESSION['vacations_username'])
        ? 'PRESENT'
        : 'MISSING'));
    error_log('VACATION REQUEST METHOD: ' . ($_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN'));
error_log('VACATION REQUEST URI: ' . ($_SERVER['REQUEST_URI'] ?? 'UNKNOWN'));
error_log('VACATION REQUEST HOST: ' . ($_SERVER['HTTP_HOST'] ?? 'UNKNOWN'));
error_log('VACATION SESSION NAME: ' . session_name());
error_log('VACATION HTTPS STATUS: ' . (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    ? 'ON'
    : 'OFF'
));
error_log('VACATION COOKIE NAMES: ' . implode(', ', array_keys($_COOKIE)));
    
    error_log('VACATION DEBUG: Session start: ' .
        ($sessionStarted ? 'SUCCESS' : 'FAILED'));

    // Check whether the browser supplied a session cookie.
    error_log('VACATION DEBUG: Session cookie received: ' .
        (isset($_COOKIE['VACATIONSESSID']) ? 'YES' : 'NO'));

    // Log a fingerprint without exposing the session ID.
    error_log('VACATION DEBUG: Session fingerprint: ' .
        substr(hash('sha256', session_id()), 0, 12));

    // Check whether PHP can access the session file.
    $sessionFile = $sessionPath . '/sess_' . session_id();

    error_log('VACATION DEBUG: Session file exists: ' .
        (file_exists($sessionFile) ? 'YES' : 'NO'));

    error_log('VACATION DEBUG: Session file readable: ' .
        (is_readable($sessionFile) ? 'YES' : 'NO'));

    error_log('VACATION DEBUG: CSRF exists after session start: ' .
        (isset($_SESSION['vacations_csrf']) ? 'YES' : 'NO'));
}

// Log session storage configuration.
error_log('VACATION SESSION PATH: ' . session_save_path());

error_log('VACATION SESSION HANDLER: ' .
    ini_get('session.save_handler'));

error_log('VACATION SESSION PATH WRITABLE: ' .
    (is_writable(session_save_path()) ? 'YES' : 'NO')
);

// Safely display text.
function h($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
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

    error_log('VACATION DEBUG: Submitted token exists: ' .
        (!empty($submittedToken) ? 'YES' : 'NO'));

    error_log('VACATION DEBUG: Session token exists: ' .
        (!empty($sessionToken) ? 'YES' : 'NO'));

    error_log('VACATION DEBUG: Tokens match: ' .
        ($tokensMatch ? 'YES' : 'NO'));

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

// Require authentication and log diagnostic information.
function requireLogin(): void {

    error_log('VACATION AUTH CHECK: Login status: ' .
        (isLoggedIn() ? 'LOGGED IN' : 'NOT LOGGED IN'));

    error_log('VACATION AUTH CHECK: User ID exists: ' .
        (isset($_SESSION['vacations_user_id']) ? 'YES' : 'NO'));

    error_log('VACATION AUTH CHECK: Username exists: ' .
        (isset($_SESSION['vacations_username']) ? 'YES' : 'NO'));

    if (!isLoggedIn()) {

        error_log('VACATION AUTH CHECK: Redirecting to login.');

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
