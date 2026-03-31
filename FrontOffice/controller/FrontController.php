<?php

require_once __DIR__ . '/../model/FrontPublicationModel.php';

$projectBase = getProjectBasePath();

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'detail':
        showDetail();
        break;

    case 'list':
    default:
        showList();
        break;
}

function showList(): void
{
    global $projectBase;

    $perPage = 9;
    $currentPage = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

    $totalPublications = FrontPublicationModel::countAll();
    $totalPages = max(1, (int) ceil($totalPublications / $perPage));

    if ($currentPage > $totalPages) {
        $currentPage = $totalPages;
    }

    $offset = ($currentPage - 1) * $perPage;
    $rows = FrontPublicationModel::getPaginated($perPage, $offset);

    $publications = array_map(static function (array $row) use ($projectBase): array {
        $id = (int) $row['id'];
        $variant = ['small', 'medium', 'tall'][$id % 3];
        $slug = slugifyTitle((string) $row['titre']);
        $routeHtml = rtrim($projectBase, '/') . '/front/' . $slug . '-' . $id . '-1.html';

        return [
            'id' => $id,
            'titre' => $row['titre'],
            'date_publication' => $row['date_publication'],
            'description' => $row['description'],
            'excerpt' => FrontPublicationModel::buildExcerpt($row['description'], 140),
            'cover_image' => FrontPublicationModel::extractFirstImage($row['description']),
            'variant' => $variant,
            'route_html' => $routeHtml,
        ];
    }, $rows);

    $pageTitle = 'Journal - Publications';
    $metaDescription = 'Consultez les dernieres publications du Journal: analyses, reportages et dossiers.';
    $metaRobots = 'index,follow';
    $canonicalUrl = buildAbsoluteUrl($_SERVER['REQUEST_URI'] ?? (rtrim($projectBase, '/') . '/front'));
    $ogTitle = $pageTitle;
    $ogDescription = $metaDescription;
    $ogType = 'website';
    $ogUrl = $canonicalUrl;
    $ogImage = !empty($publications[0]['cover_image']) ? (string) $publications[0]['cover_image'] : '';

    require __DIR__ . '/../view/home.php';
}

function showDetail(): void
{
    global $projectBase;

    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $publication = null;
    $loadError = null;
    $pageTitle = 'Journal - Detail publication';
    $metaDescription = 'Consultez le detail de cette publication du Journal.';
    $metaRobots = 'noindex,follow';
    $canonicalUrl = buildAbsoluteUrl($_SERVER['REQUEST_URI'] ?? (rtrim($projectBase, '/') . '/front'));
    $ogTitle = $pageTitle;
    $ogDescription = $metaDescription;
    $ogType = 'article';
    $ogUrl = $canonicalUrl;
    $ogImage = '';

    if ($id <= 0) {
        $loadError = 'Publication invalide.';
        require __DIR__ . '/../view/detail.php';
        return;
    }

    $publication = FrontPublicationModel::getById($id);
    if ($publication === null) {
        $loadError = 'Publication introuvable.';
    } else {
        $pageTitle = trim((string) $publication['titre']) . ' - Journal';
        $metaDescription = buildMetaDescriptionFromHtml((string) $publication['description']);
        $metaRobots = 'index,follow';

        $slug = slugifyTitle((string) $publication['titre']);
        $detailPath = rtrim($projectBase, '/') . '/front/' . $slug . '-' . (int) $publication['id'] . '-1.html';
        $canonicalUrl = buildAbsoluteUrl($detailPath);
        $ogTitle = $pageTitle;
        $ogDescription = $metaDescription;
        $ogUrl = $canonicalUrl;
        $ogImage = (string) FrontPublicationModel::extractFirstImage((string) $publication['description']);
    }

    $recentRows = FrontPublicationModel::getPaginated(4, 0);
    $recentPublications = array_map(static function (array $row) use ($projectBase): array {
        $idPub = (int) $row['id'];
        $slugPub = slugifyTitle((string) $row['titre']);
        $routeHtml = rtrim($projectBase, '/') . '/front/' . $slugPub . '-' . $idPub . '-1.html';

        return [
            'id' => $idPub,
            'titre' => $row['titre'],
            'date_publication' => $row['date_publication'],
            'cover_image' => FrontPublicationModel::extractFirstImage($row['description']),
            'route_html' => $routeHtml,
        ];
    }, $recentRows);

    require __DIR__ . '/../view/detail.php';
}

function getProjectBasePath(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $position = strpos($scriptName, '/FrontOffice/');

    if ($position === false) {
        return '';
    }

    return substr($scriptName, 0, $position);
}

function slugifyTitle(string $title): string
{
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
    $slug = trim((string) $slug, '-');

    return $slug !== '' ? $slug : 'publication';
}

function buildMetaDescriptionFromHtml(string $html): string
{
    $plain = trim((string) preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    if ($plain === '') {
        return 'Consultez cette publication du Journal.';
    }

    $max = 155;
    $length = function_exists('mb_strlen') ? mb_strlen($plain) : strlen($plain);
    if ($length <= $max) {
        return $plain;
    }

    $excerpt = function_exists('mb_substr') ? mb_substr($plain, 0, $max - 1) : substr($plain, 0, $max - 1);
    return rtrim($excerpt) . '…';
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
