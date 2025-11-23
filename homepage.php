<?php
session_start();

// If user is not logged in , send them back to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home - Mini Facebook</title>
    <style>
        body{
            background:#f0f2f5;
            font-family: Arial, sans-serif;
        }
        .nav{
            background:#1877F2;
            padding:15px;
            color:white;
            font-size:20px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .nav button{
            background:white;
            border:none;
            padding:8px 15px;
            border-radius:5px;
            cursor:pointer;
            font-weight:bold;
        }
        .nav button:hover{
            background:#e4e6eb;
        }
        .content{
            margin-top:40px;
            text-align:center;
        }
        .content h2{
            color:#1877F2;
        }
        .crud-btn{
            margin-top:20px;
            background:#42b72a;
            padding:12px 20px;
            border:none;
            border-radius:8px;
            color:white;
            font-size:16px;
            cursor:pointer;
            text-decoration:none;
        }
        .crud-btn:hover{
            background:#37a123;
        }
    </style>
</head>
<body>

    <div class="nav">
        <div>Mini Facebook</div>

        <form action="logout.php" method="POST">
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="content">
        <h2>Welcome, <?php echo $username; ?> 👋</h2>
        <p>You have successfully logged in.</p>

        <a href="display.php" class="crud-btn">Go to CRUD System</a>
    </div>

</body>
</html>
