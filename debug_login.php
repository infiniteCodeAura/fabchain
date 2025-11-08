<?php
session_start();
include("connection.php");

echo "<h2>Debug Login Information</h2>";

// Check what users exist in the database
$users_sql = "SELECT id, name, email, password FROM customer_register";
$users_result = mysqli_query($conn, $users_sql);

echo "<h3>Users in database:</h3>";
if ($users_result && mysqli_num_rows($users_result) > 0) {
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th></tr>";
    while ($user = mysqli_fetch_assoc($users_result)) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['password'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found in database</p>";
}

// Test login directly
if (isset($_POST['test_login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    echo "<h3>Testing login with:</h3>";
    echo "<p>Email: " . $email . "</p>";
    echo "<p>Password: " . $password . "</p>";
    
    $sql = "SELECT * FROM customer_register WHERE email='$email' AND password='$password'";
    echo "<p>SQL Query: " . $sql . "</p>";
    
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        echo "<p>Rows found: " . mysqli_num_rows($result) . "</p>";
        
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            echo "<p>✅ Login SUCCESS - User found:</p>";
            echo "<pre>";
            print_r($user);
            echo "</pre>";
        } else {
            echo "<p>❌ Login FAILED - No user found with these credentials</p>";
        }
    } else {
        echo "<p>❌ Query failed: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug Login</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { margin: 20px 0; }
        td, th { padding: 8px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <h3>Test Login Form</h3>
    <form method="POST">
        <input type="text" name="email" placeholder="Enter email" required>
        <input type="password" name="password" placeholder="Enter password" required>
        <button type="submit" name="test_login">Test Login</button>
    </form>
</body>
</html>