<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>ADMIN Log Out</title>
</head>
<body>
<script>
    alert("You have been logged out.");
    window.location.href = "login_form.html";
</script>
</body>
</html>
