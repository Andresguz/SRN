<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seed extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('task_model');
        
        // Only allow this controller to be accessed from command line or localhost
        if (!$this->input->is_cli_request() && !in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
            show_error('Only accessible from localhost', 403);
        }
    }
    
    public function index() {
        $this->load->view('seed_view');
    }
    
    public function run() {
        // Clear existing tasks
        $this->db->truncate('tasks');
        
        // Sample tasks
        $tasks = [
            [
                'title' => 'Completar la aplicación de tareas',
                'completed' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'title' => 'Probar los endpoints de la API',
                'completed' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-1 day'))
            ],
            [
                'title' => 'Diseñar la interfaz de usuario',
                'completed' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-2 days'))
            ],
            [
                'title' => 'Configurar la base de datos',
                'completed' => 1,
                'created_at' => date('Y-m-d H:i:s', strtotime('-3 days'))
            ],
            [
                'title' => 'Revisar la documentación',
                'completed' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-4 days'))
            ]
        ];
        
        // Insert sample tasks
        $this->db->insert_batch('tasks', $tasks);
        
        echo "Base de datos poblada con datos de ejemplo.\n";
        echo "Total de tareas insertadas: " . count($tasks) . "\n";
    }
}
