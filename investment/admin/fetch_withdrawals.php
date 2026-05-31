<?php
// fetch_withdrawals.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../inc/db.php';
require '../PHPMailer-master/src/PHPMailer.php';
require '../PHPMailer-master/src/SMTP.php';
require '../PHPMailer-master/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Handle approval if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve'])) {
    $transactionId = (int)$_POST['transaction_id'];

    $conn->begin_transaction();

    try {
        // Fetch withdrawal details
        $stmt = $conn->prepare("SELECT user_id, amount FROM transactions WHERE id = ? AND status = 'pending' AND transaction_type = 'withdrawal'");
        $stmt->bind_param("i", $transactionId);
        $stmt->execute();
        $transaction = $stmt->get_result()->fetch_assoc();

        if ($transaction) {
            $userId = $transaction['user_id'];
            $amount = $transaction['amount'];

            // Fixed: Update transaction status to 'approved'
            $stmt = $conn->prepare("UPDATE transactions SET status = 'approved' WHERE id = ?");
            $stmt->bind_param("i", $transactionId);
            $stmt->execute();

            // Log the approval
            $details = "Approved withdrawal of $amount";
            $stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, details) VALUES (?, 'withdrawal_approved', ?)");
            $stmt->bind_param("is", $userId, $details);
            $stmt->execute();

            // Commit DB transaction
            $conn->commit();

            // Fetch user email and name
            $stmt = $conn->prepare("SELECT email, full_name FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            $userEmail = $user['email'];
            $userName = $user['full_name'];

            // Send email using PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'mail.zexpaids.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'support@zexpaids.com';
                $mail->Password   = 'Server2025';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('support@zexpaids.com', 'Zexpaids Support');
                $mail->addAddress($userEmail, $userName);

                $mail->isHTML(true);
                $mail->Subject = 'Withdrawal Approved';
                $mail->Body    = "
                    <h2>Hello $userName,</h2>
                    <p>Your withdrawal of <strong>$$amount</strong> has been successfully approved.</p>
                    <p>Transaction ID: <strong>$transactionId</strong></p>
                    <p>If you have any issues, feel free to contact support.</p>
                    <br><small>Best regards,<br>Zexpaids Team</small>
                ";
                $mail->AltBody = "Hello $userName,\nYour withdrawal of $$amount has been approved.\nTransaction ID: $transactionId";

                $mail->send();
            } catch (Exception $e) {
                // Optional: log $mail->ErrorInfo
            }

            $success = "Withdrawal approved successfully! Transaction ID: $transactionId.";
        } else {
            throw new Exception("Transaction not found or already processed.");
        }
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error: " . $e->getMessage();
    }
}

// Pagination
$itemsPerPage = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $itemsPerPage;

$countQuery = $conn->query("SELECT COUNT(*) AS total FROM transactions WHERE transaction_type = 'withdrawal'");
$totalTransactions = $countQuery->fetch_assoc()['total'];
$totalPages = ceil($totalTransactions / $itemsPerPage);

$result = $conn->query("SELECT t.*, u.full_name, u.wallet_balance 
                        FROM transactions t 
                        JOIN users u ON t.user_id = u.id 
                        WHERE t.transaction_type = 'withdrawal' 
                        ORDER BY t.created_at DESC
                        LIMIT $itemsPerPage OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Withdrawal Transactions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h2 { margin-bottom: 20px; color: #333; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #007bff; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .status-approved { color: green; }
        .status-pending { color: orange; }
        .status-rejected { color: red; }
        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }
        .approve-btn { background-color: #28a745; color: white; }
        .approve-btn:hover { background-color: #218838; }
        .approve-btn:disabled { background-color: #6c757d; cursor: not-allowed; }
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }
        .pagination ul {
            list-style: none;
            display: flex;
            gap: 5px;
            padding: 0;
            margin: 0;
        }
        .pagination ul li a {
            display: block;
            padding: 6px 12px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            color: #007bff;
            text-decoration: none;
        }
        .pagination ul li.active a {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .pagination ul li.disabled a {
            color: #6c757d;
            pointer-events: none;
        }
    </style>
</head>
<body>

    <button type="button" onclick="window.location.href='./index.php';" 
        style="padding: 8px 16px; margin-bottom: 15px; background:#6c757d; color:white; border:none; border-radius:4px; cursor:pointer;">
        <i class="fas fa-arrow-left"></i> Back
    </button>

    <div class="container">
        <h2><i class="fas fa-money-bill-wave"></i> Withdrawal Transactions</h2>

        <?php if (isset($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && $result->num_rows > 0) {
                        $counter = ($page - 1) * $itemsPerPage + 1;
                        while ($row = $result->fetch_assoc()) {
                            // Fixed: use 'approved' instead of 'completed'
                            $statusClass = ($row['status'] === 'approved') ? 'status-approved' : 'status-' . $row['status'];
                            $isPending = $row['status'] === 'pending';

                            echo "<tr>
                                    <td>$counter</td>
                                    <td>
                                        <strong>{$row['full_name']}</strong><br>
                                        <small>Wallet Balance: $" . number_format($row['wallet_balance'], 2) . "</small>
                                    </td>
                                    <td>{$row['transaction_type']}</td>
                                    <td>$" . number_format($row['amount'], 2) . "</td>
                                    <td class='$statusClass'>
                                        <i class='fas fa-" . ($isPending ? 'clock' : 'check-circle') . "'></i>
                                        {$row['status']}
                                    </td>
                                    <td>" . date('M j, Y H:i', strtotime($row['created_at'])) . "</td>
                                    <td>
                                        <form method='post' style='margin:0;'>
                                            <input type='hidden' name='transaction_id' value='{$row['id']}'>
                                            <button type='submit' name='approve' class='action-btn approve-btn' " . ($isPending ? '' : 'disabled') . ">
                                                " . ($isPending ? '<i class="fas fa-check"></i> Approve' : '<i class="fas fa-check-circle"></i> Approved') . "
                                            </button>
                                        </form>
                                    </td>
                                </tr>";
                            $counter++;
                        }
                    } else {
                        echo "<tr>
                                <td colspan='7' style='text-align: center; padding: 20px;'>
                                    <i class='fas fa-info-circle' style='color: #007bff;'></i> No withdrawal transactions found.
                                </td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>