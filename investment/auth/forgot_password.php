<?php
session_start();
include '../inc/db.php';
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if email exists in users table
        $stmt = $conn->prepare("SELECT full_name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            $error = "No account found with that email address.";
            $stmt->close();
        } else {
            $stmt->bind_result($fullname);
            $stmt->fetch();
            $stmt->close();

            // Generate 6-digit OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // Remove any old unused OTPs for this email
            $del = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
            $del->bind_param("s", $email);
            $del->execute();
            $del->close();

            // Save new OTP
            $ins = $conn->prepare("INSERT INTO password_resets (email, otp, expires_at) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $email, $otp, $expires);
            $ins->execute();
            $ins->close();

            // Send OTP via PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'mail.zexpaids.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'support@zexpaids.com';
                $mail->Password   = 'Server2025';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->SMTPDebug  = SMTP::DEBUG_SERVER;
                $mail->Debugoutput = function($str, $level) {
                    file_put_contents('phpmailer_debug.log', $str . PHP_EOL, FILE_APPEND);
                };

                $mail->setFrom('support@zexpaids.com', 'Zexpaids Support');
                $mail->addAddress($email, $fullname);

                $mail->isHTML(true);
                $mail->Subject = 'Your Password Reset OTP - Zexpaids';
                $mail->Body = "
                    <div style='font-family:Arial,sans-serif;max-width:500px;margin:auto;'>
                        <h2 style='color:#0d6efd;'>Password Reset Request</h2>
                        <p>Dear <strong>{$fullname}</strong>,</p>
                        <p>We received a request to reset your password. Use the OTP below:</p>
                        <div style='text-align:center;margin:30px 0;'>
                            <span style='font-size:36px;font-weight:bold;letter-spacing:10px;
                                         color:#0d6efd;border:2px dashed #0d6efd;
                                         padding:12px 24px;border-radius:8px;'>
                                {$otp}
                            </span>
                        </div>
                        <p>This OTP is valid for <strong>10 minutes</strong> only.</p>
                        <p>If you did not request this, please ignore this email.</p>
                        <hr>
                        <p style='font-size:12px;color:#888;'>Zexpaids Support Team</p>
                    </div>
                ";

                $mail->send();

                // Store email in session for next steps
                $_SESSION['reset_email'] = $email;
                $success = "OTP has been sent to <strong>{$email}</strong>. Check your inbox.";

            } catch (Exception $e) {
                error_log("OTP Email Error: " . $mail->ErrorInfo);
                $error = "Failed to send OTP email. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Zexpaids</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow p-4" style="width:100%;max-width:420px;">
        <h4 class="mb-3 text-center">Forgot Password</h4>
        <p class="text-muted text-center small mb-4">
            Enter your registered email and we'll send you an OTP.
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
            <div class="d-grid mt-2">
                <a href="verify_otp.php" class="btn btn-primary">Enter OTP →</a>
            </div>
        <?php else: ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Registered Email Address</label>
                    <input type="email" name="email" class="form-control"
                           placeholder="you@example.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Send OTP</button>
                </div>
            </form>
            <div class="text-center mt-3">
                <a href="user_login.php" class="text-muted small">← Back to Login</a>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>