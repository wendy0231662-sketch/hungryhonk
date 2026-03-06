<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login_page.php"); exit(); }
$user_name = $_SESSION['user_name'];

// Kinukuha ang total count ng items sa tray
$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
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
        body { background-color: var(--bg-gray); padding-bottom: 50px; }

        /* --- NAVIGATION --- */
        nav { 
            background: var(--brand-orange); 
            color: white; 
            padding: 15px 50px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .nav-left { display: flex; align-items: center; gap: 15px; }
        .nav-left img { border-radius: 50%; width: 45px; height: 45px; background: white; padding: 2px; }
        .logout-btn { background: #d9534f; color: white; text-decoration: none; padding: 6px 18px; border-radius: 5px; font-weight: bold; font-size: 0.8rem; }
        
        .cart-link { color: white; text-decoration: none; font-weight: bold; margin-right: 20px; font-size: 0.9rem; }

        /* --- CATEGORY SECTION --- */
        .category-wrapper {
            background: var(--white);
            padding: 15px 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #ddd;
        }
        .category-pills { display: flex; gap: 10px; overflow-x: auto; max-width: 100%; padding: 5px; }
        .pill {
            background-color: #eee;
            color: #555;
            border: none;
            padding: 10px 25px;
            border-radius: 30px;
            font-size: 0.85rem;
            cursor: pointer;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.3s;
        }
        .pill.active { background-color: var(--brand-orange); color: white; }

        /* --- MENU GRID --- */
        .section-title { padding: 30px 50px 10px; font-size: 1.6rem; display: flex; align-items: center; gap: 12px; color: #333; }
        .section-title::before { content: ""; display: inline-block; width: 5px; height: 30px; background: var(--brand-orange); }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px 50px;
        }

        .card {
            background: var(--white);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .card .icon { font-size: 2.5rem; margin-bottom: 15px; display: block; }
        .card .image-container {
            width: 100%;
            height: 140px;
            overflow: hidden;
            border-radius: 15px 15px 0 0;
        }
        .card .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .card h4 { font-size: 0.95rem; color: #222; margin-bottom: 5px; text-transform: uppercase; font-weight: bold; margin-top: 10px; }
        .card .flavor { font-size: 0.75rem; color: var(--brand-orange); font-weight: bold; margin-bottom: 12px; display: block; height: 15px; }
        .card .price { font-size: 1.1rem; font-weight: 800; color: #333; margin-bottom: 15px; }

        .btn-add {
            background-color: var(--brand-orange);
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 0.85rem;
        }

        /* --- MODAL STYLE --- */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.8); display: none; justify-content: center; align-items: center; z-index: 2000;
        }
        .modal-content {
            background: var(--bg-gray); padding: 30px; border-radius: 25px; width: 95%; max-width: 800px; max-height: 90vh; overflow-y: auto;
        }
        .modal-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; margin-top: 20px;
        }
        
        .modal-footer { display: flex; gap: 10px; margin-top: 25px; }
        .btn-no { flex: 1; background: #6c757d; color: white; border: none; padding: 15px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        .btn-done { flex: 1; background: #28a745; color: white; border: none; padding: 15px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; }
        #status-message { text-align: center; color: #28a745; font-weight: bold; height: 20px; margin-bottom: 10px; }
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
            <a href="view_cart.php" class="cart-link">🛒 Tray (<?php echo $cart_count; ?>)</a>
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
            <div class="image-container"><img src="image/supremeburger.jpg" alt="Burger"></div>
            <h4>Supreme Twin Burger</h4>
            <span class="flavor">Double Beef Patty</span>
            <p class="price">₱185.00</p>
            <button class="btn-add" onclick="addToCart(1, 'Supreme Twin Burger', 185)">Add to Order</button>
        </div>

        <div class="card burger">
            <div class="image-container"><img src="image/cheeseburger.jpg" alt="Burger"></div>
            <h4>Cheeseburger</h4>
            <span class="flavor">Single Cheese</span>
            <p class="price">₱65.00</p>
            <button class="btn-add" onclick="addToCart(2, 'Cheeseburger', 65)">Add to Order</button>
        </div>

        <div class="card burger">
             <div class="image-container"><img src="image/classicburger.jpg" alt="Burger"></div>
            <h4>Burger Classic</h4>
            <span class="flavor">Classic Patty</span>
            <p class="price">₱45.00</p>
            <button class="btn-add" onclick="addToCart(3, 'Burger Classic', 45)">Add to Order</button>
        </div>

        <div class="card burger">
             <div class="image-container"><img src="image/filletburger.jpg" alt="Burger"></div>
            <h4>Chicken Fillet Burger</h4>
            <span class="flavor">Fillet Burger</span>
            <p class="price">₱155.00</p>
            <button class="btn-add" onclick="addToCart(4, 'Chicken Fillet Burger', 155)">Add to Order</button>
        </div>

        <div class="card burger">
             <div class="image-container"><img src="image/qpburger.jpg" alt="Burger"></div>
            <h4>Quarter Pounder</h4>
            <span class="flavor">With Cheese</span>
            <p class="price">₱195.00</p>
            <button class="btn-add" onclick="addToCart(5, 'Quarter Pounder', 195)">Add to Order</button>
        </div>

        <div class="card chicken">
            <div class="image-container"><img src="image/1pchiken.jpg" alt="Chicken"></div>
            <h4>1 pc. Chicken</h4>
            <span class="flavor">Rice and Drink</span>
            <p class="price">₱109.00</p>
            <button class="btn-add" onclick="addToCart(6, '1 pc. Chicken', 109)">Add to Order</button>
        </div>

        <div class="card chicken">
            <div class="image-container"><img src="image/2pchicken.jpg" alt="Chicken"></div>
            <h4>2 pc. Chicken</h4>
            <span class="flavor">Rice and Drink</span>
            <p class="price">₱219.00</p>
            <button class="btn-add" onclick="addToCart(7, '2 pc. Chicken', 219)">Add to Order</button>
        </div>
    
        <div class="card chicken">
            <div class="image-container"><img src="image/1pschicken.jpg" alt="Chicken"></div>
            <h4>1 pc Spicy Chicken</h4>
            <span class="flavor">Spicy Chicken</span>
            <p class="price">₱120.00</p>
            <button class="btn-add" onclick="addToCart(8, 'HonkSpicy', 120)">Add to Order</button>
        </div>

        <div class="card chicken">
            <div class="image-container"><img src="image/chicknug.jpg" alt="Chicken"></div>
            <h4>6 pc. HonkNuggets</h4>
            <span class="flavor">Classic Nuggets</span>
            <p class="price">₱99.00</p>
            <button class="btn-add" onclick="addToCart(9, '6 pc. HonkNuggets', 99)">Add to Order</button>
        </div>

        <div class="card pasta">
            <div class="image-container"><img src="image/spag.jpg" alt="Pasta"></div>
            <h4>HonkSpaghetti</h4>
            <span class="flavor">Classic Sweet Style</span>
            <p class="price">₱59.00</p>
            <button class="btn-add" onclick="addToCart(10, 'HonkSpaghetti', 59)">Add to Order</button>
        </div>

        <div class="card sides">
            <div class="image-container"><img src="image/fries.jpg" alt="Fries"></div>
            <h4>World Famous Fries</h4>
            <span class="flavor">Regular Salted</span>
            <p class="price">₱45.00</p>
            <button class="btn-add" onclick="addToCart(11, 'World Famous Fries', 45)">Add to Order</button>
        </div>

        <div class="card drinks">
            <div class="image-container"><img src="image/coke.jpg" alt="Drinks"></div>
            <h4>Coke Products</h4>
            <span class="flavor">Cold Soda</span>
            <p class="price">₱35.00</p>
            <button class="btn-add" onclick="addToCart(12, 'Coke', 35)">Add to Order</button>
        </div>

        <div class="card burger sides drinks">
            <div class="image-container"><img src="image/cheesebcombo.jpg" alt="Burger"></div>
            <h4>Cheeseburger Combo</h4>
            <span class="flavor">Burger + Fries + Drink</span>
            <p class="price">₱115.00</p>
            <button class="btn-add" onclick="addToCart(13, 'Cheeseburger Combo', 115)">Add to Order</button>
        </div>

        <div class="card pasta sides drinks">
            <div class="image-container"><img src="image/spagcombo.jpg" alt="Burger"></div>
            <h4>Honk Spaghetti Combo</h4>
            <span class="flavor">Pasta + Fries + Drink</span>
            <p class="price">₱135.00</p>
            <button class="btn-add" onclick="addToCart(14, 'Honk Spaghetti Combo', 135)">Add to Order</button>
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
                    <button class="btn-add" onclick="addSide(101, 'Extra Rice', 20)">Add Extra</button>
                </div>
                <div class="card">
                    <span class="icon">🍟</span>
                    <h4>Extra Fries</h4>
                    <p class="price">₱35.00</p>
                    <button class="btn-add" onclick="addSide(102, 'Extra Fries', 35)">Add Extra</button>
                </div>
                <div class="card">
                    <span class="icon">🍦</span>
                    <h4>Sundae</h4>
                    <p class="price">₱49.00</p>
                    <button class="btn-add" onclick="addSide(103, 'Sundae', 49)">Add Extra</button>
                </div>
                <div class="card">
                    <span class="icon">🥤</span>
                    <h4>Drink Upsize</h4>
                    <p class="price">₱15.00</p>
                    <button class="btn-add" onclick="addSide(104, 'Large Upgrade', 15)">Add Extra</button>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-no" onclick="closeModal()">NO THANKS</button>
                <button class="btn-done" onclick="closeModal()">DONE</button>
            </div>
        </div>
    </div>

    <script>
        const modal = document.getElementById('addonModal');
        const statusMsg = document.getElementById('status-message');

        // Pinagsamang AJAX function para sa Menu at Addons
        function addToCart(id, name, price) {
            const formData = new FormData();
            formData.append('item_id', id);
            formData.append('item_name', name);
            formData.append('item_price', price);

            fetch('add_to_cart_logic.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                openAddons(name);
            });
        }

        // Para sa mga Extra Sides sa loob ng modal
        function addSide(id, name, price) {
            const formData = new FormData();
            formData.append('item_id', id);
            formData.append('item_name', name);
            formData.append('item_price', price);

            fetch('add_to_cart_logic.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                statusMsg.innerText = "✔ " + name + " added!";
                setTimeout(() => { statusMsg.innerText = ""; }, 2000);
            });
        }

        function openAddons(itemName) {
            document.getElementById('modalTitle').innerText = itemName + " Added!";
            statusMsg.innerText = "";
            modal.style.display = "flex";
        }

        function closeModal() {
            modal.style.display = "none";
            location.reload(); // I-refresh ang page para ma-update ang Tray counter sa nav
        }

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

        window.onclick = function(event) {
            if (event.target == modal) closeModal();
        }
    </script>
</body>
</html>