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
$page_title = "Admin: Assign Technician";

// 3. Process Assignment Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_tech'])) {
    $complaint_id = mysqli_real_escape_string($conn, $_POST['complaint_id']);
    $technician_id = mysqli_real_escape_string($conn, $_POST['technician_id']);

    // Convert '0' (for unassigned) to NULL in DB
    $tech_update = ($technician_id == '0') ? "NULL" : "'$technician_id'";
    $tech_name = ($technician_id == '0') ? "Unassigned" : "Assigned"; // Placeholder for message

    $update_sql = "UPDATE complaints SET technician_id = $tech_update WHERE id = '$complaint_id'";
    
    if (mysqli_query($conn, $update_sql)) {
        $message = '<p class="success">Complaint ID ' . $complaint_id . ' successfully assigned/updated.</p>';
    } else {
        $message = '<p class="error">Error assigning technician: ' . mysqli_error($conn) . '</p>';
    }
}

// 4. Fetch all available Technicians
$tech_sql = "SELECT id, username FROM users WHERE role = 'technician' ORDER BY username ASC";
$tech_result = mysqli_query($conn, $tech_sql);
$technicians = mysqli_fetch_all($tech_result, MYSQLI_ASSOC);

// 5. Fetch all complaints for assignment display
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
        .assignment-form { display: flex; align-items: center; gap: 5px; }
        .assignment-form select { padding: 6px; border-radius: 4px; border: 1px solid #ccc; }
        .assignment-form button { background-color: #007bff; color: white; padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .success { color: green; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin: Technician Assignment</h1>
        <a href="dashboard_admin.php">Back to Dashboard</a>
    </div>

    <div class="container">
        <h2><?php echo $page_title; ?></h2>
        <?php echo $message; ?>
        
        <?php if (empty($complaints)): ?>
            <p>No complaints available to assign.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Submitted By</th>
                        <th>Current Status</th>
                        <th>Location</th>
                        <th>Action: Assign Technician</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['id']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['submitted_by']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['status']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['location'] ?: 'N/A'); ?></td>
                            <td>
                                <form method="POST" action="manage_assignments_admin.php" class="assignment-form">
                                    <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                    <select name="technician_id" required>
                                        <option value="0">-- Unassign --</option>
                                        <?php foreach ($technicians as $tech): ?>
                                            <option value="<?php echo $tech['id']; ?>" 
                                                <?php echo ($complaint['technician_id'] == $tech['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($tech['username']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" name="assign_tech">Assign</button>
                                </form>
                                <small>Currently: **<?php echo htmlspecialchars($complaint['technician_name'] ?: 'None'); ?>**</small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>