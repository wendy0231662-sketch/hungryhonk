<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;

if (empty($cart)) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - The Hungry Honk</title>
    <style>
        :root { --brand-orange: #b35900; --bg-gray: #f4f4f4; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-gray); padding: 40px; }
        .checkout-container { max-width: 600px; margin: auto; background: white; padding: 40px; border-radius: 30px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
        h2 { color: var(--brand-orange); margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        .summary-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px style solid #eee; }
        .total-pay { font-size: 1.5rem; font-weight: 800; margin-top: 20px; text-align: right; }
        .btn-pay { width: 100%; background: var(--brand-orange); color: white; padding: 15px; border: none; border-radius: 12px; font-size: 1.1rem; font-weight: bold; cursor: pointer; margin-top: 20px; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2>Finalize Payment</h2>
    
    <div id="order-summary">
        <?php foreach ($cart as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
            <div class="summary-item">
                <span><?php echo $item['quantity']; ?>x <?php echo $item['name']; ?></span>
                <span>₱<?php echo number_format($subtotal, 2); ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="total-pay">Total to Pay: ₱<?php echo number_format($total, 2); ?></div>

    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

    <form action="place_order.php" method="POST">
        <div class="form-group">
            <label>Customer Name</label>
            <input type="text" name="customer_name" required placeholder="Enter your name">
        </div>

        <div class="form-group">
            <label>Table Number</label>
            <select name="table_no" required>
                <option value="1">Table 1</option>
                <option value="2">Table 2</option>
                <option value="3">Table 3</option>
                <option value="4">Table 4</option>
                <option value="5">Table 5 (NFC Enabled)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment_method">
                <option value="Cash">Cash at Counter</option>
                <option value="GCash">GCash</option>
                <option value="Maya">Maya</option>
            </select>
        </div>

        <button type="submit" class="btn-pay">Confirm Payment & Order</button>
        <a href="view_cart.php" style="display:block; text-align:center; margin-top:15px; color:#888; text-decoration:none;">Go back to Tray</a>
    </form>
</div>

</body>
</html>