<?php
session_start();

// 1. Database Connection Settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "complaint_system_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Security Check: Must be a Regular User
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    // Redirect jika tidak login atau bukan user biasa
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$page_title = "Delete My Complaints";

// 3. Process Delete Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_complaint'])) {
    
    $complaint_id_to_delete = mysqli_real_escape_string($conn, $_POST['complaint_id']);
    
    // Safety check: Pastikan aduan tersebut dimiliki oleh pengguna ini
    $delete_sql = "DELETE FROM complaints WHERE id = '$complaint_id_to_delete' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $delete_sql)) {
        // mysqli_affected_rows() menyemak jika ada baris yang dipadam. Jika > 0, ia berjaya.
        if (mysqli_affected_rows($conn) > 0) {
            $message = '<p class="success">Complaint ID ' . $complaint_id_to_delete . ' has been successfully deleted.</p>';
        } else {
            $message = '<p class="error">Error: Complaint not found or you do not have permission to delete it.</p>';
        }
    } else {
        $message = '<p class="error">Database Error: ' . mysqli_error($conn) . '</p>';
    }
}

// 4. Fetch User's Complaints
$sql = "SELECT id, title, description, status, created_at 
        FROM complaints 
        WHERE user_id = '$user_id' 
        ORDER BY created_at DESC";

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
        .header { background-color: #333; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .header a { color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px; background-color: #337ab7; }
        .header a:hover { background-color: #286090; }
        .container { max-width: 800px; margin: 20px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        h2 { color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-Pending { color: orange; }
        .status-InProgress { color: blue; }
        .status-Resolved { color: green; }
        .error { color: red; text-align: center; margin-bottom: 10px; font-weight: bold; }
        .success { color: green; text-align: center; margin-bottom: 10px; font-weight: bold; }
        .delete-btn { background-color: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        .delete-btn:hover { background-color: #c82333; }
    </style>
    <script>
        function confirmDelete(id, title) {
            return confirm("Are you sure you want to delete the complaint: " + title + " (ID: " + id + ")?");
        }
    </script>
</head>
<body>
    <div class="header">
        <h1>User Panel</h1>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <div class="container">
        <h2><?php echo $page_title; ?></h2>
        <?php echo $message; ?>
        
        <?php if (empty($complaints)): ?>
            <p>You have not submitted any complaints yet.</p>
        <?php else: ?>
            <p>Select the complaint you wish to permanently delete. This action cannot be undone.</p>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Current Status</th>
                        <th>Date Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($complaint['id']); ?></td>
                            <td><?php echo htmlspecialchars($complaint['title']); ?></td>
                            <td>
                                <span class="status-<?php echo str_replace(' ', '', $complaint['status']); ?>">
                                    <?php echo htmlspecialchars($complaint['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date("Y-m-d H:i", strtotime($complaint['created_at'])); ?></td>
                            <td>
                                <form method="POST" action="delete_complaints.php" onsubmit="return confirmDelete(<?php echo $complaint['id']; ?>, '<?php echo htmlspecialchars($complaint['title'], ENT_QUOTES); ?>');">
                                    <input type="hidden" name="complaint_id" value="<?php echo $complaint['id']; ?>">
                                    <button type="submit" name="delete_complaint" class="delete-btn">Delete</button>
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