<?php
session_start();

session_unset();
session_destroy();

// Send user back to login page
header("Location: index.php");
exit();
?>