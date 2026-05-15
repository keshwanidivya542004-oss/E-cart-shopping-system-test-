<?php
session_start();
include('db.php');

// URL se parameters pakadna
$name = isset($_GET['n']) ? mysqli_real_escape_string($conn, $_GET['n']) : 'Product';
$price = isset($_GET['p']) ? $_GET['p'] : '0';
$img = isset($_GET['i']) ? $_GET['i'] : 'default.png';

// Parameters for links
$params = "n=" . urlencode($name) . "&p=" . $price . "&i=" . $img;

// Smart Logic: Naam se category pehchanna
$is_fashion = (stripos($name, 'saree') !== false || stripos($name, 'shirt') !== false || stripos($name, 'kurti') !== false);
$is_footwear = (stripos($name, 'shoe') !== false || stripos($name, 'sandal') !== false);
$is_mobile = (stripos($name, 'phone') !== false || stripos($name, 'mobile') !== false || stripos($name, 'iphone') !== false);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-cart | <?php echo $name; ?></title>
    <style>
        /* --- RESET & NO UNDERLINE --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; text-decoration: none !important; }
        a { text-decoration: none !important; color: inherit !important; }
        
        body { background: #f1f3f6; color: #212121; }
        .app { width: 100%; max-width: 450px; background: white; min-height: 100vh; margin: auto; padding-bottom: 80px; position: relative; }
        
        /* Header: Uniform Blue Design */
        .header { padding: 15px; background: #2874f0; color: white; display: flex; align-items: center; gap: 20px; font-weight: bold; font-size: 18px; position: sticky; top: 0; z-index: 100; }
        .back-link { font-size: 24px; color: white !important; cursor: pointer; }

        /* Image Display */
        .img-box { width: 100%; height: 320px; display: flex; align-items: center; justify-content: center; background: #fff; padding: 20px; border-bottom: 1px solid #f0f0f0; }
        .img-box img { max-width: 100%; max-height: 100%; object-fit: contain; }

        /* Name & Price Section */
        .p-info { padding: 15px; border-bottom: 8px solid #f1f3f6; }
        .p-name { font-size: 18px; color: #333; margin-bottom: 8px; font-weight: normal; }
        .p-price { font-size: 26px; font-weight: bold; color: #000; }

        /* General Section Styling */
        .section { padding: 15px; border-bottom: 8px solid #f1f3f6; }
        .section-title { font-size: 12px; font-weight: bold; color: #878787; margin-bottom: 15px; text-transform: uppercase; }
        
        /* Selection Chips */
        .chip-group { display: flex; gap: 10px; flex-wrap: wrap; }
        .chip-group input { display: none; }
        .chip-label { padding: 10px 18px; border: 1.5px solid #ddd; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; background: white; }
        .chip-group input:checked + .chip-label { border-color: #2874f0; color: #2874f0; background: #f0f2ff; }

        /* Table Design */
        .size-table { width: 100%; border-collapse: collapse; font-size: 13px; text-align: center; margin-top: 10px; border: 1px solid #eee; }
        .size-table th, .size-table td { border: 1px solid #eee; padding: 10px; }
        .size-table th { background: #f9f9f9; color: #666; }

        /* FOOTER: Fixed and Balanced */
        .footer { 
            position: fixed; bottom: 0; width: 100%; max-width: 450px; 
            height: 60px; display: flex; background: white; 
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1); z-index: 1000; 
        }
        .footer a { 
            flex: 1; 
            display: flex; align-items: center; justify-content: center; 
            font-weight: bold; font-size: 15px; height: 100%; 
        }
        .btn-add { background: #fff; color: #212121 !important; border-top: 1px solid #eee; }
        .btn-buy { background: #fb641b; color: #fff !important; } /* Flipkart Orange */
    </style>
</head>
<body>

<div class="app">
    <div class="header">
        <a href="javascript:window.history.back();" class="back-link">⬅</a>
        <span>E-cart</span>
    </div>

    <div class="img-box">
        <img src="images/<?php echo $img; ?>">
    </div>

    <div class="p-info">
        <h2 class="p-name"><?php echo $name; ?></h2>
        <p class="p-price">₹<?php echo number_format($price); ?></p>
    </div>

    <?php if($is_fashion): ?>
        <div class="section">
            <p class="section-title">Select Size</p>
            <div class="chip-group">
                <label><input type="radio" name="s" checked><span class="chip-label">Free Size</span></label>
                <label><input type="radio" name="s"><span class="chip-label">S</span></label>
                <label><input type="radio" name="s"><span class="chip-label">M</span></label>
                <label><input type="radio" name="s"><span class="chip-label">L</span></label>
            </div>
            <p class="section-title" style="margin-top:20px;">Size Chart</p>
            <table class="size-table">
                <tr><th>Size</th><th>Bust</th><th>Length</th></tr>
                <tr><td>Free Size</td><td>38-44</td><td>5.5 Mtr</td></tr>
                <tr><td>M</td><td>40</td><td>28</td></tr>
            </table>
        </div>

    <?php elseif($is_footwear): ?>
        <div class="section">
            <p class="section-title">Select UK Size</p>
            <div class="chip-group">
                <label><input type="radio" name="f" checked><span class="chip-label">7</span></label>
                <label><input type="radio" name="f"><span class="chip-label">8</span></label>
                <label><input type="radio" name="f"><span class="chip-label">9</span></label>
                <label><input type="radio" name="f"><span class="chip-label">10</span></label>
            </div>
            <table class="size-table">
                <tr><th>UK</th><th>India</th><th>Length</th></tr>
                <tr><td>8</td><td>8</td><td>26.2 cm</td></tr>
            </table>
        </div>

    <?php elseif($is_mobile): ?>
        <div class="section">
            <p class="section-title">Storage / RAM</p>
            <div class="chip-group">
                <label><input type="radio" name="m" checked><span class="chip-label">128 GB</span></label>
                <label><input type="radio" name="m"><span class="chip-label">256 GB</span></label>
            </div>
            <p class="section-title" style="margin-top:20px;">Highlights</p>
            <p style="font-size:14px; color:#555; line-height:1.6;">
                • Brand Warranty Available<br>
                • Fast Charger Included<br>
                • 7 Days Replacement Policy
            </p>
        </div>

    <?php else: ?>
        <div class="section">
            <p class="section-title">Product Details</p>
            <p style="font-size:14px; color:#666; line-height:1.6;">
                This is a 100% original product with quality assurance from Blisscart. Secure packaging and fast delivery guaranteed.
            </p>
        </div>
    <?php endif; ?>

    <div class="footer">
        <a href="add-to-cart.php?<?php echo $params; ?>" class="btn-add">ADD TO CART</a>
        <a href="buynow.php?<?php echo $params; ?>" class="btn-buy">BUY NOW</a>
    </div>
</div>

</body>
</html>