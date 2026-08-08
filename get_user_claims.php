<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$host = 'localhost';
$db = 'lostandfound';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

$userId = $_SESSION['user_id'];
$sql = "SELECT Item_ID FROM claim_request WHERE User_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$claimedItems = [];
while ($row = $result->fetch_assoc()) {
    $claimedItems[] = $row['Item_ID'];
}

echo json_encode($claimedItems);
?>
