<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("<h2>User not logged in. Please login first.</h2>");
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';
$ai_feedback = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $technical = $_POST['technical'] ?? '';
    $communication = $_POST['communication'] ?? '';
    $overall = $_POST['overall'] ?? '';
    $website_design = $_POST['website_design'] ?? '';
    $ease_of_use = $_POST['ease_of_use'] ?? '';
    $ai_accuracy = $_POST['ai_accuracy'] ?? '';
    $ai_support = $_POST['ai_support'] ?? '';

    if ($technical && $communication && $overall && $website_design && $ease_of_use && $ai_accuracy && $ai_support) {
        // Create table if not exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS user_feedback (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            technical VARCHAR(50) NOT NULL,
            communication VARCHAR(50) NOT NULL,
            overall VARCHAR(50) NOT NULL,
            website_design VARCHAR(50) NOT NULL,
            ease_of_use VARCHAR(50) NOT NULL,
            ai_accuracy VARCHAR(50) NOT NULL,
            ai_support VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        )");

        $stmt = $pdo->prepare("INSERT INTO user_feedback 
            (user_id, technical, communication, overall, website_design, ease_of_use, ai_accuracy, ai_support)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        if ($stmt->execute([$user_id, $technical, $communication, $overall, $website_design, $ease_of_use, $ai_accuracy, $ai_support])) {
            $success = "Thank you! Your feedback has been submitted.";

            // AI-generated feedback logic
            $ai_feedback = "<h3>🤖 AI Feedback for You</h3>";
            $ai_feedback .= "<p>Based on your feedback, here’s an AI-generated summary:</p><ul>";

            if ($technical == "Excellent") {
                $ai_feedback .= "<li>🌟 Your technical knowledge stands out! Keep strengthening your expertise.</li>";
            } elseif ($technical == "Good") {
                $ai_feedback .= "<li>💡 You have a good technical base — continue practicing complex scenarios.</li>";
            } else {
                $ai_feedback .= "<li>🧩 Focus on improving your technical problem-solving and coding fluency.</li>";
            }

            if ($communication == "Excellent") {
                $ai_feedback .= "<li>🗣 You communicate with confidence and clarity — an excellent soft skill!</li>";
            } elseif ($communication == "Good") {
                $ai_feedback .= "<li>🗣 Your communication is clear, but a bit more confidence can make you even stronger.</li>";
            } else {
                $ai_feedback .= "<li>📢 Practice expressing your thoughts fluently — mock interviews can help.</li>";
            }

            if ($overall == "Excellent") {
                $ai_feedback .= "<li>🏆 Outstanding performance overall — you’re ready for real interviews!</li>";
            } elseif ($overall == "Good") {
                $ai_feedback .= "<li>👏 Good overall performance — with slight polish, you’ll do great.</li>";
            } else {
                $ai_feedback .= "<li>🔁 Keep practicing — improvement comes with consistency.</li>";
            }

            if ($ai_accuracy == "Excellent") {
                $ai_feedback .= "<li>🤖 You trusted the AI’s accuracy well — that means you engaged effectively.</li>";
            } elseif ($ai_accuracy == "Good") {
                $ai_feedback .= "<li>🤖 AI accuracy seems fair; feel free to retake to explore advanced question sets.</li>";
            }

            if ($ai_support == "Excellent") {
                $ai_feedback .= "<li>💬 Glad the AI support helped you — we aim to make learning engaging!</li>";
            } elseif ($ai_support == "Good") {
                $ai_feedback .= "<li>💬 Good to hear the AI helped — we’re working to make it even smarter.</li>";
            }

            $ai_feedback .= "</ul><p style='color:#00ffb3; font-weight:bold;'>Keep practicing — you’re on the right track! 🚀</p>";
        } else {
            $error = "Error: Could not submit feedback. Please try again.";
        }
    } else {
        $error = "Please answer all feedback questions.";
    }
}

// Fetch user info
$user_stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Feedback - AI Mock Interview</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
              url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80')
              no-repeat center center/cover;
  color: #f0f0f0;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
}

.container {
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(15px);
  border-radius: 20px;
  padding: 40px;
  width: 90%;
  max-width: 700px;
  box-shadow: 0 0 25px rgba(0,255,255,0.3);
  text-align: center;
  position: relative;
}

.logout-btn {
  position: absolute;
  top: 15px;
  right: 20px;
  background: linear-gradient(90deg,#00e0ff,#00ffb3);
  color: #000;
  border: none;
  padding: 8px 15px;
  border-radius: 8px;
  font-size: 0.9rem;
  cursor: pointer;
  font-weight: 600;
  transition: 0.3s;
}
.logout-btn:hover {
  transform: scale(1.05);
  box-shadow: 0 0 15px rgba(0,255,255,0.6);
}

h1 {
  background: linear-gradient(90deg, #00e0ff, #00ffb3);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-size: 2.4rem;
  margin-bottom: 10px;
}

label {
  display: block;
  text-align: left;
  font-weight: bold;
  margin: 15px 0 6px;
  color: #00ffe0;
}

select {
  width: 100%;
  padding: 10px;
  background: #000;
  color: #fff;
  border: 1px solid rgba(255,255,255,0.4);
  border-radius: 8px;
  font-size: 1rem;
}

button {
  margin-top: 25px;
  background: linear-gradient(90deg,#00e0ff,#00ffb3);
  color: #000;
  border: none;
  padding: 12px 28px;
  font-size: 1.1rem;
  border-radius: 10px;
  cursor: pointer;
  transition: 0.3s;
}
button:hover {
  transform: scale(1.05);
  box-shadow: 0 0 20px rgba(0,255,255,0.6);
}

.ai-feedback {
  background: rgba(0, 0, 0, 0.6);
  border-left: 4px solid #00ffb3;
  margin-top: 25px;
  padding: 25px;
  border-radius: 15px;
  text-align: left;
  animation: fadeIn 1s ease;
}
@keyframes fadeIn {
  from {opacity: 0; transform: translateY(20px);}
  to {opacity: 1; transform: translateY(0);}
}

.success { color: #00ffb3; margin-top: 10px; font-weight: bold; }
.error { color: #ff5050; margin-top: 10px; font-weight: bold; }
</style>
</head>
<body>
<div class="container">
  <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
  <h1>📝 Feedback</h1>
  <p>Hello, <?= htmlspecialchars($user['username']) ?>! Please share your thoughts.</p>

  <?php if ($success): ?>
    <p class="success"><?= $success ?></p>
    <div class="ai-feedback"><?= $ai_feedback ?></div>
    <button onclick="window.location.href='result.php'">⬅ Back to Results</button>
  <?php else: ?>
    <?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>

    <form method="POST" action="">
      <label>💻 Technical Skills Evaluation</label>
      <select name="technical" required>
        <option value="">-- Select --</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <label>🗣 Communication Skills Evaluation</label>
      <select name="communication" required>
        <option value="">-- Select --</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <label>⭐ Overall Experience</label>
      <select name="overall" required>
        <option value="">-- Select --</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <label>🎨 Website Design</label>
      <select name="website_design" required>
        <option value="">-- Select --</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <label>🖥 Ease of Use</label>
      <select name="ease_of_use" required>
        <option value="">-- Select --</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <label>🤖 AI Accuracy</label>
      <select name="ai_accuracy" required>
        <option value="">-- Select --</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <label>💬 AI Supportiveness</label>
      <select name="ai_support" required>
        <option value="">-- Select --</option>
        <option>Excellent</option>
        <option>Good</option>
        <option>Average</option>
        <option>Needs Improvement</option>
      </select>

      <button type="submit">Submit Feedback</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
