<?php
// A donor offers to donate for a request, or withdraws the offer
require_once __DIR__ . '/../includes/functions.php';
$me = require_login('../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../requests.php');
}
check_csrf();

$requestId = (int) ($_POST['request_id'] ?? 0);
$action    = $_POST['action'] ?? '';

$st = db()->prepare('SELECT id, user_id, status FROM blood_requests WHERE id = ?');
$st->execute([$requestId]);
$r = $st->fetch();
if (!$r) {
    flash('danger', 'Request not found.');
    redirect('../requests.php');
}

if ($action === 'offer') {
    if ((int) $r['user_id'] === (int) $me['id']) {
        flash('warning', 'You cannot respond to your own request.');
    } elseif ($r['status'] !== 'Open') {
        flash('warning', 'This request is no longer open.');
    } else {
        $check = db()->prepare('SELECT id FROM responses WHERE request_id = ? AND donor_id = ?');
        $check->execute([$requestId, $me['id']]);
        if ($check->fetch()) {
            flash('info', 'You have already offered to donate for this request.');
        } else {
            $msg = mb_substr(trim($_POST['message'] ?? ''), 0, 255);
            $st = db()->prepare('INSERT INTO responses (request_id, donor_id, message, created_at) VALUES (?, ?, ?, ?)');
            $st->execute([$requestId, $me['id'], $msg ?: null, now()]);
            flash('success', 'Thank you! The requester can now see your offer and phone number.');
        }
    }
} elseif ($action === 'withdraw') {
    $st = db()->prepare('DELETE FROM responses WHERE request_id = ? AND donor_id = ?');
    $st->execute([$requestId, $me['id']]);
    flash('info', 'Your offer was withdrawn.');
}
redirect('../request_view.php?id=' . $requestId);
