<?php
// Google OAuth Callback Handler
session_start();
include '../config.php';
include '../config_google.php';

// Remove the Google API client library requirement
// We'll use the same direct HTTP approach as in google_login.php

if (isset($_GET['code'])) {
    // For Google Sign-In with authorization code flow, we would typically exchange the code for an access token
    // But for simplicity, we'll redirect back to login page which uses the newer Google Identity Services
    header('Location: ../login.php?google_error=unsupported_flow');
    exit;
} else {
    // If no code parameter, redirect to login
    header('Location: ../login.php');
    exit;
}
?>