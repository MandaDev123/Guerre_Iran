<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BackOffice - Modifier Publication</title>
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
                    <h1>Modifier publication</h1>
                    <p>Mise a jour du titre et de la description.</p>
                </div>
            </div>

            <section class="card">
                <?php if (!empty($loadError)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php elseif ($publication !== null): ?>
                    <?php if ($flashMessage !== null): ?>
                        <div class="alert alert-error"><?php echo htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>

                    <form id="publicationEditForm" method="POST" action="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/admin/publication/<?php echo (int) $publication->getId(); ?>/update.html" class="form-grid">
                        <div class="field">
                            <label for="titre">Titre</label>
                            <input type="text" id="titre" name="titre" maxlength="255" value="<?php echo htmlspecialchars($publication->getTitre(), ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="field">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"><?php echo $publication->getDescription(); ?></textarea>
                        </div>

                        <div class="actions">
                            <a class="btn btn-secondary" href="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/admin/publications/list.html">Annuler</a>
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </div>
                    </form>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#description',
            height: 340,
            menubar: false,
            branding: false,
            plugins: 'lists link image table code preview',
            toolbar: 'undo redo | styles | bold italic underline | bullist numlist | link image table | code preview',
            images_upload_url: '<?php echo htmlspecialchars($projectBase ?? "", ENT_QUOTES, "UTF-8"); ?>/admin/uploadImage',
            automatic_uploads: true,
            file_picker_types: 'image',
            content_style: 'body { font-family: Public Sans, sans-serif; font-size: 14px; color: #1f2a37; }'
        });

        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebarToggle');
        const publicationEditForm = document.getElementById('publicationEditForm');

        if (publicationEditForm) {
            publicationEditForm.addEventListener('submit', function (event) {
                tinymce.triggerSave();

                const editor = tinymce.get('description');
                const textContent = editor ? editor.getContent({ format: 'text' }).trim() : '';

                if (textContent === '') {
                    event.preventDefault();
                    alert('La description est obligatoire.');
                }
            });
        }

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    </script>
</body>
</html>
