<!DOCTYPE html>
<html lang="en">
<head>
    <title>Event Management System | Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <section class="hero">
        <div class="container">
            
            <h1>Plan, Manage & Track <br> <span class="highlight">Events Effortlessly</span></h1>

            <section class="community-highlight" style="padding: 60px 20px; background-color: white; border-radius: 16px; margin-bottom: 50px;">
            <div class="community-flex" style="display: flex; gap: 40px; align-items: center; justify-content: space-between;">
                <div class="text-content" style="flex: 1;">
                    <h2>MUST HACKATHON EVENT 2025</h2>
                   
                </div>
                <div class="image-box" style="flex: 1.2;">
                    <img src="./assets/hero.PNG" alt="IT Students at MUST Event" style="width: 100%; height: auto; border-radius: 15px; box-shadow: 0 15px 30px rgba(0,0,0,0.1);">
                </div>
            </div>
            </section>

        </div>
    </section>

    <main class="container">
    <section class="features-section">
            <div class="header-content">
                    <h2>Everything You Need</h2>
                    <p>Powerful features to help you create and manage successful events.</p>
            </div>

            <div class="features-grid">
            <div class="feature-card">
                <div class="icon-box bg-teal">
                    <i class="icon">📅</i> </div>
                <h3>Event Management</h3>
                <p>Create, schedule, and manage events with an intuitive interface and powerful tools.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box bg-blue">
                    <i class="icon">👥</i>
                </div>
                <h3>Easy Registration</h3>
                <p>Streamlined registration process with capacity control and attendance tracking.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box bg-teal-dark">
                    <i class="icon">🔔</i>
                </div>
                <h3>Smart Notifications</h3>
                <p>Automated reminders, updates, and real-time notifications for all participants.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box bg-blue-dark">
                    <i class="icon">📊</i>
                </div>
                <h3>Insightful Reports</h3>
                <p>Generate detailed reports and analytics to measure event success.</p>
            </div>
        </div>
    </section>
    </main>
   <?php require_once 'footer.php'; ?>
</body>
</html>