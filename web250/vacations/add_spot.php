
<?php
require_once 'functions.php';
require_once 'config_db.php';

// Only logged-in users can add vacation spots.
requireLogin();

$error = '';

$name = '';
$city = '';
$country = '';
$date = '';
$ratingInput = '';
$notes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $name = trim($_POST['spot_name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $date = trim($_POST['visit_date'] ?? '');
    $ratingInput = $_POST['rating'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '' || $city === '' || $country === '') {
        $error = 'Please complete all required fields.';

    } elseif (!validDateOrBlank($date)) {
        $error = 'Please enter a valid visit date.';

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
            $rating = $ratingInput === ''
                ? null
                : (int)$ratingInput;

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

            setFlash('Vacation spot added successfully.');

            header('Location: dashboard.php');
            exit;

        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'There was a database error while saving your vacation spot.';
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

    <p>
        Save another destination to your personal vacation collection.
    </p>

    <?php if ($error !== ''): ?>
        <p class="error"><?= h($error) ?></p>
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

<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>

</body>
</html>
