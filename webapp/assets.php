<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assets - Feiying APK Builder</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Feiying APK Builder</h1>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="users.php">Users</a>
            <a href="assets.php">Assets</a>
            <a href="logs.php">Logs</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <h2>Asset Management</h2>
        <p>Asset management features can be integrated here.</p>
    </main>
</body>
</html>
