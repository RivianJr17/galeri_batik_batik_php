<?php
session_start();
include 'conn.php';

// Fetch users from database
$query = "SELECT user_id, account, username, phone FROM user";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error fetching users: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Galeri Batik Batik</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <img src="img/logo.jpg" width="150px">
        </div>
        <ul>
            <li><a href="admin.php">Dashboard</a></li>
            <li><a href="manage-order.php">Manage Orders</a></li>
            <li><a href="manage-user.php">Manage Users</a></li>
        </ul>
        <div class="button" style="margin-top: 30vmax;">
            <button type="button"><a href="#" onclick="logout()">Logout</a></button>
        </div>
    </div>

    <div class="main-content">
        <header>
            <h1>Manage Users</h1>
        </header>
        
        <section class="manage-users">
            <h2>Registered Users</h2>
            <table id="users-table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Dynamically populate users from database
                    while ($user = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($user['user_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['username']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['account']) . "</td>";
                        echo "<td>" . htmlspecialchars($user['phone'] ?? 'N/A') . "</td>";
                        echo "<td>
                            <button onclick='editUser(" . $user['user_id'] . ")'>Edit</button>
                            <button onclick='deleteUser(" . $user['user_id'] . ")'>Delete</button>
                        </td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        function editUser(userId) {
            // Redirect to user edit page 
            window.location.href = `edit-user.php?id=${userId}`;
        }

        function deleteUser(userId) {
            if (confirm('Are you sure you want to delete this user?')) {
                fetch(`api/delete-user.php?id=${userId}`, { method: 'DELETE' })
                    .then(response => {
                        if (response.ok) {
                            alert('User deleted successfully.');
                            location.reload(); // Refresh the user list
                        } else {
                            alert('Failed to delete user.');
                        }
                    })
                    .catch(error => console.error('Error deleting user:', error));
            }
        }

        function logout() {
            // Clear session and redirect to login
            fetch('logout.php')
                .then(() => {
                    window.location.href = "account.php";
                });
        }
    </script>
</body>
</html>