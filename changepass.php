<?php
global $mysqli;
session_start();
require 'config.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Not logged in!";
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        echo "Passwords do not match!";
        exit;
    }

    $query = "SELECT password FROM user WHERE user_id = ?";
    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        if (password_verify($current_password, $hashed_password)) {

            $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_query = "UPDATE user SET password = ? WHERE user_id = ?";
            if ($update_stmt = $mysqli->prepare($update_query)) {
                $update_stmt->bind_param("si", $new_hashed_password, $user_id);
                if ($update_stmt->execute()) {
                    echo "Password changed successfully!";
                } else {
                    echo "Error updating password!";
                }
            } else {
                echo "Error preparing statement!";
            }
        } else {
            echo "Current password is incorrect!";
        }

        $stmt->close();
    }
}

$mysqli->close();
?>
