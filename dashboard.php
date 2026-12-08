<?php
require_once __DIR__.'/../config/config.php'; require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; require_admin();
$pageTitle='Admin Dashboard'; $q=trim($_GET['q']??'');
$total=(int)$pdo->query('SELECT COUNT(*) FROM members')->fetchColumn();
if ($q!=='') { $like='%'.$q.'%'; $stmt=$pdo->prepare('SELECT * FROM members WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR county LIKE ? ORDER BY created_at DESC'); $stmt->execute([$like,$like,$like,$like]); $members=$stmt->fetchAll(); }
else { $members=$pdo->query('SELECT * FROM members ORDER BY created_at DESC')->fetchAll(); }
require __DIR__.'/../includes/header.php'; ?>
<main class="page-hero"><div class="container"><p class="eyebrow dark">Administration</p><h1>Welcome, <?= e($_SESSION['admin_name']??'Administrator') ?></h1><p class="lead">Manage membership registrations securely.</p></div></main>
<section class="section"><div class="container"><div class="dashboard-top"><div class="stat-card"><span>Total registrations</span><strong><?= $total ?></strong></div><a class="btn btn-gold" href="export.php">Download CSV</a></div>
<form class="search-form" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Search name, email, phone or county"><button class="btn btn-dark">Search</button><?php if($q!==''): ?><a class="text-link" href="dashboard.php">Clear</a><?php endif; ?></form>
<div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>County</th><th>Interest</th><th>Date</th><th>Action</th></tr></thead><tbody>
<?php if(!$members): ?><tr><td colspan="7">No registrations found.</td></tr><?php endif; ?>
<?php foreach($members as $m): ?><tr><td><?= e($m['full_name']) ?></td><td><?= e($m['email']) ?></td><td><?= e($m['phone']) ?></td><td><?= e($m['county']) ?></td><td><?= e($m['interest']) ?></td><td><?= e(date('d M Y',strtotime($m['created_at']))) ?></td><td><form method="post" action="delete.php" onsubmit="return confirm('Permanently delete this registration?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-danger btn-small">Delete</button></form></td></tr><?php endforeach; ?>
</tbody></table></div><p class="small-muted">Only authorised administrators should access or export personal information. Handle downloaded files securely.</p></div></section><?php require __DIR__.'/../includes/footer.php'; ?>
