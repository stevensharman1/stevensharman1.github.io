
<?php
// Reuse the shared WEB250 site header and navigation.
include_once __DIR__ . '/../components/header.php';
?>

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
    </section>

    <section>
        <h3>General Features</h3>

        <ul>
            <li>
                <strong>User Registration:</strong>
                Anyone can create an account using their first name,
                last name, username, and password.
            </li>

            <li>
                <strong>User Login:</strong>
                Registered users can log in to access their
                personal vacation collection.
            </li>

            <li>
                <strong>Create:</strong>
                Users can add vacation destinations with a name,
                city, country, visit date, rating, and notes.
            </li>

            <li>
                <strong>Read:</strong>
                Users can view their saved destinations.
            </li>

            <li>
                <strong>Update:</strong>
                Users can edit destinations in their own collection.
            </li>

            <li>
                <strong>Delete:</strong>
                Users can remove destinations from their collection.
            </li>

            <li>
                <strong>Security:</strong>
                Passwords are securely hashed. Users must be logged
                in to manage their destinations.
            </li>
        </ul>
    </section>

    <section>
        <h3>Database Structure</h3>

        <p>The project uses two database tables:</p>

        <ul>
            <li>
                <strong>vacation_users:</strong>
                Stores user IDs, usernames, password hashes,
                first names, and last names.
            </li>

            <li>
                <strong>vacation_spots:</strong>
                Stores destination names, cities, countries,
                visit dates, ratings, notes, and the user ID
                associated with each destination.
            </li>
        </ul>
    </section>

    <section>
        <h3>User Permissions</h3>

        <p>
            Anyone can register for an account. Authenticated
            users can create, view, edit, and delete their own
            vacation destinations. Users cannot modify or
            delete destinations belonging to other accounts.
        </p>
    </section>

    <section>
        <h3>Testing Information</h3>

        <p>
            There are no preset testing accounts. The instructor
            can create an account through the registration page.
        </p>

        <ul>
            <li>Registration: Open to everyone.</li>
            <li>Login: Requires a registered account.</li>
            <li>Testing: Add, edit, and delete vacation destinations.</li>
        </ul>
    </section>

    <section>
        <h3>Project Starting Page</h3>

        <p>
            <a href="../vacations/index.php">
                Visit the Vacation Spots Project
            </a>
        </p>
    </section>

</main>

<?php
// Reuse the shared WEB250 site footer.
include_once __DIR__ . '/../components/footer.php';
?>
