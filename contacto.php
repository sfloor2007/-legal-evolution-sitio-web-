<?php
session_start();
require_once __DIR__ . '/contacto_helpers.php';
require_once __DIR__ . '/config/i18n.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errores = [];
$exito = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Antispam: Honeypot + CSRF
    if (!empty($_POST['website_url']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errores[] = 'Solicitud no válida.';
    }

    $nombre = trim($_POST['nombre'] ?? '');
    $correo = filter_var(trim($_POST['correo'] ?? ''), FILTER_VALIDATE_EMAIL);
    $servicio = trim($_POST['servicio'] ?? '');
    $tipo = ($_POST['tipo_solicitud'] ?? 'contacto') === 'reunion' ? 'reunion' : 'contacto';
    $modalidad = in_array($_POST['modalidad'] ?? '', ['presencial', 'virtual'], true) ? $_POST['modalidad'] : null;
    $fecha = trim($_POST['fecha'] ?? '');
    $hora = trim($_POST['hora'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');
    $consentimiento = isset($_POST['consentimiento']) ? 1 : 0;

    if ($nombre === '' || !$correo || $servicio === '' || $mensaje === '' || !$consentimiento) {
        $errores[] = ($lang === 'es') ? 'Complete todos los campos obligatorios y acepte la política de privacidad.' : 'Please complete all required fields and accept the privacy policy.';
    }

    if ($tipo === 'reunion') {
        if (!$modalidad || !validarHorarioReunion($fecha, $hora)) {
            $errores[] = $t['err_horario'];
        }
    } else {
        $modalidad = null;
        $fecha = null;
        $hora = null;
    }

    if (empty($errores)) {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT INTO solicitudes_contacto 
            (tipo_solicitud, idioma, nombre, correo, servicio_interes, modalidad, fecha_preferida, hora_preferida, mensaje, consentimiento_privacidad, ip_origen, creado_en)
            VALUES (:tipo, :idioma, :nombre, :correo, :servicio, :modalidad, :fecha, :hora, :mensaje, :consentimiento, :ip, :creado)");

        $datos = [
            ':tipo' => $tipo,
            ':idioma' => $lang,
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':servicio' => $servicio,
            ':modalidad' => $modalidad,
            ':fecha' => $fecha,
            ':hora' => $hora,
            ':mensaje' => $mensaje,
            ':consentimiento' => $consentimiento,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            ':creado' => (new DateTime('now', new DateTimeZone('America/Guayaquil')))->format('Y-m-d H:i:s'),
        ];

        $stmt->execute($datos);
        notificarEquipo([
            'tipo_solicitud' => $tipo,
            'idioma' => $lang,
            'nombre' => $nombre,
            'correo' => $correo,
            'servicio_interes' => $servicio,
            'modalidad' => $modalidad,
            'fecha_preferida' => $fecha,
            'hora_preferida' => $hora,
            'mensaje' => $mensaje
        ]);
        $exito = true;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['titulo_contacto']) ?> | LEGAL EVOLUTION S.A.</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="topbar">
    <div class="container">
        <strong>LEGAL EVOLUTION S.A.</strong>
        <nav>
            <a href="?lang=es">ES</a> | <a href="?lang=en">EN</a>
        </nav>
    </div>
</header>

<main class="container">
    <h1><?= htmlspecialchars($t['titulo_contacto']) ?></h1>
    <p class="aviso-legal"><?= htmlspecialchars($t['aviso_confidencial']) ?></p>

    <?php if ($exito): ?>
        <div class="alerta-exito"><?= htmlspecialchars($t['ok_msg']) ?></div>
    <?php endif; ?>

    <?php foreach ($errores as $err): ?>
        <div class="alerta-error"><?= htmlspecialchars($err) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="?lang=<?= htmlspecialchars($lang) ?>" class="form-corporativo">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <!-- Campo honeypot antispam -->
        <input type="text" name="website_url" style="display:none" tabindex="-1" autocomplete="off">

        <label><?= htmlspecialchars($t['nombre']) ?> *
            <input type="text" name="nombre" required maxlength="150">
        </label>

        <label><?= htmlspecialchars($t['correo']) ?> *
            <input type="email" name="correo" required maxlength="150">
        </label>

        <label><?= htmlspecialchars($t['servicio']) ?> *
            <select name="servicio" required>
                <?php foreach ($t['servicios'] as $srv): ?>
                    <option value="<?= htmlspecialchars($srv) ?>"><?= htmlspecialchars($srv) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label><?= htmlspecialchars($t['tipo']) ?> *
            <select name="tipo_solicitud" id="tipo_solicitud">
                <option value="contacto"><?= htmlspecialchars($t['tipo_contacto']) ?></option>
                <option value="reunion"><?= htmlspecialchars($t['tipo_reunion']) ?></option>
            </select>
        </label>

        <div id="campos_reunion" style="display:none;">
            <label><?= htmlspecialchars($t['modalidad']) ?>
                <select name="modalidad">
                    <option value="virtual"><?= htmlspecialchars($t['virtual']) ?></option>
                    <option value="presencial"><?= htmlspecialchars($t['presencial']) ?></option>
                </select>
            </label>
            <label><?= htmlspecialchars($t['fecha']) ?>
                <input type="date" name="fecha">
            </label>
            <label><?= htmlspecialchars($t['hora']) ?>
                <input type="time" name="hora" min="09:00" max="16:15">
            </label>
        </div>

        <label><?= htmlspecialchars($t['mensaje']) ?> *
            <textarea name="mensaje" rows="4" required></textarea>
        </label>

        <label class="checkbox">
            <input type="checkbox" name="consentimiento" required>
            <?= htmlspecialchars($t['consentimiento']) ?>
        </label>

        <button type="submit" class="btn-dorado"><?= htmlspecialchars($t['enviar']) ?></button>
    </form>

    <p>
        WhatsApp: <a href="https://wa.me/593967800445" target="_blank" rel="noopener">+593 96 780 0445</a> ·
        Email: <a href="mailto:info@legal-evolution.com">info@legal-evolution.com</a>
    </p>
</main>
<script src="/main.js"></script>
</body>
</html>
