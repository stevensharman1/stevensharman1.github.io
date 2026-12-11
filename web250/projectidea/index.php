
<?php
// Project Idea page for WEB250.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Steven Sharman’s Sneaky Snake ✦ WEB250 ✦ Project Idea</title>

    <!-- Main WEB250 stylesheet shared by the website. -->
    <link rel="stylesheet" href="../styles/default.css">

    <link rel="icon" href="../images/favicon.svg" type="image/svg+xml">

    <!-- Accumulus validator -->
    <script src="https://lint.page/kit/4d0fe3.js"
            crossorigin="anonymous"></script>
</head>

<body>

<?php include '../components/header.php'; ?>

<!-- The container class groups the main project content into one layout area. -->
<main class="container">

    <h2>Project Idea</h2>

    <h3>Vacation Spots Collection</h3>

    <!-- The vacation-image class identifies and styles the project destination image. -->
    <img
        class="vacation-image"
        src="../images/vacation-spots.jpg"
        alt="Tropical vacation destination with a beach and ocean"
        width="600"
        height="400"
    >

    <p>
        This project will allow users to create accounts and maintain
        a personal collection of vacation destinations they would like
        to visit or have already visited.
    </p>

    <h3>General Features</h3>

    <ul>
        <li>Visitors can register for a new account.</li>
        <li>Registered users can log in and log out.</li>
        <li>Users can add vacation destinations to their collection.</li>
        <li>Users can view their saved vacation destinations.</li>
        <li>Users can edit destination information.</li>
        <li>Users can delete destinations from their collection.</li>
        <li>Each user can manage only their own vacation destinations.</li>
    </ul>

    <h3>Database Structure</h3>

    <p>
        The project will use a user table containing user IDs,
        usernames, and securely hashed passwords. A second table
        will store vacation destinations associated with each user.
    </p>

    <h3>Access and Permissions</h3>

    <p>
        Anyone can create an account. Visitors who are not logged in
        cannot modify vacation collections. Logged-in users can perform
        CRUD operations on their own saved destinations.
    </p>

    <h3>Project Link</h3>

    <p>
        <a href="../vacations/index.php">Open the Vacation Spots Project</a>
    </p>

    <h3>Testing Information</h3>

    <p>
        The instructor can create an account using the registration
        feature. No preset login credentials are required.
    </p>

</main>

<?php include '../components/footer.php'; ?>

<!-- Vicunadator standards validator -->
<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js"
        defer></script>

</body>
</html>
