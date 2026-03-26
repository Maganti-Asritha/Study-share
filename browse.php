<?php
include 'config/database.php';

$subject_filter = isset($_GET['subject']) ? mysqli_real_escape_string($conn, $_GET['subject']) : '';

if ($subject_filter) {
    $query = "SELECT notes.*, users.username FROM notes 
              JOIN users ON notes.user_id = users.id 
              WHERE subject = '$subject_filter' 
              ORDER BY notes.uploaded_at DESC";
} else {
    $query = "SELECT notes.*, users.username FROM notes 
              JOIN users ON notes.user_id = users.id 
              ORDER BY notes.uploaded_at DESC";
}

$result = mysqli_query($conn, $query);
$notes = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Get unique subjects for filter
$subjects_query = "SELECT DISTINCT subject FROM notes ORDER BY subject";
$subjects_result = mysqli_query($conn, $subjects_query);
$subjects = mysqli_fetch_all($subjects_result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Notes - StudyShare</title>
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
        <div class="browse-container">
            <h2>Browse Notes</h2>
            
            <div class="filter-section">
                <form method="GET" action="browse.php">
                    <label for="subject">Filter by Subject:</label>
                    <select name="subject" id="subject" onchange="this.form.submit()">
                        <option value="">All Subjects</option>
                        <?php foreach($subjects as $subject): ?>
                            <option value="<?php echo htmlspecialchars($subject['subject']); ?>" 
                                <?php echo ($subject_filter == $subject['subject']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($subject['subject']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            
            <div class="notes-grid">
                <?php if(count($notes) > 0): ?>
                    <?php foreach($notes as $note): ?>
                        <div class="note-card">
                            <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                            <p class="subject"><?php echo htmlspecialchars($note['subject']); ?></p>
                            <p class="description">
                                <?php 
                                $desc = htmlspecialchars($note['description']);
                                echo strlen($desc) > 100 ? substr($desc, 0, 100) . '...' : $desc;
                                ?>
                            </p>
                            <p class="meta">
                                Uploaded by: <?php echo htmlspecialchars($note['username']); ?> | 
                                <?php echo date('Y-m-d', strtotime($note['uploaded_at'])); ?>
                            </p>
                            <div class="note-actions">
                                <a href="download.php?file=<?php echo urlencode($note['file_path']); ?>" class="btn btn-small">Download</a>
                                <a href="uploads/<?php echo htmlspecialchars($note['file_path']); ?>" class="btn btn-small btn-view" target="_blank">View</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-notes">No notes available. Be the first to <a href="upload.php">upload</a>!</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 StudyShare. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>