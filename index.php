<?php
// Error reporting for debugging
error_reporting(E_ALL);  
ini_set('display_errors', 1);

// Include connection file
include('connect.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banking System</title>
</head>
<body>
    <h1>Welcome to the Banking System</h1>

    <!-- Account Creation Form -->
    <form action="create_account.php" method="POST">
        <label for="name">Account Holder Name:</label>
        <input type="text" id="name" name="account_holder_name" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="phone">Phone Number:</label>
        <input type="text" id="phone" name="phone_number" required><br>

        <label for="balance">Initial Deposit:</label>
        <input type="number" id="balance" name="balance" required><br>

        <input type="submit" value="Create Account">
    </form>
</body>
</html>
