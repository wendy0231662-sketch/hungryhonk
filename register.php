<?php
// 1. DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "hungry_honk_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = false; 
$error_msg = "";

// 2. REGISTRATION LOGIC
if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['fullname']);
    // Binago natin ang name sa POST para mag-match sa HTML mo: 'email_or_number'
    $email = mysqli_real_escape_string($conn, $_POST['email_or_number']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation: Check if passwords match
    if ($password !== $confirm_password) {
        $error_msg = "Passwords do not match!";
    } else {
        // Check if email already exists
        $checkEmail = $conn->query("SELECT Email FROM Customer WHERE Email = '$email'");
        
        if ($checkEmail->num_rows > 0) {
            $error_msg = "This Email or Number is already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO Customer (FullName, Email, Password) VALUES ('$full_name', '$email', '$hashed_password')";
            
            if ($conn->query($sql) === TRUE) {
                $success = true; 
            } else {
                $error_msg = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Hungry Honk - Sign Up</title>
    <style>
        /* Iyong orihinal na CSS Styles */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        
        body {
            background-color: #f4f4f4;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            height: 650px;
            background: white;
            display: flex;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border-radius: 15px;
            overflow: hidden;
        }

        .brand-section {
            flex: 1;
            background-color: #8B4513;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            text-align: center;
        }

        .brand-section img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid white;
            margin-bottom: 20px;
        }

        .form-section {
            flex: 1;
            padding: 40px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h2 { color: #333; font-size: 1.8rem; margin-bottom: 15px; }

        .input-group { margin-bottom: 12px; }
        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background-color: #8B4513;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover { background-color: #6d360f; }

        .extra-links {
            margin-top: 20px;
            text-align: center;
            font-size: 0.9rem;
        }

        .extra-links a {
            color: #8B4513;
            text-decoration: none;
            font-weight: bold;
        }

        /* CUSTOM MODAL STYLES (Para sa background presence) */
        .overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 999;
        }

        .custom-alert {
            display: none;
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            z-index: 1000;
            width: 380px;
            border-top: 15px solid #8B4513;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="brand-section">
            <img src="logo.jpg.jpg" alt="The Hungry Honk Logo">
            <h1>Join Us!</h1>
            <p>Create an account to start ordering your favorite meals.</p>
        </div>

        <div class="form-section">
            <h2>Create Account</h2>

            <?php if ($error_msg != ""): ?>
                <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 0.9rem;">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <input type="text" name="fullname" placeholder="Full Name" required>
                </div>
                <div class="input-group">
                    <input type="text" name="email_or_number" placeholder="Email Address or Number" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Create Password" required>
                </div>
                <div class="input-group">
                    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
                </div>
                <button type="submit" name="register" class="btn-register">Sign Up</button>
            </form>

            <div class="extra-links">
                Already have an account? <a href="login_page.php">Log In here</a>
            </div>
        </div>
    </div>

    <div id="overlay" class="overlay"></div>
    <div id="successBox" class="custom-alert">
        <h2 style="color: #8B4513; margin-bottom: 10px;">Success!</h2>
        <p>Registration Successful!<br>Welcome to The Hungry Honk family.</p>
        <button onclick="goToLogin()" style="margin-top: 20px; padding: 12px 30px; background: #8B4513; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">OK</button>
    </div>

    <script>
        // Trigger the modal if PHP reports success
        <?php if ($success): ?>
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('successBox').style.display = 'block';
        <?php endif; ?>

        function goToLogin() {
            window.location.href = 'login_page.php';
        }
    </script>

</body>
</html>