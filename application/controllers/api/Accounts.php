<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Accounts extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
        $this->load->model("Employees_model");
        $this->load->library('upload');
    }
    /**
     * demo method
     *
     * @link [api/user/demo]
     * @method POST
     * @return Response|void
     */

    public function get_head()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            if ($user_info['user_info']->user_role_id == 3) {
                $this->db->select("id, title")->where("user_type !=", 2);
            }
            $data['results'] = $this->db->get('xin_payment_out_purpose')->result();

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $data,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_card()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            if (empty($this->input->post('date'))) {
                $date = date('Y-m-d');
            } else {
                $date = date('Y-m-d', strtotime($this->input->post('date')));
            }

            $petty = $this->db->where('date',$date)->get('petty_cash')->row();
            if (empty($petty)) {
                $petty = $this->db->get('petty_cash')->last_row();
            }

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $petty,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_in_list()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            if (empty($this->input->post('date'))) {
                $date = date('Y-m-d');
            } else {
                $date = date('Y-m-d', strtotime($this->input->post('date')));
            }
            // dd($date);
            $in_data = $this->db->where('date', $date)->order_by('id', 'DESC')->get('petty_cash_in')->result();

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $in_data,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_in_add()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;

            $d = $this->input->post();
            if (empty($d['cash_received']) || empty($d['pay_method']) || empty($d['amount']) || empty($d['remarks'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($this->input->post('date'))) {
                $date = date('Y-m-d');
            } else {
                $date = date('Y-m-d', strtotime($this->input->post('date')));
            }

            // previous 2 days data
            $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            if ($date < $previous_date) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is less than 2 days from today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            // check if date is greater than today
            if ($date > date('Y-m-d')) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is greater than today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            $received_to = $this->input->post('cash_received');
            $pay_method = $this->input->post('pay_method');
            $amount = $this->input->post('amount');
            $remarks = $this->input->post('remarks');

            $this->db->trans_begin();
            $petty_id = $this->apply_cash_in_effect($date,$pay_method,$amount,$userid);

            $cash_in = [
                'date'        => $date,
                'petty_id'    => $petty_id,
                'received_to' => $received_to,
                'pay_method'  => $pay_method,
                'amount'      => $amount,
                'remarks'     => $remarks,
                'created_at'   => date('Y-m-d H:i:s'),
                'created_by'  => $userid,
            ];

            $this->db->insert('petty_cash_in', $cash_in);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => [],
                ], 404);
            } else {
                $this->db->trans_commit();
                return $this->api_return([
                    'status' => true,
                    'message' => 'successful',
                    'data' => [],
                ], 200);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_in_edit()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);

        if ($auth['status'] != TRUE) {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
            return;
        }

        $userid = $auth['user_info']->user_id;

        $id = $this->input->post('id');
        if (empty($id)) {
            $this->api_return([
                'status' => false,
                'message' => 'ID is required',
                'data' => [],
            ], 404);
            return;
        }

        $old = $this->db->where('id', $id)->get('petty_cash_in')->row();
        if (!$old) {
            $this->api_return([
                'status' => false,
                'message' => 'Data not found',
                'data' => [],
            ], 404);
            return;
        }

        $d = $this->input->post();
        if (empty($d['cash_received']) || empty($d['pay_method']) || empty($d['amount']) || empty($d['remarks'])) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing required fields',
                'data' => [],
            ], 404);
            return;
        }

        $date = empty($d['date']) ? date('Y-m-d'): date('Y-m-d', strtotime($d['date']));
        $previous_date = date('Y-m-d', strtotime('-2 days'));
        if ($date < $previous_date) {
            $this->api_return([
                'status' => false,
                'message' => 'Date is less than 2 days from today.',
                'data' => [],
            ], 404);
            return;
        }

        if ($date > date('Y-m-d')) {
            $this->api_return([
                'status' => false,
                'message' => 'Date is greater than today.',
                'data' => [],
            ], 404);
            return;
        }

        $received_to = $d['cash_received'];
        $pay_method  = $d['pay_method'];
        $amount      = $d['amount'];
        $remarks     = $d['remarks'];

        $this->db->trans_begin();
        // Remove old effect
        $this->remove_cash_in_effect($old, $userid);
        // Apply new effect
        $petty_id = $this->apply_cash_in_effect($date,$pay_method,$amount,$userid);

        // Update cash in
        $update = [
            'date'         => $date,
            'petty_id'     => $petty_id,
            'received_to'  => $received_to,
            'pay_method'   => $pay_method,
            'amount'       => $amount,
            'remarks'      => $remarks,
            'updated_at'   => date('Y-m-d H:i:s'),
            'updated_by'   => $userid,
        ];
        $this->db->where('id', $id)->update('petty_cash_in', $update);

        // Activity Log
        $log = [
            'service_id'    => $id,
            'type'          => 'Petty Cash In Edit',
            'activity_json' => json_encode($old),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $userid,
        ];
        $this->db->insert('xin_activity_log', $log);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return $this->api_return([
                'status' => false,
                'message' => 'Unsuccessful',
                'data' => [],
            ], 500);
        } else {
            $this->db->trans_commit();
            return $this->api_return([
                'status' => true,
                'message' => 'Updated Successfully',
                'data' => [],
            ], 200);
        }
    }

    public function petty_cash_in_delete()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] != TRUE) {
            $this->api_return(['status' => false,'message' => 'Unauthorized User','data' => [],
            ], 401);
            return;
        }

        $user_info = $auth['user_info'];
        $userid = $user_info->user_id;

        $id = $this->input->post('id');
        if (empty($id)) {
            $this->api_return(['status' => false,'message' => 'ID is required','data' => [],
            ], 404);
            return;
        }

        $cash_in = $this->db->where('id', $id)->get('petty_cash_in')->row();
        if (!$cash_in) {
            $this->api_return(['status' => false,'message' => 'Data not found','data' => [],
            ], 404);
            return;
        }

        if ($cash_in->date < date('Y-m-d', strtotime('-2 days'))) {
            $this->api_return([
                'status' => false,
                'message' => 'You can not delete this data',
                'data' => [],
            ], 404);
            return;
        }

        $this->db->trans_begin();
        $this->remove_cash_in_effect($cash_in,$userid);
        $data = array(
            'service_id' => $cash_in->id,
            'type' => 'Petty Cash In Delete',
            'activity_json' => json_encode($cash_in),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $userid
        );
        $this->db->insert('xin_activity_log', $data);
        $this->db->where('id', $id)->delete('petty_cash_in');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return $this->api_return([
                'status' => false,
                'message' => 'Delete unsuccessful',
                'data' => [],
            ], 404);
        } else {
            $this->db->trans_commit();
            return $this->api_return([
                'status' => true,
                'message' => 'Deleted successfully',
                'data' => [],
            ], 200);
        }
    }

    private function apply_cash_in_effect($date, $pay_method, $amount, $userid)
    {
        $today_cash = $today_bank = $today_banking = 0;
        if ($pay_method == 'Cash') {
            $today_cash = $amount;
        } elseif ($pay_method == 'Bank') {
            $today_bank = $amount;
        } else {
            $today_banking = $amount;
        }

        // future balance recalculate
        if ($date != date('Y-m-d')) {
            $rows = $this->db->where('date >', $date)->order_by('date', 'ASC')->get('petty_cash')->result();
            foreach ($rows as $row) {
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'today_cash'=>$row->today_cash+$today_cash,
                    'today_bank'=>$row->today_bank+$today_bank,
                    'today_banking'=>$row->today_banking+$today_banking,
                    'today_cash_in'=>$row->today_cash_in+$amount,

                    'rest_cash'=>$row->rest_cash+$today_cash,
                    'rest_bank'=>$row->rest_bank+$today_bank,
                    'rest_banking'=>$row->rest_banking+$today_banking,
                    'rest_amount'=>$row->rest_amount+$amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        $petty = $this->db->where('date',$date)->get('petty_cash')->row();
        if($petty){
            $this->db->where('id',$petty->id)->update('petty_cash',[
                'today_cash'=>$petty->today_cash+$today_cash,
                'today_bank'=>$petty->today_bank+$today_bank,
                'today_banking'=>$petty->today_banking+$today_banking,
                'today_cash_in'=>$petty->today_cash_in+$amount,

                'rest_cash'=>$petty->rest_cash+$today_cash,
                'rest_bank'=>$petty->rest_bank+$today_bank,
                'rest_banking'=>$petty->rest_banking+$today_banking,
                'rest_amount'=>$petty->rest_amount+$amount,

                'updated_at'=>date('Y-m-d H:i:s'),
                'updated_by'=>$userid
            ]);
            return $petty->id;
        }

        $prev = $this->db->where('date <',$date)->order_by('date','DESC')->limit(1)->get('petty_cash')->row();
        $cash_prev=$bank_prev=$banking_prev=$balance=0;
        if($prev){
            $cash_prev=$prev->rest_cash;
            $bank_prev=$prev->rest_bank;
            $banking_prev=$prev->rest_banking;
            $balance=$prev->rest_amount;
        }

        $this->db->insert('petty_cash',[
            'cash_prev'=>$cash_prev,
            'bank_prev'=>$bank_prev,
            'banking_prev'=>$banking_prev,
            'previous_balance'=>$balance,

            'today_cash'=>$today_cash,
            'today_bank'=>$today_bank,
            'today_banking'=>$today_banking,
            'today_cash_in'=>$amount,

            'rest_cash'=>$cash_prev+$today_cash,
            'rest_bank'=>$bank_prev+$today_bank,
            'rest_banking'=>$banking_prev+$today_banking,
            'rest_amount'=>$balance+$amount,

            'date'=>$date,
            'updated_at'=>date('Y-m-d H:i:s'),
            'updated_by'=>$userid
        ]);
        return $this->db->insert_id();
    }

    private function remove_cash_in_effect($cash_in,$userid)
    {
        $today_cash=$today_bank=$today_banking=0;
        if($cash_in->pay_method=='Cash'){
            $today_cash=$cash_in->amount;
        }elseif($cash_in->pay_method=='Bank'){
            $today_bank=$cash_in->amount;
        }else{
            $today_banking=$cash_in->amount;
        }

        if($cash_in->date!=date('Y-m-d')){
            $rows=$this->db->where('date >',$cash_in->date)->order_by('date','ASC')->get('petty_cash')->result();
            foreach($rows as $row){
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'today_cash'=>$row->today_cash-$today_cash,
                    'today_bank'=>$row->today_bank-$today_bank,
                    'today_banking'=>$row->today_banking-$today_banking,
                    'today_cash_in'=>$row->today_cash_in-$cash_in->amount,

                    'rest_cash'=>$row->rest_cash-$today_cash,
                    'rest_bank'=>$row->rest_bank-$today_bank,
                    'rest_banking'=>$row->rest_banking-$today_banking,
                    'rest_amount'=>$row->rest_amount-$cash_in->amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        $petty=$this->db->where('id',$cash_in->petty_id)->get('petty_cash')->row();
        $this->db->where('id',$petty->id)->update('petty_cash',[
            'today_cash'=>$petty->today_cash-$today_cash,
            'today_bank'=>$petty->today_bank-$today_bank,
            'today_banking'=>$petty->today_banking-$today_banking,
            'today_cash_in'=>$petty->today_cash_in-$cash_in->amount,

            'rest_cash'=>$petty->rest_cash-$today_cash,
            'rest_bank'=>$petty->rest_bank-$today_bank,
            'rest_banking'=>$petty->rest_banking-$today_banking,
            'rest_amount'=>$petty->rest_amount-$cash_in->amount,

            'updated_at'=>date('Y-m-d H:i:s'),
            'updated_by'=>$userid
        ]);
    }

    public function petty_cash_out_list()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            if (empty($this->input->post('date'))) {
                $date = date('Y-m-d');
            } else {
                $date = date('Y-m-d', strtotime($this->input->post('date')));
            }

            $this->db->select('po.*,pop.title as head');
            $this->db->from('petty_cash_out as po');
            $this->db->join('xin_payment_out_purpose pop', 'pop.id = po.head_id', 'left');
            $out_data = $this->db->where('po.date',$date)->order_by('po.id', 'DESC')->get()->result();

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $out_data,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_out_add()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;

            $d = $this->input->post();
            if (empty($d['head_id']) || empty($d['pay_method']) || empty($d['amount']) || empty($d['details']) || empty($d['remarks'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($this->input->post('date'))) {
                $date = date('Y-m-d');
            } else {
                $date = date('Y-m-d', strtotime($this->input->post('date')));
            }

            // previous 2 days data
            $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            if ($date < $previous_date) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is less than 2 days from today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            // check if date is greater than today
            if ($date > date('Y-m-d')) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is greater than today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            $head_id = $this->input->post('head_id');
            $pay_method = $this->input->post('pay_method');
            $amount = $this->input->post('amount');
            $details = $this->input->post('details');
            $remarks = $this->input->post('remarks');

            $today_cash = $today_bank = $today_banking = 0;
            if ($pay_method == 'Cash') {
                $today_cash = $amount;
            } elseif ($pay_method == 'Bank') {
                $today_bank = $amount;
            } else {
                $today_banking = $amount;
            }

            $this->db->trans_begin();
            $petty_id = $this->apply_cash_out_effect($date,$pay_method,$amount,$userid);
            $this->db->insert('petty_cash_out',[
                'date'=>$date,
                'petty_id'=>$petty_id,
                'head_id'=>$head_id,
                'pay_method'=>$pay_method,
                'amount'=>$amount,
                'details'=>$details,
                'remarks'=>$remarks,
                'created_at'=>date('Y-m-d H:i:s'),
                'created_by'=>$userid
            ]);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => []
                ], 500);
            } else {
                $this->db->trans_commit();
                $this->api_return([
                    'status' => true,
                    'message' => 'Successful',
                    'data' => []
                ], 200);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_out_edit()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] != TRUE) {
            return $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }

        $userid = $auth['user_info']->user_id;
        $id         = $this->input->post('id');
        $head_id    = $this->input->post('head_id');
        $pay_method = $this->input->post('pay_method');
        $amount     = $this->input->post('amount');
        $details    = $this->input->post('details');
        $remarks    = $this->input->post('remarks');

        if (empty($id) || empty($head_id) || empty($pay_method) || empty($amount) || empty($details) || empty($remarks)) {
            return $this->api_return([
                'status' => false,
                'message' => 'Missing required fields',
                'data' => [],
            ], 400);
        }

        $date = empty($this->input->post('date')) ? date('Y-m-d') : date('Y-m-d', strtotime($this->input->post('date')));
        if ($date < date('Y-m-d', strtotime('-2 days'))) {
            return $this->api_return([
                'status' => false,
                'message' => 'Date is less than 2 days from today.',
                'data' => [],
            ], 400);
        }

        if ($date > date('Y-m-d')) {
            return $this->api_return([
                'status' => false,
                'message' => 'Date can not be greater than today.',
                'data' => [],
            ], 400);
        }

        $old = $this->db->where('id', $id)->get('petty_cash_out')->row();
        if (!$old) {
            return $this->api_return([
                'status' => false,
                'message' => 'Data not found',
                'data' => [],
            ], 404);
        }

        $this->db->trans_begin();
        // Remove previous effect
        $this->remove_cash_out_effect($old, $userid);
        // Apply new effect
        $petty_id = $this->apply_cash_out_effect($date,$pay_method,$amount,$userid);

        // Update record
        $this->db->where('id', $id)->update('petty_cash_out', [
            'date'       => $date,
            'petty_id'   => $petty_id,
            'head_id'    => $head_id,
            'pay_method' => $pay_method,
            'amount'     => $amount,
            'details'    => $details,
            'remarks'    => $remarks,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $userid,
        ]);

        // Activity Log
        $this->db->insert('xin_activity_log', [
            'service_id'    => $id,
            'type'          => 'Petty Cash Out Edit',
            'activity_json' => json_encode($old),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $userid,
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return $this->api_return([
                'status' => false,
                'message' => 'Unsuccessful',
                'data' => [],
            ], 500);
        }

        $this->db->trans_commit();
        return $this->api_return([
            'status' => true,
            'message' => 'Updated Successfully',
            'data' => [],
        ], 200);
    }

    public function petty_cash_out_delete()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] != TRUE) {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
            return;
        }

        $userid = $auth['user_info']->user_id;
        $id = $this->input->post('id');
        if (empty($id)) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing ID',
                'data' => [],
            ], 400);
            return;
        }

        $cash_out = $this->db->where('id', $id)->get('petty_cash_out')->row();
        if (!$cash_out) {
            return $this->api_return([
                'status' => false,
                'message' => 'Data not found',
                'data' => [],
            ], 404);
        }

        if ($cash_out->date < date('Y-m-d', strtotime('-2 days'))) {
            return $this->api_return([
                'status' => false,
                'message' => 'You can not delete this data',
                'data' => [],
            ], 404);
        }

        $this->db->trans_begin();

        $this->remove_cash_out_effect($cash_out,$userid);

        // activity log
        $this->db->insert('xin_activity_log',[
            'service_id'=>$cash_out->id,
            'type'=>'Petty Cash Out Delete',
            'activity_json'=>json_encode($cash_out),
            'created_at'=>date('Y-m-d H:i:s'),
            'created_by'=>$userid
        ]);

        $this->db->where('id', $cash_out->id)->delete('petty_cash_out');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return $this->api_return([
                'status' => false,
                'message' => 'Unsuccessful',
                'data' => [],
            ], 500);

        } else {
            $this->db->trans_commit();
            return $this->api_return([
                'status' => true,
                'message' => 'Deleted Successfully',
                'data' => [],
            ], 200);
        }
    }

    private function apply_cash_out_effect($date, $pay_method, $amount, $userid)
    {
        $cash = $bank = $banking = 0;
        if ($pay_method == 'Cash') $cash = $amount;
        elseif ($pay_method == 'Bank') $bank = $amount;
        else $banking = $amount;

        // future update
        if ($date != date('Y-m-d')) {
            $rows = $this->db->where('date >',$date)->order_by('date','ASC')->get('petty_cash')->result();
            foreach($rows as $row){
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'ex_cash'        => $row->ex_cash + $cash,
                    'ex_bank'        => $row->ex_bank + $bank,
                    'ex_banking'     => $row->ex_banking + $banking,
                    'today_expenses' => $row->today_expenses + $amount,

                    'rest_cash'      => $row->rest_cash - $cash,
                    'rest_bank'      => $row->rest_bank - $bank,
                    'rest_banking'   => $row->rest_banking - $banking,
                    'rest_amount'    => $row->rest_amount - $amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        $petty = $this->db->where('date',$date)->get('petty_cash')->row();
        if($petty){
            $this->db->where('id',$petty->id)->update('petty_cash',[
                'ex_cash'=>$petty->ex_cash+$cash,
                'ex_bank'=>$petty->ex_bank+$bank,
                'ex_banking'=>$petty->ex_banking+$banking,
                'today_expenses'=>$petty->today_expenses+$amount,

                'rest_cash'=>$petty->rest_cash-$cash,
                'rest_bank'=>$petty->rest_bank-$bank,
                'rest_banking'=>$petty->rest_banking-$banking,
                'rest_amount'=>$petty->rest_amount-$amount,

                'updated_at'=>date('Y-m-d H:i:s'),
                'updated_by'=>$userid
            ]);
            return $petty->id;
        }

        // new date create
        $prev = $this->db->where('date <',$date)->order_by('date','DESC')->limit(1)->get('petty_cash')->row();
        $cash_prev=$bank_prev=$banking_prev=$balance=0;
        if($prev){
            $cash_prev=$prev->rest_cash;
            $bank_prev=$prev->rest_bank;
            $banking_prev=$prev->rest_banking;
            $balance=$prev->rest_amount;
        }

        $this->db->insert('petty_cash',[
            'cash_prev'=>$cash_prev,
            'bank_prev'=>$bank_prev,
            'banking_prev'=>$banking_prev,
            'previous_balance'=>$balance,

            'ex_cash'=>$cash,
            'ex_bank'=>$bank,
            'ex_banking'=>$banking,
            'today_expenses'=>$amount,

            'rest_cash'=>$cash_prev-$cash,
            'rest_bank'=>$bank_prev-$bank,
            'rest_banking'=>$banking_prev-$banking,
            'rest_amount'=>$balance-$amount,

            'date'=>$date,
            'updated_at'=>date('Y-m-d H:i:s'),
            'updated_by'=>$userid
        ]);
        return $this->db->insert_id();
    }

    private function remove_cash_out_effect($cash_out, $userid)
    {
        $cash = $bank = $banking = 0;
        if ($cash_out->pay_method == 'Cash') {
            $cash = $cash_out->amount;
        } elseif ($cash_out->pay_method == 'Bank') {
            $bank = $cash_out->amount;
        } else {
            $bank = $cash_out->amount;
        }

        // Future balance reverse
        if ($cash_out->date != date('Y-m-d')) {
            $rows = $this->db->where('date >', $cash_out->date)->order_by('date','ASC')->get('petty_cash')->result();
            foreach($rows as $row){
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'ex_cash'=>$row->ex_cash-$cash,
                    'ex_bank'=>$row->ex_bank-$bank,
                    'ex_banking'=>$row->ex_banking-$banking,
                    'today_expenses'=>$row->today_expenses-$cash_out->amount,

                    'rest_cash'=>$row->rest_cash+$cash,
                    'rest_bank'=>$row->rest_bank+$bank,
                    'rest_banking'=>$row->rest_banking+$banking,
                    'rest_amount'=>$row->rest_amount+$cash_out->amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        // Current day reverse
        $petty = $this->db->where('id',$cash_out->petty_id)->get('petty_cash')->row();
        if($petty){
            $this->db->where('id',$petty->id)->update('petty_cash',[
                'ex_cash'=>$petty->ex_cash-$cash,
                'ex_bank'=>$petty->ex_bank-$bank,
                'ex_banking'=>$petty->ex_banking-$banking,
                'today_expenses'=>$petty->today_expenses-$cash_out->amount,

                'rest_cash'=>$petty->rest_cash+$cash,
                'rest_bank'=>$petty->rest_bank+$bank,
                'rest_banking'=>$petty->rest_banking+$banking,
                'rest_amount'=>$petty->rest_amount+$cash_out->amount,

                'updated_at'=>date('Y-m-d H:i:s'),
                'updated_by'=>$userid
            ]);
        }
    }


    // old code
    public function petty_cash_in_add_cc()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;

            $d = $this->input->post();
            if (empty($d['cash_received']) || empty($d['pay_method']) || empty($d['amount']) || empty($d['remarks'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($this->input->post('date'))) {
                $date = date('Y-m-d');
            } else {
                $date = date('Y-m-d', strtotime($this->input->post('date')));
            }

            // previous 2 days data
            $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            if ($date < $previous_date) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is less than 2 days from today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            // check if date is greater than today
            if ($date > date('Y-m-d')) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is greater than today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            $received_to = $this->input->post('cash_received');
            $pay_method = $this->input->post('pay_method');
            $amount = $this->input->post('amount');
            $remarks = $this->input->post('remarks');

            $today_cash = $today_bank = $today_banking = 0;
            if ($pay_method == 'Cash') {
                $today_cash = $amount;
            } elseif ($pay_method == 'Bank') {
                $today_bank = $amount;
            } else {
                $today_banking = $amount;
            }

            $this->db->trans_begin();
            if($date != date('Y-m-d')){
                $prev_results = $this->db->where('date >', $date)->order_by('date', 'ASC')->get('petty_cash')->result();
                if($prev_results){
                    foreach($prev_results as $prev_result){
                        $prev_petty_id = $prev_result->id;
                        $prr = array(
                            'today_cash' => $prev_result->today_cash + $today_cash,
                            'today_bank' => $prev_result->today_bank + $today_bank,
                            'today_banking' => $prev_result->today_banking + $today_banking,
                            'today_cash_in' => $prev_result->today_cash_in + $amount,
                            'rest_cash' => $prev_result->rest_cash + $today_cash,
                            'rest_bank' => $prev_result->rest_bank + $today_bank,
                            'rest_banking' => $prev_result->rest_banking + $today_banking,
                            'rest_amount' => $prev_result->rest_amount + $amount,
                            'updated_at' => date('Y-m-d H:i:s'),
                            'updated_by' => $userid,
                        );
                        $this->db->where('id', $prev_petty_id)->update('petty_cash', $prr);
                    }
                }
            }

            // Snapshot of (*_prev) opening balance for display/report only.
            // Running balance calculation always uses rest_* fields.
            $petty_cash = $this->db->where('date', $date)->get('petty_cash')->row();
            if($petty_cash){
                $petty_id = $petty_cash->id;
                $arr = array(
                    'today_cash' => $today_cash + $petty_cash->today_cash,
                    'today_bank' => $today_bank + $petty_cash->today_bank,
                    'today_banking' => $today_banking + $petty_cash->today_banking,
                    'today_cash_in' => $amount + $petty_cash->today_cash_in,
                    'rest_cash' => $today_cash + $petty_cash->rest_cash,
                    'rest_bank' => $today_bank + $petty_cash->rest_bank,
                    'rest_banking' => $today_banking + $petty_cash->rest_banking,
                    'rest_amount' => $amount + $petty_cash->rest_amount,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $userid,
                );
                $this->db->where('date', $date);
                $this->db->update('petty_cash', $arr);
            }else{
                $petty_cash = $this->db->where('date <', $date)->order_by('date', 'DESC')->limit(1)->get('petty_cash')->row();
                $cash_prev = $bank_prev = $banking_prev = $rest_amount = 0;
                if (!empty($petty_cash)) {
                    $cash_prev = $petty_cash->rest_cash;
                    $bank_prev = $petty_cash->rest_bank;
                    $banking_prev = $petty_cash->rest_banking;
                    $rest_amount = $petty_cash->rest_amount;
                }
                // dd($petty_cash);
                $arr = array(
                    'cash_prev' => $cash_prev,
                    'bank_prev' => $bank_prev,
                    'banking_prev' => $banking_prev,
                    'previous_balance' => $rest_amount,
                    'today_cash' => $today_cash,
                    'today_bank' => $today_bank,
                    'today_banking' => $today_banking,
                    'today_cash_in' => $amount,
                    'rest_cash' => $cash_prev + $today_cash,
                    'rest_bank' => $bank_prev + $today_bank,
                    'rest_banking' => $banking_prev + $today_banking,
                    'rest_amount' => $rest_amount + $amount,
                    'date' => $date,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $userid,
                );
                // dd($arr);
                $this->db->insert('petty_cash', $arr);
                $petty_id = $this->db->insert_id();
            }

            $cash_in = array(
				'date' => $date,
				'petty_id' => $petty_id,
                'received_to' => $received_to,
                'pay_method' => $pay_method,
                'amount' => $amount,
                'remarks' => $remarks,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $userid,
            );
            $this->db->insert('petty_cash_in', $cash_in);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => [],
                ], 404);
            } else {
                $this->db->trans_commit();
                $this->api_return([
                    'status' => true,
                    'message' => 'successful',
                    'data' => [],
                ], 200);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_in_delete_ccc()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] != TRUE) {
            $this->api_return(['status' => false,'message' => 'Unauthorized User','data' => [],
            ], 401);
            return;
        }

        $user_info = $auth['user_info'];
        $userid = $user_info->user_id;

        $id = $this->input->post('id');
        if (empty($id)) {
            $this->api_return(['status' => false,'message' => 'ID is required','data' => [],
            ], 404);
            return;
        }

        $cash_in = $this->db->where('id', $id)->get('petty_cash_in')->row();
        if (!$cash_in) {
            $this->api_return(['status' => false,'message' => 'Data not found','data' => [],
            ], 404);
            return;
        }

        if ($cash_in->date < date('Y-m-d', strtotime('-2 days'))) {
            $this->api_return([
                'status' => false,
                'message' => 'You can not delete this data',
                'data' => [],
            ], 404);
        }

        $this->db->trans_begin();
        $petty_cash = $this->db->where('id', $cash_in->petty_id)->get('petty_cash')->row();
        if (!$petty_cash) {
            $this->db->trans_rollback();
            $this->api_return([
                'status' => false,
                'message' => 'Petty cash not found',
                'data' => [],
            ], 404);
            return;
        }

        if ($cash_in->date != date('Y-m-d')) {
            $next_results = $this->db->where('date >', $cash_in->date)->order_by('date', 'ASC')->get('petty_cash')->result();
            foreach ($next_results as $row) {
                $arr = [
                    'today_cash'    => $row->today_cash - ($cash_in->pay_method == 'Cash' ? $cash_in->amount : 0),
                    'today_bank'    => $row->today_bank - ($cash_in->pay_method == 'Bank' ? $cash_in->amount : 0),
                    'today_banking' => $row->today_banking - ($cash_in->pay_method == 'Banking' ? $cash_in->amount : 0),
                    'today_cash_in' => $row->today_cash_in - $cash_in->amount,
                    'rest_cash'     => $row->rest_cash - ($cash_in->pay_method == 'Cash' ? $cash_in->amount : 0),
                    'rest_bank'     => $row->rest_bank - ($cash_in->pay_method == 'Bank' ? $cash_in->amount : 0),
                    'rest_banking'  => $row->rest_banking - ($cash_in->pay_method == 'Banking' ? $cash_in->amount : 0),
                    'rest_amount'   => $row->rest_amount - $cash_in->amount,
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'updated_by'    => $userid,
                ];
                $this->db->where('id', $row->id)->update('petty_cash', $arr);
            }
        }

        $today_cash = $petty_cash->today_cash;
        $today_bank = $petty_cash->today_bank;
        $today_banking = $petty_cash->today_banking;
        $rest_cash = $petty_cash->rest_cash;
        $rest_bank = $petty_cash->rest_bank;
        $rest_banking = $petty_cash->rest_banking;

        if ($cash_in->pay_method == 'Cash') {
            $today_cash -= $cash_in->amount;
            $rest_cash -= $cash_in->amount;
        } elseif ($cash_in->pay_method == 'Bank') {
            $today_bank -= $cash_in->amount;
            $rest_bank -= $cash_in->amount;
        } else {
            $today_banking -= $cash_in->amount;
            $rest_banking -= $cash_in->amount;
        }

        $update = [
            'today_cash'     => $today_cash,
            'today_bank'     => $today_bank,
            'today_banking'  => $today_banking,
            'today_cash_in'  => $petty_cash->today_cash_in - $cash_in->amount,
            'rest_cash'      => $rest_cash,
            'rest_bank'      => $rest_bank,
            'rest_banking'   => $rest_banking,
            'rest_amount'    => $petty_cash->rest_amount - $cash_in->amount,
            'updated_at'     => date('Y-m-d H:i:s'),
            'updated_by'     => $userid,
        ];
        $this->db->where('id', $cash_in->petty_id)->update('petty_cash', $update);

        $data = array(
            'service_id' => $cash_in->id,
            'type' => 'Petty Cash In',
            'activity_json' => json_encode($cash_in),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $userid
        );
        $this->db->insert('xin_activity_log', $data);

        $this->db->where('id', $id)->delete('petty_cash_in');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->api_return([
                'status' => false,
                'message' => 'Delete unsuccessful',
                'data' => [],
            ], 404);
        } else {
            $this->db->trans_commit();
            $this->api_return([
                'status' => true,
                'message' => 'Deleted successfully',
                'data' => [],
            ], 200);
        }
    }

    public function petty_cash_out_add_cc()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;

            $d = $this->input->post();
            if (empty($d['head_id']) || empty($d['pay_method']) || empty($d['amount']) || empty($d['details']) || empty($d['remarks'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($this->input->post('date'))) {
                $date = date('Y-m-d');
            } else {
                $date = date('Y-m-d', strtotime($this->input->post('date')));
            }

            // previous 2 days data
            $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
            if ($date < $previous_date) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is less than 2 days from today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            // check if date is greater than today
            if ($date > date('Y-m-d')) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Date is greater than today. Please select a valid date.',
                    'data' => [],
                ], 404);
                exit();
            }

            $head_id = $this->input->post('head_id');
            $pay_method = $this->input->post('pay_method');
            $amount = $this->input->post('amount');
            $details = $this->input->post('details');
            $remarks = $this->input->post('remarks');

            $today_cash = $today_bank = $today_banking = 0;
            if ($pay_method == 'Cash') {
                $today_cash = $amount;
            } elseif ($pay_method == 'Bank') {
                $today_bank = $amount;
            } else {
                $today_banking = $amount;
            }

            $this->db->trans_begin();
            if ($date != date('Y-m-d')) {
                $prev_results = $this->db->where('date >', $date)->order_by('date', 'ASC')->get('petty_cash')->result();
                if ($prev_results) {
                    foreach ($prev_results as $prev_result) {
                        $prev_petty_id = $prev_result->id;
                        $arr = array(
                            'ex_cash' => $prev_result->ex_cash + $today_cash,
                            'ex_bank' => $prev_result->ex_bank + $today_bank,
                            'ex_banking' => $prev_result->ex_banking + $today_banking,
                            'today_expenses' => $prev_result->today_expenses + $amount,
                            'rest_cash' => $prev_result->rest_cash - $today_cash,
                            'rest_bank' => $prev_result->rest_bank - $today_bank,
                            'rest_banking' => $prev_result->rest_banking - $today_banking,
                            'rest_amount' => $prev_result->rest_amount - $amount,
                            'updated_at' => date('Y-m-d H:i:s'),
                            'updated_by' => $userid,
                        );
                        $this->db->where('id', $prev_petty_id)->update('petty_cash', $arr);
                    }
                }
            }

            // Snapshot of (*_prev) opening balance for display/report only.
            // Running balance calculation always uses rest_* fields.
            $petty_cash = $this->db->where('date', $date)->get('petty_cash')->row();
            if($petty_cash){
                $petty_id = $petty_cash->id;
                $arr = array(
                    'ex_cash' => $petty_cash->ex_cash + $today_cash,
                    'ex_bank' => $petty_cash->ex_bank + $today_bank,
                    'ex_banking' => $petty_cash->ex_banking + $today_banking,
                    'today_expenses' => $petty_cash->today_expenses + $amount,
                    'rest_cash' => $petty_cash->rest_cash - $today_cash,
                    'rest_bank' => $petty_cash->rest_bank - $today_bank,
                    'rest_banking' => $petty_cash->rest_banking - $today_banking,
                    'rest_amount' => $petty_cash->rest_amount - $amount,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $userid,
                );
                $this->db->where('date', $date)->update('petty_cash', $arr);
            }else{
                // $petty_cash = $this->db->order_by('date', 'DESC')->get('petty_cash')->row();
                $petty_cash = $this->db->where('date <', $date)->order_by('date', 'DESC')->limit(1)->get('petty_cash')->row();
                $cash_prev = $bank_prev = $banking_prev = $rest_amount = 0;
                if (!empty($petty_cash)) {
                    $cash_prev = $petty_cash->rest_cash;
                    $bank_prev = $petty_cash->rest_bank;
                    $banking_prev = $petty_cash->rest_banking;
                    $rest_amount = $petty_cash->rest_amount;
                }
                // dd($petty_cash);
                $arr = array(
                    'cash_prev' => $cash_prev,
                    'bank_prev' => $bank_prev,
                    'banking_prev' => $banking_prev,
                    'previous_balance' => $rest_amount,
                    'ex_cash' => $today_cash,
                    'ex_bank' => $today_bank,
                    'ex_banking' => $today_banking,
                    'today_expenses' => $amount,
                    'rest_cash' => $cash_prev - $today_cash,
                    'rest_bank' => $bank_prev - $today_bank,
                    'rest_banking' => $banking_prev - $today_banking,
                    'rest_amount' => $rest_amount - $amount,
                    'date' => $date,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $userid,
                );
                // dd($arr);
                $this->db->insert('petty_cash', $arr);
                $petty_id = $this->db->insert_id();
            }

            $cash_out = array(
                'date' => $date,
                'petty_id' => $petty_id,
                'head_id' => $head_id,
                'pay_method' => $pay_method,
                'amount' => $amount,
                'details' => $details,
                'remarks' => $remarks,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $userid,
            );
            $this->db->insert('petty_cash_out', $cash_out);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => []
                ], 500);
            } else {
                $this->db->trans_commit();
                $this->api_return([
                    'status' => true,
                    'message' => 'Successful',
                    'data' => []
                ], 200);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function petty_cash_out_delete_cc()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);

        if ($auth['status'] != TRUE) {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
            return;
        }

        $userid = $auth['user_info']->user_id;
        $id = $this->input->post('id');
        if (empty($id)) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing ID',
                'data' => [],
            ], 400);
            return;
        }

        $cash_out = $this->db->where('id', $id)->get('petty_cash_out')->row();
        if (empty($cash_out)) {
            $this->api_return([
                'status' => false,
                'message' => 'Data not found',
                'data' => [],
            ], 404);
            return;
        }

        if ($cash_out->date < date('Y-m-d', strtotime('-2 days'))) {
            $this->api_return([
                'status' => false,
                'message' => 'You can not delete this data',
                'data' => [],
            ], 404);
        }

        $today_cash = $today_bank = $today_banking = 0;
        if ($cash_out->pay_method == 'Cash') {
            $today_cash = $cash_out->amount;
        } elseif ($cash_out->pay_method == 'Bank') {
            $today_bank = $cash_out->amount;
        } else {
            $today_banking = $cash_out->amount;
        }

        $this->db->trans_begin();
        $petty_cash = $this->db->where('id', $cash_out->petty_id)->get('petty_cash')->row();
        if (empty($petty_cash)) {
            $this->db->trans_rollback();
            $this->api_return([
                'status' => false,
                'message' => 'Petty cash record not found',
                'data' => [],
            ], 404);
            return;
        }

        if ($cash_out->date != date('Y-m-d')) {
            $next_results = $this->db->where('date >', $cash_out->date)->order_by('date', 'ASC')->get('petty_cash')->result();
            foreach ($next_results as $row) {
                $arr = [
                    'ex_cash'        => $row->ex_cash - ($cash_out->pay_method == 'Cash' ? $cash_out->amount : 0),
                    'ex_bank'        => $row->ex_bank - ($cash_out->pay_method == 'Bank' ? $cash_out->amount : 0),
                    'ex_banking'     => $row->ex_banking - ($cash_out->pay_method == 'Banking' ? $cash_out->amount : 0),
                    'today_expenses' => $row->today_expenses - $cash_out->amount,
                    'rest_cash'      => $row->rest_cash + ($cash_out->pay_method == 'Cash' ? $cash_out->amount : 0),
                    'rest_bank'      => $row->rest_bank + ($cash_out->pay_method == 'Bank' ? $cash_out->amount : 0),
                    'rest_banking'   => $row->rest_banking + ($cash_out->pay_method == 'Banking' ? $cash_out->amount : 0),
                    'rest_amount'    => $row->rest_amount + $cash_out->amount,
                    'updated_at'     => date('Y-m-d H:i:s'),
                    'updated_by'     => $userid,
                ];
                $this->db->where('id', $row->id)->update('petty_cash', $arr);
            }
        }

        $arr = [
            'ex_cash'        => $petty_cash->ex_cash - $today_cash,
            'ex_bank'        => $petty_cash->ex_bank - $today_bank,
            'ex_banking'     => $petty_cash->ex_banking - $today_banking,
            'today_expenses' => $petty_cash->today_expenses - $cash_out->amount,
            'rest_cash'      => $petty_cash->rest_cash + $today_cash,
            'rest_bank'      => $petty_cash->rest_bank + $today_bank,
            'rest_banking'   => $petty_cash->rest_banking + $today_banking,
            'rest_amount'    => $petty_cash->rest_amount + $cash_out->amount,
            'updated_at'     => date('Y-m-d H:i:s'),
            'updated_by'     => $userid,
        ];
        $this->db->where('id', $petty_cash->id)->update('petty_cash', $arr);

        $data = array(
            'service_id'    => $cash_out->id,
            'type'          => 'Petty Cash Out',
            'activity_json' => json_encode($cash_out),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $userid
        );
        $this->db->insert('xin_activity_log', $data);

        $this->db->where('id', $cash_out->id)->delete('petty_cash_out');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->api_return([
                'status' => false,
                'message' => 'Unsuccessful',
                'data' => [],
            ], 500);

        } else {
            $this->db->trans_commit();
            $this->api_return([
                'status' => true,
                'message' => 'Deleted Successfully',
                'data' => [],
            ], 200);
        }
    }

}
