<?php
// Start the session
session_start();

// Include the configuration file
include '../inc/db.php'; // Database connection file
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Function to generate a unique referral code
function generateReferralCode($length = 8) {
    return strtoupper(substr(md5(uniqid(rand(), true)), 0, $length));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmpassword = trim($_POST['confirmpassword']);
    $role = trim($_POST['role']);

    // Validation
    if (empty($fullname) || empty($phone) || empty($username) || empty($email) || empty($password) || empty($confirmpassword) || empty($role)) {
        die("All fields are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    if ($password !== $confirmpassword) {
        die("Passwords do not match.");
    }

    // Allow international phone numbers
    if (!preg_match('/^\+?[0-9]{1,15}$/', $phone)) {
        die("Invalid phone number. Must be 1-15 digits and can optionally start with '+'.");
    }

    // Check for existing username or email
    $checkStmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    $checkStmt->bind_result($count);
    $checkStmt->fetch();
    $checkStmt->close();

    if ($count > 0) {
        die("Error: This username or email is already registered.");
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Generate a unique referral code
    $referral_code = generateReferralCode();

    // Check if a referral code is provided
    $referred_by = null;
    if (isset($_GET['ref'])) {
        $referred_by = trim($_GET['ref']);
    }

    // Insert user into the database including the referral code
    $stmt = $conn->prepare("INSERT INTO users (full_name, phone, username, email, password, role, referral_code, referred_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssssssss", $fullname, $phone, $username, $email, $hashedPassword, $role, $referral_code, $referred_by);

        if ($stmt->execute()) {
            $_SESSION['registered_email'] = $email;

            // Send registration success email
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

                // Debugging
                $mail->SMTPDebug = SMTP::DEBUG_SERVER;
                $mail->Debugoutput = function ($str, $level) {
                    file_put_contents('phpmailer_debug.log', $str.PHP_EOL, FILE_APPEND);
                };

                // Recipients
                $mail->setFrom('support@zexpaids.com', 'Zexpaids Support');
                $mail->addAddress($email, $fullname);

                // Email content
                $mail->isHTML(true);
                $mail->Subject = 'Registration Successful';
                $mail->Body = "
                    <h1>Welcome to Our Service!</h1>
                    <p>Dear {$fullname},</p>
                    <p>Your registration was successful. You can now log in to your account.</p>
                    <p>Thank you for joining us!</p>
                ";

                $mail->send();
            } catch (Exception $e) {
                error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
            }

            // Success response based on role
            if ($role === 'user') {
                ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Registration Successful</h5>
                </div>
                <div class="modal-body">
                    Your registration was successful. Click OK to log in.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="okButton">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();

        document.getElementById('okButton').addEventListener('click', () => {
            window.location.href = 'https://zexpaids.com/investment/auth/user_login.php';
        });
    </script>
</body>
</html>
<?php
                exit();
            } else {
                header("Location: admin_login.php");
                exit();
            }
        } else {
            die("Error: Unable to register. Please try again later.");
        }

        $stmt->close();
    } else {
        die("Error: Failed to prepare the SQL statement.");
    }

    $conn->close();
} else {
    header("Location: user_register.php");
    exit();
}
?>
