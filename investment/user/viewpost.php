<?php
include '../inc/db.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $postId = intval($_GET['id']);

    // Fetch the blog post details
    $sql = "SELECT * FROM blog_post WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $postId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the post exists
    if ($result->num_rows > 0) {
        $post = $result->fetch_assoc();
    } else {
        echo "<p class='text-center text-danger'>Post not found!</p>";
        exit;
    }
} else {
    echo "<p class='text-center text-danger'>Invalid post ID!</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    </head>
    <style>
        .post-image {
            max-height: 300px;
            object-fit: cover;
            width: 100%;
        }
        .carousel-inner img {
            max-height: 400px;
            object-fit: cover;
        }
        .content {
            white-space: pre-wrap; /* Preserve line breaks */
        }
    </style>
</head>
<body>
    <div class="container py-5">
    <button type="button" class="btn btn-secondary mb-4 d-flex align-items-center" onclick="window.location.href='index.php';">
    <i class="bi bi-arrow-left me-2"></i> Back
  </button>
        <div class="card">
            <div id="postCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    $images = json_decode($post['images'], true);
                    if (!empty($images)) {
                        foreach ($images as $index => $image) {
                            echo '<div class="carousel-item ' . ($index === 0 ? 'active' : '') . '">';
                            echo '<img src="' . htmlspecialchars($image) . '" class="d-block w-100 post-image" alt="Post Image">';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="carousel-item active">';
                        echo '<img src="default-image.jpg" class="d-block w-100 post-image" alt="Default Image">';
                        echo '</div>';
                    }
                    ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#postCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#postCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <div class="card-body">
                <h1 class="card-title text-center mb-3"><?php echo htmlspecialchars($post['title']); ?></h1>
                <p class="text-muted text-center mb-4">
                    Posted on <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                </p>
                <div class="content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
