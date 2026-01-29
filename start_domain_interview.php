<?php
session_start();

// ✅ Check if questions exist
if (!isset($_SESSION['questions']) || empty($_SESSION['questions'])) {
    echo "<h2>No questions found. Please select a domain again.</h2>";
    exit();
}

$questions = $_SESSION['questions'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🤖 Domain-Based AI Mock Interview</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* === Futuristic Gradient Theme === */
:root {
  --primary: #a855f7; /* Purple */
  --secondary: #7dd3fc; /* Blue */
  --text-glow: 0 0 15px rgba(168,85,247,0.8);
  --box-glow: 0 0 25px rgba(168,85,247,0.5);
  --bg-gradient: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
}

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
   
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
  min-height: 100vh;
  margin: 0;
  color: #e0e7ff;
}

/* === Container === */
.container {
  background: rgba(255, 255, 255, 0.08);
  padding: 45px 50px;
  border-radius: 25px;
  box-shadow: var(--box-glow);
  text-align: center;
  width: 85%;
  max-width: 800px;
  border: 1px solid rgba(168,85,247,0.4);
  backdrop-filter: blur(12px);
}

/* === Title === */
h1 {
  font-size: 2.3rem;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: var(--text-glow);
  letter-spacing: 1.2px;
  margin-bottom: 20px;
}

/* === Question Box === */
#question-box {
  font-size: 1.3rem;
  color: var(--secondary);
  font-weight: 600;
  margin: 25px 0;
  min-height: 60px;
  text-shadow: 0 0 10px rgba(125,211,252,0.6);
}

/* === Webcam === */
video {
  width: 100%;
  max-width: 480px;
  border-radius: 15px;
  margin-top: 15px;
  border: 2px solid var(--secondary);
  box-shadow: 0 0 25px rgba(125,211,252,0.4);
}

/* === Buttons === */
button {
  padding: 12px 26px;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  cursor: pointer;
  margin: 10px;
  letter-spacing: 0.5px;
  transition: 0.3s ease;
  box-shadow: 0 0 15px rgba(168,85,247,0.3);
}

button:hover {
  background: linear-gradient(90deg, var(--secondary), var(--primary));
  transform: scale(1.07);
  box-shadow: 0 0 25px rgba(168,85,247,0.7);
}

/* === Text Area === */
textarea {
  width: 100%;
  height: 140px;
  margin-top: 20px;
  padding: 12px;
  font-size: 16px;
  border-radius: 12px;
  border: 1px solid var(--primary);
  background: rgba(255,255,255,0.08);
  color: #e9d5ff;
  resize: none;
  outline: none;
  box-shadow: inset 0 0 10px rgba(168,85,247,0.2);
}
textarea::placeholder {
  color: #c084fc;
}

/* === Submit Button === */
#submitBtn {
  background: linear-gradient(90deg, #d946ef, #9333ea);
  box-shadow: 0 0 20px rgba(217,70,239,0.4);
}
#submitBtn:hover {
  background: linear-gradient(90deg, #9333ea, #d946ef);
  box-shadow: 0 0 25px rgba(217,70,239,0.7);
}
</style>
</head>

<body>
<div class="container">
  <h1><i class="fa-solid fa-robot"></i> Domain-Based AI Mock Interview</h1>

  <div id="question-box"></div>
  <video id="video" autoplay muted></video><br>

  <div>
    <button id="startBtn"><i class="fa-solid fa-microphone"></i> Start Recording</button>
    <button id="stopBtn" disabled><i class="fa-solid fa-stop"></i> Stop Recording</button>
    <button id="nextBtn" disabled><i class="fa-solid fa-forward"></i> Next Question</button>
    <button id="submitBtn" style="display:none;"><i class="fa-solid fa-paper-plane"></i> Submit Interview</button>
  </div>

  <textarea id="speechText" placeholder="🎤 Your spoken answer will appear here..." readonly></textarea>
</div>

<script>
const questions = <?php echo json_encode($questions); ?>;
let currentQuestion = 0;

const questionBox = document.getElementById("question-box");
const startBtn = document.getElementById("startBtn");
const stopBtn = document.getElementById("stopBtn");
const nextBtn = document.getElementById("nextBtn");
const submitBtn = document.getElementById("submitBtn");
const speechText = document.getElementById("speechText");
const video = document.getElementById("video");

let mediaRecorder;
let recordedChunks = [];
let stream;

// === Display Question ===
function showQuestion() {
  if (currentQuestion < questions.length) {
    questionBox.textContent = `Q${currentQuestion + 1}: ${questions[currentQuestion]}`;
    speechText.value = "";
  } else {
    questionBox.textContent = "✅ You’ve completed all questions!";
    startBtn.style.display = "none";
    stopBtn.style.display = "none";
    nextBtn.style.display = "none";
    submitBtn.style.display = "inline-block";
  }
}
showQuestion();

// === Start Recording ===
startBtn.onclick = async () => {
  stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
  video.srcObject = stream;

  recordedChunks = [];
  mediaRecorder = new MediaRecorder(stream);
  mediaRecorder.ondataavailable = event => {
    if (event.data.size > 0) recordedChunks.push(event.data);
  };
  mediaRecorder.start();

  // === Speech Recognition ===
  if ('webkitSpeechRecognition' in window) {
    const recognition = new webkitSpeechRecognition();
    recognition.lang = 'en-US';
    recognition.interimResults = true;
    recognition.continuous = true;

    recognition.onresult = (event) => {
      let transcript = "";
      for (let i = event.resultIndex; i < event.results.length; ++i) {
        transcript += event.results[i][0].transcript;
      }
      speechText.value = transcript;
    };

    recognition.onerror = (event) => console.error("Speech recognition error:", event);
    recognition.start();
    mediaRecorder.onstop = () => {
      recognition.stop();
      saveRecording();
    };
  }

  startBtn.disabled = true;
  stopBtn.disabled = false;
  nextBtn.disabled = true;
};

// === Stop Recording ===
stopBtn.onclick = () => {
  mediaRecorder.stop();
  stream.getTracks().forEach(track => track.stop());
  stopBtn.disabled = true;
  nextBtn.disabled = false;
};

// === Save Recording ===
function saveRecording() {
  const blob = new Blob(recordedChunks, { type: 'video/webm' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.style.display = 'none';
  a.href = url;
  a.download = `answer_${currentQuestion + 1}.webm`;
  document.body.appendChild(a);
  a.click();
  URL.revokeObjectURL(url);
}

// === Next Question ===
nextBtn.onclick = () => {
  currentQuestion++;
  showQuestion();
  startBtn.disabled = false;
  nextBtn.disabled = true;
};

// === Submit Interview ===
submitBtn.onclick = () => {
  alert("🎉 Interview submitted successfully! Your responses have been recorded.");
  window.location.href = "result.php";
};
</script>
</body>
</html>
