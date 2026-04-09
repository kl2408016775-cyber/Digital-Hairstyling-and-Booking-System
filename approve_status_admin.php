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

$message = '';
$page_title = "Admin: Approve Status Updates";

// 3. Process Status Approval (The Admin confirms the technician's update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_status'])) {
    $complaint_id = mysqli_real_escape_string($conn, $_POST['complaint_id']);
    
    // In a real system, you would check a staging status column here.
    // For this simple demo, 'approving' just means confirming the current non-Pending status.
    $message = '<p class="success">Complaint ID ' . $complaint_id . ' status has been **APPROVED** by Admin.</p>';
} 
// 4. Process Status REJECTION (Admin rejects the technician's update)
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reject_status'])) {
    $complaint_id = mysqli_real_escape_string($conn, $_POST['complaint_id']);
    
    // If rejected, set the status back to Pending (or create a specific "Rejected" status)
    $update_sql = "UPDATE complaints SET status = 'Pending' WHERE id = '$complaint_id'";
    mysqli_query($conn, $update_sql);

    $message = '<p class="error">Complaint ID ' . $complaint_id . ' status has been **REJECTED** and reset to Pending.</p>';
}


// 5. Query: Select complaints that need review (i.e., status is not 'Pending')
$sql = "SELECT c.*, u.username FROM complaints c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.status != 'Pending' 
        ORDER BY c.created_at DESC";

$result = mysqli_query($conn, $sql);
$complaints_for_review = mysqli_fetch_all($result, MYSQLI_ASSOC);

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
        .header a:hover { background-color: #c82333; }
        .container { max-width: 95%; margin: 20px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-InProgress { color: blue; font-weight: bold; }
        .status-Resolved { color: green; font-weight: bold; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .success { color: green; text-align: center; margin-bottom: 10px; }
        .action-form { display: flex; gap: 5px; }
        .action-form button.approve { background-color: #28a745; color: white; border: none; padding: 8px; border-radius: 4px; cursor: pointer; }
        .action-form button.reject { background-color: #dc3545; color: white; border: none; padding: 8px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin: Approval Panel</h1>
        <a href="dashboard_admin.php">Back to Dashboard</a>
    </div>

    <div class="container">
        <h2><?php echo $page_title; ?></h2>
        <?php echo $message; ?>
        
        <?php if (empty($complaints_for_review)): ?>
            <p>No complaint status updates require approval.</p>
        <?php else: ?>
            <p>The following complaints have been updated by a technician and require your review:</p>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Submitted By</th>
                        <th>Proposed Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints_for_review as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['id']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['username']); ?></td>
                            <td>
                                <span class="status-<?php echo str_replace(' ', '', $complaint['status']); ?>">
                                    <?php echo htmlspecialchars($complaint['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="approve_status_admin.php" class="action-form">
                                    <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                    <button type="submit" name="approve_status" class="approve">Approve</button>
                                    <button type="submit" name="reject_status" class="reject">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>