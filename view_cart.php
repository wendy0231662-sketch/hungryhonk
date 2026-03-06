<?php
session_start();
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Tray - The Hungry Honk</title>
    <style>
        :root { --brand-orange: #b35900; --bg-gray: #f4f4f4; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-gray); padding: 40px; }
        
        .cart-container { 
            max-width: 900px; 
            margin: auto; 
            background: white; 
            padding: 40px; 
            border-radius: 30px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.05); 
        }

        h2 { 
            color: var(--brand-orange); 
            border-bottom: 2px solid #eee; 
            padding-bottom: 15px; 
            margin-bottom: 25px; 
        }

        table { width: 100%; border-collapse: collapse; }
        
        th { 
            text-align: left; 
            color: #888; 
            font-size: 0.9rem; 
            padding: 10px; 
            border-bottom: 2px solid #eee; 
        }

        td { 
            padding: 20px 10px; 
            border-bottom: 1px solid #fafafa; 
            vertical-align: middle; 
        }

        /* --- QUANTITY CONTROLS --- */
        .qty-controls { display: flex; align-items: center; gap: 10px; }
        
        .btn-qty { 
            background: #eee; 
            border: none; 
            width: 30px; 
            height: 30px; 
            border-radius: 50%; 
            cursor: pointer; 
            font-weight: bold; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            text-decoration: none; 
            color: #333; 
            transition: 0.2s;
            font-size: 1.1rem;
        }

        .btn-qty:hover { background: var(--brand-orange); color: white; }

        .item-name { font-weight: bold; color: #333; font-size: 1.1rem; }
        
        .total-row { 
            font-size: 1.8rem; 
            font-weight: 800; 
            text-align: right; 
            padding-top: 30px; 
            color: #000; 
        }

        /* --- BUTTONS --- */
        .btn-group { 
            display: flex; 
            justify-content: space-between; 
            margin-top: 40px; 
            align-items: center; 
        }

        .btn { 
            padding: 15px 30px; 
            border-radius: 12px; 
            border: none; 
            font-weight: bold; 
            cursor: pointer; 
            text-decoration: none; 
            transition: 0.3s; 
        }

        .btn-back { background: #ececec; color: #555; }
        .btn-back:hover { background: #ddd; }

        .btn-checkout { 
            background: var(--brand-orange); 
            color: white; 
            font-size: 1.1rem; 
            box-shadow: 0 4px 15px rgba(179, 89, 0, 0.3); 
        }

        .btn-checkout:hover { transform: scale(1.02); }

        .remove-link { 
            color: #d9534f; 
            text-decoration: none; 
            font-size: 1.5rem; 
            font-weight: bold; 
            padding: 5px 10px;
        }

        .remove-link:hover { color: #c9302c; }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>My Order Tray</h2>

    <?php if (empty($cart)): ?>
        <div style="text-align: center; padding: 60px; color: #999;">
            <p style="font-size: 1.2rem;">Your tray is empty. Go get some food!</p>
            <br>
            <a href="dashboard.php" class="btn btn-back">Back to Menu</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th style="text-align: center;">Qty</th>
                    <th>Subtotal</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $id => $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td class="item-name"><?php echo $item['name']; ?></td>
                    <td>₱<?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <div class="qty-controls" style="justify-content: center;">
                            <a href="update_cart.php?id=<?php echo $id; ?>&action=minus" class="btn-qty">-</a>
                            <span style="font-weight: bold; min-width: 25px; text-align: center; font-size: 1.1rem;">
                                <?php echo $item['quantity']; ?>
                            </span>
                            <a href="update_cart.php?id=<?php echo $id; ?>&action=add" class="btn-qty">+</a>
                        </div>
                    </td>
                    <td style="font-weight: 800;">₱<?php echo number_format($subtotal, 2); ?></td>
                    <td style="text-align: center;">
                        <a href="remove_item.php?id=<?php echo $id; ?>" 
                           onclick="return confirm('Remove this item?')" 
                           class="remove-link">
                           &times;
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-row">
            Total: ₱<?php echo number_format($total, 2); ?>
        </div>

        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-back">Add More Food</a>
            <button onclick="processOrder()" class="btn btn-checkout">Confirm & Pay</button>
        </div>
    <?php endif; ?>
</div>

<script>
    function processOrder() {
        // Pinagsamang confirmation at redirect sa checkout.php
        if(confirm("Verify items and proceed to checkout?")) {
            window.location.href = "checkout.php";
        }
    }
</script>

</body>
</html>