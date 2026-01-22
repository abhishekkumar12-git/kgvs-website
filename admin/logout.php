<?php
session_start();
session_unset();
session_destroy();
// Redirect to login page - ensure no whitespace before this
header("Location: login.php");
exit;
?>