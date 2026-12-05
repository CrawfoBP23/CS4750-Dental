<?php 
if (!defined('APP_ACCESS')) {
    http_response_code(403);
    exit('Access denied');
} 
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dental Practice</title><style>
*{box-sizing:border-box}body{margin:0;background:#f6f7f6;color:#202e2d;font:16px system-ui,sans-serif}nav{background:#203d43;color:white;padding:18px 5%;display:flex;gap:22px;flex-wrap:wrap}nav a{color:white}main{max-width:1050px;margin:32px auto;padding:0 22px}fieldset{border:1px solid #cad4d2;background:white;padding:20px;margin:20px 0;border-radius:8px}legend{font-weight:bold} .fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}label{display:block}input,select{display:block;width:100%;padding:10px;margin-top:5px;border:1px solid #8a9a98;border-radius:4px;font:inherit}button,.button{background:#203d43;color:white;border:0;padding:10px 16px;border-radius:4px;font:inherit;cursor:pointer;text-decoration:none}.repeat{display:flex;gap:10px;align-items:end;margin:10px 0}.repeat label{flex:1}table{width:100%;border-collapse:collapse;background:white}td,th{padding:12px;text-align:left;border-bottom:1px solid #ddd}a{color:#205951}.error{color:#9b2525} [hidden]{display:none!important}
/* Sidney: added some syling for the "saved" message and the grey "Remove Policy" button because they were only in delete-dialog.php and patient form coudln't access it*/
.notice{background:#e3f1ec;border:1px solid #9cc8b8;padding:10px 14px;border-radius:4px}button.secondary{background:#e4e9e8;color:#202e2d}
</style></head><body>
    <nav><strong>Dental Practice</strong>
    <a href="?page=home">Home</a>
    <a href="?page=patients">Patients</a>
    <a href="?page=patient-form">Add Patient</a>
    < !-- Sidney: added 'Coverage Rules" to the header as a page option -- >
    <a href="?page=coverage">Coverage Rules</a>
    <a href="?page=test-db">Providers</a>
    <?php if (isAdmin()): ?> 
        <a href="?page=staff"> Manage Staff</a> 
        <?php endif; ?>
        <form action="index.php?page=logout" method="post">
            <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>" >	
      <button type="submit">Logout</button> </form>
    </nav><main>
