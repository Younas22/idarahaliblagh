<?php
declare(strict_types=1);

const SCHEMA_VERSION = 17;

/** Expands bilingual fields: ['title' => tr] becomes title_ur and title_en. */
function columns(array $fields): array
{
    $out = [];
    foreach ($fields as $name => $f) {
        if (!empty($f[3]['tr'])) { $out[$name . '_ur'] = $f; $out[$name . '_en'] = $f; }
        else $out[$name] = $f;
    }
    return $out;
}

function sql_type(string $type): string
{
    return match ($type) {
        'rich' => 'MEDIUMTEXT NULL',
        'textarea' => 'TEXT NULL',
        'date' => 'DATE NULL',
        'number' => 'INT NOT NULL DEFAULT 0',
        'bool' => 'TINYINT(1) NOT NULL DEFAULT 0',
        'slug' => 'VARCHAR(190) NULL UNIQUE',
        default => 'VARCHAR(500) NULL',
    };
}

function create_tables(): void
{
    $end = ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    $base = 'id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP';
    db()->exec("CREATE TABLE IF NOT EXISTS settings (name VARCHAR(80) PRIMARY KEY, value MEDIUMTEXT NULL$end");
    db()->exec("CREATE TABLE IF NOT EXISTS roles ($base, name VARCHAR(120) NOT NULL, permissions TEXT NOT NULL$end");
    db()->exec("CREATE TABLE IF NOT EXISTS users ($base, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, type ENUM('admin','manager') NOT NULL DEFAULT 'manager', role_id INT UNSIGNED NULL, active TINYINT(1) NOT NULL DEFAULT 1, last_login DATETIME NULL$end");
    db()->exec("CREATE TABLE IF NOT EXISTS media ($base, path VARCHAR(255) NOT NULL, kind VARCHAR(20) NOT NULL, name VARCHAR(190) NOT NULL, size BIGINT UNSIGNED NOT NULL DEFAULT 0, user_id INT UNSIGNED NULL$end");
    db()->exec("CREATE TABLE IF NOT EXISTS throttle ($base, name VARCHAR(120) NOT NULL, KEY (name)$end");
    db()->exec("CREATE TABLE IF NOT EXISTS messages ($base, name VARCHAR(120) NOT NULL, phone VARCHAR(60) NULL, email VARCHAR(190) NULL, body TEXT NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'new'$end");
    db()->exec("CREATE TABLE IF NOT EXISTS applications ($base, name VARCHAR(120) NOT NULL, father VARCHAR(120) NOT NULL, birth_date DATE NULL, department VARCHAR(190) NOT NULL, education VARCHAR(255) NULL, phone VARCHAR(60) NOT NULL, address VARCHAR(255) NULL, note TEXT NULL, status VARCHAR(20) NOT NULL DEFAULT 'new'$end");

    foreach (modules() as $table => $m) {
        db()->exec("CREATE TABLE IF NOT EXISTS `$table` ($base, updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP, user_id INT UNSIGNED NULL, status ENUM('published','draft') NOT NULL DEFAULT 'published'$end");
        $have = array_column(rows("SHOW COLUMNS FROM `$table`"), 'Field');
        foreach (columns($m['fields']) as $col => $f) {
            if (!in_array($col, $have, true)) db()->exec("ALTER TABLE `$table` ADD `$col` " . sql_type($f[0]));
        }
    }
}

/** After a deploy that raises SCHEMA_VERSION, new tables and columns appear by themselves. */
function migrate_if_needed(): void
{
    if ((int) setting('schema_version', '0') >= SCHEMA_VERSION) return;
    // Several visitors can arrive at once after a deploy; only the first one does the work.
    if (!val("SELECT GET_LOCK('idarah_migrate', 20)")) return;
    $from = (int) (settings(true)['schema_version'] ?? 0);
    if ($from < SCHEMA_VERSION) {
        create_tables();
        save_setting('schema_version', (string) SCHEMA_VERSION);
        seed_columnists($from);
        seed_articles($from);
        if ($from < 10) fix_pitafi_spelling();
        // A correction the client approved; only this phrase, so edits made in the admin panel stay.
        if ($from < 11) q("UPDATE posts SET body_ur = REPLACE(body_ur, 'اس کے اس مخفی پہلوؤں کو', 'اس کے ان مخفی پہلوؤں کو') WHERE slug='zawal-e-saltanat-1'");
        if ($from < 13) add_screwtape_intro();
        settings(true);
    }
    val("SELECT RELEASE_LOCK('idarah_migrate')");
}
