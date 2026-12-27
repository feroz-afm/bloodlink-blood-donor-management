<?php
// Create (no id) or Update (with ?id=) a blood request
require_once __DIR__ . '/includes/functions.php';
$me = require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$req = [
    'patient_name' => '', 'blood_group' => $me['blood_group'], 'bags' => 1, 'hospital' => '',
    'district' => $me['district'], 'needed_date' => date('Y-m-d', strtotime('+1 day')),
    'contact_phone' => $me['phone'], 'note' => '', 'status' => 'Open',
];

if ($id) {
    $st = db()->prepare('SELECT * FROM blood_requests WHERE id = ?');
    $st->execute([$id]);
    $found = $st->fetch();
    if (!$found) {
        flash('danger', 'Request not found.');
        redirect('dashboard.php');
    }
    if ((int) $found['user_id'] !== (int) $me['id']) {
        http_response_code(403);
        flash('danger', 'You can only edit your own requests.');
        redirect('request_view.php?id=' . $id);
    }
    $req = $found;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $data = [
        'patient_name'  => trim($_POST['patient_name'] ?? ''),
        'blood_group'   => $_POST['blood_group'] ?? '',
        'bags'          => (int) ($_POST['bags'] ?? 0),
        'hospital'      => trim($_POST['hospital'] ?? ''),
        'district'      => $_POST['district'] ?? '',
        'needed_date'   => $_POST['needed_date'] ?? '',
        'contact_phone' => trim($_POST['contact_phone'] ?? ''),
        'note'          => trim($_POST['note'] ?? ''),
        'status'        => $id ? ($_POST['status'] ?? 'Open') : 'Open',
    ];

    if (mb_strlen($data['patient_name']) < 2)              $errors['patient_name'] = 'Enter the patient name.';
    if (!in_array($data['blood_group'], BLOOD_GROUPS, true)) $errors['blood_group'] = 'Choose a blood group.';
    if ($data['bags'] < 1 || $data['bags'] > 10)            $errors['bags'] = 'Bags must be between 1 and 10.';
    if (mb_strlen($data['hospital']) < 3)                  $errors['hospital'] = 'Enter the hospital name.';
    if (!in_array($data['district'], DISTRICTS, true))     $errors['district'] = 'Choose a district.';
    if (!valid_date($data['needed_date']))                 $errors['needed_date'] = 'Choose a valid date.';
    elseif (!$id && $data['needed_date'] < date('Y-m-d'))  $errors['needed_date'] = 'The date cannot be in the past.';
    if (!valid_phone($data['contact_phone']))              $errors['contact_phone'] = 'Use an 11-digit number, e.g. 01712345678.';
    if (!in_array($data['status'], STATUSES, true))        $errors['status'] = 'Choose a status.';
    if (mb_strlen($data['note']) > 1000)                   $errors['note'] = 'Note is too long (max 1000 characters).';

    if (!$errors) {
        if ($id) {
            $st = db()->prepare('UPDATE blood_requests SET patient_name=?, blood_group=?, bags=?, hospital=?, district=?,
                                 needed_date=?, contact_phone=?, note=?, status=?, updated_at=? WHERE id=? AND user_id=?');
            $st->execute([$data['patient_name'], $data['blood_group'], $data['bags'], $data['hospital'], $data['district'],
                          $data['needed_date'], $data['contact_phone'], $data['note'] ?: null, $data['status'], now(), $id, $me['id']]);
            flash('success', 'Request updated.');
        } else {
            $st = db()->prepare('INSERT INTO blood_requests (user_id, patient_name, blood_group, bags, hospital, district,
                                 needed_date, contact_phone, note, status, created_at, updated_at)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $st->execute([$me['id'], $data['patient_name'], $data['blood_group'], $data['bags'], $data['hospital'], $data['district'],
                          $data['needed_date'], $data['contact_phone'], $data['note'] ?: null, 'Open', now(), now()]);
            $id = (int) db()->lastInsertId();
            flash('success', 'Your blood request is live. Donors can now respond.');
        }
        redirect('request_view.php?id=' . $id);
    }
    $req = array_merge($req, $data);
}

$title = $id ? 'Edit request' : 'New blood request';
require __DIR__ . '/includes/header.php';
$err = fn($k) => isset($errors[$k]) ? '<small class="err">' . e($errors[$k]) . '</small>' : '';
?>
<div class="auth">
  <form class="card form" method="post" novalidate data-validate>
    <h1><?= $id ? 'Edit blood request' : 'Post a blood request' ?></h1>
    <?= csrf_field() ?>
    <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
    <label>Patient name
      <input name="patient_name" value="<?= e($req['patient_name']) ?>" required minlength="2"><?= $err('patient_name') ?>
    </label>
    <div class="row">
      <label>Blood group
        <select name="blood_group" required><?= options(BLOOD_GROUPS, $req['blood_group'], 'Select') ?></select><?= $err('blood_group') ?>
      </label>
      <label>Bags needed
        <input type="number" name="bags" min="1" max="10" value="<?= (int) $req['bags'] ?>" required><?= $err('bags') ?>
      </label>
    </div>
    <label>Hospital
      <input name="hospital" value="<?= e($req['hospital']) ?>" required minlength="3"><?= $err('hospital') ?>
    </label>
    <div class="row">
      <label>District
        <select name="district" required><?= options(DISTRICTS, $req['district'], 'Select') ?></select><?= $err('district') ?>
      </label>
      <label>Needed by
        <input type="date" name="needed_date" value="<?= e($req['needed_date']) ?>" <?= $id ? '' : 'min="' . date('Y-m-d') . '"' ?> required><?= $err('needed_date') ?>
      </label>
    </div>
    <div class="row">
      <label>Contact phone
        <input name="contact_phone" value="<?= e($req['contact_phone']) ?>" required pattern="01[3-9][0-9]{8}"><?= $err('contact_phone') ?>
      </label>
      <?php if ($id): ?>
      <label>Status
        <select name="status"><?= options(STATUSES, $req['status']) ?></select><?= $err('status') ?>
      </label>
      <?php endif; ?>
    </div>
    <label>Note (optional)
      <textarea name="note" rows="3" maxlength="1000" data-count><?= e($req['note']) ?></textarea><?= $err('note') ?>
    </label>
    <div class="btn-row">
      <button class="btn"><?= $id ? 'Save changes' : 'Post request' ?></button>
      <a class="btn btn-outline" href="<?= $id ? 'request_view.php?id=' . $id : 'dashboard.php' ?>">Cancel</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
