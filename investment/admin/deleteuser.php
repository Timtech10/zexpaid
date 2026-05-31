<?php
include './config.php'; // Include the database configuration file

// Handle delete request via AJAX
if (isset($_POST['action']) && $_POST['action'] === 'delete_user' && isset($_POST['user_id'])) {
    $userId = intval($_POST['user_id']);

    // Fetch the user's current profile picture to delete it from the server
    $fetchSql = "SELECT img_path FROM userprofile WHERE id = ?";
    $fetchStmt = $conn->prepare($fetchSql);
    $fetchStmt->bind_param("i", $userId);
    $fetchStmt->execute();
    $fetchResult = $fetchStmt->get_result();

    if ($fetchResult->num_rows > 0) {
        $userData = $fetchResult->fetch_assoc();
        if (file_exists($userData['img_path'])) {
            unlink($userData['img_path']); // Delete the image file
        }
    }

    // Delete the user from the database
    $deleteSql = "DELETE FROM userprofile WHERE id = ?";
    $deleteStmt = $conn->prepare($deleteSql);
    $deleteStmt->bind_param("i", $userId);

    if ($deleteStmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'User deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete user']);
    }
    $deleteStmt->close();
    $fetchStmt->close();
    $conn->close();
    exit();
}
?>