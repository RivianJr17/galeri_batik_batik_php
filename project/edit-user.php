<!-- <?php
session_start();
include 'conn.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user'])) {
    header('Location: account.php');
    exit;
}

$user = $_SESSION['user'];
$username = $user['username'];
$email = $user['account'];
$phone = $user['phone'];

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newUsername = $_POST['username'];
    $newEmail = $_POST['email'];
    $newPhone = $_POST['phone'];

    // Validasi input
    if (empty($newUsername) || empty($newEmail) || empty($newPhone)) {
        $error = "Semua field harus diisi";
    } else {
        // Update database
        $userId = $user['id'];
        $query = "UPDATE users SET username = ?, account = ?, phone = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssi", $newUsername, $newEmail, $newPhone, $userId);
        
        if ($stmt->execute()) {
            // Update session data
            $_SESSION['user']['username'] = $newUsername;
            $_SESSION['user']['account'] = $newEmail;
            $_SESSION['user']['phone'] = $newPhone;
            
            header('Location: profile.php?success=1');
            exit;
        } else {
            $error = "Gagal update profil";
        }
    }
}
?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Galeri Batik Batik</title>
    <link rel="stylesheet" href="edit-user.css">
</head>
<body>
    <div class="edit-profile-container">
        <form method="POST" class="edit-profile-form">
            <h2>Edit Profile</h2>
            
            <?php if(isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo htmlspecialchars($username); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($email); ?>">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" 
                       value="<?php echo htmlspecialchars($phone); ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="save-button" 
                    onclick="window.location.href='profile.php'">Save Changes</button>
                <button type="button" class="cancel-button" 
                    onclick="window.location.href='profile.php'">Cancel</button>
            </div>
        </form>
    </div>
</body>
</html>