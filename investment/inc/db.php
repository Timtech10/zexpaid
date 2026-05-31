<?php
error_reporting(E_ALL); // Report all types of errors
// Display errors on the screen
ini_set('display_errors', 1); // Show errors in the browser

$servername = 'localhost'; // Replace with your server name
$username = 'zexpaids_zexpaids';     // Replace with your database username
$password = 'Server2021';  // Replace with your database password
$dbname = 'zexpaids_zexpaid';       // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>
