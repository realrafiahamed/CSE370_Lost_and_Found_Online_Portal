<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = intval($_POST['item_id']);
    $user_id = $_SESSION['user_id'];

    $conn = new mysqli("localhost", "root", "", "lostandfound");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT * FROM found_items WHERE Item_ID = ? AND Posted_By_User_ID = ?");
    $stmt->bind_param("ii", $item_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        // Delete from makes
        $stmt = $conn->prepare("DELETE FROM makes WHERE Request_ID IN (SELECT Request_ID FROM claim_request WHERE Item_ID = ?)");
        $stmt->bind_param("i", $item_id);
        if (!$stmt->execute()) {
            die("Error deleting from makes: " . $stmt->error);
        }
        $stmt->close();

        // Delete from refers_to
        $stmt = $conn->prepare("DELETE FROM refers_to WHERE Request_ID IN (SELECT Request_ID FROM claim_request WHERE Item_ID = ?)");
        $stmt->bind_param("i", $item_id);
        if (!$stmt->execute()) {
            die("Error deleting from refers_to: " . $stmt->error);
        }
        $stmt->close();


        // Delete from claim_request
        $stmt = $conn->prepare("DELETE FROM claim_request WHERE Item_ID = ?");
        $stmt->bind_param("i", $item_id);
        if (!$stmt->execute()) {
            die("Error deleting claim request: " . $stmt->error);
        }
        $stmt->close();

        // Delete from found_items
        $stmt = $conn->prepare("DELETE FROM found_items WHERE Item_ID = ?");
        $stmt->bind_param("i", $item_id);
        if (!$stmt->execute()) {
            die("Error deleting from found_items: " . $stmt->error);
        }
        $stmt->close();

        // Then delete from items
        $stmt = $conn->prepare("DELETE FROM items WHERE Item_ID = ?");
        $stmt->bind_param("i", $item_id);
        if ($stmt->execute()) {
            echo "<script>alert('Item deleted successfully.'); window.location.href='homepage.php';</script>";
        } else {
            echo "<script>alert('Error deleting item: " . $stmt->error . "'); window.location.href='homepage.php';</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('You do not have permission to delete this item.'); window.location.href='homepage.php';</script>";
    }

    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='homepage.php';</script>";
}
?>
