<?php
// Database configuration
$host = 'db';
$dbname = 'todo_db';
$username = 'root';
$password = 'secret';

try {
    // Create connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Truncate table
    $conn->exec("TRUNCATE TABLE tasks");
    
    // Tareas de ejemplo
    $tasks = [
        ['Completar la aplicación de tareas', 0, date('Y-m-d H:i:s')],
        ['Probar los endpoints de la API', 0, date('Y-m-d H:i:s', strtotime('-1 day'))],
        ['Diseñar la interfaz de usuario', 1, date('Y-m-d H:i:s', strtotime('-2 days'))],
        ['Configurar la base de datos', 1, date('Y-m-d H:i:s', strtotime('-3 days'))],
        ['Revisar la documentación', 0, date('Y-m-d H:i:s', strtotime('-4 days'))],
        ['Implementar funcionalidad de búsqueda', 0, date('Y-m-d H:i:s', strtotime('-5 days'))],
        ['Agregar filtros de tareas', 0, date('Y-m-d H:i:s', strtotime('-6 days'))],
        ['Mejorar la respuesta de la API', 0, date('Y-m-d H:i:s', strtotime('-1 week'))],
        ['Optimizar consultas a la base de datos', 1, date('Y-m-d H:i:s', strtotime('-1 week -1 day'))],
        ['Realizar pruebas de rendimiento', 0, date('Y-m-d H:i:s', strtotime('-1 week -2 days'))]
    ];

    // Prepare and execute insert statement
    $stmt = $conn->prepare("INSERT INTO tasks (title, completed, created_at) VALUES (?, ?, ?)");
    
    foreach ($tasks as $task) {
        $stmt->execute($task);
    }
    
    echo "Base de datos poblada con éxito. Se insertaron " . count($tasks) . " tareas.\n";
    
    // Show inserted tasks
    $stmt = $conn->query("SELECT * FROM tasks");
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nTareas en la base de datos:\n";
    foreach ($tasks as $task) {
        echo "- ID: {$task['id']}, Título: {$task['title']}, Estado: " . ($task['completed'] ? 'Completada' : 'Pendiente') . "\n";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
