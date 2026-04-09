<?php
session_start();
include "db.php";

// Check login (customer only)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History | Digital Hair Studio</title>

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
            background-color: var(--soft-bg);
            color: var(--text-main);
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h2 {
            font-size: 2rem;
            letter-spacing: -1px;
            font-weight: 700;
        }

        .back-link {
            text-decoration: none;
            color: var(--accent-gold);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }

        .back-link:hover { transform: translateX(-5px); }

        /* BOOKING CARD */
        .card {
            background: white;
            border-radius: 30px;
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            gap: 20px;
            align-items: center;
            box-shadow: var(--soft-shadow);
            border: 1px solid rgba(197, 160, 89, 0.05);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(197, 160, 89, 0.12);
        }

        .card img {
            width: 100px;
            height: 100px;
            border-radius: 20px;
            object-fit: cover;
        }

        .info {
            flex: 1;
        }

        .info strong {
            font-size: 1.2rem;
            display: block;
            margin-bottom: 5px;
        }

        .info p {
            font-size: 0.9rem;
            color: #7a736e;
            line-height: 1.5;
        }

        .info i {
            vertical-align: middle;
            margin-right: 5px;
            color: var(--accent-gold);
        }

        /* STATUS BADGES */
        .status {
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .pending { 
            background: #fffbeb; 
            color: #b45309; 
            border: 1px solid #fef3c7;
        }
        .accepted { 
            background: #f0fdf4; 
            color: #15803d; 
            border: 1px solid #dcfce7;
        }
        .rejected { 
            background: #fef2f2; 
            color: #b91c1c; 
            border: 1px solid #fee2e2;
        }

        .empty-state {
            text-align: center;
            padding: 100px 20px;
            background: white;
            border-radius: 40px;
            box-shadow: var(--soft-shadow);
        }

        .empty-state i {
            color: #e5e7eb;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>History</h2>
        <a href="dashboard.php" class="back-link">
            <i data-lucide="arrow-left" size="18"></i> Back to Dashboard
        </a>
    </div>

    <?php
    $res = $conn->query("
        SELECT bookings.*, 
               hairstyles.name AS style_name,
               hairstyles.image AS style_image,
               users.name AS staff_name
        FROM bookings
        JOIN hairstyles ON bookings.hairstyle_id = hairstyles.id
        JOIN users ON bookings.staff_id = users.id
        WHERE bookings.user_id = '$user_id'
        ORDER BY bookings.id DESC
    ");

    if ($res->num_rows == 0) {
        echo "
        <div class='empty-state'>
            <i data-lucide='calendar-x' size='64'></i>
            <p style='color: #7a736e;'>No bookings found. Time for a new haircut?</p>
            <a href='dashboard.php' style='color: var(--accent-gold); font-weight: 700; text-decoration: none; margin-top: 15px; display: inline-block;'>Browse Styles</a>
        </div>";
    }

    while ($row = $res->fetch_assoc()) {
        $status_label = ucfirst($row['status']);
        echo "
        <div class='card'>
            <img src='hairstyles/".$row['style_image']."' alt='style'>

            <div class='info'>
                <strong>".$row['style_name']."</strong>
                <p><i data-lucide='user' size='14'></i> Staff: ".$row['staff_name']."</p>
                <p><i data-lucide='calendar' size='14'></i> ".date('d M Y', strtotime($row['date']))."</p>
                <p><i data-lucide='clock' size='14'></i> ".date('h:i A', strtotime($row['time']))."</p>
            </div>

            <div class='status ".$row['status']."'>
                ".$status_label."
            </div>
        </div>
        ";
    }
    ?>

</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>