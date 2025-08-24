<?php
// Load CodeIgniter's core
require_once 'backend/system/core/CodeIgniter.php';

// Get CodeIgniter instance
$CI =& get_instance();

// Load database library
$CI->load->database();

// Sample tasks data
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

// Truncate table
$CI->db->truncate('tasks');

// Insert sample data
$CI->db->insert_batch('tasks', $tasks);

echo "Base de datos poblada con éxito. Se insertaron " . count($tasks) . " tareas.\n";

// Show the inserted tasks
$query = $CI->db->get('tasks');
echo "\nTareas en la base de datos:\n";
echo str_repeat("-", 80) . "\n";
echo sprintf("%-5s | %-50s | %-10s | %-19s\n", "ID", "Título", "Completada", "Fecha de creación");
echo str_repeat("-", 80) . "\n";

foreach ($query->result() as $row) {
    echo sprintf("%-5d | %-50s | %-10s | %-19s\n", 
        $row->id, 
        substr($row->title, 0, 47) . (strlen($row->title) > 47 ? '...' : ''), 
        $row->completed ? 'Sí' : 'No', 
        $row->created_at
    );
}

echo str_repeat("-", 80) . "\n";
