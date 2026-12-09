
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sam's Used Cars - Car Saved</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Sam's Used Cars</h1>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("<p>Please submit the Add Vehicle form.</p>
    <a href='formEnterCar.php'>Add a Vehicle</a>");
}

$VIN = trim($_POST['VIN'] ?? '');
$YEAR = (int)($_POST['YEAR'] ?? 0);
$Make = trim($_POST['Make'] ?? '');
$Model = trim($_POST['Model'] ?? '');
$TRIM = trim($_POST['TRIM'] ?? '');
$EXT_COLOR = trim($_POST['EXT_COLOR'] ?? '');
$INT_COLOR = trim($_POST['INT_COLOR'] ?? '');

$ASKING_PRICE = $_POST['ASKING_PRICE'] ?? '';
$SALE_PRICE = $_POST['SALE_PRICE'] ?? '0';
$PURCHASE_PRICE = $_POST['PURCHASE_PRICE'] ?? '0';

$MILEAGE = (int)($_POST['MILEAGE'] ?? 0);
$TRANSMISSION = trim($_POST['TRANSMISSION'] ?? '');

$PURCHASE_DATE = $_POST['PURCHASE_DATE'] ?? '';
$SALE_DATE = $_POST['SALE_DATE'] ?? '';

$errors = [];

if (strlen($VIN) !== 17) {
    $errors[] = "VIN must contain exactly 17 characters.";
}

if ($YEAR < 1900) {
    $errors[] = "Enter a valid vehicle year.";
}

if ($Make === '' || $Model === '') {
    $errors[] = "Make and Model are required.";
}

if ($ASKING_PRICE === '' || !is_numeric($ASKING_PRICE) || $ASKING_PRICE < 0) {
    $errors[] = "Enter a valid asking price.";
}

if (!is_numeric($SALE_PRICE) || $SALE_PRICE < 0) {
    $errors[] = "Enter a valid sale price.";
}

if (!is_numeric($PURCHASE_PRICE) || $PURCHASE_PRICE < 0) {
    $errors[] = "Enter a valid purchase price.";
}

if ($MILEAGE < 0) {
    $errors[] = "Enter valid mileage.";
}

if (!empty($errors)) {
    echo "<h2>Please correct these fields:</h2><ul>";

    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }

    echo "</ul>";
    exit("<a href='formEnterCar.php'>Return to Add Vehicle</a>");
}

$ASKING_PRICE = (float)$ASKING_PRICE;
$SALE_PRICE = (float)$SALE_PRICE;
$PURCHASE_PRICE = (float)$PURCHASE_PRICE;

$PURCHASE_DATE = ($PURCHASE_DATE === '') ? null : $PURCHASE_DATE;
$SALE_DATE = ($SALE_DATE === '') ? null : $SALE_DATE;

require_once 'db.php';

if (!isset($mysqli) || $mysqli->connect_error) {
    exit("<p>Database connection failed.</p>");
}

$query = "INSERT INTO inventory (
    VIN, YEAR, Make, Model, TRIM, EXT_COLOR, INT_COLOR,
    ASKING_PRICE, SALE_PRICE, PURCHASE_PRICE, MILEAGE,
    TRANSMISSION, PURCHASE_DATE, SALE_DATE
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $mysqli->prepare($query);

if (!$stmt) {
    exit("<p>Database error: " .
    htmlspecialchars($mysqli->error) . "</p>");
}

$stmt->bind_param(
    "issssssdddisss",
    $VIN,
    $YEAR,
    $Make,
    $Model,
    $TRIM,
    $EXT_COLOR,
    $INT_COLOR,
    $ASKING_PRICE,
    $SALE_PRICE,
    $PURCHASE_PRICE,
    $MILEAGE,
    $TRANSMISSION,
    $PURCHASE_DATE,
    $SALE_DATE
);

if ($stmt->execute()) {
    echo "<h2>Vehicle Successfully Added!</h2>";
    echo "<p>You added " .
    htmlspecialchars("$YEAR $Make $Model") .
    " to the inventory.</p>";
} else {
    echo "<h2>Vehicle Could Not Be Added</h2>";
    echo "<p>" . htmlspecialchars($stmt->error) . "</p>";
}

$stmt->close();
$mysqli->close();
?>

<p><a href="formEnterCar.php">Add Another Vehicle</a></p>
<p><a href="ViewCarsWithStyle2.php">View Current Inventory</a></p>
<p><a href="index.php">Home</a></p>

</body>
</html>
