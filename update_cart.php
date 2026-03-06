<?php
session_start();
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if (isset($_SESSION['cart'][$id])) {
        if ($action == 'add') {
            $_SESSION['cart'][$id]['quantity'] += 1;
        } elseif ($action == 'minus') {
            $_SESSION['cart'][$id]['quantity'] -= 1;
            // Kung naging 0 ang quantity, awtomatikong tanggalin ang item
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }
}
header("Location: view_cart.php");
exit();
?>