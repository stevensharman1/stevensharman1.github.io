
<?php
require_once 'functions.php';
require_once 'config_db.php';

$error = '';
$flash = getFlash();
$username = '';

// Already logged-in visitors can go directly to their dashboard.
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

// Process login form submissions.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    error_log('VACATION LOGIN: POST received');

    verifyCsrf();

    error_log('VACATION LOGIN: CSRF passed');

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        try {
            $statement = $pdo->prepare(
                'SELECT * FROM vacation_users WHERE username = ?'
            );

            $statement->execute([$username]);
            $user = $statement->fetch();

            if (
                $user &&
                password_verify($password, $user['password_hash'])
            ) {
                // Regenerate the session ID after successful authentication.
                session_regenerate_id(false);

                // Store the authenticated user's information.
                $_SESSION['vacations_user_id'] = (int)$user['user_id'];
                $_SESSION['vacations_username'] = $user['username'];
                $_SESSION['vacations_first_name'] = $user['first_name'];

                setFlash('Welcome back, ' . $user['first_name'] . '!');

                // Save session data before redirecting.
                session_write_close();

                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Incorrect username or password.';
            }

        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'A database error occurred. Please try again.';
        }
    }
}

// Generate the form's CSRF token.
$token = csrfToken();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vacation Spots | Welcome Back</title>

    <link rel="stylesheet" href="styles/default.css">
    <script src="https://lint.page/kit/4d0fe3.js"></script>
</head>

<body>

<header>
    <h1>Vacation Spots</h1>

    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="register.php">Create Account</a>
    </nav>
</header>

<main class="container narrow">

    <h2>Welcome Back</h2>

    <p>Log in to manage your vacation collection.</p>

    <?php if ($flash !== ''): ?>
        <p class="notice"><?= h($flash) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p class="error"><?= h($error) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php" class="site-form">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= h($token) ?>"
        >

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            value="<?= h($username) ?>"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="current-password"
            required
        >

        <button type="submit">Log In</button>

    </form>

    <!-- Temporary session diagnostic. Remove after testing. -->
    <p>Session ID: <?= h(session_id()) ?></p>

    <p>
        Don't have an account?
        <a href="register.php">Create one here.</a>
    </p>

</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman &copy; 2026</p>
</footer>

<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>

</body>
</html>
