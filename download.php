<?php
include 'config/database.php';

if (!isset($_GET['file'])) {
    header("Location: browse.php");
    exit();
}

$file = mysqli_real_escape_string($conn, $_GET['file']);
$file_path = 'uploads/' . $file;

if (file_exists($file_path)) {
    // Get original filename from database
    $query = "SELECT file_name FROM notes WHERE file_path = '$file'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $note = mysqli_fetch_assoc($result);
        $original_name = $note['file_name'];
        
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $original_name . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit();
    }
}

header("Location: browse.php");
exit();
?>