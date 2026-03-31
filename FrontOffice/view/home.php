<!DOCTYPE html>
<html lang="mg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars($metaRobots, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">

    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="<?php echo htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($ogUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if ($ogImage !== ''): ?>
        <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if ($ogImage !== ''): ?>
        <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>

    <link rel="stylesheet" href="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/FrontOffice/public/css/frontoffice.css">
</head>
<body>
    <div class="newspaper">
        <?php if (empty($publications)): ?>
            <div style="padding: 10px; font-weight: 700;">Aucune publication disponible pour le moment.</div>
        <?php else: ?>
            <?php
                $topLeft = $publications[0] ?? null;
                $topRight = $publications[1] ?? null;
                $hero = $publications[2] ?? null;
                $midLeft = $publications[3] ?? null;
                $midRight = $publications[4] ?? null;
                $botLeft = $publications[5] ?? null;
                $botRight = $publications[6] ?? null;
                $rest = array_slice($publications, 7);

                $linkStyle = 'color:inherit;text-decoration:none;';
            ?>

            <!-- TOP SECTION -->
            <div class="top-section">

                <!-- Left -->
                <div class="top-left">
                    <div class="section-label">Vondron'ny Fikambanana Masina, teny amin'ny 13 mey</div>
                    <div class="top-left-inner">
                        <div class="top-left-text">
                            <?php if (!empty($topLeft)): ?>
                                <div class="quote-title">
                                    <a href="<?php echo htmlspecialchars($topLeft['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                        <?php echo htmlspecialchars($topLeft['titre'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="quote-title">&nbsp;</div>
                            <?php endif; ?>
                        </div>

                        <div style="position:relative;">
                            <?php if (!empty($topLeft) && !empty($topLeft['cover_image'])): ?>
                                <a href="<?php echo htmlspecialchars($topLeft['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                    <img class="top-left-img" src="<?php echo htmlspecialchars($topLeft['cover_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Image de la publication <?php echo htmlspecialchars($topLeft['titre'], ENT_QUOTES, 'UTF-8'); ?>">
                                </a>
                            <?php else: ?>
                                <div class="top-left-img" style="background: linear-gradient(135deg,#a8c8e8,#7090b0); display:flex;align-items:center;justify-content:center;flex-direction:column;">
                                    <div style="width:12px;height:40px;background:#1a3a8f;margin-bottom:4px;"></div>
                                    <div style="width:30px;height:20px;background:linear-gradient(to bottom,#fff 33%,#c00 33%,#c00 66%,#007a33 66%);"></div>
                                </div>
                            <?php endif; ?>
                            <div class="page-num" style="position:absolute;bottom:0;right:0;">03</div>
                        </div>
                    </div>
                </div>

                <!-- Center: Masthead -->
                <div class="masthead">
                    <div class="masthead-logo">
                        <svg class="logo-svg" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg">
                            <rect width="60" height="60" fill="white"/>
                            <rect x="0" y="0" width="20" height="60" fill="#c00"/>
                            <rect x="0" y="0" width="20" height="30" fill="#fff"/>
                            <rect x="20" y="0" width="40" height="30" fill="#c00"/>
                            <rect x="20" y="30" width="40" height="30" fill="#007a33"/>
                            <g transform="translate(22, 8)">
                                <rect x="8" y="20" width="16" height="22" rx="3" fill="#c00"/>
                                <rect x="6" y="8" width="4" height="16" rx="2" fill="#c00"/>
                                <rect x="10" y="5" width="4" height="16" rx="2" fill="#c00"/>
                                <rect x="14" y="6" width="4" height="15" rx="2" fill="#c00"/>
                                <rect x="18" y="9" width="4" height="12" rx="2" fill="#c00"/>
                                <rect x="2" y="12" width="6" height="10" rx="2" fill="#c00"/>
                            </g>
                        </svg>

                        <div class="logo-text">
                            <div class="line1">TIA</div>
                            <div class="line2">TANINDRAZANA</div>
                        </div>
                    </div>
                    <div class="tagline">SAHY MIJORO HO AN'I <span>GASIKARA</span></div>
                    <div class="meta-line">
                        Mivoaka isan'andro &nbsp;|&nbsp; Laharana : <strong><?php echo htmlspecialchars((string) ($currentPage ?? 1), ENT_QUOTES, 'UTF-8'); ?></strong> &nbsp;|&nbsp; <?php echo htmlspecialchars(date('d/m/Y'), ENT_QUOTES, 'UTF-8'); ?><br>
                        Vidiny <strong>600 Ar</strong> &nbsp;|&nbsp; www.tiatanindrazana.mg
                    </div>
                </div>

                <!-- Right -->
                <div class="top-right">
                    <div class="section-label">Politika</div>
                    <div class="person-name">
                        <?php if (!empty($topRight)): ?>
                            <a href="<?php echo htmlspecialchars($topRight['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                <?php echo htmlspecialchars($topRight['titre'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        <?php else: ?>
                            &nbsp;
                        <?php endif; ?>
                    </div>
                    <div class="top-right-inner">
                        <div style="position:relative;">
                            <div class="page-num-right">02</div>
                        </div>

                        <div style="position:relative;">
                            <?php if (!empty($topRight) && !empty($topRight['cover_image'])): ?>
                                <a href="<?php echo htmlspecialchars($topRight['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                    <img class="top-right-img" src="<?php echo htmlspecialchars($topRight['cover_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Image de la publication <?php echo htmlspecialchars($topRight['titre'], ENT_QUOTES, 'UTF-8'); ?>">
                                </a>
                            <?php else: ?>
                                <div class="top-right-img" style="background: linear-gradient(to bottom, #c47030 0%, #8a4a1a 50%, #5a3010 100%); display:flex;align-items:flex-end;justify-content:center;padding-bottom:4px;">
                                    <div style="width:80px;height:30px;background:#333;border-radius:4px 6px 4px 4px;position:relative;">
                                        <div style="position:absolute;top:-18px;left:10px;width:50px;height:20px;background:#444;border-radius:4px 4px 0 0;"></div>
                                        <div style="position:absolute;bottom:-6px;left:8px;width:14px;height:14px;background:#222;border-radius:50%;border:2px solid #666;"></div>
                                        <div style="position:absolute;bottom:-6px;right:8px;width:14px;height:14px;background:#222;border-radius:50%;border:2px solid #666;"></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div><!-- end top-section -->

            <!-- HERO BANNER -->
            <div class="hero">
                <div class="hero-byline">
                    <?php echo !empty($hero) ? htmlspecialchars($hero['date_publication'], ENT_QUOTES, 'UTF-8') : ' '; ?>
                </div>
                <div class="hero-headline">
                    <?php if (!empty($hero)): ?>
                        <a href="<?php echo htmlspecialchars($hero['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                            <?php echo htmlspecialchars($hero['titre'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php else: ?>
                        &nbsp;
                    <?php endif; ?>
                </div>
                <div class="hero-page">03</div>
            </div>

            <!-- HERO IMAGE -->
            <div class="hero-image">
                <?php if (!empty($hero) && !empty($hero['cover_image'])): ?>
                    <a href="<?php echo htmlspecialchars($hero['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>;display:block;width:100%;height:100%;">
                        <img src="<?php echo htmlspecialchars($hero['cover_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Image de la publication <?php echo htmlspecialchars($hero['titre'], ENT_QUOTES, 'UTF-8'); ?>">
                    </a>
                <?php else: ?>
                    <div class="hero-scene">
                        <div style="width:100%;display:flex;justify-content:center;align-items:flex-end;gap:10px;padding-bottom:10px;">
                            <div style="display:flex;flex-direction:column;align-items:center;">
                                <div style="width:24px;height:40px;background:linear-gradient(to bottom,#1e3a6e,#152943);border-radius:12px 12px 4px 4px;"></div>
                                <div style="width:40px;height:8px;background:#555;margin-top:2px;"></div>
                                <div style="width:3px;height:50px;background:#777;"></div>
                                <div style="width:50px;height:8px;background:#5a4a2a;border-radius:2px;"></div>
                            </div>
                            <div style="display:flex;gap:6px;align-items:flex-end;margin-left:10px;">
                                <div style="width:22px;height:44px;background:linear-gradient(to bottom,#1e3a6e,#0d2040);border-radius:11px 11px 4px 4px;"></div>
                                <div style="width:22px;height:50px;background:linear-gradient(to bottom,#8b0000,#5a0000);border-radius:11px 11px 4px 4px;"></div>
                                <div style="width:22px;height:44px;background:linear-gradient(to bottom,#1e3a6e,#0d2040);border-radius:11px 11px 4px 4px;"></div>
                                <div style="width:22px;height:48px;background:linear-gradient(to bottom,#2a4a2a,#1a3a1a);border-radius:11px 11px 4px 4px;"></div>
                                <div style="width:22px;height:44px;background:linear-gradient(to bottom,#1e3a6e,#0d2040);border-radius:11px 11px 4px 4px;"></div>
                            </div>
                            <div style="display:flex;gap:8px;align-items:flex-end;margin-left:8px;">
                                <div style="display:flex;flex-direction:column;align-items:center;">
                                    <div style="width:30px;height:20px;background:linear-gradient(to bottom,#fff 33%,#c00 33%,#c00 66%,#007a33 66%);margin-bottom:0;"></div>
                                    <div style="width:2px;height:60px;background:#888;"></div>
                                </div>
                                <div style="display:flex;flex-direction:column;align-items:center;">
                                    <div style="width:30px;height:20px;background:linear-gradient(to bottom,#fff 33%,#c00 33%,#c00 66%,#007a33 66%);"></div>
                                    <div style="width:2px;height:55px;background:#888;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- FLAG STRIP -->
            <div class="hero-flag-strip">
                <div class="flag-white"></div>
                <div class="flag-red"></div>
                <div class="flag-green"></div>
            </div>

            <!-- MIDDLE SECTION -->
            <div class="middle-section">
                <div class="mid-col">
                    <div class="section-label">FONENAN'NY MPIANATRA ENY ANKATSO II</div>
                    <span class="page-tag">04</span>
                    <h2>
                        <?php if (!empty($midLeft)): ?>
                            <a href="<?php echo htmlspecialchars($midLeft['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                <?php echo htmlspecialchars($midLeft['titre'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        <?php else: ?>
                            &nbsp;
                        <?php endif; ?>
                    </h2>
                    <div class="mid-images">
                        <?php
                            $midLeftBg = (!empty($midLeft) && !empty($midLeft['cover_image']))
                                ? "background: url('" . htmlspecialchars($midLeft['cover_image'], ENT_QUOTES, 'UTF-8') . "') center/cover no-repeat;"
                                : '';
                        ?>
                        <div class="mid-img fire" style="<?php echo $midLeftBg; ?>"></div>
                        <div class="mid-img debris"></div>
                    </div>
                </div>

                <div class="col-divider"></div>

                <div class="mid-col">
                    <div class="section-label">TSY FANDRIAM-PAHALEMANA</div>
                    <span class="page-tag">05</span>
                    <h2>
                        <?php if (!empty($midRight)): ?>
                            <a href="<?php echo htmlspecialchars($midRight['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                <?php echo htmlspecialchars($midRight['titre'], ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        <?php else: ?>
                            &nbsp;
                        <?php endif; ?>
                    </h2>
                    <div class="mid-images">
                        <?php
                            $midRightBg = (!empty($midRight) && !empty($midRight['cover_image']))
                                ? "background: url('" . htmlspecialchars($midRight['cover_image'], ENT_QUOTES, 'UTF-8') . "') center/cover no-repeat;"
                                : '';
                        ?>
                        <div class="mid-img arrest" style="<?php echo $midRightBg; ?>"></div>
                        <div class="mid-img weapons"></div>
                    </div>
                </div>
            </div>

            <!-- BOTTOM ROW -->
            <div class="bottom-section">
                <div class="bot-col">
                    <div class="bot-inner">
                        <div>
                            <div class="section-label" style="color:#c00;font-weight:700;font-style:italic;">Mpidoroka Rôrô</div>
                            <h3>
                                <?php if (!empty($botLeft)): ?>
                                    <a href="<?php echo htmlspecialchars($botLeft['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                        <?php echo htmlspecialchars($botLeft['titre'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                <?php else: ?>
                                    &nbsp;
                                <?php endif; ?>
                            </h3>
                            <span class="bot-page">05</span>
                        </div>
                        <div class="bot-imgs">
                            <?php
                                $botLeftBg = (!empty($botLeft) && !empty($botLeft['cover_image']))
                                    ? "background: url('" . htmlspecialchars($botLeft['cover_image'], ENT_QUOTES, 'UTF-8') . "') center/cover no-repeat;"
                                    : '';
                            ?>
                            <div class="bot-img person" style="<?php echo $botLeftBg; ?>"></div>
                            <div class="bot-img person2"></div>
                        </div>
                    </div>
                </div>

                <div class="col-divider" style="background:#ccc;"></div>

                <div class="bot-col">
                    <div class="bot-inner">
                        <div>
                            <div class="section-label" style="color:#c00;font-weight:700;font-style:italic;">Fanomanan-tenan'ny Barea</div>
                            <h3>
                                <?php if (!empty($botRight)): ?>
                                    <a href="<?php echo htmlspecialchars($botRight['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                        <?php echo htmlspecialchars($botRight['titre'], ENT_QUOTES, 'UTF-8'); ?>
                                    </a>
                                <?php else: ?>
                                    &nbsp;
                                <?php endif; ?>
                            </h3>
                            <span class="bot-page">06</span>
                        </div>
                        <div class="bot-imgs">
                            <?php
                                $botRightBg = (!empty($botRight) && !empty($botRight['cover_image']))
                                    ? "background: url('" . htmlspecialchars($botRight['cover_image'], ENT_QUOTES, 'UTF-8') . "') center/cover no-repeat;"
                                    : '';
                            ?>
                            <div class="bot-img football" style="<?php echo $botRightBg; ?>"></div>
                            <div class="bot-img team"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REST OF THE LIST (same bottom-row template, 2 per row) -->
            <?php foreach (array_chunk($rest, 2) as $pair): ?>
                <?php $left = $pair[0] ?? null; $right = $pair[1] ?? null; ?>
                <div class="bottom-section">
                    <div class="bot-col">
                        <div class="bot-inner">
                            <div>
                                <div class="section-label" style="color:#c00;font-weight:700;font-style:italic;">Vaovao</div>
                                <h3>
                                    <?php if (!empty($left)): ?>
                                        <a href="<?php echo htmlspecialchars($left['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                            <?php echo htmlspecialchars($left['titre'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    <?php else: ?>
                                        &nbsp;
                                    <?php endif; ?>
                                </h3>
                                <span class="bot-page">&nbsp;</span>
                            </div>
                            <div class="bot-imgs">
                                <?php
                                    $leftBg = (!empty($left) && !empty($left['cover_image']))
                                        ? "background: url('" . htmlspecialchars($left['cover_image'], ENT_QUOTES, 'UTF-8') . "') center/cover no-repeat;"
                                        : '';
                                ?>
                                <div class="bot-img person" style="<?php echo $leftBg; ?>"></div>
                                <div class="bot-img person2"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-divider" style="background:#ccc;"></div>

                    <div class="bot-col">
                        <div class="bot-inner">
                            <div>
                                <div class="section-label" style="color:#c00;font-weight:700;font-style:italic;">Vaovao</div>
                                <h3>
                                    <?php if (!empty($right)): ?>
                                        <a href="<?php echo htmlspecialchars($right['route_html'], ENT_QUOTES, 'UTF-8'); ?>" style="<?php echo $linkStyle; ?>">
                                            <?php echo htmlspecialchars($right['titre'], ENT_QUOTES, 'UTF-8'); ?>
                                        </a>
                                    <?php else: ?>
                                        &nbsp;
                                    <?php endif; ?>
                                </h3>
                                <span class="bot-page">&nbsp;</span>
                            </div>
                            <div class="bot-imgs">
                                <?php
                                    $rightBg = (!empty($right) && !empty($right['cover_image']))
                                        ? "background: url('" . htmlspecialchars($right['cover_image'], ENT_QUOTES, 'UTF-8') . "') center/cover no-repeat;"
                                        : '';
                                ?>
                                <div class="bot-img football" style="<?php echo $rightBg; ?>"></div>
                                <div class="bot-img team"></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($totalPages) && $totalPages > 1): ?>
                <div style="padding: 10px; text-align: center; border-top: 1px solid #ddd;">
                    <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                        <?php $isActive = !empty($currentPage) && $page === $currentPage; ?>
                        <a href="<?php echo htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8'); ?>/front/page/<?php echo (int) $page; ?>" style="<?php echo $linkStyle; ?>;padding:2px 6px;border:1px solid #ccc;margin:0 2px;display:inline-block;<?php echo $isActive ? 'background:#c00;color:#fff;border-color:#c00;' : ''; ?>">
                            <?php echo (int) $page; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>
