
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Steven Sharman’s Sneaky Snake ✦ WEB250 ✦ Project Idea</title>

    <link rel="stylesheet" href="../styles/default.css">

    <!-- Required course validator. -->
    <script src="https://lint.page/kit/4d0fe3.js"></script>
</head>

<body>

<header>
    <h1>Steven Sharman’s Sneaky Snake ✦ WEB250</h1>

    <nav aria-label="Main navigation">
        <a href="../index.php">WEB250 Home</a>
        <a href="../index.php?page=introduction">Introduction</a>
        <a href="../index.php?page=contract">Contract</a>
        <a href="../index.php?page=about">About</a>
    </nav>
</header>

<main class="container">

    <h2>Project Idea: Vacation Spots</h2>

    <section>
        <h3>Project Overview</h3>

        <p>
            My project is called Vacation Spots. It is a website
            where users can create accounts and build their own
            collections of vacation destinations. Users can save
            places they have visited or want to visit in the future.
        </p>

        <p>
            The website also allows visitors to browse vacation
            destinations that other users have shared.
        </p>
    </section>

    <section>
        <h3>General Features</h3>

        <ul>
            <li>
                <strong>User Registration:</strong>
                Anyone can create an account by providing their
                first name, last name, username, and password.
            </li>

            <li>
                <strong>User Login:</strong>
                Registered users can log in to access their
                personal vacation collection.
            </li>

            <li>
                <strong>Create:</strong>
                Logged-in users can add vacation destinations
                with a destination name, city, country, visit date,
                rating, and personal notes.
            </li>

            <li>
                <strong>Read:</strong>
                Users can view their own saved destinations.
                Visitors can also browse the public community
                vacation collection.
            </li>

            <li>
                <strong>Update:</strong>
                Users can edit destinations they have added
                to their own collection.
            </li>

            <li>
                <strong>Delete:</strong>
                Users can remove destinations from their own
                collection.
            </li>

            <li>
                <strong>Account Security:</strong>
                Passwords are securely hashed, and users must
                be logged in to manage their own destinations.
            </li>
        </ul>
    </section>

    <section>
        <h3>Database Structure</h3>

        <p>
            The project uses two database tables:
        </p>

        <ul>
            <li>
                <strong>vacation_users:</strong>
                Stores user IDs, usernames, password hashes,
                first names, and last names.
            </li>

            <li>
                <strong>vacation_spots:</strong>
                Stores each destination, its owner, city,
                country, visit date, rating, notes, and
                creation date.
            </li>
        </ul>
    </section>

    <section>
        <h3>User Permissions</h3>

        <p>
            Anyone can register for an account and browse
            publicly shared vacation destinations. Only
            authenticated users can create, edit, or delete
            destinations belonging to their own accounts and
            users cannot modify another person's collection.
        </p>
    </section>

    <section>
        <h3>Testing Information</h3>

        <p>
            There are no preset demonstration login credentials.
            Anyone can create a testing account using
            the public registration page.
        </p>

        <ul>
            <li><strong>Registration:</strong> Available to everyone.</li>
            <li><strong>Login:</strong> Requires a registered account.</li>
            <li><strong>Testing:</strong> Create an account and add,
                edit, and delete vacation destinations.</li>
        </ul>
    </section>

    <section>
        <h3>Project Starting Page</h3>

        <p>
            The completed project can be accessed using the link below:
        </p>

        <p>
            <a href="https://stevensharman1.wasmer.app/web250/vacations/index.php">
                Visit Vacation Spots
            </a>
        </p>
    </section>

</main>

<footer>
    <p>Designed by Sneaky Snake Productions</p>
    <p>Steven Sharman &copy; 2026</p>
</footer>

<!-- Required course standards validator. -->
<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js" defer></script>

</body>
</html>

