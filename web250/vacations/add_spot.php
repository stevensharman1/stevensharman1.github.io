<?php
/*
 * Vacation Spots - Add Destination
 * Allows authenticated users to add destinations to their collection.
 */

require_once 'functions.php';
require_once 'config_db.php';

// Record session information before checking authentication.
error_log(
    'VACATION ADD SPOT: Session status: ' . session_status()
);

error_log(
    'VACATION ADD SPOT: User ID: ' .
    (isset($_SESSION['vacations_user_id']) ? 'PRESENT' : 'MISSING')
);

error_log(
    'VACATION ADD SPOT: Session save path: ' . session_save_path()
);

error_log(
    'VACATION ADD SPOT: Session handler: ' .
    ini_get('session.save_handler')
);

// Require an authenticated user.
requireLogin();

$error = '';

$name = '';
$city = '';
$country = '';
$date = '';
$ratingInput = '';
$notes = '';

// Process the submitted destination form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Diagnostic information for the form submission.
    error_log('VACATION ADD POST: POST request received.');

    error_log(
        'VACATION ADD POST: User ID: ' .
        (isset($_SESSION['vacations_user_id']) ? 'PRESENT' : 'MISSING')
    );

    // Verify the submitted CSRF token.
    verifyCsrf();

    error_log('VACATION ADD POST: CSRF verification passed.');

    // Collect and clean form values.
    $name = trim($_POST['spot_name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $date = trim($_POST['visit_date'] ?? '');
    $ratingInput = $_POST['rating'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    // Validate required fields.
    if ($name === '' || $city === '' || $country === '') {

        $error = 'Please complete all required fields.';

    } elseif (!validDateOrBlank($date)) {

        $error = 'Please enter a valid date.';

    } elseif (
        $ratingInput !== '' &&
        (
            !ctype_digit((string)$ratingInput) ||
            (int)$ratingInput < 1 ||
            (int)$ratingInput > 5
        )
    ) {

        $error = 'Rating must be between 1 and 5.';

    } else {

        try {

            // Convert the rating into an integer or NULL.
            $rating = $ratingInput === ''
                ? null
                : (int)$ratingInput;

            // Insert the destination for the logged-in user.
            $statement = $pdo->prepare(
                'INSERT INTO vacation_spots
                (
                    user_id,
                    spot_name,
                    city,
                    country,
                    visit_date,
                    rating,
                    notes
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)'
            );

            $statement->execute([
                currentUserId(),
                $name,
                $city,
                $country,
                $date === '' ? null : $date,
                $rating,
                $notes
            ]);

            error_log('VACATION ADD POST: Database insert succeeded.');

            // Display a confirmation on the dashboard.
            setFlash('Vacation spot added successfully.');

            header('Location: dashboard.php');
            exit;

        } catch (PDOException $exception) {

            // Record the database error for troubleshooting.
            error_log(
                'VACATION ADD SPOT DATABASE ERROR: ' .
                $exception->getMessage()
            );

            $error = 'A database error occurred. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vacation Spots | Add a Vacation Spot</title>

    <link rel="stylesheet" href="styles/default.css">

    <!-- Accumulus validator. -->
    <script src="https://lint.page/kit/4d0fe3.js"></script>

</head>

<body>

<header>

    <h1>Vacation Spots</h1>

    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="dashboard.php">My Dashboard</a>
        <a href="logout.php">Log Out</a>
    </nav>

</header>

<main class="container narrow">

    <h2>Add a Vacation Spot</h2>

    <p>Save another destination to your collection.</p>

    <?php if ($error !== ''): ?>

        <p class="error">
            <?= h($error) ?>
        </p>

    <?php endif; ?>

    <form method="post" action="add_spot.php" class="site-form">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= h(csrfToken()) ?>"
        >

        <label for="spot_name">Destination Name</label>

        <input
            type="text"
            id="spot_name"
            name="spot_name"
            maxlength="120"
            value="<?= h($name) ?>"
            required
        >

        <label for="city">City</label>

        <input
            type="text"
            id="city"
            name="city"
            maxlength="80"
            value="<?= h($city) ?>"
            required
        >

        <label for="country">Country</label>

        <input
            type="text"
            id="country"
            name="country"
            maxlength="80"
            value="<?= h($country) ?>"
            required
        >

        <label for="visit_date">Visit Date</label>

        <input
            type="date"
            id="visit_date"
            name="visit_date"
            value="<?= h($date) ?>"
        >

        <label for="rating">Rating</label>

        <select id="rating" name="rating">

            <option value="">No Rating</option>

            <?php for ($i = 1; $i <= 5; $i++): ?>

                <option
                    value="<?= $i ?>"
                    <?= ((string)$ratingInput === (string)$i)
                        ? 'selected'
                        : '' ?>
                >
                    <?= $i ?> / 5
                </option>

            <?php endfor; ?>

        </select>

        <label for="notes">Notes</label>

        <textarea
            id="notes"
            name="notes"
            rows="5"
            maxlength="3000"
        ><?= h($notes) ?></textarea>

        <button type="submit">Save Destination</button>

    </form>

</main>

<footer>

    <p>Designed by Sneaky Snake Productions</p>

    <p>Steven Sharman &copy; 2026</p>

</footer>

<!-- Standards validator. -->
<script
    src="https://divonbriesen.github.io/teaching/tools/standards-check.js"
    defer
></script>

</body>

</html>
