<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // Redirect to home page
    header("Location: home.php");
    exit();
} else {
    // Redirect to login page
    header("Location: login.php");
    exit();
}
?>
