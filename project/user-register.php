<?php
session_start();
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $account = $_POST['account']?? '';
    $passcode = $_POST['passcode']?? '';
    $retypePasscode = $_POST['retype_passcode']?? '';
    $phone = $_POST['phone']??'';

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (empty($username) || empty($account) || empty($passcode) || empty($retypePasscode) || empty($phone)) {
        header("Location: user-add.php?message=" . urlencode("All fields are required!"));
        exit();
    } elseif ($passcode !== $retypePasscode) {
        header("Location: user-add.php?message=" . urlencode("Passcode and Retype Passcode do not match!"));
        exit();
    } else {
        $hashedPasscode = md5($passcode);
        $avatarFileName = 'img_avatar' . uniqid() . '.png'; // Menggunakan uniqid untuk nama unik
        $avatarPath = 'avatars/' . $avatarFileName; // Folder penyimpanan avatar
 
        // Jika avatar tidak diupload, tetap gunakan default
        if (!is_dir('avatars')) {
            mkdir('avatars', 0777, true); // Buat folder jika belum ada
        }
        // Buat avatar default dengan menyalin file
        copy('img_avatar3.png', $avatarPath); 

        // Simpan data ke database
        $sql = "INSERT INTO user (username, account, passcode, avatar, phone) VALUES ('$username','$account', '$hashedPasscode', '$avatarPath', '$phone')";

        if (mysqli_query($conn, $sql)) {
            header("Location: user-add.php?message=" . urlencode("New user registered"));
            exit();
        } else {
            header("Location: user-add.php?message=" . urlencode("Error: " . mysqli_error($conn)));
            exit();
        }
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Batik Batik | Account</title>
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
        <!-- Form Register -->
        <div class="form-container">
            <h2>Register</h2>
            <form method = "post">
                <input type="text" name="account" placeholder="Email" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="passcode" placeholder="Password" required>
                <input type="password" name="retype_passcode" placeholder="Retype Password" required><br>
                <input type="text" name="phone" placeholder="Phone Number" required><br>
                <button type="submit">Daftar</button><br><br>
                <p>Sudah punya akun? <a href="account.php">Login</a></p>
            </form>
        </div>
        </div>   
        <!-- Profil Pengguna
        <div class="profile-container" id="profile" style="display: none;">
            <h2>Profil Pengguna</h2>
            <p>Username: <span id="profile-username"></span></p><br>
            <p>Email: <span id="profile-email"></span></p><br>
            <p>Phone Number: <span id="profile-phone"></span></p><br>
            <button>Logout <a href="logout.php"></a></button>
        </div> -->
    </div>

    <!-- <script src="account.js"></script> -->

</body>
</html>
