<?php
session_start();
include 'backend/db.php';

if (isset($_POST['send_otp'])) {
    $login_id = trim($_POST['login_id']);

    // Check if the user exists by email or phone
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email=? OR phone=?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $login_id, $login_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            // Generate 6-digit OTP
            $otp = rand(100000, 999999);
            
            // Save details in session
            $_SESSION['reset_otp'] = $otp;
            $_SESSION['reset_user_id'] = $user['user_id'];
            $_SESSION['reset_user_email'] = $user['email'];
            $_SESSION['reset_otp_expiry'] = time() + 300; // 5 minutes expiry

            // Output a JS alert to show the OTP (for local simulation/testing)
            echo "<script>
                alert('OTP sent successfully! (For testing, OTP: $otp)');
                window.location.href = 'verify_otp.php';
            </script>";
            exit();
        } else {
            echo "<script>alert('No user found with that Email or Phone Number');</script>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-container">

    <h1>Forgot Password</h1>
    <p>Enter your registered Email or Phone Number to receive an OTP</p>

    <form method="POST">

        <input type="text" name="login_id" placeholder="Email or Phone Number" required>

        <button type="submit" name="send_otp">Send OTP</button>

    </form>

    <p class="register-text">
        Remembered your password?
        <a href="login.php">Login Here</a>
    </p>

</div>

</body>
</html>
