<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Emergency_contacts extends API_Controller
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
     * Main endpoint method for Emergency Contacts API
     * 
     * GET/POST: api/emergency_contacts or api/emergency_contacts/index
     * Optional Params:
     * - employee_id / user_id: Filter by employee
     * - search: Search keyword
     */
    public function index()
    {
        $params = $this->get_input_data();

        $employee_id = isset($params['employee_id']) ? trim($params['employee_id']) : (isset($params['user_id']) ? trim($params['user_id']) : null);
        $search = isset($params['search']) ? trim($params['search']) : null;

        $this->db->select("
            CONCAT(e.first_name, ' ', e.last_name) AS employee_name,
            e.contact_no AS employee_phone,
            e.email AS employee_email,
            dept.department_name,
            desg.designation_name,
            c.contact_name,
            c.relation,
            c.mobile_phone,
            c.address_1 AS address,
            c.is_primary
        ", FALSE);
        $this->db->from('xin_employee_contacts c');
        $this->db->join('xin_employees e', 'c.employee_id = e.user_id', 'left');
        $this->db->join('xin_departments dept', 'e.department_id = dept.department_id', 'left');
        $this->db->join('xin_designations desg', 'e.designation_id = desg.designation_id', 'left');

        if (!empty($employee_id)) {
            $this->db->group_start();
            $this->db->where('c.employee_id', $employee_id);
            $this->db->or_where('e.employee_id', $employee_id);
            $this->db->group_end();
        }

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('c.contact_name', $search);
            $this->db->or_like('c.mobile_phone', $search);
            $this->db->or_like('c.work_email', $search);
            $this->db->or_like('c.relation', $search);
            $this->db->or_like("CONCAT(e.first_name, ' ', e.last_name)", $search);
            $this->db->or_like('e.email', $search);
            $this->db->or_like('e.contact_no', $search);
            $this->db->group_end();
        }

        $this->db->order_by('c.contact_id', 'DESC');
        $query = $this->db->get();
        $contacts = $query->result();

        $this->api_return([
            'status' => true,
            'message' => 'Emergency contacts retrieved successfully',
            'total_records' => count($contacts),
            'data' => $contacts
        ], 200);
    }
}
