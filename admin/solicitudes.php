<?php
session_start();
if (empty($_SESSION['admin_id'])) {
    header('Location: /admin/login.php');
    exit;
}
require_once __DIR__ . '/../config/conexion.php';

if (empty($_SESSION['csrf_admin'])) {
    $_SESSION['csrf_admin'] = bin2hex(random_bytes(32));
}

$pdo = getDB();

// Actualizar estado manualmente (pendiente -> confirmada / rechazada)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf_admin'], $_POST['csrf_token'] ?? '')) {
    $id = (int)($_POST['id'] ?? 0);
    $nuevoEstado = $_POST['estado'] ?? '';
    if ($id > 0 && in_array($nuevoEstado, ['pendiente', 'confirmada', 'rechazada'], true)) {
        $upd = $pdo->prepare("UPDATE solicitudes_contacto SET estado = :estado WHERE id = :id");
        $upd->execute([':estado' => $nuevoEstado, ':id' => $id]);
    }
    header('Location: /admin/solicitudes.php');
    exit;
}

$solicitudes = $pdo->query("SELECT * FROM solicitudes_contacto ORDER BY creado_en DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitudes | Panel LEGAL EVOLUTION S.A.</title>
    <link rel="stylesheet" href="/styles.css">
    <style>
        table { width: 100%; border-collapse: collapse; background: #fff; font-size: .9rem; }
        th, td { border: 1px solid #cbd5e1; padding: .6rem; text-align: left; }
        th { background: #0b1f3a; color: #fff; }
        .badge { padding: .2rem .5rem; border-radius: 4px; font-weight: 700; text-transform: uppercase; font-size: .75rem; }
        .pendiente { background: #fef3c7; color: #92400e; }
        .confirmada { background: #d1fae5; color: #065f46; }
        .rechazada { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
<header class="topbar">
    <div class="container" style="display:flex; justify-content:space-between; align-items:center;">
        <strong>LEGAL EVOLUTION S.A. — Admin (<?= htmlspecialchars($_SESSION['admin_nombre']) ?>)</strong>
        <nav>
            <a href="/admin/solicitudes.php">Solicitudes</a> ·
            <a href="/admin/logout.php">Salir</a>
        </nav>
    </div>
</header>

<main class="container" style="max-width: 1140px;">
    <h1>Solicitudes de Contacto y Reuniones (Zona horaria: America/Guayaquil)</h1>
    <p>Nota: Tras aprobar una reunión, registre el evento en Google Calendar y confirme al cliente por correo o WhatsApp.</p>

    <table>
        <thead>
            <tr>
                <th>Fecha registro</th>
                <th>Tipo</th>
                <th>Cliente</th>
                <th>Servicio</th>
                <th>Agenda propuesta</th>
                <th>Mensaje</th>
                <th>Estado</th>
                <th>Acción manual</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($solicitudes as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['creado_en']) ?> (<?= strtoupper(htmlspecialchars($s['idioma'])) ?>)</td>
                <td><?= htmlspecialchars($s['tipo_solicitud']) ?></td>
                <td>
                    <strong><?= htmlspecialchars($s['nombre']) ?></strong><br>
                    <a href="mailto:<?= htmlspecialchars($s['correo']) ?>"><?= htmlspecialchars($s['correo']) ?></a>
                </td>
                <td><?= htmlspecialchars($s['servicio_interes']) ?></td>
                <td>
                    <?php if ($s['tipo_solicitud'] === 'reunion'): ?>
                        <?= htmlspecialchars($s['modalidad']) ?><br>
                        <?= htmlspecialchars($s['fecha_preferida']) ?> <?= htmlspecialchars(substr((string)$s['hora_preferida'], 0, 5)) ?> (45 min)
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
                <td><?= nl2br(htmlspecialchars($s['mensaje'])) ?></td>
                <td><span class="badge <?= htmlspecialchars($s['estado']) ?>"><?= htmlspecialchars($s['estado']) ?></span></td>
                <td>
                    <form method="POST" style="display:flex; gap:.3rem;">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_admin']) ?>">
                        <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                        <select name="estado">
                            <option value="pendiente" <?= $s['estado'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="confirmada" <?= $s['estado'] === 'confirmada' ? 'selected' : '' ?>>Confirmada</option>
                            <option value="rechazada" <?= $s['estado'] === 'rechazada' ? 'selected' : '' ?>>Rechazada</option>
                        </select>
                        <button type="submit" class="btn-dorado" style="padding:.35rem .6rem;">Guardar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
</body>
</html>
