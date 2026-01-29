<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all interviews attended by the user
$stmt = $pdo->prepare("SELECT * FROM interviews WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$interviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_interviews = count($interviews);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your AI Interviews</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)),
              url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
  color: #fff;
  margin: 0;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 50px 20px;
  overflow: hidden;
  position: relative;
}

/* Sprinkles animation */
.sprinkle {
  position: absolute;
  width: 6px;
  height: 6px;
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
  background: rgba(0, 0, 0, 0.65);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 40px 30px;
  width: 90%;
  max-width: 1000px;
  box-shadow: 0 0 25px rgba(0,255,255,0.2);
  text-align: center;
  position: relative;
  z-index: 1;
}

h1 {
  font-size: 2.5rem;
  color: #00fff2;
  margin-bottom: 10px;
  text-shadow: 0 0 15px rgba(0,255,255,0.5);
}

.subtitle {
  font-size: 1.1rem;
  color: #baf8ff;
  margin-bottom: 25px;
}

.count-box {
  background: rgba(255,255,255,0.1);
  border-radius: 12px;
  padding: 15px 25px;
  margin-bottom: 30px;
  font-weight: bold;
  color: #00ffb3;
  box-shadow: 0 0 15px rgba(0,255,200,0.2);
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
  margin-top: 30px;
}

button {
  background: linear-gradient(90deg, #00e0ff, #00ffb3);
  border: none;
  border-radius: 10px;
  padding: 12px 25px;
  color: #000;
  font-weight: bold;
  font-size: 1rem;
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
  <h1>🎯 Your AI Interview Summary</h1>
  <p class="subtitle">A record of all your completed interviews</p>

  <div class="count-box">
    🧾 You have attended <b><?php echo $total_interviews; ?></b> interview<?php echo $total_interviews != 1 ? 's' : ''; ?> so far.
  </div>

  <?php if ($total_interviews > 0): ?>
    <table>
      <thead>
        <tr>
          <th>Interview Type</th>
          <th>Score</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($interviews as $interview): ?>
          <tr>
            <td><?php echo htmlspecialchars($interview['interview_type']); ?></td>
            <td><?php echo htmlspecialchars($interview['score']); ?>/50</td>
            <td><?php echo date("F j, Y, g:i a", strtotime($interview['created_at'])); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="no-data">You haven’t attended any interviews yet. Once you complete an AI mock interview, it will appear here.</p>
  <?php endif; ?>

  <button onclick="window.location.href='dashboard.php'">⬅ Back to Dashboard</button>
</div>
</body>
</html>
