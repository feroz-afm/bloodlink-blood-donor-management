<?php
require_once __DIR__ . '/includes/functions.php';

$pdo = db();
$stats = [
    'donors'    => (int) $pdo->query('SELECT COUNT(*) FROM users WHERE is_donor = 1')->fetchColumn(),
    'open'      => (int) $pdo->query("SELECT COUNT(*) FROM blood_requests WHERE status = 'Open'")->fetchColumn(),
    'fulfilled' => (int) $pdo->query("SELECT COUNT(*) FROM blood_requests WHERE status = 'Fulfilled'")->fetchColumn(),
    'responses' => (int) $pdo->query('SELECT COUNT(*) FROM responses')->fetchColumn(),
];
$latest = $pdo->query("SELECT * FROM blood_requests WHERE status = 'Open' ORDER BY needed_date ASC LIMIT 3")->fetchAll();

$title = '';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <p class="eyebrow">Every drop counts</p>
    <h1>Find a blood donor <span class="red">near you</span>, in minutes.</h1>
    <p class="lead">BloodLink connects patients who need blood with willing donors in the same district.
      Post a request, search donors by blood group, and get responses fast.</p>
    <div class="hero-actions">
      <a href="requests.php" class="btn">See open requests</a>
      <a href="<?= $me ? 'request_form.php' : 'register.php' ?>" class="btn btn-outline"><?= $me ? 'Post a request' : 'Become a donor' ?></a>
    </div>
  </div>
  <form class="card search-card" method="get" action="donors.php">
    <h3>Quick donor search</h3>
    <label>Blood group
      <select name="group"><?= options(BLOOD_GROUPS, null, 'Any group') ?></select>
    </label>
    <label>District
      <select name="district"><?= options(DISTRICTS, null, 'Any district') ?></select>
    </label>
    <button class="btn btn-block">Search donors</button>
  </form>
</section>

<section class="stats">
  <div class="stat"><b><?= $stats['donors'] ?></b><span>Registered donors</span></div>
  <div class="stat"><b><?= $stats['open'] ?></b><span>Open requests</span></div>
  <div class="stat"><b><?= $stats['fulfilled'] ?></b><span>Requests fulfilled</span></div>
  <div class="stat"><b><?= $stats['responses'] ?></b><span>Donor responses</span></div>
</section>

<section>
  <div class="section-head"><h2>Urgent open requests</h2><a href="requests.php">View all →</a></div>
  <div class="grid">
    <?php foreach ($latest as $r): ?>
      <a class="card req-card" href="request_view.php?id=<?= (int) $r['id'] ?>">
        <span class="group-pill"><?= e($r['blood_group']) ?></span>
        <h3><?= e($r['patient_name']) ?></h3>
        <p><?= e($r['hospital']) ?>, <?= e($r['district']) ?></p>
        <p class="muted"><?= (int) $r['bags'] ?> bag(s) · needed by <?= nice_date($r['needed_date']) ?></p>
      </a>
    <?php endforeach; ?>
    <?php if (!$latest): ?><p class="muted">No open requests right now.</p><?php endif; ?>
  </div>
</section>

<section class="how">
  <h2>How it works</h2>
  <div class="grid">
    <div class="card"><span class="step">1</span><h3>Register</h3><p>Create an account with your blood group and district. Tick “I am a donor” to appear in searches.</p></div>
    <div class="card"><span class="step">2</span><h3>Post or find</h3><p>Post a blood request for a patient, or search donors who are eligible to donate now.</p></div>
    <div class="card"><span class="step">3</span><h3>Respond</h3><p>Donors press “I can donate”. The requester sees every responder with a phone number.</p></div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
