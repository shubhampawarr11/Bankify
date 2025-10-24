<?php
// Error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database connection
include('connect.php');

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $account_holder_name = mysqli_real_escape_string($conn, $_POST['account_holder_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $balance = mysqli_real_escape_string($conn, $_POST['balance']);

    // Insert data into accounts table
    $query = "INSERT INTO accounts (account_holder_name, email, phone_number, balance) 
              VALUES ('$account_holder_name', '$email', '$phone_number', '$balance')";

    if (mysqli_query($conn, $query)) {
        echo "Account created successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Created</title>
</head>
<body>
    <h1>Account Created Successfully</h1>
    <a href="index.php">Go back to Home</a>
</body>
</html>
