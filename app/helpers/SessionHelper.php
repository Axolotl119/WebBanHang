<?php
class SessionHelper {

    // Check if the user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['username']);
    }

    // Check if the user is an admin
    public static function isAdmin() {
        // Ensure the session variable 'user_role' exists and the user is an admin
        return isset($_SESSION['username']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    // Optional: A function to start the session if not already started
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }
}
?>
