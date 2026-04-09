<?php
session_start(); // Start the session

// 1. Database Connection Settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "complaint_system_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = '';

// 2. If user is already logged in, redirect based on their stored role
if (isset($_SESSION['user_id'])) {
    mysqli_close($conn);
    // NEW REDIRECTION LOGIC
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

// 3. Process login data upon form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    
    // Sanitize input
    $input_username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $input_password = $_POST['password'];

    // ... (Validation and DB query remain the same) ...

    $sql = "SELECT id, password, role FROM users WHERE username = '$input_username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($input_password, $user['password'])) {
        
        // Login successful: Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $input_username;
        $_SESSION['role'] = $user['role']; 

        // 4. LOGIK PENGALIHAN UTAMA SELEPAS LOGIN
        mysqli_free_result($result);
        mysqli_close($conn); 
        
        if ($user['role'] === 'admin') {
            header("Location: dashboard_admin.php");
        } elseif ($user['role'] === 'technician') {
            header("Location: dashboard_technician.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
        
    } else {
        $message = '<p class="error">Invalid Username or Password.</p>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); width: 300px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input[type="text"], input[type="password"], select { width: 100%; padding: 10px; margin: 8px 0 15px 0; display: inline-block; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #337ab7; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background-color: #286090; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .success { color: green; text-align: center; margin-bottom: 10px; }
        .register-link { display: block; text-align: center; margin-top: 15px; color: #337ab7; text-decoration: none; }
        .register-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Log In</h2>
        <?php 
        if (isset($_GET['registered']) && $_GET['registered'] == 'true') {
            echo '<p class="success">Registration successful! Please log in.</p>';
        }
        echo $message; 
        ?>
        
        <form method="POST" action="login.php">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="login">Log In</button>
        </form>
        <a href="register.php" class="register-link">Don't have an account? Register here.</a>
    </div>
</body>
</html>