<?php
include '../inc/db.php';

// Check if the `id` parameter is set in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('User ID is required.');
}

$id = intval($_GET['id']); // Sanitize the ID

// Fetch user details for the given ID
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('No user found with the provided ID.');
}

$user = $result->fetch_assoc(); // Fetch user data

$updateSuccess = false;

// Update user data if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Update query
    $updateSql = "UPDATE users SET full_name = ?, phone = ?, username = ?, email = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ssssi", $full_name, $phone, $username, $email, $id);

    if ($updateStmt->execute()) {
        $updateSuccess = true; // Flag to indicate a successful update
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Edit User</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <button type="button" class="btn btn-secondary mb-4" onclick="window.location.href='fetch_user.php';">
        <i class="bi bi-arrow-left"></i> Back
    </button>
    <h2 class="text-center">Edit User</h2>
    <form method="POST">
        <div class="mb-3">
            <label for="full_name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="full_name" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="successModalLabel">Success</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        User information has been updated successfully.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="redirectButton">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  <?php if ($updateSuccess): ?>
    // Show the modal on success
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();

    // Redirect to fetch_user.php after modal is closed
    document.getElementById('redirectButton').addEventListener('click', () => {
      window.location.href = 'fetch_user.php';
    });
  <?php endif; ?>
</script>
</body>

</html>
