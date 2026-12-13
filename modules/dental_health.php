<?php
if (!defined('DENTAL_HEALTH_MODULE')) { http_response_code(403); exit; }
function dh_codes() { return [
 'condition'=>['A'=>'Caries Free','D'=>'Caries indicated for Filling','X'=>'Caries indicated for Extraction','Rf'=>'Root Fragment','M'=>'Missing','F'=>'Filled or Restored','Un'=>'Unerupted','LCF'=>'Light Cure Filling','Am'=>'Amalgam Filling'],
 'restoration'=>['JC'=>'Jacket Crown','Ab'=>'Abutment','P'=>'Pontic','In'=>'Inlay','Fx'=>'Fixed Bridge','RD'=>'Removable Denture','FD'=>'Full Denture'],
 'operation'=>['Am'=>'Amalgam Filling','XC'=>'Extraction due to Caries','XD'=>'Extraction due to Other Causes','C'=>'Cement','LCF'=>'Light Cure Filling']]; }
function dh_arches() { return ['Permanent upper'=>[18,17,16,15,14,13,12,11,21,22,23,24,25,26,27,28], 'Permanent lower'=>[48,47,46,45,44,43,42,41,31,32,33,34,35,36,37,38], 'Primary upper'=>[55,54,53,52,51,61,62,63,64,65], 'Primary lower'=>[85,84,83,82,81,71,72,73,74,75]]; }
function dh_handle() {
 if ($_SERVER['REQUEST_METHOD']!=='POST' || !in_array($_POST['action']??'', ['dh_tooth'],true)) return;
 verify_post(); $id=(int)($_POST['patient_id']??0);
 try {
 if (!admin()) throw new Exception('Only an authorized administrator can edit dental records.');
 if (!one('SELECT id FROM patients WHERE id=?','i',[$id])) throw new Exception('Select a valid patient.');
 $tooth=(int)($_POST['tooth_no']??0); if (!in_array($tooth,array_merge(...array_values(dh_arches())),true)) throw new Exception('Invalid tooth.');
 $values=[]; foreach(dh_codes() as $group=>$codes) { $v=trim($_POST[$group]??''); if ($v!=='' && !isset($codes[$v])) throw new Exception('Invalid '.$group.' code.'); $values[]=$v; }
 $notes=trim($_POST['notes']??''); if(strlen($notes)>500) throw new Exception('Notes too long.');
 stmt('INSERT INTO dental_health_teeth(patient_id,tooth_no,condition_code,restoration_code,operation_code,notes,updated_by) VALUES(?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE condition_code=VALUES(condition_code),restoration_code=VALUES(restoration_code),operation_code=VALUES(operation_code),notes=VALUES(notes),updated_by=VALUES(updated_by)','iissssi',[$id,$tooth,...$values,$notes,(int)$_SESSION['user']['id']]);
 notice('Dental health record saved.');
 } catch(Throwable $e) { $_SESSION['form_error']='Unable to save dental record. Check your entries and database migration.'; }
 go('?page=dental_health&patient_id='.$id);
}
function dh_render() {
 $id=(int)($_GET['patient_id']??0); $people=rows('SELECT id,full_name FROM patients ORDER BY full_name'); $p=$id?one('SELECT * FROM patients WHERE id=?','i',[$id]):null; $codes=dh_codes();
 ?>
 <link rel="stylesheet" href="assets/css/dental_health.css">
 <section class="dh"><div class="card dh-controls"><form method="get"><input type="hidden" name="page" value="dental_health"><label>Patient<select name="patient_id" required><option value="">Select patient</option><?php foreach($people as $person): ?><option value="<?= (int)$person['id'] ?>" <?= $id==(int)$person['id']?'selected':'' ?>><?= esc($person['full_name']) ?></option><?php endforeach; ?></select></label><button>Open record</button></form></div>
 <?php if(!$p): ?><div class="card">Select a patient to open the dental chart.</div><?php return; endif;
 try { $profile=one('SELECT * FROM dental_health_profiles WHERE patient_id=?','i',[$id])??[]; $records=array_column(rows('SELECT * FROM dental_health_teeth WHERE patient_id=?','i',[$id]),null,'tooth_no'); } catch(Throwable $e) { echo '<div class="card">Import dental_health.sql before using this feature.</div>'; return; }
 $age='—'; if(!empty($p['birth_date'])) { try { $birth=new DateTimeImmutable($p['birth_date']); $today=new DateTimeImmutable('today'); if($birth<=$today) $age=$birth->diff($today)->y; } catch(Throwable $e) {} }
 ?>
 <div class="card dh-paper"><div class="dh-heading"><img src="assets/images/artcare-logo.png" alt="Clinic logo"><div><h2>ART DENTAL CLINIC</h2><h3>Individual Dental Health Record</h3></div><button class="dh-controls" type="button" onclick="window.print()">Print record</button></div>
 <div class="dh-info"><div><b>Patient:</b> <?= esc($p['full_name']) ?></div><div><b>Age:</b> <?= esc($age) ?></div><div><b>Address:</b> <?= esc($p['address']) ?></div><div><b>Contact:</b> <?= esc($p['contact']) ?></div><div><b>Sex:</b> <?= esc($profile['sex']??'') ?></div><div><b>Occupation:</b> <?= esc($profile['occupation']??'') ?></div></div>

 <p class="dh-controls">Select any tooth to view or edit its codes. FDI numbering · patient's right is on the left.</p>
 <?php foreach(dh_arches() as $label=>$teeth): $upper=str_contains($label,'upper'); ?><h3 class="dh-arch-title"><?= esc($label) ?></h3><div class="dh-scroll"><div class="dh-arch" style="--count:<?= count($teeth) ?>"><?php foreach($teeth as $n): $r=$records[$n]??[]; $c=$r['condition_code']??''; $shape=$n%10; ?><button type="button" class="dh-tooth <?= $upper?'upper':'lower' ?>" data-tooth="<?= $n ?>" data-record="<?= esc(json_encode($r,JSON_INVALID_UTF8_SUBSTITUTE)) ?>" data-condition="<?= esc($c) ?>" aria-label="Tooth <?= $n ?>, <?= esc($c?:'not recorded') ?>"><b><?= $n ?></b><svg viewBox="0 0 54 90" aria-hidden="true"><path class="dh-enamel" d="<?= $shape>=6 || ($n>=50 && $shape>=4)?'M8 39 Q3 28 10 13 Q16 5 25 12 Q34 4 44 12 Q52 25 46 39 L40 79 Q36 89 32 77 L27 48 L21 77 Q15 89 13 76 Z':'M12 38 Q5 23 13 12 Q27 3 41 12 Q49 23 42 38 L33 78 Q27 91 21 78 Z' ?>"/><path d="M12 34 Q27 43 42 34" fill="none" stroke="#b9a77e" stroke-width="1.5"/><path d="M15 15 Q11 23 16 29" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" opacity=".8"/></svg><span><?= esc($c?:'—') ?></span><span><?= esc($r['restoration_code']??'—') ?></span><span><?= esc($r['operation_code']??'—') ?></span></button><?php endforeach; ?></div></div><?php endforeach; ?>
 <div class="dh-legend"><?php foreach($codes as $group=>$items): ?><div><h3><?= esc(ucfirst($group)) ?></h3><?php foreach($items as $code=>$desc): ?><div><b><?= esc($code) ?></b> — <?= esc($desc) ?></div><?php endforeach; ?></div><?php endforeach; ?></div>
 <h3>Recorded tooth details</h3><div class="dh-scroll"><table><thead><tr><th>Tooth</th><th>Condition</th><th>Restoration</th><th>Operation</th><th>Notes</th></tr></thead><tbody><?php foreach($records as $r): ?><tr><?php foreach(['tooth_no','condition_code','restoration_code','operation_code','notes'] as $k): ?><td><?= esc($r[$k]) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div></div>
 <dialog id="dh-dialog"><form method="post"><h2 id="dh-title">Tooth</h2><input type="hidden" name="csrf" value="<?= esc(csrf()) ?>"><input type="hidden" name="action" value="dh_tooth"><input type="hidden" name="patient_id" value="<?= $id ?>"><input type="hidden" name="tooth_no" id="dh-number"><?php foreach($codes as $group=>$items): ?><label><?= esc(ucfirst($group)) ?> code<input name="<?= $group ?>" id="dh-<?= $group ?>" list="dh-list-<?= $group ?>" maxlength="4" autocomplete="off" <?= admin()?'':'readonly' ?>><datalist id="dh-list-<?= $group ?>"><?php foreach($items as $code=>$desc): ?><option value="<?= esc($code) ?>"><?= esc($desc) ?></option><?php endforeach; ?></datalist><span id="dh-desc-<?= $group ?>" aria-live="polite" style="display:block;margin-top:6px;color:#785500;font-weight:600;font-size:13px"></span></label><?php endforeach; ?><label>Notes<textarea name="notes" id="dh-notes" maxlength="500" <?= admin()?'':'readonly' ?>></textarea></label><div class="dh-actions"><button type="button" id="dh-close">Close</button><?php if(admin()): ?><button type="submit">Save tooth</button><?php endif; ?></div></form></dialog></section>
 <script>
const dhCodeNames = <?= json_encode($codes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="assets/js/dental-health.js"></script>
 <?php }
