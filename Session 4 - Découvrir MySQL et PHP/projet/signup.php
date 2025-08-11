<?php
session_start(); // Start or resume the session (not strictly necessary here, but useful if you want to log in user immediately)

// Include the database connection file (assumed to create $pdo variable)
require 'db.php';

// Simple validation: check if 'name', 'email', and 'password' fields are submitted via POST
if (!isset($_POST['name'], $_POST['email'], $_POST['password'])) {
    exit('Please fill all required fields!');
}

// Trim whitespace from the name and email inputs
$name = trim($_POST['name']);
$email = trim($_POST['email']);

// Get the raw password input (do not trim passwords)
$password = $_POST['password'];

// Check if the email already exists in the database to avoid duplicate accounts
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    exit('Email already registered!');
}

// Securely hash the password using PHP's default algorithm (currently bcrypt)
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert the new user record into the 'users' table with name, email, and hashed password
$stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
if ($stmt->execute([$name, $email, $hash])) {
    // If insertion is successful, redirect the user to the login page
    header('Location: login.html');
    exit;
} else {
    // If insertion fails, show an error message
    exit('Failed to register user.');
}
?>
