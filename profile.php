<?php
// Read / Update / Delete the logged-in user's own account
require_once __DIR__ . '/includes/functions.php';
$me = require_login();
$errors = [];
$pwErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'profile') {
        $name     = trim($_POST['name'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $group    = $_POST['blood_group'] ?? '';
        $district = $_POST['district'] ?? '';
        $isDonor  = isset($_POST['is_donor']) ? 1 : 0;
        $last     = trim($_POST['last_donation'] ?? '');

        if (mb_strlen($name) < 3)                      $errors['name'] = 'Name must be at least 3 characters.';
        if (!valid_phone($phone))                      $errors['phone'] = 'Use an 11-digit number, e.g. 01712345678.';
        if (!in_array($group, BLOOD_GROUPS, true))     $errors['blood_group'] = 'Choose a blood group.';
        if (!in_array($district, DISTRICTS, true))     $errors['district'] = 'Choose a district.';
        if ($last !== '' && (!valid_date($last) || $last > date('Y-m-d'))) $errors['last_donation'] = 'Enter a valid past date.';

        if (!$errors) {
            $st = db()->prepare('UPDATE users SET name=?, phone=?, blood_group=?, district=?, is_donor=?, last_donation=? WHERE id=?');
            $st->execute([$name, $phone, $group, $district, $isDonor, $last ?: null, $me['id']]);
            flash('success', 'Profile updated.');
            redirect('profile.php');
        }
    } elseif ($action === 'password') {
        $cur = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        if (!password_verify($cur, $me['password_hash'])) $pwErrors['current'] = 'Current password is wrong.';
        if (strlen($new) < 6)                              $pwErrors['new'] = 'New password must be at least 6 characters.';
        if (!$pwErrors) {
            $st = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $st->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
            flash('success', 'Password changed.');
            redirect('profile.php');
        }
    } elseif ($action === 'delete') {
        if (!password_verify($_POST['confirm_password'] ?? '', $me['password_hash'])) {
            flash('danger', 'Password did not match. Account not deleted.');
            redirect('profile.php');
        }
        // requests and responses are removed automatically by ON DELETE CASCADE
        $st = db()->prepare('DELETE FROM users WHERE id = ?');
        $st->execute([$me['id']]);
        $_SESSION = [];
        session_regenerate_id(true);
        flash('success', 'Your account and all your data were deleted.');
        redirect('index.php');
    }
}

$v = fn($k) => e($_POST[$k] ?? $me[$k] ?? '');
$err = fn($a, $k) => isset($a[$k]) ? '<small class="err">' . e($a[$k]) . '</small>' : '';
$title = 'My Profile';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head"><div><h1>My profile</h1><p class="muted">Member since <?= nice_date($me['created_at']) ?> · <?= e($me['email']) ?></p></div></div>

<div class="detail">
  <form class="card form" method="post" novalidate data-validate>
    <h2>Personal information</h2>
    <?= csrf_field() ?><input type="hidden" name="action" value="profile">
    <label>Full name <input name="name" value="<?= $v('name') ?>" required minlength="3"><?= $err($errors, 'name') ?></label>
    <label>Phone <input name="phone" value="<?= $v('phone') ?>" required pattern="01[3-9][0-9]{8}"><?= $err($errors, 'phone') ?></label>
    <div class="row">
      <label>Blood group <select name="blood_group"><?= options(BLOOD_GROUPS, $_POST['blood_group'] ?? $me['blood_group']) ?></select><?= $err($errors, 'blood_group') ?></label>
      <label>District <select name="district"><?= options(DISTRICTS, $_POST['district'] ?? $me['district']) ?></select><?= $err($errors, 'district') ?></label>
    </div>
    <label>Last donation date (leave empty if never)
      <input type="date" name="last_donation" value="<?= $v('last_donation') ?>" max="<?= date('Y-m-d') ?>"><?= $err($errors, 'last_donation') ?>
    </label>
    <label class="check"><input type="checkbox" name="is_donor" value="1" <?= ($_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['is_donor']) : $me['is_donor']) ? 'checked' : '' ?>> Show me in donor search</label>
    <button class="btn">Save profile</button>
  </form>

  <div>
    <form class="card form" method="post" novalidate>
      <h2>Change password</h2>
      <?= csrf_field() ?><input type="hidden" name="action" value="password">
      <label>Current password <input type="password" name="current_password" required><?= $err($pwErrors, 'current') ?></label>
      <label>New password <input type="password" name="new_password" required minlength="6"><?= $err($pwErrors, 'new') ?></label>
      <button class="btn btn-outline">Change password</button>
    </form>

    <form class="card form danger-zone" method="post" data-confirm="This deletes your account, your requests and your offers. Continue?">
      <h2>Delete account</h2>
      <p class="muted small">All your requests and donor responses will be removed.</p>
      <?= csrf_field() ?><input type="hidden" name="action" value="delete">
      <label>Type your password to confirm <input type="password" name="confirm_password" required></label>
      <button class="btn btn-danger">Delete my account</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
