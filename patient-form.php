<?php
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$p=[];$g=[];$all=[];$conditions=[];
if ($id) {
 $p=query('SELECT * FROM Patient WHERE patientID=?',[$id])->fetch();
 if (!$p) {http_response_code(404); echo '<p>Patient not found.</p>'; return;}
 $g=query('SELECT G.firstName,G.lastName,G.phone,M.relationship FROM MinorPatient M JOIN Guardian G ON M.guardianID=G.guardianID WHERE M.patientID=?',[$id])->fetch() ?: [];
 $all=query('SELECT allergy FROM Patient_Allergy WHERE patientID=? ORDER BY allergy',[$id])->fetchAll(PDO::FETCH_COLUMN);
 $conditions=query('SELECT `condition` FROM Patient_Condition WHERE patientID=? ORDER BY `condition`',[$id])->fetchAll(PDO::FETCH_COLUMN);
}
$fields=['firstName'=>['First name',40,true],'lastName'=>['Last name',40,true],'DoB'=>['Date of birth',10,true],'phone'=>['Phone',15,false],'email'=>['Email',80,false],'bloodType'=>['Blood type',3,false],'street'=>['Street',80,false],'city'=>['City',40,false],'state'=>['State',2,false],'zipCode'=>['ZIP code',5,false],'ecName'=>['Emergency contact name',80,false],'ecPhone'=>['Emergency contact phone',15,false]];
?>
<h1><?=$id?'Edit':'Add'?> Patient</h1>
<?php if(isset($_GET['saved'])): ?><p>Patient saved successfully.</p><?php endif; ?>
<form method="post" action="?page=patient-save" id="patientForm">
<input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="patientID" value="<?=h($id?:'')?>">
<fieldset><legend>Patient information</legend><div class="fields">
<?php foreach($fields as $key=>[$label,$len,$required]): ?>
<label><?=h($label)?><?=$required?' *':''?><input name="<?=h($key)?>" type="<?=$key==='DoB'?'date':($key==='email'?'email':'text')?>" maxlength="<?=$len?>" value="<?=h($p[$key]??'')?>" <?=$required?'required':''?> <?=$key==='DoB'?'max="'.date('Y-m-d').'"':''?>></label>
<?php endforeach; ?>
<label>Preferred provider<select name="preferredProviderID"><option value="">No preference</option><?php foreach(query('SELECT providerID,firstName,lastName,specialty FROM Provider ORDER BY lastName,firstName') as $r): ?><option value="<?=h($r['providerID'])?>" <?=($p['preferredProviderID']??null)==$r['providerID']?'selected':''?>><?=h($r['firstName'].' '.$r['lastName'].' — '.$r['specialty'])?></option><?php endforeach; ?></select></label></div></fieldset>
<fieldset id="guardian" hidden disabled><legend>Guardian information (required for minors)</legend><div class="fields">
<?php foreach(['firstName'=>['First name',40],'lastName'=>['Last name',40],'phone'=>['Phone',15],'relationship'=>['Relationship',30]] as $key=>[$label,$len]): ?><label><?=h($label)?><input name="guardian[<?=h($key)?>]" maxlength="<?=$len?>" value="<?=h($g[$key]??'')?>" required></label><?php endforeach; ?></div></fieldset>
<fieldset><legend>Medical history</legend>
<?php foreach(['allergies'=>['Allergy',40,$all],'conditions'=>['Condition',60,$conditions]] as $key=>[$label,$len,$values]): ?>
<h3><?=h(ucfirst($key))?></h3><div id="<?=$key?>"><?php foreach($values as $value): ?><div class="repeat"><label><?=h($label)?><input name="<?=$key?>[]" maxlength="<?=$len?>" value="<?=h($value)?>"></label><button type="button" onclick="this.parentElement.remove()">Remove</button></div><?php endforeach; ?></div><button type="button" onclick="addRow('<?=$key?>','<?=$label?>',<?=$len?>)">Add <?=h(strtolower($label))?></button>
<?php endforeach; ?></fieldset>
<!-- Sidney: Loads insurance-box.php here so the insurance fields show up inside the patient form and save with it. -->
<fieldset><legend>Insurance</legend><?php require __DIR__.'/insurance-box.php'; ?></fieldset>
<button type="submit">Save Patient</button> <a href="?page=patients">Cancel</a></form>
<script>
function addRow(key,label,max){const row=document.createElement('div');row.className='repeat';const l=document.createElement('label');l.textContent=label;const input=document.createElement('input');input.name=key+'[]';input.maxLength=max;l.append(input);const b=document.createElement('button');b.type='button';b.textContent='Remove';b.onclick=()=>row.remove();row.append(l,b);document.getElementById(key).append(row);input.focus();}
function guardian(){const v=document.querySelector('[name=DoB]').value;const today=new Date();const cutoff=new Date(today.getFullYear()-18,today.getMonth(),today.getDate());const minor=!!v&&new Date(v+'T00:00:00')>cutoff;const g=document.getElementById('guardian');g.hidden=!minor;g.disabled=!minor;}
document.querySelector('[name=DoB]').addEventListener('change',guardian);guardian();
</script>
