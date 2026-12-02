<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Bill_requisition extends API_Controller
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
            $this->db->select("id, title")->where_in("user_type", [2,3]);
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

    public function bill_requisition_list()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {

            $raw_input = file_get_contents('php://input');
            $input_data = [];
            if (!empty($raw_input)) {
                $decoded = json_decode($raw_input, true);
                if (is_array($decoded)) {
                    $input_data = $decoded;
                }
            }
            if (empty($input_data)) {
                $input_data = $this->input->post(NULL, TRUE);
            }
            if (empty($input_data)) {
                $input_data = $this->input->get(NULL, TRUE);
            }

            $start_date  = isset($input_data['start_date']) ? $input_data['start_date'] : null;
            $end_date    = isset($input_data['end_date']) ? $input_data['end_date'] : null;
            $bill_status = isset($input_data['bill_status']) ? $input_data['bill_status'] : (isset($input_data['status']) ? $input_data['status'] : null);
            $employee_id = isset($input_data['employee_id']) ? $input_data['employee_id'] : (isset($input_data['user_id']) ? $input_data['user_id'] : null);

            $this->db->select("p.title as purpose, b.*, e.first_name, e.last_name");
            $this->db->join('xin_employees e', 'e.user_id = b.user_id', 'left');
            $this->db->join('xin_payment_out_purpose p', 'p.id = b.type', 'left');

            if ($user_info['user_info']->user_role_id == 3) {
                $this->db->where('b.user_id', $user_info['user_info']->user_id);
            } elseif (!empty($employee_id)) {
                $this->db->where('b.user_id', $employee_id);
            }

            if (!empty($start_date)) {
                $this->db->where('b.created_at >=', date('Y-m-d 00:00:00', strtotime($start_date)));
            }
            if (!empty($end_date)) {
                $this->db->where('b.created_at <=', date('Y-m-d 23:59:59', strtotime($end_date)));
            }
            if (!empty($bill_status)) {
                $this->db->where('b.status', $bill_status);
            }

            $this->db->order_by("(CASE WHEN b.status = 1 THEN 0 ELSE 1 END)", "ASC", FALSE);
            $this->db->order_by('b.id', 'desc');
            $results = $this->db->get('bill_requisition b')->result();

            $formatted = [];
            foreach ($results as $row) {
                $status_label = 'Pending';
                if ($row->status == 2) {
                    $status_label = 'Approved';
                } elseif ($row->status == 3) {
                    $status_label = 'Rejected';
                } elseif ($row->status == 4) {
                    $status_label = 'Paid';
                } elseif ($row->status == 5) {
                    $status_label = 'First Approve';
                }

                $formatted[] = [
                    'id' => $row->id,
                    'user_id' => $row->user_id,
                    'employee_name' => trim((!empty($row->first_name) ? $row->first_name : '') . ' ' . (!empty($row->last_name) ? $row->last_name : '')),
                    'purpose' => $row->purpose,
                    'mobile_no' => !empty($row->mobile_no) ? '0' . ltrim($row->mobile_no, '0') : '',
                    'amount'   => $row->amount,
                    'minutes'  => $row->minutes,
                    'packages' => $row->packages,
                    'approved_amount' => !empty($row->approved_amount) ? $row->approved_amount : '0',
                    'status' => $row->status,
                    'status_label' => $status_label,
                    'remarks'      => $row->remarks,
                    'hr_remarks'   => $row->hr_remarks,
                    'created_at'   => $row->created_at,
                    'updated_at'   => $row->updated_at
                ];
            } 

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'total_records' => count($formatted),
                'data' => $formatted,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function add_bill_requisition()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;

            $d = $this->input->post();
            if (empty($d['type']) || empty($d['amount']) || empty($d['remarks'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

			$mobile_no = '';
			// if ($this->input->post('type') == 3) {
			// 	$check = $this->Employees_model->get_mobile_number($userid);
			// 	if (!empty($check)) {
			// 		$mobile_no = $check->mobile_no;
			// 	} else {
            //         $this->api_return([
            //             'status' => false,
            //             'message' => 'Please Add Mobile Number First',
            //             'data' => [],
            //         ], 404);
            //         exit();
			// 	}
			// }

            $data = array(
                'user_id' => $userid,
                'type' => $this->input->post('type'),
				'mobile_no' => $this->input->post('mobile_no'),
                'amount' => $this->input->post('amount'),
                'remarks' => $this->input->post('remarks'),
                'status' => '1',
                'created_at' => date('Y-m-d h:i:s'),
            );
            if ($this->Employees_model->add_bill_requisition($data)) {
                $this->api_return([
                    'status' => true,
                    'message' => 'successful',
                    'data' => [],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => [],
                ], 404);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function edit_bill_requisition()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;

            $d = $this->input->post();
            if (empty($d['type']) || empty($d['amount']) || empty($d['remarks']) || empty($d['bill_id'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            $bill_data = $this->db->where('id', $d['bill_id'])->get('bill_requisition')->row();
            if (empty($bill_data)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Data Not Found',
                    'data' => [],
                ], 404);
                exit();
            }

            if ($user_info->user_role_id == 3 && $bill_data->status != 1) {
                $this->api_return([
                    'status' => false,
                    'message' => 'You can not update this bill',
                    'data' => [],
                ], 401);
                exit();
            }

			$mobile_no = '';
			if ($d['type'] == 3) {
				$check = $this->Employees_model->get_mobile_number($userid);
				if (!empty($check)) {
					$mobile_no = $check->mobile_no;
				} else {
                    $this->api_return([
                        'status' => false,
                        'message' => 'Please Add Mobile Number First',
                        'data' => [],
                    ], 404);
                    exit();
				}
			}

            $data = array(
                'type' => $this->input->post('type'),
                'amount' => $this->input->post('amount'),
                'mobile_no' => $mobile_no,
                'remarks' => $this->input->post('remarks'),
                'updated_at' => date('Y-m-d h:i:s'),
                'approved_by' => $userid
            );

            if ($this->db->where('id', $d['bill_id'])->update('bill_requisition', $data)) {
                $this->api_return([
                    'status' => true,
                    'message' => 'successful',
                    'data' => [],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => [],
                ], 404);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function edit_bill_requisition_admin()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;

            $d = $this->input->post();
            if (empty($d['approved_amount']) || empty($d['hr_remarks']) || empty($d['bill_id'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            $bill_data = $this->db->where('id', $d['bill_id'])->get('bill_requisition')->row();
            if (empty($bill_data)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Data Not Found',
                    'data' => [],
                ], 404);
                exit();
            }

            if ($user_info->user_role_id != 1 && $bill_data->status == 2) {
                $this->api_return([
                    'status' => false,
                    'message' => 'You can not update this bill',
                    'data' => [],
                ], 401);
                exit();
            }

            $data = array(
                'minutes' => $this->input->post('minutes') ? $this->input->post('minutes') : 0,
                'packages' => $this->input->post('packages') ? $this->input->post('packages') : 0,
                'approved_amount' => $this->input->post('approved_amount'),
                'updated_at' => date('Y-m-d h:i:s'),
                'approved_by' => $userid
            );
            if ($user_info->user_role_id != 1) {
                $data['hr_remarks'] = $this->input->post('hr_remarks');
            } else {
                $data['admin_remarks'] = $this->input->post('hr_remarks');
            }

            if (!empty($d['status'])) {
                $data['status'] = $d['status'];
            }

            // dd($data);
            if ($this->db->where('id', $d['bill_id'])->update('bill_requisition', $data)) {
                $this->api_return([
                    'status' => true,
                    'message' => 'successful',
                    'data' => [],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => [],
                ], 404);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    function change_bill_requisition_status() {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_info = $user_info['user_info'];
            $userid = $user_info->user_id;

            $id = $this->input->post('bill_id');
            $status = $this->input->post('status');
            $hr_remarks = $this->input->post('hr_remarks');
            if (!in_array($user_info->user_role_id, [1, 2, 4, 7])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Sorry, You can not access this api',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($id)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required bill id fields',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($status)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required status fields',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($hr_remarks)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required remarks fields',
                    'data' => [],
                ], 404);
                exit();
            }

            $bill_data = $this->db->where('id', $id)->get('bill_requisition')->row();
            if (empty($bill_data)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Data Not Found',
                    'data' => [],
                ], 404);
                exit();
            }

            if ($user_info->user_role_id == 4) {
                $data['hr_remarks'] = $this->input->post('hr_remarks');
            }
            if (in_array($user_info->user_role_id, [1, 2, 7])) {
                $data['admin_remarks'] = $this->input->post('hr_remarks');
            }

            $data['status'] = $status;
            $data['approved_by'] = $userid;
            $data['updated_at'] = date('Y-m-d h:i:s');

            if ($this->db->where('id', $id)->update('bill_requisition', $data)) {
                $this->api_return([
                    'status' => true,
                    'message' => 'successful',
                    'data' => [],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => 'Unsuccessful',
                    'data' => [],
                ], 404);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    /**
     * Bulk change status for bill requisitions
     * GET / POST: api/bill_requisition/bulk_change_bill_requisition_status
     * Params:
     * - bill_ids: array or comma-separated string (e.g. [1, 2, 3] or "1,2,3")
     * - status: target status code (e.g. 2=Approved, 3=Rejected, 4=Paid, 5=First Approve)
     * - hr_remarks / remarks: optional remarks string
     */
    public function bulk_change_bill_requisition_status()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        $raw_input = file_get_contents('php://input');
        $input_data = [];
        if (!empty($raw_input)) {
            $decoded = json_decode($raw_input, true);
            if (is_array($decoded)) {
                $input_data = $decoded;
            }
        }
        if (empty($input_data)) {
            $input_data = $this->input->post(NULL, TRUE);
        }
        if (empty($input_data)) {
            $input_data = $this->input->get(NULL, TRUE);
        }

        $bill_ids = isset($input_data['bill_ids']) ? $input_data['bill_ids'] : (isset($input_data['bill_id']) ? $input_data['bill_id'] : null);
        $status = isset($input_data['status']) ? $input_data['status'] : null;
        $hr_remarks = isset($input_data['hr_remarks']) ? $input_data['hr_remarks'] : (isset($input_data['remarks']) ? $input_data['remarks'] : '');

        if (is_string($bill_ids)) {
            $bill_ids = array_filter(array_map('trim', explode(',', $bill_ids)));
        }

        if (empty($bill_ids) || !is_array($bill_ids)) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing or invalid bill_ids field',
                'data' => [],
            ], 400);
            return;
        }

        if (empty($status)) {
            $this->api_return([
                'status' => false,
                'message' => 'Missing required status field',
                'data' => [],
            ], 400);
            return;
        }

        $existing_bills = $this->db->where_in('id', $bill_ids)->get('bill_requisition')->result();
        $status_groups = [];
        $processed_items = [];

        foreach ($existing_bills as $b_item) {
            if ($b_item->status != 1) {
                $st_name = 'Pending';
                if ($b_item->status == 2) $st_name = 'Approved';
                elseif ($b_item->status == 3) $st_name = 'Rejected';
                elseif ($b_item->status == 4) $st_name = 'Paid';
                elseif ($b_item->status == 5) $st_name = 'First Approve';

                $status_groups[$st_name][] = $b_item->id;
                $processed_items[] = [
                    'id' => $b_item->id,
                    'status' => $b_item->status,
                    'status_label' => $st_name
                ];
            }
        }

        if (!empty($status_groups)) {
            $group_msgs = [];
            foreach ($status_groups as $st_label => $ids) {
                $group_msgs[] = "ID " . implode(',', $ids) . " is already {$st_label}";
            }
            $msg = "Warning: " . implode(', ', $group_msgs);
            $this->api_return([
                'status' => false,
                'message' => $msg,
                'already_processed' => $processed_items,
                'data' => [],
            ], 400);
            return;
        }

        $user_id = 1;
        if (isset($user_info['status']) && $user_info['status'] == true && isset($user_info['user_info']->user_id)) {
            $user_id = $user_info['user_info']->user_id;
        }

        $update_data = [
            'status' => $status,
            'approved_by' => $user_id,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if (!empty($hr_remarks)) {
            $update_data['hr_remarks'] = $hr_remarks;
            $update_data['admin_remarks'] = $hr_remarks;
        }

        $this->db->where_in('id', $bill_ids);
        if ($this->db->update('bill_requisition', $update_data)) {
            $updated_count = count($bill_ids);
            $this->api_return([
                'status' => true,
                'message' => "Successfully updated $updated_count bill requisition record(s)",
                'updated_count' => $updated_count,
                'data' => [
                    'updated_ids' => $bill_ids,
                    'status' => $status
                ]
            ], 200);
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Failed to update bill requisitions',
                'data' => [],
            ], 500);
        }
    }

    public function bill_requisition_delete()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;
            $id = $this->input->post('bill_id');
            if (empty($id)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            $bill_data = $this->db->where('id', $id)->get('bill_requisition')->row();
            if (empty($bill_data)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Data Not Found',
                    'data' => [],
                ], 404);
                exit();
            }

            if ($bill_data->status != 1) {
                $this->api_return([
                    'status' => false,
                    'message' => 'You can not delete this bill',
                    'data' => [],
                ], 401);
                exit();
            }

			$data = array(
				'service_id' => $id,
				'type' => 'Requisition Bill',
				'activity_json' => json_encode($bill_data),
				'created_at' => date('Y-m-d H:i:s'),
				'created_by' => $userid
			);
			$this->db->insert('xin_activity_log', $data);

            $this->db->where('id', $id)->delete('bill_requisition');
            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => [],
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
