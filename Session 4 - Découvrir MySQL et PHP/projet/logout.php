<?php
    // Start or resume the current session
    session_start();

    // Destroy all session data to log the user out
    session_destroy();

    // Redirect the user to the login page after logout
    header('Location: login.html');

    // Stop executing the script after redirecting
    exit;
?>
