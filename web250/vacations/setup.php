<?php
require_once 'config_db.php';

try {

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vacation_users (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            first_name VARCHAR(60) NOT NULL,
            last_name VARCHAR(60) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vacation_spots (
            spot_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            spot_name VARCHAR(120) NOT NULL,
            city VARCHAR(80) NOT NULL,
            country VARCHAR(80) NOT NULL,
            visit_date DATE NULL,
            rating TINYINT UNSIGNED NULL,
            notes TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id)
                REFERENCES vacation_users(user_id)
                ON DELETE CASCADE
        )
    ");

    $message = "Database setup completed successfully.";

} catch (PDOException $error) {
    error_log($error->getMessage());
    $message = "Database setup failed.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacation Spots | Database Setup</title>
    <link rel="stylesheet" href="styles/default.css">
    <script src="https://lint.page/kit/4d0fe3.js"></script>
</head>
<body>

<header>
    <h1>Vacation Spots</h1>
</header>

<main>
    <h2>Database Setup</h2>

    <p><?= htmlspecialchars($message) ?></p>

    <a href="index.php">Return Home</a>
</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman &copy; 2026</p>
</footer>

<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>
</body>
</html>
