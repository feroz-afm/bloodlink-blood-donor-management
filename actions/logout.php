<?php
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $_SESSION = [];                 // forget the logged-in user
    session_regenerate_id(true);    // new session id, old one destroyed
    flash('success', 'You have been logged out.');
}
redirect('../index.php');
