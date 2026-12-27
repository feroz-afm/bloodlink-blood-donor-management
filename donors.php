<?php
require_once __DIR__ . '/includes/functions.php';

$group    = in_array($_GET['group'] ?? '', BLOOD_GROUPS, true) ? $_GET['group'] : '';
$district = in_array($_GET['district'] ?? '', DISTRICTS, true) ? $_GET['district'] : '';
$onlyAvailable = !empty($_GET['available']);

$where = ['is_donor = 1'];
$args  = [];
if ($group !== '')    { $where[] = 'blood_group = ?'; $args[] = $group; }
if ($district !== '') { $where[] = 'district = ?';    $args[] = $district; }

$st = db()->prepare('SELECT id, name, phone, blood_group, district, last_donation FROM users WHERE '
                    . implode(' AND ', $where) . ' ORDER BY district, name');
$st->execute($args);
$donors = $st->fetchAll();
if ($onlyAvailable) {
    $donors = array_values(array_filter($donors, fn($d) => donor_available($d['last_donation'])));
}

$me = current_user();
$title = 'Find Donors';
require __DIR__ . '/includes/header.php';
?>
<div class="page-head">
  <div><h1>Find blood donors</h1><p class="muted"><?= count($donors) ?> donor(s) found. Phone numbers are visible after login.</p></div>
</div>

<form class="card filters" method="get" data-autosubmit>
  <select name="group"><?= options(BLOOD_GROUPS, $group, 'All groups') ?></select>
  <select name="district"><?= options(DISTRICTS, $district, 'All districts') ?></select>
  <label class="check"><input type="checkbox" name="available" value="1" <?= $onlyAvailable ? 'checked' : '' ?>> Only donors eligible now</label>
  <button class="btn">Search</button>
</form>

<?php if (!$donors): ?>
  <div class="card empty">No donors match. Try another district or group.</div>
<?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Name</th><th>Blood group</th><th>District</th><th>Last donation</th><th>Availability</th><th>Phone</th></tr></thead>
  <tbody>
  <?php foreach ($donors as $d): $ok = donor_available($d['last_donation']); ?>
    <tr>
      <td><?= e($d['name']) ?></td>
      <td><span class="group-pill sm"><?= e($d['blood_group']) ?></span></td>
      <td><?= e($d['district']) ?></td>
      <td><?= nice_date($d['last_donation']) ?></td>
      <td><?= $ok ? '<span class="ok">Available</span>' : '<span class="warn">Wait ' . DONATION_GAP_DAYS . ' days</span>' ?></td>
      <td><?= $me ? '<a href="tel:' . e($d['phone']) . '">' . e($d['phone']) . '</a>' : '<a href="login.php?next=donors.php">Log in to see</a>' ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
