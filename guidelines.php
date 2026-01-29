<?php
session_start();
require 'db_connect.php';

// Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    die("<h2>User not logged in. Please login first.</h2>");
}

// Ensure questions exist
if(!isset($_SESSION['questions']) || empty($_SESSION['questions'])){
    die("<h2>No questions found. Please upload your resume again.</h2>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interview Guidelines</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />

<style>
:root {
  --primary: #a855f7;
  --secondary: #7dd3fc;
  --light: #f3f4f6;
  --text-glow: 0 0 15px rgba(168,85,247,0.7);
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
    
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  margin: 0;
  color: #fff;
  overflow: hidden;
}

.container {
  background: rgba(0, 0, 0, 0.55);
  backdrop-filter: blur(15px);
  padding: 30px 25px;
  border-radius: 20px;
  width: 90%;
  max-width: 600px;
  max-height: 85vh;
  overflow-y: auto;
  text-align: left;
  box-shadow: 0 0 30px rgba(168,85,247,0.4), 0 0 60px rgba(125,211,252,0.25);
  animation: fadeIn 1.2s ease-in-out;
  transform: scale(0.97);
  transition: transform 0.3s ease;
}
.container:hover {
  transform: scale(1);
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

h1 {
  text-align: center;
  font-size: 1.8rem;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: var(--text-glow);
  margin-bottom: 20px;
}

.logo {
  display: block;
  margin: 0 auto 15px;
  width: 70px;
  filter: drop-shadow(0 0 10px rgba(125,211,252,0.6));
  animation: pulse 2s infinite alternate;
}

@keyframes pulse {
  0% { transform: scale(1); filter: drop-shadow(0 0 5px var(--secondary)); }
  100% { transform: scale(1.05); filter: drop-shadow(0 0 15px var(--primary)); }
}

.guidelines {
  list-style: none;
  padding: 0;
  font-size: 0.95rem;
  line-height: 1.6;
  color: var(--light);
}

.guidelines li {
  margin: 10px 0;
  padding-left: 25px;
  position: relative;
}

.guidelines li::before {
  content: "✔";
  color: var(--secondary);
  font-weight: bold;
  position: absolute;
  left: 0;
  text-shadow: 0 0 8px var(--primary);
}

.note {
  margin-top: 15px;
  font-size: 0.9rem;
  color: #e0e7ff;
  background: rgba(255,255,255,0.1);
  border-left: 4px solid var(--primary);
  padding: 10px;
  border-radius: 8px;
  box-shadow: inset 0 0 10px rgba(168,85,247,0.3);
}

.checkbox-container {
  margin-top: 25px;
  text-align: center;
  font-size: 0.95rem;
}

.checkbox-container input {
  transform: scale(1.3);
  margin-right: 8px;
  accent-color: var(--primary);
}

button {
  display: block;
  margin: 25px auto 0;
  padding: 10px 25px;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  border: none;
  border-radius: 10px;
  color: white;
  font-size: 1rem;
  cursor: not-allowed;
  opacity: 0.6;
  transition: all 0.4s ease;
  box-shadow: 0 0 15px rgba(168,85,247,0.3);
}

button.enabled {
  cursor: pointer;
  opacity: 1;
  box-shadow: 0 0 20px rgba(125,211,252,0.6);
}

button.enabled:hover {
  transform: scale(1.08);
  box-shadow: 0 0 30px rgba(168,85,247,0.7), 0 0 40px rgba(125,211,252,0.5);
}

/* Scrollbar style for small screens */
.container::-webkit-scrollbar {
  width: 6px;
}
.container::-webkit-scrollbar-thumb {
  background: linear-gradient(var(--primary), var(--secondary));
  border-radius: 5px;
}
</style>
</head>

<body>
<div class="container">
  <img src="https://cdn-icons-png.flaticon.com/512/4712/4712100.png" class="logo" alt="AI Interview Logo">
  <h1>Interview Guidelines</h1>

  <ul class="guidelines">
    <li>Ensure your webcam and microphone are working properly.</li>
    <li>Use a quiet and well-lit environment for the interview.</li>
    <li>Do not refresh, close, or switch tabs during the interview.</li>
    <li>Speak clearly and answer each question confidently.</li>
    <li>Each question will be recorded automatically using your voice.</li>
    <li>You cannot revisit a question once you proceed to the next.</li>
    <li>After completing all questions, click <b>Submit Interview</b>.</li>
    <li>Do not press the back button or open other pages during the session.</li>
    <li>Follow all instructions carefully to ensure your responses are saved properly.</li>
  </ul>

  <div class="note">
    <strong>Note:</strong> The system uses AI-based analysis. Make sure your responses are audible and clear for accurate feedback.
  </div>

  <div class="checkbox-container">
    <label>
      <input type="checkbox" id="agreeCheckbox"> I have read and understood all the guidelines.
    </label>
  </div>

  <form action="start_interview.php" method="POST">
    <button type="submit" id="startBtn" disabled>
      <i class="fa-solid fa-play"></i> Start Interview
    </button>
  </form>
</div>

<script>
const checkbox = document.getElementById('agreeCheckbox');
const startBtn = document.getElementById('startBtn');

checkbox.addEventListener('change', () => {
  if (checkbox.checked) {
    startBtn.disabled = false;
    startBtn.classList.add('enabled');
  } else {
    startBtn.disabled = true;
    startBtn.classList.remove('enabled');
  }
});
</script>

</body>
</html>
