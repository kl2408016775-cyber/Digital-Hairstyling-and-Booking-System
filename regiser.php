<?php
include "db.php";
session_start();

$message = "";
$msg_type = "";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    $check = $conn->query("SELECT id FROM users WHERE email='$email'");

    if ($check->num_rows > 0) {
        $message = "Email already registered!";
        $msg_type = "error";
    } else {
        $conn->query("INSERT INTO users(name,email,password,role)
                      VALUES('$name','$email','$pass','customer')");
        $message = "Account created!";
        $msg_type = "success";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Digital Hair Studio</title>

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --soft-bg: #fdfaf7;      /* Match Home Page */
            --accent-gold: #c5a059;  /* Match Home Page */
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

        /* BACKGROUND DECO */
        .bg-circle {
            position: fixed;
            top: -10%;
            right: -5%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(197, 160, 89, 0.1) 0%, transparent 70%);
            z-index: -1;
        }

        .card {
            background: white;
            padding: 50px 40px;
            border-radius: 40px; /* Extra rounded like home page style */
            width: 100%;
            max-width: 420px;
            box-shadow: var(--soft-shadow);
            text-align: center;
        }

        .back {
            text-align: left;
            margin-bottom: 25px;
        }

        .back a {
            text-decoration: none;
            font-size: 0.9rem;
            color: var(--accent-gold);
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
            transition: 0.3s;
        }

        .back a:hover {
            opacity: 0.7;
            transform: translateX(-3px);
        }

        h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        p.subtitle {
            font-size: 0.95rem;
            color: #7a736e;
            margin-bottom: 30px;
        }

        input {
            width: 100%;
            padding: 15px 20px;
            margin: 8px 0;
            border-radius: 15px;
            border: 1px solid #eee;
            background: #fafafa;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--accent-gold);
            background: white;
            box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.05);
        }

        button {
            width: 100%;
            padding: 16px;
            background: var(--accent-gold);
            color: white;
            border: none;
            border-radius: 50px; /* Rounded button like home page */
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2);
        }

        button:hover {
            background: #b08d4a;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(197, 160, 89, 0.3);
        }

        /* ALERT BOXES */
        .success { 
            background: #f0fdf4; 
            color: #166534;
            padding: 12px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            font-size: 0.9rem;
            border: 1px solid #dcfce7;
        }
        
        .error { 
            background: #fef2f2; 
            color: #991b1b;
            padding: 12px; 
            border-radius: 12px; 
            margin-bottom: 20px; 
            font-size: 0.9rem;
            border: 1px solid #fee2e2;
        }

        .footer-link {
            margin-top: 25px;
            font-size: 0.95rem;
            color: #7a736e;
        }

        .footer-link a {
            color: var(--accent-gold);
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>

<body>

<div class="bg-circle"></div>

<div class="card">
    <div class="back">
        <a href="home.php"><i data-lucide="arrow-left" size="18"></i> Back to Home</a>
    </div>

    <h2>Create Account</h2>
    <p class="subtitle">Join our studio and start your digital hair journey today.</p>

    <?php if($message != "") echo "<div class='$msg_type'>$message</div>"; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Create Password" required>
        <button name="register">Register Now</button>
    </form>

    <p class="footer-link">
        Already have an account? <a href="index.php">Login</a>
    </p>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>