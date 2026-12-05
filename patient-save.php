<?php
if ($_SERVER['REQUEST_METHOD']!=='POST') {http_response_code(405);exit;}
if (!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf'])) {http_response_code(403);exit('Invalid request.');}
function val($source,$key,$max,$required=false) {
 $v=$source[$key]??''; if(!is_string($v)) throw new InvalidArgumentException('Invalid field.');
 $v=trim($v); if(($required&&$v==='')||mb_strlen($v)>$max) throw new InvalidArgumentException('Check field: '.$key);
 return $v===''?null:$v;
}
try {
 $id=($_POST['patientID']??'')===''?null:filter_var($_POST['patientID'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
 if($id===false) throw new InvalidArgumentException('Invalid patient ID.');
 $limits=['firstName'=>40,'lastName'=>40,'DoB'=>10,'phone'=>15,'email'=>80,'bloodType'=>3,'street'=>80,'city'=>40,'state'=>2,'zipCode'=>5,'ecName'=>80,'ecPhone'=>15];
 $data=[];foreach($limits as $k=>$max) $data[$k]=val($_POST,$k,$max,in_array($k,['firstName','lastName','DoB']));
 $birth=DateTimeImmutable::createFromFormat('!Y-m-d',$data['DoB']);$today=new DateTimeImmutable('today');
 if(!$birth||$birth->format('Y-m-d')!==$data['DoB']||$birth>$today) throw new InvalidArgumentException('Invalid birth date.');
 if($data['email']&&!filter_var($data['email'],FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Invalid email.');
 $minor=$birth->diff($today)->y<18;
 $provider=($_POST['preferredProviderID']??'')===''?null:filter_var($_POST['preferredProviderID'],FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
 if($provider===false) throw new InvalidArgumentException('Invalid provider.');$data['preferredProviderID']=$provider;
 $lists=[];foreach(['allergies'=>40,'conditions'=>60] as $k=>$max){$raw=$_POST[$k]??[];if(!is_array($raw)||count($raw)>100) throw new InvalidArgumentException('Invalid medical history.');$lists[$k]=[];foreach($raw as $v){$v=val(['item'=>$v],'item',$max);if($v!==null)$lists[$k][mb_strtolower($v)]=$v;}}
 if($minor){$g=$_POST['guardian']??[];if(!is_array($g)) throw new InvalidArgumentException('Invalid guardian.');foreach(['firstName'=>40,'lastName'=>40,'phone'=>15,'relationship'=>30] as $k=>$max)$guardian[$k]=val($g,$k,$max,true);}
 $pdo=db();$pdo->beginTransaction();
 $cols=array_keys($data);
 if($id){if(!query('SELECT patientID FROM Patient WHERE patientID=? FOR UPDATE',[$id])->fetch()) throw new InvalidArgumentException('Patient not found.');query('UPDATE Patient SET '.implode(',',array_map(fn($k)=>"$k=?",$cols)).' WHERE patientID=?',[...array_values($data),$id]);}
 else {query('INSERT INTO Patient ('.implode(',',$cols).') VALUES ('.implode(',',array_fill(0,count($cols),'?')).')',array_values($data));$id=(int)$pdo->lastInsertId();}
 foreach(['allergies'=>['Patient_Allergy','allergy'],'conditions'=>['Patient_Condition','`condition`']] as $k=>[$table,$column]){query("DELETE FROM $table WHERE patientID=?",[$id]);foreach($lists[$k] as $v)query("INSERT INTO $table (patientID,$column) VALUES (?,?)",[$id,$v]);}
 $old=query('SELECT guardianID FROM MinorPatient WHERE patientID=?',[$id])->fetchColumn();
 if($minor){
  // Do not overwrite shared guardian records: use a new guardian if details change.
  $existing=$old?query('SELECT firstName,lastName,phone FROM Guardian WHERE guardianID=?',[$old])->fetch():false;
  if($existing&&$existing['firstName']===$guardian['firstName']&&$existing['lastName']===$guardian['lastName']&&$existing['phone']===$guardian['phone'])$gid=$old;
  else {query('INSERT INTO Guardian (firstName,lastName,phone) VALUES (?,?,?)',[$guardian['firstName'],$guardian['lastName'],$guardian['phone']]);$gid=(int)$pdo->lastInsertId();}
  if($old)query('UPDATE MinorPatient SET guardianID=?,relationship=? WHERE patientID=?',[$gid,$guardian['relationship'],$id]);else query('INSERT INTO MinorPatient (patientID,guardianID,relationship) VALUES (?,?,?)',[$id,$gid,$guardian['relationship']]);
 }else query('DELETE FROM MinorPatient WHERE patientID=?',[$id]);
 // Sidney: The patient' details and htier insurance policies are saved togther as on action; so if any policy has an error, nothing on the form gets saved
 require __DIR__.'/insurance-save.php';
 $pdo->commit();header('Location: ?page=patient-form&id='.$id.'&saved=1',true,303);exit;
}catch(Throwable $e){if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();http_response_code($e instanceof InvalidArgumentException?422:500);echo '<p>'.h($e instanceof InvalidArgumentException?$e->getMessage():'Unable to save patient. No changes were committed.').'</p><p><a href="?page=patients">Return to patients</a></p>';}
