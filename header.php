<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="logo">MUST-EMS</div>
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="calendar.php">Calendar</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="admin.php">Admin Panel</a></li>
            <?php else: ?>
                <li><a href="participant.php">Dashboard</a></li>
            <?php endif; ?>
            <li><a href="logout.php" class="btn-login">Logout</a></li>
        <?php else: ?>
            <li><a href="login.php" class="btn-login">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
