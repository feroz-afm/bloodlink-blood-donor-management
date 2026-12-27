<?php
require_once __DIR__ . '/includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
$st = db()->prepare('SELECT r.*, u.name AS posted_by, u.phone AS poster_phone
                     FROM blood_requests r JOIN users u ON u.id = r.user_id WHERE r.id = ?');
$st->execute([$id]);
$r = $st->fetch();
if (!$r) {
    http_response_code(404);
    $title = 'Not found';
    require __DIR__ . '/includes/header.php';
    echo '<div class="card empty"><h2>Request not found</h2><p><a href="requests.php">Back to requests</a></p></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$me = current_user();
$isOwner = $me && (int) $me['id'] === (int) $r['user_id'];

$st = db()->prepare('SELECT x.*, u.name, u.phone, u.blood_group, u.district
                     FROM responses x JOIN users u ON u.id = x.donor_id
                     WHERE x.request_id = ? ORDER BY x.created_at ASC');
$st->execute([$id]);
$responses = $st->fetchAll();

$myResponse = null;
if ($me) {
    foreach ($responses as $x) {
        if ((int) $x['donor_id'] === (int) $me['id']) $myResponse = $x;
    }
}

$title = $r['patient_name'];
require __DIR__ . '/includes/header.php';
?>
<p><a href="requests.php">← All requests</a></p>
<div class="detail">
  <div class="card">
    <div class="req-top"><span class="group-pill lg"><?= e($r['blood_group']) ?></span><?= status_badge($r['status']) ?></div>
    <h1><?= e($r['patient_name']) ?></h1>
    <dl class="facts">
      <dt>Bags needed</dt><dd><?= (int) $r['bags'] ?></dd>
      <dt>Hospital</dt><dd><?= e($r['hospital']) ?></dd>
      <dt>District</dt><dd><?= e($r['district']) ?></dd>
      <dt>Needed by</dt><dd><?= nice_date($r['needed_date']) ?></dd>
      <dt>Contact</dt><dd><a href="tel:<?= e($r['contact_phone']) ?>"><?= e($r['contact_phone']) ?></a></dd>
      <dt>Posted by</dt><dd><?= e($r['posted_by']) ?> on <?= nice_date($r['created_at']) ?></dd>
      <?php if ($r['note']): ?><dt>Note</dt><dd><?= nl2br(e($r['note'])) ?></dd><?php endif; ?>
    </dl>

    <?php if ($isOwner): ?>
      <div class="btn-row">
        <a class="btn btn-outline" href="request_form.php?id=<?= (int) $r['id'] ?>">Edit request</a>
        <form method="post" action="actions/request_delete.php" class="inline" data-confirm="Delete this request permanently?">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
          <button class="btn btn-danger">Delete</button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <aside class="card">
    <h2>Donors who responded (<?= count($responses) ?>)</h2>
    <?php if (!$responses): ?><p class="muted">No donor has responded yet.</p><?php endif; ?>
    <ul class="responders">
      <?php foreach ($responses as $x): ?>
        <li>
          <b><?= e($x['name']) ?></b> <span class="group-pill sm"><?= e($x['blood_group']) ?></span>
          <span class="muted small"><?= e($x['district']) ?> · <?= nice_date($x['created_at']) ?></span>
          <?php if ($x['message']): ?><p><?= e($x['message']) ?></p><?php endif; ?>
          <?php if ($isOwner): ?><p>📞 <a href="tel:<?= e($x['phone']) ?>"><?= e($x['phone']) ?></a></p><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>

    <?php if (!$me): ?>
      <p><a class="btn btn-block" href="login.php?next=<?= urlencode('request_view.php?id=' . $r['id']) ?>">Log in to respond</a></p>
    <?php elseif (!$isOwner && $r['status'] === 'Open'): ?>
      <?php if ($myResponse): ?>
        <form method="post" action="actions/respond.php" data-confirm="Withdraw your offer?">
          <?= csrf_field() ?><input type="hidden" name="request_id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="action" value="withdraw">
          <button class="btn btn-outline btn-block">Withdraw my offer</button>
        </form>
      <?php else: ?>
        <form method="post" action="actions/respond.php" class="form">
          <?= csrf_field() ?><input type="hidden" name="request_id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="action" value="offer">
          <?php if ($me['blood_group'] !== $r['blood_group']): ?>
            <p class="warn small">Your blood group (<?= e($me['blood_group']) ?>) is different from the requested group.</p>
          <?php endif; ?>
          <label>Message to the requester (optional)
            <input name="message" maxlength="255" placeholder="e.g. I can come tomorrow at 10 AM">
          </label>
          <button class="btn btn-block">🩸 I can donate</button>
        </form>
      <?php endif; ?>
    <?php elseif ($r['status'] !== 'Open'): ?>
      <p class="muted">This request is <?= e(strtolower($r['status'])) ?> and no longer takes responses.</p>
    <?php endif; ?>
  </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
