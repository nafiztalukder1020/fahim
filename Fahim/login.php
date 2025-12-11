<?php
// login.php
header('Content-Type: application/json');
require_once 'db.php';
session_start();

$input = json_decode(file_get_contents('php://input'), true);
if(!$input || empty($input['phone'])) {
    echo json_encode(['success'=>false,'error'=>'Phone required']);
    exit;
}

$phone = preg_replace('/\D+/', '', $input['phone']); // digits only
if(strlen($phone) < 8) {
    echo json_encode(['success'=>false,'error'=>'Invalid phone']);
    exit;
}

// try to find user
$stmt = $conn->prepare("SELECT id, phone, name FROM users WHERE phone = ?");
$stmt->bind_param("s",$phone);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();

if(!$user) {
    // create a simple user
    $name = "User";
    $stmt = $conn->prepare("INSERT INTO users (phone, name) VALUES (?, ?)");
    $stmt->bind_param("ss",$phone,$name);
    if($stmt->execute()){
        $id = $stmt->insert_id;
        $user = ['id'=>$id,'phone'=>$phone,'name'=>$name];
    } else {
        echo json_encode(['success'=>false,'error'=>'DB error']);
        exit;
    }
    $stmt->close();
}

// set session
$_SESSION['user'] = $user;
echo json_encode(['success'=>true]);
exit;
