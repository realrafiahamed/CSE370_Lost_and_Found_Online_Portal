<?php
session_start();
session_unset();
session_destroy();
?>
<script>
    alert("You have been logged out.");
    window.location.href = "login_form.html";
</script>
