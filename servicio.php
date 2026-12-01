<?php
require_once __DIR__ . '/config/i18n.php';
require_once __DIR__ . '/config/servicios_data.php';

$slug = $_GET['slug'] ?? '';
if (!isset($catalogo_servicios[$slug])) {
    http_response_code(404);
    exit('Servicio no encontrado.');
}
$info = $catalogo_servicios[$slug][$lang];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($info['titulo']) ?> | LEGAL EVOLUTION S.A.</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="topbar">
    <div class="container" style="display:flex; justify-content:space-between;">
        <a href="/index.php?lang=<?= htmlspecialchars($lang) ?>">LEGAL EVOLUTION S.A.</a>
        <nav>
            <a href="/servicios.php?lang=<?= htmlspecialchars($lang) ?>"><?= $lang === 'es' ? 'Servicios' : 'Services' ?></a> ·
            <a href="/contacto.php?lang=<?= htmlspecialchars($lang) ?>"><?= $lang === 'es' ? 'Contacto' : 'Contact' ?></a> ·
            <a href="?slug=<?= urlencode($slug) ?>&lang=es">ES</a> | <a href="?slug=<?= urlencode($slug) ?>&lang=en">EN</a>
        </nav>
    </div>
</header>

<main class="container">
    <h1><?= htmlspecialchars($info['titulo']) ?></h1>
    <p><strong><?= htmlspecialchars($info['resumen']) ?></strong></p>
    <p><?= htmlspecialchars($info['detalle']) ?></p>
    <a href="/contacto.php?lang=<?= htmlspecialchars($lang) ?>" class="btn-dorado" style="display:inline-block; text-decoration:none;">
        <?= $lang === 'es' ? 'Solicitar consulta sobre este servicio' : 'Request a consultation for this service' ?>
    </a>
</main>
</body>
</html>
