<?php
// In PHP, a session is a way to store information (variables) that can be used across multiple pages by the same user. 
// Unlike cookies, which are stored on the user’s browser, session data is stored on the server, 
// making it more secure and reliable. When a session is started using session_start(), 
// PHP generates a unique session ID for the user, which is usually saved as a cookie in the user’s browser. 
// This ID helps PHP identify the user’s data on the server during subsequent page requests. 
// Sessions are commonly used to manage user authentication, keep users logged in, 
// and store temporary data like shopping cart contents or form inputs. 
// Because session data is stored server-side, it is less vulnerable to tampering compared to client-side storage options.

// Start the session or resume the existing one
session_start();

// Include the database connection file (assumed to create $pdo variable)
require 'db.php';

// Check if both 'email' and 'password' POST variables are set
if (!isset($_POST['email'], $_POST['password'])) {
    // If either is missing, stop script and show an error message
    exit('Please fill all required fields!');
}

// Get the submitted email and remove any extra whitespace
$email = trim($_POST['email']);

// Get the submitted password as-is (do not trim passwords)
$password = $_POST['password'];

// Prepare a SQL statement to select the user's id, name, and hashed password by email
$stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = ?');

// Execute the statement with the provided email as parameter (prevents SQL injection)
$stmt->execute([$email]);

// Fetch the user's data from the database (returns false if no user found)
$user = $stmt->fetch();

// Check if a user was found AND if the submitted password matches the hashed password in DB
if ($user && password_verify($password, $user['password'])) {
    // If password is correct, store user info in session variables for later use
    $_SESSION['user_id'] = $user['id'];      // Save user ID in session
    $_SESSION['user_name'] = $user['name'];  // Save user name in session
    
    // Redirect user to a protected page (navbar.php) after successful login
    header('Location: navbar.php');
    exit; // Stop script execution after redirect
} else {
    // If login fails (user not found or password mismatch), show error and exit
    exit('Incorrect email or password.');
}
?>
