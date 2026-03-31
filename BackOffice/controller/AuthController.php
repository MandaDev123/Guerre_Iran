<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$projectBase = getProjectBasePath();
$action = $_GET['action'] ?? 'loginForm';

switch ($action) {
    case 'login':
        login();
        break;

    case 'logout':
        logout();
        break;

    case 'loginForm':
    default:
        showLoginForm();
        break;
}

function showLoginForm(): void
{
    global $projectBase;

    if (!empty($_SESSION['backoffice_auth'])) {
        header('Location: ' . adminUrl('/publications/list.html'));
        exit;
    }

    $loginUrl = adminUrl('/login.html');
    $cssUrl = $projectBase . '/BackOffice/public/css/login.css';
    $pageTitle = 'BackOffice - Connexion';
    $metaDescription = 'Connexion a l espace d administration du Journal.';
    $metaRobots = 'noindex,nofollow';
    $canonicalUrl = buildAbsoluteUrl($loginUrl);

    $error = $_GET['error'] ?? null;
    $success = $_GET['success'] ?? null;
    $oldUsername = $_GET['old_username'] ?? '';

    $errorMessages = [
        'invalid_credentials' => 'Identifiants invalides.',
        'method_not_allowed' => 'Methode non autorisee.',
    ];

    $successMessages = [
        'logged_out' => 'Deconnexion reussie.',
    ];

    require __DIR__ . '/../view/login.php';
}

function login(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . adminUrl('/login.html?error=method_not_allowed'));
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $validUser = 'admin';
    $validPass = 'admin123';

    if ($username !== $validUser || $password !== $validPass) {
        $query = http_build_query([
            'error' => 'invalid_credentials',
            'old_username' => $username,
        ]);

        header('Location: ' . adminUrl('/login.html?' . $query));
        exit;
    }

    $_SESSION['backoffice_auth'] = true;
    $_SESSION['backoffice_user'] = $username;

    header('Location: ' . adminUrl('/publications/list.html'));
    exit;
}

function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();

    header('Location: ' . adminUrl('/login.html?success=logged_out'));
    exit;
}

function getProjectBasePath(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $position = strpos($scriptName, '/BackOffice/');

    if ($position === false) {
        return '';
    }

    return substr($scriptName, 0, $position);
}

function adminUrl(string $path = ''): string
{
    global $projectBase;

    return $projectBase . '/admin' . $path;
}

function buildAbsoluteUrl(string $pathOrUrl): string
{
    if ($pathOrUrl === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $pathOrUrl) === 1) {
        return $pathOrUrl;
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';

    if ($host === '') {
        return $pathOrUrl;
    }

    $path = str_starts_with($pathOrUrl, '/') ? $pathOrUrl : '/' . ltrim($pathOrUrl, '/');
    return $scheme . '://' . $host . $path;
}
