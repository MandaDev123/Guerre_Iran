<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('backofficeProjectBase')) {
    function backofficeProjectBase(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $position = strpos($scriptName, '/BackOffice/');

        if ($position === false) {
            return '';
        }

        return substr($scriptName, 0, $position);
    }
}

if (!function_exists('ensureBackofficeAuthenticated')) {
    function ensureBackofficeAuthenticated(): string
    {
        $projectBase = backofficeProjectBase();

        if (empty($_SESSION['backoffice_auth'])) {
            header('Location: ' . $projectBase . '/admin/login.html');
            exit;
        }

        return $projectBase;
    }
}
