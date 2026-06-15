<?php
// Updated profile.php
session_start();
include 'conn.php';

if (!isset($_SESSION['user'])) {
    header('Location: account.php'); // Redirect to login if not logged in
    exit;
}

$user = $_SESSION['user'];
$username = $user['username'];
$email = $user['account'];
$avatar = $user['avatar'];
$phone = $user['phone'];
// Add additional fields as needed from the database
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Batik Batik | User Profile</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <div class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <img src="https://via.placeholder.com/150" alt="Profile Picture" class="profile-picture">
                <h2 class="profile-name"><?php echo htmlspecialchars($username); ?></h2>
                <p class="profile-email"> <?php echo htmlspecialchars($email); ?></p>
            </div>
            <div class="profile-details">
                <h3>User Information</h3>
                <p><strong>Name:</strong><?php echo htmlspecialchars($username); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
            </div>
            <div class="profile-actions">
                <button class="edit-button" onclick="window.location.href='edit-user.php'">Edit Profile</button>
                 <button class="home-button" onclick="window.location.href='index.php'">Home</button>
                <button class="logout-button" onclick="window.location.href='logout.php'">Logout</button>
            </div>
        </div>
    </div>
</body>
</html>
