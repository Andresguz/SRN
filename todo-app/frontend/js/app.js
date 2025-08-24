// URL base de la API
const API_URL = 'http://localhost:8080/api';

// Variables globales
let currentEditId = null;

// Elementos del DOM
const taskInput = document.getElementById('taskInput');
const taskTableBody = document.getElementById('taskTableBody');
const statusMessage = document.getElementById('statusMessage');

// Cargar tareas al iniciar
document.addEventListener('DOMContentLoaded', () => {
    loadTasks();
    
    // Configurar el evento de tecla Enter en el input
    taskInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            if (currentEditId) {
                updateTask();
            } else {
                addTask();
            }
        }
    });
});

// Mostrar mensaje de estado
function showMessage(message, type = 'success') {
    statusMessage.textContent = message;
    statusMessage.className = `status-message ${type}`;
    
    // Ocultar el mensaje después de 3 segundos
    setTimeout(() => {
        statusMessage.className = 'status-message';
    }, 3000);
}

// Cargar tareas desde la API
async function loadTasks() {
    try {
        const response = await fetch(`${API_URL}/tasks`);
        const tasks = await response.json();
        
        // Limpiar la tabla
        taskTableBody.innerHTML = '';
        
        if (tasks.length === 0) {
            const row = document.createElement('tr');
            row.innerHTML = '<td colspan="4" style="text-align: center;">No hay tareas. ¡Agrega una!</td>';
            taskTableBody.appendChild(row);
            return;
        }
        
        // Agregar cada tarea a la tabla
        tasks.forEach(task => {
            const row = document.createElement('tr');
            row.dataset.id = task.id;
            row.innerHTML = `
                <td>${task.id}</td>
                <td>${escapeHtml(task.title)}</td>
                <td class="${task.completed ? 'completed' : 'pending'}">
                    ${task.completed ? 'Completada' : 'Pendiente'}
                </td>
                <td>
                    <button class="complete-btn" onclick="toggleTaskStatus(${task.id}, ${task.completed ? 'false' : 'true'})">
                        ${task.completed ? 'Pendiente' : 'Completar'}
                    </button>
                    <button class="edit-btn" onclick="editTask(${task.id}, '${escapeHtml(task.title)}')">Editar</button>
                    <button class="delete-btn" onclick="deleteTask(${task.id})">Eliminar</button>
                </td>
            `;
            taskTableBody.appendChild(row);
        });
    } catch (error) {
        console.error('Error al cargar tareas:', error);
        showMessage('Error al cargar las tareas', 'error');
    }
}

// Agregar una nueva tarea
async function addTask() {
    const title = taskInput.value.trim();
    
    if (!title) {
        showMessage('Por favor ingresa una tarea', 'error');
        return;
    }
    
    try {
        const response = await fetch(`${API_URL}/tasks/create`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ title })
        });
        
        if (!response.ok) {
            throw new Error('Error al crear la tarea');
        }
        
        taskInput.value = '';
        loadTasks();
        showMessage('Tarea agregada correctamente');
    } catch (error) {
        console.error('Error al agregar tarea:', error);
        showMessage('Error al agregar la tarea', 'error');
    }
}

// Editar una tarea
function editTask(id, title) {
    currentEditId = id;
    taskInput.value = title;
    taskInput.focus();
    
    // Cambiar el texto del botón a "Actualizar"
    const addButton = document.querySelector('.task-form button');
    addButton.textContent = 'Actualizar';
    addButton.setAttribute('onclick', 'updateTask()');
    
    // Agregar botón de cancelar si no existe
    if (!document.getElementById('cancelButton')) {
        const cancelButton = document.createElement('button');
        cancelButton.textContent = 'Cancelar';
        cancelButton.id = 'cancelButton';
        cancelButton.onclick = cancelEdit;
        document.querySelector('.task-form').appendChild(cancelButton);
    }
}

// Actualizar una tarea
async function updateTask() {
    const title = taskInput.value.trim();
    
    if (!title) {
        showMessage('Por favor ingresa una tarea', 'error');
        return;
    }
    
    try {
        const response = await fetch(`${API_URL}/tasks/update/${currentEditId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ title })
        });
        
        if (!response.ok) {
            throw new Error('Error al actualizar la tarea');
        }
        
        cancelEdit();
        loadTasks();
        showMessage('Tarea actualizada correctamente');
    } catch (error) {
        console.error('Error al actualizar tarea:', error);
        showMessage('Error al actualizar la tarea', 'error');
    }
}

// Cancelar edición
function cancelEdit() {
    currentEditId = null;
    taskInput.value = '';
    
    // Restaurar el botón de agregar
    const addButton = document.querySelector('.task-form button');
    addButton.textContent = 'Agregar';
    addButton.setAttribute('onclick', 'addTask()');
    
    // Eliminar botón de cancelar
    const cancelButton = document.getElementById('cancelButton');
    if (cancelButton) {
        cancelButton.remove();
    }
}

// Eliminar una tarea
async function deleteTask(id) {
    if (!confirm('¿Estás seguro de que quieres eliminar esta tarea?')) {
        return;
    }
    
    try {
        const response = await fetch(`${API_URL}/tasks/delete/${id}`, {
            method: 'DELETE'
        });
        
        if (!response.ok) {
            throw new Error('Error al eliminar la tarea');
        }
        
        loadTasks();
        showMessage('Tarea eliminada correctamente');
    } catch (error) {
        console.error('Error al eliminar tarea:', error);
        showMessage('Error al eliminar la tarea', 'error');
    }
}

// Cambiar el estado de una tarea (completada/pendiente)
async function toggleTaskStatus(id, completed) {
    try {
        const response = await fetch(`${API_URL}/tasks/status/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ completed: completed ? 1 : 0 })
        });
        
        if (!response.ok) {
            throw new Error('Error al actualizar el estado de la tarea');
        }
        
        loadTasks();
        showMessage(`Tarea marcada como ${completed ? 'completada' : 'pendiente'}`);
    } catch (error) {
        console.error('Error al cambiar estado de la tarea:', error);
        showMessage('Error al actualizar el estado de la tarea', 'error');
    }
}

// Función auxiliar para escapar HTML
function escapeHtml(unsafe) {
    if (!unsafe) return '';
    return unsafe
        .toString()
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// Hacer funciones disponibles globalmente
window.addTask = addTask;
window.editTask = editTask;
window.updateTask = updateTask;
window.cancelEdit = cancelEdit;
window.deleteTask = deleteTask;
window.toggleTaskStatus = toggleTaskStatus;
