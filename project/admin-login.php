<?php
// Updated account.php
session_start();
include 'conn.php';

if (isset($_POST['username'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['passcode']);
    $hashed_password = md5($password); // Using MD5 for hashing

    $query = "SELECT * FROM user WHERE username = '$username' AND passcode = '$hashed_password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $data; // Store user data in session
        header('Location: admin.php'); // Redirect to profile page
        exit;
    } else {
        echo '<script>alert("Username atau Password salah.");</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Batik Batik | Admin Login</title>
    <link rel="stylesheet" href="account.css">
</head>
<body>
    <div class="header">
    <div class="container">
        <div class="navbar">
            <div class="logo">
               <img src="img/logo.jpg" width="125px">
            </div>
            <nav>
                <ul id = "MenuItems">
                    <li><a href="index.php">Home</a></li>
                </ul>
            </nav>
            <img src="img/menu1.png" class="menu-icon" onclick="menutoggle()">
        </div>
    </div>    
    
    <div class="container">
        <!-- Form Login -->
        <div class="form-container">
        <h2>Login</h2>
        <h2>Hello, Admin</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="passcode" placeholder="Password" required>
            <button type="submit">Login</button>
            <p>Belum punya akun? <a href="admin-register.php">Daftar</a></p>
            <p>I'm not an admin! <a href="account.php">User</a></p>
        </form>
    </div>
    
</body>
</html>