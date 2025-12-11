<?php
// index.php
session_start();
require_once 'header.php';
require_once 'fetch_products.php';
require_once 'db.php';

// Categories list
$categories = [
  "Exclusive Deals" => "exclusive_deals",
  "Women's Choice" => "womens_choice",
  "Cream & Moisturizer" => "cream_moisturizer",
  "Sexual Wellness" => "sexual_wellness",
  "Personal Care" => "personal_care",
  "Skin Care" => "skin_care",
  "Hair Care" => "hair_care",
  "Dental Care" => "dental_care",
  "Hygiene & Freshness" => "hygiene_freshness",
  "Diabetic Care" => "diabetic_care",
  "Devices" => "devices",
  "Supplements" => "supplements",
  "Diapers" => "diapers",
  "Baby Care" => "baby_care",
  "Herbal Medicine" => "herbal_medicine",
  "Prescription Medicine" => "prescription_medicine",
  "OTC Medicine" => "otc_medicine"
];
?>

<!-- Sidebar -->
<div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
<aside class="sidebar">
  <ul class="categories">
    <li class="cat-title">Product Categories</li>

    <a href="exclusive-deals.html"><li><i class="fa-solid fa-gift"></i> Exclusive Deals</li></a>

    <li class="has-sub">
      <div class="main-link">
        <i class="fa-solid fa-capsules"></i> Medicine
        <i class="fa-solid fa-chevron-down arrow"></i>
      </div>
      <ul class="sub-menu">
        <a href="medicine.html"><li>All Medicine</li></a>
        <a href="Anesthetics & Neuromuscular Blocking.html"><li>Anesthetics & Neuromuscular Blocking</li></a>
        <a href="Antimicrobial.html"><li>Antimicrobial</li></a>
        <a href="CardiovascularSystem.html"><li>Cardiovascular System</li></a>
        <a href="MusculoskeletalSystems.html"><li>Musculoskeletal Systems</li></a>
        <a href="Chemotherapy&Immunosuppressants.html"><li>Chemotherapy & Immunosuppressants</li></a>
        <a href="E.N.T Preparations.html"><li>E.N.T Preparations</li></a>
        <a href="Allergy & Immune System.html"><li>Allergy & Immune System</li></a>
        <a href="Eye Preparations.html"><li>Eye Preparations</li></a>
        <a href="Analgesic & Antipyretic.html"><li>Analgesic & Antipyretic</li></a>
        <a href="Genitourinary System.html"><li>Genitourinary Systems</li></a>
        <a href="Dermatological Preparations.html"><li>Dermatological Preparations</li></a>
        <a href="Anemia & Other Blood Disorders.html"><li>Anemia & Other Blood Disorders</li></a>
        <a href="Respiratory System.html"><li>Respiratory System</li></a>
        <a href="Miscellaneous.html"><li>Miscellaneous</li></a>
        <a href="Bone Formation & Disorders.html"><li>Bone Formation & Disorders</li></a>
        <a href="Cerebrovascular System.html"><li>Cerebrovascular System</li></a>
        <a href="Gastrointestinal System.html"><li>Gastrointestinal System</li></a>
        <a href="Endocrine & Metabolic System.html"><li>Endocrine & Metabolic System</li></a>
        <a href="Vitamin, Mineral & Nutritional Deficiency.html"><li>Vitamin, Mineral & Nutritional Deficiency</li></a>
        <a href="Central Nervous System.html"><li>Central Nervous System</li></a>
      </ul>
    </li>

    <?php foreach($categories as $catName => $tableName): ?>
      <a href="<?= strtolower($tableName) ?>.html"><li><i class="fa-solid fa-circle"></i> <?= htmlspecialchars($catName) ?></li></a>
    <?php endforeach; ?>
  </ul>
</aside>

<script>
document.querySelectorAll('.has-sub .main-link').forEach(menu => {
    menu.addEventListener('click', () => {
        const subMenu = menu.nextElementSibling;
        const arrow = menu.querySelector('.arrow');
        subMenu.style.display = subMenu.style.display === "block" ? "none" : "block";
        arrow.classList.toggle("rotate");
    });
});
</script>

<!-- Hero Slider -->
<div class="hero">
  <div class="hero-slider">
    <div class="slides">
      <div class="slide active"><img src="hero1.png" alt=""></div>
      <div class="slide"><img src="hero2.png" alt=""></div>
      <div class="slide"><img src="hero3.png" alt=""></div>
    </div>
    <button class="prev">&#10094;</button>
    <button class="next">&#10095;</button>
    <div class="dots">
      <div class="dot active"></div>
      <div class="dot"></div>
      <div class="dot"></div>
    </div>
  </div>
</div>

<!-- Floating Cart -->
<div class="floating-cart" id="floatingCart">
    <div class="cart-top">
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="cart-text">Items: <span id="cartCount">0</span></span>
    </div>
    <div class="cart-bottom">
        <span class="cart-amount">৳<span id="cartTotal">0.00</span></span>
    </div>
</div>

<!-- Mini Cart Popup -->
<div id="miniCartPopup" class="mini-cart-popup">
    <h3>Your Cart</h3>
    <div class="mini-cart-items"></div>
    <div class="mini-cart-total">
        <strong>Total: ৳<span id="miniCartTotal">0.00</span></strong>
    </div>
    <button onclick="location.href='cart.php'">Go to Cart</button>
</div>
<style>
 

/* ===== Mini Cart Popup ===== */
.mini-cart-popup {
    position: fixed;
    right: 20px;
    bottom: 90px;
    width: 320px;
    max-height: 450px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    padding: 16px;
    display: none; /* Hidden by default */
    flex-direction: column;
    z-index: 1000;
    overflow: hidden;
    font-family: 'Inter', sans-serif;
}

.mini-cart-popup h3 {
    margin: 0 0 10px;
    font-size: 18px;
    color: #333;
    text-align: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 8px;
}

.mini-cart-items {
    flex: 1;
    overflow-y: auto;
    padding-right: 4px;
    margin-bottom: 10px;
}

.mini-cart-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
}

.mini-cart-item img {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 6px;
    margin-right: 8px;
}

.mini-cart-item span {
    flex: 1;
    margin-left: 4px;
    word-break: break-word;
}

.mini-cart-item input.mini-cart-qty {
    width: 50px;
    padding: 4px;
    margin-right: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.mini-cart-item button.mini-cart-remove {
    background: #ff4d4d;
    border: none;
    color: #fff;
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.mini-cart-item button.mini-cart-remove:hover {
    background: #e60000;
}

.mini-cart-total {
    text-align: right;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 10px;
}

.mini-cart-popup button {
    width: 100%;
    padding: 10px 0;
    background: #ff6600;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.2s ease;
}

.mini-cart-popup button:hover {
    background: #e65c00;
}

/* ===== Scrollbar for Mini Cart ===== */
.mini-cart-items::-webkit-scrollbar {
    width: 6px;
}

.mini-cart-items::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 3px;
}

.mini-cart-items::-webkit-scrollbar-track {
    background: #f5f5f5;
    border-radius: 3px;
}

/* ===== Responsive ===== */
@media(max-width: 480px){
    .floating-cart {
        width: 50px;
        height: 50px;
    }

    .floating-cart i {
        font-size: 20px;
    }

    .mini-cart-popup {
        width: 90%;
        bottom: 70px;
    }

    .mini-cart-item img {
        width: 35px;
        height: 35px;
    }

    .mini-cart-item input.mini-cart-qty {
        width: 40px;
    }
}

</style>

<!-- Quick Categories -->
<section id="quick-card" class="quick-card-section">
  <div class="section-header"><h3>Categories</h3></div>
  <div class="quick-cats-wrapper">
    <div class="quick-cats">
      <?php foreach($categories as $catName => $tableName): ?>
        <a href="<?= strtolower($tableName) ?>.html" class="quick-card">
          <i class="fa-solid fa-circle"></i> <?= htmlspecialchars($catName) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Products Section -->

<?php foreach ($categories as $catName => $tableName):
    $products = get_products($conn, $tableName, 8); // Only show 8 products on index
    if (count($products) === 0) continue;
?>
<section class="product-section">
    <div class="section-header">
        <h3><?= htmlspecialchars($catName) ?></h3>
        <!-- Link to the full category page -->
        <a href="<?= strtolower($tableName) ?>.php" class="see-all">See All</a>
    </div>
    <div class="product-cards">
        <?php foreach ($products as $p):
            $cartKey = $tableName . '_' . $p['id'];
        ?>
        <div class="product-card">
            <img src="<?= htmlspecialchars($p['image'] ?: 'placeholder.png') ?>" alt="<?= htmlspecialchars($p['name']) ?>">
            <h4><?= htmlspecialchars($p['name']) ?></h4>
            <div class="price-badge">
                <span class="old-price">৳<?= number_format($p['old_price']) ?></span>
                <span class="new-price">৳<?= number_format($p['new_price']) ?></span>
                <div class="badge"><?= intval($p['discount']) ?>% Off</div>
            </div>
            <button class="add-to-cart"
                    data-id="<?= $cartKey ?>"
                    data-name="<?= htmlspecialchars($p['name']) ?>"
                    data-price="<?= floatval($p['new_price']) ?>"
                    data-image="<?= htmlspecialchars($p['image']) ?>">
                Add to Cart
            </button>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endforeach; ?>

<?php require_once 'footer.php'; ?>

<!-- Add to Cart + Floating Cart JS -->
<script>
function updateFloatingCart() {
    fetch('cart_action.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'action=get_total'
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('cartCount').textContent = data.count || 0;
        document.getElementById('cartTotal').textContent = parseFloat(data.total || 0).toFixed(2);
        
        // Update mini cart
        const container = document.querySelector('.mini-cart-items');
        container.innerHTML = '';
        let total = 0;
        (data.items || []).forEach(item => {
            const subtotal = item.price * item.qty;
            total += subtotal;
            const div = document.createElement('div');
            div.className = 'mini-cart-item';
            div.innerHTML = `
                <img src="${item.image}" alt="${item.name}">
                <span>${item.name} x ${item.qty}</span>
                <span>৳${subtotal.toFixed(2)}</span>
            `;
            container.appendChild(div);
        });
        document.getElementById('miniCartTotal').textContent = total.toFixed(2);
    });
}

document.getElementById('floatingCart').addEventListener('click', function(){
    const popup = document.getElementById('miniCartPopup');
    popup.style.display = (popup.style.display === 'flex' ? 'none' : 'flex');
});

document.addEventListener('click', function(e){
    if(e.target.classList.contains('add-to-cart')){
        let btn = e.target;
        let id = btn.dataset.id;
        let name = btn.dataset.name;
        let price = parseFloat(btn.dataset.price);
        let image = btn.dataset.image;

        fetch('cart_action.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `action=add&id=${id}&name=${encodeURIComponent(name)}&price=${price}&image=${encodeURIComponent(image)}`
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            updateFloatingCart();
        });
    }
});

// Initial load
updateFloatingCart();
</script>
