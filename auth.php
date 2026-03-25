<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action']; // "signin" or "signup"
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // ---------------------------
    // SIGN UP LOGIC
    // ---------------------------
    if ($action === 'signup') {
        $full_name = $_POST['full_name'];

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            echo "Email already registered. <a href='login.php'>Go back</a>";
            exit();
        }

        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $hashed, $role);
        if ($stmt->execute()) {
            echo "Registration successful. <a href='login.php'>Login here</a>";
        } else {
            echo "Error registering user.";
        }
        exit();
    }

    // ---------------------------
   // ---------------------------
// SIGN IN LOGIC
// ---------------------------
if ($action === 'signin') {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "Email not registered. <a href='login.php'>Go back</a>";
        exit();
    }

    $user = $result->fetch_assoc();

    // Verify password and role
    if (password_verify($password, $user['password']) && $user['role'] === $role) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        // 🔥 ROLE-BASED REDIRECTION
        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: participant.php");
        }

        exit();
    } else {
        echo "Incorrect password or role. <a href='login.php'>Go back</a>";
        exit();
    }
}
}
?>