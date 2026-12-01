<?php
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/config/servicios_data.php';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang === 'es' ? 'Servicios' : 'Services' ?> | LEGAL EVOLUTION S.A.</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="topbar">
    <div class="container" style="display:flex; justify-content:space-between;">
        <a href="/index.php?lang=<?= htmlspecialchars($lang) ?>">LEGAL EVOLUTION S.A.</a>
        <nav>
            <a href="/servicios.php?lang=<?= htmlspecialchars($lang) ?>"><?= $lang === 'es' ? 'Servicios' : 'Services' ?></a> ·
            <a href="/contacto.php?lang=<?= htmlspecialchars($lang) ?>"><?= $lang === 'es' ? 'Contacto' : 'Contact' ?></a> ·
            <a href="?lang=es">ES</a> | <a href="?lang=en">EN</a>
        </nav>
    </div>
</header>

<main class="container">
    <h1><?= $lang === 'es' ? 'Nuestras Líneas de Servicio' : 'Our Service Lines' ?></h1>
    <div style="display:grid; gap:1rem; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
        <?php foreach ($catalogo_servicios as $slug => $item): $info = $item[$lang]; ?>
            <article style="background:#fff; padding:1.25rem; border:1px solid #e2e8f0; border-top:3px solid #c59b27; border-radius:6px;">
                <h2><?= htmlspecialchars($info['titulo']) ?></h2>
                <p><?= htmlspecialchars($info['resumen']) ?></p>
                <a href="/servicio.php?slug=<?= urlencode($slug) ?>&lang=<?= htmlspecialchars($lang) ?>" class="btn-dorado" style="display:inline-block; text-decoration:none;">
                    <?= $lang === 'es' ? 'Ver detalle' : 'View details' ?>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
