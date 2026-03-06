<?php
session_start();
if (!isset($_SESSION['last_order'])) {
    header("Location: dashboard.php");
    exit();
}
$order = $_SESSION['last_order'];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Official Receipt - The Hungry Honk</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; background: #f4f4f4; padding: 20px; }
        .receipt-card { 
            max-width: 400px; 
            margin: auto; 
            background: white; 
            padding: 30px; 
            border: 1px solid #ddd;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .header { text-align: center; border-bottom: 2px dashed #000; padding-bottom: 10px; }
        .details { margin: 20px 0; font-size: 0.9rem; }
        .item-row { display: flex; justify-content: space-between; margin: 5px 0; }
        .total-section { border-top: 2px dashed #000; margin-top: 20px; padding-top: 10px; font-weight: bold; font-size: 1.2rem; }
        .footer { text-align: center; margin-top: 30px; font-size: 0.8rem; color: #777; }
        .btn-done { 
            display: block; text-align: center; background: #b35900; color: white; 
            padding: 10px; text-decoration: none; border-radius: 5px; margin-top: 20px;
            font-family: 'Segoe UI', sans-serif; font-weight: bold;
        }
    </style>
</head>
<body>

<div class="receipt-card">
    <div class="header">
        <h2 style="margin:0;">THE HUNGRY HONK</h2>
        <p>Order ID: <?php echo $order['order_id']; ?></p>
    </div>

    <div class="details">
        <p><b>Date:</b> <?php echo $order['date']; ?></p>
        <p><b>Customer:</b> <?php echo $order['name']; ?></p>
        <p><b>Table:</b> <?php echo $order['table']; ?></p>
        <p><b>Payment:</b> <?php echo $order['payment']; ?></p>
    </div>

    <div class="items">
        <?php foreach ($order['items'] as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
            <div class="item-row">
                <span><?php echo $item['quantity']; ?>x <?php echo $item['name']; ?></span>
                <span>₱<?php echo number_format($subtotal, 2); ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="total-section">
        <div class="item-row">
            <span>TOTAL</span>
            <span>₱<?php echo number_format($total, 2); ?></span>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for eating with us!</p>
        <p>Please show this to the server.</p>
    </div>

    <a href="dashboard.php" class="btn-done">Done / New Order</a>
</div>

</body>
</html>