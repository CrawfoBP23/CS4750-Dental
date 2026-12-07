<?php
if (!defined('APP_ACCESS')) { http_response_code(403); exit('Access denied'); }
require_once __DIR__.'/ui-icons.php';
$uiNav = ['home'=>['home','Dashboard'], 'patients'=>['users','Patients'], 'patient-form'=>['plus','Add Patient'], 'coverage'=>['shield','Coverage Rules'], 'test-db'=>['provider','Providers']];
if (isAdmin()) $uiNav['staff'] = ['staff','Manage Staff'];
$uiActive = $page === 'patient' || ($page === 'patient-form' && !empty($_GET['id'])) ? 'patients' : ($page === 'staff-form' ? 'staff' : $page);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dental Practice | Management</title><?php require __DIR__.'/ui-style.php'; ?></head><body>
<aside class="sidebar"><a class="brand" href="?page=home"><?= ui_icon('tooth') ?><span><strong>Dental Practice</strong><small>Management workspace</small></span></a><div class="sidebar-label">WORKSPACE</div><nav aria-label="Main navigation">
<?php foreach ($uiNav as $route => [$icon,$label]): ?>
<a href="?page=<?= h($route) ?>" <?= $uiActive === $route ? 'aria-current="page"' : '' ?>><?= ui_icon($icon) ?><?= h($label) ?></a>
<?php endforeach; ?></nav><form action="index.php?page=logout" method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><button type="submit"><?= ui_icon('logout') ?> Logout</button></form></aside>
<div class="workspace"><header class="topline"><span>Workspace / <strong><?= h($uiNav[$uiActive][1] ?? 'Details') ?></strong></span><span><?= ui_icon('staff') ?> <?= h($_SESSION['user_id'] ?? 'Staff') ?></span></header><main>
