<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        .notification {
            padding: 20px;
            border-radius: 5px;
            display: inline-block;
            max-width: 400px;
            margin: auto;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        a {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="notification <?php echo isset($_GET['type']) && $_GET['type'] === 'error' ? 'error' : 'success'; ?>">
        <?php echo htmlspecialchars($_GET['message'] ?? 'No message provided'); ?>
    </div>
    <a href="admin-register.php">Login</a>
</body>
</html>
