
<?php
require_once 'functions.php';
require_once 'config_db.php';

requireLogin();

$spotId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$spotId) {
    header('Location: dashboard.php');
    exit;
}

$statement = $pdo->prepare(
    'SELECT * FROM vacation_spots
     WHERE spot_id = ? AND user_id = ?'
);

$statement->execute([$spotId, currentUserId()]);
$spot = $statement->fetch();

if (!$spot) {
    http_response_code(404);
    exit('Vacation spot not found.');
}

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
        $error = 'Complete all required fields.';
    } elseif (!validDateOrBlank($date)) {
        $error = 'Enter a valid date.';
    } elseif ($ratingInput !== '' &&
        (!ctype_digit((string)$ratingInput) ||
         (int)$ratingInput < 1 || (int)$ratingInput > 5)) {
        $error = 'Rating must be between 1 and 5.';
    } else {

        $rating = $ratingInput === '' ? null : (int)$ratingInput;

        $update = $pdo->prepare(
            'UPDATE vacation_spots
             SET spot_name = ?, city = ?, country = ?,
                 visit_date = ?, rating = ?, notes = ?
             WHERE spot_id = ? AND user_id = ?'
        );

        $update->execute([
            $name,
            $city,
            $country,
            $date === '' ? null : $date,
            $rating,
            $notes,
            $spotId,
            currentUserId()
        ]);

        setFlash('Vacation spot updated successfully.');

        header('Location: dashboard.php');
        exit;
    }

    $spot['spot_name'] = $name;
    $spot['city'] = $city;
    $spot['country'] = $country;
    $spot['visit_date'] = $date;
    $spot['rating'] = $ratingInput;
    $spot['notes'] = $notes;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacation Spots | Edit Destination</title>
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

    <h2>Edit Vacation Spot</h2>

    <?php if ($error): ?>
        <p class="error"><?= h($error) ?></p>
    <?php endif; ?>

    <form method="post"
          action="edit_spot.php?id=<?= (int)$spotId ?>"
          class="site-form">

        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">

        <label for="spot_name">Destination Name</label>
        <input type="text" id="spot_name" name="spot_name"
               maxlength="120" required
               value="<?= h($spot['spot_name']) ?>">

        <label for="city">City</label>
        <input type="text" id="city" name="city"
               maxlength="80" required
               value="<?= h($spot['city']) ?>">

        <label for="country">Country</label>
        <input type="text" id="country" name="country"
               maxlength="80" required
               value="<?= h($spot['country']) ?>">

        <label for="visit_date">Visit Date</label>
        <input type="date" id="visit_date" name="visit_date"
               value="<?= h($spot['visit_date'] ?? '') ?>">

        <label for="rating">Rating</label>
        <select id="rating" name="rating">
            <option value="">No Rating</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <option value="<?= $i ?>"
                    <?= ((string)($spot['rating'] ?? '') === (string)$i)
                        ? 'selected' : '' ?>>
                    <?= $i ?> / 5
                </option>
            <?php endfor; ?>
        </select>

        <label for="notes">Notes</label>
        <textarea id="notes" name="notes"
                  rows="5" maxlength="3000"><?= h($spot['notes'] ?? '') ?></textarea>

        <button type="submit">Save Changes</button>

    </form>

</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman &copy; 2026</p>
</footer>

<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>
</body>
</html>

