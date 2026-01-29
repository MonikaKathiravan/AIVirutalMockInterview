<?php
session_start();
require 'db_connect.php'; // Connects to your database

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch AI feedback (from interviews)
    $stmt = $pdo->prepare("SELECT interview_title, score, feedback, interview_date FROM interview_results WHERE user_id = ? ORDER BY interview_date DESC");
    $stmt->execute([$user_id]);
    $ai_feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch user feedback (from feedback table)
    $stmt2 = $pdo->prepare("SELECT interview_title, feedback_text, created_at FROM feedback WHERE user_id = ? ORDER BY created_at DESC");
    $stmt2->execute([$user_id]);
    $user_feedbacks = $stmt2->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Database error: ".$e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feedback Dashboard</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)),
              url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
  margin: 0;
  color: #fff;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  padding: 50px 20px;
}

.container {
  background: rgba(0,0,0,0.75);
  backdrop-filter: blur(12px);
  border-radius: 20px;
  padding: 40px 30px;
  width: 90%;
  max-width: 1000px;
  text-align: center;
  box-shadow: 0 0 25px rgba(0,255,255,0.3);
}

h1 {
  color: #00fff2;
  text-shadow: 0 0 15px rgba(0,255,255,0.5);
  margin-bottom: 10px;
  font-size: 2.2rem;
}

.subtitle {
  font-size: 1.1rem;
  color: #baf8ff;
  margin-bottom: 30px;
}

.results-list, .user-feedback-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.card {
  background: rgba(255,255,255,0.08);
  border-radius: 15px;
  padding: 20px;
  text-align: left;
  box-shadow: 0 0 20px rgba(0,255,255,0.1);
  transition: all 0.3s ease;
}

.card:hover {
  transform: scale(1.05);
  box-shadow: 0 0 25px rgba(0,255,255,0.25);
}

.card h3 {
  color: #00e0ff;
  margin-bottom: 10px;
  font-size: 1.3rem;
}

.card p {
  color: #d8faff;
  margin: 6px 0;
  font-size: 1rem;
}

.no-data {
  font-size: 1.2rem;
  color: #ffb3b3;
  margin-top: 25px;
}

button {
  background: linear-gradient(90deg, #00e0ff, #00ffb3);
  color: #000;
  border: none;
  border-radius: 10px;
  padding: 12px 25px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 30px;
  transition: 0.3s;
}

button:hover {
  transform: scale(1.07);
  box-shadow: 0 0 20px rgba(0,255,255,0.6);
}
</style>
</head>
<body>
<div class="container">
  <h1>💬 Feedback Dashboard</h1>
  <p class="subtitle">View AI feedback and your submitted feedback</p>

  <h2>🤖 AI Feedback</h2>
  <?php if($ai_feedbacks): ?>
  <div class="results-list">
    <?php foreach($ai_feedbacks as $fb): ?>
      <div class="card">
        <h3><?php echo htmlspecialchars($fb['interview_title']); ?></h3>
        <p><b>Score:</b> <?php echo htmlspecialchars($fb['score']); ?>/100</p>
        <p><?php echo htmlspecialchars($fb['feedback']); ?></p>
        <p><small><?php echo date("F j, Y, g:i a", strtotime($fb['interview_date'])); ?></small></p>
      </div>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
    <p class="no-data">No AI feedback available yet.</p>
  <?php endif; ?>

  <!--<h2>📝 Your Feedback</h2>
  <?php if($user_feedbacks): ?>
  <div class="user-feedback-list">
    <?php foreach($user_feedbacks as $ufb): ?>
      <div class="card">
        <h3><?php echo htmlspecialchars($ufb['interview_title']); ?></h3>
        <p><?php echo htmlspecialchars($ufb['feedback_text']); ?></p>
        <p><small><?php echo date("F j, Y, g:i a", strtotime($ufb['created_at'])); ?></small></p>
      </div>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
    <p class="no-data">You have not submitted any feedback yet.</p>
  <?php endif; ?> 
  !>
  <button onclick="window.location.href='dashboard.php'">⬅ Back to Dashboard</button>
</div>
</body>
</html>
