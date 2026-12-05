<?php
require_once 'functions.php';
require_once 'config_db.php';

$sql = "
    SELECT s.*, u.first_name, u.last_name
    FROM vacation_spots s
    JOIN vacation_users u ON s.user_id = u.user_id
    ORDER BY s.created_at DESC
";

$spots = $pdo->query($sql)->fetchAll();
$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacation Spots | Home</title>
    <link rel="stylesheet" href="styles/default.css">
    <script src="https://lint.page/kit/4d0fe3.js"></script>
</head>
<body>

<header>
    <h1>Vacation Spots</h1>

    <nav aria-label="Main navigation">
        <a href="index.php">Home</a>

        <?php if (isLoggedIn()): ?>
            <a href="dashboard.php">My Dashboard</a>
            <a href="add_spot.php">Add a Spot</a>
            <a href="logout.php">Log Out</a>
        <?php else: ?>
            <a href="register.php">Create Account</a>
            <a href="login.php">Log In</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">

    <section class="intro">
        <h2>Explore Vacation Spots</h2>

        <p>
            Discover new destinations, keep track of places
            you have visited, and share your favorite vacation spots.
        </p>

        <?php if (!isLoggedIn()): ?>
            <a class="button-link" href="register.php">Create an Account</a>
        <?php else: ?>
            <a class="button-link" href="add_spot.php">Add a Vacation Spot</a>
        <?php endif; ?>
    </section>

    <?php if ($flash): ?>
        <p class="notice"><?= h($flash) ?></p>
    <?php endif; ?>

    <section>
        <h2>Community Vacation Spots</h2>

        <?php if (!$spots): ?>

            <p>No vacation spots have been added yet.</p>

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

                        <p class="contributor">
                            Added by
                            <?= h($spot['first_name'] . ' ' . $spot['last_name']) ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman &copy; 2026</p>
</footer>

<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>
</body>
</html>
