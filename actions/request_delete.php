<?php
// Delete a blood request (owner only, POST + CSRF)
require_once __DIR__ . '/../includes/functions.php';
$me = require_login('../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../dashboard.php');
}
check_csrf();

$id = (int) ($_POST['id'] ?? 0);
$st = db()->prepare('DELETE FROM blood_requests WHERE id = ? AND user_id = ?');
$st->execute([$id, $me['id']]);

if ($st->rowCount()) {
    flash('success', 'Request deleted.');
} else {
    flash('danger', 'You can only delete your own requests.');
}
redirect('../dashboard.php');
