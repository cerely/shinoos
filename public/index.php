<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maria's Kitchen - Order Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary: #d62839;
            --primary-dark: #b71c2c;
            --accent: #f9d423;
            --bg-light: #fdfcfb;
            --text-main: #2d3436;
            --glass: rgba(255, 255, 255, 0.95);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            background-image: radial-gradient(#d6283908 2px, transparent 2px);
            background-size: 30px 30px;
            color: var(--text-main);
            line-height: 1.6;
        }

        header { 
            background: white; 
            padding: 15px 0; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.05); 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        header h1 { 
            font-family: 'Playfair Display', serif; 
            color: var(--primary); 
            font-size: 1.8rem; 
        }

        nav a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            margin-left: 20px;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        nav a:hover, nav a.active { color: var(--primary); }

        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            margin-bottom: 40px;
        }

        .hero h2 { 
            font-family: 'Playfair Display', serif; 
            font-size: 3rem; 
            margin-bottom: 10px; 
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 30px;
            padding: 20px;
            align-items: start;
        }

        .card {
            background: var(--glass);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            border: 1px solid rgba(255,255,255,0.8);
            margin-bottom: 30px;
        }

        h2.section-title { 
            font-size: 1.5rem; 
            margin-bottom: 25px; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            border-bottom: 2px solid #eee; 
            padding-bottom: 10px; 
        }

        .menu-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); 
            gap: 20px; 
        }

        .menu-item { 
            background: white; 
            border-radius: 20px; 
            overflow: hidden; 
            transition: 0.3s; 
            border: 1px solid #f0f0f0;
            display: flex;
            flex-direction: column;
        }

        .menu-item:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 15px 30px rgba(0,0,0,0.1); 
        }

        .item-img-container { 
            height: 180px; 
            background: #eee; 
            overflow: hidden; 
        }

        .item-img-container img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }

        .item-details { 
            padding: 18px; 
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .item-details h3 { 
            font-size: 1.1rem; 
            margin-bottom: 8px; 
        }

        .item-description { 
            font-size: 0.85rem; 
            color: #777; 
            margin-bottom: 15px; 
            line-height: 1.4;
            flex-grow: 1;
        }

        .item-footer { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-top: auto;
        }

        .price { 
            color: var(--primary); 
            font-weight: 700; 
            font-size: 1.2rem; 
        }

        .quantity-control { 
            display: flex; 
            align-items: center; 
            background: #f8f9fa; 
            border-radius: 50px; 
            padding: 4px 8px; 
        }

        .quantity-control button { 
            background: none; 
            border: none; 
            width: 28px; 
            height: 28px; 
            cursor: pointer; 
            color: var(--primary); 
            font-weight: bold; 
            font-size: 1.1rem;
            transition: 0.2s;
        }

        .quantity-control button:hover {
            background: rgba(214, 40, 57, 0.1);
            border-radius: 50%;
        }

        .quantity-control input { 
            width: 35px; 
            border: none; 
            background: none; 
            text-align: center; 
            font-weight: 600; 
            font-size: 0.95rem;
        }

        .order-summary { 
            position: sticky; 
            top: 100px; 
            height: fit-content; 
        }

        .summary-item { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 12px; 
            font-size: 0.9rem;
            padding: 8px 0;
        }

        .total-row { 
            display: flex; 
            justify-content: space-between; 
            margin-top: 15px; 
            padding-top: 15px; 
            border-top: 2px solid #eee; 
            font-size: 0.95rem;
        }

        .grand-total { 
            font-weight: 700; 
            font-size: 1.4rem; 
            color: var(--primary); 
        }

        .form-group label { 
            font-size: 0.9rem; 
            font-weight: 600; 
            margin-bottom: 8px; 
            display: block; 
            color: var(--text-main);
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            background: #fdfdfd;
            margin-bottom: 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: 0.3s;
        }

        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .submit-btn:hover:not(:disabled) {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(214, 40, 57, 0.3);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }

        footer {
            background: linear-gradient(135deg, #2d3436 0%, #1e272e 100%); 
            color: white; 
            margin-top: 60px; 
            padding: 40px 20px 20px;
        }

        .footer-content {
            max-width: 1200px; 
            margin: 0 auto; 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
            gap: 30px; 
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-family: 'Playfair Display', serif; 
            color: var(--accent); 
            margin-bottom: 15px; 
            font-size: 1.5rem;
        }

        .footer-section h4 {
            color: var(--accent); 
            margin-bottom: 15px; 
            font-size: 1.1rem;
        }

        .footer-section p {
            color: #dfe6e9; 
            font-size: 0.9rem; 
            line-height: 1.8;
        }

        .footer-links {
            display: flex; 
            flex-direction: column; 
            gap: 8px;
        }

        .footer-links a {
            color: #dfe6e9; 
            text-decoration: none; 
            font-size: 0.9rem; 
            transition: 0.3s;
        }

        .footer-links a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1); 
            padding-top: 20px; 
            text-align: center; 
            color: #b2bec3; 
            font-size: 0.85rem;
        }

        @media (max-width: 1024px) {
            .container { 
                grid-template-columns: 1fr; 
            }
            .order-summary { 
                position: static; 
            }
            .menu-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hero h2 {
                font-size: 2rem;
            }
            .menu-grid {
                grid-template-columns: 1fr;
            }
            header h1 {
                font-size: 1.4rem;
            }
            nav a {
                margin-left: 15px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="header-content">
        <h1>Maria's Kitchen</h1>

        <nav>
            <a href="index.php" class="active">Menu</a>
            <a href="track_order.php">Track Order</a>
            <a href="admin_login.php"><i class="fa-solid fa-user-gear"></i></a>
        </nav>
    </div>
</header>

<div class="hero">
    <h2>Fresh. Homemade.</h2>
    <p>The Heart of Filipino Cooking in Every Bite</p>
</div>

<form method="post" action="process_order.php" id="orderForm">

<div class="container">

    <!-- MAIN CONTENT -->
    <main>
        <div class="card">
            <h2 class="section-title"><i class="fa-solid fa-address-card"></i> Delivery Details</h2>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="customer_name" required>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
            </div>

            <div class="form-group">
                <label>Delivery Address</label>
                <textarea name="address" rows="2" required></textarea>
            </div>
        </div>

        <!-- MENU -->
        <div class="card">
            <h2 class="section-title"><i class="fa-solid fa-utensils"></i> Signature Dishes</h2>

            <div class="menu-grid">

                <!-- ADOBO -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1624462966581-bc6d768cbce5?w=500" alt="Chicken Adobo">
                    </div>

                    <div class="item-details">
                        <h3>Chicken Adobo</h3>
                        <p class="item-description">Slow-cooked chicken in soy, vinegar and peppercorns.</p>

                        <div class="item-footer">
                            <span class="price">$10.99</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('adobo',-1)">-</button>
                                <input type="number" id="adobo" name="adobo" value="0" readonly>
                                <button type="button" onclick="updateQty('adobo',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LUMPIA -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1625398407796-82650a8c135f?w=500" alt="Lumpia Shanghai">
                    </div>

                    <div class="item-details">
                        <h3>Lumpia Shanghai</h3>
                        <p class="item-description">Crispy golden spring rolls with sweet chili sauce.</p>

                        <div class="item-footer">
                            <span class="price">$7.50</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('lumpia',-1)">-</button>
                                <input type="number" id="lumpia" name="lumpia" value="0" readonly>
                                <button type="button" onclick="updateQty('lumpia',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KAREKARE -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://i.pinimg.com/1200x/4f/f0/af/4ff0af958eac09c90793cd91d73bfcb1.jpg" alt="Kare-Kare">
                    </div>

                    <div class="item-details">
                        <h3>Kare-Kare</h3>
                        <p class="item-description">Beef stew in peanut sauce with vegetables.</p>

                        <div class="item-footer">
                            <span class="price">$14.25</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('karekare',-1)">-</button>
                                <input type="number" id="karekare" name="karekare" value="0" readonly>
                                <button type="button" onclick="updateQty('karekare',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SINIGANG -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=500" alt="Sinigang na Baboy">
                    </div>

                    <div class="item-details">
                        <h3>Sinigang na Baboy</h3>
                        <p class="item-description">Tangy tamarind soup with tender pork and vegetables.</p>

                        <div class="item-footer">
                            <span class="price">$12.99</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('sinigang',-1)">-</button>
                                <input type="number" id="sinigang" name="sinigang" value="0" readonly>
                                <button type="button" onclick="updateQty('sinigang',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SISIG -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=500" alt="Pork Sisig">
                    </div>

                    <div class="item-details">
                        <h3>Pork Sisig</h3>
                        <p class="item-description">Sizzling chopped pork with onions and peppers.</p>

                        <div class="item-footer">
                            <span class="price">$11.50</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('sisig',-1)">-</button>
                                <input type="number" id="sisig" name="sisig" value="0" readonly>
                                <button type="button" onclick="updateQty('sisig',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PANCIT -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1585032226651-759b368d7246?w=500" alt="Pancit Canton">
                    </div>

                    <div class="item-details">
                        <h3>Pancit Canton</h3>
                        <p class="item-description">Stir-fried noodles with mixed vegetables and meat.</p>

                        <div class="item-footer">
                            <span class="price">$9.75</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('pancit',-1)">-</button>
                                <input type="number" id="pancit" name="pancit" value="0" readonly>
                                <button type="button" onclick="updateQty('pancit',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LECHON KAWALI -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1432139555190-58524dae6a55?w=500" alt="Lechon Kawali">
                    </div>

                    <div class="item-details">
                        <h3>Lechon Kawali</h3>
                        <p class="item-description">Crispy deep-fried pork belly served with liver sauce.</p>

                        <div class="item-footer">
                            <span class="price">$13.99</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('lechon',-1)">-</button>
                                <input type="number" id="lechon" name="lechon" value="0" readonly>
                                <button type="button" onclick="updateQty('lechon',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HALO-HALO -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=500" alt="Halo-Halo">
                    </div>

                    <div class="item-details">
                        <h3>Halo-Halo</h3>
                        <p class="item-description">Classic Filipino shaved ice dessert with sweet toppings.</p>

                        <div class="item-footer">
                            <span class="price">$6.50</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('halohalo',-1)">-</button>
                                <input type="number" id="halohalo" name="halohalo" value="0" readonly>
                                <button type="button" onclick="updateQty('halohalo',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BANGUS -->
                <div class="menu-item">
                    <div class="item-img-container">
                        <img src="https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=500" alt="Bangus Belly">
                    </div>

                    <div class="item-details">
                        <h3>Bangus Belly</h3>
                        <p class="item-description">Grilled milkfish belly marinated in garlic and calamansi.</p>

                        <div class="item-footer">
                            <span class="price">$15.99</span>

                            <div class="quantity-control">
                                <button type="button" onclick="updateQty('bangus',-1)">-</button>
                                <input type="number" id="bangus" name="bangus" value="0" readonly>
                                <button type="button" onclick="updateQty('bangus',1)">+</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- ORDER SUMMARY -->
    <aside>
        <div class="card order-summary">

            <h2 class="section-title"><i class="fa-solid fa-cart-shopping"></i> Your Order</h2>

            <div id="summaryContent">
                <p style="text-align:center;color:#999;">Select items to start your meal!</p>
            </div>

            <div id="totalSection" style="display:none;">

                <div class="total-row">
                    <span>Subtotal</span>
                    <span id="subtotal">$0.00</span>
                </div>

                <div class="total-row" id="deliveryRow">
                    <span>Delivery Fee</span>
                    <span>$5.00</span>
                </div>

                <div class="total-row grand-total">
                    <span>Total</span>
                    <span id="grandTotal">$0.00</span>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn" disabled>
                    Place Order
                </button>

            </div>
        </div>
    </aside>

</div>

</form>

<footer>
    <div class="footer-content">
        
        <div class="footer-section">
            <h3>Maria's Kitchen</h3>
            <p>Bringing authentic Filipino flavors to your table with love and tradition since 2020.</p>
        </div>

        <div class="footer-section">
            <h4>Quick Links</h4>
            <div class="footer-links">
                <a href="index.php">🍽️ Menu</a>
                <a href="track_order.php">📦 Track Order</a>
                <a href="../shinoosshop/index.php">🛒 Visit Our Shop</a>
            </div>
        </div>

        <div class="footer-section">
            <h4>Contact Us</h4>
            <div>
                <p><i class="fa-solid fa-phone" style="color: var(--accent); margin-right: 8px;"></i> (555) 123-4567</p>
                <p><i class="fa-solid fa-envelope" style="color: var(--accent); margin-right: 8px;"></i> hello@mariaskitchen.com</p>
                <p><i class="fa-solid fa-location-dot" style="color: var(--accent); margin-right: 8px;"></i> 123 Flavor Street</p>
            </div>
        </div>

        <div class="footer-section">
            <h4>Hours</h4>
            <div>
                <p><strong>Mon - Fri:</strong> 11am - 9pm</p>
                <p><strong>Sat - Sun:</strong> 10am - 10pm</p>
                <p style="margin-top: 10px; color: var(--accent);">🎉 Free delivery on orders $20+</p>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 Maria's Kitchen. All rights reserved. Made with ❤️ and lots of garlic.</p>
    </div>
</footer>

<script>
const prices = {
    adobo: 10.99,
    lumpia: 7.50,
    karekare: 14.25,
    sinigang: 12.99,
    sisig: 11.50,
    pancit: 9.75,
    lechon: 13.99,
    halohalo: 6.50,
    bangus: 15.99
};

const names = {
    adobo: "Chicken Adobo",
    lumpia: "Lumpia Shanghai",
    karekare: "Kare-Kare",
    sinigang: "Sinigang na Baboy",
    sisig: "Pork Sisig",
    pancit: "Pancit Canton",
    lechon: "Lechon Kawali",
    halohalo: "Halo-Halo",
    bangus: "Bangus Belly"
};

function updateQty(item, change){
    const input = document.getElementById(item);
    let v = parseInt(input.value)+change;
    if(v<0) v=0;
    input.value=v;
    updateSummary();
}

function updateSummary(){

    let total=0;
    let has=false;
    let html='';

    for(let k in prices){
        const qty=parseInt(document.getElementById(k).value);
        if(qty>0){
            has=true;
            const sub=qty*prices[k];
            total+=sub;
            html+=`<div class="summary-item"><span>${names[k]} x ${qty}</span><span>$${sub.toFixed(2)}</span></div>`;
        }
    }

    document.getElementById('summaryContent').innerHTML =
        has ? html : '<p style="text-align:center;color:#999;">Select items to start your meal!</p>';

    document.getElementById('totalSection').style.display = has ? 'block':'none';

    const delivery = total>=20 ? 0:5;

    document.getElementById('deliveryRow').style.display = delivery===0 ? 'none':'flex';

    document.getElementById('subtotal').innerText='$'+total.toFixed(2);
    document.getElementById('grandTotal').innerText='$'+(total+delivery).toFixed(2);

    document.getElementById('submitBtn').disabled = !has;
}
</script>

</body>
</html>