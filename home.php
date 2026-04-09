<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Hairstyling & Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;500;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    

        <style>
    :root {
        --soft-bg: #fdfaf7;      /* Warna latar krem lembut */
        --accent-gold: #c5a059;  /* Emas lembut untuk elemen utama */
        --text-main: #332d29;    /* Warna teks kelabu gelap/coklat */
        --soft-shadow: 0 10px 30px rgba(197, 160, 89, 0.1);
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
    }

    /* HERO SECTION */
    .hero {
        background: radial-gradient(circle at top right, #fff5e6, var(--soft-bg));
        text-align: center;
        padding: 140px 20px;
        position: relative;
    }

    .hero h1 {
        font-size: clamp(2.5rem, 8vw, 4.5rem);
        font-weight: 700;
        letter-spacing: -2px;
        color: var(--text-main);
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .hero p {
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto 40px;
        color: #7a736e;
        line-height: 1.6;
    }

    /* BUTTONS CENTERED */
    .buttons {
        display: flex;
        justify-content: center; /* Ini akan center-kan butang */
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn {
        text-decoration: none;
        padding: 16px 35px;
        border-radius: 50px; /* Bentuk kapsul yang lebih lembut */
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 1px;
        text-transform: uppercase;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
    }

    .btn-login {
        background: transparent;
        color: var(--accent-gold);
        border: 2px solid var(--accent-gold);
    }

    .btn-login:hover {
        background: rgba(197, 160, 89, 0.05);
        transform: translateY(-3px);
    }

    .btn-register {
        background: var(--accent-gold);
        color: white;
        border: 2px solid var(--accent-gold);
        box-shadow: var(--soft-shadow);
    }

    .btn-register:hover {
        background: #b08d4a; /* Warna emas gelap sedikit bila hover */
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(197, 160, 89, 0.2);
    }

    /* LOOKBOOK SECTION */
    .section {
        padding: 80px 20px;
        max-width: 1200px;
        margin: 0 auto;
        text-align: center;
    }

    .section h2 {
        font-size: 2rem;
        margin-bottom: 50px;
        position: relative;
        display: inline-block;
    }

    .section h2::after {
        content: '';
        position: absolute;
        width: 40px;
        height: 2px;
        background: var(--accent-gold);
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
    }

    .style-item {
        border-radius: 20px;
        overflow: hidden;
        background: white;
        box-shadow: var(--soft-shadow);
        transition: 0.4s ease;
        aspect-ratio: 3/4;
    }

    .style-item:hover {
        transform: translateY(-10px);
    }

    .style-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .style-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
        color: white;
        padding: 20px;
        font-weight: 500;
    }
</style>

<div class="hero">
    <h1>Digital Hairstyling <br> and Booking System <h1>
    <p>Experience the art of styling with a touch of elegance. Visualize your new look and book with ease.</p>

    <div class="buttons">
        <a href="index.php" class="btn btn-login">
            <i data-lucide="log-in" size="18"></i> Login
        </a>
        <a href="regiser.php" class="btn btn-register">
            Get Started <i data-lucide="arrow-right" size="18"></i>
        </a>
    </div>
</div>
}
    </style>
</head>

<body>

<div class="bg-blob"></div>


<div class="section">
    <h2>The Lookbook</h2>

    <div class="grid">
        <?php
        include "db.php";
        $res = $conn->query("SELECT * FROM hairstyles LIMIT 6");

        while ($row = $res->fetch_assoc()) {
            echo "
            <div class='style-item'>
                <img src='hairstyles/".$row['image']."' alt='style'>
                <div class='style-overlay'>
                    <span>".$row['name']."</span>
                </div>
            </div>
            ";
        }
        ?>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>