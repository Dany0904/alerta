<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {

    $settings = new admin_settingpage('local_alerta', 'Alerta - Correos');

    // Remitente
    $settings->add(new admin_setting_configtext(
        'local_alerta/from_email',
        'Correo remitente',
        'Email desde el que se envían los mensajes',
        'no-reply@tusitio.com'
    ));

    $settings->add(new admin_setting_configtext(
        'local_alerta/from_name',
        'Nombre remitente',
        'Nombre del remitente',
        'Soporte'
    ));

    // Asunto
    $settings->add(new admin_setting_configtext(
        'local_alerta/subject',
        'Asunto',
        'Asunto del correo',
        'Seguimiento de actividad'
    ));

    // Plantilla
    $settings->add(new admin_setting_configtextarea(
        'local_alerta/template',
        'Plantilla del mensaje',
        'Variables: {nombre}, {email}',
        'Hola {nombre}, hemos notado actividad reciente en tu cuenta.'
    ));

    $smtphosts = get_config('moodle', 'smtphosts');

    if (empty($smtphosts)) {
        $warning = '⚠️ No hay SMTP configurado. Los correos no se enviarán.<br><br>' .
            html_writer::link(
                new moodle_url('/admin/settings.php', ['section' => 'outgoingmailconfig']),
                'Configurar ahora'
            );

        $settings->add(new admin_setting_heading(
            'local_alerta/smtpwarning',
            'Estado del correo',
            $warning
        ));
    }

    $ADMIN->add('localplugins', $settings);
}