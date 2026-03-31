<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? '', ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars($metaRobots ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>">

    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="<?php echo htmlspecialchars($ogType ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($ogUrl ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!empty($ogImage)): ?>
        <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription ?? '', ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!empty($ogImage)): ?>
        <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars($projectBase ?? '', ENT_QUOTES, 'UTF-8'); ?>/FrontOffice/public/css/frontoffice.css">
</head>
<body>
    <div class="newspaper">

        <!-- TOP BAR -->
        <div class="top-section">
            <div class="top-left">
                <div class="section-label">INTELLIGENCE DOSSIER</div>
            </div>
            <div class="masthead">
                <div class="masthead-logo">
                    <div class="logo-text">
                        <div class="line1" style="font-size:28px;">WAR.LOG</div>
                    </div>
                </div>
            </div>
            <div class="top-right">
                <div class="section-label" style="text-align: right;">CONFIDENTIAL</div>
            </div>
        </div>

        <div class="detail-article">
            <a href="<?php echo htmlspecialchars($projectBase ?? '', ENT_QUOTES, 'UTF-8'); ?>/front" class="back-link-top">&lt; Retour au terminal</a>

            <?php if (!empty($loadError)): ?>
                <div class="empty" style="color:var(--error-text); margin-top: 20px; font-family: 'Share Tech Mono', monospace;"><?php echo htmlspecialchars($loadError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php elseif (!empty($publication)): ?>
                <div class="detail-meta-date">TRANSMISSION DATE: <?php echo htmlspecialchars($publication['date_publication'], ENT_QUOTES, 'UTF-8'); ?></div>
                <h1 class="detail-title"><?php echo htmlspecialchars($publication['titre'], ENT_QUOTES, 'UTF-8'); ?></h1>
                
                <div class="detail-body">
                    <?php echo $publication['description']; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($recentPublications)): ?>
            <div class="related-news">
                <div class="related-header">INTERCEPTED COMMUNICATIONS</div>
                <div class="related-grid">
                    <?php foreach ($recentPublications as $related): ?>
                        <div class="related-item">
                            <a href="<?php echo htmlspecialchars($related['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="display:block; text-decoration:none;">
                                <?php if (!empty($related['cover_image'])): ?>
                                    <img src="<?php echo htmlspecialchars($related['cover_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
                                <?php else: ?>
                                    <div class="img-placeholder">[NO IMG DATA]</div>
                                <?php endif; ?>
                            </a>
                            <h4>
                                <a href="<?php echo htmlspecialchars($related['route_html'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($related['titre'], ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </h4>
                            <div class="r-date"><?php echo htmlspecialchars($related['date_publication'], ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
