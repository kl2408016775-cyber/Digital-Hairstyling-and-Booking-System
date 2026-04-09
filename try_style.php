<?php
session_start();
include "db.php";

// CONFIRM BOOKING - KEKAL SAMA
if (isset($_POST['confirm_booking'])) {
    $_SESSION['selected_style'] = $_POST['style_id'];
    header("Location: booking.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Style Visualizer | Digital Hair Studio</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --soft-bg: #fdfaf7;
            --accent-gold: #c5a059;
            --text-main: #332d29;
            --footer-dark: #1a1715;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Space Grotesk', sans-serif; }

        body {
            background-color: var(--soft-bg);
            color: var(--text-main);
            text-align: center;
            padding-bottom: 200px; /* Space for premium footer */
        }

        h2 { font-size: 2.2rem; margin-top: 40px; letter-spacing: -1.5px; }
        
        .back-link-top {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--accent-gold);
            font-weight: 700;
            margin-top: 20px;
            transition: 0.3s;
        }

        /* CANVAS CONTAINER */
        .container {
            position: relative;
            display: inline-block;
            margin-top: 30px;
            background: white;
            padding: 15px;
            border-radius: 35px;
            box-shadow: 0 20px 40px rgba(197, 160, 89, 0.1);
            border: 1px solid rgba(197, 160, 89, 0.2);
        }

        #userImg {
            width: 320px;
            border-radius: 20px;
            display: block;
        }

        /* HAIR OVERLAY BOX */
        #hairBox {
            position: absolute;
            top: 50px;
            left: 50px;
            width: 150px;
            cursor: move;
            display: none;
            z-index: 10;
        }

        #hair {
            width: 100%;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));
            pointer-events: none; /* Supaya tak kacau drag */
        }

        #resizeHandle {
            width: 16px;
            height: 16px;
            background: var(--accent-gold);
            position: absolute;
            bottom: -5px;
            right: -5px;
            cursor: se-resize;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        /* INFO STYLE */
        #styleInfo {
            margin-top: 25px;
            display: none;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        #styleName { font-size: 1.4rem; font-weight: 700; }
        #stylePrice { color: var(--accent-gold); font-weight: 700; font-size: 1.1rem; }

        /* GALLERY DRESSER */
        .gallery {
            display: flex;
            overflow-x: auto;
            gap: 20px;
            margin-top: 30px;
            padding: 10px 40px 30px;
            scroll-behavior: smooth;
        }

        .gallery::-webkit-scrollbar { height: 4px; }
        .gallery::-webkit-scrollbar-thumb { background: var(--accent-gold); border-radius: 10px; }

        .hair-card {
            background: white;
            min-width: 140px;
            padding: 15px;
            border-radius: 25px;
            cursor: pointer;
            text-align: center;
            border: 2px solid transparent;
            box-shadow: 0 10px 20px rgba(0,0,0,0.03);
            transition: 0.3s;
        }

        .hair-card:hover { transform: translateY(-5px); border-color: rgba(197, 160, 89, 0.3); }

        .hair-card img {
            width: 100%;
            height: 90px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .hair-name { font-size: 0.85rem; font-weight: 700; color: #64748b; }
        .hair-price { font-size: 0.85rem; color: var(--accent-gold); font-weight: 800; margin-top: 4px; }

        /* CONFIRM BUTTON */
        .btn-confirm {
            margin-top: 30px;
            padding: 18px 45px;
            background: var(--accent-gold);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2);
            transition: 0.3s;
        }

        .btn-confirm:hover { background: #b08d4a; transform: scale(1.05); }

        /* ===== PREMIUM FOOTER ===== */
        footer {
            background: var(--footer-dark);
            color: #d1cfcd;
            padding: 40px 20px;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            z-index: 100;
            border-top: 2px solid var(--accent-gold);
        }

        .footer-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            text-align: left;
            gap: 30px;
        }

        .footer-title {
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }

        .footer-text { font-size: 0.85rem; line-height: 1.6; }
        .footer-text a { color: #fff; text-decoration: none; font-weight: 700; }
    </style>
</head>

<body>

<a href="dashboard.php" class="back-link-top"><i data-lucide="arrow-left" size="18"></i> Back to Studio</a>

<h2>Hair Style Visualizer</h2>

<div class="container">
    <img src="<?php echo $_SESSION['user_image'] ?? 'uploads/default.png'; ?>" id="userImg">

    <div id="hairBox">
        <img id="hair">
        <div id="resizeHandle"></div>
    </div>
</div>

<div id="styleInfo">
    <h3 id="styleName"></h3>
    <p id="stylePrice"></p>
</div>

<div class="gallery">
<?php
$res = $conn->query("SELECT * FROM hairstyles");
while ($row = $res->fetch_assoc()) {
    echo "
    <div class='hair-card' id='card-".$row['id']."'
    onclick='selectHair(\"".$row['image']."\", ".$row['id'].", \"".$row['name']."\", \"".$row['price']."\", this)'>
        <img src='hairstyles/".$row['image']."'>
        <div class='hair-name'>".$row['name']."</div>
        <div class='hair-price'>RM ".$row['price']."</div>
    </div>";
}
?>
</div>

<form method="POST">
    <input type="hidden" name="style_id" id="style_id">
    <button name="confirm_booking" class="btn-confirm">Book This Masterpiece</button>
</form>

<footer>
    <div class="footer-container">
        <div class="footer-box">
            <div class="footer-title">D’Gunting Barbershop</div>
            <div class="footer-text">Elevating your grooming experience through professional hair styling and modern technology.</div>
        </div>

        <div class="footer-box">
            <div class="footer-title">Contact & Support</div>
            <div class="footer-text">
                📞 <a href="tel:0122653664">012-265 3664</a><br>
                ✉️ <a href="mailto:hello@dgunting.com">hello@dgunting.com</a>
            </div>
        </div>

        <div class="footer-box">
            <div class="footer-title">Studio Location</div>
            <div class="footer-text">
                No 16 kedai MPK, Persiaran Hamzah Alang,<br>
                Meru, 42200 Kapar, Selangor
            </div>
        </div>
    </div>
</footer>

<script>
    lucide.createIcons();

    let hairBox = document.getElementById("hairBox");
    let hair = document.getElementById("hair");
    let resizeHandle = document.getElementById("resizeHandle");
    let selectedStyleId = null;

    // SELECT
    function selectHair(img, id, name, price, el) {
        hair.src = "hairstyles/" + img;
        hairBox.style.display = "block";
        selectedStyleId = id;

        document.querySelectorAll(".hair-card").forEach(i => {
            i.style.borderColor = "transparent";
            i.style.background = "white";
        });

        el.style.borderColor = "var(--accent-gold)";
        el.style.background = "#fffcf7";

        document.getElementById("styleInfo").style.display = "block";
        document.getElementById("styleName").innerText = name;
        document.getElementById("stylePrice").innerText = "RM " + price;
    }

    // DRAG
    let isDragging = false, offsetX, offsetY;
    hairBox.addEventListener("mousedown", function(e) {
        if (e.target === resizeHandle) return;
        isDragging = true;
        let rect = hairBox.getBoundingClientRect();
        offsetX = e.clientX - rect.left;
        offsetY = e.clientY - rect.top;
    });

    document.addEventListener("mousemove", function(e) {
        if (isDragging) {
            let container = document.querySelector(".container");
            let rect = container.getBoundingClientRect();
            hairBox.style.left = (e.clientX - rect.left - offsetX) + "px";
            hairBox.style.top = (e.clientY - rect.top - offsetY) + "px";
        }
        if (isResizing) {
            let rect = hairBox.getBoundingClientRect();
            let newWidth = e.clientX - rect.left;
            if (newWidth > 50) {
                hairBox.style.width = newWidth + "px";
            }
        }
    });

    document.addEventListener("mouseup", function() {
        isDragging = false;
        isResizing = false;
    });

    // RESIZE
    let isResizing = false;
    resizeHandle.addEventListener("mousedown", function(e) {
        e.stopPropagation();
        isResizing = true;
    });

    // SUBMIT
    document.querySelector("form").addEventListener("submit", function(e) {
        if (!selectedStyleId) {
            alert("Please select a hairstyle first!");
            e.preventDefault();
        }
        document.getElementById("style_id").value = selectedStyleId;
    });
</script>

</body>
</html>