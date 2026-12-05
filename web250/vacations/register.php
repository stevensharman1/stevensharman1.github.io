
<?php
require_once 'functions.php';
require_once 'config_db.php';

$error = '';

$firstName = '';
$lastName = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (
        $firstName === '' ||
        $lastName === '' ||
        $username === '' ||
        $password === ''
    ) {
        $error = 'Please complete all required fields.';
    } elseif (strlen($username) > 50) {
        $error = 'Username cannot exceed 50 characters.';
    } elseif (strlen($firstName) > 60 || strlen($lastName) > 60) {
        $error = 'First and last names cannot exceed 60 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        try {
            // Check for an existing username before creating the account.
            $check = $pdo->prepare(
                'SELECT user_id FROM vacation_users WHERE username = ?'
            );

            $check->execute([$username]);

            if ($check->fetch()) {
                $error = 'That username is already in use. Please choose another.';
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO vacation_users
                    (username, password_hash, first_name, last_name)
                    VALUES (?, ?, ?, ?)'
                );

                $statement->execute([
                    $username,
                    password_hash($password, PASSWORD_DEFAULT),
                    $firstName,
                    $lastName
                ]);

                setFlash('Your account was created successfully. You can now log in.');

                header('Location: login.php');
                exit;
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            if ($exception->getCode() === '23000') {
                $error = 'That username is already in use. Please choose another.';
            } else {
                $error = 'A database error occurred while creating your account.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vacation Spots | Create Your Account</title>

    <link rel="stylesheet" href="styles/default.css">

    <script src="https://lint.page/kit/4d0fe3.js"></script>
</head>

<body>

<header>
    <h1>Vacation Spots</h1>

    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="login.php">Log In</a>
    </nav>
</header>

<main class="container narrow">

    <h2>Create Your Account</h2>

    <p>
        Join Vacation Spots and start building your personal
        collection of favorite destinations.
    </p>

    <?php if ($error !== ''): ?>
        <p class="error"><?= h($error) ?></p>
    <?php endif; ?>

    <form method="post" action="register.php" class="site-form">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= h(csrfToken()) ?>"
        >

        <label for="first_name">First Name</label>
        <input
            type="text"
            id="first_name"
            name="first_name"
            maxlength="60"
            value="<?= h($firstName) ?>"
            required
        >

        <label for="last_name">Last Name</label>
        <input
            type="text"
            id="last_name"
            name="last_name"
            maxlength="60"
            value="<?= h($lastName) ?>"
            required
        >

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            maxlength="50"
            value="<?= h($username) ?>"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="new-password"
            required
        >

        <label for="confirm_password">Confirm Password</label>
        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            autocomplete="new-password"
            required
        >

        <button type="submit">Create Account</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Log in here.</a>
    </p>

</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman &copy; 2026</p>
</footer>

<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>

</body>
</html>
