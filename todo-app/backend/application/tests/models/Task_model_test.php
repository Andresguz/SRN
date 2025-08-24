<?php
class Task_model_test extends TestCase
{
    private $task_model;
    private $test_task_id;

    public function setUp(): void
    {
        $this->resetInstance();
        $this->CI->load->model('task_model');
        $this->task_model = $this->CI->task_model;
        
        // Create a test task
        $this->test_task_id = $this->task_model->create_task([
            'title' => 'Test Task',
            'completed' => false,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function test_get_tasks()
    {
        $tasks = $this->task_model->get_tasks();
        $this->assertIsArray($tasks);
        $this->assertNotEmpty($tasks);
    }

    public function test_get_task()
    {
        $task = $this->task_model->get_task($this->test_task_id);
        $this->assertIsObject($task);
        $this->assertEquals('Test Task', $task->title);
    }

    public function test_create_task()
    {
        $task_id = $this->task_model->create_task([
            'title' => 'New Test Task',
            'completed' => true,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $this->assertIsInt($task_id);
        $this->assertGreaterThan(0, $task_id);
        
        // Clean up
        $this->task_model->delete_task($task_id);
    }

    public function test_update_task()
    {
        $updated = $this->task_model->update_task($this->test_task_id, [
            'title' => 'Updated Test Task',
            'completed' => true
        ]);
        
        $this->assertTrue($updated);
        
        $task = $this->task_model->get_task($this->test_task_id);
        $this->assertEquals('Updated Test Task', $task->title);
        $this->assertTrue((bool)$task->completed);
    }

    public function test_delete_task()
    {
        $result = $this->task_model->delete_task($this->test_task_id);
        $this->assertTrue($result);
        
        $task = $this->task_model->get_task($this->test_task_id);
        $this->assertNull($task);
    }

    public function tearDown(): void
    {
        // Clean up any remaining test data
        if ($this->test_task_id) {
            $this->task_model->delete_task($this->test_task_id);
        }
    }
}
