<?php
session_start();
include 'backend/db.php'; 

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Check admin table first
    $admin_stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
    if ($admin_stmt) {
        mysqli_stmt_bind_param($admin_stmt, "s", $email);
        mysqli_stmt_execute($admin_stmt);
        $admin_result = mysqli_stmt_get_result($admin_stmt);
        if ($admin_row = mysqli_fetch_assoc($admin_result)) {
            if ($password === $admin_row['password'] || password_verify($password, $admin_row['password'])) {
                $_SESSION['admin_id'] = $admin_row['admin_id'];
                $_SESSION['admin_username'] = $admin_row['username'];
                header("Location: backend/admin_dashboard.php");
                exit();
            }
        }
        mysqli_stmt_close($admin_stmt);
    }

    // 2. Check users table
    $user_stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? OR phone = ?");
    if ($user_stmt) {
        mysqli_stmt_bind_param($user_stmt, "ss", $email, $email);
        mysqli_stmt_execute($user_stmt);
        $user_result = mysqli_stmt_get_result($user_stmt);
        if ($user_row = mysqli_fetch_assoc($user_result)) {
            if (password_verify($password, $user_row['password'])) {
                $_SESSION['user_id'] = $user_row['user_id'];
                $_SESSION['fullname'] = $user_row['fullname'];
                header("Location: dashboard.php");
                exit();
            }
        }
        mysqli_stmt_close($user_stmt);
    }

    echo "<script>alert('Invalid Email/Username or Password');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Unified Login - Vehicle Service Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-container">
    <h1>Login</h1>
    <p>Enter your credentials to access your account</p>

    <form method="POST">
        <input type="text" name="email" placeholder="Email or Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <p class="register-text">
        Don't have an account? <a href="register.php">Register Here</a>
    </p>
</div>

</body>
</html>