<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'staff') {
    header("Location: index.php");
    exit();
}

$staff_id = $_SESSION['user_id'];

// ACCEPT / REJECT logic
if (isset($_GET['accept'])) {
    $conn->query("UPDATE bookings SET status='accepted' WHERE id='".intval($_GET['accept'])."' AND staff_id='$staff_id'");
    header("Location: staff_dashboard.php");
    exit();
}
if (isset($_GET['reject'])) {
    $conn->query("UPDATE bookings SET status='rejected' WHERE id='".intval($_GET['reject'])."' AND staff_id='$staff_id'");
    header("Location: staff_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal | Digital Hair Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --soft-bg: #fdfaf7;
            --accent-gold: #c5a059;
            --text-main: #332d29;
            --soft-shadow: 0 10px 30px rgba(197, 160, 89, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Space Grotesk', sans-serif; }

        body { 
            background: var(--soft-bg); 
            color: var(--text-main); 
            padding: 40px 20px;
        }

        .container { max-width: 1100px; margin: auto; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        h2 { font-size: 2.2rem; letter-spacing: -1.5px; }

        .btn-logout {
            text-decoration: none;
            color: #ef4444;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        /* STATS BAR */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 20px;
            box-shadow: var(--soft-shadow);
            border: 1px solid rgba(197, 160, 89, 0.1);
        }

        .stat-card small { color: #7a736e; font-weight: 500; }
        .stat-card h4 { font-size: 1.5rem; margin-top: 5px; }

        /* TABLE AREA */
        .table-card {
            background: white;
            border-radius: 30px;
            padding: 25px;
            box-shadow: var(--soft-shadow);
            border: 1px solid rgba(197, 160, 89, 0.05);
        }

        table { width: 100%; border-collapse: collapse; }

        th {
            text-align: left;
            padding: 15px 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            border-bottom: 2px solid var(--soft-bg);
        }

        td { padding: 20px; border-bottom: 1px solid #f8f8f8; font-size: 0.95rem; }

        .customer-info b { display: block; font-size: 1rem; }
        .style-info { color: var(--accent-gold); font-weight: 600; }

        /* BADGES */
        .badge {
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .pending { background: #fffbeb; color: #b45309; }
        .accepted { background: #f0fdf4; color: #15803d; }
        .rejected { background: #fef2f2; color: #b91c1c; }

        /* ACTION BUTTONS */
        .action-btns { display: flex; gap: 10px; }
        
        .btn-action {
            padding: 8px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: 0.3s;
        }

        .btn-accept { background: var(--accent-gold); color: white; }
        .btn-accept:hover { background: #b08d4a; transform: scale(1.05); }

        .btn-reject { background: #f1f5f9; color: #64748b; }
        .btn-reject:hover { background: #e2e8f0; color: #ef4444; }

        @media (max-width: 768px) {
            .table-card { overflow-x: auto; padding: 15px; }
            th, td { padding: 15px 10px; }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>Stylist Portal.</h2>
            <p style="color: #7a736e;">Welcome back, <?= $_SESSION['name'] ?? 'Stylist' ?></p>
        </div>
        <a href="logout.php" class="btn-logout">
            <i data-lucide="log-out" size="18"></i> Logout
        </a>
    </div>

    <div class="stats-bar">
        <div class="stat-card">
            <small>Today's Focus</small>
            <h4>Appointments</h4>
        </div>
        <a href="manage_hairstyle.php" style="text-decoration:none; color:inherit;">
            <div class="stat-card" style="border-left: 4px solid var(--accent-gold);">
                <small>Manage Catalog</small>
                <h4 style="display:flex; align-items:center; gap:10px;">
                    Hairstyles <i data-lucide="chevron-right" size="20"></i>
                </h4>
            </div>
        </a>
    </div>

    <div class="table-card">
        <h3 style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i data-lucide="calendar" size="20" style="color: var(--accent-gold)"></i>
            Incoming Requests
        </h3>

        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Service Style</th>
                    <th>Schedule</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $conn->query("
                    SELECT 
                        bookings.*, 
                        users.name AS customer_name, 
                        hairstyles.name AS style_name
                    FROM bookings
                    JOIN users ON bookings.user_id = users.id
                    JOIN hairstyles ON bookings.hairstyle_id = hairstyles.id
                    WHERE bookings.staff_id='$staff_id'
                    ORDER BY bookings.id DESC
                ");

                if ($res->num_rows == 0) {
                    echo "<tr><td colspan='5' style='text-align:center; padding:40px; color:#94a3b8;'>No appointments found yet.</td></tr>";
                }

                while ($row = $res->fetch_assoc()) {
                    $dateFormated = date('D, d M', strtotime($row['date']));
                    $timeFormated = date('h:i A', strtotime($row['time']));
                    
                    echo "<tr>
                    <td class='customer-info'>
                        <b>".$row['customer_name']."</b>
                    </td>
                    <td class='style-info'>".$row['style_name']."</td>
                    <td>
                        <strong>".$dateFormated."</strong><br>
                        <small style='color: #64748b;'>".$timeFormated."</small>
                    </td>
                    <td><span class='badge ".$row['status']."'>".$row['status']."</span></td>
                    <td>";

                    if ($row['status'] == 'pending') {
                        echo "
                        <div class='action-btns'>
                            <a href='?accept=".$row['id']."' class='btn-action btn-accept'>
                                <i data-lucide='check' size='14'></i> Accept
                            </a>
                            <a href='?reject=".$row['id']."' class='btn-action btn-reject'>
                                <i data-lucide='x' size='14'></i>
                            </a>
                        </div>";
                    } else {
                        echo "<span style='color:#cbd5e1; font-size:0.8rem;'>Processed</span>";
                    }

                    echo "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>