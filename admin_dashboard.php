<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Hub | Digital Hair Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --soft-bg: #fdfaf7;      /* Match Customer Theme */
            --accent-gold: #c5a059;  /* Match Customer Theme */
            --card-bg: #ffffff;
            --text-main: #332d29;
            --soft-shadow: 0 15px 35px rgba(197, 160, 89, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Space Grotesk', sans-serif;
        }

        body {
            background-color: var(--soft-bg);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .dashboard-container {
            background: var(--card-bg);
            width: 100%;
            max-width: 480px;
            padding: 50px 40px;
            border-radius: 40px; /* Extra rounded style */
            box-shadow: var(--soft-shadow);
            text-align: center;
            border: 1px solid rgba(197, 160, 89, 0.1);
            position: relative;
            z-index: 1;
        }

        h2 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 10px;
            letter-spacing: -1.5px;
        }

        .admin-badge {
            display: inline-block;
            background: rgba(197, 160, 89, 0.1);
            color: var(--accent-gold);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 35px;
        }

        .grid-menu {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .nav-card {
            display: flex;
            align-items: center;
            padding: 22px 25px;
            background: #fafafa;
            border-radius: 25px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid #f1f1f1;
        }

        .nav-card i {
            margin-right: 15px;
            color: var(--accent-gold);
        }

        .nav-card:hover {
            transform: translateY(-5px) scale(1.02);
            background: white;
            border-color: var(--accent-gold);
            box-shadow: 0 10px 25px rgba(197, 160, 89, 0.15);
        }

        .logout-btn {
            margin-top: 35px;
            display: inline-flex;
            align-items: center;
            color: #b91c1c; /* Soft Red */
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.3s;
            padding: 10px 20px;
            border-radius: 50px;
        }

        .logout-btn:hover {
            background: rgba(185, 28, 28, 0.05);
            transform: scale(1.05);
        }

        .logout-btn i {
            margin-right: 8px;
        }

        /* Animated Background Blobs */
        .bg-blob {
            position: fixed;
            z-index: -1;
            filter: blur(90px);
            opacity: 0.5;
            border-radius: 50%;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.4; }
            50% { transform: scale(1.1); opacity: 0.6; }
            100% { transform: scale(1); opacity: 0.4; }
        }

        .blob-1 {
            top: -10%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: #fdf6e9;
            animation: pulse 8s infinite ease-in-out;
        }

        .blob-2 {
            bottom: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: rgba(197, 160, 89, 0.1);
            animation: pulse 10s infinite ease-in-out reverse;
        }
    </style>
</head>
<body>

    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>

    <div class="dashboard-container">
        <h2>Admin Hub.</h2>
        <div class="admin-badge">Management Console</div>

        <div class="grid-menu">
            <a href="manage_hairstyle.php" class="nav-card">
                <i data-lucide="scissors"></i>
                <span>Manage Hairstyles</span>
            </a>

            <a href="view_booking.php" class="nav-card">
                <i data-lucide="calendar-check"></i>
                <span>View All Bookings</span>
            </a>

            <a href="add_staff.php" class="nav-card">
                <i data-lucide="user-plus"></i>
                <span>Add New Staff</span>
            </a>
        </div>

        <a href="logout.php" class="logout-btn">
            <i data-lucide="log-out"></i> Logout Account
        </a>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>