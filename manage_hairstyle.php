<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: index.php");
    exit();
}

// ================= ADD (ONLY STAFF) =================
if (isset($_POST['add']) && $_SESSION['role'] == 'staff') {
    $name   = $_POST['name'];
    $price  = $_POST['price'];
    $gender = $_POST['gender'];
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    if ($name != '' && $image != '' && $gender != '') {
        $new_name = time() . "." . pathinfo($image, PATHINFO_EXTENSION);
        if (!is_dir("hairstyles")) mkdir("hairstyles");
        move_uploaded_file($tmp, "hairstyles/" . $new_name);
        $conn->query("INSERT INTO hairstyles(name, image, price, gender)
                      VALUES('$name','$new_name','$price','$gender')");
        $msg = "Success: New hairstyle added to catalog!";
    }
}

// ================= DELETE =================
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM hairstyles WHERE id='".$_GET['delete']."'");
    header("Location: manage_hairstyles.php");
}

// ================= GET EDIT =================
$edit_data = null;
if (isset($_GET['edit'])) {
    $res = $conn->query("SELECT * FROM hairstyles WHERE id='".$_GET['edit']."'");
    $edit_data = $res->fetch_assoc();
}

// ================= UPDATE =================
if (isset($_POST['update'])) {
    $conn->query("UPDATE hairstyles SET 
        name='".$_POST['name']."',
        price='".$_POST['price']."',
        gender='".$_POST['gender']."'
        WHERE id='".$_POST['id']."'");
    header("Location: manage_hairstyles.php");
}

$back_link = ($_SESSION['role'] == 'admin') ? 'admin_dashboard.php' : 'staff_dashboard.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog Management | Digital Hair Studio</title>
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

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--accent-gold);
            font-weight: 700;
            margin-bottom: 30px;
            transition: 0.3s;
        }

        .back-btn:hover { transform: translateX(-5px); }

        h2 { font-size: 2.2rem; letter-spacing: -1.5px; margin-bottom: 30px; }

        .card {
            background: white;
            padding: 35px;
            border-radius: 35px;
            margin-bottom: 30px;
            box-shadow: var(--soft-shadow);
            border: 1px solid rgba(197, 160, 89, 0.1);
        }

        h3 { margin-bottom: 20px; font-size: 1.3rem; display: flex; align-items: center; gap: 10px; }

        input, select {
            width: 100%;
            padding: 14px 18px;
            margin-bottom: 15px;
            border-radius: 15px;
            border: 1px solid #eee;
            background: #fafafa;
            outline: none;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: var(--accent-gold);
            background: white;
            box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.05);
        }

        .btn-main {
            padding: 16px;
            background: var(--accent-gold);
            color: white;
            border: none;
            border-radius: 50px;
            width: 100%;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-main:hover { background: #b08d4a; transform: translateY(-2px); }

        /* GRID SYSTEM */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
        }

        .item {
            background: #fff;
            padding: 15px;
            border-radius: 25px;
            text-align: center;
            border: 1px solid #f8f8f8;
            transition: 0.3s;
        }

        .item:hover { border-color: var(--accent-gold); transform: translateY(-5px); }

        .item img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 20px;
            margin-bottom: 15px;
        }

        .item b { font-size: 1.1rem; display: block; margin-bottom: 5px; }
        
        .price { 
            color: var(--accent-gold); 
            font-weight: 800; 
            font-size: 0.95rem;
            background: rgba(197, 160, 89, 0.1);
            padding: 4px 12px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 10px;
        }

        .gender-tag { font-size: 0.8rem; color: #94a3b8; text-transform: uppercase; }

        .actions {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f1f1f1;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .actions a { font-weight: 700; display: flex; align-items: center; gap: 4px; }
        .edit-link { color: #c5a059; }
        .delete-link { color: #ef4444; }

        .msg-pop {
            background: #f0fdf4;
            color: #166534;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 1px solid #dcfce7;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="<?= $back_link ?>" class="back-btn">
        <i data-lucide="arrow-left" size="18"></i> Back to Dashboard
    </a>

    <h2>Catalog Management</h2>

    <?php if(isset($msg)) echo "<div class='msg-pop'><i data-lucide='check-circle' size='16'></i> $msg</div>"; ?>

    <div style="display: grid; grid-template-columns: <?= ($edit_data || $_SESSION['role'] == 'staff') ? '1fr 2fr' : '1fr' ?>; gap: 30px;">
        
        <div class="forms-side">
            <?php if($_SESSION['role'] == 'staff' && !$edit_data): ?>
            <div class="card">
                <h3><i data-lucide="plus-circle"></i> New Style</h3>
                <form method="POST" enctype="multipart/form-data">
                    <input type="text" name="name" placeholder="Style Name" required>
                    <input type="number" name="price" placeholder="Price (RM)" required>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="men">Men</option>
                        <option value="women">Women</option>
                        <option value="unisex">Unisex</option>
                    </select>
                    <input type="file" name="image" required style="font-size: 0.8rem;">
                    <button name="add" class="btn-main">Add to Catalog</button>
                </form>
            </div>
            <?php endif; ?>

            <?php if($edit_data): ?>
            <div class="card" style="border: 2px solid var(--accent-gold);">
                <h3><i data-lucide="edit-3"></i> Edit Style</h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                    <input type="text" name="name" value="<?= $edit_data['name'] ?>" required>
                    <input type="number" name="price" value="<?= $edit_data['price'] ?>" required>
                    <select name="gender" required>
                        <option value="men" <?= $edit_data['gender']=='men'?'selected':'' ?>>Men</option>
                        <option value="women" <?= $edit_data['gender']=='women'?'selected':'' ?>>Women</option>
                        <option value="unisex" <?= $edit_data['gender']=='unisex'?'selected':'' ?>>Unisex</option>
                    </select>
                    <button name="update" class="btn-main">Save Changes</button>
                    <a href="manage_hairstyles.php" style="display:block; text-align:center; margin-top:15px; color:#666; font-size:0.9rem;">Cancel</a>
                </form>
            </div>
            <?php endif; ?>
        </div>

        <div class="gallery-side">
            <div class="card">
                <h3><i data-lucide="layout-grid"></i> Live Catalog</h3>
                <div class="grid">
                    <?php
                    $res = $conn->query("SELECT * FROM hairstyles ORDER BY id DESC");
                    while ($row = $res->fetch_assoc()) {
                        echo "
                        <div class='item'>
                            <img src='hairstyles/".$row['image']."'>
                            <b>".$row['name']."</b>
                            <span class='price'>RM ".$row['price']."</span><br>
                            <span class='gender-tag'>".$row['gender']."</span>
                            
                            <div class='actions'>
                                <a href='?edit=".$row['id']."' class='edit-link'><i data-lucide='edit-2' size='14'></i> Edit</a>
                                <a href='?delete=".$row['id']."' class='delete-link' onclick=\"return confirm('Are you sure you want to delete this style?')\"><i data-lucide='trash-2' size='14'></i> Delete</a>
                            </div>
                        </div>
                        ";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>

</body>
</html>