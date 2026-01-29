<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Start AI Interview</title>

<style>
:root {
    --primary: #00eaff;
    --secondary: #b400ff;
    --accent: #5effff;
    --neon-purple: #cc4fff;
    --text-main: #5effff;
    --text-sub: #e3e8ff;
    --success: #2bff88;
}

body {
    margin: 0;
    padding: 0;
    font-family: "Times New Roman", sans-serif;
    overflow: hidden;
    background: #0d0f1a;
}

/* 🌟 FALLING SPRINKLES CANVAS */
#sprinklesCanvas {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -2;
}

/* Blur glass container */
.container {
    position: relative;
    z-index: 5;
    margin: 60px auto;
    max-width: 680px;
    background: rgba(20, 24, 40, 0.8);
    padding: 45px 40px;
    border-radius: 25px;
    text-align: center;
    box-shadow: 0 0 30px rgba(0,255,255,0.2), 0 0 30px rgba(180,0,255,0.3);
    backdrop-filter: blur(12px);
}

/* Heading */
h1 {
    font-size: 35px;
    color: var(--text-main);
    text-shadow: 0 0 14px var(--primary), 0 0 25px var(--secondary);
    margin-bottom: 10px;
}

/* Sub text */
p {
    color: var(--text-sub);
    font-size: 18px;
}

/* Option box */
.option {
    border: 2px dashed var(--primary);
    margin-top: 30px;
    background: rgba(0,255,255,0.05);
    padding: 35px;
    border-radius: 20px;
    box-shadow: inset 0 0 22px rgba(0,255,255,0.2), 0 0 20px rgba(180,0,255,0.3);
}

/* option heading */
.option h3 {
    font-size: 22px;
    color: var(--neon-purple);
    text-shadow: 0 0 12px var(--neon-purple);
}

/* Input controls */
select, input[type="file"] {
    width: 80%;
    padding: 12px;
    border-radius: 8px;
    border: 1.5px solid var(--accent);
    background: rgba(255,255,255,0.05);
    color: var(--text-main);
    margin-bottom: 18px;
    transition: 0.3s;
}
select:hover, input[type="file"]:hover {
    box-shadow: 0 0 12px var(--primary);
}

/* Button */
button {
    padding: 14px 35px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    border: none;
    border-radius: 12px;
    font-size: 18px;
    color: black;
    cursor: pointer;
    margin-top: 10px;
    box-shadow: 0 0 18px var(--secondary), 0 0 12px var(--primary);
    transition: 0.3s;
}
button:hover {
    transform: scale(1.08);
    box-shadow: 0 0 35px var(--primary), 0 0 20px var(--secondary);
}

/* Success message */
.success-msg {
    display: none;
    color: var(--success);
    margin-top: 20px;
    font-size: 20px;
    text-shadow: 0 0 10px var(--success);
}
</style>
</head>

<body>

<!-- 🌟 PARTICLE SPRINKLES CANVAS -->
<canvas id="sprinklesCanvas"></canvas>

<div class="container">
    <h1>⚡ Start Your AI Interview</h1>
    <p>Select interview type & upload resume to begin.</p>

    <div class="option">
        <h3>🎯 Choose Interview Type</h3>
        <select id="interviewType">
            <option disabled selected>Select Interview Type</option>
            <option>Technical Interview</option>
            <option>HR Interview</option>
            <option>Mixed (HR + Technical)</option>
        </select>

        <h3>📄 Upload Resume</h3>

        <form id="resumeForm" action="upload_resume.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
            <button type="submit">Upload & Start Interview</button>
        </form>

        <div id="successMsg" class="success-msg">✅ Resume uploaded successfully! Starting interview...</div>
    </div>

</div>

<script>
/* 🌟 Falling Sprinkles Animation (TCS CodeVita style) */
const canvas = document.getElementById("sprinklesCanvas");
const ctx = canvas.getContext("2d");

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const colors = ["#00eaff", "#b400ff", "#5effff", "#cc4fff", "#00ffd5"];
let particles = [];

for (let i = 0; i < 130; i++) {
    particles.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        speedY: (Math.random() * 2) + 0.5,
        size: Math.random() * 3 + 1,
        color: colors[Math.floor(Math.random() * colors.length)]
    });
}

function animateSprinkles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    particles.forEach(p => {
        ctx.beginPath();
        ctx.fillStyle = p.color;
        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
        ctx.fill();

        p.y += p.speedY;

        if (p.y > canvas.height) {
            p.y = -5;
            p.x = Math.random() * canvas.width;
        }
    });

    requestAnimationFrame(animateSprinkles);
}
animateSprinkles();

/* Success message before PHP submission */
document.getElementById("resumeForm").addEventListener("submit", function(e){
    e.preventDefault();
    document.getElementById("successMsg").style.display = "block";

    setTimeout(() => {
        this.submit();
    }, 1500);
});
</script>

</body>
</html>
