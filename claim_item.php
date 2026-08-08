<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit;
}

$host = 'localhost';
$db = 'lostandfound';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed");
}

$userId = $_SESSION['user_id'];
$itemId = $_POST['item_id'];
$adminId = 1;

$checkStmt = $conn->prepare("SELECT * FROM claim_request WHERE User_ID = ? AND Item_ID = ?");
$checkStmt->bind_param("ii", $userId, $itemId);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    header("Location: homepage.php?message=You have already claimed this item.");
    exit;
}

$stmt = $conn->prepare("INSERT INTO claim_request (User_ID, Item_ID, Admin_ID) VALUES (?, ?, ?)");
$stmt->bind_param("iii", $userId, $itemId, $adminId);
$stmt->execute();

$requestId = $conn->insert_id;

$makesStmt = $conn->prepare("INSERT INTO makes (User_ID, Request_ID) VALUES (?, ?)");
$makesStmt->bind_param("ii", $userId, $requestId);
$makesStmt->execute();

$conn->close();
header("Location: homepage.php?message=Claim request submitted successfully.");
exit;
?>
