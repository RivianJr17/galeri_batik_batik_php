<?php
session_start();
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['admin_username'] ?? '';
    $account = $_POST['admin_account']?? '';
    $passcode = $_POST['admin_passcode']?? '';
    $retypePasscode = $_POST['retype_admin_passcode']?? '';

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    if (empty($username) || empty($account) || empty($passcode) || empty($retypePasscode)) {
        header("Location: user-add.php?message=" . urlencode("All fields are required!"));
        exit();
    } elseif ($passcode !== $retypePasscode) {
        header("Location: user-add.php?message=" . urlencode("Passcode and Retype Passcode do not match!"));
        exit();
    } else {
        // Simpan data ke database
        $sql = "INSERT INTO admin (admin_username, admin_account, admin_passcode) VALUES ('$username','$account', '$passcode')";

        if (mysqli_query($conn, $sql)) {
            header("Location: user-add.php?message=" . urlencode("New Admin Registered."));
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
            <h2>Register Admin</h2>
            <form method = "post">
                <input type="text" name="admin_account" placeholder="Email" required>
                <input type="text" name="admin_username" placeholder="Username" required>
                <input type="password" name="admin_passcode" placeholder="Password" required>
                <input type="password" name="retype_admin_passcode" placeholder="Retype Password" required><br>
                <!-- <input type="text" name="phone" placeholder="Phone Number" required><br> -->
                <button type="submit">Daftar</button><br><br>
                <p>Sudah punya akun? <a href="admin-login.php">Login</a></p>
            </form>
        </div>
        </div>   
    </div>
</body>
</html>