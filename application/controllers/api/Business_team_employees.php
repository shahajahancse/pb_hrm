<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Business_team_employees extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Enable CORS
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With, Accept");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("X-Content-Type-Options: nosniff");
        header("X-Frame-Options: SAMEORIGIN");
        header("X-XSS-Protection: 1; mode=block");

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }

        $this->load->database();
        $this->load->helper(array('form', 'url', 'api_helper'));
    }

    /**
     * Helper to read input data from GET, POST, or JSON payload
     */
    private function get_input_data()
    {
        $input = $this->input->post(NULL, TRUE);
        if (empty($input)) {
            $raw_input = file_get_contents('php://input');
            if (!empty($raw_input)) {
                $decoded = json_decode($raw_input, TRUE);
                if (is_array($decoded)) {
                    $input = $decoded;
                }
            }
        }
        if (empty($input)) {
            $input = $this->input->get(NULL, TRUE);
        }
        return is_array($input) ? $input : array();
    }

    /**
     * Main endpoint method for Business Team Employees API
     * 
     * GET/POST: api/business_team_employees or api/business_team_employees/index
     * Filter: Department: Business Team, Designation: Business Development Executive (Technical Documentation Writer)
     */
    public function index()
    {
        $params = $this->get_input_data();

        $user_id = isset($params['user_id']) ? trim($params['user_id']) : (isset($params['employee_id']) ? trim($params['employee_id']) : null);
        $department_id = isset($params['department_id']) ? trim($params['department_id']) : null;
        $department_name = isset($params['department_name']) ? trim($params['department_name']) : null;
        $designation_id = isset($params['designation_id']) ? trim($params['designation_id']) : null;
        $designation_name = isset($params['designation_name']) ? trim($params['designation_name']) : null;
        $search = isset($params['search']) ? trim($params['search']) : null;

        $this->db->select("
            e.user_id,
            e.employee_id AS employee_code,
            e.first_name,
            e.last_name,
            CONCAT(e.first_name, ' ', e.last_name) AS full_name,
            e.email,
            e.contact_no,
            e.gender,
            e.date_of_joining,
            e.status,
            e.is_active,
            dept.department_id,
            dept.department_name,
            desg.designation_id,
            desg.designation_name,
            e.profile_picture
        ", FALSE);
        $this->db->from('xin_employees e');
        $this->db->join('xin_departments dept', 'e.department_id = dept.department_id', 'left');
        $this->db->join('xin_designations desg', 'e.designation_id = desg.designation_id', 'left');

        if (!empty($user_id)) {
            $this->db->group_start();
            $this->db->where('e.user_id', $user_id);
            $this->db->or_where('e.employee_id', $user_id);
            $this->db->group_end();
        }

        // Filter by Department: default to 'Business Team' if not explicitly overridden
        if (!empty($department_id)) {
            $this->db->where('e.department_id', $department_id);
        } elseif (!empty($department_name)) {
            $this->db->like('dept.department_name', $department_name);
        } else {
            $this->db->group_start();
            $this->db->where('dept.department_name', 'Business Team');
            $this->db->or_where('e.department_id', 5);
            $this->db->group_end();
        }

        // Filter by Designation: default to Business Development Executive & Technical Documentation Writer if not explicitly overridden
        if (!empty($designation_id)) {
            $this->db->where('e.designation_id', $designation_id);
        } elseif (!empty($designation_name)) {
            $this->db->like('desg.designation_name', $designation_name);
        } else {
            $this->db->group_start();
            $this->db->like('desg.designation_name', 'Business Development Executive');
            $this->db->or_like('desg.designation_name', 'Technical Documentation Writer');
            $this->db->group_end();
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like("CONCAT(e.first_name, ' ', e.last_name)", $search);
            $this->db->or_like('e.email', $search);
            $this->db->or_like('e.contact_no', $search);
            $this->db->or_like('e.employee_id', $search);
            $this->db->group_end();
        }

        $this->db->order_by('e.user_id', 'ASC');
        $query = $this->db->get();
        $employees = $query->result();

        $base_url = base_url();
        foreach ($employees as &$emp) {
            if (!empty($emp->profile_picture) && $emp->profile_picture != 'no_file') {
                $emp->profile_picture_url = $base_url . 'uploads/profile/' . $emp->profile_picture;
            } else {
                $emp->profile_picture_url = $base_url . 'uploads/profile/default.jpg';
            }
        }

        $this->api_return([
            'status' => true,
            'message' => 'Business team employees retrieved successfully',
            'department_filter' => 'Business Team',
            'designation_filter' => 'Business Development Executive (Technical Documentation Writer)',
            'total_records' => count($employees),
            'data' => $employees
        ], 200);
    }
}
