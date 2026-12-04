<?php
session_start();
session_unset();
session_destroy();

// Arahkan kembali ke halaman login setelah logout
header("location:login.php");
exit;
?>
