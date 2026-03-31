<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BackOffice - Detail Publication</title>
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
                    <h1>Detail de la publication</h1>
                    <p>Visualisation complete du contenu.</p>
                </div>
            </div>

            <section class="card detail-card">
                <?php if (!empty($loadError)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php elseif ($publication !== null): ?>
                    <div class="detail-header">
                        <h2><?php echo htmlspecialchars($publication->getTitre(), ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p class="detail-meta">
                            Date de publication: <?php echo htmlspecialchars($publication->getDatePublication(), ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>

                    <article class="detail-description">
                        <?php echo $publication->getDescription(); ?>
                    </article>
                <?php endif; ?>

                <div class="detail-actions">
                    <a class="btn btn-secondary" href="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/admin/publications/list.html">Retour a la liste</a>
                </div>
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
