<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";
$status = "";

if (isset($_POST['add'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    if ($name == '' || $email == '' || $pass == '') {
        $message = "Please fill all fields!";
        $status = "error";
    } else {
        $check = $conn->query("SELECT * FROM users WHERE email='$email'");
        if ($check->num_rows > 0) {
            $message = "This email is already registered!";
            $status = "error";
        } else {
            $conn->query("INSERT INTO users(name, email, password, role) VALUES('$name','$email','$pass','staff')");
            $message = "Success! New stylist has been onboarded.";
            $status = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Onboard Staff | Digital Hair Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --soft-bg: #fdfaf7;
            --accent-gold: #c5a059;
            --text-main: #332d29;
            --soft-shadow: 0 25px 50px -12px rgba(197, 160, 89, 0.15);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Space Grotesk', sans-serif; }

        body {
            background-color: var(--soft-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-card {
            background: white;
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: var(--soft-shadow);
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(197, 160, 89, 0.1);
            text-align: center;
        }

        .icon-wrap {
            width: 70px;
            height: 70px;
            background: #fffcf7;
            color: var(--accent-gold);
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            border: 1px solid rgba(197, 160, 89, 0.2);
        }

        h2 { font-size: 2rem; font-weight: 700; color: var(--text-main); letter-spacing: -1.5px; }
        .subtitle { color: #7a736e; font-size: 0.95rem; margin-top: 8px; margin-bottom: 35px; }

        .input-group { margin-bottom: 22px; text-align: left; }
        
        label { 
            display: block; 
            font-size: 0.8rem; 
            font-weight: 700; 
            color: #7a736e; 
            margin-bottom: 8px;
            margin-left: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input {
            width: 100%;
            padding: 16px 20px;
            border: 1px solid #eee;
            border-radius: 18px;
            background: #fafafa;
            outline: none;
            transition: 0.3s;
            font-size: 1rem;
        }

        input:focus {
            border-color: var(--accent-gold);
            background: white;
            box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.05);
        }

        .btn-add {
            background: var(--accent-gold);
            color: white;
            border: none;
            width: 100%;
            padding: 18px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-add:hover {
            background: #b08d4a;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(197, 160, 89, 0.2);
        }

        .alert {
            padding: 15px;
            border-radius: 15px;
            font-size: 0.9rem;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .success { background: #f0fdf4; color: #166534; border: 1px solid #dcfce7; }
        .error { background: #fef2f2; color: #991b1b; border: 1px solid #fee2e2; }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-align: center;
            margin-top: 30px;
            color: #a3a19f;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .back-link:hover { color: var(--accent-gold); transform: translateX(-3px); }
    </style>
</head>
<body>

<div class="form-card">
    <div class="icon-wrap">
        <i data-lucide="user-plus" size="32"></i>
    </div>
    
    <h2>Onboard Stylist</h2>
    <p class="subtitle">Assign a new professional to the studio</p>

    <?php if($message != ""): ?>
        <div class="alert <?= $status ?>">
            <i data-lucide="<?= $status == 'success' ? 'check-circle' : 'alert-circle' ?>" size="16" style="vertical-align: middle; margin-right: 5px;"></i>
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="e.g. Marcus Aurelius" required>
        </div>

        <div class="input-group">
            <label>Studio Email</label>
            <input type="email" name="email" placeholder="stylist@dstudio.com" required>
        </div>

        <div class="input-group">
            <label>Temporary Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
        </div>

        <button name="add" class="btn-add">
            Confirm Stylist <i data-lucide="arrow-right" size="18"></i>
        </button>
    </form>

    <a href="admin_dashboard.php" class="back-link">
        <i data-lucide="chevron-left" size="16"></i> Return to Hub
    </a>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>