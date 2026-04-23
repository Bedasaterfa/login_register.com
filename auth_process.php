<?php
session_start();
require_once('config.php');

/* ================= REGISTER ================= */

if (isset($_POST['register_btn'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'All fields are required!'
        ];
        $_SESSION['active_form'] = 'register';
        header('Location: index.php');
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check email using prepared statement
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {

        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Email is already registered!'
        ];
        $_SESSION['active_form'] = 'register';

    } else {

        // Insert user safely
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        $stmt->execute();

        $_SESSION['alerts'][] = [
            'type' => 'success',
            'message' => 'Registration successful!'
        ];
        $_SESSION['active_form'] = 'login';
    }

    header('Location: index.php');
    exit();
}

/* ================= LOGIN ================= */

if (isset($_POST['login_btn'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Get user safely
    $stmt = $conn->prepare("SELECT name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['name'] = $user['name'];

        $_SESSION['alerts'][] = [
            'type' => 'success',
            'message' => 'Login successful'
        ];

    } else {

        $_SESSION['alerts'][] = [
            'type' => 'error',
            'message' => 'Incorrect email or password'
        ];
        $_SESSION['active_form'] = 'login';
    }

    header('Location: index.php');
    exit();
}
?>