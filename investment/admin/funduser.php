<?php
include '../inc/db.php';
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'fund_user') {
    $userId = (int) $_POST['user_id'];
    $amount = (float) $_POST['amount'];

    if ($userId <= 0 || $amount <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid amount or user ID.']);
        exit;
    }

    // Step 1: Fetch user info
    $query = "SELECT email, full_name, wallet_balance FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result->num_rows) {
        echo json_encode(['status' => 'error', 'message' => 'User not found.']);
        exit;
    }

    $user = $result->fetch_assoc();
    $newBalance = $user['wallet_balance'] + $amount;

    // Step 2: Update wallet balance
    $update = $conn->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?");
    $update->bind_param('di', $newBalance, $userId);

    if ($update->execute()) {

        // Step 3: Insert into audit_log
        $details = "Admin funded user with $$amount";
        $log = $conn->prepare("INSERT INTO audit_log (user_id, action, details) VALUES (?, 'admin_fund', ?)");
        $log->bind_param("is", $userId, $details);
        $log->execute();
        $log->close();

        // Step 4: Send email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'mail.zexpaids.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'support@zexpaids.com';
            $mail->Password = 'Server2025';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('support@zexpaids.com', 'Zexpaids Support');
            $mail->addAddress($user['email'], $user['full_name']);

            $mail->isHTML(true);
            $mail->Subject = 'Wallet Funded Successfully';
            $mail->Body = "
                <h2>Hello {$user['full_name']},</h2>
                <p>Your wallet has been successfully credited with <strong>$$amount</strong> by the admin.</p>
                <p>Your new wallet balance is: <strong>$" . number_format($newBalance, 2) . "</strong>.</p>
                <p>If you have any questions, feel free to reach out to our support team.</p>
                <br><small>Regards,<br>Zexpaids Team</small>
            ";
            $mail->AltBody = "Hello {$user['full_name']},\n\nYour wallet has been credited with $$amount by the admin.\nNew Balance: $" . number_format($newBalance, 2);

            $mail->send();
        } catch (Exception $e) {
            // Optional: log error or notify admin
        }

        echo json_encode(['status' => 'success', 'message' => 'User funded, email sent, and action logged.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update balance.']);
    }

    $stmt->close();
    $update->close();
    $conn->close();
}
?>
