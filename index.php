<?php
declare(strict_types=1);

define('ROOT', __DIR__);
require ROOT . '/app/core.php';
require ROOT . '/app/modules.php';
require ROOT . '/app/schema.php';
require ROOT . '/app/columnists.php';
require ROOT . '/app/articles.php';

$path = trim(rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/'), '/');

if (!config()) {
    require ROOT . '/app/install.php';
    exit;
}

if (str_starts_with($path, 'uploads/')) serve_upload('/' . $path);

migrate_if_needed();

if ($path === 'admin' || str_starts_with($path, 'admin/')) {
    require ROOT . '/app/admin.php';
    admin_dispatch(trim(substr($path, 5), '/'));
} else {
    require ROOT . '/app/site.php';
    site_dispatch($path);
}
