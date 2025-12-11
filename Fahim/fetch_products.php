<?php
function get_products($conn, $table, $limit = 8) {
    $sql = "SELECT * FROM `$table` ORDER BY id DESC LIMIT $limit";
    $result = mysqli_query($conn, $sql);

    $products = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    return $products;
}
?>
