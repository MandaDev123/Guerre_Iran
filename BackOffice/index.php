<?php

declare(strict_types=1);

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$projectBase = preg_replace('#/BackOffice$#', '', $scriptDir);

if ($projectBase === '' || $projectBase === null) {
    $projectBase = '/';
}

$target = rtrim($projectBase, '/') . '/admin/login.html';
header('Location: ' . $target);
exit;
