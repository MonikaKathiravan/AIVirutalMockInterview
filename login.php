<?php
include 'db_connect.php';
session_start();

$message = '';

// Initialize login attempts
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if (isset($_POST['login'])) {

    // Limit brute-force attempts
    if ($_SESSION['login_attempts'] >= 5) {
        $message = "Too many failed login attempts. Please try again later.";
    } else {

        // Sanitize inputs
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        // Validation checks
        if (empty($email) || empty($password)) {
            $message = "All fields are required!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email format!";
        } else {

            // Prepared statement (SQL Injection safe)
            $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password
            if ($user && password_verify($password, $user['password'])) {

                // Regenerate session ID (prevents session fixation)
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = htmlspecialchars($user['username']);
                $_SESSION['login_attempts'] = 0;

                header("Location: dashboard.php");
                exit();

            } else {
                $_SESSION['login_attempts']++;
                $message = "Invalid email or password!";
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
<title>IntelliView | AI Mock Interview Platform</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
  --primary: #5e35b1;
  --secondary: #3949ab;
  --accent: #ff4081;
  --white: #ffffff;
  --gray: #5d697a;
  --light: #f8f9fa;
}

/* Reset */
* {
  margin: 0; padding: 0; box-sizing: border-box;
  font-family: 'Inter', sans-serif;
}

body {
  min-height: 100vh;
  display: flex; justify-content: center; align-items: center;
  background: radial-gradient(circle at top left, #ece9f7, #f5f7ff);
  overflow: hidden; position: relative;
}

/* AI-themed background */
body::before {
  content: "";
  position: absolute;
  top: 0; left: 0; width: 100%; height: 100%;
  background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80');
  background-size: cover;
  background-position: center;
  filter: brightness(0.4) blur(2px);
  z-index: -2;
}
body::after {
  content: "";
  position: absolute;
  width: 100%; height: 100%;
  background: linear-gradient(135deg, rgba(94, 53, 177, 0.2), rgba(57, 73, 171, 0.2));
  z-index: -1;
}

/* Container */
.login-container {
  width: 950px; height: 570px;
  display: flex;
  border-radius: 24px;
  overflow: hidden;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(18px);
  box-shadow: 0 20px 60px rgba(0,0,0,0.25);
  border: 1px solid rgba(255,255,255,0.3);
}

/* Left section */
.login-left {
  flex: 1;
  background: rgba(255,255,255,0.95);
  padding: 60px 50px;
  display: flex; flex-direction: column;
  justify-content: center;
}

.logo {
  display: flex; align-items: center;
  margin-bottom: 35px;
}
.logo i {
  font-size: 32px; color: var(--primary);
  margin-right: 10px;
  animation: float 3s ease-in-out infinite alternate;
}
@keyframes float { from{transform:translateY(0);} to{transform:translateY(-6px);} }
.logo-text {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 700;
  background: linear-gradient(45deg, var(--primary), var(--accent));
  -webkit-background-clip: text;
  color: transparent;
}

h1 {
  font-family: 'Playfair Display', serif;
  font-size: 34px; color: var(--secondary);
  margin-bottom: 8px;
}
.tagline {
  color: var(--gray);
  margin-bottom: 25px;
}

.message {
  background: rgba(255,0,0,0.08);
  color: #d32f2f;
  padding: 12px;
  border-left: 4px solid #d32f2f;
  border-radius: 6px;
  margin-bottom: 15px;
  text-align: center;
}

.form-group { margin-bottom: 20px; }
label { font-weight: 600; display: block; margin-bottom: 8px; color: var(--secondary); }

.input-with-icon {
  position: relative;
}
.input-with-icon i {
  position: absolute; left: 15px; top: 50%;
  transform: translateY(-50%);
  color: var(--gray);
}
.input-with-icon input {
  width: 100%; padding: 14px 14px 14px 45px;
  border-radius: 10px;
  border: 1px solid #ddd;
  background: var(--light);
  transition: all 0.3s ease;
}
.input-with-icon input:focus {
  border-color: var(--primary);
  background: var(--white);
  box-shadow: 0 0 8px rgba(94,53,177,0.3);
  outline: none;
}

.forgot-password {
  text-align: right; margin-top: 6px;
}
.forgot-password a {
  color: var(--primary); text-decoration: none; font-size: 14px;
}
.forgot-password a:hover { text-decoration: underline; }

.btn-login {
  width: 100%; padding: 14px; border: none;
  border-radius: 10px;
  background: linear-gradient(135deg, var(--primary), var(--accent));
  color: #fff; font-weight: 600; font-size: 16px;
  margin-top: 15px;
  transition: all 0.4s ease;
  cursor: pointer;
}
.btn-login:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 25px rgba(94,53,177,0.4);
}

.register-link {
  text-align: center; margin-top: 25px; color: var(--gray);
}
.register-link a {
  color: var(--accent); text-decoration: none; font-weight: 600;
}
.register-link a:hover { text-decoration: underline; }

/* Right section */
.login-right {
  flex: 1.1;
  background: url('https://cdn.pixabay.com/photo/2021/09/06/03/39/artificial-intelligence-6601614_1280.jpg');
  background-size: cover;
  background-position: center;
  color: var(--white);
  display: flex; flex-direction: column;
  justify-content: center; align-items: center;
  padding: 50px; text-align: center;
  position: relative;
}

.login-right::after {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: linear-gradient(135deg, rgba(58, 230, 233, 0.85), rgba(218, 53, 180, 0.9));
  z-index: 0;
}

.login-right-content {
  position: relative; z-index: 2;
}

.login-right h2 {
  font-family: 'Playfair Display', serif;
  font-size: 30px;
  background: linear-gradient(45deg, #fff, #00e5ff);
  -webkit-background-clip: text;
  color: transparent;
  margin-bottom: 15px;
}
.login-right p {
  color: rgba(255,255,255,0.9);
  font-size: 16px;
  margin-bottom: 35px;
  max-width: 90%;
  line-height: 1.5;
}

.feature-item {
  display: flex; align-items: center;
  text-align: left;
  margin-bottom: 18px;
}
.feature-icon {
  width: 45px; height: 45px;
  background: rgba(255,255,255,0.15);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin-right: 15px;
  color: #00e5ff;
}
.feature-text h3 {
  font-size: 16px; margin-bottom: 4px; color: #fff;
}
.feature-text p {
  font-size: 13px; color: rgba(255,255,255,0.8);
}

.demo-account {
  margin-top: 25px; background: rgba(255,255,255,0.1);
  border-radius: 10px; padding: 15px; text-align: left;
}
.demo-account h4 { font-size: 16px; margin-bottom: 8px; }
.demo-account p { font-size: 13px; color: rgba(255,255,255,0.8); }

@media (max-width: 950px) {
  .login-container { flex-direction: column; width: 90%; height: auto; }
  .login-right { display: none; }
}
@media (max-width: 480px) {
  .login-left { padding: 35px 25px; }
  h1 { font-size: 26px; }
}
</style>
</head>

<body>
<div class="login-container">
  <div class="login-left">
    <div class="logo">
      <i class="fas fa-robot"></i>
      <div class="logo-text">IntelliView</div>
    </div>

    <h1>Welcome Back</h1>
    <p class="tagline">Sign in to continue your interview preparation journey</p>

    <?php if ($message != '') { echo "<div class='message'>$message</div>"; } ?>

    <form method="post">
      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-with-icon">
          <i class="fas fa-envelope"></i>
          <input type="email" id="email" name="email" required placeholder="Enter your email">
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-with-icon">
          <i class="fas fa-lock"></i>
          <input type="password" id="password" name="password" required placeholder="Enter your password">
        </div>
        <div class="forgot-password"><a href="forgot-password.php">Forgot password?</a></div>
      </div>

      <button type="submit" name="login" class="btn-login">Sign In</button>
    </form>

    <p class="register-link">Don't have an account? <a href="register.php">Create one here</a></p>
  </div>

  <div class="login-right">
    <div class="login-right-content">
      <h2>Master Every Interview with AI</h2>
      <p>Simulate real interview scenarios with our intelligent AI interviewer that analyzes your tone, confidence, and communication — providing actionable insights to improve your skills.</p>

      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-comments"></i></div>
        <div class="feature-text"><h3>Real-Time Feedback</h3><p>Get instant AI evaluation on your answers.</p></div>
      </div>

      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-user-check"></i></div>
        <div class="feature-text"><h3>Emotion Detection</h3><p>Understand your facial expressions and tone confidence.</p></div>
      </div>

      <div class="feature-item">
        <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
        <div class="feature-text"><h3>Personalized Reports</h3><p>Track your improvement through AI-generated analytics.</p></div>
      </div>

      
  </div>
</div>
</body>
</html>
