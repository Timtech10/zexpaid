<?php
include '../inc/db.php';

// Check if ID is set in the URL
if (isset($_GET['id'])) {
    $postId = intval($_GET['id']);
    
    // Fetch the specific blog post to confirm it exists
    $sql = "SELECT * FROM blog_post WHERE id = $postId";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $post = $result->fetch_assoc();
    } else {
        echo "Post not found!";
        exit;
    }
} else {
    echo "No post ID provided!";
    exit;
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete the blog post
    $deleteSql = "DELETE FROM blog_post WHERE id = ?";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bind_param("i", $postId);
    
    if ($stmt->execute()) {
        header("Location: view_post.php"); // Redirect after successful deletion
        exit;
    } else {
        echo "Error deleting post: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1>Delete Blog Post</h1>
        <p>Are you sure you want to delete the post titled "<strong><?php echo htmlspecialchars($post['title']); ?></strong>"?</p>
        
        <form action="" method="POST">
            <div class="d-grid">
                <button type="submit" class="btn btn-danger btn-lg">Delete Post</button>
                <a href="view_post.php" class="btn btn-secondary btn-lg">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>
