<?php
session_start();
include 'backend/db.php';

// Redirect if not verified
if (!isset($_SESSION['reset_verified']) || $_SESSION['reset_verified'] !== true || !isset($_SESSION['reset_user_id'])) {
    header("Location: forgot_password.php");
    exit();
}

if (isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        echo "<script>alert('Passwords do not match. Please try again.');</script>";
    } else {
        $user_id = (int)$_SESSION['reset_user_id'];
        
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update in the database
        $stmt = mysqli_prepare($conn, "UPDATE users SET password=? WHERE user_id=?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);
            if (mysqli_stmt_execute($stmt)) {
                // Clean up session
                unset($_SESSION['reset_otp']);
                unset($_SESSION['reset_user_id']);
                unset($_SESSION['reset_user_email']);
                unset($_SESSION['reset_otp_expiry']);
                unset($_SESSION['reset_verified']);

                echo "<script>
                    alert('Password reset successful! You can now log in with your new password.');
                    window.location.href = 'login.php';
                </script>";
                exit();
            } else {
                echo "<script>alert('Error updating password. Please try again later.');</script>";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-container">

    <h1>New Password</h1>
    <p>Please enter your new password below</p>

    <form method="POST">

        <input type="password" name="new_password" placeholder="New Password" required minlength="4">

        <input type="password" name="confirm_password" placeholder="Confirm New Password" required minlength="4">

        <button type="submit" name="reset_password">Reset Password</button>

    </form>

</div>

</body>
</html>
