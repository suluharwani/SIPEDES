<?php
$dst = new PDO("mysql:host=153.92.15.11;port=3306;dbname=u589050364_sipedes;charset=utf8mb4", "u589050364_sipedes", "Eri@112358", [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$src = new PDO("mysql:host=localhost;port=3306;dbname=sipedes;charset=utf8mb4", "root", "", [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$rows=$src->query("SELECT * FROM migrations")->fetchAll(PDO::FETCH_ASSOC);
$cols=array_keys($rows[0]);
$stmt=$dst->prepare("INSERT INTO migrations (`".implode('`,`',$cols)."`) VALUES (".implode(',',array_map(fn($c)=>":".$c,$cols)).")");
$c=0;
foreach($rows as $r){ $stmt->execute($r); $c++; }
echo "migrations: $c rows copied\n";
echo "DST migrations: ".$dst->query("SELECT COUNT(*) FROM migrations")->fetchColumn()."\n";
foreach($dst->query("SELECT version,class FROM migrations") as $x) echo json_encode($x)."\n";
echo "Sample warga: ".json_encode($dst->query("SELECT id,nik,nik_temp,nama,rt,rw FROM sipedes_warga LIMIT 3")->fetchAll(PDO::FETCH_ASSOC),JSON_UNESCAPED_UNICODE)."\n";
echo "Sample surat: ".json_encode($dst->query("SELECT s.nomor, w.nama FROM sipedes_surat s JOIN sipedes_warga w ON w.id=s.warga_id LIMIT 3")->fetchAll(PDO::FETCH_ASSOC),JSON_UNESCAPED_UNICODE)."\n";
echo "Admin: ".json_encode($dst->query("SELECT name,email,role FROM sipedes_users LIMIT 3")->fetchAll(PDO::FETCH_ASSOC))."\n";
echo "OK\n";
