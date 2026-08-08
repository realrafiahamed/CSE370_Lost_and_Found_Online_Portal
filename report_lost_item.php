<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login_form.php");
    exit();
}

$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "lostandfound";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $report_time = $_POST['report_time'];
    $lost_date = $_POST['lost_date'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO items (title, description, status, location, report_time) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $description, $status, $location, $report_time);

    if ($stmt->execute()) {
        $item_id = $stmt->insert_id;

        $stmt2 = $conn->prepare("INSERT INTO lost_items (item_id, lost_date, User_ID) VALUES (?, ?, ?)");
        $stmt2->bind_param("isi", $item_id, $lost_date, $user_id);
        $stmt2->execute();
        $stmt2->close();

        echo "<script>alert('Lost item reported successfully.'); window.location.href='homepage.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>