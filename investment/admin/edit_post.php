<?php
include '../inc/db.php';

// Check if ID is set in the URL
if (isset($_GET['id'])) {
    $postId = intval($_GET['id']);
    
    // Fetch the specific blog post
    $sql = "SELECT * FROM blog_post WHERE id = $postId";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $post = $result->fetch_assoc();
        
        // Decode images to an array, handle cases where it's not a valid JSON
        $images = json_decode($post['images'], true);
        if (!is_array($images)) {
            $images = []; // Set to an empty array if decoding fails
        }
    } else {
        echo "Post not found!";
        exit;
    }
} else {
    echo "No post ID provided!";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $tags = $_POST['tags'];
    
    // Handle image uploads
    $uploadedImages = [];
    if (isset($_FILES['images'])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                $fileName = basename($_FILES['images']['name'][$key]);
                $targetPath = "uploads/" . $fileName; // Ensure this directory exists and is writable
                move_uploaded_file($tmpName, $targetPath);
                $uploadedImages[] = $targetPath;
            }
        }
    }

    // Combine old images with new uploads
    $allImages = array_merge($images, $uploadedImages);
    $imagesJson = json_encode($allImages);

    // Update the blog post
    $updateSql = "UPDATE blog_post SET title = ?, content = ?, images = ?, category = ?, tags = ? WHERE id = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("sssssi", $title, $content, $imagesJson, $category, $tags, $postId);
    
    if ($stmt->execute()) {
        header("Location: view_post.php"); // Redirect after successful update
        exit;
    } else {
        echo "Error updating post: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1>Edit Blog Post</h1>
        <form action="" method="POST" enctype="multipart/form-data" novalidate>
            <!-- Image Upload Section -->
            <div class="mb-3">
                <label class="form-label">Featured Images</label>
                <div id ="imageInputsContainer">
                    <?php if (!empty($images)): ?>
                        <?php foreach ($images as $image): ?>
                            <div class="image-input-wrapper position-relative mb-2">
                                <input type="file" name="images[]" accept="image/*" class="form-control" />
                                <img src="<?php echo htmlspecialchars($image); ?>" alt="Current Image" class="img-thumbnail mt-2" style="max-width: 100px;">
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="image-input-wrapper position-relative">
                            <input type="file" name="images[]" accept="image/*" class="form-control" />
                        </div>
                    <?php endif; ?>
                </div>
                <button type="button" id="addImageBtn" class="btn btn-outline-primary btn-sm mt-2">Add Image</button>
            </div>

            <!-- Post Title -->
            <div class="mb-3">
                <label for="postTitle" class="form-label">Post Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="postTitle" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" placeholder="Enter post title" required />
                <div class="invalid-feedback">
                    Please enter a post title.
                </div>
            </div>

            <!-- Content -->
            <div class="mb-3">
                <label for="postContent" class="form-label">Content <span class="text-danger">*</span></label>
                <textarea class="form-control" id="postContent" name="content" placeholder="Write your post content here..." required><?php echo htmlspecialchars($post['content']); ?></textarea>
                <div class="invalid-feedback">
                    Please enter the post content.
                </div>
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label for="postCategory" class="form-label">Category</label>
                <select class="form-select" id="postCategory" name="category">
                    <option value="" selected>Select Category</option>
                    <option value="technology" <?php echo ($post['category'] == 'technology') ? 'selected' : ''; ?>>Technology</option>
                    <option value="lifestyle" <?php echo ($post['category'] == 'lifestyle') ? 'selected' : ''; ?>>Lifestyle</option>
                    <option value="education" <?php echo ($post['category'] == 'education') ? 'selected' : ''; ?>>Education</option>
                    <option value="health" <?php echo ($post['category'] == 'health') ? 'selected' : ''; ?>>Health</option>
                    <option value="business" <?php echo ($post['category'] == 'business') ? 'selected' : ''; ?>>Business</option>
                    <option value="waecruns" <?php echo ($post['category'] == 'waecruns') ? 'selected' : ''; ?>>Waec Runs</option>
                    <option value="necoruns" <?php echo ($post['category'] == 'necoruns') ? 'selected' : ''; ?>>Neco Runs</option>
                </select>
            </div>

            <!-- Tags -->
            <div class="mb-3">
                <label for="postTags" class="form-label">Tags (comma separated)</label>
                <input type="text" class="form-control" id="postTags" name="tags" value="<?php echo htmlspecialchars($post['tags']); ?>" placeholder="e.g. Description, ..." />
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Update Post</button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('addImageBtn').addEventListener('click', function() {
            const container = document.getElementById('imageInputsContainer');
            const newInput = document.createElement('div');
            newInput.className = 'image-input-wrapper position-relative mb-2';
            newInput.innerHTML = '<input type="file" name="images[]" accept="image/*" class="form-control" />';
            container.appendChild(newInput);
        });
    </script>
</body>
</html>


<?php
$conn->close();
?>
