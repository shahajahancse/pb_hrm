<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Payroll extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
        $this->load->library('upload');
        $this->load->model('Salary_model');

    }
    /**
     * demo method
     *
     * @link [api/user/demo]
     * @method POST
     * @return Response|void
     */
    public function test()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            echo json_encode($user_info);
            exit();
        } else {
            echo json_encode($user_info);
            exit();
        }
    }
    public function index()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data=$user_info['user_info'];
            $userid=$user_data->user_id;
            $lastmonthsalarys  = $this->Salary_model->getpassedmonthsalary($userid);
            // dd($userid);
            $total_salary=0;
            $deduction=0;
            $ModifySalary=0;
            $PaySalary=0;
            $monthName='';
            if(count($lastmonthsalarys)>0) {
                $lastmonthsalaryy =$lastmonthsalarys[0];
                $lastmont=$lastmonthsalarys[0]->salary_month;
                $date_object = DateTime::createFromFormat('Y-m', $lastmont);
                $monthName = $date_object->format('M-Y');
                $total_salary=$lastmonthsalaryy->basic_salary;
                $deduction=$lastmonthsalaryy->late_deduct+$lastmonthsalaryy->absent_deduct;
                $ModifySalary=$lastmonthsalaryy->modify_salary;
                $grand_salary=$lastmonthsalaryy->grand_net_salary;
            }
            $data['monthName']=$monthName;
            $data['total_salary']=$total_salary;
            $data['deduction']=$deduction;
            $data['ModifySalary']=$ModifySalary;
            $data['PaySalary']=$PaySalary;
            $data['Salary_table'] = $this->Salary_model->getall_salary_with_idap($userid);
            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  $data,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function advanced_salary_list()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;
            $role = $user_data->user_role_id;

            $this->db->select('
                a.group_id, a.emp_id, a.type, MIN(a.effective_month) as effective_month, a.reason, a.status, a.created_at, a.probable_pay,
                a.approved_by, a.added_by, a.updated_at, e.first_name, e.last_name,
                COUNT(a.id) as total_instalment,
                SUM(a.requested_amount) as requested_amount,
                SUM(a.approved_amount) as approved_amount
            ');
            $this->db->from('xin_advance_salaries a');
            $this->db->join('xin_employees e', 'e.user_id = a.emp_id', 'inner');
            $this->db->where('a.effective_month >=', date('Y-m-01', strtotime('-3 month')));

            if ($role == 3) {
                $this->db->where('a.emp_id', $userid);
            } else {
                $this->db->where('a.status !=', 1); // Hide drafts (1) and Pending HR (2) from Admin
            }
            $this->db->group_by('IF(a.group_id IS NULL OR a.group_id = "", a.id, a.group_id)'); // Handle null or empty group_id
            $this->db->order_by('a.id', 'DESC');
            $results = $this->db->get()->result();

            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  $results,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function apply_advanced_salary()
    {
        try {
            // 🔐 Authorization
            $authorization = $this->input->get_request_header('Authorization');
            $user_info = api_auth($authorization);
            if (!$user_info['status']) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $userid = $user_info['user_info']->user_id;
            $basic_salary = $user_info['user_info']->basic_salary;
            // 📥 Read RAW JSON input
            $group_id = $this->input->post('group_id');
            $is_draft = $this->input->post('is_draft');
            $user_id = $this->input->post('user_id');
            $requested_amount = $this->input->post('requested_amount');
            $probable_pay = $this->input->post('probable_pay');
            $effective_month = $this->input->post('effective_month');
            $instalment = $this->input->post('total_instalment');
            $reason = $this->input->post('reason');

            // ✅ Validation
            if (empty($is_draft)) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'Is Draft Required'
                ], 400);
            }
            if (empty($user_id)) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'User ID Required'
                ], 400);
            }
            if (empty($requested_amount)) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'Requested Amount Required'
                ], 400);
            }
            if (empty($effective_month)) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'Effective Month Required'
                ], 400);
            }
            if (empty($probable_pay)) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'Probable Pay Date Required'
                ], 400);
            }
            if (empty($instalment)) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'Total Instalment Required'
                ], 400);
            }
            if (empty($reason)) {
                return $this->api_return([
                    'status'  => false,
                    'message' => 'Reason Required'
                ], 400);
            }

            $base_amt = floor($requested_amount / $instalment);
            $salary_80 = $basic_salary * 0.80;
            if ($base_amt > $salary_80) {
                return $this->api_return([
                    'status'  => false,
                    'message' => '80% of Salary is ' . $salary_80 . '. No more than this can be paid in one installment.'
                ], 400);
            }

            // 🔄 Start Transaction
            $this->db->trans_begin();
            // If it's an update, delete existing records for this group first
            if (!empty($group_id)) {
                $this->db->where('group_id', $group_id)->delete('xin_advance_salaries');
                $msges = 'Advance Salary Updated Successfully';
            } else {
                $group_id = uniqid('AS_');
                $msges = 'Advance Salary Applied Successfully';
            }

            for ($i = 0; $i < $instalment; $i++) {
                $current_amt = ($i === $instalment - 1) ? ($requested_amount - ($base_amt * ($instalment-1))) : $base_amt;
                $date = new DateTime($effective_month);
                $date->modify("+{$i} month");
                $date = $date->format('Y-m-01');

                $data = [
                    'emp_id'            => $user_id,
                    'group_id'          => $group_id,
                    'type'              => 1, // 1 for Advance Salary
                    'requested_amount'  => $current_amt,
                    'approved_amount'   => 0, // Initially 0, can be updated by HR/Admin
                    'effective_month'   => $date,
                    'probable_pay'      => $probable_pay,
                    'reason'            => $reason,
                    'status'            => $is_draft == 1 ? 1 : 2,
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s'),
                    'added_by'          => $userid,
                    'approved_by'       => NULL,
                ];
                $this->db->insert('xin_advance_salaries', $data);
            }

            // ❌ Transaction failed?
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed');
            }

            // ✅ Commit
            $this->db->trans_commit();

            return $this->api_return([
                'status'  => true,
                'message' => $msges,
                'amount'  => $requested_amount
            ], 200);
        } catch (Exception $e) {
            // 🔙 Rollback on error
            $this->db->trans_rollback();
            return $this->api_return([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function advanced_salary_details($id = null)
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            if (empty($id)) {
                $id = $this->input->get('id');
            }
            $this->db->select('a.*, e.first_name, e.last_name ');
            $this->db->from('xin_advance_salaries a');
            $this->db->join('xin_employees e', 'e.user_id = a.emp_id', 'inner');
            $this->db->where('a.group_id', $id);
            $this->db->order_by('a.id', 'ASC');
            $results = $this->db->get()->result();

            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  $results,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function submit_advanced_salary()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;
            $group_id = $this->input->post('group_id');
            $status = $this->input->post('status'); // Optional: You can also pass status in POST body

            $arr = array(
                'status' => $status, // 2 for Pending HR
                'updated_at' => date('Y-m-d H:i:s'),
                'approved_by' => $userid,
            );
		    $this->db->where('group_id', $group_id)->update('xin_advance_salaries', $arr);
            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  [],
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function advanced_salary_delete()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data=$user_info['user_info'];
            $id = $this->input->post('id');

            if(empty($id)){
                $this->api_return([
                    'status'  =>   false,
                    'message'  =>   'Missing required fields',
                    'data'     =>   [],
                ], 404);
                exit();
            }

            $this->db->where('group_id', $id);
            $data = $this->db->get('xin_advance_salaries')->result();
            if(empty($data)){
                $this->api_return([
                    'status'  =>   false,
                    'message'  =>   'Data Not Found',
                    'data'     =>   [],
                ], 404);
                exit();
            }

            $this->db->where('group_id', $id);
            $this->db->delete('xin_advance_salaries');
            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  [],
            ], 200);
            exit();

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

}
