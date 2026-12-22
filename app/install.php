<?php
declare(strict_types=1);

/* First-run setup. It only appears while no config file exists, and it only
   accepts a database on this same server, so the database password is the key. */
$errors = [];
$in = fn(string $k, string $d = '') => trim((string) ($_POST[$k] ?? $d));

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    check_csrf();
    $c = ['db_name' => $in('db_name'), 'db_user' => $in('db_user'), 'db_pass' => (string) ($_POST['db_pass'] ?? '')];
    if (!preg_match('/^\w+$/', $c['db_name'])) $errors[] = 'Database name is not valid.';
    if (!filter_var($in('email'), FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid admin email.';
    if (mb_strlen((string) ($_POST['password'] ?? '')) < 10) $errors[] = 'Admin password needs at least 10 characters.';
    if (!$errors) {
        try {
            db(connect($c));
            create_tables();
            save_setting('schema_version', (string) SCHEMA_VERSION);
            if (!val('SELECT COUNT(*) FROM users')) {
                require ROOT . '/app/seed.php';
                db()->beginTransaction();
                seed();
                insert('users', ['name' => $in('name', 'Admin'), 'email' => mb_strtolower($in('email')), 'password' => password_hash((string) $_POST['password'], PASSWORD_DEFAULT), 'type' => 'admin']);
                db()->commit();
            }
            $code = "<?php\nreturn " . var_export($c, true) . ";\n";
            $saved = false;
            foreach (config_paths() as $file) {
                if (@file_put_contents($file, $code, LOCK_EX) !== false) { @chmod($file, 0600); $saved = true; break; }
            }
            if (!$saved) throw new RuntimeException('The config file could not be written. Check folder permissions.');
            redirect('/admin/login');
        } catch (PDOException $ex) {
            if (db_in_transaction()) db()->rollBack();
            error_log('Install: ' . $ex->getMessage());
            $errors[] = $ex->getCode() === 1045 ? 'Database username or password is wrong.' : 'Could not set up the database. Check the name, username and password.';
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}

function db_in_transaction(): bool { try { return db()->inTransaction(); } catch (Throwable) { return false; } }

header('X-Robots-Tag: noindex');
echo view('admin/install', ['errors' => $errors, 'in' => $in]);
