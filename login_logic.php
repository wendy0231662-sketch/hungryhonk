.<?php
// 1. DAPAT NASA PINAKATAAS ITO: Simulan ang session
session_start();

// 2. Koneksyon sa database (Dapat tama ang filename nito)
include 'db_connection.php'; 

// 3. I-check kung pinindot ba ang Login button
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Kunin ang input mula sa form (name="email" at name="password")
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 4. SQL QUERY: Hanapin ang user sa database
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    // 5. VALIDATION: Meron bang nahanap?
    if ($result->num_rows > 0) {
        // Nahanap ang user! Kunin ang kanyang info
        $row = $result->fetch_assoc();
        
        // I-save ang fullname sa SESSION (Ito ang gagamitin ng Dashboard)
        $_SESSION['user'] = $row['fullname']; 
        
        // 6. REDIRECTION: Ito ang magdadala sa iyo sa Dashboard
        header("Location: dashboard.php"); 
        exit(); 
    } 
    else {
        // Kapag walang nahanap o mali ang info
        echo "<script>
                alert('Mali ang Email o Password!');
                window.location.href='login_page.php';
              </script>";
    }
}
?>