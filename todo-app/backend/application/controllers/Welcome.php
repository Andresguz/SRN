<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
    
    public function index() {
        // Serve the frontend HTML file
        $this->load->view('welcome_message');
    }
}
