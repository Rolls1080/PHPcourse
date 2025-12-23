<!DOCTYPE html>
<html>
<body>
    <form action="task20.php" method="post">
        <label>Username:</label><br>
        <input type="text" name="username"><br>
        <input type="submit" name="login" value="Login">
    </form>

    <?php
    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        if (empty($username)) {
            echo "Username is missing.";
        } else {
            echo "Hello {$username}";
        }
    }
    ?>
</body>
</html>