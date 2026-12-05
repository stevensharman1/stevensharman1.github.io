
<?php
/**
 * Steven Sharman's Sneaky Snake - WEB250 Login Page
 *
 * M11 - Create a Login Page
 *
 * Demonstrates:
 * - HTML login form
 * - PHP form processing
 * - Password verification
 * - Session management
 * - Login and logout
 */

// Start the session before producing page output.
session_start();

// Escape output before displaying submitted or stored values.
function loginClean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Create a CSRF token for form submissions.
if (empty($_SESSION['login_csrf_token'])) {
    $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));
}

// Demonstration account.
// This is for the class assignment, not a production authentication system.
$demoUsername = 'sneaky';
$demoPassword = 'Snake2026!';

// Generate a password hash and verify submitted passwords with password_verify().
$demoPasswordHash = password_hash($demoPassword, PASSWORD_DEFAULT);

$message = '';
$messageType = '';

// Handle logout.
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['logout'])
) {
    if (
        isset($_POST['csrf_token']) &&
        hash_equals($_SESSION['login_csrf_token'], $_POST['csrf_token'])
    ) {
        $_SESSION = [];

        // Remove the session cookie.
        if (ini_get('session.use_cookies')) {
            $cookieParameters = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $cookieParameters['path'],
                $cookieParameters['domain'],
                $cookieParameters['secure'],
                $cookieParameters['httponly']
            );
        }

        session_destroy();

        header('Location: index.php?logged_out=1');
        exit;
    }

    $message = 'Your session could not be verified. Please try again.';
    $messageType = 'error';
}

// Handle login.
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['login'])
) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Verify the form token before checking credentials.
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['login_csrf_token'], $_POST['csrf_token'])
    ) {
        $message = 'Your form session expired. Please refresh and try again.';
        $messageType = 'error';

    } elseif ($username === '' || $password === '') {

        $message = 'Please enter both your username and password.';
        $messageType = 'error';

    } elseif (
        hash_equals($demoUsername, $username) &&
        password_verify($password, $demoPasswordHash)
    ) {

        // Regenerate the session ID after successful authentication.
        session_regenerate_id(true);

        $_SESSION['login_username'] = $demoUsername;
        $_SESSION['login_time'] = time();

        // Create a new CSRF token after login.
        $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));

        header('Location: index.php');
        exit;

    } else {

        $message = 'Incorrect username or password. Please try again.';
        $messageType = 'error';
    }
}

// Display a logout confirmation.
if (isset($_GET['logged_out'])) {
    $message = 'You have successfully logged out.';
    $messageType = 'success';
}

// Determine whether a user is logged in.
$isLoggedIn = isset($_SESSION['login_username']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Steven Sharman’s Sneaky Snake ✦ WEB250 ✦ Login Page</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Uses the shared WEB250 stylesheet. -->
    <link rel="stylesheet" href="../styles/default.css">

    <link rel="icon" href="../images/favicon.svg" type="image/svg+xml">

    <style>

        /* Centers the login content and keeps it from becoming too wide. */
        .login-container {
            max-width: 550px;
            margin: 30px auto;
            padding: 25px;
            background-color: #FFFDF8;
            border: 1px solid #D8C8B8;
            border-radius: 8px;
        }

        /* Keeps form labels above their corresponding input fields. */
        .login-container label {
            display: block;
            margin: 15px 0;
            font-weight: 600;
        }

        /* Makes the login fields consistent and easy to use. */
        .login-container input {
            display: block;
            width: 100%;
            box-sizing: border-box;
            margin-top: 6px;
            padding: 11px;
            border: 1px solid #D8C8B8;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
        }

        /* Gives the login button the same fall-inspired appearance as the site. */
        .login-container button {
            padding: 11px 20px;
            border: none;
            border-radius: 5px;
            background-color: #8F4325;
            color: #FFFDF8;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
        }

        /* Provides a visible hover state for the login button. */
        .login-container button:hover {
            background-color: #B65C32;
        }

        /* Highlights the result of a login or logout attempt. */
        .login-message {
            margin: 15px 0;
            padding: 12px;
            border: 1px solid #D8C8B8;
            border-radius: 5px;
        }

        .login-message.error {
            background-color: #F8E5DE;
        }

        .login-message.success {
            background-color: #E7F1E4;
        }

        /* Separates the demonstration credentials from the login form. */
        .demo-account {
            margin-top: 25px;
            padding: 15px;
            background-color: #F7F1E5;
            border: 1px solid #D8C8B8;
            border-radius: 5px;
        }

    </style>

    <!-- Accumulus HTML validator. -->
    <script src="https://lint.page/kit/4d0fe3.js"></script>

</head>

<body>

<header>

    <h1>Steven Sharman’s Sneaky Snake ✦ WEB250</h1>

    <img
        src="../images/favicon.svg"
        alt="Sneaky Snake logo"
        class="site-logo"
    >

    <!-- Provides navigation to the other sections of the WEB250 website. -->
    <nav>

        <a href="../index.php">Home</a>

        <a href="../index.php?page=introduction">Introduction</a>

        <a href="../introform/index.php">Introduction Form</a>

        <a href="../index.php?page=contract">Contract</a>

        <a href="../index.php?page=about">About</a>

        <a href="../joyofphp/home.php">Sam's Used Cars</a>

        <a href="../joyofphp/">Joy of PHP</a>

        <a href="index.php">Login</a>

    </nav>

</header>

<main>

    <h2>Login Page</h2>

    <p>
        Welcome to the Sneaky Snake login demonstration.
        Enter your username and password below.
    </p>

    <section class="login-container">

        <?php if ($message !== ''): ?>

            <div class="login-message <?= loginClean($messageType) ?>">

                <?= loginClean($message) ?>

            </div>

        <?php endif; ?>

        <?php if ($isLoggedIn): ?>

            <h3>Welcome!</h3>

            <p>
                You are successfully logged in as
                <strong><?= loginClean($_SESSION['login_username']) ?></strong>.
            </p>

            <p>
                Your login session is active.
            </p>

            <form method="post" action="index.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= loginClean($_SESSION['login_csrf_token']) ?>"
                >

                <button type="submit" name="logout" value="1">
                    Log Out
                </button>

            </form>

        <?php else: ?>

            <h3>Account Login</h3>

            <form method="post" action="index.php">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= loginClean($_SESSION['login_csrf_token']) ?>"
                >

                <label for="username">
                    Username:

                    <input
                        type="text"
                        id="username"
                        name="username"
                        autocomplete="username"
                        required
                    >

                </label>

                <label for="password">
                    Password:

                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                    >

                </label>

                <button type="submit" name="login" value="1">
                    Log In
                </button>

            </form>

            <div class="demo-account">

                <h3>Demonstration Account</h3>

                <p>
                    <strong>Username:</strong> sneaky
                </p>

                <p>
                    <strong>Password:</strong> Snake2026!
                </p>

                <p>
                    Use these credentials to test the login page.
                </p>

            </div>

        <?php endif; ?>

    </section>

</main>

<footer>

    <p>Designed by Sneaky Snake Productions</p>

    <p>Sneakiest Snake Around</p>

    <p>Steven Sharman ©2026</p>

</footer>

<!-- Runs the WEB250 standards checker after the page content. -->
<script
    src="https://divonbriesen.github.io/teaching/tools/standards-check.js"
    defer
></script>

</body>

</html>

