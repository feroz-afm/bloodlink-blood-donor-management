<?php
require_once __DIR__ . '/includes/functions.php';
if (current_user()) {
    redirect('dashboard.php');
}

$error = '';
$next = $_GET['next'] ?? $_POST['next'] ?? 'dashboard.php';
// only allow redirects to our own pages, e.g. "request_form.php?id=3"
if (!preg_match('/^[a-z_]+\.php(\?[A-Za-z0-9_=&%-]*)?$/', $next)) {
    $next = 'dashboard.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass  = $_POST['password'] ?? '';
    $st = db()->prepare('SELECT id, name, password_hash FROM users WHERE email = ?');
    $st->execute([$email]);
    $u = $st->fetch();
    if ($u && password_verify($pass, $u['password_hash'])) {
        login_user((int) $u['id']);
        flash('success', 'Welcome back, ' . $u['name'] . '!');
        redirect($next);
    }
    $error = 'Wrong email or password.';
}

$title = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="auth">
  <form class="card form narrow" method="post" novalidate data-validate>
    <h1>Log in</h1>
    <p class="muted">Demo account: <code>rahim@example.com</code> / <code>password123</code></p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <label>Email
      <input type="email" name="email" value="<?= old('email') ?>" required autofocus>
    </label>
    <label>Password
      <span class="pw"><input type="password" name="password" required><button type="button" class="pw-toggle" data-pw>👁</button></span>
    </label>
    <button class="btn btn-block">Log in</button>
    <p class="center muted">New here? <a href="register.php">Create an account</a></p>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
