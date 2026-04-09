<?php
session_start();

// 1. Check login status & role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'technician')) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role']; 

// 2. Logout logic
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php?loggedout=true");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($role); ?> Dashboard</title>
    <style>
        /* Shared styles */
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; margin: 0; padding: 0; }
        .header { 
            background-color: <?php echo ($role === 'admin') ? '#004d40' : '#f0ad4e'; ?>;
            color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; 
        }
        .header h1 { margin: 0; font-size: 24px; }
        .header a { color: white; text-decoration: none; background-color: #dc3545; padding: 8px 15px; border-radius: 5px; }
        .header a:hover { background-color: #c82333; }
        .content { padding: 20px; margin: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        h3 { color: #007bff; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        ul { list-style-type: none; padding: 0; }
        ul li { margin-bottom: 10px; }
        ul li a { text-decoration: none; color: #333; font-weight: bold; }
        ul li a:hover { color: #007bff; text-decoration: underline; }
        .alert { padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; }
        .alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
    </style>
</head>
<body>
    <div class="header">
        <h1><?php echo ucfirst($role); ?> Dashboard - Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <a href="dashboard_admin.php?logout=true">Log Out</a>
    </div>

    <div class="content">
        <div class="alert alert-success">
            You are logged in as **<?php echo strtoupper($role); ?>**.
        </div>
        
        <h2>Key Features</h2>

        <?php if ($role === 'admin'): ?>
            
            <h3>Admin Management Panel</h3>
            <p>You have full control over system complaints, assignments, and approvals.</p>
            <ul>
                <li><a href="view_all_complaints.php">View All Complaints</a></li>
                <li><a href="manage_assignments_admin.php">Assign Technician to Complaints</a></li>
                <li><a href="approve_status_admin.php">Approve Technician Status Updates</a></li> 
            </ul>

        <?php elseif ($role === 'technician'): ?>

            <h3>Technician Work Panel</h3>
            <p>Your responsibility is to manage assigned complaints and update their progress.</p>
            <ul>
                <li><a href="update_complaint_tech.php">View & Update Assigned Complaints</a></li> 
                <li><a href="view_all_complaints.php">View ALL Complaints (Read-Only)</a></li> 
            </ul>

        <?php endif; ?>
        
    </div>
</body>
</html>