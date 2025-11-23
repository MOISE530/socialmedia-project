<form action="signup.php" method="POST">
    <input type="text" name="first_name" placeholder="First Name" required>
    <input type="text" name="last_name" placeholder="Last Name" required>

    <label>Birthday:</label>
    <select name="birth_day" required>
        <?php for($d=1;$d<=31;$d++){ echo "<option value='$d'>$d</option>"; } ?>
    </select>
    <select name="birth_month" required>
        <?php 
        $months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
        foreach($months as $index => $month){
            $num = $index + 1;
            echo "<option value='$num'>$month</option>";
        }
        ?>
    </select>
    <select name="birth_year" required>
        <?php for($y=1900;$y<=date("Y");$y++){ echo "<option value='$y'>$y</option>"; } ?>
    </select>

    <label>Gender:</label>
    <input type="radio" name="gender" value="Female" required> Female
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Custom" required> Custom

    <input type="text" name="contact" placeholder="Mobile number or Email" required>
    <input type="password" name="password" placeholder="New Password" required>

    <button type="submit" name="signup">Sign Up</button>
</form>

<!-- Google login button -->
<a href="google_login.php">
    <img src="google-button.png" alt="Sign up with Google">
</a>
