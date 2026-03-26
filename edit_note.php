<?php
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please login to edit notes!";
    header("Location: login.php");
    exit();
}

$note_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user_id = $_SESSION['user_id'];

// Get note details
$query = "SELECT * FROM notes WHERE id = '$note_id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error_message'] = "Note not found!";
    header("Location: mynotes.php");
    exit();
}

$note = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $update_query = "UPDATE notes SET title='$title', subject='$subject', description='$description' 
                     WHERE id='$note_id' AND user_id='$user_id'";
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['success_message'] = "Note updated successfully!";
        header("Location: mynotes.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Failed to update note!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Note - StudyShare</title>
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
                <li><a href="mynotes.php">My Notes</a></li>
                <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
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
            <h2>Edit Note</h2>
            <form action="edit_note.php?id=<?php echo $note_id; ?>" method="POST">
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($note['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($note['subject']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($note['description']); ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Update Note</button>
                <a href="mynotes.php" class="btn btn-secondary">Cancel</a>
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