<?php
require_once 'db.php';
require_once 'fetch_products.php';

$table = $_GET['table'] ?? '';
$cat = $_GET['cat'] ?? '';

if (!$table || !$cat) {
    die("Invalid category");
}

$products = get_products($conn, $table, 100);
?>
<!DOCTYPE html>
<html>
<head>
<title><?=htmlspecialchars($cat)?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2><?=htmlspecialchars($cat)?></h2>

<div class="product-cards">
<?php foreach($products as $p): ?>
    <div class="product-card">
        <img src="<?=htmlspecialchars($p['image'])?>" width="200">
        <h4><?=htmlspecialchars($p['name'])?></h4>
        <div class="price-badge">
            <span class="old-price">৳<?=$p['old_price']?></span>
            <span class="new-price">৳<?=$p['new_price']?></span>
            <div class="badge"><?=$p['discount']?>% Off</div>
        </div>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
