<?php





include'../inc/db.php';

// Fetch blog posts
$sql = "SELECT * FROM blog_post ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .card-body {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-4">News-Updates</h1>
        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <?php 
                            $images = json_decode($row['images'], true); 
                            $featuredImage = $images[0] ?? 'default-image.jpg'; // Default if no image
                            ?>
                            <img src="<?php echo htmlspecialchars($featuredImage); ?>" class="card-img-top" alt="Featured Image">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <p class="card-text">
                                    <?php echo htmlspecialchars(substr($row['content'], 0, 100)) . '...'; ?>
                                </p>
                                <a href="viewpost.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Read More</a>
                            </div>
                            <div class="card-footer text-muted">
                                <small>Posted on <?php echo date('M d, Y', strtotime($row['created_at'])); ?></small>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center">No posts found!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>