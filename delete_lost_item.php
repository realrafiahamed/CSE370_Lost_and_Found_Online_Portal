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
    die("Connection failed" . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $itemId = intval($_POST['item_id']);
    $userId = $_SESSION['user_id'];

    $check = $conn->prepare("SELECT * FROM lost_items WHERE Item_ID = ? AND User_ID = ?");
    $check->bind_param("ii", $itemId, $userId);
    $check->execute();
    $result = $check->get_result();

    if ($result && $result->num_rows > 0) {
        //  delete from lost_items
        $stmt1 = $conn->prepare("DELETE FROM lost_items WHERE Item_ID = ? AND User_ID = ?");
        $stmt1->bind_param("ii", $itemId, $userId);
        $stmt1->execute();

        //  delete from items
        $stmt2 = $conn->prepare("DELETE FROM items WHERE Item_ID = ?");
        $stmt2->bind_param("i", $itemId);
        $stmt2->execute();
    }
}

$conn->close();
header("Location: homepage.php");
exit;
?>