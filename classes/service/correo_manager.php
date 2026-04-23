<?php
namespace local_alerta\service;

defined('MOODLE_INTERNAL') || die();

class correo_manager {

    public static function enviar($user, $subjectoverride = null, $mensajeoverride = null) {
        global $CFG;

        $fromemail = get_config('local_alerta', 'from_email');
        $fromname  = get_config('local_alerta', 'from_name');
        $subject   = $subjectoverride ?: get_config('local_alerta', 'subject');
        $template  = get_config('local_alerta', 'template');

        $mensaje = $mensajeoverride 
            ? self::procesar_template($mensajeoverride, $user)
            : self::procesar_template($template, $user);

        // DEBUG
        debugging("Enviando correo a: {$user->email}", DEBUG_DEVELOPER);
        debugging("From: {$fromemail}", DEBUG_DEVELOPER);
        debugging("Subject: {$subject}", DEBUG_DEVELOPER);

        $userfrom = \core_user::get_noreply_user();

        // Sobrescribir nombre si quieres
        $userfrom->firstname = $fromname ?: $userfrom->firstname;

        // Opcional: si quieres forzar email (no siempre necesario)
        if (!empty($fromemail)) {
            $userfrom->email = $fromemail;
        }

        $result = email_to_user(
            $user,
            $userfrom,
            $subject,
            strip_tags($mensaje),
            $mensaje
        );

        if (!$result) {
            debugging("FALLO al enviar correo a {$user->email}", DEBUG_DEVELOPER);
        }

        return $result;
    }

    private static function procesar_template($template, $user) {

        $vars = [
            '{nombre}' => fullname($user),
            '{email}'  => $user->email
        ];

        return str_replace(array_keys($vars), array_values($vars), $template);
    }
}