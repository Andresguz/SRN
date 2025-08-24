<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('task_model');
        $this->load->helper('url');
        $this->load->helper('url_helper');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
    }
    
    // Get all tasks
    public function index() {
        $tasks = $this->task_model->get_tasks();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($tasks));
    }
    
    // Get a single task
    public function view($id) {
        $task = $this->task_model->get_task($id);
        
        if ($task) {
            $this->output
                ->set_status_header(200)
                ->set_content_type('application/json')
                ->set_output(json_encode($task));
        } else {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Task not found']));
        }
    }
    
    // Create a new task
    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['title'])) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Title is required']));
            return;
        }
        
        $task_data = [
            'title' => $data['title'],
            'completed' => isset($data['completed']) ? (bool)$data['completed'] : false,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $id = $this->task_model->create_task($task_data);
        $task = $this->task_model->get_task($id);
        
        $this->output
            ->set_status_header(201)
            ->set_content_type('application/json')
            ->set_output(json_encode($task));
    }
    
    // Update a task
    public function update($id) {
        $task = $this->task_model->get_task($id);
        
        if (!$task) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Task not found']));
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $update_data = [];
        
        if (isset($data['title'])) {
            $update_data['title'] = $data['title'];
        }
        
        if (isset($data['completed'])) {
            $update_data['completed'] = (bool)$data['completed'];
        }
        
        $this->task_model->update_task($id, $update_data);
        $updated_task = $this->task_model->get_task($id);
        
        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode($updated_task));
    }
    
    // Delete a task
    public function delete($id) {
        $task = $this->task_model->get_task($id);
        
        if (!$task) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['error' => 'Task not found']));
            return;
        }
        
        $this->task_model->delete_task($id);
        
        $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode(['message' => 'Task deleted']));
    }
}
