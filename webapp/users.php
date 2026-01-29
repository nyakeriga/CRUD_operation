<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../private/private/Eaod14881.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Feiying APK Builder</title>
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
        <h2>User Management</h2>
        <iframe src="../private/private/create.php" style="width:100%;height:80vh;border:none;"></iframe>
    </main>
</body>
</html>
