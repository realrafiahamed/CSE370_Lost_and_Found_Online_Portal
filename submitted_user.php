<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'lostandfound';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemId = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;
    $submittedByUserId = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

    if ($itemId > 0 && $submittedByUserId > 0) {
        // Check ownership
        $checkStmt = $conn->prepare("SELECT User_ID FROM lost_items WHERE Item_ID = ?");
        $checkStmt->bind_param("i", $itemId);
        $checkStmt->execute();
        $checkStmt->bind_result($ownerId);
        $checkStmt->fetch();
        $checkStmt->close();

        if ($ownerId != $submittedByUserId) {
            $stmt = $conn->prepare("UPDATE lost_items SET submitted_by_user_id = ? WHERE Item_ID = ?");
            $stmt->bind_param("ii", $submittedByUserId, $itemId);

            if ($stmt->execute()) {
                header("Location: homepage.php");
                exit;
            } else {
                echo "Error updating submission: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "You cannot submit your own item.";
        }
    } else {
        echo "Invalid item ID or user not logged in.";
    }
}
?>
