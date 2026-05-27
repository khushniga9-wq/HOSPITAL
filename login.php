<?php
session_start();
include("config.php");

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['admin'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid Password";
        }
    } else {
        $error = "Invalid Username";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Hospital Management</title>
    <!-- CSS File Link -->
    <link rel="stylesheet" href="assets/pages/js/css/style.css">
</head>
<body>
    <div class="login-box">
        <h2>ADMIN LOGIN</h2>
        <?php if(isset($error)) { echo '<div class="error-msg">'.$error.'</div>'; } ?>
        <form method="POST">
            <div class="input-box">
                <input type="text" name="username" required autocomplete="off">
                <label>Username</label>
            </div>
            <div class="input-box">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            <button type="submit" name="login">LOGIN NOW</button>
        </form>
        <p class="note">Hospital Management System © 2024</p>
    </div>
</body>
</html>
