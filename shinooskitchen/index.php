<?php session_start(); 
require_once '../db_connect.php'; 
?>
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

        header { background: white; padding: 15px 0; box-shadow: 0 2px 15px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }

        .header-content {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        header h1 { font-family: 'Playfair Display', serif; color: var(--primary); font-size: 1.8rem; }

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

        .hero h2 { font-family: 'Playfair Display', serif; font-size: 3rem; margin-bottom: 10px; }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            padding: 20px;
        }

        .card {
            background: var(--glass);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            border: 1px solid rgba(255,255,255,0.8);
            margin-bottom: 30px;
        }

        h2.section-title { font-size: 1.5rem; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #eee; padding-bottom: 10px; }

        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }

        .menu-item { background: white; border-radius: 20px; overflow: hidden; transition: 0.3s; border: 1px solid #f0f0f0; }

        .menu-item:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

        .item-img-container { height: 160px; background: #eee; overflow: hidden; }

        .item-img-container img { width: 100%; height: 100%; object-fit: cover; }

        .item-details { padding: 15px; }

        .item-details h3 { font-size: 1.1rem; margin-bottom: 5px; }
        .item-description { font-size: 0.8rem; color: #777; margin-bottom: 15px; height: 40px; }

        .item-footer { display: flex; justify-content: space-between; align-items: center; }

        .price { color: var(--primary); font-weight: 700; font-size: 1.1rem; }

        .quantity-control { display: flex; align-items: center; background: #f8f9fa; border-radius: 50px; padding: 2px 5px; }

        .quantity-control button { background: none; border: none; width: 25px; height: 25px; cursor: pointer; color: var(--primary); font-weight: bold; }

        .quantity-control input { width: 30px; border: none; background: none; text-align: center; font-weight: 600; }

        .order-summary { position: sticky; top: 100px; height: fit-content; }

        .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem; }

        .total-row { display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 1px solid #eee; }

        .grand-total { font-weight: 700; font-size: 1.3rem; color: var(--primary); }

        .form-group label { font-size: 0.85rem; font-weight: 600; margin-bottom: 5px; display: block; }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            background: #fdfdfd;
            margin-bottom: 15px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 15px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .container { grid-template-columns: 1fr; }
            .order-summary { position: static; }
        }
    </style>
</head>

<body>

<header>
    <div class="header-content">
        <h1>Maria's Kitchen</h1>

        <nav>
            <a href="index.php" class="active">Menu</a>
            <a href="../track_order.php">Track Order</a>
            <a href="../admin_login.php"><i class="fa-solid fa-user-gear"></i></a>
        </nav>
    </div>
</header>

<div class="hero">
    <h2>Fresh. Homemade.</h2>
    <p>The Heart of Filipino Cooking in Every Bite</p>
</div>

<div class="container">

<form method="post" action="process_order.php" id="orderForm" style="display: contents;">

    <!-- DELIVERY DETAILS -->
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
                        <img src="https://images.unsplash.com/photo-1624462966581-bc6d768cbce5?w=500">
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
                        <img src="https://images.unsplash.com/photo-1625398407796-82650a8c135f?w=500">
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
                        <img src="https://i.pinimg.com/1200x/4f/f0/af/4ff0af958eac09c90793cd91d73bfcb1.jpg">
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
                        <img src="https://images.unsplash.com/photo-1547592166-23ac45744acd?w=500">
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
                        <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=500">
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
                        <img src="https://images.unsplash.com/photo-1585032226651-759b368d7246?w=500">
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
                        <img src="https://images.unsplash.com/photo-1432139555190-58524dae6a55?w=500">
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
                        <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?w=500">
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
                        <img src="https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=500">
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

</form>
    <footer>
    <div style="text-align:center;padding:20px;color:#777;font-size:0.9rem;">
        &copy;<a href="<?php echo SHOP_URL; ?>index.php" style="color:#777;text-decoration:none;">Visit Our Shop</a>
    </footer>
</div>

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