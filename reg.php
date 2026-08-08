<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $phone_no = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    if ($password !== $confirm_password) {
        echo "<script>
            alert('Passwords do not match!');
            window.location.href = 'login_form.html';
        </script>";
        exit;
    }

    $servername = "localhost";
    $username = "root";
    $db_password = "";
    $dbname = "lostandfound";

    $conn = new mysqli($servername, $username, $db_password, $dbname);

    if ($conn->connect_error) {
        echo "<script>
            alert('Database connection failed!');
            window.location.href = 'login_form.html';
        </script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO user (role, first_name, last_name, email, phone_no, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $role, $first_name, $last_name, $email, $phone_no, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>
            alert('New User Registration Successful!');
            window.location.href = 'login_form.html';
        </script>";
    } else {
        $errorMsg = addslashes($stmt->error);
        echo "<script>
            alert('Error: $errorMsg');
            window.location.href = 'login_form.html';
        </script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>
        alert('Please submit the form properly.');
        window.location.href = 'login_form.html';
    </script>";
}
?>
