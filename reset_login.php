<?php
// 1. DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "hungry_honk_db");

$success = false;
$error_msg = "";

// FIX: Nilagay natin sa loob ng IF ISSET para hindi mag-error sa gilid pagkabukas ng page
if (isset($_POST['reset_now'])) {
    // Kinukuha ang 'email' (dapat match sa name ng input sa baba)
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    
    // UPDATE LOGIC: Gamit ang 'Email' at 'Password' (Capital letters gaya ng sa DB mo)
    $sql = "UPDATE Customer SET Password = '$new_password' WHERE Email = '$email'";
    
    if ($conn->query($sql) === TRUE) {
        // I-check natin kung may na-update ba talagang row
        if ($conn->affected_rows > 0) {
            $success = true;
        } else {
            $error_msg = "Account not found. Please check your email.";
        }
    } else {
        $error_msg = "Error updating password: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Hungry Honk - Reset Password</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f4f4; height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .reset-container { width: 1000px; height: 500px; background: white; display: flex; border-radius: 15px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .brand-section { flex: 1; background-color: #8B4513; color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; text-align: center; }
        .brand-section img { width: 200px; height: 200px; border-radius: 50%; border: 5px solid white; margin-bottom: 20px; object-fit: cover; }
        .form-section { flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
        h2 { margin-bottom: 10px; color: #333; }
        .error-text { color: red; font-size: 0.85rem; margin-bottom: 15px; font-weight: bold; }
        input { width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
        .btn-reset { width: 100%; padding: 15px; background: #8B4513; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-reset:hover { background: #6F370E; }
        .back-link { margin-top: 20px; text-align: center; }
        .back-link a { color: #8B4513; text-decoration: none; font-weight: bold; }

        /* MODAL STYLES */
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 999; }
        .custom-alert { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 40px; border-radius: 20px; text-align: center; z-index: 1000; width: 380px; border-top: 15px solid #8B4513; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="brand-section">
            <img src="logo.jpg.jpg" alt="Logo">
            <h1>Reset Access</h1>
            <p>"When the Hunger Honk, We Answer Fast!"</p>
        </div>
        <div class="form-section">
            <h2>New Password</h2>
            
            <?php if ($error_msg): ?>
                <p class="error-text"><?php echo $error_msg; ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                <input type="text" name="email" placeholder="Confirm your email or number" required>
                <input type="password" name="new_password" placeholder="Enter New Password" required>
                <button type="submit" name="reset_now" class="btn-reset">UPDATE PASSWORD</button>
            </form>
            
            <div class="back-link">
                <a href="login_page.php">← Back to Login</a>
            </div>
        </div>
    </div>

    <div id="overlay" class="overlay"></div>
    <div id="successBox" class="custom-alert">
        <h2 style="color: #8B4513; margin-bottom: 15px;">Success!</h2>
        <p style="color: #555; line-height: 1.5;">Your password has been updated. You can now log in with your new credentials.</p>
        <button onclick="window.location.href='login_page.php'" style="margin-top: 25px; padding: 12px 40px; background: #8B4513; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 1rem;">Login Now</button>
    </div>

    <?php if ($success): ?>
    <script>
        document.getElementById('overlay').style.display = 'block';
        document.getElementById('successBox').style.display = 'block';
    </script>
    <?php endif; ?>
</body>
</html>