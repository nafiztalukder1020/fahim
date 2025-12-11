<?php
// category.php
session_start();
require_once 'header.php';
require_once 'db.php';
require_once 'fetch_products.php';

// Get category table and name from URL
$tableName = $_GET['table'] ?? '';
$catName = $_GET['cat'] ?? '';

if (!$tableName || !$catName) {
    echo "<p>Invalid category.</p>";
    exit;
}

// Fetch all products for this category
$products = get_products($conn, $tableName, 0); // 0 = all products
?>

<div class="category-page">
    <h2><?= htmlspecialchars($catName) ?></h2>

    <?php if (empty($products)): ?>
        <p>No products available in this category.</p>
    <?php else: ?>
        <div class="product-cards">
            <?php foreach ($products as $p):
                $cartKey = $tableName . '_' . $p['id']; // unique cart key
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
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>

<script>
// Add to Cart + Floating Cart (same as index.php)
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
