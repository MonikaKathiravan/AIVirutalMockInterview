<?php
session_start();
require 'db_connect.php'; // PDO connection

// ----------------- 1️⃣ Ensure user is logged in -----------------
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to upload a resume.");
}

$user_id = $_SESSION['user_id'];

// ----------------- 2️⃣ Fetch username and email from DB -----------------
try {
    $stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("Logged-in user not found in database.");
    }

    $user_name = $user['username'];
    $email = $user['email'];

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// ----------------- 3️⃣ Check Uploaded File -----------------
if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
    die("File upload failed with error code: " . $_FILES['resume']['error']);
}

// ----------------- 4️⃣ Save Uploaded File -----------------
$target_dir = __DIR__ . "/uploads/";
if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

$filename = time() . "_" . basename($_FILES["resume"]["name"]); // add timestamp to avoid duplicates
$target_file = $target_dir . $filename;

if (!move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file)) {
    die("Failed to move uploaded file.");
}

// ----------------- 5️⃣ Insert Resume Info into Database -----------------
try {
    $stmt = $pdo->prepare("INSERT INTO resumes (user_id, user_name, email, file_path, uploaded_at) 
                           VALUES (:user_id, :user_name, :email, :file_path, NOW())");
    $stmt->execute([
        ':user_id' => $user_id,
        ':user_name' => $user_name,
        ':email' => $email,
        ':file_path' => $target_file
    ]);
} catch (PDOException $e) {
    die("Database insert failed: " . $e->getMessage());
}

// ----------------- 6️⃣ Run Python Script to Generate Questions -----------------
$python = "python"; // full path if needed
$script = __DIR__ . "/backend/generate_questions.py";
$dataset = __DIR__ . "/backend/questions_dataset.csv";

$command = escapeshellcmd("$python \"$script\" \"$dataset\" \"$target_file\"") . " 2>&1";
$output = shell_exec($command);

if ($output === null) {
    die("Python script did not run. Check Python path and permissions.");
}

// ----------------- 7️⃣ Decode JSON Output -----------------
$questions = json_decode($output, true);
if ($questions === null) {
    die("Failed to decode JSON output. Python output:<pre>$output</pre>");
}

// ----------------- 8️⃣ Save Questions in Session -----------------
$_SESSION['questions'] = $questions;

// ----------------- 9️⃣ Redirect to Start Interview -----------------
header("Location: guidelines.php");
exit();
?>
