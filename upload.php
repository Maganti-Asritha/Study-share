<?php
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please login to upload notes!";
    header("Location: login.php");
    exit();
}

$allowed_types = ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'doc', 'docx'];
$upload_dir = 'uploads/';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $user_id = $_SESSION['user_id'];
    
    $file = $_FILES['file'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    if (in_array($file_ext, $allowed_types)) {
        if ($file_size <= 16777216) { // 16MB
            $new_file_name = uniqid() . '_' . basename($file_name);
            $file_path = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $file_path)) {
                $query = "INSERT INTO notes (title, subject, description, file_path, file_name, user_id) 
                         VALUES ('$title', '$subject', '$description', '$new_file_name', '$file_name', '$user_id')";
                
                if (mysqli_query($conn, $query)) {
                    $_SESSION['success_message'] = "Notes uploaded successfully!";
                    header("Location: browse.php");
                    exit();
                } else {
                    $_SESSION['error_message'] = "Failed to save to database!";
                }
            } else {
                $_SESSION['error_message'] = "Failed to upload file!";
            }
        } else {
            $_SESSION['error_message'] = "File too large! Maximum size is 16MB.";
        }
    } else {
        $_SESSION['error_message'] = "Invalid file type! Allowed: PDF, images, DOC";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Notes - StudyShare</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <a href="index.php">📚 StudyShare</a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="upload.php">Upload Notes</a></li>
                <li><a href="browse.php">Browse Notes</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="mynotes.php">My Notes</a></li>
                    <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Signup</a></li>
                <?php endif; ?>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <?php if(isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php 
                echo htmlspecialchars($_SESSION['error_message']);
                unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <h2>Upload Your Notes</h2>
            <form action="upload.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="file">File * (PDF, Images, DOC)</label>
                    <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Upload Notes</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 StudyShare. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>