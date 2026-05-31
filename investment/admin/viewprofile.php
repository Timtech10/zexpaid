<?php
include '../inc/db.php';

// Fetch data from the Userprofile table
$sql = "SELECT * FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>User Profiles</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card {
      margin-bottom: 20px;
    }
    .card img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
    }
    .container {
      margin-top: 50px;
    }
  </style>
</head>

<body>
<div class="container">
  <button type="button" class="btn btn-secondary mb-4" onclick="window.location.href='fetch_user.php';">
    <i class="bi bi-arrow-left me-2"></i> Back 
  </button>
  
  <h2 class="text-center mb-4">Registered Users</h2>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="row">
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-4">
          <div class="card text-center">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['full_name']) ?></h5>
              <p class="card-text">
                <strong>Email:</strong> <?= htmlspecialchars($row['phone']) ?><br>
                <strong>Gender:</strong> <?= htmlspecialchars($row['username']) ?><br>
                <strong>Phone:</strong> <?= htmlspecialchars($row['email']) ?><br>
                <strong>Address:</strong> <?= htmlspecialchars($row['role']) ?>
              </p>
              
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-warning text-center">No records found</div>
  <?php endif; ?>
</div>

<!-- Jquery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Font Awesome -->
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
</body>

</html>

<?php
// Close the database connection
mysqli_close($conn);
?>