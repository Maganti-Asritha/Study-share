<?php
include 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - StudyShare</title>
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
        <div class="about-container">
            <h2>About StudyShare</h2>
            
            <div class="about-content">
                <section>
                    <h3>Our Mission</h3>
                    <p>StudyShare is a platform dedicated to making education accessible to everyone. We believe that knowledge should be shared freely, and our mission is to create a community where students can share and access study materials easily.</p>
                </section>
                
                <section>
                    <h3>What We Offer</h3>
                    <ul>
                        <li>Free access to study notes from various subjects</li>
                        <li>Easy upload and download system</li>
                        <li>Subject-wise organization for quick browsing</li>
                        <li>Secure user accounts to manage your uploaded content</li>
                        <li>Community-driven content moderation</li>
                        <li>Mobile-responsive design for access anywhere</li>
                    </ul>
                </section>
                
                <section>
                    <h3>Why Choose StudyShare?</h3>
                    <ul>
                        <li>Completely free to use</li>
                        <li>No hidden charges or premium features</li>
                        <li>Easy to use interface</li>
                        <li>Secure file storage</li>
                        <li>Active community support</li>
                        <li>Regular updates and improvements</li>
                    </ul>
                </section>
                
                <section>
                    <h3>Meet