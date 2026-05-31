<?php
session_start();
include '../inc/db.php';

// Guard: must have started from forgot_password
if (empty($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$error = '';
$email = $_SESSION['reset_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $otp = trim($_POST['otp']);

    if (!preg_match('/^\d{6}$/', $otp)) {
        $error = "OTP must be exactly 6 digits.";
    } else {
        $stmt = $conn->prepare("
            SELECT id FROM password_resets
            WHERE email = ? AND otp = ? AND expires_at > NOW() AND used = 0
        ");
        $stmt->bind_param("ss", $email, $otp);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->close();
            // OTP is valid — allow password reset
            $_SESSION['otp_verified'] = true;
            header("Location: reset_password.php");
            exit();
        } else {
            $stmt->close();
            $error = "Invalid or expired OTP. Please try again or <a href='forgot_password.php'>request a new one</a>.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - Zexpaids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .otp-input {
            letter-spacing: 8px;
            font-size: 24px;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width:100%;max-width:420px;">
        <h4 class="mb-2 text-center">Enter OTP</h4>
        <p class="text-muted text-center small mb-4">
            A 6-digit OTP was sent to <strong><?= htmlspecialchars($email) ?></strong>
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">6-Digit OTP</label>
                <input type="text" name="otp" class="form-control otp-input"
                       maxlength="6" pattern="\d{6}" placeholder="_ _ _ _ _ _"
                       autocomplete="one-time-code" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Verify OTP</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <a href="forgot_password.php" class="text-muted small">Didn't receive it? Request a new OTP</a>
        </div>
    </div>
</div>
</body>
</html>