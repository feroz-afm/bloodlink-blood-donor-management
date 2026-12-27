<?php
require_once __DIR__ . '/includes/functions.php';
$me = require_login();
$pdo = db();

// requests I posted, with how many donors responded
$st = $pdo->prepare('SELECT r.*, (SELECT COUNT(*) FROM responses x WHERE x.request_id = r.id) AS responders
                     FROM blood_requests r WHERE r.user_id = ? ORDER BY r.created_at DESC');
$st->execute([$me['id']]);
$mine = $st->fetchAll();

// requests I offered to donate for
$st = $pdo->prepare('SELECT r.id, r.patient_name, r.blood_group, r.hospital, r.district, r.needed_date, r.status, x.created_at AS responded_at
                     FROM responses x JOIN blood_requests r ON r.id = x.request_id
                     WHERE x.donor_id = ? ORDER BY x.created_at DESC');
$st->execute([$me['id']]);
$offers = $st->fetchAll();

// open requests that match my blood group and district (only if I am a donor)
$matches = [];
if ($me['is_donor']) {
    $st = $pdo->prepare("SELECT * FROM blood_requests
                         WHERE status = 'Open' AND blood_group = ? AND district = ? AND user_id <> ?
                         ORDER BY needed_date ASC LIMIT 5");
    $st->execute([$me['blood_group'], $me['district'], $me['id']]);
    $matches = $st->fetchAll();
}

$title = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div>
    <h1>Hello, <?= e($me['name']) ?> 👋</h1>
    <p class="muted">Blood group <b><?= e($me['blood_group']) ?></b> · <?= e($me['district']) ?> ·
      <?php if ($me['is_donor']): ?>
        <?= donor_available($me['last_donation']) ? '<span class="ok">Available to donate</span>' : '<span class="warn">Not eligible yet (last donation ' . nice_date($me['last_donation']) . ')</span>' ?>
      <?php else: ?>Not listed as a donor<?php endif; ?>
    </p>
  </div>
  <a href="request_form.php" class="btn">+ New blood request</a>
</div>

<div class="stats small">
  <div class="stat"><b><?= count($mine) ?></b><span>My requests</span></div>
  <div class="stat"><b><?= array_sum(array_column($mine, 'responders')) ?></b><span>Donors responded to me</span></div>
  <div class="stat"><b><?= count($offers) ?></b><span>Times I offered to donate</span></div>
</div>

<?php if ($matches): ?>
<section>
  <h2>Requests that match you (<?= e($me['blood_group']) ?> in <?= e($me['district']) ?>)</h2>
  <div class="grid">
    <?php foreach ($matches as $r): ?>
      <a class="card req-card" href="request_view.php?id=<?= (int) $r['id'] ?>">
        <span class="group-pill"><?= e($r['blood_group']) ?></span>
        <h3><?= e($r['patient_name']) ?></h3>
        <p><?= e($r['hospital']) ?></p>
        <p class="muted">Needed by <?= nice_date($r['needed_date']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section>
  <h2>My blood requests</h2>
  <?php if (!$mine): ?>
    <div class="card empty">You have not posted any request yet. <a href="request_form.php">Post one now</a>.</div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Patient</th><th>Group</th><th>Bags</th><th>Hospital</th><th>Needed by</th><th>Status</th><th>Responses</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($mine as $r): ?>
      <tr>
        <td><a href="request_view.php?id=<?= (int) $r['id'] ?>"><?= e($r['patient_name']) ?></a></td>
        <td><span class="group-pill sm"><?= e($r['blood_group']) ?></span></td>
        <td><?= (int) $r['bags'] ?></td>
        <td><?= e($r['hospital']) ?>, <?= e($r['district']) ?></td>
        <td><?= nice_date($r['needed_date']) ?></td>
        <td><?= status_badge($r['status']) ?></td>
        <td><?= (int) $r['responders'] ?></td>
        <td class="actions">
          <a href="request_view.php?id=<?= (int) $r['id'] ?>">View</a>
          <a href="request_form.php?id=<?= (int) $r['id'] ?>">Edit</a>
          <form method="post" action="actions/request_delete.php" class="inline" data-confirm="Delete this request permanently?">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button class="link-btn danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>

<section>
  <h2>Requests I offered to donate for</h2>
  <?php if (!$offers): ?>
    <div class="card empty">No offers yet. Browse <a href="requests.php">open requests</a>.</div>
  <?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Patient</th><th>Group</th><th>Hospital</th><th>Needed by</th><th>Status</th><th>Offered on</th></tr></thead>
    <tbody>
    <?php foreach ($offers as $r): ?>
      <tr>
        <td><a href="request_view.php?id=<?= (int) $r['id'] ?>"><?= e($r['patient_name']) ?></a></td>
        <td><span class="group-pill sm"><?= e($r['blood_group']) ?></span></td>
        <td><?= e($r['hospital']) ?>, <?= e($r['district']) ?></td>
        <td><?= nice_date($r['needed_date']) ?></td>
        <td><?= status_badge($r['status']) ?></td>
        <td><?= nice_date($r['responded_at']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
