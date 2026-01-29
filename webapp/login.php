<?php
session_start();
require_once '../private/private/Eaod14881.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_key = $_POST['admin_key'] ?? '';
    if ($admin_key === Admin_Key) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit();
    } else {
        $error = 'Incorrect admin key.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h2>Admin Login</h2>
        <?php if (!empty($error)) { echo '<p style="color:red;">'.$error.'</p>'; } ?>
        <form method="post">
            <label for="admin_key">Admin Key:</label>
            <input type="password" name="admin_key" id="admin_key" required>
            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>
