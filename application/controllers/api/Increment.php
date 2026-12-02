<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Increment extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Enable CORS
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With, Accept");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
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
     * Helper to parse input data from JSON payload, POST, or GET
     */
    private function get_input_data()
    {
        $raw_input = file_get_contents('php://input');
        $input = [];
        if (!empty($raw_input)) {
            $decoded = json_decode($raw_input, TRUE);
            if (is_array($decoded)) {
                $input = $decoded;
            }
        }
        if (empty($input)) {
            $input = $this->input->post(NULL, TRUE);
        }
        if (empty($input)) {
            $input = $this->input->get(NULL, TRUE);
        }
        return $input ? $input : [];
    }

    /**
     * Calculate difference in months between two dates
     */
    private function calculate_months($effective_date, $end_date)
    {
        if (empty($effective_date) || empty($end_date) || $end_date == '0000-00-00') {
            return 0;
        }
        try {
            $d1 = new DateTime($effective_date);
            $d2 = new DateTime($end_date);
            $diff = $d1->diff($d2);
            return ($diff->y * 12) + $diff->m;
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Remap requests so /api/increment/list and /api/increment route to get_list() safely across PHP versions
     */
    public function _remap($method, $params = array())
    {
        if ($method === 'list' || $method === 'index') {
            return call_user_func_array(array($this, 'get_list'), $params);
        }

        if (method_exists($this, $method)) {
            return call_user_func_array(array($this, $method), $params);
        }

        show_404();
    }

    /**
     * READ / LIST Increments
     * GET/POST: /api/increment or /api/increment/list
     */
    public function index()
    {
        $this->get_list();
    }

    public function get_list()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        $input = $this->get_input_data();

        $id           = isset($input['id']) ? $input['id'] : (isset($input['increment_id']) ? $input['increment_id'] : null);
        $emp_id       = isset($input['emp_id']) ? $input['emp_id'] : (isset($input['user_id']) ? $input['user_id'] : null);
        $status       = isset($input['status']) ? $input['status'] : 2; // Default 2 = Increment
        $start_date   = isset($input['start_date']) ? $input['start_date'] : null;
        $end_date     = isset($input['end_date']) ? $input['end_date'] : null;

        $this->db->select('
            emip.id,
            emip.emp_id as user_id,
            e.employee_id,
            e.first_name,
            e.last_name,
            e.email,
            e.date_of_joining as joining_date,
            d.department_name as current_department,
            od.department_name as old_department,
            des.designation_name as current_designation,
            odes.designation_name as old_designation,
            emip.old_dept_id,
            emip.old_desig_id,
            emip.old_salary as current_salary,
            emip.new_dept_id,
            emip.new_desig_id,
            emip.new_salary,
            (emip.new_salary - emip.old_salary) as increment_amount,
            emip.effective_date,
            emip.end_date,
            emip.status,
            emip.letter_status,
            emip.remark as remarks,
            emip.created_at
        ');
        $this->db->from('xin_employee_incre_prob as emip');
        $this->db->join('xin_employees as e', 'e.user_id = emip.emp_id', 'left');
        $this->db->join('xin_departments as d', 'd.department_id = emip.new_dept_id', 'left');
        $this->db->join('xin_departments as od', 'od.department_id = emip.old_dept_id', 'left');
        $this->db->join('xin_designations as des', 'des.designation_id = emip.new_desig_id', 'left');
        $this->db->join('xin_designations as odes', 'odes.designation_id = emip.old_desig_id', 'left');

        if (!empty($id)) {
            $this->db->where('emip.id', $id);
        }
        if (!empty($emp_id)) {
            $this->db->where('emip.emp_id', $emp_id);
        }
        if ($status !== 'all' && $status !== null && $status !== '') {
            $this->db->where('emip.status', $status);
        }
        if (!empty($start_date)) {
            $this->db->where('emip.effective_date >=', date('Y-m-d', strtotime($start_date)));
        }
        if (!empty($end_date)) {
            $this->db->where('emip.effective_date <=', date('Y-m-d', strtotime($end_date)));
        }

        $results = $this->db->order_by('emip.id', 'DESC')->get()->result();

        $formatted = [];
        foreach ($results as $row) {
            $type_label = 'Increment';
            if ($row->status == 1) $type_label = 'Probation to Regular';
            elseif ($row->status == 2) $type_label = 'Increment';
            elseif ($row->status == 3) $type_label = 'Promotion';
            elseif ($row->status == 4) $type_label = 'Intern to Probation';
            elseif ($row->status == 5) $type_label = 'Intern to Regular';
            elseif ($row->status == 6) $type_label = 'Salary Review';

            $months = $this->calculate_months($row->effective_date, $row->end_date);

            $first_name = !empty($row->first_name) ? $row->first_name : '';
            $last_name  = !empty($row->last_name) ? $row->last_name : '';

            $formatted[] = [
                'id' => (int) $row->id,
                'user_id' => (int) $row->user_id,
                'employee_id' => $row->employee_id,
                'employee_name' => trim($first_name . ' ' . $last_name),
                'email' => $row->email,
                'current_department' => $row->current_department ? $row->current_department : $row->old_department,
                'current_designation' => $row->current_designation ? $row->current_designation : $row->old_designation,
                'joining_date' => $row->joining_date,
                'type' => $type_label,
                'status' => (int) $row->status,
                'current_salary' => (float) $row->current_salary,
                'old_salary' => (float) $row->current_salary,
                'increment_amount' => (float) $row->increment_amount,
                'new_salary' => (float) $row->new_salary,
                'months' => $months,
                'effective_date' => $row->effective_date,
                'end_date' => $row->end_date,
                'remarks' => $row->remarks ? $row->remarks : '',
                'created_at' => $row->created_at,
            ];
        }

        $response_data = [
            'status' => true,
            'message' => 'successful',
            'total_records' => count($formatted),
            'total_increments_count' => count($formatted),
            'data' => $formatted
        ];

        $this->api_return($response_data, 200);
    }

    /**
     * EMPLOYEE WISE INCREMENT HISTORY & COUNTS
     * GET/POST: /api/increment/history or /api/increment/employee_history
     * Parameters:
     * - emp_id / user_id (Optional): Specific employee ID
     * - status (Optional): Default 2 = Increment (or 'all')
     */
    public function history()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        $input = $this->get_input_data();
        $emp_id = isset($input['emp_id']) ? $input['emp_id'] : (isset($input['user_id']) ? $input['user_id'] : null);
        $status = isset($input['status']) ? $input['status'] : 2;

        if (!empty($emp_id)) {
            // Single Employee Increment History & Count
            $emp = $this->db->select('e.user_id, e.employee_id, e.first_name, e.last_name, e.email, e.basic_salary, e.salary, e.date_of_joining, d.department_name, des.designation_name')
                ->from('xin_employees e')
                ->join('xin_departments d', 'd.department_id = e.department_id', 'left')
                ->join('xin_designations des', 'des.designation_id = e.designation_id', 'left')
                ->where('e.user_id', $emp_id)
                ->get()->row();

            if (empty($emp)) {
                $this->api_return([
                    'status' => false,
                    'message' => "Employee not found with user_id: $emp_id",
                    'data' => []
                ], 404);
                return;
            }

            $this->db->select('emip.*, d.department_name as new_department, od.department_name as old_department, des.designation_name as new_designation, odes.designation_name as old_designation')
                ->from('xin_employee_incre_prob emip')
                ->join('xin_departments d', 'd.department_id = emip.new_dept_id', 'left')
                ->join('xin_departments od', 'od.department_id = emip.old_dept_id', 'left')
                ->join('xin_designations des', 'des.designation_id = emip.new_desig_id', 'left')
                ->join('xin_designations odes', 'odes.designation_id = emip.old_desig_id', 'left')
                ->where('emip.emp_id', $emp_id);

            if ($status !== 'all' && $status !== null && $status !== '') {
                $this->db->where('emip.status', $status);
            }

            $records = $this->db->order_by('emip.effective_date', 'ASC')->order_by('emip.id', 'ASC')->get()->result();

            $history = [];
            $total_increment_amount = 0;
            $counter = 1;

            foreach ($records as $row) {
                $inc_amt = (float)($row->new_salary - $row->old_salary);
                $total_increment_amount += $inc_amt;
                $months = $this->calculate_months($row->effective_date, $row->end_date);

                $history[] = [
                    'increment_number' => $counter++,
                    'id' => (int) $row->id,
                    'current_salary' => (float) $row->old_salary,
                    'old_salary' => (float) $row->old_salary,
                    'increment_amount' => $inc_amt,
                    'new_salary' => (float) $row->new_salary,
                    'months' => $months,
                    'effective_date' => $row->effective_date,
                    'end_date' => $row->end_date,
                    'remarks' => $row->remark ? $row->remark : '',
                    'status' => (int) $row->status,
                    'created_at' => $row->created_at
                ];
            }

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'employee' => [
                    'user_id' => (int) $emp->user_id,
                    'employee_id' => $emp->employee_id,
                    'employee_name' => trim($emp->first_name . ' ' . $emp->last_name),
                    'email' => $emp->email,
                    'department' => $emp->department_name,
                    'designation' => $emp->designation_name,
                    'joining_date' => $emp->date_of_joining,
                    'current_salary' => (float) (!empty($emp->basic_salary) ? $emp->basic_salary : $emp->salary),
                    'total_increments_count' => count($history),
                    'total_increment_amount' => $total_increment_amount
                ],
                'increment_history' => $history
            ], 200);

        } else {
            // Grouped list for all employees
            $this->db->select('emip.emp_id, e.employee_id, e.first_name, e.last_name, e.email, e.basic_salary, e.salary, e.date_of_joining, d.department_name, des.designation_name, COUNT(emip.id) as total_increments_count, SUM(emip.new_salary - emip.old_salary) as total_increment_amount')
                ->from('xin_employee_incre_prob emip')
                ->join('xin_employees e', 'e.user_id = emip.emp_id', 'left')
                ->join('xin_departments d', 'd.department_id = e.department_id', 'left')
                ->join('xin_designations des', 'des.designation_id = e.designation_id', 'left');

            if ($status !== 'all' && $status !== null && $status !== '') {
                $this->db->where('emip.status', $status);
            }

            $summary = $this->db->group_by('emip.emp_id')
                ->order_by('total_increments_count', 'DESC')
                ->get()->result();

            $formatted = [];
            foreach ($summary as $emp_summary) {
                $this->db->where('emp_id', $emp_summary->emp_id);
                if ($status !== 'all' && $status !== null && $status !== '') {
                    $this->db->where('status', $status);
                }
                $emp_inc_items = $this->db->order_by('effective_date', 'ASC')->order_by('id', 'ASC')->get('xin_employee_incre_prob')->result();

                $inc_list = [];
                $c = 1;
                foreach ($emp_inc_items as $item) {
                    $inc_list[] = [
                        'increment_number' => $c++,
                        'id' => (int) $item->id,
                        'current_salary' => (float) $item->old_salary,
                        'old_salary' => (float) $item->old_salary,
                        'increment_amount' => (float) ($item->new_salary - $item->old_salary),
                        'new_salary' => (float) $item->new_salary,
                        'months' => $this->calculate_months($item->effective_date, $item->end_date),
                        'effective_date' => $item->effective_date,
                        'end_date' => $item->end_date,
                        'remarks' => $item->remark ? $item->remark : '',
                        'created_at' => $item->created_at
                    ];
                }

                $formatted[] = [
                    'user_id' => (int) $emp_summary->emp_id,
                    'employee_id' => $emp_summary->employee_id,
                    'employee_name' => trim($emp_summary->first_name . ' ' . $emp_summary->last_name),
                    'email' => $emp_summary->email,
                    'department' => $emp_summary->department_name,
                    'designation' => $emp_summary->designation_name,
                    'joining_date' => $emp_summary->date_of_joining,
                    'current_salary' => (float) (!empty($emp_summary->basic_salary) ? $emp_summary->basic_salary : $emp_summary->salary),
                    'total_increments_count' => (int) $emp_summary->total_increments_count,
                    'total_increment_amount' => (float) $emp_summary->total_increment_amount,
                    'increments_history' => $inc_list
                ];
            }

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'total_employees' => count($formatted),
                'data' => $formatted
            ], 200);
        }
    }

    /**
     * CREATE Increment Record
     * POST: /api/increment/create or /api/increment
     */
    public function create()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        $user_role = (!empty($user_info['user_info']) && !empty($user_info['user_info']->user_role_id)) ? $user_info['user_info']->user_role_id : 0;
        if ($user_role != 1) {
            $this->api_return([
                'status'  => false,
                'message' => 'Only Super Admin can insert record. Please contact Super Admin.',
                'data'    => []
            ], 403);
            return;
        }

        $input = $this->get_input_data();

        $emp_id = isset($input['emp_id']) ? $input['emp_id'] : (isset($input['user_id']) ? $input['user_id'] : null);
        $current_salary = isset($input['current_salary']) ? $input['current_salary'] : (isset($input['old_salary']) ? $input['old_salary'] : null);
        $new_salary = isset($input['new_salary']) ? $input['new_salary'] : null;
        $increment_amount = isset($input['increment_amount']) ? $input['increment_amount'] : (isset($input['salary_diff']) ? $input['salary_diff'] : null);
        $months = isset($input['months']) ? (int) $input['months'] : null;
        $effective_date = isset($input['effective_date']) ? $input['effective_date'] : date('Y-m-d');
        $end_date = isset($input['end_date']) ? $input['end_date'] : null;
        $remark = isset($input['remarks']) ? $input['remarks'] : (isset($input['remark']) ? $input['remark'] : '');
        $status = isset($input['status']) ? $input['status'] : 2; // 2 = Increment
        $update_emp_salary = isset($input['update_employee_salary']) ? filter_var($input['update_employee_salary'], FILTER_VALIDATE_BOOLEAN) : false;

        if (empty($emp_id)) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing required field: emp_id (or user_id)',
                'data' => []
            ], 400);
            return;
        }

        // Check if employee exists
        $emp = $this->db->where('user_id', $emp_id)->get('xin_employees')->row();
        if (empty($emp)) {
            $this->api_return([
                'status' => false,
                'message' => "Employee not found with user_id: $emp_id",
                'data' => []
            ], 404);
            return;
        }

        $old_salary = ($current_salary !== null) ? $current_salary : (!empty($emp->basic_salary) ? $emp->basic_salary : (!empty($emp->salary) ? $emp->salary : 0));
        
        if ($new_salary === null && $increment_amount !== null) {
            $new_salary = $old_salary + $increment_amount;
        }

        if ($new_salary === null) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing required field: new_salary or increment_amount',
                'data' => []
            ], 400);
            return;
        }

        if (!empty($months) && (empty($end_date) || $end_date == '0000-00-00')) {
            try {
                $d = new DateTime($effective_date);
                $d->modify("+$months months");
                $end_date = $d->format('Y-m-d');
            } catch (Exception $e) {
                $end_date = '0000-00-00';
            }
        }

        $formatted_end_date = !empty($end_date) && $end_date != '0000-00-00' ? date('Y-m-d', strtotime($end_date)) : '0000-00-00';
        $calc_months = $this->calculate_months($effective_date, $formatted_end_date);

        $old_dept_id  = isset($input['old_dept_id']) ? $input['old_dept_id'] : $emp->department_id;
        $old_desig_id = isset($input['old_desig_id']) ? $input['old_desig_id'] : $emp->designation_id;
        $new_dept_id  = isset($input['new_dept_id']) ? $input['new_dept_id'] : $old_dept_id;
        $new_desig_id = isset($input['new_desig_id']) ? $input['new_desig_id'] : $old_desig_id;

        $insert_data = [
            'emp_id'         => $emp_id,
            'old_dept_id'    => $old_dept_id,
            'old_desig_id'   => $old_desig_id,
            'old_salary'     => $old_salary,
            'new_dept_id'    => $new_dept_id,
            'new_desig_id'   => $new_desig_id,
            'new_salary'     => $new_salary,
            'effective_date' => date('Y-m-d', strtotime($effective_date)),
            'end_date'       => $formatted_end_date,
            'status'         => $status,
            'letter_status'  => isset($input['letter_status']) ? $input['letter_status'] : 0,
            'remark'         => $remark,
            'created_at'     => date('Y-m-d H:i:s')
        ];

        if ($this->db->insert('xin_employee_incre_prob', $insert_data)) {
            $insert_id = $this->db->insert_id();

            // Update xin_employees basic_salary if requested
            if ($update_emp_salary) {
                $this->db->where('user_id', $emp_id)->update('xin_employees', [
                    'basic_salary' => $new_salary,
                    'salary' => $new_salary
                ]);
            }

            $this->api_return([
                'status' => true,
                'message' => 'Increment record created successfully',
                'increment_id' => $insert_id,
                'data' => array_merge([
                    'id' => $insert_id,
                    'current_salary' => (float) $old_salary,
                    'new_salary' => (float) $new_salary,
                    'months' => $calc_months,
                    'effective_date' => date('Y-m-d', strtotime($effective_date)),
                    'end_date' => $formatted_end_date,
                    'remarks' => $remark
                ], $insert_data)
            ], 201);
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Failed to create increment record',
                'data' => []
            ], 500);
        }
    }

    /**
     * UPDATE Increment Record
     * POST: /api/increment/update or PUT: /api/increment
     */
    public function update()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        $user_role = (!empty($user_info['user_info']) && !empty($user_info['user_info']->user_role_id)) ? $user_info['user_info']->user_role_id : 0;
        if ($user_role != 1) {
            $this->api_return([
                'status'  => false,
                'message' => 'Only Super Admin can update record. Please contact Super Admin.',
                'data'    => []
            ], 403);
            return;
        }

        $input = $this->get_input_data();

        $id = isset($input['id']) ? $input['id'] : (isset($input['increment_id']) ? $input['increment_id'] : null);
        if (empty($id)) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing required field: id (or increment_id)',
                'data' => []
            ], 400);
            return;
        }

        $existing = $this->db->where('id', $id)->get('xin_employee_incre_prob')->row();
        if (empty($existing)) {
            $this->api_return([
                'status' => false,
                'message' => "Increment record not found with id: $id",
                'data' => []
            ], 404);
            return;
        }

        $update_data = [];
        if (isset($input['current_salary'])) $update_data['old_salary'] = $input['current_salary'];
        elseif (isset($input['old_salary'])) $update_data['old_salary'] = $input['old_salary'];

        if (isset($input['new_salary'])) $update_data['new_salary'] = $input['new_salary'];
        
        $effective_date = isset($input['effective_date']) ? $input['effective_date'] : $existing->effective_date;
        if (isset($input['effective_date'])) $update_data['effective_date'] = date('Y-m-d', strtotime($input['effective_date']));

        $end_date = isset($input['end_date']) ? $input['end_date'] : $existing->end_date;
        $months = isset($input['months']) ? (int) $input['months'] : null;
        if (!empty($months) && (empty($input['end_date']) || $input['end_date'] == '0000-00-00')) {
            try {
                $d = new DateTime($effective_date);
                $d->modify("+$months months");
                $end_date = $d->format('Y-m-d');
            } catch (Exception $e) {}
        }
        if (isset($input['end_date']) || !empty($months)) {
            $update_data['end_date'] = !empty($end_date) && $end_date != '0000-00-00' ? date('Y-m-d', strtotime($end_date)) : '0000-00-00';
        }

        if (isset($input['new_dept_id'])) $update_data['new_dept_id'] = $input['new_dept_id'];
        if (isset($input['new_desig_id'])) $update_data['new_desig_id'] = $input['new_desig_id'];
        if (isset($input['status'])) $update_data['status'] = $input['status'];
        if (isset($input['letter_status'])) $update_data['letter_status'] = $input['letter_status'];
        if (isset($input['remarks'])) $update_data['remark'] = $input['remarks'];
        elseif (isset($input['remark'])) $update_data['remark'] = $input['remark'];

        if (empty($update_data)) {
            $this->api_return([
                'status' => false,
                'message' => 'No fields provided for update',
                'data' => []
            ], 400);
            return;
        }

        $user_id = (!empty($user_info['user_info']) && !empty($user_info['user_info']->user_id)) ? $user_info['user_info']->user_id : 0;

        $this->db->trans_begin();

        $log = [
            'service_id'    => $id,
            'type'          => 'Increment Promotion Edit',
            'activity_json' => json_encode([
                'old' => $existing,
                'new' => $update_data
            ]),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $user_id
        ];
        $this->db->insert('xin_activity_log', $log);

        $this->db->where('id', $id);
        if ($this->db->update('xin_employee_incre_prob', $update_data)) {
            // Update employee salary if requested
            if (isset($input['update_employee_salary']) && filter_var($input['update_employee_salary'], FILTER_VALIDATE_BOOLEAN) && isset($update_data['new_salary'])) {
                $this->db->where('user_id', $existing->emp_id)->update('xin_employees', [
                    'basic_salary' => $update_data['new_salary'],
                    'salary' => $update_data['new_salary']
                ]);
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->api_return([
                    'status' => false,
                    'message' => 'Failed to update increment record',
                    'data' => []
                ], 500);
                return;
            }

            $this->db->trans_commit();

            $final_eff = isset($update_data['effective_date']) ? $update_data['effective_date'] : $existing->effective_date;
            $final_end = isset($update_data['end_date']) ? $update_data['end_date'] : $existing->end_date;
            $calc_months = $this->calculate_months($final_eff, $final_end);

            $this->api_return([
                'status' => true,
                'message' => 'Increment record updated successfully',
                'data' => array_merge([
                    'id' => (int) $id,
                    'emp_id' => (int) $existing->emp_id,
                    'months' => $calc_months
                ], $update_data)
            ], 200);
        } else {
            $this->db->trans_rollback();
            $this->api_return([
                'status' => false,
                'message' => 'Failed to update increment record',
                'data' => []
            ], 500);
        }
    }

    /**
     * DELETE Increment Record
     * POST: /api/increment/delete or DELETE: /api/increment
     */
    public function delete()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        $user_role = (!empty($user_info['user_info']) && !empty($user_info['user_info']->user_role_id)) ? $user_info['user_info']->user_role_id : 0;
        if ($user_role != 1) {
            $this->api_return([
                'status'  => false,
                'message' => 'Only Super Admin can delete record. Please contact Super Admin.',
                'data'    => []
            ], 403);
            return;
        }

        $input = $this->get_input_data();

        $id = isset($input['id']) ? $input['id'] : (isset($input['increment_id']) ? $input['increment_id'] : null);
        if (empty($id)) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing required field: id (or increment_id)',
                'data' => []
            ], 400);
            return;
        }

        $existing = $this->db->where('id', $id)->get('xin_employee_incre_prob')->row();
        if (empty($existing)) {
            $this->api_return([
                'status' => false,
                'message' => "Increment record not found with id: $id",
                'data' => []
            ], 404);
            return;
        }

        $user_id = (!empty($user_info['user_info']) && !empty($user_info['user_info']->user_id)) ? $user_info['user_info']->user_id : 0;

        $this->db->trans_begin();

        $log = [
            'service_id'    => $id,
            'type'          => 'Increment Promotion Delete',
            'activity_json' => json_encode($existing),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $user_id
        ];
        $this->db->insert('xin_activity_log', $log);

        if ($this->db->where('id', $id)->delete('xin_employee_incre_prob')) {
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->api_return([
                    'status' => false,
                    'message' => 'Failed to delete increment record',
                    'data' => []
                ], 500);
                return;
            }

            $this->db->trans_commit();

            $this->api_return([
                'status' => true,
                'message' => 'Increment record deleted successfully',
                'deleted_id' => (int) $id
            ], 200);
        } else {
            $this->db->trans_rollback();
            $this->api_return([
                'status' => false,
                'message' => 'Failed to delete increment record',
                'data' => []
            ], 500);
        }
    }
}
