<?php
session_start();

// Check if user is logged in
function check_login()
{
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: /login.php");
        exit;
    }
}

// Function to sanitize input
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}
?>