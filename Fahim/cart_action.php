<?php
session_start();
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? '';  // IMPORTANT: now supports string IDs like "womens_choice_1"

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function get_cart_count() {
    if (!isset($_SESSION['cart'])) return 0;
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['qty'];
    }
    return $count;
}

switch($action){

    /* ------------------------------
        ADD TO CART
    ------------------------------ */
    case 'add':
        $name  = $_POST['name']  ?? '';
        $price = floatval($_POST['price'] ?? 0);
        $image = $_POST['image'] ?? '';

        if (!$id || !$name) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid product data.'
            ]);
            exit;
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name'  => $name,
                'price' => $price,
                'image' => $image,
                'qty'   => 1
            ];
        }

        echo json_encode([
            'status' => 'ok',
            'message' => "$name added to cart!",
            'cart_count' => get_cart_count()
        ]);
        break;
case 'get_total':
    $total = 0;
    $count = 0;
    $items = [];
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $id => $item){
            $total += $item['price'] * $item['qty'];
            $count += $item['qty'];
            $items[] = $item;
        }
    }
    echo json_encode([
        'status'=>'ok',
        'total'=>$total,
        'count'=>$count,
        'items'=>$items
    ]);
    break;


    /* ------------------------------
        REMOVE ITEM
    ------------------------------ */
    case 'remove':
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }

        echo json_encode([
            'status' => 'ok',
            'message' => 'Item removed.',
            'cart_count' => get_cart_count()
        ]);
        break;


    /* ------------------------------
        UPDATE QUANTITY
    ------------------------------ */
    case 'update':
        $qty = intval($_POST['qty'] ?? 1);
        if ($qty < 1) $qty = 1;

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }

        echo json_encode([
            'status' => 'ok',
            'message' => 'Quantity updated.',
            'cart_count' => get_cart_count()
        ]);
        break;
/* ------------------------------
    GET TOTAL
------------------------------ */
case 'get_total':
    $total = 0;
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $item){
            $total += $item['price'] * $item['qty'];
        }
    }
    echo json_encode([
        'status' => 'ok',
        'total' => $total
    ]);
    break;


    /* ------------------------------
        INVALID ACTION
    ------------------------------ */
    default:
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid action.'
        ]);
}
?>
