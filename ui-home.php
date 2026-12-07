<?php if (!defined('APP_ACCESS')) { http_response_code(403); exit('Access denied'); } ?>
<h1>Practice dashboard</h1><p class="subtitle">Welcome to your dental practice management workspace.</p>
<div class="stats"><?php foreach (['patients','patient-form','coverage','test-db','staff'] as $route): if (!isset($uiNav[$route])) continue; [$icon,$label]=$uiNav[$route]; ?><a class="quick-card" href="?page=<?=h($route)?>"><?=ui_icon($icon)?><strong><?=h($label)?></strong><small><?=h(['patients'=>'Find and manage patient records','patient-form'=>'Register a new patient','coverage'=>'Review insurance coverage','test-db'=>'View the provider directory','staff'=>'Manage staff accounts'][$route])?></small></a><?php endforeach; ?></div>
<p class="footer-note">Dental Practice · Staff workspace</p>
