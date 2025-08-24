<?php
class Tasks_test extends TestCase
{
    private $test_task_id;

    public function setUp(): void
    {
        $this->resetInstance();
        $this->CI->load->model('task_model');
        
        // Create a test task
        $this->test_task_id = $this->CI->task_model->create_task([
            'title' => 'Test Task',
            'completed' => false,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function test_index()
    {
        $output = $this->request('GET', 'tasks');
        $this->assertResponseCode(200);
        $tasks = json_decode($output);
        $this->assertIsArray($tasks);
        $this->assertNotEmpty($tasks);
    }

    public function test_view_existing_task()
    {
        $output = $this->request('GET', "tasks/{$this->test_task_id}");
        $this->assertResponseCode(200);
        $task = json_decode($output);
        $this->assertIsObject($task);
        $this->assertEquals('Test Task', $task->title);
    }

    public function test_view_non_existing_task()
    {
        $output = $this->request('GET', 'tasks/999999');
        $this->assertResponseCode(404);
        $response = json_decode($output, true);
        $this->assertArrayHasKey('error', $response);
    }

    public function test_create_task()
    {
        $task_data = [
            'title' => 'New Test Task',
            'completed' => true
        ];
        
        $output = $this->request(
            'POST',
            'tasks/create',
            json_encode($task_data),
            ['Content-Type' => 'application/json']
        );
        
        $this->assertResponseCode(201);
        $task = json_decode($output);
        $this->assertEquals($task_data['title'], $task->title);
        $this->assertEquals($task_data['completed'], (bool)$task->completed);
        
        // Clean up
        $this->CI->task_model->delete_task($task->id);
    }

    public function test_update_task()
    {
        $update_data = [
            'title' => 'Updated Test Task',
            'completed' => true
        ];
        
        $output = $this->request(
            'PUT',
            "tasks/update/{$this->test_task_id}",
            json_encode($update_data),
            ['Content-Type' => 'application/json']
        );
        
        $this->assertResponseCode(200);
        $task = json_decode($output);
        $this->assertEquals($update_data['title'], $task->title);
        $this->assertEquals($update_data['completed'], (bool)$task->completed);
    }

    public function test_delete_task()
    {
        // First, create a task to delete
        $task_id = $this->CI->task_model->create_task([
            'title' => 'Task to delete',
            'completed' => false,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $output = $this->request('DELETE', "tasks/delete/{$task_id}");
        $this->assertResponseCode(200);
        
        // Verify the task was deleted
        $task = $this->CI->task_model->get_task($task_id);
        $this->assertNull($task);
    }

    public function tearDown(): void
    {
        // Clean up test data
        if ($this->test_task_id) {
            $this->CI->task_model->delete_task($this->test_task_id);
        }
    }
}
