<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MUST-EMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">MUST-EMS</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="calendar.php">Calendar</a></li>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <li><a href="login.php" class="btn-login">Login</a></li>
        <?php else: ?>
            <li>Hello, <?php echo $_SESSION['name']; ?>!</li>
            <li><a href="logout.php" class="btn-login">Logout</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
<div class="auth-wrapper">
<div class="auth-form-side">
    <div class="tab-container">
        <button id="signin-tab" class="tab-btn active" onclick="switchTab('signin')">Sign In</button>
        <button id="signup-tab" class="tab-btn" onclick="switchTab('signup')">Sign Up</button>
    </div>

    <div class="form-box">
        <h2 id="form-title">Welcome back</h2>
        <p class="subtitle" id="form-subtitle">Sign in to your account to continue</p>

        <form id="auth-form" method="POST" action="auth.php">
            <div id="additional-fields"></div>

            <div class="input-field">
                <label>Email</label>
                <div class="input-inner">
                    <span class="prefix">✉</span>
                    <input type="email" name="email" placeholder="Enter Your Email" required>
                </div>
            </div>

            <div class="input-field">
                <label>Password</label>
                <div class="input-inner">
                    <span class="prefix">🔒</span>
                    <input type="password" name="password" placeholder="Enter Password" required>
                </div>
            </div>

            <div class="radio-section">
                <p id="role-label">Sign in as</p>
                <div class="radio-options">
                    <label><input type="radio" name="role" value="participant" checked> Participant</label>
                    <label><input type="radio" name="role" value="admin"> Administrator</label>
                </div>
            </div>

            <button type="submit" class="btn-submit" id="submit-text" name="action" value="signin">Sign In &rarr;</button>
        </form>
    </div>
</div>

<div class="auth-brand-side">
    <div class="brand-content">
        <div class="brand-logo-box">📅</div>
        <h1>Manage Events Like a Pro</h1>
        <p>Create, organize, and track all your events in one powerful platform designed for modern event management.</p>
    </div>
</div>
</div>
</main>

<script src="script.js"></script>
<?php require_once 'footer.php'; ?>
</body>
</html>