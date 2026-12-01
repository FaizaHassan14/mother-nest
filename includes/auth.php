<?php
// login sessions live here
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// who is logged in now, or null if nobody is
function current_user() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

// send a visitor to the login page if they are not logged in
function require_login() {
    $user = current_user();
    if (!$user) {
        header('Location: login.php');
        exit;
    }
    return $user;
}

// only let these roles in, e.g. require_role('doctor') or require_role('doctor', 'admin')
function require_role(...$roles) {
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        header('Location: login.php');
        exit;
    }
    return $user;
}

// save a user in the session after login
function login_user($user) {
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'full_name' => $user['full_name'],
        'role' => $user['role'],
        'facility_id' => $user['facility_id'] ? (int)$user['facility_id'] : null,
    ];
}
