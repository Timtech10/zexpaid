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
    $proofImage = $_FILES['proof']['name'];
    $plan = $_POST['plan']; // Get the selected plan

    // Validation for amount based on the selected plan
    $error = "";
    switch ($plan) {
        case 'basic':
            if ($amount < 200 || $amount > 5000) {
                $error = "For the Basic Plan, the amount must be between $200 and $5,000.";
            }
            $profitPercentage = 0.05; // 5%
            break;
        case 'advanced':
            if ($amount < 5000 || $amount > 30000) {
                $error = "For the Advanced Plan, the amount must be between $5,000 and $30,000.";
            }
            $profitPercentage = 0.075; // 7.5%
            break;
        case 'professional':
            if ($amount < 30000 || $amount > 100000) {
                $error = "For the Professional Plan, the amount must be between $30,000 and $100,000.";
            }
            $profitPercentage = 0.10; // 10%
            break;
        default:
            $error = "Invalid plan selected.";
            break;
    }

    // If there's a validation error, display it and stop processing
    if (!empty($error)) {
        echo "<div style='color: red; font-weight: bold;'>$error</div>";
        exit;
    }

    // Upload proof image
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($proofImage);
    if (!move_uploaded_file($_FILES['proof']['tmp_name'], $targetFile)) {
        echo "<div style='color: red; font-weight: bold;'>Failed to upload proof of deposit.</div>";
        exit;
    }

    // Calculate daily profit
    $dailyProfit = $amount * $profitPercentage;

    // Insert deposit request
    $stmt = $conn->prepare("INSERT INTO transactions (user_id, transaction_type, amount, proof_image, status, plan) VALUES (?, 'deposit', ?, ?, 'pending', ?)");
    $stmt->bind_param("idss", $userId, $amount, $targetFile, $plan);
    $stmt->execute();

    // Notify admin
    $adminId = 1; // Assuming admin has ID 1
    $message = "New deposit request from User ID: $userId";
    $stmt = $conn->prepare("INSERT INTO notifications (admin_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $adminId, $message);
    $stmt->execute();

    // Insert daily profit record
    $stmt = $conn->prepare("INSERT INTO daily_profits (user_id, amount, profit, date) VALUES (?, ?, ?, CURDATE())");
    $stmt->bind_param("idd", $userId, $amount, $dailyProfit);
    $stmt->execute();

    // Send email notification to user
    $email = $_SESSION['email']; // if user's email is stored in session
    //  the user's full name is stored in session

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
        $mail->Subject = 'Deposit Successful';
        $mail->Body = "
            <h1 style='font-family: Arial, sans-serif; color: #4CAF50;'>Deposit Successful</h1>
            <p style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>
                Dear,
            </p>
            <p style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>
                Your deposit of \${$amount} has been successfully submitted. Thank you for your investment!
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
    <title>Deposit Success</title>
</head>
<body>
    <!-- Success Modal -->
    <div class="modal fade show" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Deposit Successful</h5>
                </div>
                <div class="modal-body">
                    Your deposit request has been successfully submitted.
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
