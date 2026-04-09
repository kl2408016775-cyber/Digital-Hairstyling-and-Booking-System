<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $res = $conn->query("SELECT * FROM users 
                         WHERE email='$email' AND password='$pass'");

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } elseif ($user['role'] == 'staff') {
            header("Location: staff_dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Digital Hair Studio</title>

    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --soft-bg: #fdfaf7;
            --accent-gold: #c5a059;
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
        .bg-deco {
            position: fixed;
            bottom: -5%;
            left: -5%;
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(197, 160, 89, 0.08) 0%, transparent 70%);
            z-index: -1;
        }

        .login-card {
            background: white;
            padding: 50px 40px;
            border-radius: 40px;
            width: 100%;
            max-width: 400px;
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
            transform: translateX(-3px);
            opacity: 0.8;
        }

        h2 {
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -1.5px;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 0.95rem;
            color: #7a736e;
            margin-bottom: 30px;
        }

        input {
            width: 100%;
            padding: 15px 20px;
            margin: 10px 0;
            border-radius: 15px;
            border: 1px solid #f1f1f1;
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
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.15);
        }

        button:hover {
            background: #b08d4a;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(197, 160, 89, 0.25);
        }

        .error {
            background: #fef2f2;
            color: #991b1b;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.85rem;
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

<div class="bg-deco"></div>

<div class="login-card">
    <div class="back">
        <a href="home.php"><i data-lucide="arrow-left" size="18"></i> Back to Home</a>
    </div>

    <h2>Welcome Back</h2>
    <p class="subtitle">Please enter your details to login.</p>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login Now</button>
    </form>

    <p class="footer-link">
        Don't have an account? <a href="regiser.php">Sign Up</a>
    </p>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>