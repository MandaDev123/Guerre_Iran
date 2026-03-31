<?php

require_once __DIR__ . '/../model/Publication.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$projectBase = getProjectBasePath();

if (empty($_SESSION['backoffice_auth'])) {
    header('Location: ' . adminUrl('/login.html'));
    exit;
}

$action = $_GET['action'] ?? 'createForm';

switch ($action) {
    case 'create':
        createPublication();
        break;

    case 'list':
        listPublications();
        break;

    case 'detail':
        showPublicationDetail();
        break;

    case 'edit':
        editPublicationForm();
        break;

    case 'update':
        updatePublication();
        break;

    case 'delete':
        deletePublication();
        break;

    case 'uploadImage':
        uploadImage();
        break;

    case 'createForm':
    default:
        showCreatePublicationForm();
        break;
}

function showCreatePublicationForm(): void
{
    $currentPage = 'publication_add';
    $cssUrl = getBackofficeCssUrl();
    $actionUrl = adminUrl('/publication/create.html');

    $error = $_GET['error'] ?? null;
    $success = $_GET['success'] ?? null;
    $oldTitre = $_GET['old_titre'] ?? '';

    $errorMessages = [
        'method_not_allowed' => 'Methode non autorisee pour cette action.',
        'missing_fields' => 'Le titre et la description sont obligatoires.',
        'title_too_long' => 'Le titre ne doit pas depasser 255 caracteres.',
        'invalid_description' => 'La description semble vide ou invalide.',
        'database_error' => 'Une erreur est survenue lors de l enregistrement.',
    ];

    $flashMessage = null;
    $flashType = null;

    if ($success === 'created') {
        $flashMessage = 'Publication ajoutee avec succes.';
        $flashType = 'success';
    } elseif ($error && isset($errorMessages[$error])) {
        $flashMessage = $errorMessages[$error];
        $flashType = 'error';
    }

    require __DIR__ . '/../view/publication_add.php';
}

function createPublication(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . adminUrl('/publication/create.html?error=method_not_allowed'));
        exit;
    }

    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($titre === '' || $description === '') {
        $query = http_build_query([
            'error' => 'missing_fields',
            'old_titre' => $titre,
        ]);

        header('Location: ' . adminUrl('/publication/create.html?' . $query));
        exit;
    }

    $titleLength = function_exists('mb_strlen') ? mb_strlen($titre) : strlen($titre);

    if ($titleLength > 255) {
        $query = http_build_query([
            'error' => 'title_too_long',
            'old_titre' => function_exists('mb_substr') ? mb_substr($titre, 0, 255) : substr($titre, 0, 255),
        ]);

        header('Location: ' . adminUrl('/publication/create.html?' . $query));
        exit;
    }

    $description = sanitizeRichText($description);

    if ($description === '') {
        $query = http_build_query([
            'error' => 'invalid_description',
            'old_titre' => $titre,
        ]);

        header('Location: ' . adminUrl('/publication/create.html?' . $query));
        exit;
    }

    try {
        $id = Publication::create($titre, $description);

        $query = http_build_query([
            'success' => 'created',
            'id' => $id,
        ]);

        header('Location: ' . adminUrl('/publication/create.html?' . $query));
        exit;
    } catch (Throwable $exception) {
        $query = http_build_query([
            'error' => 'database_error',
            'old_titre' => $titre,
        ]);

        header('Location: ' . adminUrl('/publication/create.html?' . $query));
        exit;
    }
}

function sanitizeRichText(string $html): string
{
    $allowedTags = '<p><br><strong><b><em><i><u><h1><h2><h3><h4><ul><ol><li><a><blockquote><code><pre><table><thead><tbody><tr><th><td><img>';
    $clean = strip_tags($html, $allowedTags);

    // TinyMCE can submit non-breaking spaces; collapse pure empty markup.
    $plain = trim(html_entity_decode(strip_tags($clean), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

    if ($plain === '') {
        return '';
    }

    return $clean;
}

function listPublications(): void
{
    $currentPage = 'publication_list';
    $cssUrl = getBackofficeCssUrl();

    $success = $_GET['success'] ?? null;
    $error = $_GET['error'] ?? null;

    $successMessages = [
        'updated' => 'Publication modifiee avec succes.',
        'deleted' => 'Publication supprimee avec succes.',
    ];

    $errorMessages = [
        'method_not_allowed' => 'Methode non autorisee.',
        'invalid_id' => 'Identifiant invalide.',
        'not_found' => 'Publication introuvable.',
        'database_error' => 'Erreur base de donnees.',
    ];

    $publications = [];
    $loadError = null;

    try {
        $publications = Publication::getAll();
    } catch (Throwable $exception) {
        $loadError = 'Impossible de charger les publications.';
    }

    require __DIR__ . '/../view/publication_list.php';
}

function showPublicationDetail(): void
{
    $currentPage = 'publication_list';
    $cssUrl = getBackofficeCssUrl();

    $publication = null;
    $loadError = null;

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        $loadError = 'Identifiant de publication invalide.';
        require __DIR__ . '/../view/publication_detail.php';
        return;
    }

    try {
        $publication = Publication::getById($id);
        if ($publication === null) {
            $loadError = 'Publication introuvable.';
        }
    } catch (Throwable $exception) {
        $loadError = 'Impossible de charger la publication.';
    }

    require __DIR__ . '/../view/publication_detail.php';
}

function editPublicationForm(): void
{
    $currentPage = 'publication_list';
    $cssUrl = getBackofficeCssUrl();

    $error = $_GET['error'] ?? null;
    $errorMessages = [
        'missing_fields' => 'Le titre et la description sont obligatoires.',
        'title_too_long' => 'Le titre ne doit pas depasser 255 caracteres.',
        'invalid_description' => 'La description semble vide ou invalide.',
        'database_error' => 'Une erreur est survenue lors de la mise a jour.',
    ];

    $flashMessage = null;
    if ($error && isset($errorMessages[$error])) {
        $flashMessage = $errorMessages[$error];
    }

    $publication = null;
    $loadError = null;

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        $loadError = 'Identifiant de publication invalide.';
        require __DIR__ . '/../view/publication_edit.php';
        return;
    }

    try {
        $publication = Publication::getById($id);
        if ($publication === null) {
            $loadError = 'Publication introuvable.';
        }
    } catch (Throwable $exception) {
        $loadError = 'Impossible de charger la publication.';
    }

    require __DIR__ . '/../view/publication_edit.php';
}

function updatePublication(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . adminUrl('/publications/list.html?error=method_not_allowed'));
        exit;
    }

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        header('Location: ' . adminUrl('/publications/list.html?error=invalid_id'));
        exit;
    }

    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($titre === '' || $description === '') {
        header('Location: ' . adminUrl('/publication/' . $id . '/edit.html?error=missing_fields'));
        exit;
    }

    $titleLength = function_exists('mb_strlen') ? mb_strlen($titre) : strlen($titre);
    if ($titleLength > 255) {
        header('Location: ' . adminUrl('/publication/' . $id . '/edit.html?error=title_too_long'));
        exit;
    }

    $description = sanitizeRichText($description);
    if ($description === '') {
        header('Location: ' . adminUrl('/publication/' . $id . '/edit.html?error=invalid_description'));
        exit;
    }

    try {
        $existing = Publication::getById($id);
        if ($existing === null) {
            header('Location: ' . adminUrl('/publications/list.html?error=not_found'));
            exit;
        }

        Publication::update($id, $titre, $description, $existing->getDatePublication());
        header('Location: ' . adminUrl('/publications/list.html?success=updated'));
        exit;
    } catch (Throwable $exception) {
        header('Location: ' . adminUrl('/publication/' . $id . '/edit.html?error=database_error'));
        exit;
    }
}

function deletePublication(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . adminUrl('/publications/list.html?error=method_not_allowed'));
        exit;
    }

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        header('Location: ' . adminUrl('/publications/list.html?error=invalid_id'));
        exit;
    }

    try {
        Publication::delete($id);
        header('Location: ' . adminUrl('/publications/list.html?success=deleted'));
        exit;
    } catch (Throwable $exception) {
        header('Location: ' . adminUrl('/publications/list.html?error=database_error'));
        exit;
    }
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

function getBackofficeCssUrl(): string
{
    global $projectBase;

    return $projectBase . '/BackOffice/public/css/publication_add.css';
}

function uploadImage(): void
{
    header('Content-Type: application/json');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['error' => 'Method not allowed.']);
        exit;
    }

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['error' => 'No file uploaded or upload error.']);
        exit;
    }

    $file = $_FILES['file'];
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (!in_array($file['type'], $allowedMimes, true)) {
        echo json_encode(['error' => 'Invalid file type.']);
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (!$ext) $ext = 'png';
    $filename = uniqid('tinymce_', true) . '.' . $ext;

    $uploadDir = __DIR__ . '/../public/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $destination = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        global $projectBase;
        $url = rtrim($projectBase, '/') . '/BackOffice/public/uploads/' . $filename;
        echo json_encode(['location' => $url]);
    } else {
        echo json_encode(['error' => 'Failed to save file.']);
    }
    exit;
}
