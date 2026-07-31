<?php
session_start();
include 'backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// Fetch current user details
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE user_id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (isset($_POST['update_profile'])) {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if email already exists for another user
    $email_stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email=? AND user_id != ?");
    mysqli_stmt_bind_param($email_stmt, "si", $email, $user_id);
    mysqli_stmt_execute($email_stmt);
    $email_check = mysqli_stmt_get_result($email_stmt);
    
    if (mysqli_num_rows($email_check) > 0) {
        $error_msg = "This email is already in use by another account.";
    } else {
        if (!empty($new_password)) {
            if ($new_password !== $confirm_password) {
                $error_msg = "New passwords do not match.";
            } elseif (strlen($new_password) < 6) {
                $error_msg = "Password must be at least 6 characters long.";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = mysqli_prepare($conn, "UPDATE users SET fullname=?, email=?, phone=?, password=? WHERE user_id=?");
                mysqli_stmt_bind_param($update_stmt, "ssssi", $fullname, $email, $phone, $hashed_password, $user_id);
            }
        } else {
            $update_stmt = mysqli_prepare($conn, "UPDATE users SET fullname=?, email=?, phone=? WHERE user_id=?");
            mysqli_stmt_bind_param($update_stmt, "sssi", $fullname, $email, $phone, $user_id);
        }

        if (empty($error_msg) && isset($update_stmt)) {
            if (mysqli_stmt_execute($update_stmt)) {
                $_SESSION['fullname'] = $fullname;
                $success_msg = "Profile updated successfully!";
                
                // Refresh local user data
                $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE user_id = ?");
                mysqli_stmt_bind_param($stmt, "i", $user_id);
                mysqli_stmt_execute($stmt);
                $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                mysqli_stmt_close($stmt);
            } else {
                $error_msg = "Failed to update profile. Please try again.";
            }
            mysqli_stmt_close($update_stmt);
        }
    }
    mysqli_stmt_close($email_stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Vehicle Service Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-page">

<div class="sidebar">
    <h2>Vehicle Service</h2>
    <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="booking.php">📅 Book Service</a></li>
        <li><a href="mybookings.php">📋 My Bookings</a></li>
        <li class="active"><a href="profile.php">👤 My Profile</a></li>
        <li><a href="backend/logout.php">🚪 Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="booking-container" style="margin-top: 20px;">
        <div class="booking-header">
            <h2><i class="fa-solid fa-user-gear"></i> Update My Profile</h2>
            <p>Manage your account settings, contact information, and security password.</p>
        </div>

        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success" style="margin-bottom: 20px;">
                <i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger" style="margin-bottom: 20px;">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="profile.php" class="booking-form">
            <div class="form-grid">
                <div class="form-group">
                    <label for="fullname"><i class="fa-solid fa-user"></i> Full Name</label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone"><i class="fa-solid fa-phone"></i> Phone Number</label>
                    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                </div>

                <div class="form-group full-width">
                    <label for="email"><i class="fa-solid fa-envelope"></i> Email Address</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="new_password"><i class="fa-solid fa-key"></i> New Password (leave blank to keep current)</label>
                    <input type="password" id="new_password" name="new_password" placeholder="••••••">
                </div>

                <div class="form-group">
                    <label for="confirm_password"><i class="fa-solid fa-key"></i> Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••">
                </div>
            </div>

            <button type="submit" name="update_profile" class="btn-primary" style="padding: 12px 30px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                <i class="fa-solid fa-floppy-disk"></i> &nbsp;Save Changes
            </button>
        </form>
    </div>
</div>

</body>
</html>