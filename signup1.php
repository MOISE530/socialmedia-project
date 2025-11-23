<?php
session_start();
include("connect.php");

$error = "";

if(isset($_POST['signup'])) {
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $birth_day = $_POST['birth_day'];
    $birth_month = $_POST['birth_month'];
    $birth_year = $_POST['birth_year'];
    $birthday = "$birth_year-$birth_month-$birth_day"; // YYYY-MM-DD
    $gender = $_POST['gender'];
    $email_or_phone = trim($_POST['email_or_phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'] ?? '';

    // PHP validation
    if(empty($firstname) || empty($lastname) || empty($birth_day) || empty($birth_month) || empty($birth_year) || empty($gender) || empty($email_or_phone) || empty($password) || empty($confirm_password)){
        $error = "All fields are required!";
    } elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters!";
    } elseif(strlen($password) > 20){
        $error = "Password cannot exceed 20 characters!";
    } elseif($password !== $confirm_password){
        $error = "Password and confirmation do not match!";
    } elseif(filter_var($email_or_phone, FILTER_VALIDATE_EMAIL) === false && !preg_match('/^\+?[0-9]{10,15}$/', $email_or_phone)){
        $error = "Enter a valid email or mobile number!";
    } else {
        // Check if email_or_phone exists
        $stmt = $conn->prepare("SELECT * FROM users WHERE email_or_phone=?");
        $stmt->bind_param("s", $email_or_phone);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0){
            $error = "This email or mobile number is already registered!";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, birthday, gender, email_or_phone, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $firstname, $lastname, $birthday, $gender, $email_or_phone, $password);
            if($stmt->execute()){
                $_SESSION['email_or_phone'] = $email_or_phone;
                header("Location: index.php");
                exit();
            } else {
                $error = "Signup failed! Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Signup Page</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #4facfe, #00f2fe);
    display: flex;
    justify-content: center;
    align-items: center;
   
    margin: 0;
}
.signup-container {
    height: 1200px;
    background: #fff;
   padding: 35px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    width: 400px;
    
}
h2 { text-align: center; margin-bottom: 15px; color: #18x77f2; }
h1 { text-align: center; margin-bottom: 5px; color: #1877f2; }
p{
    text-align: center; margin-bottom: 5px; color: black;
}
input, select {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}
.birthday-container, .gender-container { display: flex; gap: 10px; }
.birthday-container select { flex: 1; }
.gender-container label {
    flex: 1; display: flex; align-items: center; gap: 5px; font-size: 14px;
}
button {
    width: 100%; padding: 14px; margin-top: 12px;
    background: #1877f2; color: #fff; border: none; border-radius: 8px;
    cursor: pointer; font-size: 16px; font-weight: bold;
}
button:hover { background: #145dbf; }
.error { color: red; text-align: center; margin-bottom: 12px; font-weight: bold; }
.google-login { margin-top: 18px; text-align: center; }
.google-login img { width: 200px; cursor: pointer; }
@media screen and (max-width: 450px) { .signup-container { width: 90%; padding: 25px; } }
</style>
</head>
<body>
<div class="signup-container">
    <h1>facebook</h1>
<h2>Create New Account</h2>
<p>It's quick and easy</p>
<?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>
<form action="" method="POST">
    <input type="text" name="firstname" placeholder="First Name" required>
    <input type="text" name="lastname" placeholder="Last Name" required>

    <label>Birthday:</label>
    <div class="birthday-container">
        <select name="birth_day" required>
            <option value="" disabled selected>Day</option>
            <?php for($d=1;$d<=31;$d++){ echo "<option value='$d'>$d</option>"; } ?>
        </select>
        <select name="birth_month" required>
            <option value="" disabled selected>Month</option>
            <?php $months=["01","02","03","04","05","06","07","08","09","10","11","12"]; foreach($months as $m){ echo "<option value='$m'>$m</option>"; } ?>
        </select>
        <select name="birth_year" required>
            <option value="" disabled selected>Year</option>
            <?php for($y=1900;$y<=date("Y");$y++){ echo "<option value='$y'>$y</option>"; } ?>
        </select>
    </div>

    <label>Gender:</label>
    <div class="gender-container">
        <label><input type="radio" name="gender" value="Female" required> Female</label>
        <label><input type="radio" name="gender" value="Male" required> Male</label>
        <label><input type="radio" name="gender" value="Custom" required> Custom</label>
    </div>

    <input type="text" name="email_or_phone" placeholder="Mobile number or Email" required>
    <input type="password" name="password" placeholder="New Password" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>

    <p>People who use our service may have uploaded your contact information to Facebook. Learn more.</p>
    By clicking Sign Up, you agree to our Terms Policy and Cookies Policy. You may receive SMS Notifications from us and can opt out any time.
    <button type="submit" name="signup">Sign Up</button>
</form>

<div class="google-login">
    <a href="google_login.php"><img src="google-button.png" alt="Sign up with Google"></a>
</div>
</div>
</body>
</html>
