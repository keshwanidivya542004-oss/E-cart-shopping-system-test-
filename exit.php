<?php
session_start();
include('db.php'); // Database connection zaroori hai

// Agar logout confirm ho jaye
if (isset($_POST['confirm_logout'])) {
    
    // Yahan hum orders delete karne ka logic likhenge
    // Maan lijiye aapne signup/login ke waqt phone ya user_id session mein rakha hai
    if (isset($_SESSION['phone'])) {
        $user_phone = $_SESSION['phone'];
        mysqli_query($conn, "DELETE FROM orders WHERE phone = '$user_phone'");
    } else {
        // Agar specific user nahi mil raha, toh safe side ke liye 
        // aap saare orders delete kar sakte ho (sirf testing ke liye)
        mysqli_query($conn, "DELETE FROM orders"); 
    }

    // Ab session khatam karo
    session_unset();
    session_destroy();
    header("Location: signup.php"); 
    exit();
}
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
        .back-arrow { color: white; font-size: 22px; margin-right: 15px; cursor: pointer; }

        .logout-container { padding: 40px 20px; text-align: center; }
        .logout-icon { font-size: 50px; margin-bottom: 20px; display: block; }
        .logout-msg { font-size: 18px; font-weight: bold; color: #212121; margin-bottom: 10px; }
        .warning-text { font-size: 13px; color: #d32f2f; font-weight: bold; margin-bottom: 30px; background: #ffebee; padding: 10px; border-radius: 4px; }

        .btn-logout { background: #fb641b; color: white; border: none; width: 100%; padding: 15px; border-radius: 2px; font-weight: bold; cursor: pointer; font-size: 16px; margin-bottom: 15px; }
        .btn-cancel { background: #fff; color: #2874f0; border: 1px solid #2874f0; width: 100%; padding: 15px; border-radius: 2px; font-weight: bold; cursor: pointer; font-size: 16px; display: block; text-align: center; }

        .footer-nav { position: fixed; bottom: 0; width: 100%; max-width: 450px; background: white; display: flex; justify-content: space-around; padding: 10px; border-top: 1px solid #ddd; z-index: 100; }
        .footer-nav a { font-size: 11px; color: #878787; text-align: center; }
    </style>
</head>
<body>
<div class="app">
    <div class="header">
        <a href="home.php" class="back-arrow">⬅</a>
        <span>Account Settings</span>
    </div>

    <div class="logout-container">
        <span class="logout-icon">⚠️</span>
        <div class="logout-msg">Confirm Logout?</div>
        <div class="warning-text">Dhyan dein: Logout karte hi aapke saare orders permanent delete ho jayenge!</div>

        <form method="POST">
            <button type="submit" name="confirm_logout" class="btn-logout">YES, DELETE & LOGOUT</button>
            <a href="home.php" class="btn-cancel">NO, KEEP MY ORDERS</a>
        </form>
    </div>

    <div class="footer-nav">
        <a href="home.php">🏠<br>Home</a>
        <a href="cart.php">🛒<br>Cart</a>
        <a href="order.php">📦<br>Order</a>
        <a href="exit.php" style="color:#2874f0;">🚪<br>Exit</a>
    </div>
</div>
</body>
</html>