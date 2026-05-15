<?php
session_start();
include('db.php');

$cat = isset($_GET['cat']) ? strtolower($_GET['cat']) : 'fashion';
$sub = isset($_GET['sub']) ? strtolower($_GET['sub']) : '';

$display_title = strtoupper($cat);
if ($sub != '') { $display_title = strtoupper($sub . ' ' . $cat); }
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-cart - <?php echo $display_title; ?></title>
    <style>
        * { box-sizing: border-box; text-decoration: none !important; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f1f3f6; color: #212121; }
        .app { max-width: 450px; margin: auto; background: white; min-height: 100vh; padding-bottom: 30px; }
        
        /* Header */
        .header { padding: 15px; background: #2874f0; color: white; display: flex; align-items: center; gap: 15px; font-weight: bold; position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .header a { color: white; font-size: 22px; }
        
        /* Selection Box for Fashion/Footwear */
        .selection-box { padding: 20px; text-align: center; }
        .select-card { display: flex; align-items: center; justify-content: space-between; padding: 22px; margin-bottom: 12px; border-radius: 8px; font-weight: bold; border: 1px solid #e0e0e0; font-size: 16px; }
        .men-card { background: #f5faff; color: #1565c0; border-left: 5px solid #1565c0; }
        .women-card { background: #fff5f8; color: #c2185b; border-left: 5px solid #c2185b; }
        .kids-card { background: #fff9f0; color: #e65100; border-left: 5px solid #e65100; }
        
        /* Product Grid */
        .product-section { padding: 8px; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .card { border: 1px solid #f0f0f0; border-radius: 4px; padding: 10px; background: #fff; display: flex; flex-direction: column; justify-content: space-between; }
        .card img { width: 100%; height: 120px; object-fit: contain; margin-bottom: 5px; }
        .card h4 { font-size: 13px; margin: 5px 0; color: #212121; height: 34px; overflow: hidden; line-height: 1.3; font-weight: 500; }
        .card .price { color: #388e3c; font-weight: bold; margin: 2px 0 10px 0; font-size: 15px; }
        
        /* Flipkart Style Buttons */
        .add-btn { display: block; width: 100%; padding: 10px; background: #ff9f00; color: white !important; border-radius: 2px; font-size: 12px; font-weight: bold; text-align: center; border: none; cursor: pointer; }
        .buy-btn { display: block; width: 100%; padding: 10px; background: #fb641b; color: white !important; border-radius: 2px; margin-top: 6px; font-size: 12px; font-weight: bold; text-align: center; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="app">
    <div class="header"><a href="home.php">⬅</a><span><?php echo $display_title; ?></span></div>

    <?php if (($cat == 'fashion' || $cat == 'footwear') && $sub == ''): ?>
        <div class="selection-box">
            <a href="product.php?cat=<?php echo $cat; ?>&sub=men" class="select-card men-card">🕺 Men's <?php echo ucfirst($cat); ?> <span>➔</span></a>
            <a href="product.php?cat=<?php echo $cat; ?>&sub=women" class="select-card women-card">💃 Women's <?php echo ucfirst($cat); ?> <span>➔</span></a>
            <a href="product.php?cat=<?php echo $cat; ?>&sub=kids" class="select-card kids-card">👶 Kids' <?php echo ucfirst($cat); ?> <span>➔</span></a>
        </div>
    <?php else: ?>
        <div class="product-section">
            <div class="grid">
                <?php
                function createCard($name, $price, $img) {
                    $params = "n=".urlencode($name)."&p=".$price."&i=".$img;
                    echo '<div class="card">
                            <a href="detail.php?'.$params.'">
                                <img src="images/'.$img.'">
                                <h4>'.$name.'</h4>
                                <p class="price">₹'.number_format($price).'</p>
                            </a>
                            <a href="add-to-cart.php?'.$params.'" class="add-btn">ADD TO CART</a>
                            <a href="buynow.php?'.$params.'" class="buy-btn">BUY NOW</a>
                          </div>';
                }

                // --- CATEGORY DATA ---
                if ($cat == 'smartphone' || $cat == 'smartphones') {
                    createCard("iPhone 15 (Blue)", "79999", "p1.png");
                    createCard("Samsung S24 Ultra", "124000", "p2.png");
        
                    createCard("Google Pixel 8", "62999", "p4.png");
                    createCard("Nothing Phone 2", "36999", "p5.png");
                }
                elseif ($cat == 'electronics') {
                    createCard("Asus Vivobook 16", "45000", "e1.png");
                    createCard("Sony Headphones", "19999", "e2.png");
            
                    createCard("Gaming Mouse", "1200", "e4.png");
                    createCard("External SSD 1TB", "6500", "e5.png");
                }
                elseif ($cat == 'fashion' && $sub == 'men') {
                    createCard("Cotton Formal T-Shirt", "899", "men1.png");
                    createCard("Straight Fit Jeans", "599", "m2.png");
                    createCard("Casual Jacket", "899", "m3.png");
                    createCard("Graphic T-shirt", "499", "m4.png");
                    createCard("Leather Watch", "799", "m5.png");
                }
                elseif ($cat == 'fashion' && $sub == 'women') {
                    createCard("Designer Saree", "999", "saree1.png");
                    createCard("Anarkali Kurti", "1100", "w2.png");
                    createCard("Stiletto Heels", "799", "w3.png");
                    createCard("Floral Summer Top", "399", "w4.png");
                    createCard("Leather Handbag", "700", "w5.png");
                }
                elseif ($cat == 'fashion' && $sub == 'kids') {
                    createCard("Kids Printed Tee", "350", "k1.png");
                    createCard("Party Wear Frock", "999", "k2.png");
                    createCard("Kids Denim", "750", "k3.png");
                    createCard("Cartoon Suit", "1100", "k4.png");
                    createCard("Kids Puffer Jacket", "1599", "k5.png");
                }
                elseif ($cat == 'footwear' && $sub == 'men') {
                    createCard("Running Shoes", "500", "sm1.png");
                    createCard("Formal Brogues", "840", "sm2.png");
                    createCard("White Sneakers", "699", "sm4.png");
                
                }
                elseif ($cat == 'footwear' && $sub == 'women') {
                    createCard("Bridal Heels", "1999", "sw1.png");
                    createCard("Ethnic Juttis", "799", "sw2.png");
                    createCard("Comfort Flats", "450", "sw5.png");
                }
                elseif ($cat == 'footwear' && $sub == 'kids') {
                    createCard("School Canvas", "400", "sk1.png");
                    createCard("Baby Booties", "399", "sk4.png");
                    createCard("Kids Clogs", "299", "sk5.png");
                }
                elseif ($cat == 'beauty') {
                    createCard("Face Cleanser", "400", "b1.png");
                    createCard("Sunscreen Lotion", "250", "b2.png");
                    createCard("Red Matte Lipstick", "299", "b3.png");
                }
                elseif ($cat == 'toys') {
                    createCard("Giant Teddy Bear", "799", "t1.png");
                    createCard("Remote Control Car", "499", "t2.png");
                    createCard("Building Blocks", "299", "t3.png");
                    createCard("Kitchen Toy Set", "850", "t5.png");
                }
                elseif ($cat == 'sports') {
                    
                    createCard("Training Football", "599", "s2.png");
                    createCard("Pro Racket Set", "798", "s3.png");
                    createCard("Anti-skid Yoga Mat", "650", "s5.png");
                }
                elseif ($cat == 'fragrance') {
                    createCard("Men's Sport Deo", "217", "f3.png");
                    createCard("Pocket Spray Pack", "299", "f4.png");
                    createCard("Luxury Gift Set", "450", "f5.png");
                }
                ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>