<?php
include 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Please login to view your notes!";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM notes WHERE user_id = '$user_id' ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $query);
$notes = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Notes - StudyShare</title>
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
        <?php if(isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?php 
                echo htmlspecialchars($_SESSION['success_message']);
                unset($_SESSION['success_message']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?php 
                echo htmlspecialchars($_SESSION['error_message']);
                unset($_SESSION['error_message']);
                ?>
            </div>
        <?php endif; ?>

        <div class="mynotes-container">
            <h2>My Uploaded Notes</h2>
            
            <?php if(count($notes) > 0): ?>
                <div class="notes-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Subject</th>
                                <th>Description</th>
                                <th>Uploaded</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($notes as $note): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($note['title']); ?></td>
                                    <td><?php echo htmlspecialchars($note['subject']); ?></td>
                                    <td>
                                        <?php 
                                        $desc = htmlspecialchars($note['description']);
                                        echo strlen($desc) > 50 ? substr($desc, 0, 50) . '...' : $desc;
                                        ?>
                                    </td>
                                    <td><?php echo date('Y-m-d', strtotime($note['uploaded_at'])); ?></td>
                                    <td class="actions">
                                        <a href="edit_note.php?id=<?php echo $note['id']; ?>" class="btn btn-small">Edit</a>
                                        <a href="delete_note.php?id=<?php echo $note['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure you want to delete this note?')">Delete</a>
                                        <a href="download.php?file=<?php echo urlencode($note['file_path']); ?>" class="btn btn-small">Download</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="no-notes">You haven't uploaded any notes yet. <a href="upload.php">Upload your first note!</a></p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 StudyShare. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>