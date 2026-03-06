<?php
session_start();
unset($_SESSION['cart']); // I-clear ang order tray
header("Location: dashboard.php"); // Balik sa menu
?>