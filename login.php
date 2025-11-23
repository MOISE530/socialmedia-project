<?php
session_start();
include("connect.php"); // Make sure this connects to your DB

$error = "";

if(isset($_POST['login'])) {
    $email_or_phone = trim($_POST['email_or_phone']);
    $password = $_POST['password'];

    // Basic validation
    if(empty($email_or_phone) || empty($password)) {
        $error = "Both fields are required!";
    } else {
        // Check credentials
        $stmt = $conn->prepare("SELECT * FROM users WHERE email_or_phone=? AND password=?");
        $stmt->bind_param("ss", $email_or_phone, $password);
        $stmt->execute();
        $result = $stmt->get_result();


        if($result->num_rows === 1){
            $_SESSION['email_or_phone'] = $email_or_phone;
            header("Location: homepage.php"); // Redirect to homepage
            exit();
            include("display.php");
        } 
        else {
            $error = "Invalid mobile number/email or password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mockup Login</title>
    
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #000;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background-color: #121212;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            border-radius: 15px;
            overflow: hidden;
        }

        .header {
            background-color: #1877F2;
            padding: 40px 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden; 
        }

        .logo-circle {
            width: 150px;
            height: 150px;
            background-color: #1d40d8ff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
        }

        .logo-icon {
            font-size: 80px;
            color: white;
            font-weight: bold;
        }

        .main-content {
            flex-grow: 1;
            padding: 0 20px 40px;
            margin-top: 80px;
            text-align: center;
        }

        .language-selector {
            color: #a0a0a0;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .input-group {
            border: 1px solid #333;
            border-radius: 8px;
            overflow: hidden;
        }

        .input-group input {
            width: 100%;
            padding: 15px 10px;
            background-color: transparent;
            border: none;
            color: white;
            font-size: 16px;
            outline: none;
            box-sizing: border-box;
        }

        .input-group input::placeholder {
            color: #a0a0a0;
        }

        .login-btn {
            background-color: #1877F2;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
        }

        .login-btn:hover { background-color: #145dbf; }

        .forgot-password {
            color: #1877F2;
            text-decoration: none;
            font-size: 14px;
            margin-top: 10px;
        }

        .create-account-btn {
            display: block;
            color: #1877F2;
            padding: 12px;
            border: 1px solid #1877F2;
            border-radius: 30px;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            margin-top: 40px;
        }

        .error {
            color: red;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .footer {
            padding: 20px 0;
            text-align: center;
            border-top: 1px solid #222;
            background-color: #121212;
        }

        .meta-branding {
            font-size: 14px;
            color: #a0a0a0;
        }
    </style>
</head>
<body>

    <div class="container">
        <header class="header">
            <div class="logo-circle">
                <span class="logo-icon">f</span>
            </div>
        </header>

        <main class="main-content">
            <p class="language-selector">English(UK)v</p>

            <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>

         <form class="login-form" method="POST" action="">
    <div class="input-group">
        <input type="text" name="email_or_phone" placeholder="Mobile number or email address" required>
    </div>
    <div class="input-group">
        <input type="password" name="password" placeholder="Password" required>
    </div>

    <button type="submit" class="login-btn" name="login">Log In</button>

    <a href="#" class="forgot-password">Forgotten Password?</a>
    <a href="signup.php" class="create-account-btn">Create new account</a>
</form>

        </main>

        <footer class="footer">
            <span class="meta-branding">&infin; Meta</span>
        </footer>
    </div>

</body>
</html>
