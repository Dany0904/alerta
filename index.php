<?php
require('../../config.php');

require_login();

use local_alerta\form\enviar_form;
use local_alerta\service\correo_manager;

$PAGE->set_url('/local/alerta/index.php');
$PAGE->set_title('Enviar correos');
$PAGE->set_heading('Enviar correos personalizados');

echo $OUTPUT->header();
echo $OUTPUT->heading('Enviar correo');

$form = new enviar_form();

if ($form->is_cancelled()) {
    redirect($PAGE->url);
} else if ($data = $form->get_data()) {

    $user = $DB->get_record('user', ['id' => $data->userid], '*', MUST_EXIST);

    $resultado = correo_manager::enviar(
        $user,
        $data->subject,
        $data->mensaje
    );

    if ($resultado) {
        echo $OUTPUT->notification('Correo enviado correctamente', 'success');
    } else {
        echo $OUTPUT->notification('Error al enviar correo', 'error');
    }
}

$form->display();

echo $OUTPUT->footer();