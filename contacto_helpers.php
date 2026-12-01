<?php
// contacto_helpers.php
require_once __DIR__ . '/config/conexion.php';

function validarHorarioReunion(string $fecha, string $hora): bool {
    $tz = new DateTimeZone('America/Guayaquil');
    $dt = DateTime::createFromFormat('Y-m-d H:i', "$fecha $hora", $tz);
    if (!$dt) return false;

    $diaSemana = (int)$dt->format('N'); // 1 (Lun) a 7 (Dom)
    if ($diaSemana > 5) return false;

    $minutosInicio = ((int)$dt->format('H') * 60) + (int)$dt->format('i');
    $minutosFin = $minutosInicio + 45;

    // 09:00 = 540 min, 17:00 = 1020 min
    return ($minutosInicio >= 540 && $minutosFin <= 1020);
}

function notificarEquipo(array $datos): bool {
    // En producción, conectar aquí PHPMailer con credenciales SMTP autenticadas de LEGAL EVOLUTION
    $asunto = "[Web LEGAL EVOLUTION] Nueva solicitud ({$datos['tipo_solicitud']}) - {$datos['nombre']}";
    $cuerpo = "Nueva solicitud recibida:\n"
            . "Tipo: {$datos['tipo_solicitud']}\n"
            . "Idioma: {$datos['idioma']}\n"
            . "Nombre: {$datos['nombre']}\n"
            . "Correo: {$datos['correo']}\n"
            . "Servicio: {$datos['servicio_interes']}\n"
            . "Modalidad: " . ($datos['modalidad'] ?? 'N/A') . "\n"
            . "Fecha/Hora: " . ($datos['fecha_preferida'] ?? '') . " " . ($datos['hora_preferida'] ?? '') . " (America/Guayaquil)\n"
            . "Mensaje:\n{$datos['mensaje']}\n\n"
            . "Nota: Pendiente de revisión y confirmación manual.";

    $headers = "From: " . MAIL_FROM_NAME . " <" . MAIL_FROM . ">\r\n"
             . "Reply-To: {$datos['correo']}\r\n"
             . "Content-Type: text/plain; charset=UTF-8\r\n";

    return @mail(MAIL_NOTIFY_TO, $asunto, $cuerpo, $headers);
}
