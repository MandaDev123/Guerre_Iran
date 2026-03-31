<?php
require_once __DIR__ . '/../../model/Menu.php';

$menuItems = [];
$menuLoadError = null;

try {
    $menuItems = Menu::getActiveMenus();
} catch (Throwable $exception) {
    $menuLoadError = 'Erreur de chargement du menu.';
}

$currentPage = $currentPage ?? '';

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$backOfficeBase = '';
$position = strpos($scriptName, '/BackOffice/');
if ($position !== false) {
    $backOfficeBase = substr($scriptName, 0, $position + strlen('/BackOffice'));
}

$projectBase = '';
if ($backOfficeBase !== '') {
    $projectBase = preg_replace('#/BackOffice$#', '', $backOfficeBase);
}

foreach ($menuItems as &$item) {
    $href = trim((string) ($item['href'] ?? '#'));

    if ($href === '' || $href === '#') {
        $item['href'] = '#';
        continue;
    }

    if (preg_match('/^(https?:)?\/\//i', $href) || substr($href, 0, 1) === '/' || substr($href, 0, 1) === '#') {
        $item['href'] = $href;
        continue;
    }

    if (strpos($href, 'admin/') === 0 || strpos($href, 'front/') === 0) {
        $item['href'] = $projectBase !== '' ? $projectBase . '/' . ltrim($href, '/') : '/' . ltrim($href, '/');
        continue;
    }

    if (strpos($href, 'view/') === 0 || strpos($href, 'controller/') === 0) {
        $item['href'] = $backOfficeBase !== '' ? $backOfficeBase . '/' . ltrim($href, '/') : '../' . ltrim($href, '/');
        continue;
    }

    if (preg_match('/Controller\.php/i', $href)) {
        $item['href'] = $backOfficeBase !== '' ? $backOfficeBase . '/controller/' . ltrim($href, '/') : '../controller/' . ltrim($href, '/');
        continue;
    }

    if (preg_match('/\.php(\?.*)?$/i', $href)) {
        $item['href'] = $backOfficeBase !== '' ? $backOfficeBase . '/view/' . ltrim($href, '/') : '../view/' . ltrim($href, '/');
        continue;
    }

    $item['href'] = $href;
}
unset($item);
?>
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <span class="brand-dot"></span>
        Journal Admin
    </div>

    <div class="menu-title">Navigation</div>
    <ul class="menu">
        <?php if (!empty($menuLoadError)): ?>
            <li>
                <a href="#" class="active">
                    <span class="menu-icon"></span>
                    <?php echo htmlspecialchars($menuLoadError, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            </li>
        <?php elseif (empty($menuItems)): ?>
            <li>
                <a href="#" class="active">
                    <span class="menu-icon"></span>
                    Aucun menu configure en base
                </a>
            </li>
        <?php else: ?>
            <?php foreach ($menuItems as $item): ?>
                <?php $activeClass = $item['key'] === $currentPage ? 'active' : ''; ?>
                <li>
                    <a href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>" class="<?php echo $activeClass; ?>">
                        <span class="menu-icon"></span>
                        <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                </li>
            <?php endforeach; ?>

            <li>
                <a href="<?php echo htmlspecialchars($projectBase !== '' ? $projectBase . '/admin/logout.html' : '/admin/logout.html', ENT_QUOTES, 'UTF-8'); ?>">
                    <span class="menu-icon"></span>
                    Deconnexion
                </a>
            </li>
        <?php endif; ?>
    </ul>
</aside>
