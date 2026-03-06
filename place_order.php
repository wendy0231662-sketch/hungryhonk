<?php
session_start();

// Siguraduhin na may laman ang cart bago mag-process
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    
    // 1. Kunin ang detalye mula sa form (Galing sa Checkout Page)
    $name = $_POST['customer_name'];
    $table = $_POST['table_no'];
    $payment = $_POST['payment_method'];

    // 2. I-save ang detalye sa 'last_order' session para mabasa ng receipt.php
    $_SESSION['last_order'] = [
        'name' => $name,
        'table' => $table,
        'payment' => $payment,
        'items' => $_SESSION['cart'], // Kinukuha lahat ng items sa cart bago i-unset
        'order_id' => strtoupper(uniqid('HH-')), // Nag-ge-generate ng unique ID
        'date' => date('Y-m-d h:i A') // Oras ng pag-order
    ];

    // 3. (Optional) Dito mo ilalagay ang Database INSERT sa future:
    /* $conn = mysqli_connect("localhost", "root", "", "hungry_honk");
    // SQL logic here...
    */

    // 4. I-clear ang session cart dahil "Ordered" na ito
    unset($_SESSION['cart']);

    // 5. I-redirect ang user sa Receipt Page
    // Mas maganda ito kaysa sa simpleng echo lang para professional ang dating
    header("Location: receipt.php");
    exit();

} else {
    // Kung walang laman ang cart o in-access ang file nang walang POST, balik sa menu
    header("Location: dashboard.php");
    exit();
}
?>