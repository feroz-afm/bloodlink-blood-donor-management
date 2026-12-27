<?php
require_once __DIR__ . '/functions.php';
$me = current_user();
$page = basename($_SERVER['SCRIPT_NAME']);
$nav = function (string $file, string $label) use ($page) {
    $active = $page === $file ? ' class="active"' : '';
    return '<a href="' . $file . '"' . $active . '>' . $label . '</a>';
};
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(($title ?? '') ? $title . ' · ' . APP_NAME : APP_NAME . ' — Find blood donors fast') ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container nav-wrap">
    <a href="index.php" class="brand"><span class="drop">🩸</span> Blood<b>Link</b></a>
    <button class="nav-toggle" aria-label="Menu" data-toggle-nav>☰</button>
    <nav class="nav" id="nav">
      <?= $nav('index.php', 'Home') ?>
      <?= $nav('requests.php', 'Requests') ?>
      <?= $nav('donors.php', 'Find Donors') ?>
      <?php if ($me): ?>
        <?= $nav('dashboard.php', 'Dashboard') ?>
        <?= $nav('profile.php', 'Profile') ?>
        <a href="request_form.php" class="btn btn-sm">+ New Request</a>
        <form method="post" action="actions/logout.php" class="inline"><?= csrf_field() ?><button class="link-btn">Logout</button></form>
      <?php else: ?>
        <?= $nav('login.php', 'Login') ?>
        <a href="register.php" class="btn btn-sm">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php foreach (take_flashes() as $f): ?>
  <div class="alert alert-<?= e($f['type']) ?>" data-autohide><?= e($f['text']) ?></div>
<?php endforeach; ?>
