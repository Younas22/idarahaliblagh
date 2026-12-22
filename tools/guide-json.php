<?php
// Prints the guide's screenshot list for guide-shots.js.
if (PHP_SAPI !== 'cli') exit;
define('ROOT', dirname(__DIR__));
require ROOT . '/app/core.php';
require ROOT . '/app/modules.php';
require ROOT . '/app/guide.php';
echo json_encode(array_merge(...array_values(array_column(guide_topics(), 'shots'))), JSON_UNESCAPED_UNICODE);
