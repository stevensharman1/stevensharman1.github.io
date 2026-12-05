
<?php
require_once 'functions.php';
require_once 'config_db.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

verifyCsrf();

$spotId = filter_input(INPUT_POST, 'spot_id', FILTER_VALIDATE_INT);

if ($spotId) {

    // Only the owner of the vacation spot can delete it.
    $statement = $pdo->prepare(
        'DELETE FROM vacation_spots
         WHERE spot_id = ? AND user_id = ?'
    );

    $statement->execute([$spotId, currentUserId()]);
}

setFlash('Vacation spot deleted, if it belonged to your account.');

header('Location: dashboard.php');
exit;

