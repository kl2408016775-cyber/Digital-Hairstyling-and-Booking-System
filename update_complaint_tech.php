<?php
session_start();

// 1. Database Connection Settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "complaint_system_db";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// 2. Security Check: Must be Technician
// Technician is determined by the role in the session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'technician') {
    // Redirect if not logged in OR not a technician
    header("Location: login.php"); 
    exit;
}

$message = '';
$page_title = "Technician: Update Complaint Status";
$technician_id = $_SESSION['user_id']; // Get the ID of the logged-in technician

// 3. Process Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $complaint_id = mysqli_real_escape_string($conn, $_POST['complaint_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);

    // Technician updates the status, but only if they are assigned to it!
    $update_sql = "UPDATE complaints SET status = '$new_status' WHERE id = '$complaint_id' AND technician_id = '$technician_id'";
    
    if (mysqli_query($conn, $update_sql)) {
        if (mysqli_affected_rows($conn) > 0) {
             $message = '<p class="success">Complaint ID ' . $complaint_id . ' status updated to **' . strtoupper($new_status) . '** successfully. (Awaiting Admin approval).</p>';
        } else {
             $message = '<p class="error">Update failed: Complaint ID ' . $complaint_id . ' not found or not assigned to you.</p>';
        }
       
    } else {
        $message = '<p class="error">Error updating status: ' . mysqli_error($conn) . '</p>';
    }
}

// 4. Query: Technician only sees complaints assigned to them
$sql = "SELECT c.*, u.username AS submitted_by
        FROM complaints c 
        JOIN users u ON c.user_id = u.id
        WHERE c.technician_id = '$technician_id' 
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
        .header { background-color: #f0ad4e; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .header a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background-color: #dc3545; }
        .header a:hover { background-color: #c82333; }
        .container { max-width: 95%; margin: 20px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-Pending { color: orange; font-weight: bold; }
        .status-InProgress { color: blue; font-weight: bold; }
        .status-Resolved { color: green; font-weight: bold; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .success { color: green; text-align: center; margin-bottom: 10px; }
        .update-form { display: flex; align-items: center; gap: 10px; }
        .update-form select, .update-form button { padding: 8px; border-radius: 4px; border: 1px solid #ccc; }
        .update-form button { background-color: #f0ad4e; color: white; cursor: pointer; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Technician: Assigned Complaints</h1>
        <a href="dashboard_technician.php">Back to Dashboard</a> 
    </div>

    <div class="container">
        <h2><?php echo $page_title; ?></h2>
        <?php echo $message; ?>
        
        <?php if (empty($complaints)): ?>
            <p>No complaints are currently assigned to you.</p>
            <p>Please check the assignments dashboard or contact your administrator.</p>
        <?php else: ?>
            <p>You are viewing **<?php echo count($complaints); ?>** complaints assigned to you.</p>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Submitted By</th>
                        <th>Location</th>
                        <th>Current Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['id']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['submitted_by']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['location'] ?: 'N/A'); ?></td>
                            <td>
                                <span class="status-<?php echo str_replace(' ', '', $complaint['status']); ?>">
                                    <?php echo htmlspecialchars($complaint['status']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="update_complaint_tech.php" class="update-form">
                                    <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                    <select name="new_status">
                                        <option value="Pending" <?php echo ($complaint['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="In Progress" <?php echo ($complaint['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                                        <option value="Resolved" <?php echo ($complaint['status'] == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                                    </select>
                                    <button type="submit" name="update_status">Update</button>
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