<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Attendance extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
        $this->load->model("Salary_model");
        $this->load->model("Attendance_model");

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

    public function python_add_attendance()
    {
        try {
            $raw_input = json_decode($this->input->raw_input_stream, true);
            if (!is_array($raw_input)) {
                $raw_input = [];
            }

            // Read member_id / proxi_id from GET, POST, or JSON body
            $proxiId = isset($_REQUEST['member_id']) && $_REQUEST['member_id'] !== '' ? $_REQUEST['member_id'] :
                (isset($_REQUEST['proxi_id']) && $_REQUEST['proxi_id'] !== '' ? $_REQUEST['proxi_id'] :
                (isset($raw_input['member_id']) ? $raw_input['member_id'] :
                (isset($raw_input['proxi_id']) ? $raw_input['proxi_id'] : null)));

            // Read timestamp from GET, POST, or JSON body
            $timestamp = isset($_REQUEST['timestamp']) && $_REQUEST['timestamp'] !== '' ? $_REQUEST['timestamp'] :
                (isset($raw_input['timestamp']) ? $raw_input['timestamp'] : null);

            if (empty($proxiId) || empty($timestamp)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Invalid input data: member_id/proxi_id and timestamp required',
                    'data' => [],
                ], 400);
                return;
            }

            $check_time = date('Y-m-d H:i:s', strtotime($timestamp));
            $start_window = date('Y-m-d H:i:s', strtotime($check_time) - 60);
            $end_window   = date('Y-m-d H:i:s', strtotime($check_time) + 60);

            // Check if any punch exists within +-1 minute window for this employee
            $existing_count = $this->db->where('proxi_id', $proxiId)
                ->where('date_time >=', $start_window)
                ->where('date_time <=', $end_window)
                ->count_all_results('xin_att_machine');

            if ($existing_count > 0) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Ignored duplicate punch within 1 minute window',
                    'data' => [
                        'proxi_id'  => $proxiId,
                        'timestamp' => $check_time
                    ],
                ], 200);
                return;
            }

            $insertData = [
                'proxi_id'  => $proxiId,
                'date_time' => $check_time,
                'device_id' => 1,
            ];

            $insert = $this->db->insert('xin_att_machine', $insertData);
            if (!$insert) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Failed to insert attendance data into database',
                    'data' => [],
                ], 500);
                return;
            }

            // Process attendance calculation and send Firebase push notification
            try {
                $employee = $this->db->where('proxi_id', $proxiId)->get('xin_proxi')->row();
                if (!empty($employee) && !empty($employee->emp_id)) {
                    // Trigger attendance process in Attendance_model
                    $process_date = date('Y-m-d', strtotime($timestamp));
                    try {
                        $this->Attendance_model->attn_process($process_date, [$employee->emp_id], 1);
                    } catch (Exception $ape) {
                        log_message('error', 'attn_process error in python_add_attendance: ' . $ape->getMessage());
                    }

                    $emp_info = $this->db->where('user_id', $employee->emp_id)->get('xin_employees')->row();
                    if (!empty($emp_info) && !empty($emp_info->device_id)) {
                        $formatted_time_12h = date('Y-m-d h:i:s A', strtotime($timestamp));
                        send_firebase_notification(
                            [$emp_info->device_id],
                            'লগ পাওয়া গেছে',
                            'পাঞ্চ লগ পাওয়া গেছে ' . $formatted_time_12h . ' সময়ে'
                        );
                    }
                }
            } catch (Exception $ne) {
                log_message('error', 'FCM Notification / Attendance Process error in python_add_attendance: ' . $ne->getMessage());
            }

            // Always return success response for successful database insert
            $this->api_return([
                'status' => true,
                'message' => 'Attendance inserted successfully',
                'data' => [
                    'proxi_id'  => $proxiId,
                    'timestamp' => date('Y-m-d H:i:s', strtotime($timestamp))
                ],
            ], 200);

        } catch (Exception $e) {
            $this->api_return([
                'status' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ], 500);
        }
    }


    public function index()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;
            $data['user_data'] = $user_data;
            $datep = date("Y-m-d");
            $date = date("Y-m-01");
            $present_stutas = $this->Salary_model->count_attendance_status_wise($userid, $date, $datep);
            $details['active_day'] = $present_stutas->attend;
            $details['late_day'] = $present_stutas->late_status;
            $details['absent_day'] = $present_stutas->absent;
            $yfirst = date("Y-01-01");
            $ysecond = date("Y-m-d");
            $leave_stutas = $this->Salary_model->leave_count_status($userid, $yfirst, $ysecond, 2);
            $details['leave'] = $leave_stutas->el + $leave_stutas->sl;
            $data['card_details'] = $details;
            $data["today_attendance"] = $this->Attendance_model->gettodaylog(date("Y-m-d"), $userid);
            $mfirst = date("Y-m-d", strtotime('-1 month'));
            $msecond = date("Y-m-d");
            $this->db->select("*");
            $this->db->where("employee_id", $userid);
            $this->db->where("attendance_date BETWEEN '$mfirst' AND '$msecond'");
            $this->db->order_by("attendance_date", "desc");
            $data['all_attendance'] = $this->db->get('xin_attendance_time')->result();
            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $data,
            ], 200);
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unsuccessful',
                'data' => [],
            ], 404);
        }
    }
    public function attendance_search()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $First_date = date('Y-m-d', strtotime($this->input->post('First_date')));
        $Last_date = date('Y-m-d', strtotime($this->input->post('Last_date')));
        $user_info = api_auth($authorization);
        $user_data = $user_info['user_info'];
        $userid = $user_data->user_id;

        if ($user_info['status'] == true) {
            $this->db->select("*");
            $this->db->where("employee_id", $userid);
            $this->db->where("attendance_date BETWEEN '$First_date' AND '$Last_date'");
            $this->db->order_by("time_attendance_id", "desc");
            $data['search_attendance'] = $this->db->get('xin_attendance_time')->result();
            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $data,
            ], 200);
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unsuccessful',
                'data' => [],
            ], 404);
        }
    }

    public function attendance_request()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        $user_data = $user_info['user_info'];

        if ($user_info['status'] == true) {
            $emp_id    = $user_data->user_id;
            $type      = $this->input->post('type');
            $date      = date('Y-m-d', strtotime($this->input->post('date')));
            $time      = $this->input->post('time');
            $proxi_id  = $this->db->where('emp_id', $emp_id)->get('xin_proxi')->row()->proxi_id;
            $data = array(
                'employee_id' => $emp_id,
                'proxi_id' => $proxi_id,
                'punch_type' => $type,
                'p_date' => $date,
                'p_time' => $time,
                'status' => 0,
            );
            $this->db->insert('xin_employee_punch_request', $data);
            $this->api_return([
                'status' => true,
                'message' => 'Successfully punch request applied for this date',
                'data' => [],
            ], 200);
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unsuccessful',
                'data' => [],
            ], 404);
        }
    }

    public function early_out_list()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $user_id = $user_data->user_id;
            $user_role_id = isset($user_data->user_role_id) ? $user_data->user_role_id : 0;
            $is_admin = ($user_role_id != 3);

            $this->Attendance_model->check_early_out_table();
            $requests = $this->Attendance_model->get_early_out_requests($user_id, $is_admin);

            $formatted_data = array();
            foreach ($requests as $req) {
                $ref_time = !empty($req->created_at) ? $req->created_at : $req->date;
                $can_act = ($req->date >= date('Y-m-d')) && ((time() - strtotime($ref_time)) <= 86400);

                $formatted_data[] = array(
                    'id'                 => $req->id,
                    'emp_id'             => $req->emp_id,
                    'employee_name'      => trim($req->first_name . ' ' . $req->last_name),
                    'date'               => $req->date,
                    'attendance_date'    => $req->date,
                    'early_leaving'      => $req->early_leaving ? $req->early_leaving : '',
                    'clock_out'          => $req->clock_out ? $req->clock_out : '',
                    'status'             => (int)$req->status,
                    'early_out_status'   => (int)$req->status,
                    'early_out_cmt'      => $req->reason ? $req->reason : '',
                    'hr_remarks'         => $req->hr_remarks ? $req->hr_remarks : '',
                    'early_out_created_at'=> $req->created_at ? $req->created_at : '',
                    'can_act'            => $can_act
                );
            }

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $formatted_data,
            ], 200);
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function early_out_add()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;
            $date = $this->input->post('date') ? $this->input->post('date') : date('Y-m-d');
            $early_leaving = $this->input->post('early_leaving');
            $cmt = $this->input->post('early_out_cmt') ? $this->input->post('early_out_cmt') : $this->input->post('reason');
            $hr_remarks = $this->input->post('hr_remarks') ? $this->input->post('hr_remarks') : '';

            if ($date < date('Y-m-d')) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Early Out cannot be requested for past dates.',
                    'data' => [],
                ], 400);
                exit();
            }

            if (empty($cmt)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Reason / remarks are required.',
                    'data' => [],
                ], 400);
                exit();
            }

            $date = date('Y-m-d', strtotime($date));

            $this->Attendance_model->check_early_out_table();
            $status = $this->Attendance_model->save_early_out_by_date($user_id, $date, $cmt, $early_leaving, $hr_remarks);

            if ($status) {
                $this->api_return([
                    'status' => true,
                    'message' => 'Early Out Request Saved.',
                    'data' => [],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => 'Failed to save Early Out Request.',
                    'data' => [],
                ], 500);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function early_out_update()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $is_admin = in_array(isset($user_data->user_role_id) ? $user_data->user_role_id : 0, [1, 2]);

            $id = $this->input->post('id');
            $early_leaving = $this->input->post('early_leaving');
            $status = $this->input->post('status');
            $cmt = $this->input->post('early_out_cmt') !== null ? $this->input->post('early_out_cmt') : $this->input->post('reason');
            $hr_remarks = $this->input->post('hr_remarks');
            $row = $this->db->get_where('xin_early_out_request', array('id' => $id))->row();

            if (empty($row)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Request record not found.',
                    'data' => [],
                ], 404);
                exit();
            }

            $ref_time = !empty($row->created_at) ? $row->created_at : $row->date;
            $can_act = ($row->date >= date('Y-m-d')) && ((time() - strtotime($ref_time)) <= 86400);

            if ($is_admin || $can_act) {
                $update_data = array(
                    'updated_at' => date('Y-m-d H:i:s')
                );

                if ($cmt !== null && $cmt !== '') {
                    $update_data['reason'] = $cmt;
                }
                if ($early_leaving !== null && $early_leaving !== '') {
                    $update_data['early_leaving'] = $early_leaving;
                }
                if ($hr_remarks !== null) {
                    $update_data['hr_remarks'] = $hr_remarks;
                }
                if ($status !== null && $status !== '' && in_array((int)$status, [0, 1, 2])) {
                    $update_data['status'] = (int)$status;
                }

                $this->db->where('id', $id)->update('xin_early_out_request', $update_data);
                $this->api_return([
                    'status' => true,
                    'message' => 'Early Out Request Updated.',
                    'data' => [],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => 'Action not allowed for past dates or after 24 hours.',
                    'data' => [],
                ], 400);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    public function early_out_delete()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $id = $this->input->post('id') ? $this->input->post('id') : $this->input->post('time_attendance_id');
            $row = $this->db->get_where('xin_early_out_request', array('id' => $id))->row();

            if (empty($row)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Request record not found.',
                    'data' => [],
                ], 404);
                exit();
            }

            $ref_time = !empty($row->created_at) ? $row->created_at : $row->date;
            if ($row->date >= date('Y-m-d') && (time() - strtotime($ref_time)) <= 86400) {
                $this->db->where('id', $id)->delete('xin_early_out_request');
                $this->api_return([
                    'status' => true,
                    'message' => 'Early Out Request Removed.',
                    'data' => [],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => 'Action not allowed for past dates or after 24 hours.',
                    'data' => [],
                ], 400);
            }
        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }
}


