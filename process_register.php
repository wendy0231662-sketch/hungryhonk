<?php
// 1. Connection sa Database
$conn = new mysqli("localhost", "root", "", "hungry_honk_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Logic kapag pinindot ang Register button
if (isset($_POST['register'])) {
    
    // Siguraduhing tugma ang names sa iyong HTML
    $full_name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email_or_number']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // LINE 14 DAPAT AY GANITO (Ingat sa quotes):
    $sql = "INSERT INTO Customer (FullName, Email, Password) VALUES ('$full_name', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Lalabas ang alert habang nandoon pa rin ang background design
        echo "<script>
                alert('Register Success!'); 
                window.location.href='login_page.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>