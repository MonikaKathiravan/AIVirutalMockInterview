<?php
include 'db_connect.php';
session_start();

$message = '';

if (isset($_POST['register'])) {

    // Trim inputs
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // ---------- VALIDATION ----------

    // Username: letters & numbers only, 3–20 chars
    if (!preg_match("/^[a-zA-Z0-9]{3,20}$/", $username)) {
        $message = "Username must be 3–20 characters (letters & numbers only).";
    }

    // Email: lowercase gmail only
    elseif (!preg_match("/^[a-z0-9._%+-]+@gmail\.com$/", $email)) {
        $message = "Email must be a valid lowercase Gmail address (example@gmail.com).";
    }

    // Password rules:
    // min 8 chars, 1 uppercase, 1 lowercase, 1 number, 1 special char
    elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
        $message = "Password must contain uppercase, lowercase, number & special character (min 8 characters).";
    }

    else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $message = "Email already registered!";
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
            );

            if ($stmt->execute([$username, $email, $hashedPassword])) {
                $message = "Registration successful! <a href='login.php'>Login here</a>.";
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - AI Virtual Mock Interview</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

body {
    margin: 0;
    padding: 0;
    font-family: "Times new roman";
    background: url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80')
                center/cover no-repeat;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
    overflow: hidden;
}

/* ---- PARTICLES ---- */
.particle {
    position: absolute;
    background: radial-gradient(circle, #00eaff, #b400ff);
    width: 6px;
    height: 6px;
    border-radius: 50%;
    opacity: 0.85;
    animation: floatUpDown 6s infinite ease-in-out;
}

@keyframes floatUpDown {
    0%   { transform: translateY(0px) scale(1); opacity: 0.7; }
    50%  { transform: translateY(-40px) scale(1.3); opacity: 1; }
    100% { transform: translateY(0px) scale(1); opacity: 0.7; }
}

/* ---- Register Box ---- */
.register-box {
    z-index: 2;
    width: 420px;
    padding: 40px 35px;
    background: rgba(40,0,70,0.45);
    border-radius: 25px;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 40px rgba(140,0,255,0.4);
    border: 1px solid rgba(180,0,255,0.3);
    animation: fadeIn 1s ease;
    text-align: center;
}

.register-box h2 {
    font-size: 28px;
    margin-bottom: 10px;
    background: linear-gradient(90deg, #00eaff, #b400ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 12px rgba(180,0,255,0.6);
    font-weight: 700;
}

.subtitle {
    font-size: 14px;
    color: #d0b4ff;
    margin-bottom: 25px;
    opacity: 0.8;
}

.register-box input {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: none;
    border-radius: 12px;
    background: rgba(255,255,255,0.12);
    color: #fff;
    font-size: 15px;
    border: 1px solid rgba(180,0,255,0.3);
}

.register-box input::placeholder {
    color: #d8cfff;
}

/* BUTTON */
.register-btn {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border: none;
    border-radius: 15px;
    font-size: 18px;
    font-weight: bold;
    background: linear-gradient(90deg, #ff27e5, #00eaff);
    color: #000;
    cursor: pointer;
    box-shadow: 0 0 15px rgba(255,0,255,0.7);
    transition: 0.3s;
}

.register-btn:hover {
    transform: scale(1.07);
    box-shadow: 0 0 30px rgba(255,0,255,1);
}

.register-box p {
    margin-top: 15px;
    color: #e8d7ff;
    font-size: 14px;
}

.register-box a {
    color: #00eaff;
    font-weight: 600;
    text-decoration: none;
}

.register-box a:hover {
    text-decoration: underline;
}

.message {
    color: #ff8d8d;
    margin-bottom: 10px;
}

@keyframes fadeIn {
    from {opacity: 0; transform: scale(0.95);}
    to {opacity: 1; transform: scale(1);}
}
</style>
</head>

<body>

<!-- AUTO-GENERATED PARTICLES -->
<script>
for (let i = 0; i < 50; i++) {
    let particle = document.createElement("div");
    particle.classList.add("particle");

    // Random position across the screen
    particle.style.left = Math.random() * window.innerWidth + "px";
    particle.style.top = Math.random() * window.innerHeight + "px";

    // Random animation speed
    particle.style.animationDuration = (4 + Math.random() * 4) + "s";

    document.body.appendChild(particle);
}
</script>

<div class="register-box">
    <h2>Create Account</h2>
    <p class="subtitle">Join the AI Virtual Mock Interview Platform</p>

    <?php if ($message != '') { echo "<div class='message'>$message</div>"; } ?>

    <form method="post">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register" class="register-btn">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>
