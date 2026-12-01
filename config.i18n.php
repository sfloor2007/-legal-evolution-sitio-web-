<?php
// config/i18n.php
$lang = (isset($_GET['lang']) && in_array($_GET['lang'], ['es', 'en'], true)) ? $_GET['lang'] : 'es';

$textos = [
    'es' => [
        'titulo_contacto' => 'Contacto y Solicitud de Reunión',
        'aviso_confidencial' => 'Por seguridad, no incluya información confidencial ni documentación sensible en este primer contacto.',
        'nombre' => 'Nombre completo',
        'correo' => 'Correo electrónico',
        'servicio' => 'Servicio de interés',
        'servicios' => [
            'Auditoria y aseguramiento',
            'Tributacion y contabilidad',
            'Asesoria empresarial y financiera',
            'Cumplimiento y gestion de riesgos',
            'Servicios corporativos'
        ],
        'tipo' => 'Tipo de solicitud',
        'tipo_contacto' => 'Consulta general',
        'tipo_reunion' => 'Solicitud de reunión (45 min · Lun–Vie 09:00–17:00 Ecuador)',
        'modalidad' => 'Modalidad de reunión',
        'presencial' => 'Presencial (Guayaquil)',
        'virtual' => 'Virtual',
        'fecha' => 'Fecha preferida',
        'hora' => 'Hora preferida (09:00 a 16:15)',
        'mensaje' => 'Mensaje o motivo general',
        'consentimiento' => 'He leído y acepto la Política de Privacidad y el tratamiento de mis datos personales.',
        'enviar' => 'Enviar solicitud',
        'ok_msg' => 'Su solicitud ha sido registrada correctamente. Nuestro equipo revisará disponibilidad y le confirmará por correo o WhatsApp (esta solicitud no constituye una cita confirmada).',
        'err_horario' => 'Las reuniones solo pueden solicitarse de lunes a viernes entre 09:00 y 17:00 (hora de Ecuador, bloques de 45 min).'
    ],
    'en' => [
        'titulo_contacto' => 'Contact & Meeting Request',
        'aviso_confidencial' => 'For your security, please do not include confidential information or sensitive documents in this initial contact.',
        'nombre' => 'Full name',
        'correo' => 'Email address',
        'servicio' => 'Service of interest',
        'servicios' => [
            'Audit & Assurance',
            'Tax & Accounting',
            'Business & Financial Advisory',
            'Compliance & Risk Management',
            'Corporate Services'
        ],
        'tipo' => 'Request type',
        'tipo_contacto' => 'General inquiry',
        'tipo_reunion' => 'Meeting request (45 min · Mon–Fri 09:00–17:00 Ecuador time)',
        'modalidad' => 'Meeting format',
        'presencial' => 'In-person (Guayaquil)',
        'virtual' => 'Virtual',
        'fecha' => 'Preferred date',
        'hora' => 'Preferred time (09:00 to 16:15)',
        'mensaje' => 'Message or general purpose',
        'consentimiento' => 'I have read and accept the Privacy Policy and the processing of my personal data.',
        'enviar' => 'Submit request',
        'ok_msg' => 'Your request has been recorded. Our team will review availability and confirm via email or WhatsApp (this request is not a confirmed appointment).',
        'err_horario' => 'Meetings can only be requested Monday through Friday between 09:00 and 17:00 (Ecuador time, 45-minute slots).'
    ]
];

$t = $textos[$lang];
