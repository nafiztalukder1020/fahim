<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

require_once '../db.php';
require_once '../fetch_products.php';

$tables = [
    'exclusive_deals','womens_choice','cream_moisturizer','sexual_wellness','personal_care',
    'skin_care','hair_care','dental_care','hygiene_freshness','diabetic_care','devices',
    'supplements','diapers','baby_care','herbal_medicine','prescription_medicine','otc_medicine'
];

// ---------- ADD PRODUCT ----------
if (isset($_POST['add'])) {
    $table = $_POST['category'];
    $name = $_POST['name'];
    $old = $_POST['old_price'];
    $new = $_POST['new_price'];
    
    $imgName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $path = "../uploads/$imgName";
    move_uploaded_file($tmpName, $path);
    
    mysqli_query($conn, "INSERT INTO `$table` (name, image, old_price, new_price) VALUES ('$name', 'uploads/$imgName', $old, $new)");
}

// ---------- DELETE PRODUCT ----------
if (isset($_GET['delete']) && isset($_GET['table'])) {
    $id = intval($_GET['delete']);
    $table = $_GET['table'];
    mysqli_query($conn, "DELETE FROM `$table` WHERE id=$id");
}

// ---------- UPDATE PRODUCT ----------
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $table = $_POST['category'];
    $name = $_POST['name'];
    $old = $_POST['old_price'];
    $new = $_POST['new_price'];

    $imageSQL = '';
    if (!empty($_FILES['image']['name'])) {
        $imgName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        $path = "../uploads/$imgName";
        move_uploaded_file($tmpName, $path);
        $imageSQL = ", image='uploads/$imgName'";
    }

    mysqli_query($conn, "UPDATE `$table` SET name='$name', old_price=$old, new_price=$new $imageSQL WHERE id=$id");
    header("Location: products.php"); // refresh page
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Products</title>
</head>
<body>
<div class="container">

<h1>Manage Products</h1>

<h2>Add Product</h2>
<form method="post" enctype="multipart/form-data">
    <select name="category" required>
        <?php foreach($tables as $t) echo "<option value='$t'>$t</option>"; ?>
    </select>
    <br>
    <input type="text" name="name" placeholder="Product Name" required>
    <br>
    <input type="number" name="old_price" placeholder="Old Price" required>
    <br>
    <input type="number" name="new_price" placeholder="New Price" required>
    <br>
    <input type="file" name="image" required>
    <br>
    <button type="submit" name="add">Add Product</button>
</form>

<h2>Products List</h2>

<?php
foreach ($tables as $table) {
    $products = get_products($conn, $table, 1000);
    if (!$products) continue;

    echo "<div class='category-title'>$table</div>";
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th>Old Price</th>
                <th>New Price</th>
                <th>Action</th>
            </tr>";

    foreach ($products as $p) {
        echo "<tr>
                <form method='post' enctype='multipart/form-data'>
                <td>{$p['id']}<input type='hidden' name='id' value='{$p['id']}'></td>
                <td><input type='text' name='name' value='".htmlspecialchars($p['name'])."'></td>
                <td><img src='../{$p['image']}' width='50'><br><input type='file' name='image'></td>
                <td><input type='number' name='old_price' value='{$p['old_price']}'></td>
                <td><input type='number' name='new_price' value='{$p['new_price']}'></td>
                <td>
                    <select name='category' style='display:none;'>
                        <option selected value='$table'>$table</option>
                    </select>
                    <button type='submit' name='update'>Update</button>
                    <a class='delete-btn' href='?delete={$p['id']}&table=$table'>Delete</a>
                </td>
                </form>
              </tr>";
    }

    echo "</table>";
}
?>
<style>
/* ---------- GLOBAL ---------- */
body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

h1 {
    text-align: center;
    margin-top: 20px;
    color: #333;
}

h2 {
    margin-top: 40px;
    color: #444;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-top: 30px;
}

/* ---------- FORM STYLE ---------- */
form {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 40px;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
}

form select,
form input[type="text"],
form input[type="number"],
form input[type="file"] {
    width: 100%;
    max-width: 350px;
    padding: 10px;
    margin-bottom: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 15px;
}

form button {
    padding: 10px 18px;
    background: #27ae60;
    color: #fff;
    border: none;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
}

form button:hover {
    background: #27ae60;
}

/* ---------- TABLE STYLE ---------- */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 35px;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
}

table th {
    background: #27ae60;
    color: white;
    padding: 12px;
    text-align: left;
}

table td {
    padding: 10px;
    border-bottom: 1px solid #eee;
    font-size: 15px;
}

table tr:hover {
    background: #f8f9fc;
}

/* ---------- DELETE BUTTON ---------- */
.delete-btn {
    color: #fff;
    background: #e63946;
    padding: 6px 12px;
    border-radius: 6px;
    text-decoration: none;
}

.delete-btn:hover {
    background: #b71d2f;
}

/* ---------- IMAGE ---------- */
table img {
    border-radius: 6px;
    width: 50px;
}

/* ---------- CATEGORY TITLE ---------- */
.category-title {
    margin-top: 30px;
    color: #444;
    font-size: 20px;
    font-weight: bold;
}
</style>

</div>
</body>
