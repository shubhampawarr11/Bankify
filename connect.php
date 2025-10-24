<?php
error_reporting(E_ALL);  
ini_set('display_errors', 1);

$host = 'localhost';       // MySQL server
$user = 'root';            // Default username for XAMPP
$password = '';            // Default password is empty for XAMPP
$dbname = 'banking_system';  // Database name

// MySQL Connection
$conn = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Connected successfully to the database!";
}
?>
