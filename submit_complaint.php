<?php
session_start();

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

// 2. Security Check: Only logged-in users can access
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 3. Role Check: Only 'user' role can submit complaints (optional, but good practice)
if ($_SESSION['role'] !== 'user') {
    $message = '<p class="error">Access denied. Only general users can submit complaints.</p>';
} 
// 4. Process form submission
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_complaint'])) {
    
    // Sanitize and escape input
    $user_id = $_SESSION['user_id'];
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $location = mysqli_real_escape_string($conn, trim($_POST['location']));

    if (empty($title) || empty($description)) {
        $message = '<p class="error">Title and Description cannot be empty.</p>';
    } else {
        // Default status is 'Pending'
        $insert_sql = "INSERT INTO complaints (user_id, title, description, location) 
                       VALUES ('$user_id', '$title', '$description', '$location')";
        
        if (mysqli_query($conn, $insert_sql)) {
            $message = '<p class="success">Complaint submitted successfully! You will be redirected to view status shortly.</p>';
            // Redirect after a short delay
            header("refresh:3;url=view_complaint_status.php");
        } else {
            $message = '<p class="error">Submission Error: ' . mysqli_error($conn) . '</p>';
        }
    }
}

mysqli_close($conn); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit New Complaint</title>
    <link rel="stylesheet" href="style.css"> <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; margin: 0; padding: 0; }
        .header { background-color: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background-color: #007bff; }
        .header a:hover { background-color: #0056b3; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { resize: vertical; height: 150px; }
        button { background-color: #28a745; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        button:hover { background-color: #1e7e34; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .success { color: green; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Submit New Complaint</h1>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <div class="container">
        <?php echo $message; ?>
        
        <?php if ($_SESSION['role'] === 'user'): ?>
            <form method="POST" action="submit_complaint.php">
                
                <label for="title">Complaint Title:</label>
                <input type="text" id="title" name="title" required>

                <label for="description">Detailed Description:</label>
                <textarea id="description" name="description" required></textarea>

                <label for="location">Location/Address (Optional):</label>
                <input type="text" id="location" name="location">

                <button type="submit" name="submit_complaint">Submit Complaint</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>