<?php
session_start();

// --- REMOVE LOGIC START ---
// Agar URL mein 'remove' index milta hai, toh use yahi delete kar do
if (isset($_GET['remove'])) {
    $index = $_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        // Index ko reset karo taaki array makkhan chale
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    // Refresh karke clean URL par wapis aa jao
    header("Location: cart.php");
    exit();
}
// --- REMOVE LOGIC END ---

$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; text-decoration: none !important; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f1f3f6; }
        .app { max-width: 450px; margin: auto; background: white; min-height: 100vh; padding-bottom: 120px; }
        
        /* Header Blue Style */
        .header { background: #2874f0; color: white; padding: 15px; font-weight: bold; display: flex; align-items: center; position: sticky; top:0; z-index:100; }
        
        /* Card & Remove Button */
        .card { background: white; padding: 15px; border-bottom: 1px solid #f0f0f0; }
        .item-main { display: flex; gap: 15px; align-items: center; }
        .card img { width: 65px; height: 65px; object-fit: contain; }
        .remove-bar { border-top: 1px solid #f1f3f6; margin-top: 12px; padding-top: 10px; text-align: center; }
        .remove-link { color: #555; font-size: 13px; font-weight: bold; display: block; width: 100%; }

        /* Price Section */
        .price-details { padding: 15px; background: white; margin-top: 10px; border-top: 8px solid #f1f3f6; }
        .row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .total-row { border-top: 1px dashed #ccc; padding-top: 10px; font-weight: bold; font-size: 16px; margin-top: 10px; }
        
        /* Checkout & Nav */
        .checkout-bar { position: fixed; bottom: 58px; width: 100%; max-width: 450px; background: white; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #eee; z-index: 100; }
        .btn-place { background: #fb641b; color: white; padding: 12px 25px; font-weight: bold; border-radius: 2px; }
        .footer-nav { position: fixed; bottom: 0; width: 100%; max-width: 450px; background: white; display: flex; justify-content: space-around; padding: 10px; border-top: 1px solid #ddd; z-index: 100; }
        .footer-nav a { font-size: 11px; color: #878787; text-align: center; }
    </style>
</head>
<body>
<div class="app">
    <div class="header">
        <a href="home.php" style="color:white; margin-right:15px;">⬅</a>
        My Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : '0'; ?>)
    </div>

    <?php if(!empty($_SESSION['cart'])): ?>
        <?php foreach($_SESSION['cart'] as $key => $item): $total += $item['price']; ?>
            <div class="card">
                <div class="item-main">
                    <img src="images/<?php echo $item['img']; ?>">
                    <div>
                        <p style="margin:0; font-size:14px; color:#212121;"><?php echo $item['name']; ?></p>
                        <p style="font-weight:bold; color:#212121; margin: 5px 0;">₹<?php echo number_format($item['price']); ?></p>
                    </div>
                </div>
                <div class="remove-bar">
                    <a href="cart.php?remove=<?php echo $key; ?>" class="remove-link" onclick="return confirm('Remove this item?')">🗑 REMOVE</a>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="price-details">
            <p style="color:#878787; font-weight:bold; font-size:11px; margin-bottom:15px; letter-spacing:1px;">PRICE DETAILS</p>
            <div class="row"><span>Price (<?php echo count($_SESSION['cart']); ?> items)</span><span>₹<?php echo number_format($total); ?></span></div>
            <div class="row"><span>Delivery Charges</span><span style="color:#388e3c;">FREE</span></div>
            <div class="total-row"><span>Total Amount</span><span>₹<?php echo number_format($total); ?></span></div>
        </div>

        <div class="checkout-bar">
            <div><p style="margin:0; font-weight:bold; font-size:18px;">₹<?php echo number_format($total); ?></p></div>
            <a href="checkout.php" class="btn-place">PLACE ORDER</a>
        </div>
    <?php else: ?>
        <div style="text-align:center; padding-top:100px;">
            <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" width="80" style="opacity:0.6;">
            <h3 style="color:#878787; margin-top:15px;">Your cart is empty!</h3>
            <a href="home.php" style="color:#2874f0; font-weight:bold; display:block; margin-top:15px; font-size:14px;">Shop Now</a>
        </div>
    <?php endif; ?>

    <div class="footer-nav">
        <a href="home.php">🏠<br>Home</a>
        <a href="cart.php" style="color:#2874f0;">🛒<br>Cart</a>
        <a href="order.php">📦<br>Order</a>
        <a href="exit.php">🚪<br>Exit</a>
    </div>
</div>
</body>
</html>