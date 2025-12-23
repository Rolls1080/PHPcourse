<!DOCTYPE html>
<html>
<body>
    <form action="task25.php" method="post">
        <label>Username:</label><br>
        <input type="text" name="username"><br>
        <label>Email:</label><br>
        <input type="email" name="email"><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        
        if (empty($username)) {
            echo "Username is required.<br>";
        } else {
            echo "Username: {$username}<br>";
        }
        
        if ($email === false) {
            echo "Invalid email format.<br>";
        } else {
            echo "Email: {$email}<br>";
        }
    }
    ?>
</body>
</html>