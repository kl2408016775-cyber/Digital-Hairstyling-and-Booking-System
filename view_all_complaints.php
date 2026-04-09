<?php
session_start();

// 1. Database Connection Settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "complaint_system_db";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// 2. Security Check: Must be Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$page_title = "Admin: All Complaints Overview";

// 3. SQL Query to fetch all complaints, including who submitted and who is assigned
$sql = "SELECT c.*, u_user.username AS submitted_by, u_tech.username AS technician_name
        FROM complaints c 
        JOIN users u_user ON c.user_id = u_user.id 
        LEFT JOIN users u_tech ON c.technician_id = u_tech.id 
        ORDER BY c.created_at DESC";

$result = mysqli_query($conn, $sql);
$complaints = mysqli_fetch_all($result, MYSQLI_ASSOC);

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
        .header { background-color: #004d40; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .header a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background-color: #dc3545; }
        .container { max-width: 95%; margin: 20px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-Pending { color: orange; font-weight: bold; }
        .status-InProgress { color: blue; font-weight: bold; }
        .status-Resolved { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin: Complaint Overview</h1>
        <a href="dashboard_admin.php">Back to Dashboard</a>
    </div>

    <div class="container">
        <h2><?php echo $page_title; ?></h2>
        
        <?php if (empty($complaints)): ?>
            <p>No complaints found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Submitted By</th>
                        <th>Location</th>
                        <th>Assigned Technician</th>
                        <th>Current Status</th>
                        <th>Date Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['id']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['submitted_by']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['location'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($complaint['technician_name'] ?: 'Not Assigned'); ?></td>
                            <td>
                                <span class="status-<?php echo str_replace(' ', '', $complaint['status']); ?>">
                                    <?php echo htmlspecialchars($complaint['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date("Y-m-d H:i", strtotime($complaint['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>