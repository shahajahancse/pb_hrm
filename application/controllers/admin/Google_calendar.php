<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Google_calendar extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Xin_model');
    }

    public function index()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = 'Google Calendar | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Google Calendar';
        $data['path_url'] = 'google_calendar';

        $data['google_client_id'] = $this->get_google_client_id();
        // Hardcode Asia/Dhaka since XAMPP defaults to UTC
        $data['system_timezone'] = 'Asia/Dhaka';

        $data['subview'] = $this->load->view('admin/google_calendar/google_calendar', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $data);
    }

    private function get_google_client_id()
    {
        $this->db->select('google_calendar_client_id');
        $this->db->where('setting_id', 1);
        $query = $this->db->get('xin_system_setting');
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return !empty($row->google_calendar_client_id) ? $row->google_calendar_client_id : '';
        }
        return '';
    }

    public function save_client_id()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $client_id = $this->input->post('client_id');
        if (!$this->db->field_exists('google_calendar_client_id', 'xin_system_setting')) {
            $this->db->query("ALTER TABLE `xin_system_setting` ADD `google_calendar_client_id` VARCHAR(255) NULL DEFAULT NULL");
        }

        $this->db->where('setting_id', 1);
        $this->db->update('xin_system_setting', ['google_calendar_client_id' => $client_id]);
        echo json_encode(['success' => true]);
    }

    /**
     * Get saved Google Token from database
     */
    public function get_token()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $this->ensure_token_table_exists();

        $this->db->where('user_id', $session['user_id']);
        $query = $this->db->get('xin_google_calendar_tokens');

        if ($query->num_rows() > 0) {
            echo json_encode($query->row());
        } else {
            echo json_encode(['access_token' => null]);
        }
    }

    /**
     * Save Google Token to database
     */
    public function save_token()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $this->ensure_token_table_exists();

        $access_token = $this->input->post('access_token');
        $email = $this->input->post('email');

        $data = [
            'user_id' => $session['user_id'],
            'access_token' => $access_token,
            'email' => $email,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Check if exists
        $this->db->where('user_id', $session['user_id']);
        $query = $this->db->get('xin_google_calendar_tokens');

        if ($query->num_rows() > 0) {
            $this->db->where('user_id', $session['user_id']);
            $this->db->update('xin_google_calendar_tokens', $data);
        } else {
            $this->db->insert('xin_google_calendar_tokens', $data);
        }

        echo json_encode(['success' => true]);
    }

    /**
     * Delete Google Token (Sign Out)
     */
    public function revoke_token()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $this->db->where('user_id', $session['user_id']);
        $this->db->delete('xin_google_calendar_tokens');
        echo json_encode(['success' => true]);
    }

    private function ensure_token_table_exists()
    {
        if (!$this->db->table_exists('xin_google_calendar_tokens')) {
            $this->db->query("CREATE TABLE `xin_google_calendar_tokens` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `user_id` INT(11) NOT NULL,
                `access_token` TEXT NOT NULL,
                `email` VARCHAR(255) NULL,
                `updated_at` DATETIME NOT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `user_id` (`user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
        }
    }

    public function get_hrm_events()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode([]);
            return;
        }

        $this->db->select('event_id as id, event_title as title, start_event_date as start, end_event_date as end, event_note as description, location');
        $this->db->from('xin_events');
        $query = $this->db->get();
        echo json_encode($query->result());
    }

    public function get_hrm_tasks()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode([]);
            return;
        }

        $this->db->select('id, title, status, created_at as start');
        $this->db->from('xin_todo_list');
        $this->db->where('user_id', $session['user_id']);
        $query = $this->db->get();
        echo json_encode($query->result());
    }

    public function get_my_attendance()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode([]);
            return;
        }

        $emp_id = $session['user_id'];
        $from = date('Y-m-d', strtotime('-3 months'));
        $to = date('Y-m-d', strtotime('+1 month'));

        $this->db->select('attendance_date, clock_in, clock_out, status, attendance_status, late_status');
        $this->db->from('xin_attendance_time');
        $this->db->where('employee_id', $emp_id);
        $this->db->where('attendance_date >=', $from);
        $this->db->where('attendance_date <=', $to);
        $this->db->order_by('attendance_date', 'ASC');
        $query = $this->db->get();
        echo json_encode($query->result());
    }

    public function get_my_leaves()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo json_encode([]);
            return;
        }

        $emp_id = $session['user_id'];
        $from = date('Y-m-d', strtotime('-3 months'));
        $to = date('Y-m-d', strtotime('+6 months'));

        $this->db->select('leave_id, from_date, to_date, status, reason, is_half_day');
        $this->db->from('xin_leave_applications');
        $this->db->where('employee_id', $emp_id);
        $this->db->where('from_date >=', $from);
        $this->db->where('to_date <=', $to);
        $this->db->order_by('from_date', 'ASC');
        $query = $this->db->get();
        echo json_encode($query->result());
    }
}
