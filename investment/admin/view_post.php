<?php
include '../inc/db.php';

// Fetch the total number of blog posts
$sqlCount = "SELECT COUNT(*) as count FROM blog_post";
$countResult = mysqli_query($conn, $sqlCount);
$rowCount = mysqli_fetch_assoc($countResult);
$totalRows = $rowCount['count']; // Total number of rows for pagination
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Blog Posts</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Font Awesome -->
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
    }
    .create-post-btn {
      position: absolute;
      top: 10px;
      right: 10px;
    }
  </style>
</head>

<body>
<div class="container mt-5 position-relative">
  
  <!-- Back Button -->
  <button type="button" class="btn btn-secondary mb-4 d-flex align-items-center" onclick="window.location.href='index.php';">
    <i class="bi bi-arrow-left me-2"></i> Back 
  </button>

  <!-- Create Post Button -->
  <button type="button" class="btn btn-success create-post-btn" onclick="window.location.href='create_post.php';">
    <i class="bi bi-plus-circle me-2"></i> Create Post
  </button>
  
  <h2 class="text-center mb-4">Blog Posts</h2>
  <div class="table-responsive">
      <table class="table table-striped table-hover">
          <thead class="table-dark">
              <tr>
                  <th>ID</th>
                  <th>Title</th>
                  <th>Image</th>
                  <th>Content</th>
                  <th>Category</th>
                  <th>Tags</th>
                  <th>Created At</th>
                  <th>Updated At</th>
                  <th>Actions</th>
              </tr>
          </thead>
          <tbody>
              <?php
              $perPage = 7; // Rows per page
              $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
              $startRow = ($currentPage - 1) * $perPage;
              $sqlPaginated = "SELECT * FROM blog_post LIMIT $startRow, $perPage";
              $paginatedResult = mysqli_query($conn, $sqlPaginated);

              if (mysqli_num_rows($paginatedResult) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($paginatedResult)): ?>
                      <tr>
                          <td><?= htmlspecialchars($row['id']) ?></td>
                          <td><?= htmlspecialchars($row['title']) ?></td>
                          <td>
                              <?php if (!empty($row['images'])): ?>
                                  <img src="<?= htmlspecialchars($row['images']) ?>" alt="Blog Image" style="width: 50px; height: 50px; border-radius: 5px;">
                              <?php else: ?>
                                  N/A
                              <?php endif; ?>
                          </td>
                          <td><?= htmlspecialchars($row['content']) ?></td>
                          <td><?= htmlspecialchars($row['category']) ?></td>
                          <td><?= htmlspecialchars($row['tags']) ?></td>
                          <td><?= htmlspecialchars($row['created_at']) ?></td>
                          <td><?= htmlspecialchars($row['updated_at']) ?></td>
                          <td>
                              <a href="edit_post.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm me-1" title="Edit"><i class="fas fa-edit"></i></a>
                              <a href="delete_post.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" title="Delete"><i class="fas fa-trash"></i></a>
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

