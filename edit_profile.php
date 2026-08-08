<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "lostandfound");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    die("User not logged in.");
}

$user_id = $_SESSION['user_id'];

$role         = isset($_POST['role']) ? htmlspecialchars(trim($_POST['role'])) : '';
$first_name   = isset($_POST['first_name']) ? htmlspecialchars(trim($_POST['first_name'])) : '';
$last_name    = isset($_POST['last_name']) ? htmlspecialchars(trim($_POST['last_name'])) : '';
$email        = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
$phone_no     = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
$old_password = isset($_POST['old_password']) ? $_POST['old_password'] : '';

$stmt = $mysqli->prepare("SELECT password FROM user WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($hashed_password);
$stmt->fetch();
$stmt->close();

if (!password_verify($old_password, $hashed_password)) {
    die("Incorrect password.");
}

$updateFields = [];
$updateParams = [];
$types = '';

if ($role !== '') {
    $updateFields[] = "role = ?";
    $updateParams[] = $role;
    $types .= 's';
}

if ($first_name !== '') {
    $updateFields[] = "first_name = ?";
    $updateParams[] = $first_name;
    $types .= 's';
}

if ($last_name !== '') {
    $updateFields[] = "last_name = ?";
    $updateParams[] = $last_name;
    $types .= 's';
}

if ($email !== '') {
    $updateFields[] = "email = ?";
    $updateParams[] = $email;
    $types .= 's';
}

if ($phone_no !== '') {
    $updateFields[] = "phone_no = ?";
    $updateParams[] = $phone_no;
    $types .= 's';
}

if (empty($updateFields)) {
    die("No changes detected.");
}

$updateParams[] = $user_id;
$types .= 'i';

$updateQuery = "UPDATE user SET " . implode(", ", $updateFields) . " WHERE user_id = ?";

$stmt = $mysqli->prepare($updateQuery);
$stmt->bind_param($types, ...$updateParams);

if ($stmt->execute()) {
    echo "Profile updated successfully.";
} else {
    echo "Update failed: " . $stmt->error;
}

$stmt->close();
$mysqli->close();
?>
