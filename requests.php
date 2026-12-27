<?php
require_once __DIR__ . '/includes/functions.php';

$group    = in_array($_GET['group'] ?? '', BLOOD_GROUPS, true) ? $_GET['group'] : '';
$district = in_array($_GET['district'] ?? '', DISTRICTS, true) ? $_GET['district'] : '';
$status   = in_array($_GET['status'] ?? '', STATUSES, true) ? $_GET['status'] : (isset($_GET['status']) ? '' : 'Open');
$q        = trim($_GET['q'] ?? '');

$where = [];
$args  = [];
if ($group !== '')    { $where[] = 'r.blood_group = ?'; $args[] = $group; }
if ($district !== '') { $where[] = 'r.district = ?';    $args[] = $district; }
if ($status !== '')   { $where[] = 'r.status = ?';      $args[] = $status; }
if ($q !== '')        { $where[] = '(r.patient_name LIKE ? OR r.hospital LIKE ?)'; $args[] = "%$q%"; $args[] = "%$q%"; }
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$perPage = 9;
$st = db()->prepare("SELECT COUNT(*) FROM blood_requests r $sqlWhere");
$st->execute($args);
$total = (int) $st->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$pageNo = min($pages, max(1, (int) ($_GET['page'] ?? 1)));
$offset = ($pageNo - 1) * $perPage;

$st = db()->prepare("SELECT r.*, u.name AS posted_by,
                       (SELECT COUNT(*) FROM responses x WHERE x.request_id = r.id) AS responders
                     FROM blood_requests r JOIN users u ON u.id = r.user_id
                     $sqlWhere ORDER BY r.needed_date ASC, r.id DESC LIMIT $perPage OFFSET $offset");
$st->execute($args);
$rows = $st->fetchAll();

$qs = function (int $p) use ($group, $district, $status, $q) {
    return '?' . http_build_query(['group' => $group, 'district' => $district, 'status' => $status, 'q' => $q, 'page' => $p]);
};

$title = 'Blood Requests';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div><h1>Blood requests</h1><p class="muted"><?= $total ?> request(s) found</p></div>
  <a href="request_form.php" class="btn">+ New request</a>
</div>

<form class="card filters" method="get" data-autosubmit>
  <input name="q" value="<?= e($q) ?>" placeholder="Search patient or hospital…">
  <select name="group"><?= options(BLOOD_GROUPS, $group, 'All groups') ?></select>
  <select name="district"><?= options(DISTRICTS, $district, 'All districts') ?></select>
  <select name="status"><?= options(STATUSES, $status, 'All statuses') ?></select>
  <button class="btn">Filter</button>
</form>

<div class="grid">
  <?php foreach ($rows as $r): ?>
    <a class="card req-card" href="request_view.php?id=<?= (int) $r['id'] ?>">
      <div class="req-top"><span class="group-pill"><?= e($r['blood_group']) ?></span><?= status_badge($r['status']) ?></div>
      <h3><?= e($r['patient_name']) ?></h3>
      <p><?= e($r['hospital']) ?>, <?= e($r['district']) ?></p>
      <p class="muted"><?= (int) $r['bags'] ?> bag(s) · needed by <?= nice_date($r['needed_date']) ?></p>
      <p class="muted small">Posted by <?= e($r['posted_by']) ?> · <?= (int) $r['responders'] ?> donor(s) responded</p>
    </a>
  <?php endforeach; ?>
</div>
<?php if (!$rows): ?><div class="card empty">No requests match your filters.</div><?php endif; ?>

<?php if ($pages > 1): ?>
<nav class="pager">
  <?php for ($p = 1; $p <= $pages; $p++): ?>
    <a href="<?= e($qs($p)) ?>" class="<?= $p === $pageNo ? 'active' : '' ?>"><?= $p ?></a>
  <?php endfor; ?>
</nav>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
