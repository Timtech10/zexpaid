<?php
// edit_wallet_balance.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../inc/db.php';

// OPTIONAL: Admin protection
// if (!isset($_SESSION['admin_id'])) {
//     header("Location: login.php");
//     exit;
// }

$success = $error = null;

// Handle wallet update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_wallet'])) {

    $userId = (int) $_POST['user_id'];
    $newBalance = (float) $_POST['wallet_balance'];

    if ($newBalance < 0) {
        $error = "Wallet balance cannot be negative.";
    } else {

        $conn->begin_transaction();

        try {
            // Fetch current user info
            $stmt = $conn->prepare("SELECT wallet_balance, full_name FROM users WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if (!$user) {
                throw new Exception("User not found.");
            }

            $oldBalance = $user['wallet_balance'];
            $fullName   = $user['full_name'];

            // Update wallet balance
            $stmt = $conn->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?");
            $stmt->bind_param("di", $newBalance, $userId);
            $stmt->execute();

            // Audit log (silent)
            $details = "Admin updated wallet balance from $oldBalance to $newBalance";
            $stmt = $conn->prepare(
                "INSERT INTO audit_log (user_id, action, details) 
                 VALUES (?, 'wallet_balance_updated', ?)"
            );
            $stmt->bind_param("is", $userId, $details);
            $stmt->execute();

            $conn->commit();
            $success = "Wallet balance updated successfully for $fullName.";

        } catch (Exception $e) {
            $conn->rollback();
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Fetch users (with ID & created_at)
$result = $conn->query("
    SELECT id, full_name, email, wallet_balance, created_at 
    FROM users 
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Wallet Balance</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .header {
            max-width: 1200px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .search-box {
            position: relative;
            flex: 1;
            max-width: 400px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
        }

        .search-box input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .container-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 30px;
        }

        .container-header h2 {
            font-size: 28px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .container-header p {
            margin-top: 8px;
            opacity: 0.9;
            font-size: 14px;
        }

        .alert {
            padding: 16px 20px;
            margin: 20px 30px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .table-wrapper {
            padding: 30px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        thead {
            background: #f8f9fa;
        }

        th {
            padding: 16px;
            text-align: left;
            font-weight: 600;
            color: #495057;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #dee2e6;
        }

        tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid #e9ecef;
        }

        tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        td {
            padding: 16px;
            color: #495057;
            font-size: 14px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 16px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #212529;
        }

        .user-email {
            font-size: 12px;
            color: #6c757d;
        }

        .wallet-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .currency-input {
            position: relative;
            display: inline-block;
        }

        .currency-input::before {
            content: '$';
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            font-weight: 600;
        }

        input[type="number"] {
            width: 140px;
            padding: 10px 12px 10px 28px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .save-btn {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }

        .save-btn:active {
            transform: translateY(0);
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-date {
            background: #e7f3ff;
            color: #0066cc;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.3;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: #495057;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                max-width: 100%;
            }

            .container-header h2 {
                font-size: 22px;
            }

            .table-wrapper {
                padding: 15px;
            }

            th, td {
                padding: 12px 8px;
                font-size: 12px;
            }

            input[type="number"] {
                width: 100px;
            }
        }

        /* Loading animation for save button */
        .save-btn.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .save-btn.loading::after {
            content: '';
            width: 12px;
            height: 12px;
            border: 2px solid #fff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-left: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="header">
    <button class="back-btn" onclick="window.location.href='./index.php';">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </button>
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search by name or email...">
        <i class="fas fa-search"></i>
    </div>
</div>

<div class="container">
    <div class="container-header">
        <h2>
            <i class="fas fa-wallet"></i>
            Wallet Balance Management
        </h2>
        <p>Update user wallet balances and track financial adjustments</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span><?= $success ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= $error ?></span>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table id="usersTable">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Wallet Balance</th>
                    <th>Registered</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        <?= strtoupper(substr($row['full_name'], 0, 1)) ?>
                                    </div>
                                    <div class="user-details">
                                        <span class="user-name"><?= htmlspecialchars($row['full_name']) ?></span>
                                        <span class="user-email"><?= htmlspecialchars($row['email']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <form method="post" class="wallet-form">
                                    <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                                    <div class="currency-input">
                                        <input type="number" step="0.01" name="wallet_balance"
                                               value="<?= number_format($row['wallet_balance'], 2, '.', '') ?>" required>
                                    </div>
                            </td>
                            <td>
                                <span class="badge badge-date">
                                    <i class="far fa-calendar"></i>
                                    <?= date('M j, Y', strtotime($row['created_at'])) ?>
                                </span>
                            </td>
                            <td>
                                    <button type="submit" name="update_wallet" class="save-btn">
                                        <i class="fas fa-save"></i> Save Changes
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fas fa-users-slash"></i>
                                <h3>No Users Found</h3>
                                <p>There are no registered users in the system yet.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTable tbody tr');
        
        rows.forEach(row => {
            const name = row.querySelector('.user-name')?.textContent.toLowerCase() || '';
            const email = row.querySelector('.user-email')?.textContent.toLowerCase() || '';
            
            if (name.includes(searchTerm) || email.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    // Add loading state to save buttons
    document.querySelectorAll('.wallet-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const btn = this.querySelector('.save-btn');
            btn.classList.add('loading');
            btn.innerHTML = '<i class="fas fa-save"></i> Saving...';
        });
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
</script>

</body>
</html>