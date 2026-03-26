<?php
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$note_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];

// Get file path before deleting
$query = "SELECT file_path FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $note = mysqli_fetch_assoc($result);
    $file_path = 'uploads/' . $note['file_path'];
    
    // Delete file from server
    if (file_exists($file_path)) {
        unlink($file_path);
    }
    
    // Delete from database
    $delete_query = "DELETE FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
    if (mysqli_query($conn, $delete_query)) {
        $_SESSION['success_message'] = "Note deleted successfully!";
    } else {
        $_SESSION['error_message'] = "Failed to delete note!";
    }
} else {
    $_SESSION['error_message'] = "Note not found!";
}

header("Location: mynotes.php");
exit();
?>