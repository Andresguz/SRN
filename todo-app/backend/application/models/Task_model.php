<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function get_tasks() {
        $query = $this->db->get('tasks');
        return $query->result();
    }
    
    public function get_task($id) {
        $query = $this->db->get_where('tasks', array('id' => $id));
        return $query->row();
    }
    
    public function create_task($data) {
        $this->db->insert('tasks', $data);
        return $this->db->insert_id();
    }
    
    public function update_task($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tasks', $data);
    }
    
    public function delete_task($id) {
        return $this->db->delete('tasks', array('id' => $id));
    }
}
