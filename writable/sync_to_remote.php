<?php
$dst = new PDO("mysql:host=153.92.15.11;port=3306;dbname=u589050364_sipedes;charset=utf8mb4", "u589050364_sipedes", "Eri@112358", [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT=>15]);
$src = new PDO("mysql:host=localhost;port=3306;dbname=sipedes;charset=utf8mb4", "root", "", [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
echo "Dst tables: ".implode(',', $dst->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN))."\n";
foreach (['sipedes_users','sipedes_pages','sipedes_posts','sipedes_media','sipedes_warga','sipedes_surat','migrations'] as $t){
  try { echo "$t dst: ".$dst->query("SELECT COUNT(*) FROM `$t`")->fetchColumn()."\n"; } catch(Throwable $e){ echo "$t dst: MISSING (".$e->getMessage().")\n"; }
}
foreach (['sipedes_users','sipedes_pages','sipedes_posts','sipedes_media','sipedes_warga','sipedes_surat'] as $t){
  try { echo "$t local: ".$src->query("SELECT COUNT(*) FROM `$t`")->fetchColumn()."\n"; } catch(Throwable $e){ echo "$t local: MISSING\n"; }
}
// ensure warga utf8
$dst->exec("SET NAMES utf8mb4");
$dst->exec("SET FOREIGN_KEY_CHECKS=0");
$dst->beginTransaction();
foreach (['sipedes_surat','sipedes_posts','sipedes_pages','sipedes_media','sipedes_warga','sipedes_users'] as $t){
  $dst->exec("TRUNCATE TABLE `$t`");
}
function copyTable($src,$dst,$t,$wargaIdMap=null){
  $rows=$src->query("SELECT * FROM `$t`")->fetchAll(PDO::FETCH_ASSOC);
  if(!$rows){ echo "$t: 0 rows\n"; return $wargaIdMap; }
  $cols=array_keys($rows[0]);
  $ph=implode(',',array_fill(0,count($cols),':'.'')); // build later
  $stmt=$dst->prepare("INSERT INTO `$t` (`".implode('`,`',$cols)."`) VALUES (".implode(',',array_map(fn($c)=>":".$c,$cols)).")");
  $c=0;
  foreach($rows as $r){
    if($t==='sipedes_surat' && $wargaIdMap){
      if(!isset($wargaIdMap[$r['warga_id']])) continue;
      $r['warga_id']=$wargaIdMap[$r['warga_id']];
    }
    $stmt->execute($r); $c++;
  }
  echo "$t: $c rows copied\n";
  return $wargaIdMap;
}
copyTable($src,$dst,'sipedes_users');
copyTable($src,$dst,'sipedes_pages');
copyTable($src,$dst,'sipedes_posts');
copyTable($src,$dst,'sipedes_media');
// warga with id remap
$rows=$src->query("SELECT * FROM sipedes_warga ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
$cols=array_keys($rows[0]);
$stmt=$dst->prepare("INSERT INTO sipedes_warga (`".implode('`,`',$cols)."`) VALUES (".implode(',',array_map(fn($c)=>":".$c,$cols)).")");
$map=[];$c=0;
foreach($rows as $r){ $old=$r['id']; $stmt->execute($r); $map[$old]=$dst->lastInsertId(); $c++; }
echo "sipedes_warga: $c rows copied\n";
copyTable($src,$dst,'sipedes_surat',$map);
if($dst->inTransaction()) $dst->commit();
$dst->exec("SET FOREIGN_KEY_CHECKS=1");
foreach (['sipedes_users','sipedes_pages','sipedes_posts','sipedes_warga','sipedes_surat'] as $t) echo "DST $t: ".$dst->query("SELECT COUNT(*) FROM `$t`")->fetchColumn()."\n";
echo "Sample warga: ".json_encode($dst->query("SELECT id,nik,nik_temp,nama,rt,rw FROM sipedes_warga LIMIT 3")->fetchAll(PDO::FETCH_ASSOC),JSON_UNESCAPED_UNICODE)."\n";
echo "OK SYNCED\n";
