<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List App</title>
    <link rel="stylesheet" href="/frontend/css/styles.css">
</head>
<body>
    <div class="container">
        <h1>To-Do List</h1>
        
        <!-- Add Task Form -->
        <div class="add-task">
            <input type="text" id="taskInput" placeholder="Add a new task...">
            <button onclick="addTask()">Add Task</button>
        </div>
        
        <!-- Task List -->
        <ul id="taskList">
            <!-- Tasks will be added here dynamically -->
        </ul>
    </div>

    <script src="/frontend/js/app.js"></script>
</body>
</html>
