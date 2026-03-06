<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary - The Hungry Honk</title>
    <style>
        :root { --brand-orange: #b35900; --bg-gray: #f4f4f4; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-gray); padding: 20px; }
        
        .summary-container { 
            background: white; max-width: 600px; margin: 30px auto; 
            padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
        }
        
        h2 { color: var(--brand-orange); border-bottom: 3px solid var(--brand-orange); padding-bottom: 10px; margin-bottom: 20px; }
        
        .order-row { padding: 15px 0; border-bottom: 1px solid #eee; }
        .main-item { display: flex; justify-content: space-between; font-weight: bold; font-size: 1.1rem; }
        .addon-item { font-size: 0.9rem; color: #666; margin-left: 20px; display: flex; justify-content: space-between; }
        
        .total-section { margin-top: 25px; font-size: 1.5rem; font-weight: 800; text-align: right; color: #333; }
        
        /* PAYMENT SECTION (Base sa Flowchart) */
        .payment-box { margin-top: 30px; padding-top: 20px; border-top: 2px dashed #ccc; }
        .payment-options { display: flex; gap: 10px; margin-top: 15px; }
        .method { 
            flex: 1; border: 2px solid #ddd; padding: 15px; border-radius: 12px; 
            text-align: center; cursor: pointer; transition: 0.3s; font-weight: bold;
        }
        .method:hover { border-color: var(--brand-orange); background: #fff8f0; }
        .method.selected { border-color: var(--brand-orange); background: var(--brand-orange); color: white; }

        .btn-confirm { 
            width: 100%; background: #28a745; color: white; border: none; 
            padding: 20px; border-radius: 12px; font-weight: bold; font-size: 1.2rem; 
            cursor: pointer; margin-top: 30px; transition: 0.3s;
        }
        .btn-confirm:hover { background: #218838; transform: scale(1.02); }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="summary-container">
    <h2>Order Summary</h2>
    
    <div id="order-list"></div>
    
    <div class="total-section">
        Grand Total: ₱<span id="final-total">0.00</span>
    </div>

    <div class="payment-box">
        <h3>Choose Payment Method</h3>
        <div class="payment-options">
            <div class="method" onclick="setPayment('Cash', this)">💵 Cash</div>
            <div class="method" onclick="setPayment('Card', this)">💳 Card</div>
            <div class="method" onclick="setPayment('GCash', this)">📱 GCash</div>
        </div>
    </div>

    <form action="process_order.php" method="POST" id="order-form">
        <input type="hidden" name="cart_json" id="cart_json">
        <input type="hidden" name="payment_method" id="payment_method" required>
        <button type="button" class="btn-confirm" onclick="validateOrder()">PLACE ORDER NOW</button>
    </form>

    <a href="dashboard.php" class="btn-back">← Back to Menu</a>
</div>

<script>
    // Kunin ang data mula sa LocalStorage na sinave natin sa Dashboard
    let cart = JSON.parse(localStorage.getItem('hungry_honk_cart')) || [];
    let total = 0;

    function renderSummary() {
        let listContainer = document.getElementById('order-list');
        let html = "";

        if(cart.length === 0) {
            listContainer.innerHTML = "<p>Your tray is empty.</p>";
            return;
        }

        cart.forEach(item => {
            let itemTotal = item.price;
            html += `
                <div class="order-row">
                    <div class="main-item">
                        <span>${item.name}</span>
                        <span>₱${item.price.toFixed(2)}</span>
                    </div>`;
            
            item.addons.forEach(addon => {
                html += `
                    <div class="addon-item">
                        <span>+ ${addon.name}</span>
                        <span>₱${addon.price.toFixed(2)}</span>
                    </div>`;
                itemTotal += addon.price;
            });

            html += `</div>`;
            total += itemTotal;
        });

        listContainer.innerHTML = html;
        document.getElementById('final-total').innerText = total.toFixed(2);
        document.getElementById('cart_json').value = JSON.stringify(cart);
    }

    function setPayment(method, element) {
        // Alisin ang 'selected' class sa iba
        document.querySelectorAll('.method').forEach(m => m.classList.remove('selected'));
        // I-add ang 'selected' class sa pinindot
        element.classList.add('selected');
        // I-set ang value sa hidden input
        document.getElementById('payment_method').value = method;
    }

    function validateOrder() {
        const payment = document.getElementById('payment_method').value;
        if(cart.length === 0) {
            alert("Empty cart!");
            return;
        }
        if(!payment) {
            alert("Please select a payment method!");
            return;
        }
        // Kung okay lahat, i-submit ang form
        document.getElementById('order-form').submit();
    }

    renderSummary();
</script>

</body>
</html>