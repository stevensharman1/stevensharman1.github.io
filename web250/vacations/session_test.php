
<?php
require_once 'functions.php';

header('Content-Type: text/plain; charset=utf-8');

echo "SESSION DIAGNOSTIC\n";
echo "------------------\n";

echo "Session name: " . session_name() . "\n";
echo "Session ID: " . session_id() . "\n";
echo "Session status: " . session_status() . "\n";

echo "\nLogin status: ";
echo isLoggedIn() ? "LOGGED IN\n" : "NOT LOGGED IN\n";

echo "\nUser ID: ";
echo $_SESSION['vacations_user_id'] ?? 'NOT FOUND';

echo "\n\nSession contents:\n";
print_r($_SESSION);

echo "\nCookie received:\n";
echo $_COOKIE['VACATIONSESSID'] ?? 'NO COOKIE RECEIVED';
?>
