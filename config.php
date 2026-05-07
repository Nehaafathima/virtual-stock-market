<?php
// auth.php
session_start();

function isLoggedIn() {
    // Check if all required session variables are set
    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['logged_in'])) {
        return false;
    }
    
    // Verify the logged_in flag is true
    if ($_SESSION['logged_in'] !== true) {
        return false;
    }
    
    // Optional: Add additional checks like IP validation
    if ($_SESSION['user_ip'] !== $_SERVER['REMOTE_ADDR']) {
        return false;
    }
    
    // Optional: Check last activity time (30 minute timeout)
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
        return false;
    }
    
    // Update last activity time
    $_SESSION['last_activity'] = time();
    
    return true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login5.php");
        exit();
    }
}
?>