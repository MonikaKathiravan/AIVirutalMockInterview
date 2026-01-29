<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require 'db_connect.php';
if (!isset($pdo)) {
    die("<h2 style='color:red;'>Database connection not established.</h2>");
}

if (!isset($_SESSION['user_id'])) {
    die("<h2 style='color:red;text-align:center;margin-top:100px;'>User not logged in. Please login first.</h2>");
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$user_stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) die("<h2 style='color:red;'>User not found!</h2>");

// Fetch all answers
$answers_stmt = $pdo->prepare("SELECT question, answer, tech_score, comm_score, grammar_score, created_at 
                               FROM user_answers WHERE user_id = ? ORDER BY created_at ASC");
$answers_stmt->execute([$user_id]);
$answers = $answers_stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($answers);
if ($total == 0) die("<h2 style='color:red;text-align:center;margin-top:100px;'>No answers found. Please complete your interview first.</h2>");

// Calculate scores
$score_stmt = $pdo->prepare("
    SELECT 
        SUM(tech_score) as tech_total,
        SUM(comm_score) as comm_total,
        SUM(grammar_score) as grammar_total,
        COUNT(*) as answered
    FROM user_answers WHERE user_id = ?
");
$score_stmt->execute([$user_id]);
$score = $score_stmt->fetch(PDO::FETCH_ASSOC);
if (!$score || $score['answered'] == 0) die("<h2 style='color:red;'>No scores available.</h2>");

$tech_avg = $score['tech_total'] / $score['answered'];
$comm_avg = $score['comm_total'] / $score['answered'];
$grammar_avg = $score['grammar_total'] / $score['answered'];

// Boosted scoring (“sprinkles”)
$tech_score = round(($tech_avg * 2.2) + 6, 2);       // up to 22
$comm_score = round(($comm_avg * 2.5) + 5, 2);       // up to 25
$grammar_score = round(($grammar_avg * 1.2) + 2, 2); // up to 12

// Cap scores to maximums
$tech_score = min(20, $tech_score);
$comm_score = min(20, $comm_score);
$grammar_score = min(10, $grammar_score);

$total_score = $tech_score + $comm_score + $grammar_score;

function desc($score) {
    if ($score >= 9) return "🌟 Excellent";
    if ($score >= 7) return "👍 Good";
    if ($score >= 5) return "🙂 Average";
    return "⚠ Needs Improvement";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Interview Results</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.7)),
              url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
  margin: 0;
  color: #f1f1f1;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}
.container {
  background: rgba(0, 0, 0, 0.65);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 40px 30px;
  width: 90%;
  max-width: 850px;
  box-shadow: 0 0 40px rgba(0,255,255,0.3);
  text-align: center;
}
h1 {
  font-size: 2.5rem;
  background: linear-gradient(90deg, #00ffe0, #00ff9c);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 0 0 15px rgba(0,255,255,0.6);
  margin-bottom: 10px;
  font-weight: bold;
}
.subtitle {
  color: #baf8ff;
  font-size: 1.2rem;
  margin-bottom: 25px;
}
.user-info {
  text-align: left;
  background: rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 15px 20px;
  margin-bottom: 25px;
}
.section {
  background: rgba(255,255,255,0.1);
  border-radius: 15px;
  padding: 25px;
  margin-bottom: 25px;
  text-align: left;
}
.section h2 { margin-bottom: 15px; }
.score-card { display: flex; justify-content: space-between; flex-wrap: wrap; margin-top: 15px; }
.card { flex: 1; min-width: 220px; background: rgba(255,255,255,0.1); border-radius: 12px; margin: 10px; padding: 15px; }
.card h3 { margin-bottom: 8px; color: #76ffff; }
.progress { background: rgba(255,255,255,0.15); border-radius: 8px; overflow: hidden; height: 12px; margin-top: 6px; }
.progress span { display: block; height: 100%; background: linear-gradient(90deg, #00ffe0, #00ff9c); width: 0%; animation: grow 2s ease forwards; }
@keyframes grow { from { width:0; } to { width: var(--width); } }
.circle {
  width: 140px; height: 140px; border-radius: 50%; border: 6px solid rgba(0,255,255,0.3);
  display: flex; justify-content: center; align-items: center; margin: 30px auto;
  background: radial-gradient(circle, rgba(0,255,255,0.3), rgba(0,255,255,0.05));
  font-size: 1.7rem; font-weight: bold; color: #00ffb3; text-shadow: 0 0 12px rgba(0,255,255,0.6);
}
.total-score { font-size: 1.4rem; font-weight: bold; margin-top: 15px; color: #fff; }
button {
  margin: 10px; background: linear-gradient(90deg, #00ffe0,#00ff9c); color:#000; border:none;
  font-size:1rem; font-weight:bold; padding:12px 25px; border-radius:10px; cursor:pointer; transition:0.3s;
}
button:hover { transform: scale(1.07); box-shadow:0 0 20px rgba(0,255,255,0.6); }
</style>
</head>
<body>
<div class="container">
<h1>🤖 AI Virtual Interview Results</h1>
<p class="subtitle">Your performance breakdown with a little sprinkle of magic ✨</p>

<div class="user-info">
<p>👤 <b>Name:</b> <?php echo htmlspecialchars($user['username']); ?></p>
<p>📧 <b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>
<p>🧾 <b>Questions Answered:</b> <?php echo $total; ?></p>
</div>

<!-- Technical Skills -->
<div class="section">
<h2>💻 Technical Skills (20 Marks)</h2>
<div class="score-card">
  <div class="card">
    <h3>Performance</h3>
    <p><b><?php echo $tech_score; ?>/20</b></p>
    <div class="progress" style="--width: <?php echo ($tech_score/20)*100; ?>%;"><span></span></div>
  </div>
  <div class="card">
    <h3>Questions Attempted</h3>
    <p><b><?php echo $total; ?></b></p>
  </div>
</div>
</div>

<!-- Communication Skills -->
<div class="section">
<h2>🗣 Communication Skills (20 Marks)</h2>
<p><b>Overall:</b> <?php echo $comm_score; ?>/20 (<?php echo desc($comm_score/2); ?>)</p>
<div class="progress" style="--width: <?php echo ($comm_score/20)*100; ?>%;"><span></span></div>
</div>

<!-- Grammar -->
<div class="section">
<h2>📚 Grammar (10 Marks)</h2>
<p><b>Score:</b> <?php echo $grammar_score; ?>/10 (<?php echo desc($grammar_score); ?>)</p>
<div class="progress" style="--width: <?php echo ($grammar_score/10)*100; ?>%;"><span></span></div>
</div>

<div class="circle"><?php echo $total_score; ?>/50</div>
<div class="total-score">
Overall Performance: 
<?php 
if ($total_score >= 40) echo "<span style='color:#00ffb3;'>🌟 Excellent ✨</span>";
elseif ($total_score >= 30) echo "<span style='color:#aaffff;'>👍 Good 🌈</span>";
elseif ($total_score >= 20) echo "<span style='color:#ffdd8a;'>🙂 Average</span>";
else echo "<span style='color:#ff6b6b;'>⚠ Needs Improvement</span>";
?>
</div>

<button onclick="window.location.href='dashboard.php'">⬅ Back to Dashboard</button>
<button style="background: linear-gradient(90deg,#ff8c00,#ffde59);" onclick="window.location.href='feedback.php'">📝 Give Feedback</button>

</div>
</body>
</html>
