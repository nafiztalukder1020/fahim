<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if(!$cart) { header("Location: cart.php"); exit; }

if(isset($_POST['checkout'])){
    $user_id = $_SESSION['user_id'];
    $total = 0;
    foreach($cart as $item) $total += $item['price']*$item['qty'];
    $items = json_encode($cart);

    $stmt = $conn->prepare("INSERT INTO order (user_id, items, total) VALUES (?,?,?)");
    $stmt->bind_param("isd",$user_id,$items,$total);
    $stmt->execute();
    unset($_SESSION['cart']);
    $success = "Order placed successfully!";
}
?>
<h2>Checkout</h2>
<?php if(isset($success)) echo "<p>$success</p>"; ?>
<form method="post">
<button type="submit" name="checkout">Confirm Order</button>
</form>
