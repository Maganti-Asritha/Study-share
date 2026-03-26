<?php
include 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyShare - Share Knowledge</title>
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

        <div class="hero">
            <div class="hero-content">
                <h1>Welcome to StudyShare</h1>
                <p>Share and discover study materials from students around the world!</p>
                <div class="hero-buttons">
                    <a href="upload.php" class="btn btn-primary">Upload Notes</a>
                    <a href="browse.php" class="btn btn-secondary">View Notes</a>
                </div>
            </div>
        </div>

        <div class="features">
            <div class="feature">
                <i class="fas fa-upload"></i>
                <h3>Upload Notes</h3>
                <p>Share your study materials with fellow students</p>
            </div>
            <div class="feature">
                <i class="fas fa-download"></i>
                <h3>Download Notes</h3>
                <p>Access notes from various subjects and topics</p>
            </div>
            <div class="feature">
                <i class="fas fa-users"></i>
                <h3>Community</h3>
                <p>Join a community of learners and educators</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2024 StudyShare. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>