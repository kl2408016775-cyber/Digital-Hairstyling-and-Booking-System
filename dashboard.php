<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
// Pastikan anda mengambil nama dari session yang betul
$user_name = $_SESSION['user_name'] ?? "Guest"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Studio Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --soft-bg: #fdfaf7;
            --accent-gold: #c5a059;
            --text-main: #332d29;
            --card-white: #ffffff;
            --soft-shadow: 0 10px 30px rgba(197, 160, 89, 0.08);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Space Grotesk', sans-serif; }
        
        body { 
            background: var(--soft-bg); 
            color: var(--text-main); 
            padding-bottom: 50px;
        }

        .container { max-width: 1100px; margin: 0 auto; padding: 20px; }

        /* HEADER */
        .welcome-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 50px 0;
        }

        .welcome-header h1 { 
            font-size: 2.5rem; 
            letter-spacing: -1.5px; 
            font-weight: 700;
        }

        .logout-link {
            text-decoration: none; 
            color: #b91c1c;
            font-weight: 700; 
            font-size: 0.9rem;
            padding: 10px 20px;
            border-radius: 50px;
            background: rgba(185, 28, 28, 0.05);
            transition: 0.3s;
        }

        .logout-link:hover { background: rgba(185, 28, 28, 0.15); }

        /* QUICK ACTIONS */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 60px;
        }

        .action-card {
            background: white;
            padding: 30px;
            border-radius: 35px; /* Softer corners */
            text-decoration: none;
            color: inherit;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: var(--soft-shadow);
            border: 1px solid rgba(197, 160, 89, 0.1);
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .action-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent-gold);
            box-shadow: 0 20px 40px rgba(197, 160, 89, 0.15);
        }

        .icon-circle {
            width: 60px; height: 60px;
            background: #fdf6e9;
            color: var(--accent-gold);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
        }

        /* FILTER AREA */
        .filter-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            position: relative;
            flex-grow: 1;
            max-width: 450px;
        }

        .search-box i {
            position: absolute; left: 18px; top: 50%;
            transform: translateY(-50%); color: var(--accent-gold);
        }

        .search-box input {
            width: 100%;
            padding: 16px 15px 16px 50px;
            border-radius: 50px; /* Capsule style */
            border: 1px solid #eee;
            background: white;
            outline: none;
            font-size: 0.95rem;
            box-shadow: var(--soft-shadow);
        }

        .gender-select {
            padding: 16px 25px;
            border-radius: 50px;
            border: 1px solid #eee;
            background: white;
            font-weight: 600;
            outline: none;
            color: var(--text-main);
            box-shadow: var(--soft-shadow);
            cursor: pointer;
        }

        /* LOOKBOOK GALLERY */
        .gallery-wrapper {
            background: white;
            padding: 40px;
            border-radius: 45px;
            box-shadow: var(--soft-shadow);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .style-item {
            background: #fff;
            border-radius: 30px;
            padding: 15px;
            text-align: center;
            transition: 0.4s;
            border: 1px solid #f8f8f8;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }

        .style-item:hover { 
            border-color: var(--accent-gold); 
            transform: scale(1.02);
        }

        .style-item img {
            width: 100%; height: 200px;
            object-fit: cover; border-radius: 22px;
            margin-bottom: 15px;
        }

        .style-item b { 
            display: block; 
            font-size: 1.1rem; 
            margin-bottom: 8px; 
            color: var(--text-main);
        }
        
        .price-badge {
            background: rgba(197, 160, 89, 0.1);
            color: var(--accent-gold);
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
            display: inline-block;
            margin-bottom: 15px;
        }

        .btn-book {
            width: 100%;
            background: var(--accent-gold);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: 0.3s;
        }

        .btn-book:hover {
            background: #b08d4a;
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2);
        }

    </style>
</head>
<body>

<div class="container">
    <header class="welcome-header">
        <div>
            <h1>Hey, <?= htmlspecialchars($user_name) ?>. 👋</h1>
            <p style="color: #7a736e; font-size: 1.1rem;">Ready for a fresh look today?</p>
        </div>
        <a href="logout.php" class="logout-link">Logout</a>
    </header>

    <div class="action-grid">
        <a href="upload.php" class="action-card">
            <div class="icon-circle"><i data-lucide="sparkles"></i></div>
            <div>
                <b style="font-size: 1.1rem;">Photo Try-on</b>
                <p style="font-size: 0.85rem; color: #7a736e; margin-top: 4px;">Try before you buy</p>
            </div>
        </a>
        <a href="booking.php" class="action-card">
            <div class="icon-circle"><i data-lucide="calendar"></i></div>
            <div>
                <b style="font-size: 1.1rem;">Instant Booking</b>
                <p style="font-size: 0.85rem; color: #7a736e; margin-top: 4px;">Reserve your slot</p>
            </div>
        </a>
        <a href="booking_history.php" class="action-card">
            <div class="icon-circle"><i data-lucide="clock"></i></div>
            <div>
                <b style="font-size: 1.1rem;">My Appointments</b>
                <p style="font-size: 0.85rem; color: #7a736e; margin-top: 4px;">Track your history</p>
            </div>
        </a>
    </div>

    <div class="filter-section">
        <div class="search-box">
            <i data-lucide="search" size="20"></i>
            <input type="text" id="search" placeholder="Search for a style...">
        </div>
        
        <select id="genderFilter" class="gender-select">
            <option value="all">All Styles</option>
            <option value="men">Men</option>
            <option value="women">Women</option>
            <option value="unisex">Unisex</option>
        </select>
    </div>

    <div class="gallery-wrapper">
        <h3 style="margin-bottom: 25px; font-size: 1.5rem; letter-spacing: -0.5px;">The Studio Lookbook</h3>
        <div class="gallery-grid" id="gallery">
            <?php
            $res = $conn->query("SELECT * FROM hairstyles");
            while ($row = $res->fetch_assoc()) {
                echo "
                <div class='style-item' 
                     data-name='".strtolower($row['name'])."' 
                     data-gender='".strtolower($row['gender'])."'>
                    <img src='hairstyles/".$row['image']."' alt='style'>
                    <b>".$row['name']."</b>
                    <span class='price-badge'>RM ".$row['price']."</span>
                    <a href='booking.php?style_id=".$row['id']."' style='text-decoration:none'>
                        <button class='btn-book'>Book Now <i data-lucide='arrow-right' size='14'></i></button>
                    </a>
                </div>
                ";
            }
            ?>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    function filterItems() {
        const search = document.getElementById("search").value.toLowerCase();
        const gender = document.getElementById("genderFilter").value.toLowerCase();
        const items = document.querySelectorAll(".style-item");

        items.forEach(item => {
            const nameMatch = item.dataset.name.includes(search);
            const genderMatch = (gender === "all" || item.dataset.gender === gender);
            
            item.style.display = (nameMatch && genderMatch) ? "block" : "none";
        });
    }

    document.getElementById("search").addEventListener("input", filterItems);
    document.getElementById("genderFilter").addEventListener("change", filterItems);
</script>

</body>
</html>