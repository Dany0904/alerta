<?php
namespace local_alerta\task;

defined('MOODLE_INTERNAL') || die();

class enviar_correos extends \core\task\scheduled_task {

    public function get_name() {
        return get_string('task_enviar_correos', 'local_alerta');
    }

    public function execute() {
        global $DB;

        // MVP: enviar a todos los usuarios activos
        $users = $DB->get_records('user', [
            'deleted' => 0,
            'suspended' => 0
        ]);

        foreach ($users as $user) {
            \local_alerta\service\correo_manager::enviar($user);
        }
    }
}