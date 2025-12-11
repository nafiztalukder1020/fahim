<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); exit;
}

$user_id = $_SESSION['user_id'];
$res = $conn->query("SELECT * FROM order WHERE user_id=$user_id ORDER BY created_at DESC");
?>
<h2>Your Orders</h2>
<table border="1">
<tr><th>ID</th><th>Items</th><th>Total</th><th>Status</th><th>Date</th></tr>
<?php while($row=$res->fetch_assoc()): ?>
<tr>
<td><?=$row['id']?></td>
<td>
<?php
$items = json_decode($row['items'],true);
foreach($items as $item){
    echo $item['name'].' x'.$item['qty'].'<br>';
}
?>
</td>
<td>৳<?=number_format($row['total'],2)?></td>
<td><?=$row['status']?></td>
<td><?=$row['created_at']?></td>
</tr>
<?php endwhile; ?>
</table>
