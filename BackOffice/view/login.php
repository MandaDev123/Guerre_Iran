<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars($metaRobots, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo htmlspecialchars($cssUrl, ENT_QUOTES, 'UTF-8'); ?>">
</head>
<body>
    <main class="login-layout">
        <section class="login-card">
            <p class="login-kicker">BackOffice</p>
            <h1>Connexion</h1>
            <p class="login-subtitle">Connecte-toi pour gerer les publications.</p>

            <?php if ($error && isset($errorMessages[$error])): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($errorMessages[$error], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if ($success && isset($successMessages[$success])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($successMessages[$success], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8'); ?>" class="login-form">
                <label for="username">Nom d utilisateur</label>
                <input id="username" type="text" name="username" value="admin" required>

                <label for="password">Mot de passe</label>
                <input id="password" type="password" name="password" required value="admin123">

                <button type="submit">Se connecter</button>
            </form>

            <p class="login-help">Identifiants par defaut: admin / admin123</p>
        </section>
    </main>
</body>
</html>
