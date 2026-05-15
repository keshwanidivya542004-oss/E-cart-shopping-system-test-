<?php
session_start();
include('db.php');

// Agar cart khali hai toh checkout access nahi hona chahiye
if(empty($_SESSION['cart'])) {
    header('Location: home.php');
    exit();
}

if(isset($_POST['confirm'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']); 
    $phone = mysqli_real_escape_string($conn, $_POST['phone']); 
    $addr = mysqli_real_escape_string($conn, $_POST['addr']);
    $del_date = date('Y-m-d', strtotime('+7 days'));

    foreach($_SESSION['cart'] as $item) {
        $n = $item['name']; $p = $item['price']; $i = $item['img'];
        mysqli_query($conn, "INSERT INTO orders (product_name, price, img, customer_name, address, phone, payment_mode, delivery_date) 
        VALUES ('$n', '$p', '$i', '$name', '$addr', '$phone', 'Cash on Delivery', '$del_date')");
    }
    unset($_SESSION['cart']);
    echo "<script>alert('Order Placed Successfully!'); window.location='order.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { box-sizing: border-box; text-decoration: none !important; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f1f3f6; }
        .app { max-width: 450px; margin: auto; background: white; min-height: 100vh; }
        
        /* Header with Home Arrow */
        .header { 
            background: #2874f0; 
            color: white; 
            padding: 15px; 
            font-weight: bold; 
            display: flex; 
            align-items: center; 
            position: sticky; 
            top: 0; 
            z-index: 100;
        }
        .back-arrow { color: white; font-size: 22px; margin-right: 15px; cursor: pointer; }

        .form-box { padding: 20px; }
        label { font-size: 12px; color: #878787; font-weight: bold; display: block; margin-bottom: 5px; }
        input, textarea { 
            width: 100%; padding: 12px; margin-bottom: 20px; 
            border: 1px solid #ddd; border-radius: 4px; 
            background: #fdfdfd; font-size: 14px; outline: none;
        }
        input:focus { border-color: #2874f0; }
        
        .cod-box { 
            background: #e8f5e9; padding: 15px; border-radius: 4px; 
            margin-bottom: 25px; border: 1px solid #c8e6c9; 
            display: flex; align-items: center; gap: 10px;
        }
        .btn-confirm { 
            background: #fb641b; color: white; border: none; 
            width: 100%; padding: 15px; border-radius: 2px; 
            font-weight: bold; cursor: pointer; font-size: 16px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="app">
    <div class="header">
        <a href="home.php" class="back-arrow">⬅</a>
        <span>Delivery Details</span>
    </div>

    <div class="form-box">
        <form method="POST">
            <label>FULL NAME</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>PHONE NUMBER</label>
            <input type="number" name="phone" placeholder="10-digit mobile number" required>

            <label>DELIVERY ADDRESS</label>
            <textarea name="addr" placeholder="House No, Building, Street, Area, Pincode" rows="4" required></textarea>
            
            <div class="cod-box">
                <span style="font-size: 20px;">💵</span>
                <div>
                    <div style="font-weight: bold; color: #2e7d32; font-size: 14px;">Cash on Delivery</div>
                    <div style="font-size: 11px; color: #666;">Pay when you receive your order</div>
                </div>
            </div>

            <button type="submit" name="confirm" class="btn-confirm">CONFIRM ORDER</button>
        </form>
    </div>
</div>
</body>
</html>