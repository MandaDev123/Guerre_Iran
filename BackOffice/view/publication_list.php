<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BackOffice - Liste Publications</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body>
    <div class="layout">
        <?php require_once __DIR__ . '/includes/sidebar.php'; ?>

        <main class="content">
            <div class="topbar">
                <button type="button" class="mobile-toggle" id="sidebarToggle">Menu</button>
                <div class="title">
                    <h1>Liste des Publications</h1>
                    <p>Consulte les publications enregistrees dans la base.</p>
                </div>
            </div>

            <section class="card table-card">
                <?php if ($success && isset($successMessages[$success])): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($successMessages[$success], ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <?php if ($error && isset($errorMessages[$error])): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($errorMessages[$error], ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <?php if (!empty($loadError)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>

                <?php if (empty($publications)): ?>
                    <p class="empty-state">Aucune publication disponible pour le moment.</p>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="publication-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Date publication</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($publications as $publication): ?>
                                    <tr>
                                        <td><?php echo (int) $publication->getId(); ?></td>
                                        <td><?php echo htmlspecialchars($publication->getTitre(), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars($publication->getDatePublication(), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>
                                            <div class="table-actions">
                                                <a class="btn-view" href="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/admin/publication/<?php echo (int) $publication->getId(); ?>/detail.html" title="Voir detail">
                                                    <span class="btn-view-icon" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24" role="img" focusable="false">
                                                            <path d="M12 5C7 5 2.7 8.1 1 12c1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm0-2.4a1.6 1.6 0 1 0 0-3.2 1.6 1.6 0 0 0 0 3.2z"></path>
                                                        </svg>
                                                    </span>
                                                    View
                                                </a>

                                                <a class="btn-edit" href="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/admin/publication/<?php echo (int) $publication->getId(); ?>/edit.html" title="Modifier">
                                                    Modifier
                                                </a>

                                                <form method="POST" action="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/admin/publication/<?php echo (int) $publication->getId(); ?>/delete.html" class="inline-form" onsubmit="return confirm('Confirmer la suppression ?');">
                                                    <button type="submit" class="btn-delete" title="Supprimer">Supprimer</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebarToggle');

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    </script>
</body>
</html>
