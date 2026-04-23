<?php
namespace local_alerta\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir.'/formslib.php');

class enviar_form extends \moodleform {

    public function definition() {
        global $DB;

        $mform = $this->_form;

        // Usuarios (simple MVP)
        $users = $DB->get_records_menu('user', ['deleted' => 0], '', 'id, email');

        $mform->addElement('select', 'userid', 'Seleccionar usuario', $users);
        $mform->addRule('userid', null, 'required');

        // Asunto opcional override
        $mform->addElement('text', 'subject', 'Asunto (opcional)');
        $mform->setType('subject', PARAM_TEXT);

        // Mensaje opcional override
        $mform->addElement('textarea', 'mensaje', 'Mensaje (opcional)');
        $mform->setType('mensaje', PARAM_TEXT);

        $this->add_action_buttons(true, 'Enviar correo');
    }
}