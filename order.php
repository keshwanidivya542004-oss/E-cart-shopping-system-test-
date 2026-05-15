<?php
session_start();
include('db.php');

if(isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    mysqli_query($conn, "DELETE FROM orders WHERE id='$id'");
    header('Location: order.php');
    exit();
}
$res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; text-decoration: none !important; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f1f3f6; }
        .app { max-width: 450px; margin: auto; background: white; min-height: 100vh; padding-bottom: 70px; }
        .header { background: #2874f0; color: white; padding: 15px; font-weight: bold; display: flex; align-items: center; position: sticky; top: 0; z-index: 100; }
        .back-arrow { color: white; font-size: 22px; margin-right: 15px; }
        .order-card { background: white; padding: 15px; display: flex; gap: 15px; border-bottom: 1px solid #eee; align-items: center; }
        .order-card img { width: 60px; height: 60px; object-fit: contain; }
        .status { color: #26a541; font-size: 13px; font-weight: bold; margin-bottom: 2px; }
        .p-name { font-size: 14px; color: #212121; margin: 0; }
        .cancel-btn { color: #fb641b; font-size: 12px; font-weight: bold; border: 1px solid #fb641b; padding: 4px 10px; border-radius: 4px; display: inline-block; margin-top: 8px; }
        .footer-nav { position: fixed; bottom: 0; width: 100%; max-width: 450px; background: white; display: flex; justify-content: space-around; padding: 10px; border-top: 1px solid #ddd; }
        .footer-nav a { font-size: 12px; color: #878787; text-align: center; }
    </style>
</head>
<body>
<div class="app">
    <div class="header">
        <a href="home.php" class="back-arrow">⬅</a>
        <span>My Orders</span>
    </div>

    <?php 
    // Check karo ki database mein orders hain ya nahi
    if(mysqli_num_rows($res) > 0): 
        while($row = mysqli_fetch_assoc($res)): 
    ?>
        <div class="order-card">
            <img src="images/<?php echo $row['img']; ?>">
            <div>
                <div class="status">🚚 Arriving by <?php echo date('d M', strtotime($row['delivery_date'])); ?></div>
                <p class="p-name"><?php echo $row['product_name']; ?></p>
                <p style="font-size:12px; color:#878787; margin:2px 0;">Total: ₹<?php echo number_format($row['price']); ?></p>
                <a href="order.php?cancel=<?php echo $row['id']; ?>" class="cancel-btn">Cancel Order</a>
            </div>
        </div>
    <?php 
        endwhile; 
    else: 
    ?>
        <div style="text-align:center; padding: 100px 20px;">
            <div style="font-size: 60px; margin-bottom: 20px;">📦</div>
            <h3 style="color: #212121; margin-bottom: 10px;">No Orders Found!</h3>
            <p style="color: #878787; font-size: 14px; margin-bottom: 30px;">
                Aapne abhi tak kuch order nahi kiya hai. E-cart par best offers check karein!
            </p>
            <a href="home.php" style="background: #2874f0; color: white; padding: 12px 40px; border-radius: 4px; font-weight: bold; display: inline-block;">
                START SHOPPING
            </a>
        </div>
    <?php endif; ?>

    <div class="footer-nav">
        <a href="home.php">🏠<br>Home</a>
        <a href="cart.php">🛒<br>Cart</a>
        <a href="order.php" style="color:#2874f0;">📦<br>Order</a>
        <a href="exit.php">🚪<br>Exit</a>
    </div>
</div>
</body>
</html>