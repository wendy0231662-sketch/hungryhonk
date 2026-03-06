<?php
session_start();

if (isset($_POST['item_id'])) {
    $item_id = $_POST['item_id'];
    $item_name = $_POST['item_name'];
    $item_price = $_POST['item_price'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Kung andun na ang item sa cart, dagdagan ang quantity
    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id]['quantity'] += 1;
    } else {
        // Kung wala pa, i-add bilang bagong item
        $_SESSION['cart'][$item_id] = array(
            "name" => $item_name,
            "price" => $item_price,
            "quantity" => 1
        );
    }
    echo "Success";
}
?>