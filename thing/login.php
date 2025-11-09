<?php
session_start();


$correct_username = "admin";
$correct_password = "12345";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === $correct_username && $password === $correct_password) {
        $_SESSION["user_id"] = 1;
        header("Location: studemt2.php"); 
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>

    <br>
    <a href="index.php">Back to Students</a>
</body>
</html>
