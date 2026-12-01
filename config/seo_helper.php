<?php
function renderSeoHead(string $title, string $description, string $lang, string $esPath, string $enPath): void {
    $base = rtrim(SITE_URL, '/');
    $esUrl = $base . $esPath;
    $enUrl = $base . $enPath;
    $canonical = ($lang === 'en') ? $enUrl : $esUrl;
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
    <link rel="alternate" hreflang="es" href="<?= htmlspecialchars($esUrl) ?>">
    <link rel="alternate" hreflang="en" href="<?= htmlspecialchars($enUrl) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($esUrl) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
    <meta property="og:type" content="website">
    <link rel="stylesheet" href="/styles.css">
    <?php
}
