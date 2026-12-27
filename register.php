<?php
require_once __DIR__ . '/includes/functions.php';
if (current_user()) {
    redirect('dashboard.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name     = trim($_POST['name'] ?? '');
    $email    = strtolower(trim($_POST['email'] ?? ''));
    $phone    = trim($_POST['phone'] ?? '');
    $group    = $_POST['blood_group'] ?? '';
    $district = $_POST['district'] ?? '';
    $isDonor  = isset($_POST['is_donor']) ? 1 : 0;
    $pass     = $_POST['password'] ?? '';
    $pass2    = $_POST['password_confirm'] ?? '';

    if (mb_strlen($name) < 3)                         $errors['name'] = 'Name must be at least 3 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))   $errors['email'] = 'Enter a valid email address.';
    if (!valid_phone($phone))                         $errors['phone'] = 'Use an 11-digit Bangladeshi number, e.g. 01712345678.';
    if (!in_array($group, BLOOD_GROUPS, true))        $errors['blood_group'] = 'Choose your blood group.';
    if (!in_array($district, DISTRICTS, true))        $errors['district'] = 'Choose your district.';
    if (strlen($pass) < 6)                            $errors['password'] = 'Password must be at least 6 characters.';
    if ($pass !== $pass2)                             $errors['password_confirm'] = 'Passwords do not match.';

    if (!$errors) {
        $st = db()->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors['email'] = 'An account with this email already exists.';
        }
    }

    if (!$errors) {
        $st = db()->prepare('INSERT INTO users (name, email, password_hash, phone, blood_group, district, is_donor, created_at)
                             VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $phone, $group, $district, $isDonor, now()]);
        login_user((int) db()->lastInsertId());
        flash('success', 'Welcome to BloodLink, ' . $name . '! Your account is ready.');
        redirect('dashboard.php');
    }
}

$title = 'Register';
require __DIR__ . '/includes/header.php';
?>
<div class="auth">
  <form class="card form" method="post" novalidate data-validate>
    <h1>Create an account</h1>
    <p class="muted">Join as a donor or to post blood requests.</p>
    <?= csrf_field() ?>
    <label>Full name
      <input name="name" value="<?= old('name') ?>" required minlength="3">
      <?php if (isset($errors['name'])): ?><small class="err"><?= e($errors['name']) ?></small><?php endif; ?>
    </label>
    <div class="row">
      <label>Email
        <input type="email" name="email" value="<?= old('email') ?>" required>
        <?php if (isset($errors['email'])): ?><small class="err"><?= e($errors['email']) ?></small><?php endif; ?>
      </label>
      <label>Phone
        <input name="phone" value="<?= old('phone') ?>" required pattern="01[3-9][0-9]{8}" placeholder="01XXXXXXXXX">
        <?php if (isset($errors['phone'])): ?><small class="err"><?= e($errors['phone']) ?></small><?php endif; ?>
      </label>
    </div>
    <div class="row">
      <label>Blood group
        <select name="blood_group" required><?= options(BLOOD_GROUPS, $_POST['blood_group'] ?? null, 'Select') ?></select>
        <?php if (isset($errors['blood_group'])): ?><small class="err"><?= e($errors['blood_group']) ?></small><?php endif; ?>
      </label>
      <label>District
        <select name="district" required><?= options(DISTRICTS, $_POST['district'] ?? null, 'Select') ?></select>
        <?php if (isset($errors['district'])): ?><small class="err"><?= e($errors['district']) ?></small><?php endif; ?>
      </label>
    </div>
    <div class="row">
      <label>Password
        <span class="pw"><input type="password" name="password" required minlength="6"><button type="button" class="pw-toggle" data-pw>👁</button></span>
        <?php if (isset($errors['password'])): ?><small class="err"><?= e($errors['password']) ?></small><?php endif; ?>
      </label>
      <label>Confirm password
        <input type="password" name="password_confirm" required minlength="6">
        <?php if (isset($errors['password_confirm'])): ?><small class="err"><?= e($errors['password_confirm']) ?></small><?php endif; ?>
      </label>
    </div>
    <label class="check"><input type="checkbox" name="is_donor" value="1" <?= ($_SERVER['REQUEST_METHOD'] !== 'POST' || isset($_POST['is_donor'])) ? 'checked' : '' ?>> I am willing to donate blood (show me in donor search)</label>
    <button class="btn btn-block">Register</button>
    <p class="center muted">Already have an account? <a href="login.php">Log in</a></p>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
