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

// 2. Security Check: Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$page_title = ($user_role === 'admin') ? "All Complaint Statuses" : "Your Complaint Statuses";

// 3. Define SQL Query based on role
if ($user_role === 'admin') {
    // Admin sees all complaints, join with users table to show who submitted it
    $sql = "SELECT c.*, u.username 
            FROM complaints c 
            JOIN users u ON c.user_id = u.id 
            ORDER BY c.created_at DESC";
} else {
    // User only sees their own complaints
    $sql = "SELECT * FROM complaints WHERE user_id = '$user_id' ORDER BY created_at DESC";
}

$result = mysqli_query($conn, $sql);
$complaints = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_free_result($result);
mysqli_close($conn); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; margin: 0; padding: 0; }
        .header { background-color: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background-color: #007bff; }
        .header a:hover { background-color: #0056b3; }
        .container { max-width: 90%; margin: 20px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-Pending { color: orange; font-weight: bold; }
        .status-In { color: blue; font-weight: bold; } /* Added custom class for In Progress */
        .status-Resolved { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo $page_title; ?></h1>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <div class="container">
        <?php if (empty($complaints)): ?>
            <p>No complaints found.</p>
            <?php if ($user_role === 'user'): ?>
                <a href="submit_complaint.php">Click here to submit your first complaint.</a>
            <?php endif; ?>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <?php if ($user_role === 'admin'): ?>
                            <th>Submitted By</th>
                        <?php endif; ?>
                        <th>Location</th>
                        <th>Date Submitted</th>
                        <th>Status</th>
                        </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['id']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                            <?php if ($user_role === 'admin'): ?>
                                <td><?php echo htmlspecialchars($complaint['username']); ?></td>
                            <?php endif; ?>
                            <td><?php echo htmlspecialchars($complaint['location'] ?: 'N/A'); ?></td>
                            <td><?php echo date("Y-m-d H:i", strtotime($complaint['created_at'])); ?></td>
                            <td>
                                <span class="status-<?php echo str_replace(' ', '', $complaint['status']); ?>">
                                    <?php echo htmlspecialchars($complaint['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>