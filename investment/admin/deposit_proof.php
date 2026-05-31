<?php
include '../inc/db.php'; // adjust path as necessary

$query = "SELECT * FROM transactions WHERE transaction_type = 'deposit' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Deposit Transactions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h3 class="mb-4">Deposit Transactions</h3>
    <div class="row g-4">

      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-4">
          <div class="card shadow-sm">
            <div class="card-header">
              <a href="index.php" class="btn btn-secondary btn-sm">Back</a>
            </div>
            <?php if (!empty($row['proof_image'])): ?>
              <img src="/investment/user/<?= htmlspecialchars($row['proof_image']) ?>" class="card-img-top" alt="Proof Image">
            <?php else: ?>
              <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="No Proof">
            <?php endif; ?>

            <div class="card-body">
              <?php
                $uid = $row['user_id'];
                $userQuery = mysqli_query($conn, "SELECT full_name FROM users WHERE id = '$uid' LIMIT 1");
                $user = mysqli_fetch_assoc($userQuery);
              ?>
              <h5 class="card-title text-primary">
                <?= htmlspecialchars($user['full_name'] ?? 'Unknown User') ?><br>
                <small class="text-muted">User  ID: <?= $row['user_id'] ?></small>
              </h5>

              <p class="card-text"><strong>Amount:</strong> $<?= number_format($row['amount'], 2) ?></p>
              <p class="card-text"><strong>Status:</strong> 
                <span class="badge bg-warning text-dark"><?= htmlspecialchars($row['status']) ?></span>
              </p>
              <p class="card-text"><strong>Plan:</strong> <?= htmlspecialchars($row['plan']) ?></p>
              <p class="card-text"><small class="text-muted">Created: <?= $row['created_at'] ?></small></p>
            </div>
          </div>
        </div>
      <?php endwhile; ?>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
