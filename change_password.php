<?php
$conn = new mysqli("localhost", "root", "", "hungry_honk_db");
$email = $_GET['email'] ?? '';
$success = false;

if (isset($_POST['update_pass'])) {
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    
    $update = $conn->query("UPDATE Customer SET Password = '$new_password' WHERE Email = '$email'");
    
    if ($update) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Hungry Honk - New Password</title>
    <style>
        /* Reusing Same Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f4f4; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-container { width: 1000px; height: 500px; background: white; display: flex; box-shadow: 0 15px 35px rgba(0,0,0,0.2); border-radius: 15px; overflow: hidden; }
        .brand-section { flex: 1; background-color: #8B4513; color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px; }
        .brand-section img { width: 180px; height: 180px; border-radius: 50%; border: 5px solid white; margin-bottom: 20px; }
        .form-section { flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
        .btn-reset { width: 100%; padding: 15px; background-color: #8B4513; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 999; }
        .custom-alert { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 40px; border-radius: 20px; text-align: center; z-index: 1000; width: 350px; border-top: 15px solid #8B4513; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="brand-section">
            <img src="logo.jpg.jpg" alt="Logo">
            <h1>New Password</h1>
            <p>Make it strong this time!</p>
        </div>
        <div class="form-section">
            <h2>Set New Password</h2>
            <p style="margin-bottom: 15px; font-size: 0.9rem; color: #666;">Account: <b><?php echo htmlspecialchars($email); ?></b></p>
            <form action="" method="POST">
                <input type="password" name="new_password" placeholder="New Password" required style="width:100%; padding:12px; margin-bottom:15px; border-radius:8px; border:1px solid #ddd;">
                <button type="submit" name="update_pass" class="btn-reset">Update Password</button>
            </form>
        </div>
    </div>

    <div id="overlay" class="overlay"></div>
    <div id="successBox" class="custom-alert">
        <h2 style="color: #8B4513;">Updated!</h2>
        <p>Your password has been changed successfully.</p>
        <button onclick="window.location.href='login_page.php'" style="margin-top: 20px; padding: 10px 30px; background: #8B4513; color: white; border: none; border-radius: 5px; cursor: pointer;">Go to Login</button>
    </div>

    <?php if ($success): ?>
    <script>
        document.getElementById('overlay').style.display = 'block';
        document.getElementById('successBox').style.display = 'block';
    </script>
    <?php endif; ?>
</body>
</html>