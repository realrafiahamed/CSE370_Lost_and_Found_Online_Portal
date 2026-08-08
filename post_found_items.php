<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access. Please log in.");
}

$user_id = $_SESSION['user_id'];

$host = 'localhost';
$db = 'lostandfound';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$title = $_POST['title'];
$description = $_POST['description'];
$status = $_POST['status'];
$location = $_POST['location'];
$report_time = $_POST['report_time'];


$photoPath = null;
if (!empty($_FILES['photo']['name'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir);
    }
    $photoName = basename($_FILES["photo"]["name"]);
    $photoPath = $targetDir . time() . "_" . $photoName;
    move_uploaded_file($_FILES["photo"]["tmp_name"], $photoPath);
}

$stmt = $conn->prepare("INSERT INTO items (Title, Description, Status, Location, Report_Time) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $title, $description, $status, $location, $report_time);
$stmt->execute();
$item_id = $stmt->insert_id;
$stmt->close();

$admin_id = 1;
$stmt = $conn->prepare("INSERT INTO found_items (Item_ID, Photo, Posted_By_User_ID, Admin_ID) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isii", $item_id, $photoPath, $user_id, $admin_id);
$stmt->execute();
$stmt->close();

$conn->close();

echo "<script>
        alert('✅ Found item reported successfully!');
        window.location.href = 'homepage.php';
      </script>";
?>
