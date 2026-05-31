<?php
include '../inc/db.php';

// Handle AJAX delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    header('Content-Type: application/json');
    
    $userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    
    if ($userId > 0) {
        mysqli_begin_transaction($conn);
        
        try {
            $deleteAuditLog = "DELETE FROM audit_log WHERE user_id = $userId";
            mysqli_query($conn, $deleteAuditLog);
            
            $deleteSql = "DELETE FROM users WHERE id = $userId";
            
            if (mysqli_query($conn, $deleteSql)) {
                mysqli_commit($conn);
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'User and related records deleted successfully!'
                ]);
            } else {
                throw new Exception(mysqli_error($conn));
            }
        } catch (Exception $e) {
            mysqli_rollback($conn);
            
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to delete user: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid user ID'
        ]);
    }
    
    mysqli_close($conn);
    exit();
}

// Fetch total count for pagination
$sqlCount = "SELECT COUNT(*) as count FROM users";
$countResult = mysqli_query($conn, $sqlCount);
$rowCount = mysqli_fetch_assoc($countResult);
$totalRows = $rowCount['count'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>User Profiles</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet">
  <style>
    table {
      font-size: 14px;
    }
    img {
      transition: transform 0.3s;
    }
    img:hover {
      transform: scale(1.2);
    }
    .pagination {
      justify-content: center;
    }
    .table-responsive {
      overflow-x: auto;
      max-width: 100%;
    }
    .wallet-balance {
      font-weight: 600;
      color: #198754;
    }
  </style>
</head>

<body>
<div class="container mt-5">
  
  <button type="button" class="btn btn-secondary mb-4 d-flex align-items-center" onclick="window.location.href='index.php';">
    <i class="bi bi-arrow-left me-2"></i> Back 
  </button>
  
  <h2 class="text-center mb-4">Registered Users</h2>
  <div class="table-responsive">
      <table class="table table-striped table-hover">
          <thead class="table-dark">
              <tr>
                  <th>ID</th>
                  <th>Full Name</th>
                  <th>Phone No</th>
                  <th>Username</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Wallet Balance</th>
                  <th>Created At</th>
                  <th>Actions</th>
              </tr>
          </thead>
          <tbody>
              <?php
              $perPage = 7;
              $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
              $startRow = ($currentPage - 1) * $perPage;
              $sqlPaginated = "SELECT id, full_name, phone, username, email, role, wallet_balance, created_at FROM users LIMIT $startRow, $perPage";
              $paginatedResult = mysqli_query($conn, $sqlPaginated);

              if (mysqli_num_rows($paginatedResult) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($paginatedResult)): ?>
                      <tr id="user-row-<?= $row['id'] ?>">
                          <td class="user_id"><?= htmlspecialchars($row['id']) ?></td>
                          <td><?= htmlspecialchars($row['full_name']) ?></td>
                          <td><?= htmlspecialchars($row['phone']) ?></td>
                          <td><?= htmlspecialchars($row['username']) ?></td>
                          <td><?= htmlspecialchars($row['email']) ?></td>
                          <td><?= htmlspecialchars($row['role']) ?></td>
                          <td class="wallet-balance">
                              $<?= number_format((float)$row['wallet_balance'], 2) ?>
                          </td>
                          <td><?= htmlspecialchars($row['created_at']) ?></td>
                          
                          <td>
                              <a href="viewprofile.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm me-1" title="View"><i class="fas fa-eye"></i></a>
                              <a href="edituser.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1" title="Edit"><i class="fas fa-edit"></i></a>
                              <button type="button" class="btn btn-danger btn-sm deleteUser" data-user-id="<?= $row['id'] ?>" 
                                      style="padding: 4px 6px; font-size: 0.85rem; width: 90px; text-align: center; display: flex; align-items: center; justify-content: center; gap: 4px;">
                                  <i class="fas fa-trash-alt"></i> Delete
                              </button>
                              <button type="button" class="btn btn-success btn-sm fundUser mt-1"
                                      data-user-id="<?= $row['id'] ?>"
                                      style="padding: 4px 6px; font-size: 0.85rem; width: 90px; text-align: center; display: flex; align-items: center; justify-content: center; gap: 4px;">
                                  <i class="fas fa-dollar-sign"></i> Fund
                              </button>
                          </td>
                      </tr>
                  <?php endwhile; ?>
              <?php else: ?>
                  <tr><td colspan="9" class="text-center">No records found</td></tr>
              <?php endif; ?>
          </tbody>
      </table>
  </div>

  <!-- Pagination -->
  <nav>
      <ul class="pagination">
          <?php for ($i = 1; $i <= ceil($totalRows / $perPage); $i++): ?>
              <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                  <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
              </li>
          <?php endfor; ?>
      </ul>
  </nav>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <script>
        $(document).on('click', '.deleteUser', function (e) {
            e.preventDefault();
            
            if (confirm('Are you sure you want to delete this user?')) {
                const userId = $(this).data('user-id');
                const row = $('#user-row-' + userId);
    
                $.ajax({
                    url: window.location.href,
                    type: 'POST',
                    data: {
                        action: 'delete_user',
                        user_id: userId
                    },
                    dataType: 'json',
                    beforeSend: function() {
                        row.css('opacity', '0.5');
                    },
                    success: function (res) {
                        if (res.status === 'success') {
                            alert(res.message);
                            row.fadeOut(300, function() {
                                $(this).remove();
                                if ($('tbody tr').length === 0) {
                                    $('tbody').html('<tr><td colspan="9" class="text-center">No records found</td></tr>');
                                }
                            });
                        } else {
                            alert(res.message);
                            row.css('opacity', '1');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                        console.error('Response:', xhr.responseText);
                        alert('An error occurred while deleting the user. Check console for details.');
                        row.css('opacity', '1');
                    }
                });
            }
        });
    </script>
    
    <script>
    $(document).on('click', '.fundUser', function (e) {
        e.preventDefault();
        
        const userId = $(this).data('user-id');
        const amount = prompt("Enter amount to fund this user:");
    
        if (amount !== null && amount.trim() !== "" && !isNaN(amount) && parseFloat(amount) > 0) {
            $.ajax({
                url: 'funduser.php',
                type: 'POST',
                data: {
                    action: 'fund_user',
                    user_id: userId,
                    amount: amount
                },
                dataType: 'json',
                success: function (res) {
                    if (res.status === 'success') {
                        alert(res.message);
                        // Reload page to reflect updated wallet balance
                        location.reload();
                    } else {
                        alert(res.message);
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                    console.error('Response:', xhr.responseText);
                    alert('An error occurred while funding the user. Check console for details.');
                }
            });
        } else if (amount !== null) {
            alert('Please enter a valid positive number.');
        }
    });
    </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
</body>

</html>
<?php
mysqli_close($conn);
?>