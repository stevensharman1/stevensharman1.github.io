
<?php
require_once 'functions.php';
require_once 'config_db.php';

requireLogin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrf();

    $name = trim($_POST['spot_name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $date = trim($_POST['visit_date'] ?? '');
    $ratingInput = $_POST['rating'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '' || $city === '' || $country === '') {
        $error = 'Complete the required fields.';
    } elseif (!validDateOrBlank($date)) {
        $error = 'Enter a valid date.';
    } elseif ($ratingInput !== '' &&
        (!ctype_digit((string)$ratingInput) ||
         (int)$ratingInput < 1 || (int)$ratingInput > 5)) {
        $error = 'Rating must be between 1 and 5.';
    } else {

        $rating = $ratingInput === '' ? null : (int)$ratingInput;

        $statement = $pdo->prepare(
            'INSERT INTO vacation_spots
            (user_id, spot_name, city, country, visit_date, rating, notes)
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
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacation Spots | Add Destination</title>
    <link rel="stylesheet" href="styles/default.css">
    <script src="https://lint.page/kit/4d0fe3.js"></script>
</head>
<body>

<header>
    <h1>Vacation Spots</h1>
    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="dashboard.php">My Dashboard</a>
    </nav>
</header>

<main class="container narrow">

    <h2>Add a Vacation Spot</h2>

    <p>Save another destination to your collection.</p>

    <?php if ($error): ?>
        <p class="error"><?= h($error) ?></p>
    <?php endif; ?>

    <form method="post" action="add_spot.php" class="site-form">

        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

        <label for="spot_name">Destination Name</label>
        <input type="text" id="spot_name" name="spot_name"
               maxlength="120" required>

        <label for="city">City</label>
        <input type="text" id="city" name="city"
               maxlength="80" required>

        <label for="country">Country</label>
        <input type="text" id="country" name="country"
               maxlength="80" required>

        <label for="visit_date">Visit Date</label>
        <input type="date" id="visit_date" name="visit_date">

        <label for="rating">Rating</label>
        <select id="rating" name="rating">
            <option value="">No Rating</option>
            <option value="1">1 / 5</option>
            <option value="2">2 / 5</option>
            <option value="3">3 / 5</option>
            <option value="4">4 / 5</option>
            <option value="5">5 / 5</option>
        </select>

        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="5"
                  maxlength="3000"></textarea>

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

