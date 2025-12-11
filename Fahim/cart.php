<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Shopping Cart</title>
<link rel="stylesheet" href="cart.css">

<style>
table { width:100%; border-collapse: collapse; margin-top:20px; }
td,th { border:1px solid #ccc; padding:10px; text-align:center; }
img { width:50px; border-radius:6px; }
input[type=number] { width:60px; padding:4px; text-align:center; }
button { padding:8px 14px; border:none; cursor:pointer; border-radius:5px; }
.remove-btn { background:#d9534f; color:#fff; }
#update-cart { background:#0275d8; color:#fff; margin-right:10px; }
</style>
</head>

<body>

<h2>Your Cart</h2>

<?php if(!$cart): ?>
<p>Cart is empty. <a href="index.php">Shop Now</a></p>

<?php else: ?>

<table>
<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>
</tr>

<?php foreach($cart as $id=>$item):
    $subtotal = $item['price'] * $item['qty'];
    $total += $subtotal;
?>
<tr data-id="<?= $id ?>">
<td><img src="<?= htmlspecialchars($item['image']) ?>"></td>

<td><?= htmlspecialchars($item['name']) ?></td>

<td>৳<?= number_format($item['price'], 2) ?></td>

<td>
    <input type="number" class="qty-input" value="<?= $item['qty'] ?>" min="1">
</td>

<td class="subtotal">৳<?= number_format($subtotal,2) ?></td>

<td>
    <button class="remove-btn">Remove</button>
</td>
</tr>
<?php endforeach; ?>

<tr>
<td colspan="4" style="text-align:right"><strong>Total:</strong></td>
<td colspan="2" id="total">৳<?= number_format($total,2) ?></td>
</tr>

</table>

<br>

<button id="update-cart">Update Cart</button>
<button onclick="location.href='checkout.php'">Proceed to Checkout</button>

<?php endif; ?>

<!-- ============================
     AJAX REMOVE + UPDATE
============================ -->
<script>
// REMOVE ITEM
document.addEventListener("click", function(e){
    if(e.target.classList.contains("remove-btn")){
        let row = e.target.closest("tr");
        let id = row.dataset.id;

        if(!confirm("Remove item?")) return;

        fetch("cart_action.php", {
            method: "POST",
            headers: {"Content-Type":"application/x-www-form-urlencoded"},
            body: `action=remove&id=${id}`
        })
        .then(r=>r.json())
        .then(data=>{
            row.remove();
            location.reload(); // refresh totals
        });
    }
});

// UPDATE ALL QUANTITIES
document.getElementById("update-cart").addEventListener("click", function(){
    document.querySelectorAll("tr[data-id]").forEach(row => {

        let id = row.dataset.id;
        let qty = row.querySelector(".qty-input").value;

        fetch("cart_action.php", {
            method: "POST",
            headers: {"Content-Type":"application/x-www-form-urlencoded"},
            body: `action=update&id=${id}&qty=${qty}`
        });
    });

    alert("Cart updated!");
    setTimeout(()=>location.reload(), 300);
});
</script>

</body>
</html>
