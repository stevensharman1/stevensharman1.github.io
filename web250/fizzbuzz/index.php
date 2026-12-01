<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Steven Sharman's Sneaky Snake ✦ WEB250 ✦ FizzBuzz!</title>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="styles/default.css">

    <link rel="icon"
          href="../images/favicon.svg"
          type="image/svg+xml">

    <!-- Accumulus -->
    <script src="https://lint.page/kit/4d0fe3.js"
            crossorigin="anonymous"></script>
</head>

<body>

<header>

    <h1>Steven Sharman's Sneaky Snake ✦ WEB250</h1>

    <!--
        The site-logo class sizes and centers the shared mascot logo.
    -->
    <img src="../images/favicon.svg"
         alt="Sneaky Snake logo"
         class="site-logo">

    <nav>
        <a href="../">WEB250 Home</a> |
        <a href="index.php">FizzBuzz!</a>
    </nav>

</header>

<main>

    <h2>FizzBuzz!</h2>

    <!--
        The fizzbuzz-image class sizes the assignment image.
        This image identifies the FizzBuzz assignment page.
    -->
    <img src="images/fizzbuzz.png"
         alt="FizzBuzz assignment graphic"
         class="fizzbuzz-image">

    <!--
        The fizzbuzz-form class styles the form.
        The fizzBuzzForm id allows JavaScript to process submissions.
    -->
    <form id="fizzBuzzForm"
          class="fizzbuzz-form">

        <!--
            This div uses the form-row class to keep name fields on one row.
        -->
        <div class="form-row">

            <label for="firstName">
                First Name
                <input type="text"
                       id="firstName"
                       value="Steven"
                       required>
            </label>

            <label for="middleInitial">
                Middle Initial
                <input type="text"
                       id="middleInitial"
                       value="S"
                       maxlength="1">
            </label>

            <label for="lastName">
                Last Name
                <input type="text"
                       id="lastName"
                       value="Sharman"
                       required>
            </label>

        </div>

        <!--
            This div uses the form-row class to group the count inputs.
        -->
        <div class="form-row">

            <label for="defaultWord">
                Default Word
                <input type="text"
                       id="defaultWord"
                       value="Snake">
            </label>

            <label for="count">
                Count
                <input type="number"
                       id="count"
                       value="111"
                       min="1">
            </label>

        </div>

        <!--
            This div uses the form-row class to group words and divisors.
        -->
        <div class="form-row">

            <label for="word1">
                Word 1
                <input type="text"
                       id="word1"
                       value="Sneaky">
            </label>

            <label for="divisor1">
                Divisor 1
                <input type="number"
                       id="divisor1"
                       value="3"
                       min="1">
            </label>

            <label for="word2">
                Word 2
                <input type="text"
                       id="word2"
                       value="Snake">
            </label>

            <label for="divisor2">
                Divisor 2
                <input type="number"
                       id="divisor2"
                       value="5"
                       min="1">
            </label>

            <label for="word3">
                Word 3
                <input type="text"
                       id="word3"
                       value="Hiss">
            </label>

            <label for="divisor3">
                Divisor 3
                <input type="number"
                       id="divisor3"
                       value="7"
                       min="1">
            </label>

        </div>

        <button type="submit">
            Generate Results
        </button>

    </form>

    <!--
        The results id allows JavaScript to insert generated output.
    -->
    <section id="results">

        <h3 class="results-heading">
            Results
        </h3>

    </section>

</main>

<footer>

    <p>
        <em>
            "Slow and steady in quality, fast in learning."
        </em>
    </p>

    <p>
        Page built by Steven Sharman's Sneaky Snake.
    </p>

    <p>
        WEB250 Web Development - FizzBuzz!
    </p>

    <p>
        <a href="https://validator.w3.org/check?uri=referer"
           target="_blank"
           rel="noopener">
            HTML Validator
        </a>
        |
        <a href="https://jigsaw.w3.org/css-validator/check/referer"
           target="_blank"
           rel="noopener">
            CSS Validator
        </a>
    </p>

</footer>

<script src="scripts/fizzbuzz.js"></script>

<!-- Vicunadator -->
<script src="https://divonbriesen.github.io/teaching/tools/standards-check.js"
        defer></script>

</body>
</html>
