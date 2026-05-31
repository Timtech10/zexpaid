<?php 
include '../inc/db.php';

// Function to create a new blog post
function createPost($title, $content, $category, $tags, $images) {
    global $conn;

    // Convert images array to a comma-separated string
    $imagesString = implode(',', $images);

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO blog_post (title, images, content, category, tags) VALUES (?, ?, ?, ?, ?)");
    
    // Bind parameters
    $stmt->bind_param("sssss", $title, $imagesString, $content, $category, $tags);
    
    // Execute the statement
    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// Function to handle image uploads
function uploadImages($files) {
    $imagePaths = [];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif']; // Allowed file types
    $maxFileSize = 2 * 1024 * 1024; // 2MB limit

    // Define the upload directory
    $uploadDir = __DIR__ . "/uploads/";

    // Create the directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            echo "Failed to create upload directory!";
            return [];
        }
    }

    foreach ($files['tmp_name'] as $key => $tmpName) {
        $imageName = basename($files['name'][$key]);
        $targetFile = $uploadDir . uniqid() . "_" . $imageName; // Add a unique prefix to avoid name conflicts

        // Validate file type and size
        if (in_array($files['type'][$key], $allowedTypes) && $files['size'][$key] <= $maxFileSize) {
            if (move_uploaded_file($tmpName, $targetFile)) {
                $imagePaths[] = $targetFile;
            } else {
                echo "Error uploading file: " . htmlspecialchars($imageName) . "<br>";
            }
        } else {
            echo "Invalid file type or size for: " . htmlspecialchars($imageName) . "<br>";
        }
    }

    return $imagePaths;
}

// Handle form submission
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $category = trim($_POST['category']);
    $tags = trim($_POST['tags']);
    
    // Process uploaded images
    $imagePaths = uploadImages($_FILES['images']);
    
    // Validate required fields
    if (empty($title) || empty($content)) {
        echo "Title and content are required!";
    } elseif (empty($imagePaths)) {
        echo "At least one image is required!";
    } else {
        // Create the post
        if (createPost($title, $content, $category, $tags, $imagePaths)) {
            $success = true;
        } else {
            echo "Error creating post: " . $conn->error;
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Blog Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <!-- Your form and other content here -->
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Success</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    New blog post successfully created!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="location.href='view_post.php'">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Trigger the modal if the post was created successfully
        <?php if ($success): ?>
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
        <?php endif; ?>
    </script>
</body>
</html>
