<?php
session_start();
require 'db_connect.php'; // ensure correct path

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details using PDO
try {
    $stmt = $pdo->prepare("SELECT username, email, created_at, photo FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("<h2>No user found!</h2>");
    }
} catch (PDOException $e) {
    die("Error fetching user: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Virtual Mock Interview Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Orbitron:wght@600&display=swap" rel="stylesheet">

<style>
:root {
  --primary: #00e6ff;
  --secondary: #a855f7;
  --accent: #ff4ecd;
  --dark-bg: #93939eff;
  --text-light: #f2f2f2;
  --glow: 0 0 12px rgba(168, 85, 247, 0.8);
}

body {
    margin: 0;
    font-family: "Times new roman";
    background: radial-gradient(circle at top left, #1a0033, #000014 60%, #0b0b1a);
    color: var(--text-light);
    height: 100vh;
    overflow: hidden;
}

/* Top Bar */
.topbar {
    background: linear-gradient(90deg, rgba(24,24,46,0.95), rgba(35,0,50,0.9));
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 12px 25px;
    box-shadow: 0 0 25px rgba(168,85,247,0.4);
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.topbar .profile {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    position: relative;
    font-weight: 600;
    color: var(--primary);
    text-shadow: 0 0 10px rgba(0,230,255,0.7);
    letter-spacing: 0.5px;
}
.topbar .profile img {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 2px solid var(--accent);
    box-shadow: 0 0 12px rgba(255, 78, 205, 0.6);
    transition: transform 0.3s ease;
}
.topbar .profile img:hover {
    transform: scale(1.1);
}

/* Layout */
.container {
    display: flex;
    height: calc(100vh - 60px);
}

/* Sidebar */
.sidebar {
    width: 240px;
    background: linear-gradient(180deg, rgba(20,10,40,0.95), rgba(10,0,25,0.85));
    color: #e0f7fa;
    display: flex;
    flex-direction: column;
    padding: 25px;
    box-shadow: 3px 0 20px rgba(188, 171, 171, 0.5);
}
.sidebar h2 {
    text-align: center;
    margin-bottom: 25px;
    font-family: "Times new roman";
    font-size: 1.6rem;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 10px rgba(0,230,255,0.7);
}
.sidebar a {
    color: var(--text-light);
    text-decoration: none;
    padding: 12px 15px;
    border-radius: 10px;
    margin: 8px 0;
    font-size: 17px;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}
.sidebar a:hover {
    background: linear-gradient(90deg, var(--secondary), var(--accent));
    color: white;
    box-shadow: 0 0 15px rgba(168,85,247,0.6);
    transform: scale(1.05);
}

/* Main Content */
.main {
    flex: 1;
    padding: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
    backdrop-filter: blur(4px);
}

.welcome-box {
    text-align: center;
    background: rgba(15,15,35,0.85);
    border: 1px solid rgba(255,255,255,0.15);
    backdrop-filter: blur(12px);
    padding: 55px 80px;
    border-radius: 20px;
    box-shadow: 0 0 30px rgba(0,230,255,0.3);
    animation: fadeIn 1.2s ease;
    max-width: 720px;
    transition: transform 0.3s ease;
}
.welcome-box:hover {
    transform: scale(1.02);
}
.welcome-box h1 {
    font-size: 38px;
    margin-bottom: 15px;
    font-family: "Times new Roman";
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: var(--glow);
}
.welcome-box p {
    font-size: 18px;
    color: #d8d8ff;
    margin-bottom: 28px;
    line-height: 1.7;
}

/* Start Button */
.start-btn {
    background: linear-gradient(90deg, var(--accent), var(--secondary), var(--primary));
    color: white;
    padding: 15px 35px;
    font-size: 18px;
    font-weight: 600;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s ease;
    box-shadow: 0 0 18px rgba(168,85,247,0.8);
}
.start-btn:hover {
    transform: scale(1.07);
    box-shadow: 0 0 30px rgba(0,230,255,0.8);
}

/* User Details Panel */
.user-details {
    position: fixed;
    right: -300px;
    top: 60px;
    background: rgba(20,20,40,0.95);
    border-left: 2px solid var(--accent);
    padding: 20px;
    border-radius: 15px 0 0 15px;
    width: 280px;
    text-align: left;
    box-shadow: -2px 0 25px rgba(255,78,205,0.5);
    transition: right 0.4s ease;
    z-index: 1000;
    color: #e0f7fa;
}
.user-details.active {
    right: 0;
}
.user-details h3 {
    text-align: center;
    color: var(--primary);
    font-family: "Orbitron", sans-serif;
    margin-bottom: 15px;
    text-shadow: 0 0 10px rgba(0,230,255,0.7);
}
.user-details p {
    margin: 10px 0;
    font-size: 16px;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>
</head>
<body>

<div class="topbar">
    <div class="profile" onclick="toggleUserDetails()">
        <img src="<?php echo htmlspecialchars($user['photo'] ?? "images/Myphoto.jpg"); ?>" alt="User Photo">
        <span><?php echo htmlspecialchars($user['username']); ?></span>
    </div>
</div>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Dashboard</h2>
        <a href="interviews.php">🎤 Interviews</a>
        <a href="scores.php">📊 Scores</a>
        <a href="feedbacks.php">💬 Feedback</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="welcome-box">
            <h1>🤖 AI Virtual Mock Interview</h1>
            <p>Your personal AI interviewer to help you ace real interviews!</p>
            <p>Welcome to your Smart Interview Companion.<br>
            Experience realistic interview sessions powered by Artificial Intelligence.<br>
            Upload your resume or select your preferred domain to start practicing.</p>
            <button class="start-btn" onclick="window.location.href='interview.php'">Start Interview</button>
        </div>

        <!-- User Details Sliding Panel -->
        <div class="user-details" id="userDetailsPanel">
            <h3>User Details</h3>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Joined:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
        </div>
    </div>
</div>

<script>
function toggleUserDetails() {
    const panel = document.getElementById('userDetailsPanel');
    panel.classList.toggle('active');
}
</script>

</body>
</html>
