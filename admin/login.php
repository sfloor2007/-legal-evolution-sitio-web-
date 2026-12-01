<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = filter_var(trim($_POST['correo'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if ($correo && $password !== '') {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT id, nombre, password_hash FROM admin_usuarios WHERE correo = :correo AND activo = 1 LIMIT 1");
        $stmt->execute([':correo' => $correo]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_nombre'] = $user['nombre'];
            header('Location: /admin/solicitudes.php');
            exit;
        }
    }
    $error = 'Credenciales inválidas o usuario inactivo.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Administrativo | LEGAL EVOLUTION S.A.</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<main class="container" style="max-width: 420px; margin-top: 4rem;">
    <h1>Panel Administrativo</h1>
    <?php if ($error): ?><div class="alerta-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" class="form-corporativo">
        <label>Correo institucional
            <input type="email" name="correo" required>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn-dorado">Ingresar</button>
    </form>
</main>
</body>
</html>
