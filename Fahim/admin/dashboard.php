<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<!-- CSS Added Here -->
<style>
/* Global */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

/* Dashboard Wrapper */
.dashboard-box {
    max-width: 600px;
    background: #fff;
    margin: 80px auto;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    text-align: center;
}

/* Title */
.dashboard-box h1 {
    margin-bottom: 20px;
    font-size: 30px;
    color: #333;
}

/* Menu List */
.dashboard-box ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.dashboard-box ul li {
    margin: 15px 0;
}

/* Buttons / Links */
.dashboard-box a {
    display: block;
    background: #0066ff;
    color: #fff;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 8px;
    font-size: 18px;
    transition: 0.3s;
}

.dashboard-box a:hover {
    background: #0049b8;
}
</style>

</head>
<body>

<div class="dashboard-box">
    <h1>Welcome Admin</h1>
    <ul>
        <li><a href="products.php">Manage Products</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

</body>
</html>
