<?php
session_start();
require('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Search Suggestions
$suggestions_query = @mysqli_query($conn, "SELECT DISTINCT category FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-cart - Home</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f7f6; display: flex; justify-content: center; min-height: 100vh; }

        .app-container {
            width: 100%;
            max-width: 450px;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
            position: relative;
        }

        /* Header Style */
        .app-header { 
            background: #8397fb; 
            padding: 20px 15px; 
            color: white; 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
        }
        .brand { font-size: 24px; font-weight: bold; margin-bottom: 12px; display: block; }
        
        .search-box { width: 100%; position: relative; }
        .search-box input {
            width: 100%; 
            padding: 12px 15px; 
            border-radius: 10px; 
            border: none; 
            outline: none; 
            font-size: 14px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .app-content { flex: 1; padding: 15px; padding-bottom: 80px; }
        .section-title { font-size: 18px; font-weight: 600; margin-bottom: 15px; color: #333; }

        /* Category Items */
        .category-list { display: flex; flex-direction: column; gap: 12px; }
        .cat-item {
            background: #fff; padding: 18px; border-radius: 12px; text-decoration: none;
            color: #444; border: 1px solid #f0f0f0; display: flex; align-items: center;
            gap: 15px; font-size: 16px; font-weight: 500; transition: 0.3s;
        }
        .cat-item:hover {
            border-color: #8397fb; transform: translateX(10px); color: #8397fb; background: #f8f9ff;
        }

        /* Navigation */
        .bottom-nav { 
            position: fixed; bottom: 0; width: 100%; max-width: 450px; 
            background: white; display: flex; justify-content: space-around; 
            padding: 12px 0; border-top: 1px solid #eee; 
        }
        .nav-link { text-align: center; text-decoration: none; font-size: 12px; color: #999; flex: 1; }
        .nav-link.active { color: #8397fb; font-weight: bold; }
    </style>
</head>
<body>

<div class="app-container">
    <header class="app-header">
        <span class="brand">E-cart</span>
        <form action="product.php" method="GET" class="search-box">
            <input list="cat-suggestions" name="cat" placeholder="Search (e.g. Fashion, Sports...)" autocomplete="off">
            <datalist id="cat-suggestions">
                <option value="Fashion">
                <option value="Fragrance">
                <option value="Footwear">
                <option value="Sports">
                <option value="Electronics">
                <option value="Mobiles">
                <?php 
                if($suggestions_query) {
                    while($row = mysqli_fetch_assoc($suggestions_query)) {
                        echo '<option value="'.htmlspecialchars($row['category']).'">';
                    }
                }
                ?>
            </datalist>
        </form>
    </header>

    <main class="app-content">
        <h4 class="section-title">Categories</h4>
        <div class="category-list">
            <a href="product.php?cat=fashion" class="cat-item"><span>👕</span> Fashion</a>
            <a href="product.php?cat=electronics" class="cat-item"><span>🎧</span> Electronics</a>
            <a href="product.php?cat=smartphone" class="cat-item"><span>📱</span> Mobiles</a>
            <a href="product.php?cat=footwear" class="cat-item"><span>👟</span> Footwear</a>
            <a href="product.php?cat=sports" class="cat-item"><span>🏒</span> Sports</a>
            <a href="product.php?cat=toys" class="cat-item"><span>🧸</span> Toys & More</a>
            <a href="product.php?cat=fragrance" class="cat-item"><span>🌸</span> Fragrance</a>
            <a href="product.php?cat=beauty" class="cat-item"><span>💄</span> Beauty</a>
        </div>
    </main>

    <nav class="bottom-nav">
        <a href="home.php" class="nav-link active">🏠<br>Home</a>
        <a href="cart.php"class="nav-link">🛒<br>Cart</a>
        <a href="order.php" class="nav-link">📦<br>Order</a>
        <a href="exit.php" class="nav-link">🚪<br>Exit</a>   </nav>
</div>

</body>
</html>