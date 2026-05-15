<?php
session_start();
include('db.php');

$res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-cart Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: #f4f7f9; color: #333; }
        .admin-header { background: #2874f0; color: white; padding: 20px; text-align: center; position: sticky; top: 0; z-index: 100; }
        .container { max-width: 1000px; margin: 20px auto; padding: 10px; }
        .stat-card { background: white; padding: 15px; border-radius: 8px; flex: 1; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border-left: 5px solid #2874f0; }
        .table-box { background: white; border-radius: 8px; overflow-x: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; min-width: 800px; }
        th { background: #f8f9fa; color: #555; padding: 15px; text-align: left; font-size: 13px; border-bottom: 2px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 14px; }
        .badge { background: #e8f5e9; color: #2e7d32; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: bold; }
    </style>
</head>
<body>

<div class="admin-header">
    <h2 style="margin:0;">E-cart Admin Panel</h2>
</div>

<div class="container">
    <div style="display: flex; gap: 15px; margin-bottom: 20px;">
        <div class="stat-card">
            <h3 style="margin:0; font-size:14px; color:#878787;">TOTAL ORDERS</h3>
            <p style="margin:5px 0 0; font-size:20px; font-weight:bold;"><?php echo mysqli_num_rows($res); ?></p>
        </div>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Customer Name</th>
                    <th>Contact & Address</th>
                    <th>Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><strong><?php echo $row['customer_name']; ?></strong></td>
                    <td><?php echo $row['phone']; ?><br><small><?php echo $row['address']; ?></small></td>
                    <td>₹<?php echo number_format($row['price']); ?></td>
                    <td><span class="badge">COD - Pending</span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>