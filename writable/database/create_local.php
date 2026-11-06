
<?php
// Create SQLite local database + tables for migration seeding (local only)
$dir = __DIR__ . '/..\\..\\writable\\database';
if (!is_dir($dir)) mkdir($dir, 0777, true);
$dbFile = $dir . '/sipedes.db';
@unlink($dbFile);
$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("PRAGMA foreign_keys=ON");
// sipedes_users / pages / posts / media minimal (names must match ORM)
$pdo->exec("CREATE TABLE sipedes_users (id INTEGER PRIMARY KEY AUTOINCREMENT, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, role VARCHAR(30) DEFAULT 'admin', created_at DATETIME NULL, updated_at DATETIME NULL)");
$pdo->exec("CREATE TABLE sipedes_pages (id INTEGER PRIMARY KEY AUTOINCREMENT, slug VARCHAR(100) NOT NULL UNIQUE, title VARCHAR(180) NOT NULL, excerpt TEXT NULL, content TEXT NULL, cover_image VARCHAR(255) NULL, status VARCHAR(20) DEFAULT 'draft', created_at DATETIME NULL, updated_at DATETIME NULL)");
$pdo->exec("CREATE TABLE sipedes_posts (id INTEGER PRIMARY KEY AUTOINCREMENT, title VARCHAR(180) NOT NULL, slug VARCHAR(180) NOT NULL UNIQUE, excerpt TEXT NULL, content TEXT NULL, cover_image VARCHAR(255) NULL, published_at DATETIME NULL, status VARCHAR(20) DEFAULT 'draft', created_at DATETIME NULL, updated_at DATETIME NULL)");
$pdo->exec("CREATE TABLE sipedes_media (id INTEGER PRIMARY KEY AUTOINCREMENT, file_name VARCHAR(255) NOT NULL, original_name VARCHAR(255) NOT NULL, mime_type VARCHAR(100) NOT NULL, file_size INTEGER NOT NULL, alt_text VARCHAR(255) NULL, created_at DATETIME NULL)");
$pdo->exec("CREATE TABLE migrations (id INTEGER PRIMARY KEY AUTOINCREMENT, app VARCHAR(255) NOT NULL, version VARCHAR(255) NOT NULL, class VARCHAR(255) NOT NULL, file VARCHAR(255) NOT NULL, timestamp DATETIME NOT NULL)");
$pdo->exec("INSERT INTO migrations (app, version, class, file, timestamp) VALUES ('App','2026-11-03-000001','CreateSipedesTables','2026-11-03-000001_CreateSipedesTables', datetime('now'))");
echo "SQLite created with 5 tables\n";
echo "File: $dbFile\n";
