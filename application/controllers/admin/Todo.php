<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todo extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("Todo_model");
        $this->load->model("Xin_model");
    }

    public function index() {
        $session = $this->session->userdata('username');
        if(empty($session)){ 
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $data['breadcrumbs'] = 'To-Do List';
        $data['path_url'] = 'todo';
        
        $data['user_id'] = $session['user_id'];
        $data['todos'] = $this->Todo_model->get_user_todos($session['user_id']);
        
        $data['subview'] = $this->load->view('admin/todo/todo_list', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $data);
    }
    
    public function add_task() {
        $session = $this->session->userdata('username');
        $title = $this->input->post('title');
        
        if($title && !empty($session)) {
            $data = array(
                'user_id' => $session['user_id'],
                'title' => $title,
                'status' => 0,
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->Todo_model->add_todo($data);
            
            // Return updated list
            $data['todos'] = $this->Todo_model->get_user_todos($session['user_id']);
            $this->load->view('admin/todo/todo_items', $data);
        }
    }

    public function update_status() {
        $session = $this->session->userdata('username');
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        
        if($id && !empty($session)) {
            $this->Todo_model->update_status($id, $session['user_id'], $status);
             // Return updated list
            $data['todos'] = $this->Todo_model->get_user_todos($session['user_id']);
            $this->load->view('admin/todo/todo_items', $data);
        }
    }

    public function delete_task() {
        $session = $this->session->userdata('username');
        $id = $this->input->post('id');
        
        if($id && !empty($session)) {
            $this->Todo_model->delete_todo($id, $session['user_id']);
             // Return updated list
            $data['todos'] = $this->Todo_model->get_user_todos($session['user_id']);
            $this->load->view('admin/todo/todo_items', $data);
        }
    }
}
