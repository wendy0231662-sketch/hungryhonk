<?php
session_start();
$conn = new mysqli("localhost", "root", "", "hungry_honk_db");

$error_msg = "";

if (isset($_POST['login'])) {
    // Siguraduhing 'email' ang name sa input tag para makuha ang value dito
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // SQL Query gamit ang tamang column name (Capital 'E')
    $result = $conn->query("SELECT * FROM Customer WHERE Email = '$email'");

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // I-verify ang hashed password gamit ang tamang column name (Capital 'P')
        if (password_verify($password, $user['Password'])) {
            $_SESSION['user_id'] = $user['CustomerID'];
            $_SESSION['user_name'] = $user['FullName'];
            
            // Redirect sa dashboard.php dahil ito ang file mo sa explorer
            header("Location: dashboard.php");
            exit();
        } else {
            $error_msg = "Incorrect password. Please try again.";
        }
    } else {
        $error_msg = "Account not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Hungry Honk - Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f4f4; height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .login-container { width: 1000px; height: 500px; background: white; display: flex; border-radius: 15px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .brand-section { flex: 1; background-color: #8B4513; color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; text-align: center; }
        .brand-section img { width: 200px; height: 200px; border-radius: 50%; border: 5px solid white; margin-bottom: 20px; object-fit: cover; }
        .form-section { flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; position: relative; }
        h2 { margin-bottom: 20px; color: #333; }
        input { width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
        .btn-login { width: 100%; padding: 15px; background: #8B4513; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-login:hover { background: #6F370E; }
        .links { margin-top: 20px; text-align: center; font-size: 0.9rem; }
        .links a { color: #8B4513; text-decoration: none; font-weight: bold; margin: 0 5px; }
        .error-box { color: red; margin-bottom: 15px; font-size: 0.9rem; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="brand-section">
            <img src="logo.jpg.jpg" alt="Logo">
            <h1>The Hungry Honk</h1>
            <p>"When the Hunger Honk, We Answer Fast!"</p>
        </div>
        <div class="form-section">
            <h2>Welcome!</h2>
            
            <?php if ($error_msg): ?>
                <p class="error-box"><?php echo $error_msg; ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="text" name="email" placeholder="Email Address or Number" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login" class="btn-login">LOG IN</button>
            </form>
            
            <div class="links">
                <a href="reset_login.php">Forgot Password?</a>   
              <br><br> <p>Don't have an account? <a href="register.php">Create Account</a>
            </div>
        </div>
    </div>
</body>
</html>