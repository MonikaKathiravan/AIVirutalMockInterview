<?php
session_start();
require 'db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("<h2>User not logged in. Please login first.</h2>");
}

// Ensure questions exist
if (!isset($_SESSION['questions']) || empty($_SESSION['questions'])) {
    die("<h2>No questions found. Please upload your resume again.</h2>");
}

$user_id = $_SESSION['user_id'];

// Fixed starting questions
$fixedQuestions = [
    "Tell me about yourself.",
    "Explain about your project."
];

// Remove duplicates (case-insensitive)
$originalQuestions = $_SESSION['questions'];
$originalQuestions = array_filter($originalQuestions, function($q) use ($fixedQuestions) {
    foreach ($fixedQuestions as $fixed) {
        if (strcasecmp(trim($q), trim($fixed)) === 0) {
            return false; // skip duplicate
        }
    }
    return true;
});

// Combine fixed + filtered questions
$mergedQuestions = array_merge($fixedQuestions, $originalQuestions);

// Remove any duplicates again
$mergedQuestions = array_unique($mergedQuestions, SORT_STRING);

// Ensure only 10 total questions
$questions = array_slice(array_values($mergedQuestions), 0, 10);

// Save back to session
$_SESSION['questions'] = $questions;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Start Interview</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />

<style>
:root {
    --primary: #a855f7;
    --secondary: #7dd3fc;
    --text-glow: 0 0 15px rgba(168,85,247,0.7);
}

body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80') 
                no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    color: #fff;
}

.container {
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(12px);
    padding: 40px;
    border-radius: 20px;
    text-align: center;
    width: 85%;
    max-width: 700px;
}

.logo {
    width: 100px;
    margin-bottom: 15px;
}

h1 {
    font-size: 2rem;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: var(--text-glow);
    margin-bottom: 10px;
}

#question-box {
    font-size: 20px;
    color: var(--secondary);
    font-weight: 600;
    margin: 20px 0;
    min-height: 50px;
    text-shadow: 0 0 12px rgba(125,211,252,0.5);
}

video {
    width: 100%;
    max-width: 480px;
    border-radius: 15px;
    margin-top: 20px;
    border: 2px solid var(--secondary);
}

textarea {
    width: 100%;
    height: 120px;
    margin-top: 20px;
    padding: 12px;
    font-size: 16px;
    border-radius: 10px;
    border: 1px solid var(--primary);
    background: rgba(255,255,255,0.08);
    color: #e9d5ff;
    resize: none;
    outline: none;
}

.button-group {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 15px;
}

button {
    padding: 12px 20px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
}

button:hover {
    transform: scale(1.05);
}

#submitBtn {
    margin-top: 20px;
    background: linear-gradient(90deg, #d946ef, #9333ea);
    display: none;
}

#progress {
    margin-top: 10px;
    font-size: 16px;
    color: #c084fc;
}
</style>
</head>

<body>
<div class="container">
    <img src="https://cdn-icons-png.flaticon.com/512/4712/4712100.png" alt="AI Mock Interview Icon" class="logo">
    <h1>AI Mock Interview</h1>

    <div id="progress"></div>
    <div id="question-box"></div>
    <video id="video" autoplay muted></video>

    <div class="button-group">
        <button id="prevBtn" disabled><i class="fa-solid fa-backward"></i> Previous Question</button>
        <button id="startBtn"><i class="fa-solid fa-microphone"></i> Speak Answer</button>
        <button id="nextBtn" disabled><i class="fa-solid fa-forward"></i> Next Question</button>
    </div>

    <button id="submitBtn"><i class="fa-solid fa-paper-plane"></i> Submit Interview</button>
    <textarea id="transcript" placeholder="Your answer will appear here..." readonly></textarea>
</div>

<script>
const questions = <?php echo json_encode($questions); ?>;
let currentQuestion = 0;
let allAnswers = [];

const questionBox = document.getElementById("question-box");
const startBtn = document.getElementById("startBtn");
const nextBtn = document.getElementById("nextBtn");
const prevBtn = document.getElementById("prevBtn");
const submitBtn = document.getElementById("submitBtn");
const transcript = document.getElementById("transcript");
const video = document.getElementById("video");
const progress = document.getElementById("progress");

let recognition;
let stream;
let silenceTimer;
let warnedOnce = false;

/* ========================== TOAST MESSAGES ========================== */
function showToast(message) {
    const toast = document.createElement("div");
    toast.textContent = message;
    toast.style.position = "fixed";
    toast.style.bottom = "20px";
    toast.style.right = "20px";
    toast.style.padding = "12px 20px";
    toast.style.background = "rgba(0,0,0,0.7)";
    toast.style.color = "#fff";
    toast.style.borderRadius = "8px";
    toast.style.fontSize = "15px";
    toast.style.boxShadow = "0 0 10px #a855f7";
    toast.style.zIndex = "9999";
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}

/* ========================== AUTO START CAMERA ========================== */
async function startCameraAutomatically() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
        video.srcObject = stream;
    } catch (err) {
        alert("⚠ Please allow camera & microphone access.");
    }
}
startCameraAutomatically();

/* ========================== DISPLAY QUESTIONS ========================== */
function showQuestion() {
    if (currentQuestion < questions.length) {
        questionBox.textContent = `Q${currentQuestion + 1}: ${questions[currentQuestion]}`;
        transcript.value = allAnswers[currentQuestion]?.answer || "";
        progress.textContent = `Question ${currentQuestion + 1} of ${questions.length}`;
        nextBtn.disabled = currentQuestion >= questions.length - 1;
        prevBtn.disabled = currentQuestion === 0;
        submitBtn.style.display = "none";
    } else {
        questionBox.textContent = "🎉 You have completed the interview!";
        startBtn.style.display = "none";
        nextBtn.style.display = "none";
        prevBtn.style.display = "none";
        submitBtn.style.display = "block";
    }
}

/* ========================== RECORD ANSWER ========================== */
startBtn.onclick = async () => {
    alert("🎤 Speak Answer\n\nStart speaking");
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) {
        return alert("Speech Recognition only works in Chrome.");
    }

    recognition = new SpeechRecognition();
    recognition.continuous = true;
    recognition.interimResults = true;
    recognition.lang = "en-US";
    transcript.value = "";
    startBtn.disabled = true;

    recognition.onstart = () => {
        showToast("🎙 Listening… Speak now.");
    };

    recognition.onresult = (event) => {
        let text = "";
        for (let i = event.resultIndex; i < event.results.length; i++) {
            text += event.results[i][0].transcript;
        }
        transcript.value = text;

        clearTimeout(silenceTimer);
        silenceTimer = setTimeout(() => {
            recognition.stop();
            const ans = transcript.value.trim();
            if (ans !== "") {
                allAnswers[currentQuestion] = {
                    question: questions[currentQuestion],
                    answer: ans
                };
                showToast(`✔ Response saved for Question ${currentQuestion + 1}`);
            }
            moveToNextQuestion();
        }, 3000);
    };

    recognition.onend = () => {
        startBtn.disabled = false;
    };

    recognition.start();
};

/* ========================== NEXT / PREVIOUS ========================== */
nextBtn.onclick = () => { saveCurrent(); moveToNextQuestion(); };
prevBtn.onclick = () => { if (currentQuestion > 0) { currentQuestion--; showQuestion(); } };

function saveCurrent() {
    const answer = transcript.value.trim();
    if (answer !== "") {
        allAnswers[currentQuestion] = {
            question: questions[currentQuestion],
            answer: answer
        };
        showToast(`✔ Response saved for Question ${currentQuestion + 1}`);
    }
}

function moveToNextQuestion() {
    currentQuestion++;
    showQuestion();
}

/* ========================== SAVE ANSWERS TO BACKEND ========================== */
async function saveAllAnswers() {
    if (allAnswers.length === 0) return;
    await fetch("save_answer.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ answers: allAnswers })
    });
}

/* ========================== SUBMIT INTERVIEW ========================== */
submitBtn.onclick = async () => {
    await saveAllAnswers();
    alert("🎉 All responses submitted successfully!");
    window.location.href = "result.php";
};

/* ========================== PREVENT BACK / TAB SWITCH ========================== */
history.pushState(null, null, location.href);
window.onpopstate = () => {
    history.pushState(null, null, location.href);
    alert("⚠ You cannot go back during interview!");
};

document.addEventListener("visibilitychange", async () => {
    if (document.hidden) {
        if (!warnedOnce) {
            warnedOnce = true;
            alert("⚠ Warning: Do not switch tabs!");
        } else {
            await saveAllAnswers();
            alert("Interview auto-submitted due to tab switch!");
            window.location.href = "result.php";
        }
    }
});

window.addEventListener("pagehide", async () => {
    if (warnedOnce) await saveAllAnswers();
});

/* INITIAL LOAD */
showQuestion();
</script>
</body>
</html>
