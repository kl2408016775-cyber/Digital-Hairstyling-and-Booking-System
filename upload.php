<?php
session_start();

if (isset($_POST['upload'])) {
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    if ($image != '') {
        if (!is_dir("uploads")) {
            mkdir("uploads");
        }

        $new_name = time() . "." . pathinfo($image, PATHINFO_EXTENSION);
        move_uploaded_file($tmp, "uploads/" . $new_name);

        $_SESSION['user_image'] = "uploads/" . $new_name;

        header("Location: try_style.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Style Try-on | Digital Hair Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --soft-bg: #fdfaf7;
            --accent-gold: #c5a059;
            --text-main: #332d29;
            --soft-shadow: 0 15px 35px rgba(197, 160, 89, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Space Grotesk', sans-serif; }

        body {
            background-color: var(--soft-bg);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .upload-card {
            background: white;
            padding: 50px 40px;
            border-radius: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: var(--soft-shadow);
            text-align: center;
        }

        .back-link {
            text-decoration: none;
            color: var(--accent-gold);
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            margin-top: 25px;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .back-link:hover { opacity: 0.7; }

        h2 {
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -1.5px;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 1rem;
            color: #7a736e;
            margin-bottom: 35px;
            line-height: 1.5;
        }

        /* UPLOAD BOX STYLE */
        .upload-area {
            border: 2px dashed #e5e7eb;
            padding: 40px 20px;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            background: #fafafa;
            margin-bottom: 25px;
        }

        .upload-area:hover {
            border-color: var(--accent-gold);
            background: #fffcf7;
        }

        .upload-area i {
            color: var(--accent-gold);
            margin-bottom: 15px;
        }

        input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-label {
            display: block;
            font-weight: 500;
            color: #7a736e;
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
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.15);
        }

        button:hover {
            background: #b08d4a;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(197, 160, 89, 0.25);
        }

        .tip-box {
            margin-top: 20px;
            font-size: 0.8rem;
            color: #9ca3af;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
    </style>
</head>

<body>

<div class="upload-card">
    <h2>AI Visualize</h2>
    <p class="subtitle">Upload a clear photo of your face to preview our signature hairstyles.</p>

    <form method="POST" enctype="multipart/form-data">
        <div class="upload-area" id="drop-area">
            <i data-lucide="camera" size="48"></i>
            <span class="file-label" id="file-name">Click or Drag photo here</span>
            <input type="file" name="image" id="file-input" required accept="image/*">
        </div>

        <button name="upload">Analyze & Proceed</button>
    </form>

    <div class="tip-box">
        <i data-lucide="info" size="14"></i>
        For best results, use a front-facing photo with good lighting.
    </div>

    <a href="dashboard.php" class="back-link">
        <i data-lucide="arrow-left" size="18"></i> Back to Dashboard
    </a>
</div>

<script>
    lucide.createIcons();

    // Script simple untuk tunjuk nama file bila dah pilih
    const fileInput = document.getElementById('file-input');
    const fileName = document.getElementById('file-name');

    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileName.textContent = this.files[0].name;
            fileName.style.color = "#c5a059";
            fileName.style.fontWeight = "700";
        }
    });
</script>

</body>
</html>