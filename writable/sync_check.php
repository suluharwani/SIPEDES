<?php
$rx='153.92.15.11'; $ru='u589050364_sipedes'; $rp='Eri@112358'; $rd='u589050364_sipedes';
$lx='localhost'; $lu='root'; $lp=''; $ld='sipedes';
$r=new PDO("mysql:host=$rx;port=3306;dbname=$rd;charset=utf8mb4",$ru,$rp,[PDO::ATTR_TIMEOUT=>15,PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$l=new PDO("mysql:host=$lx;port=3306;dbname=$ld;charset=utf8mb4",$lu,$lp,[PDO::ATTR_TIMEOUT=>15,PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
echo "REMOTE vision (tables => rows)\n";
foreach($r->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN) as $t){
  try{$c=$r->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();}catch(Throwable $e){$c='ERR '.$e->getMessage();}
  echo "  $t : $c\n";
}
echo "\nLOCAL vision\n";
foreach($l->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN) as $t){
  try{$c=$l->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();}catch(Throwable $e){$c='ERR '.$e->getMessage();}
  echo "  $t : $c\n";
}
// structural compare sipedes_warga
echo "\nREMOTE sipedes_warga columns:\n";
try{foreach($r->query("SHOW COLUMNS FROM sipedes_warga")->fetchAll(PDO::FETCH_ASSOC) as $c) echo "  {$c['Field']} {$c['Type']}\n";}catch(Throwable $e){echo "ERR ".$e->getMessage()."\n";}
echo "\nLOCAL sipedes_warga columns:\n";
try{foreach($l->query("SHOW COLUMNS FROM sipedes_warga")->fetchAll(PDO::FETCH_ASSOC) as $c) echo "  {$c['Field']} {$c['Type']}\n";}catch(Throwable $e){echo "ERR ".$e->getMessage()."\n";}
// migrations
echo "\nREMOTE migrations:\n";
try{foreach($r->query("SELECT version,class,FROM_UNIXTIME(0) t FROM migrations") as $x) echo json_encode($x)."\n";}catch(Throwable $e){echo "no migrations table or empty: ".$e->getMessage()."\n";}
echo "\nLOCAL migrations:\n";
try{foreach($l->query("SELECT * FROM migrations") as $x) echo json_encode($x)."\n";}catch(Throwable $e){echo "ERR ".$e->getMessage()."\n";}
echo "OK\n";
