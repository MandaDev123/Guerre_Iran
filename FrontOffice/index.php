<?php

declare(strict_types=1);

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$projectBase = preg_replace('#/FrontOffice$#', '', $scriptDir);

if ($projectBase === '' || $projectBase === null) {
    $projectBase = '/';
}

$target = rtrim($projectBase, '/') . '/front';
header('Location: ' . $target);
exit;
