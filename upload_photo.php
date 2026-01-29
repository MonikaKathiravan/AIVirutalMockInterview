<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $targetDir = "images/users/";
    $fileName = basename($_FILES['photo']['name']);
    $targetFilePath = $targetDir . $fileName;

    // Move uploaded file
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFilePath)) {
        $stmt = $pdo->prepare("UPDATE users SET photo = ? WHERE id = ?");
        $stmt->execute([$targetFilePath, $_SESSION['user_id']]);
        header("Location: dashboard.php"); // back to dashboard
        exit;
    } else {
        echo "Failed to upload image.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Upload Profile Photo</title></head>
<body>
<form method="POST" enctype="multipart/form-data">
    <label>Choose your photo:</label>
    <input type="file" name="photo" accept="image/*" required>
    <button type="submit">Upload</button>
</form>
</body>
</html>
