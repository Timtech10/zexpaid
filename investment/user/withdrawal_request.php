<?php
session_start();
include '../inc/db.php'; // Database connection
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id']; // Get user ID from session
    $amount = $_POST['amount'];
    $plan = $_POST['plan']; // Get the selected plan

    // Fetch user's current balance
    $stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($currentBalance);
    $stmt->fetch();
    $stmt->close();

    // Validate withdrawal amount
    if ($amount <= 0) {
        echo "<div style='color: red; font-weight: bold;'>Invalid withdrawal amount.</div>";
        exit;
    }

    if ($amount > $currentBalance) {
        echo "<div style='color: red; font-weight: bold;'>Insufficient balance. Your current balance is $$currentBalance.</div>";
        exit;
    }

    // Update user's balance
    $newBalance = $currentBalance - $amount;
    $stmt = $conn->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?");
    $stmt->bind_param("di", $newBalance, $userId);
    if (!$stmt->execute()) {
        echo "<div style='color: red; font-weight: bold;'>Failed to process your withdrawal request. Please try again.</div>";
        exit;
    }

    // Insert withdrawal request
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, transaction_type, amount, status, plan) VALUES (?, 'withdrawal', ?, 'pending', ?)");
    $stmt->bind_param("ids", $userId, $amount, $plan);
    if (!$stmt->execute()) {
        echo "<div style='color: red; font-weight: bold;'>Failed to record your withdrawal request. Please try again.</div>";
        exit;
    }

    // Notify admin
    $adminId = 1; // Assuming admin has ID 1
    $message = "New withdrawal request from User ID: $userId for $$amount.";
    $stmt = $conn->prepare("INSERT INTO notifications (admin_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $adminId, $message);
    $stmt->execute();

    // Send email notification to user
    $email = $_SESSION['email']; // if user's email is stored in session
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'mail.zexpaids.com';  
        $mail->SMTPAuth = true;
        $mail->Username = 'support@zexpaids.com'; 
        $mail->Password = 'Server2025'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('support@zexpaids.com', 'Zexpaids Support');
        $mail->addAddress($email);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Withdrawal Request Submitted';
        $mail->Body = "
            <h1 style='font-family: Arial, sans-serif; color: #4CAF50;'>Withdrawal Request Submitted</h1>
            <p style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>
                Dear,
            </p>
            <p style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>
                Your withdrawal request of \${$amount} has been successfully submitted. Please wait for admin approval.
            </p>
            <p style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>
                If you have any questions, feel free to contact our support team.
            </p>
            <p style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>Warm regards,</p>
            <p style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>The Zexpaids Team</p>
        ";

        $mail->send();
    } catch (Exception $e) {
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }

    // Display success modal
    echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />
    <title>Withdrawal Success</title>
</head>
<body>
    <!-- Success Modal -->
    <div class="modal fade show" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Withdrawal Request Submitted</h5>
                </div>
                <div class="modal-body">
                    Your withdrawal request has been successfully submitted. Please wait for admin approval.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="redirectToDashboard()">OK</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function redirectToDashboard() {
            window.location.href = './index.php';
        }
    </script>
</body>
</html>
HTML;
}
?>
