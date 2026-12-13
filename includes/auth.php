<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: /Web_Dashboard_Student/login.php');
        exit;
    }
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: /Web_Dashboard_Student/pages/dashboard.php');
        exit;
    }
}
?>