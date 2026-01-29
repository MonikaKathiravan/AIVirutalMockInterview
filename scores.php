<?php
session_start();
require 'db_connect.php'; // Make sure this connects to 'mock_interview' DB

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT * FROM interview_results WHERE user_id = ? ORDER BY interview_date DESC");
    $stmt->execute([$user_id]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

$total_interviews = count($results);
$avg_score = 0;

if ($total_interviews > 0) {
    $sum = 0;
    foreach ($results as $r) {
        $sum += $r['score'];
    }
    $avg_score = round($sum / $total_interviews, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your AI Interview Scores</title>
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
  overflow: hidden;
  position: relative;
}

/* Sprinkles animation */
.sprinkle {
  position: absolute;
  width: 8px;
  height: 8px;
  background: #00ffe0;
  border-radius: 50%;
  opacity: 0.8;
  animation: sprinkleFall linear infinite;
}

@keyframes sprinkleFall {
  0% { transform: translateY(-10px) translateX(0px); opacity: 0; }
  50% { opacity: 0.8; }
  100% { transform: translateY(100vh) translateX(50px); opacity: 0; }
}

.container {
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(12px);
  border-radius: 20px;
  padding: 40px 30px;
  width: 90%;
  max-width: 1000px;
  text-align: center;
  box-shadow: 0 0 25px rgba(0,255,255,0.3);
  position: relative;
  z-index: 1;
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

.summary-box {
  background: rgba(255,255,255,0.08);
  padding: 15px;
  border-radius: 10px;
  margin-bottom: 30px;
  box-shadow: 0 0 15px rgba(0,255,255,0.15);
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  font-weight: bold;
  color: #00ffb3;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 30px;
}

th, td {
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid rgba(255,255,255,0.2);
}

th {
  background: rgba(0,255,255,0.2);
  color: #000;
  font-weight: bold;
}

td {
  background: rgba(255,255,255,0.08);
  color: #d8faff;
}

tr:hover td {
  background: rgba(0,255,255,0.15);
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

<!-- Sprinkles elements -->
<?php for($i=0; $i<40; $i++): ?>
  <div class="sprinkle" style="left:<?php echo rand(0,100); ?>%; animation-duration:<?php echo rand(5,15); ?>s; animation-delay:<?php echo rand(0,10); ?>s;"></div>
<?php endfor; ?>

<div class="container">
  <h1>🏆 Your AI Interview Scores</h1>
  <p class="subtitle">Track your performance and progress over time</p>

  <div class="summary-box">
    <div>🧾 Total Interviews: <span><?php echo $total_interviews; ?></span></div>
    <div>⭐ Average Score: <span><?php echo $avg_score; ?>/100</span></div>
  </div>

  <?php if ($results): ?>
    <table>
      <thead>
        <tr>
          <th>Interview Title</th>
          <th>Score</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($results as $res): ?>
          <tr>
            <td><?php echo htmlspecialchars($res['interview_title']); ?></td>
            <td><?php echo htmlspecialchars($res['score']); ?>/100</td>
            <td><?php echo date("F j, Y, g:i a", strtotime($res['interview_date'])); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="no-data">No interview results found. Complete an AI interview to see your scores here.</p>
  <?php endif; ?>

  <button onclick="window.location.href='dashboard.php'">⬅ Back to Dashboard</button>
</div>

</body>
</html>
