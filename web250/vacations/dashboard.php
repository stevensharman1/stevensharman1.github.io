
<?php
require_once 'functions.php';
require_once 'config_db.php';

requireLogin();

$statement = $pdo->prepare(
    'SELECT * FROM vacation_spots
     WHERE user_id = ?
     ORDER BY created_at DESC'
);

$statement->execute([currentUserId()]);
$spots = $statement->fetchAll();

$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vacation Spots | My Vacation Collection</title>

    <link rel="stylesheet" href="styles/default.css">
    <script src="https://lint.page/kit/4d0fe3.js"></script>
</head>

<body>

<header>
    <h1>Vacation Spots</h1>

    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>
        <a href="add_spot.php">Add a Spot</a>
        <a href="logout.php">Log Out</a>
    </nav>
</header>

<main class="container">

    <h2>My Vacation Collection</h2>

    <p>
        Welcome,
        <?= h($_SESSION['vacations_first_name'] ?? 'Traveler') ?>!
        Here you can manage your saved destinations.
    </p>

    <?php if ($flash !== ''): ?>
        <p class="notice"><?= h($flash) ?></p>
    <?php endif; ?>

    <p>
        <a class="button-link" href="add_spot.php">
            Add Vacation Spot
        </a>
    </p>

    <?php if (!$spots): ?>

        <p>You haven't added any destinations yet.</p>

    <?php else: ?>

        <div class="spot-grid">

            <?php foreach ($spots as $spot): ?>

                <article class="spot-card">

                    <h3><?= h($spot['spot_name']) ?></h3>

                    <p class="location">
                        <?= h($spot['city']) ?>,
                        <?= h($spot['country']) ?>
                    </p>

                    <?php if ($spot['visit_date']): ?>
                        <p>
                            <strong>Visit Date:</strong>
                            <?= h($spot['visit_date']) ?>
                        </p>
                    <?php endif; ?>

                    <?php if ($spot['rating'] !== null): ?>
                        <p>
                            <strong>Rating:</strong>
                            <?= (int)$spot['rating'] ?>/5
                        </p>
                    <?php endif; ?>

                    <?php if ($spot['notes']): ?>
                        <p><?= nl2br(h($spot['notes'])) ?></p>
                    <?php endif; ?>

                    <a href="edit_spot.php?id=<?= (int)$spot['spot_id'] ?>">
                        Edit
                    </a>

                    <form
                        method="post"
                        action="delete_spot.php"
                        class="inline-form"
                        onsubmit="return confirm('Delete this vacation spot?');"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= h(csrfToken()) ?>"
                        >

                        <input
                            type="hidden"
                            name="spot_id"
                            value="<?= (int)$spot['spot_id'] ?>"
                        >

                        <button type="submit" class="danger-button">
                            Delete
                        </button>

                    </form>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman &copy; 2026</p>
</footer>

<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>

</body>
</html>
