
<?php
require_once 'functions.php';

// Clear the session data.
$_SESSION = [];

// Expire the session cookie at both possible paths.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    foreach (['/', '/web250/vacations/'] as $path) {
        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $path,
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => 'Lax'
            ]
        );
    }
}

session_destroy();

header('Location: index.php');
exit;
