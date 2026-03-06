<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }
$user_name = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Hungry Honk - Full Menu</title>
    <style>
        :root {
            --brand-orange: #b35900; 
            --bg-gray: #f4f4f4;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--bg-gray); padding-bottom: 80px; }

        /* --- NAVIGATION --- */
        nav { 
            background: var(--brand-orange); 
            color: white; 
            padding: 15px 50 :root { --brand-orange: #b35900; --bg-gray: #f4f4f4; --white: #ffffff; }
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 1000; box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .nav-left { display: flex; align-items: center; gap: 15px; padding-left: 20px;}
        .nav-left img { border-radius: 50%; width: 45px; height: 45px; background: white; padding: 2px; }
        .nav-right { padding-right: 20px; }
        .logout-btn { background: #d9534f; color: white; text-decoration: none; padding: 6px 18px; border-radius: 5px; font-weight: bold; font-size: 0.8rem; }

        /* --- CATEGORY SECTION --- */
        .category-wrapper { background: var(--white); padding: 15px 20px; display: flex; flex-direction: column; align-items: center; gap: 15px; border-bottom: 1px solid #ddd; }
        .category-pills { display: flex; gap: 10px; overflow-x: auto; max-width: 100%; padding: 5px; }
        .pill { background-color: #eee; color: #555; border: none; padding: 10px 25px; border-radius: 30px; font-size: 0.85rem; cursor: pointer; font-weight: 600; white-space: nowrap; transition: 0.3s; }
        .pill.active { background-color: var(--brand-orange); color: white; }

        /* --- MENU GRID --- */
        .section-title { padding: 30px 50px 10px; font-size: 1.6rem; display: flex; align-items: center; gap: 12px; color: #333; }
        .section-title::before { content: ""; display: inline-block; width: 5px; height: 30px; background: var(--brand-orange); }
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; padding: 20px 50px; }

        .card { background: var(--white); border-radius: 15px; padding: 20px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: 0.3s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .card .icon { font-size: 2.5rem; margin-bottom: 15px; display: block; }
        .card h4 { font-size: 0.95rem; color: #222; margin-bottom: 5px; text-transform: uppercase; font-weight: bold; }
        .card .flavor { font-size: 0.75rem; color: var(--brand-orange); font-weight: bold; margin-bottom: 12px; display: block; height: 15px; }
        .card .price { font-size: 1.1rem; font-weight: 800; color: #333; margin-bottom: 15px; }

        .btn-add { background-color: var(--brand-orange); color: white; border: none; width: 100%; padding: 10px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 0.85rem; }

        /* --- MODAL STYLE --- */
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: none; justify-content: center; align-items: center; z-index: 2000; }
        .modal-content { background: var(--bg-gray); padding: 30px; border-radius: 25px; width: 95%; max-width: 800px; max-height: 90vh; overflow-y: auto; position: relative; }
        .modal-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; margin-top: 20px; }
        .modal-footer { display: flex; gap: 10px; margin-top: 25px; }
        .btn-no { flex: 1; background: #6c757d; color: white; border: none; padding: 15px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        .btn-done { flex: 1; background: #28a745; color: white; border: none; padding: 15px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        #status-message { text-align: center; color: #28a745; font-weight: bold; height: 20px; margin-bottom: 10px; }

        /* --- FLOATING CART BUTTON --- */
        #cart-counter {
            position: fixed; bottom: 30px; right: 30px; background: #28a745; color: white;
            padding: 15px 30px; border-radius: 50px; font-weight: bold; cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3); z-index: 9999; display: none; transition: 0.3s;
        }
        #cart-counter:hover { transform: scale(1.1); background: #218838; }
    </style>
</head>
<body>

    <nav>
        <div class="nav-left">
            <img src="logo.jpg.jpg" alt="Logo">
            <h2>The Hungry Honk</h2>
        </div>
        <div class="nav-right">
            <span style="margin-right:10px;">Welcome, <b><?php echo $user_name; ?>!</b></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="category-wrapper">
        <div class="category-pills">
            <button class="pill active" onclick="filterMenu('all', this)">All Menu</button>
            <button class="pill" onclick="filterMenu('burger', this)">Burgers</button>
            <button class="pill" onclick="filterMenu('chicken', this)">Chicken</button>
            <button class="pill" onclick="filterMenu('pasta', this)">Pasta</button>
            <button class="pill" onclick="filterMenu('sides', this)">Fries & Sides</button>
            <button class="pill" onclick="filterMenu('drinks', this)">Drinks</button>
        </div>
    </div>

    <div class="section-title" id="display-title">All Menu</div>

    <div class="menu-grid" id="menuItems">
        <div class="card burger">
            <span class="icon">🍔</span>
            <h4>Supreme Twin Burger</h4>
            <span class="flavor">Double Beef Patty</span>
            <p class="price">₱185.00</p>
            <button class="btn-add" onclick="openAddons('Supreme Twin Burger', 185)">Add to Order</button>
        </div>
        <div class="card burger">
            <span class="icon">🍔</span>
            <h4>Cheeseburger</h4>
            <span class="flavor">Single Cheese</span>
            <p class="price">₱65.00</p>
            <button class="btn-add" onclick="openAddons('Cheeseburger', 65)">Add to Order</button>
        </div>
        
        <div class="card chicken">
            <span class="icon">🍗</span>
            <h4>1 pc. Chicken</h4>
            <span class="flavor">Rice or Fries Meal</span>
            <p class="price">₱99.00</p>
            <button class="btn-add" onclick="openAddons('1 pc. Chicken', 99)">Add to Order</button>
        </div>

        <div class="card pasta">
            <span class="icon">🍝</span>
            <h4>HonkSpaghetti</h4>
            <span class="flavor">Classic Sweet Style</span>
            <p class="price">₱59.00</p>
            <button class="btn-add" onclick="openAddons('HonkSpaghetti', 59)">Add to Order</button>
        </div>
    </div>

    <div class="modal-overlay" id="addonModal">
        <div class="modal-content">
            <div style="text-align: center;">
                <h2 id="modalTitle">Added!</h2>
                <p style="color: var(--brand-orange); font-weight: bold; margin-top: 5px;">Want to add more to your meal?</p>
            </div>
            <div id="status-message"></div>
            <div class="modal-grid">
                <div class="card">
                    <span class="icon">🍚</span>
                    <h4>Extra Rice</h4>
                    <p class="price">₱20.00</p>
                    <button class="btn-add" onclick="addSide('Extra Rice', 20)">Add Extra</button>
                </div>
                <div class="card">
                    <span class="icon">🍟</span>
                    <h4>Extra Fries</h4>
                    <p class="price">₱35.00</p>
                    <button class="btn-add" onclick="addSide('Extra Fries', 35)">Add Extra</button>
                </div>
                <div class="card">
                    <span class="icon">🍦</span>
                    <h4>Sundae</h4>
                    <p class="price">₱49.00</p>
                    <button class="btn-add" onclick="addSide('Sundae', 49)">Add Extra</button>
                </div>
                <div class="card">
                    <span class="icon">🥤</span>
                    <h4>Drink Upsize</h4>
                    <p class="price">₱15.00</p>
                    <button class="btn-add" onclick="addSide('Large Upgrade', 15)">Add Extra</button>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-no" onclick="closeModal()">NO THANKS</button>
                <button class="btn-done" onclick="closeModal()">DONE</button>
            </div>
        </div>
    </div>

    <div id="cart-counter" onclick="viewCart()">
        🛒 View Order (<span id="count">0</span>)
    </div>

    <script>
        // --- CART LOGIC ---
        let cart = []; 
        const modal = document.getElementById('addonModal');
        const statusMsg = document.getElementById('status-message');

        function openAddons(itemName, itemPrice) {
            // 1. I-add ang main item sa cart array
            let mainItem = {
                name: itemName,
                price: itemPrice,
                addons: [] // Container para sa extra rice, etc.
            };
            cart.push(mainItem);

            // 2. I-show ang modal
            document.getElementById('modalTitle').innerText = itemName + " Added!";
            statusMsg.innerText = "";
            modal.style.display = "flex";
            
            updateCartDisplay();
        }

        function addSide(sideName, sidePrice) {
            // Kunin ang last item sa cart (yung kaka-add lang na main item)
            let lastItemIndex = cart.length - 1;

            // I-push ang side dish sa loob ng addons array ng main item
            cart[lastItemIndex].addons.push({
                name: sideName,
                price: sidePrice
            });

            statusMsg.innerText = "✔ " + sideName + " added to your " + cart[lastItemIndex].name + "!";
            updateCartDisplay();
            
            // Burahin ang success message after 1.5 seconds
            setTimeout(() => { statusMsg.innerText = ""; }, 1500);
        }

        function updateCartDisplay() {
            const counter = document.getElementById('cart-counter');
            const countSpan = document.getElementById('count');
            
            if (cart.length > 0) {
                counter.style.display = "block";
                countSpan.innerText = cart.length;
            }
        }

        function viewCart() {
            // Sa ngayon, console muna para makita mo ang structure
            console.log("YOUR CURRENT CART:", cart);
            alert("Items in Cart: " + cart.length + "\nCheck Console (F12) for full breakdown.");
            
            // Dito mo i-reredirect sa checkout.php sa susunod
            // window.location.href = "checkout.php";
        }

        function closeModal() {
            modal.style.display = "none";
        }

        // --- FILTER FUNCTION ---
        function filterMenu(category, element) {
            document.querySelectorAll('.pill').forEach(btn => btn.classList.remove('active'));
            element.classList.add('active');
            document.getElementById('display-title').innerText = category === 'all' ? "All Menu" : category.toUpperCase();

            const cards = document.querySelectorAll('.menu-grid .card');
            cards.forEach(card => {
                if (category === 'all' || card.classList.contains(category)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        }

        // Isara ang modal kapag clinick ang labas
        window.onclick = function(event) {
            if (event.target == modal) closeModal();
        }
    </script>
</body>
</html>