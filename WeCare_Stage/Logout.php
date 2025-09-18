<?php
session_start();
include('Db_connection.php');

if (isset($_SESSION['user_id']) && isset($_SESSION['email'])) {
    // Get the blocked email (with _ prefix)
    $blocked_email = '_' . $_SESSION['email'];
    
    // Find and unblock the email by removing _ prefix
    $stmt = $dbh->prepare("UPDATE wecare.users SET email = ? WHERE email = ?");
    $stmt->execute([$_SESSION['email'], $blocked_email]);
    
    // Destroy the session
    session_destroy();
}

header("Location: Homepage.php");
exit;
?>