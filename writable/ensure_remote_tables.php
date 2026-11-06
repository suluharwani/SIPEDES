<?php
$dst = new PDO("mysql:host=153.92.15.11;port=3306;dbname=u589050364_sipedes;charset=utf8mb4", "u589050364_sipedes", "Eri@112358", [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT=>15]);
$src = new PDO("mysql:host=localhost;port=3306;dbname=sipedes;charset=utf8mb4", "root", "", [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$dst->exec("SET NAMES utf8mb4");
foreach (['sipedes_media','sipedes_posts','sipedes_pages','sipedes_warga','sipedes_users','sipedes_surat','migrations'] as $t){
  try {
    $create = $src->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_ASSOC)['Create Table'];
    $dst->exec("CREATE TABLE IF NOT EXISTS `$t` AS SELECT * FROM `$t` LIMIT 0"); // placeholder to get error if needed? No - do proper below
  } catch(Throwable $e){}
}
// Instead: recreate properly by capturing CREATE TABLE and running on dst with IF NOT EXISTS
foreach (['sipedes_media','sipedes_posts','sipedes_pages','sipedes_warga','sipedes_users','sipedes_surat','migrations'] as $t){
  $create = $src->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_ASSOC)['Create Table'];
  $create = preg_replace('/^CREATE TABLE `[^`]+`/', "CREATE TABLE IF NOT EXISTS `$t`", $create);
  $create = preg_replace('/ENGINE=InnoDB/i', "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4", $create);
  $dst->exec($create);
  echo "ensured $t\n";
}
foreach (['sipedes_media','sipedes_posts','sipedes_pages','sipedes_warga','sipedes_users','sipedes_surat','migrations'] as $t){
  echo "$t dst rows: ".$dst->query("SELECT COUNT(*) FROM `$t`")->fetchColumn()."\n";
}
echo "OK TABLES\n";
