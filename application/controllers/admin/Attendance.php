<?php

/**
* NOTICE OF LICENSE
*
* This source file is subject to the HRSALE License
* that is bundled with this package in the file license.txt.
* It is also available through the world-wide-web at this URL:
* http://www.hrsale.com/license.txt
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to hrsalesoft@gmail.com so we can send you a copy immediately.
*
* @author   HRSALE
* @author-email  hrsalesoft@gmail.com
* @copyright  Copyright © hrsale.com. All Rights Reserved
*/
defined('BASEPATH') or exit('No direct script access allowed');

class Attendance extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        //load the model
        $this->load->model('Attendance_model');
        $this->load->model('Attendance_model_remote');
        $this->load->model("Xin_model");
        $this->load->model("Job_card_model");
        $this->load->model("Timesheet_model");
        $this->load->model("Salary_model");

        $this->load->model("Department_model");
        $this->load->model("Designation_model");
        set_time_limit(0);
        ini_set('memory_limit', '-1');

    }

    public function index()
    {
        $data['title'] = $this->lang->line('dashboard_attendance').' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('dashboard_attendance');
        $data['path_url'] = 'attendance';
        // $data['all_office_shifts'] = $this->Location_model->all_office_locations();
        $data['subview'] = $this->load->view("admin/attendance/index", $data, true);
        $this->load->view('admin/layout/layout_main', $data); //page load

    }

    public function early_out_request() {
        $session = $this->session->userdata('username');
        if (empty($session)) redirect('admin/');
        
        $this->Attendance_model->check_early_out_table();
        $user_id = $session['user_id'];
        $user_info = $this->Xin_model->read_user_info($user_id);
        $role_id = !empty($user_info[0]->user_role_id) ? $user_info[0]->user_role_id : (isset($session['role_id']) ? $session['role_id'] : 0);
        $is_admin = ($role_id != 3);

        $data['session'] = $session;
        $data['role_id'] = $role_id;
        $data['is_admin'] = $is_admin;
        $data['title'] = 'Early Out Request | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Early Out Request';
        $data['requests'] = $this->Attendance_model->get_early_out_requests($user_id, $is_admin);

        $data['subview'] = $this->load->view("admin/attendance/early_out_request", $data, TRUE);
        $this->load->view('admin/layout/layout_main', $data);
    }

    public function early_out_add() {
        $session = $this->session->userdata('username');
        if (empty($session)) redirect('admin/');

        $user_id = $session['user_id'];
        $date = $this->input->post('attendance_date') ? $this->input->post('attendance_date') : date('Y-m-d');
        $early_leaving = $this->input->post('early_leaving');
        $reason = $this->input->post('early_out_cmt');
        $hr_remarks = $this->input->post('hr_remarks');

        if ($date < date('Y-m-d')) {
            $this->session->set_flashdata('error', 'Early Out cannot be requested for past dates.');
            redirect('admin/attendance/early_out_request');
        }

        if (!empty($reason) && $this->Attendance_model->save_early_out_by_date($user_id, $date, $reason, $early_leaving, $hr_remarks)) {
            $this->session->set_flashdata('success', 'Early Out Request Saved.');
        } else {
            $this->session->set_flashdata('error', 'Failed to save Early Out Request.');
        }
        redirect('admin/attendance/early_out_request');
    }

    public function early_out_update() {
        $session = $this->session->userdata('username');
        if (empty($session)) redirect('admin/');

        $user_id = $session['user_id'];
        $user_info = $this->Xin_model->read_user_info($user_id);
        $role_id = !empty($user_info[0]->user_role_id) ? $user_info[0]->user_role_id : (isset($session['role_id']) ? $session['role_id'] : 0);
        $is_admin = ($role_id != 3);

        $id = $this->input->post('id') ? $this->input->post('id') : $this->input->post('time_attendance_id');
        $early_leaving = $this->input->post('early_leaving');
        $reason = $this->input->post('early_out_cmt');
        $hr_remarks = trim($this->input->post('hr_remarks'));
        $status = $this->input->post('status');

        $row = $this->db->get_where('xin_early_out_request', array('id' => $id))->row();

        if (empty($row)) {
            $this->session->set_flashdata('error', 'Request not found.');
            redirect('admin/attendance/early_out_request');
        }

        if (!$is_admin && $row->emp_id != $user_id) {
            $this->session->set_flashdata('error', 'You are not authorized to edit this request.');
            redirect('admin/attendance/early_out_request');
        }

        $ref_time = !empty($row->created_at) ? $row->created_at : $row->date;
        if ($row->date >= date('Y-m-d') && (time() - strtotime($ref_time)) <= 86400) {
            $update_data = array(
                'reason' => $reason,
                'early_leaving' => $early_leaving,
                'updated_at' => date('Y-m-d H:i:s')
            );

            if ($is_admin) {
                if ($status !== null && $status !== '') {
                    $new_status = (int)$status;
                    if ($new_status != $row->status && in_array($new_status, [1, 2]) && empty($hr_remarks)) {
                        $this->session->set_flashdata('error', 'HR Remarks / Comments are mandatory when changing status.');
                        redirect('admin/attendance/early_out_request');
                    }
                    $update_data['status'] = $new_status;
                }
                $update_data['hr_remarks'] = $hr_remarks;
            }

            $this->db->where('id', $id)->update('xin_early_out_request', $update_data);
            $this->session->set_flashdata('success', 'Request Updated Successfully.');
        } else {
            $this->session->set_flashdata('error', 'Action not allowed for past dates or after 24 hours.');
        }
        redirect('admin/attendance/early_out_request');
    }

    public function early_out_delete($id = null) {
        $session = $this->session->userdata('username');
        if (empty($session)) redirect('admin/');

        $user_id = $session['user_id'];
        $user_info = $this->Xin_model->read_user_info($user_id);
        $role_id = !empty($user_info[0]->user_role_id) ? $user_info[0]->user_role_id : (isset($session['role_id']) ? $session['role_id'] : 0);
        $is_admin = ($role_id != 3);

        $row = $this->db->get_where('xin_early_out_request', array('id' => $id))->row();

        if (empty($row)) {
            $this->session->set_flashdata('error', 'Request not found.');
            redirect('admin/attendance/early_out_request');
        }

        if (!$is_admin && $row->emp_id != $user_id) {
            $this->session->set_flashdata('error', 'You are not authorized to delete this request.');
            redirect('admin/attendance/early_out_request');
        }

        $ref_time = !empty($row->created_at) ? $row->created_at : $row->date;
        if (!empty($row) && $row->date >= date('Y-m-d') && (time() - strtotime($ref_time)) <= 86400) {
            $this->db->where('id', $id)->delete('xin_early_out_request');
            $this->session->set_flashdata('delete', 'Early Out Request Removed.');
        } else {
            $this->session->set_flashdata('error', 'Action not allowed for past dates or after 24 hours.');
        }
        redirect('admin/attendance/early_out_request');
    }




    public function attn_process(){
        $fromDate = date("Y-m-d");
        $toDate = date("Y-m-d", strtotime("+1 day"));
        if ($fromDate != date('2024-05-23')) {
            $this->attendance_get_curl($fromDate, $toDate);
        }
        $emp_id = $this->db->select('user_id')->where_in('status', array(1,4,5))->get('xin_employees')->result_array();
        $emp_id = array_column($emp_id, 'user_id');
        $this->db->trans_start();

        $this->Attendance_model->attn_process($fromDate, $emp_id, null);
        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo "Process failed";
        } else {
            echo "Process completed successfully";
        }
    }

    public function attendance_get_curl($fromDate, $toDate)
    {
        $devices = [
            (object)[
                'id' => 1,
                'ip' => '103.237.77.232',
                'port' => 4333
            ],
            (object)[
                'id' => 2,
                'ip' => '103.237.77.232',
                'port' => 4334
            ]
        ];
        foreach($devices as $device){
            $ipAddress = $device->ip;
            $portNumber = $device->port;
            $response = $this->getAttendanceFromDevice($ipAddress, $portNumber, $fromDate, $toDate);
            // dd($response);
            if ($response) {
                $today_data= json_decode($response)->data;
                foreach($today_data as $key => $value){
                    $data = array(
                        'proxi_id' 	=> $value->user_id,
                        'date_time'	=> date('Y-m-d H:i:s', strtotime($value->timestamp)),//$value->timestamp,
                        'device_id' => $device->id,
                    );
                    $preve_data=$this->db->where('proxi_id', $value->user_id)->where('date_time', $value->timestamp)->get('xin_att_machine')->row();
                    if(empty($preve_data)){
                        $this->db->insert("xin_att_machine", $data);
                    }
                }
            }
        }
    }
    public function getAttendanceFromDevice($ipAddress, $portNumber, $fromDate, $toDate)
    {
        try {
            $base_url = "http://139.59.106.24:5000/get-attendance";
            $curlOptions = [
                CURLOPT_URL => $base_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'ip' => $ipAddress,
                    'port' => $portNumber,
                    'from_date' => $fromDate,
                    'to_date' => $toDate
                ]),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json'
                ]
            ];
            $curlHandle = curl_init();
            curl_setopt_array($curlHandle, $curlOptions);
            $response = curl_exec($curlHandle);
            curl_close($curlHandle);
            return $response;
        } catch (Exception $e) {
        }
    }

    function auto_process_remote_emp($process_date, $ids = null)
    {
        set_time_limit(0);
        $end_date = date('Y-m-d');
        $count = 0;
        while (strtotime($process_date) <= strtotime($end_date)) {
            $count++;
            if ($count % 20 == 0) {
                $this->db->reconnect();
            }

            echo "<br>" . $process_date;
            if (ob_get_level() > 0) ob_flush();
            flush();

            $this->remote_attendance_process($process_date, $ids, true);
            $process_date = date('Y-m-d', strtotime($process_date . ' +1 day'));
        }
        echo "Process completed successfully";
    }

    public function remote_attendance_process($process_date = null, $emp_ids = null, $auto = false)
    {
        // echo json_encode([
        //     "status" => "success",
        //     "message" => "This feature is disabled / under development."
        // ]);
        // return;

        if (empty($process_date)) {
            $process_date = $this->input->post('process_date');
        }

        if(empty($process_date)){
            $process_date = date("Y-m-d", strtotime("-1 day", strtotime(date('Y-m-d'))));
        } else {
            $process_date = date("Y-m-d", strtotime($process_date));
        }

        $sql = $this->input->post('sql');
        // get employee id from db and check with input
        $this->db->select('user_id')->where_in('status', array(1,4,5))->where_in('user_role_id', 8);
        $results = $this->db->get('xin_employees')->result_array();
        $ids = array_column($results, 'user_id');

        if (!empty($emp_ids)) {
            $emp_id = array_values(array_unique(array_filter(array_map('trim', explode('-', trim($emp_ids))))));
        } else {
            if (empty($sql)) {
                $emp_id = array_values(array_unique(array_filter($ids)));
            } else {
                $emp_id = array_values(array_unique(array_filter(array_map('trim', explode(',', trim($sql))))));
            }
        }
        // dd($emp_id);
        // check employee id end

        // check employee id with db
        if (empty($emp_id[0])) {
            echo json_encode([
                "status" => "success",
                "message" => "Employee Id not found"
            ]);
            return;
        }
        // end check employee id with db

        // generate row data to attendance table
        $check = $this->db->where('date', $process_date)->get('xin_attendance_time_remote')->row();
        if (empty($check)) {
            // check holiday or off day
            $off_day = $this->Attendance_model_remote->dayoff_check($process_date);
            $holiday_day = $this->Attendance_model_remote->holiday_check($process_date);
            // ONLY VALID DAY WILL EXECUTE
            if (!$off_day && !$holiday_day) {
                $this->Attendance_model_remote->time_leave_absent_late( $process_date, $emp_id );
            }
        }
        // generate row data to attendance table

        // process attendance
        $res = $this->Attendance_model_remote->remote_attn_process($process_date, $emp_id);
        // foreach ($emp_id as $key => $value) {
        //     if($key % 20 == 0){
        //         $this->db->reconnect();
        //     }
        //     usleep(300000); // 0.3 second
        // }
        echo $res;
    }

    public function attendance_process()
    {
        $process_date = $this->input->post('process_date');
        $fromDate = date("Y-m-d", strtotime($process_date));
        $toDate = date("Y-m-d", strtotime($fromDate . "+1 day"));
        // $this->attendance_get_curl($fromDate, $toDate);
        $status = $this->input->post('status');
        $sql = $this->input->post('sql');
        $emp_id = !empty($sql) ? array_values(array_unique(array_filter(array_map('trim', explode(',', trim($sql)))))) : [];
        date("Y-m-d", strtotime($process_date));

        $res = json_encode([
            "error" => "false",
            "message" => "Something went wrong"
        ]);

        $process_date = date("Y-m-d", strtotime($process_date));
        $res = 'Sorry Not Allow';
        // foreach ($emp_id as $key => $value) {
        //     if($key % 20 == 0){
        //         $this->db->reconnect();
        //     }
        //     usleep(300000); // 0.3 second
        // }
        $res = $this->Attendance_model->attn_process($process_date, $emp_id);
        echo $res;
    }

    public function auto_final_process_monthly()
    {
        if (date('d') != '04') {
            return false;
        }

        $month = date('Y-m', strtotime('-1 month'));
        $exists = $this->db->where('process_month', $month)->get('attn_final_process_log')->row();
        if ($exists) {
            return false;
        }

        // previous month
        $process_date = date('Y-m-01', strtotime('-1 month'));
        $emp_ids = array_column(
            $this->db->select('user_id')->where_in('status', array(1,4,5))->where('user_id', 11)
            ->where('user_role_id', 3)->get('xin_employees')->result_array(), 'user_id'
        );
        // previous month
        $res = $this->attn_final_process($process_date, $emp_ids);

        // log insert (IMPORTANT)
        $this->db->insert('attn_final_process_log', [ 'process_month' => $month, 'created_at' => date('Y-m-d H:i:s')]);
        echo 'success';
        exit;
    }

    // final attendance process start
    public function attn_final_process($date = null, $emp_ids = null)
    {
        $process_date = $this->input->post('process_date') ? $this->input->post('process_date') : $date;
        $fromDate = date("Y-m-01", strtotime($process_date));
        $toDate = date("Y-m-t", strtotime($fromDate));
        $sql = $this->input->post('sql') ? $this->input->post('sql') : null;
        if (!empty($sql)) {
            $emp_ids = array_values(array_unique(array_filter(array_map('trim', explode(',', trim($sql))))));
        } elseif (!empty($emp_ids)) {
            $emp_ids = array_values(array_unique(array_filter((array)$emp_ids)));
        }

        if ($toDate > date("Y-m-d")) {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Sorry! advanced process not allowed'
            ]);
            exit;
        }

        $processMonth = date('Y-m', strtotime($process_date));
        $previousMonth = date('Y-m', strtotime('-1 month'));
        // আগের মাসের আগে হলে কখনোই allow না
        if ($processMonth < $previousMonth) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Sorry! This month process is not allowed.'
            ]);
            exit;
        }

        $tempFromDate = $fromDate;
        while (strtotime($tempFromDate) <= strtotime($toDate)) {
            $this->Attendance_model->attn_process($tempFromDate, $emp_ids, true);
            $tempFromDate = date("Y-m-d", strtotime($tempFromDate . "+1 day"));
        }

        $holiday = $this->db->where('type', 1)->get('xin_salary_long_absent')->row()->day;
        $holy_start = date('Y-m-d', strtotime($fromDate . "-" . $holiday . " days"));
        $this->db->select('attendance_date')->distinct()->where('attendance_date >=', $holy_start)->where('attendance_date <=', $toDate);
        $holy_res = $this->db->where('status', 'Holiday')->order_by('attendance_date', 'ASC')->get('xin_attendance_time')->result();
        $holy_status = false;
        if (!empty($holy_res) && $holiday <= count($holy_res)) {
            $holy_status = true;
            $holy_end = end($holy_res)->attendance_date;
            $holy_end = date('Y-m-d', strtotime($holy_end . "+1 day"));
        }

        $day_absent = $this->db->where('type', 2)->get('xin_salary_long_absent')->row()->day;
        $this->db->select('employee_id as emp_id')->where('attendance_date >=', $fromDate);
        $this->db->where('attendance_date <=', $toDate)->where_in('status', ['Absent', 'Leave'])->where_in('employee_id', $emp_ids);
        $resss = $this->db->group_by('employee_id')->get('xin_attendance_time')->result();
        // dd($resss);
        foreach ($resss as $key => $value) {
            $res = $this->Attendance_model->check_long_day_absent($fromDate, $toDate, $value->emp_id, $day_absent);
            if ($holy_status) {
                $hol = $this->Attendance_model->check_long_day_holiday($holy_end, $toDate, $value->emp_id, $holiday);
            }
        }
        echo json_encode([
            'status'  => 'success',
            'message' => 'Successfully Process Done'
        ]);
        exit;
    }
    // final attendance process end


    // public function attendance_process($process_date, $status)
    public function attn_process_auto()
    {
        exit('this function only for admin');
        $num_of_days = date("t", strtotime(date("Y-05")));
        $result = $this->db->select('user_id')->where_in('status', array(1,4,5))->get('xin_employees')->result();
        $emp_id = array();
        foreach ($result as $key => $value) {
            $emp_id[$key] = $value->user_id;
        }

        $process_date  = date("Y-05-01");
        for ($i=0; $i < $num_of_days; $i++) {
            $process_date = date("Y-m-d", strtotime("+1 day", strtotime($process_date)));
            echo "<pre> $process_date";
            $this->Attendance_model->attn_process($process_date, $emp_id, 1);
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            echo "Process failed";
        } else {
            echo "Process completed sucessfully";
        }
    }

    // manual entry system
    public function list_punishment_ajax()
    {
        $from_date = $this->input->post('from_date');
        $to_date = $this->input->post('to_date');

        $this->db->select('pun.*, emp.first_name, emp.last_name');
        $this->db->from('xin_attendance_time_punish as pun');
        $this->db->join('xin_employees as emp', 'emp.user_id = pun.emp_id', 'left');
        $this->db->where('pun.date >=', $from_date)->where('pun.date <=', $to_date);
        $data = $this->db->where_in('pun.status', array(1, 2))->get()->result();
        echo json_encode($data);
    }

    public function delete_punishment()
    {
        try {
            if (empty($_POST)) {
                throw new Exception("No data posted");
            }

            $id = $this->input->post('id');
            $status = $this->input->post('status');
            $this->db->trans_start();

            $row = $this->db->where('id', $id)->get('xin_attendance_time_punish')->row();
            $date = $row->date;
            $emp_id = $row->emp_id;

            $data = array(
                'updated_at' => date('Y-m-d H:i:s'),
                'status' => $status,
                'updated_by' => $this->session->userdata('user_id')['user_id']
            );
            $this->db->where('id', $id)->update('xin_attendance_time_punish', $data);

            // attendance process
            $this->Attendance_model->attn_process($date, $emp_id);
            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                throw new Exception("Failed");
            } else {
                echo "Successfully";
                exit;
            }
        } catch (Exception $e) {
            echo 'Error';
            exit;
        }
    }

    public function delete_punishment_ajax()
    {
        try {
            if (empty($_POST)) {
                throw new Exception("No data posted");
            }

            $date = $this->input->post('date');
            $sql = $this->input->post('sql');
            $emp_id = explode(',', trim($sql));

            if (count($emp_id) > 1) {
                throw new Exception("Required to one employee Id at a time");
            }

            $this->db->trans_start();

            $data = array(
                'updated_at' => date('Y-m-d H:i:s'),
                'status' => 2,
                'updated_by' => $this->session->userdata('user_id')['user_id']
            );
            $this->db->where('emp_id', $sql)->where('date', $date)->where('status', 1)->update('xin_attendance_time_punish', $data);

            // attendance process
            $this->Attendance_model->attn_process($date, $emp_id);
            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                throw new Exception("Failed");
            } else {
                echo "Successfully";
                exit;
            }
        } catch (Exception $e) {
            echo 'Error';
            exit;
        }
    }

    public function manual_punishment_ajax()
    {
        try {
            if (empty($_POST)) {
                throw new Exception("No data posted");
            }

            $modify_attn_type = $this->input->post('modify_attn_type');
            $modify_in_time = $this->input->post('modify_in_time');
            $modify_out_time = $this->input->post('modify_out_time');
            $reason_punish = $this->input->post('reason_punish');
            $date = $this->input->post('date');
            $sql = $this->input->post('sql');
            $emp_id = explode(',', trim($sql));

            if (count($emp_id) > 1) {
                throw new Exception("Required to one employee Id at a time");
            }

            $this->db->trans_start();

            // delete old data attendance machine log
            $in_time = date('Y-m-d 00:00:00', strtotime($date));
            $out_time = date('Y-m-d 23:59:59', strtotime($date));
            $proxi_id = $this->db->where('emp_id', $sql)->get('xin_proxi')->row()->proxi_id;
            if (is_null($proxi_id)) {
                throw new Exception("Proxi Id not found for this employee");
            }
            $this->db->where('proxi_id', $proxi_id)->where('date_time BETWEEN "' . $in_time . '" and "' . $out_time . '"')->delete('xin_att_machine');
            // delete old data

            // insert new data attendance machine log
            if ($modify_attn_type == 'HalfDay') {
                // IN TIME
                $in_datetime = $date . ' ' . date('H:i:s', strtotime($modify_in_time));
                $this->db->where('proxi_id', $proxi_id);
                $this->db->where('date_time', $in_datetime);
                $check_in = $this->db->get('xin_att_machine')->num_rows();
                if ($check_in == 0) {
                    $attn_machine = array(
                        'proxi_id' => $proxi_id,
                        'date_time' => $in_datetime,
                        'device_id' => 0,
                        'remarks' => 'modify and half day'
                    );
                    $this->db->insert('xin_att_machine', $attn_machine);
                }

                // OUT TIME
                $out_datetime = $date . ' ' . date('H:i:s', strtotime($modify_out_time));
                $this->db->where('proxi_id', $proxi_id);
                $this->db->where('date_time', $out_datetime);
                $check_out = $this->db->get('xin_att_machine')->num_rows();
                if ($check_out == 0) {
                    $attn_machine = array(
                        'proxi_id' => $proxi_id,
                        'date_time' => $out_datetime,
                        'device_id' => 0,
                        'remarks' => 'modify and half day'
                    );
                    $this->db->insert('xin_att_machine', $attn_machine);
                }
            }
            // insert new data

            $data = array(
                'emp_id' => $sql,
                'modify_attn_type' => $modify_attn_type,
                'date' => $date,
                'modify_in_time'   => date('H:i:s', strtotime($modify_in_time)),
                'modify_out_time'  => date('H:i:s', strtotime($modify_out_time)),
                'reason' => $reason_punish,
                'created_at' => date('Y-m-d'),
                'updated_at' => date('Y-m-d H:i:s'),
                'status' => 1,
                'updated_by' => $this->session->userdata('user_id')['user_id']
            );
            $ck = $this->db->where('emp_id', $sql)->where('date', $date)->where('status', 1)->get('xin_attendance_time_punish')->row();
            if (empty($ck)) {
                $this->db->insert('xin_attendance_time_punish', $data);
            } else {
                $this->db->where('emp_id', $sql)->where('date', $date)->where('status', 1)->update('xin_attendance_time_punish', $data);
            }

            // attendance process
            $this->Attendance_model->attn_process($date, $emp_id);
            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                throw new Exception("Failed");
            } else {
                echo "Successfully";
                exit;
            }
        } catch (Exception $e) {
            echo 'Error';
            exit;
        }
    }

    public function present_to_absent()
    {
        try {
            if (empty($_POST)) {
                throw new Exception("No data posted");
            }

            $date = trim((string)$this->input->post('date'));
            $sql = trim((string)$this->input->post('sql'));
            $emp_id = array_values(array_filter(array_map('trim', explode(',', $sql))));

            if (empty($date) || strtotime($date) === false) {
                throw new Exception("Date is required");
            }

            if (empty($emp_id)) {
                throw new Exception("Please select employee Id");
            }

            if (count($emp_id) > 1) {
                throw new Exception("Required to one employee Id at a time");
            }

            $target_emp_id = $emp_id[0];

            $this->db->trans_start();

            $this->db->where("employee_id", $target_emp_id);
            $this->db->where("attendance_date", date("Y-m-d", strtotime($date)));
            $this->db->delete('xin_attendance_time');


            $in_time = date('Y-m-d 00:00:00', strtotime($date));
            $out_time = date('Y-m-d 23:59:59', strtotime($date));
            $proxi_row = $this->db->where('emp_id', $target_emp_id)->get('xin_proxi')->row();
            $proxi_id = $proxi_row ? trim((string)$proxi_row->proxi_id) : null;

            if ($proxi_id === null || $proxi_id === '') {
                throw new Exception("Proxi Id not found for this employee");
            }

            $this->db->where('proxi_id', $proxi_id)->where('date_time BETWEEN "' . $in_time . '" and "' . $out_time . '"')->delete('xin_att_machine');

            // attendance process
            $this->Attendance_model->attn_process($date, $emp_id);
            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                throw new Exception("Failed");
            } else {
                echo "Successfully";
                exit;
            }
        } catch (Exception $e) {
            echo $e->getMessage();
            exit;
        }
    }

    public function hold_salary()
    {
        $this->load->view('admin/attendance/hold_salary');
    }

    public function hold_active_salary()
    {
        try {
            if (empty($_POST)) {
                throw new Exception("No data posted");
            }

            $active_hold = $this->input->post('active_hold');
            $salary_month = date("Y-m", strtotime($this->input->post('salary_month')));
            $sql = $this->input->post('sql');
            $emp_id = array_filter(array_map('trim', explode(',', $sql)));
            if (count($emp_id) != 1) {
                throw new Exception("Please select only one employee at a time.");
            }
            $emp_id = $emp_id[0];

            $this->db->trans_start();
            $this->db->where("employee_id", $emp_id)->where("salary_month", $salary_month);
            $this->db->update('xin_salary_payslips', array('salary_type' => $active_hold));

            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                throw new Exception("Failed");
            } else {
                echo "Successfully";
                exit;
            }
        } catch (Exception $e) {
            echo 'Error';
            exit;
        }
    }

    public function manual_attendance()
    {
        if (!empty($_POST)) {
            $date = trim((string)$this->input->post('date'));
            $in_time = trim((string)$this->input->post('in_time'));
            $out_time = trim((string)$this->input->post('out_time'));
            $reason = $this->input->post('reason');
            $location = $this->input->post('location');
            $project_name = $this->input->post('project_name');
            $contact_person = $this->input->post('contact_person');
            $status = $this->input->post('status');
            $sql = trim((string)$this->input->post('sql'));

            $emp_id = array_values(array_filter(array_map('trim', explode(',', $sql))));

            if (empty($emp_id)) {
                echo "Please select employee Id";
                exit;
            }

            if (count($emp_id) > 1) {
                echo "Required to Punch Id of one employee at a time";
                exit;
            }

            if (empty($date) || strtotime($date) === false) {
                echo "Date is required";
                exit;
            }

            if ($in_time === '' && $out_time === '') {
                echo "Please enter In Time or Out Time";
                exit;
            }

            $prev_4days = date('Y-m-d', strtotime('-3 days', strtotime(date('Y-m-d'))));
            $session = $this->session->userdata('username');
            $role_id = isset($session['role_id']) ? (int)$session['role_id'] : 0;
            if ($role_id !== 1 && strtotime($date) < strtotime($prev_4days)) {
                echo "Date is not allowed before 4 days";
                exit;
            }

            $in_time = $in_time !== '' ? date('Y-m-d H:i:s', strtotime($date . ' ' . $in_time)) : '';
            $out_time = $out_time !== '' ? date('Y-m-d H:i:s', strtotime($date . ' ' . $out_time)) : '';

            $this->db->trans_start();

            // dd($in_time .' = '. $out_time);
            foreach ($emp_id as $key => $row) {
                $proxi_row = $this->db->where('emp_id', $row)->get('xin_proxi')->row();
                $proxi_id = $proxi_row ? trim((string)$proxi_row->proxi_id) : null;
                $name = $this->db->where('user_id', $row)->get('xin_employees')->row();
                $emp_name = $name ? trim($name->first_name . ' ' . $name->last_name) : $row;
                if ($proxi_id === null || $proxi_id === '') {
                    echo "Required to Punch Id of $emp_name";
                    exit;
                }

                if ($role_id !== 1) {
                    if ($name && !empty($name->is_management) && $name->is_management == 1) {
                        echo "You don't have permission to add punch for this employee $emp_name on this time";
                        exit;
                    }
                }

                // insert in time
                if ($in_time != '') {
                    $this->db->where("proxi_id", $proxi_id);
                    $this->db->where("date_time", $in_time);
                    $query1 = $this->db->get("xin_att_machine");
                    $num_rows1 = $query1->num_rows();

                    if($num_rows1 == 0) {
                        $data = array(
                                'proxi_id' 	=> $proxi_id,
                                'date_time'	=> $in_time,
                                'device_id' => 0,
                            );
                        $this->db->insert("xin_att_machine", $data);
                    }
                }

                // insert out time
                if ($out_time != '') {
                    $this->db->where("proxi_id", $proxi_id);
                    $this->db->where("date_time", $out_time);
                    $query1 = $this->db->get("xin_att_machine");
                    $num_rows1 = $query1->num_rows();

                    if($num_rows1 == 0) {
                        $data = array(
                                'proxi_id' 	=> $proxi_id,
                                'date_time'	=> $out_time,
                                'device_id' => 0,
                            );
                        $this->db->insert("xin_att_machine", $data);
                    }
                }

                // movement register insert
                if ($status != '' && $status == 1) {
                    $this->db->where("employee_id", $row)->where("date", $date)->where("astatus", 1);
                    $query = $this->db->get("xin_employee_move_register");
                    $num_rows = $query->num_rows();

                    if($num_rows == 0) {
                        $comData = array(
                            'employee_id' => $row,
                            'date' 		  => $date,
                            'out_time'    => $out_time,
                            'in_time'     => $in_time,
                            'astatus' 	  => 1,
                            'reason'	  => $reason,
                            'place_adress'	  => $location,
                            'project_name'	  => $project_name,
                            'contact_person'	  => $contact_person,
                        );
                        $this->db->insert("xin_employee_move_register", $comData);

                    } else {
                        $comData = array();
                        if ($out_time != '' && $in_time != '' && $reason != '') {
                            $comData = array(
                                'out_time'    => $out_time,
                                'in_time'     => $in_time,
                                'reason'	  => $reason,
                                'place_adress'	  => $location,
                            );
                        } elseif ($in_time != '' && $out_time != '') {
                            $comData = array(
                                'out_time'    => $out_time,
                                'in_time'     => $in_time,
                            );
                        } elseif ($in_time != '' && $reason != '') {
                            $comData = array(
                                'in_time'     => $in_time,
                                'reason'	  => $reason,
                                'place_adress'	  => $location,
                            );
                        } elseif ($out_time != '' && $reason != '') {
                            $comData = array(
                                'out_time'    => $out_time,
                                'reason'	  => $reason,
                                'place_adress'	  => $location,
                            );
                        } elseif ($in_time != '') {
                            $comData = array(
                                'in_time'     => $in_time,
                            );
                        } elseif ($out_time != '') {
                            $comData = array(
                                'out_time'    => $out_time,
                            );
                        }
                        if (!empty($comData)) {
                            $this->db->where('id', $query->row()->id)->update('xin_employee_move_register', $comData);
                        }
                    }
                }
            }
            // attendance process
            $this->Attendance_model->attn_process($date, $emp_id, 1);

            if (!empty($reason)) {
                $formatted_date = date('Y-m-d', strtotime($date));
                foreach ($emp_id as $emp) {
                    $this->db->where('employee_id', $emp)->where('attendance_date', $formatted_date)->update('xin_attendance_time', array('comment' => $reason));
                }
            }
            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                echo "failed";
                exit;
            } else {
                echo "Successfully";
                exit;
            }
        }
    }

    public function manually()
    {
        $this->load->view('admin/attendance/manually');
    }

    public function confirm_attendance_modal()
	{
        $status = $this->input->post('status');
        $process_date = date("Y-m-d", strtotime($this->input->post('process_date')));
        $this->db->select('
            b.user_id, b.first_name, b.last_name, a.attendance_date, a.clock_in, a.clock_out, a.status, a.comment
        ', false);
        $this->db->from('xin_attendance_time AS a');
        $this->db->join('xin_employees AS b', 'b.user_id = a.employee_id', 'left');
        $this->db->where('user_role_id', 3);

        if($status == 'HalfDay') {
            $this->db->where('a.status', $status);
            $this->db->where('a.attendance_status', $status);
        }else if($status == 'Late') {
            $this->db->where('a.late_status', 1);
        } else {
            $this->db->where('a.status', $status);
        }

        $data = $this->db->where('a.attendance_date', $process_date)->get()->result();
		echo json_encode($data);
	}

    public function confirm_attn()
    {
        $process_date = date("Y-m-d", strtotime($this->input->post('process_date')));
        $this->db->select('
            COUNT(a.employee_id) as total_employee,
            SUM(CASE WHEN a.status = "Present" THEN 1 ELSE 0 END) as total_present,
            SUM(CASE WHEN a.status = "Absent" THEN 1 ELSE 0 END) as total_absent,
            SUM(CASE WHEN a.status = "Leave" THEN 1 ELSE 0 END) as total_leave,
            SUM(CASE WHEN a.status = "Holiday" THEN 1 ELSE 0 END) as holiday,
            SUM(CASE WHEN a.status = "Off Day" THEN 1 ELSE 0 END) as offday,
            SUM(CASE WHEN a.late_status = 1 THEN 1 ELSE 0 END) as total_late
        ', false);
        $this->db->join('xin_employees AS b', 'b.user_id = a.employee_id', 'left');
        $this->db->where('user_role_id', 3);
        // ->where('a.status !=', "Off Day")->where('a.status !=', "Holiday");
        $row = $this->db->where('a.attendance_date', $process_date)->get('xin_attendance_time AS a')->row();
        // dd($row);
        $this->load->view('admin/attendance/confirm_attn', compact('row', 'process_date'));
    }

    public function confirm_attn_submit()
    {
        $process_date = $this->input->post('process_date');
        $remarks = $this->input->post('remarks');
        $confirm_date_value = $this->input->post('confirm_date_value');

        $data = array(
            'attn_date' => $process_date,
            'attn_data' => json_encode($confirm_date_value),
            'remarks' => $remarks,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('user_id')['user_id']
        );
        $ck = $this->db->where('attn_date', $process_date)->get('xin_attendance_time_confirm')->row();
        if (empty($ck)) {
            $this->db->insert('xin_attendance_time_confirm', $data);
        } else {
            $this->db->where('attn_date', $process_date)->update('xin_attendance_time_confirm', $data);
        }
        echo "Successfully";
        exit;
    }

    public function manual_entry_list()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $f1_date = date("Y-m-d 00:00:00", strtotime($first_date));
        $f2_date = date("Y-m-d 23:59:59", strtotime($second_date));
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));

        $this->db->distinct()->select('emp.user_id, emp.first_name, emp.last_name, proxi.proxi_id');
        $this->db->from('xin_employees as emp');
        $this->db->join( 'xin_proxi as proxi', 'proxi.emp_id = emp.user_id', 'inner' );
        $this->db->join( 'xin_att_machine as mac', 'mac.proxi_id = proxi.proxi_id', 'inner' );
        $this->db->where_in('emp.user_id', $emp_id)->where('mac.device_id', 0);
        $this->db->where('mac.date_time >=', $f1_date)->where('mac.date_time <=', $f2_date);
        $data["values"] = $this->db->get()->result();
        // dd($data);
        $data['sql'] = $sql;
        $data['first_date'] = $f1_date;
        $data['second_date'] = $f2_date;
        echo $this->load->view("admin/attendance/manual_entry_list", $data, true);
    }

    // movement register > attendance
    public function move_register($id = null)
    {
        // dd($id);

        if($id != null) {
            $data = $this->db->where('id', $id)->get('xin_employee_move_register')->row();
            $emplyeedata = $this->db->where('user_id', $data->employee_id)->get('xin_employees')->row();
            $array=[$data,$emplyeedata];
            echo json_encode($array);
            exit;
        }

        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }

        $data['title'] = 'move leave'.' | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Movement leave';
        $data['path_url'] = 'attendance';

        if ($session['role_id'] != 3) {
            $data['results'] = $this->Attendance_model->get_movement_register();
        } else {
            $data['results'] = $this->Attendance_model->get_movement_register($session['user_id']);
        }


        $data['subview'] = $this->load->view("admin/attendance/move_register", $data, true);
        $this->load->view('admin/layout/layout_main', $data); //page load

    }



    public function create_move_register()
    {
        $session = $this->session->userdata('username');
        if (!empty($_POST)) {
            $out_time = $_POST['out_time'] ? $_POST['date'] .' '. $_POST['out_time'] : '';
            $in_time = $_POST['in_time'] ? $_POST['date'] .' '. $_POST['in_time'] : '';
            $selectedOption = $this->input->post('reason');
            $reason=$selectedOption;
            if ($selectedOption === 'other') {
                $reasondata = $this->input->post('otherInput');
                $data = array(
                    'title' => $reasondata
                );
                $this->db->insert('xin_employee_move_reason', $data);
                $insert_id = $this->db->insert_id();
                $reason=$insert_id;
            }
            $targetDate = new DateTime($out_time);
            // Get the current date and time
            $currentDate = new DateTime($in_time);
            // Calculate the time difference
            $timeDiff = $currentDate->diff($targetDate);
            $timeDifferenceFormatted=$timeDiff->format('%d day, %H:%i:%s');

            $comData = array(
                'employee_id' => $this->input->post('emp_id'),
                'date' 		  => $this->input->post('date'),
                'out_time'    => $out_time,
                'in_time'     => $in_time,
                'duration'     => $timeDifferenceFormatted,
                'request_amount' => 0,
                'payable_amount' => 0,
                'status' => 0,
                'osd_status' => 1,
                'location_status' => 1,
                'in_out' => 0,
                'place_adress' => '',
                'astatus'     => $session['role_id']==3 ? 1 : 2,
                'reason'	  => $reason,
                'updated_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            );

            if ($this->input->post('id') != null) {
                $comData = array(
                    'out_time'    => $out_time,
                    'in_time'     => $in_time,
                    'reason'	  => $reason,
                    'astatus'     => $session['role_id']==3 ? 1 : 2,
                );

                $this->db->where('id', $this->input->post('id'))->update('xin_employee_move_register', $comData);
                $move_id= $this->input->post('id');
            } else {
                $this->db->insert('xin_employee_move_register', $comData);
                $move_id = $this->db->insert_id();
            }

            $data = array(
                'move_id' => $move_id,
                'travel_with' =>'[]',
                'g_place' =>'[]',
                'g_transportation' =>'[]',
                'g_costing' =>'[]',
                'c_place' =>'[]',
                'c_transportation' =>'[]',
                'c_costing' =>'[]',
                'additional_cost' =>'0',
                'remark' =>'',
            );
            $this->db->insert("xin_employee_move_details", $data);

            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $response = ['status' => 'success', 'message' => "failed"];
                echo json_encode($response);
                // exit;
            } else {
                if ($this->input->post('id') != null) {
                    $response = ['status' => 'success', 'message' => "Successfully Update Done"];
                } else {
                    $response = ['status' => 'success', 'message' => "Successfully Insert Done"];
                }
                echo json_encode($response);
                // exit;
            }
        }
        redirect(base_url('admin/attendance/move_register'));
    }

    public function delete_move_register($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('xin_employee_move_register');
        redirect(base_url('admin/attendance/move_register'));
    }


    //copy value input to another input field

    public function copy_value()
    {
        $request_amount = $this->input->post('request_amount');
        echo $request_amount;
    }





    // report section here
    // status wise daily report
    public function daily_report()
    {
        $report_date = $this->input->post('attendance_date');
        $attendance_date = date("Y-m-d", strtotime($report_date));
        $status = $this->input->post('status');
        $late_status = $this->input->post('late_status');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['status']= $status;
        $data['late_status']= $late_status;
        if ($status == 'Present') {
            $status = array('Present', 'HalfDay');
        } else {
            $status = array($status);
        }
        $data["values"] = $this->Attendance_model->daily_report($attendance_date, $emp_id, $status, $late_status);
        $data["attendance_date"] = $attendance_date;

        if(is_string($data["values"])) {
            echo $data["values"];
        } else {
            // dd($data["values"]);
            $this->load->view('admin/attendance/daily_report', $data);
        }
    }

    public function daily_attn_summary()
    {
        $attendance_date = $this->input->post('process_date');
        $attendance_date = date("Y-m-d", strtotime($attendance_date));
        $type = $this->input->post('type');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));

        // dd($_POST);

        $data["values"] = $this->Attendance_model->daily_attn_summary($attendance_date, $emp_id);
        $data["date"] = $attendance_date;
        $data["sql"] = $sql;

        if($type == 1) {
            $this->load->view('admin/attendance/daily_attn_summary', $data);
        } else {
            $this->load->view('admin/attendance/daily_attn_summary_excel', $data);
        }
    }

    public function floor_movement()
    {
        $report_date = $this->input->post('attendance_date');
        $attendance_date = date("Y-m-d", strtotime($report_date));
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data["values"] = $this->Attendance_model->floor_movement($attendance_date, $emp_id);
        $data["attendance_date"] = $attendance_date;
        if(is_string($data["values"])) {
            echo $data["values"];
        } else {
            // dd($data["values"]);
            $this->load->view('admin/attendance/floor_movement', $data);
        }
    }

    public function latecomment()
    {
        $report_date = $this->input->post('attendance_date');
        $attendance_date = date("Y-m-d", strtotime($report_date));
        $status = $this->input->post('status');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['status']= $status;
        $data["values"] = $this->Attendance_model->latecomment($attendance_date, $emp_id);
        $data["attendance_date"] = $attendance_date;
        if(is_string($data["values"])) {
            echo json_encode(['error' => "Not Available"]);

        } else {
            echo json_encode($data);
            exit;
        }
    }
    public function add_latecomment()
    {
        $date = $this->input->post('date');
        $emp_id = $this->input->post('empi_id');
        $comment = $this->input->post('comment');
        foreach($emp_id as $key=>$user_id) {
            $data = array(
                'comment'       => $comment[$key],
            );

            $this->db->where('attendance_date', $date);
            $this->db->where('employee_id', $user_id);
            $this->db->update('xin_attendance_time', $data);
        }
        echo json_encode("Success");
        exit;
    }

    public function lunch_report()
    {
        $report_date = $this->input->post('attendance_date');
        $attendance_date = date("Y-m-d", strtotime($report_date));
        $status = $this->input->post('status');
        $late_status = $this->input->post('late_status');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['status']= $status;
        $data["values"] = $this->Attendance_model->lunch_report($attendance_date, $emp_id, $status, $late_status);
        $data["attendance_date"] = $attendance_date;

        if(is_string($data["values"])) {
            echo $data["values"];
        } else {
            $this->load->view('admin/attendance/lunch/lunch_in_out', $data);
        }
    }

    // Early Out Report
    public function early_out_report()
    {
        $report_date = $this->input->post('attendance_date');
        $attendance_date = date("Y-m-d", strtotime($report_date));
        $status = $this->input->post('status');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['status']= $status;
        $data["values"] = $this->Attendance_model->early_out_report($attendance_date, $emp_id, $status);
        $data["attendance_date"] = $attendance_date;

        if(is_string($data["values"])) {
            echo $data["values"];
        } else {
            $this->load->view('admin/attendance/early_out', $data);
        }

    }

    public function movement_report()
    {
        $report_date = $this->input->post('attendance_date');
        $attendance_date = date("Y-m-d", strtotime($report_date));
        $status = $this->input->post('status');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['status']= $status;
        $data["values"] = $this->Attendance_model->movement_report($attendance_date, $emp_id);
        $data["attendance_date"] = $attendance_date;

        if(is_string($data["values"])) {
            echo $data["values"];
        } else {
            $this->load->view('admin/attendance/movement_report', $data);
        }

    }

    // job_card > timesheet
    // Job Card Report
    public function job_card()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));

        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $data['company_info'] = $this->Xin_model->get_company_info(1);
        $data['all_employees'] = $this->Attendance_model->get_emp_info($emp_id);
        // dd($data);
        echo $this->load->view("admin/attendance/job_card", $data, true);

    }
    public function get_job_card_emp()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $session = $this->session->userdata('username');
        //  dd($session['user_id']);
        if(empty($session)) {
            echo 'Session not found';
        }
        $session = $this->session->userdata('username');
        $emp_id  = [$session[ 'user_id' ]];



        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $data['company_info'] = $this->Xin_model->get_company_info(1);
        $data['all_employees'] = $this->Attendance_model->get_emp_info($emp_id);
        // dd($data);
        echo $this->load->view("admin/attendance/job_card", $data, true);

    }
    public function extra_present()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');

        $sql = $this->input->post('sql');
        if (empty($sql)) {
            $emp_id = array();
        } else {
            $emp_id = explode(',', trim($sql));
        }

        $this->db->select('
        xin_employees.user_id as emp_id,
        xin_employees.employee_id,
        xin_employees.first_name,
        xin_employees.last_name,
        xin_employees.department_id,
        xin_employees.designation_id,
        xin_employees.date_of_joining,
        xin_departments.department_name,
        xin_designations.designation_name,
        xin_attendance_time.attendance_date,
        xin_attendance_time.clock_in,
        xin_attendance_time.clock_out,
        xin_attendance_time.attendance_status,
        xin_attendance_time.status,
        xin_attendance_time.late_status,
        xin_attendance_time.comment,
      ');

        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->from('xin_attendance_time');


        $this->db->where("xin_employees.is_active", 1);
        $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'" );
        if (!empty($emp_id)) {
            $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        }
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');

        $this->db->where_in("xin_attendance_time.attendance_status", 'Present');
        $this->db->where_in("xin_attendance_time.status", array('Off Day', 'Holiday'));


        $this->db->order_by('xin_attendance_time.employee_id', "ASC");


        $data["values"] = $this->db->get()->result();
        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $this->load->view('admin/attendance/extra_present', $data);

    }

    public function attn_confirm_report()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');

        $this->db->where("attn_date BETWEEN '$first_date' AND '$second_date'" );
        $data["values"] = $this->db->get("xin_attendance_time_confirm")->result();

        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $this->load->view('admin/attendance/attn_confirm_report', $data);
    }

    public function overall_performance()
    {

        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');

        $sql = $this->input->post('sql');
        if (empty($sql)) {
            $emp_id = array();
        } else {
            $emp_id = explode(',', trim($sql));
        }
        $data=[];
        foreach($emp_id as $key => $value){
          $get_total_present = $this->Attendance_model->get_total_present($value, $first_date, $second_date);
          $get_total_absent = $this->Attendance_model->get_total_absent($value, $first_date, $second_date);
          $get_total_late = $this->Attendance_model->get_total_late($value, $first_date, $second_date);
          $get_total_overtime = $this->Attendance_model->get_total_overtime($value, $first_date, $second_date);
          $get_total_leave = $this->Attendance_model->get_total_leave($value, $first_date, $second_date);


          $total_day = $get_total_present + $get_total_absent+$get_total_leave;
          $get_percent_present = ($total_day != 0) ? ($get_total_present / $total_day) * 100 : 0;
          $get_percent_absent = ($total_day != 0) ? ($get_total_absent / $total_day) * 100 : 0;
          $get_percent_overtime = ($total_day != 0) ? ($get_total_overtime / $total_day) * 100 : 0;
          $get_percent_late = ($total_day != 0) ? ($get_total_late / $total_day) * 100 : 0;
          $get_percent_leave = ($total_day != 0) ? ($get_total_leave / $total_day) * 100 : 0;

          $get_employee_info= $this->Xin_model->read_user_info($value);
          $data[$key] = [
            'first_name' => $get_employee_info[0]->first_name,
            'last_name' => $get_employee_info[0]->last_name,
            'total_present' => $get_total_present,
            'total_percent_present' => number_format($get_percent_present, 2),
            'total_absent' => $get_total_absent,
            'total_percent_absent' => number_format($get_percent_absent, 2),
            'total_late' => $get_total_late,
            'total_percent_late' => number_format($get_percent_late, 2),
            'total_overtime' => $get_total_overtime,
            'total_percent_overtime' => number_format($get_percent_overtime, 2),
            'total_leave' => $get_total_leave,
            'total_percent_leave' => number_format($get_percent_leave, 2),
            'total_day' => $total_day,
          ];
        }
        $d['data']=$data;
        $d['first_date'] = $first_date;
        $d['second_date'] = $second_date;
        echo $this->load->view("admin/attendance/overall_performance", $d, true);


    }
    public function overall_performance_yearly()
    {
        $last_date = $this->input->post('first_date');
        $f_date = date('Y-01-01',strtotime($last_date));
        $year=date('Y',strtotime($f_date));
        $last_month=date('m',strtotime($last_date));

        $sql = $this->input->post('sql');
        if (empty($sql)) {
            $emp_id = array();
        } else {
            $emp_id = explode(',', trim($sql));
        }
        $data=[];
        foreach($emp_id as $key => $value){
            $employee_data_month=[];

        for($i=1;$i<=$last_month;$i++){
            $first_date = date("Y-m-01", strtotime("{$year}-{$i}-01"));
            $second_date = date("Y-m-t", strtotime("{$year}-{$i}-01"));
            $get_total_present = $this->Attendance_model->get_total_present($value, $first_date, $second_date);
            $get_total_absent = $this->Attendance_model->get_total_absent($value, $first_date, $second_date);
            $get_total_late = $this->Attendance_model->get_total_late($value, $first_date, $second_date);
            $get_total_overtime = $this->Attendance_model->get_total_overtime($value, $first_date, $second_date);
            $get_total_leave = $this->Attendance_model->get_total_leave($value, $first_date, $second_date);
            $total_day = $get_total_present + $get_total_absent+$get_total_leave;
            $employee_data_month[$i] = [
                'month' => date('F', strtotime($first_date)),
                'total_day' => $total_day,
                'total_present' => $get_total_present,
                'total_absent' => $get_total_absent,
                'total_late' => $get_total_late,
                'total_overtime' => $get_total_overtime,
                'total_leave' => $get_total_leave,
            ];
        }
        $get_employee_info= $this->Xin_model->read_user_info($value);

            $data[$key] = [
                'emp_id' => $value,
                'first_name' => $get_employee_info[0]->first_name,
                'last_name' => $get_employee_info[0]->last_name,
                'employee_data_month' => $employee_data_month
            ];
        }
        $d['data']=$data;
        $d['year'] = $year;
        echo $this->load->view("admin/attendance/overall_performance_yearly", $d, true);
    }

    public function late_details()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $type = $this->input->post('type');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $data['late_id'] = $emp_id;
        $data['type'] = $type;
        echo $this->load->view("admin/attendance/late_details", $data, true);
    }

    public function latecountsummary()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));

        $this->db->select('
            xin_employees.user_id as emp_id,
            xin_employees.first_name,
            xin_employees.last_name,
            SUM(CASE WHEN xin_attendance_time.late_status = "1" THEN 1 ELSE 0 END) as total_late,
            SUM(xin_attendance_time.late_time) as total_late_time
        ', false);
        $this->db->from('xin_attendance_time');
        $this->db->join('xin_employees', 'xin_attendance_time.employee_id = xin_employees.user_id');
        $this->db->where_in('xin_attendance_time.employee_id', $emp_id);
        $this->db->where('xin_attendance_time.late_status', 1);
        $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'");
        $this->db->group_by('xin_attendance_time.employee_id');
        $this->db->having('total_late >=', 3);
        $data['late_details'] = $this->db->get()->result();

        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        echo $this->load->view('admin/attendance/latecountsummary', $data);
    }



    public function absent_details()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $data['company_info'] = $this->Xin_model->get_company_info(1);
        $data['all_employees'] = $this->Attendance_model->get_emp_info($emp_id);
        // dd($data);
        echo $this->load->view("admin/attendance/absent_details", $data, true);
    }
    public function nda_report()
    {
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $this->db->select('e.first_name, e.last_name, deg.designation_name, dep.department_name, e.nda_status, e.letter_status');
        $this->db->join('xin_departments as dep', 'e.department_id = dep.department_id');
        $this->db->join('xin_designations as deg', 'e.designation_id = deg.designation_id');
        $this->db->where_in('e.user_id', $emp_id);
        $data['emp_data'] = $this->db->get('xin_employees as e')->result();
        echo $this->load->view("admin/attendance/nda_report", $data, true);
    }
    public function overtime_details()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $minute = $this->input->post('minute');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $data['minute'] = $minute;
        $data['late_id'] = $emp_id;
        echo $this->load->view("admin/attendance/overtime_details", $data, true);
    }

    public function movment_status_report()
    {
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');

        $f1_date = date("Y-m-d", strtotime($first_date));
        $f2_date = date("Y-m-d", strtotime($second_date));
        $statusC = $this->input->post('statusC');

        $data["values"] = $this->Attendance_model->movment_status_report($f1_date, $f2_date, $statusC);

        $data['statusC']= $statusC;
        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        if(is_string($data["values"])) {
            echo $data["values"];
        } else {
            echo $this->load->view("admin/attendance/movment_status_report", $data, true);
        }




    }


    public function movment_status_report_excel()
    {

        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');

        $f1_date = date("Y-m-d", strtotime($first_date));
        $f2_date = date("Y-m-d", strtotime($second_date));
        $statusC = $this->input->post('statusC');


        //    $sql = $this->input->post('sql');
        //    $emp_id = explode(',', trim($sql));

        $data["values"] = $this->Attendance_model->movment_status_report($f1_date, $f2_date, $statusC);


        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $data['statusC']= $statusC;
        if(is_string($data["values"])) {
            echo $data["values"];
        } else {
            echo $this->load->view("admin/attendance/movment_status_report_excel", $data, true);
        }



    }


    public function monthly_report()
    {
        $first_date = $this->input->post('first_date');

        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['first_date'] = $first_date;
        $data['sql'] = $sql;
        $data['xin_employees'] =  $this->Attendance_model->get_employee($emp_id);
        echo $this->load->view("admin/timesheet/monthly_report", $data, true);



    }
    public function leave_report()
    {

        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $sql = $this->input->post('sql');
        $stutus = $this->input->post('stutus');
        $data['sql']= $sql ;
        $data['stutus']= $stutus;


        $emp_id = explode(',', trim($sql));
        $stutuss = explode(',', trim($stutus));
        $data['stutuss'] = $stutuss;
        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        $data['type'] = $this->input->post('type');
    	$salary_month = date("Y-m", strtotime($first_date));
        $data["salary_month"] = $salary_month;

        $data['xin_employees'] =  $this->Attendance_model->leaves($emp_id, $first_date, $second_date, $stutuss);
            if ($this->input->post('exl') == 1) {
                echo $this->load->view("admin/attendance/leave_report_xlx", $data, true);
            }else{
                echo $this->load->view("admin/attendance/leave_report", $data, true);
            }
    }
    public function monthly_report_excel()
    {
        $first_date = $this->input->post('first_date');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', trim($sql));
        $data['first_date'] = $first_date;
        $data['xin_employees'] =  $this->Attendance_model->get_employee($emp_id);
        echo $this->load->view("admin/timesheet/excel_monthly_report", $data, true);
    }



    // apply for ta / da
    public function apply_for_ta_da()
    {

        $data = $this->Attendance_model->apply_for_ta_da($_POST['form_id'], $_POST['request_amount'], $_POST['short_details']);
        echo json_encode($data);
    }

    public function view_ta_da($id, $st)
    {
        $data['alld']= $this->Attendance_model->view_ta_da($id);
        $data['st']= $st;
        $data['modelcontectview'] = $this->load->view("admin/attendance/modelcontectview", $data, true);
        echo $data['modelcontectview'] ;
    }



    public function update_ta_da()
    {
        $data = $this->Attendance_model->update_ta_da($_POST['form_id'], $_POST['payable_amount'], $_POST['status']);
        echo json_encode($data);
    }


    public function modify_for_ta_da($id)
    {
        $data = $this->Attendance_model->modify_for_ta_da($id);
        echo json_encode($data);
        exit;
    }

    public function get_employee_ajax_request()
    {
        $report_type  = $this->input->get('report_type'); // 1 = Regular Salary List, 2 = Hold Salary List
        $status       = $this->input->get('status');      // 1 = Active, 2 = Inactive (Left/Resign)
        $emp_type     = $this->input->get('emp_type');    // user_role_id
        $salary_month = date("Y-m-01", strtotime($this->input->get('salary_month')));

        if ($report_type == 1) {
            // Regular Salary List (যাদের Hold নেই এবং Inactive থেকে Active করা হয়েছে তারা অন্তর্ভুক্ত)
            $data["employees"] = $this->Attendance_model->get_employee_ajax_request($status, $salary_month, $emp_type);
        } else {
            // Hold Salary List
            $data["employees"] = $this->Attendance_model->get_hold_salary_list_ajax($report_type, $salary_month, $emp_type, $status);
        }

        echo json_encode($data);
    }

    public function changetada()
    {
        $status = $this->input->post('status');
        $payable_amount = $this->input->post('payable_amount');
        $moveid = $this->input->post('moveid');
        $return_comment=$this->input->post('return_comment');
        $data = array(
            'payable_amount' => $payable_amount,
            'status' => $status,
            'return_comment' => $return_comment,
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->db->where('id', $moveid);
        $this->db->update('xin_employee_move_register', $data);
        echo "Success";
    }
    // ========================================Employee view===========================================
    // attandancevied code here
    public function employee_attendance()
    {
        $session = $this->session->userdata('username');
        //  dd($session['user_id']);
        if(empty($session)) {
            redirect('admin/');
        }
        $session = $this->session->userdata('username');
        $userid  = $session[ 'user_id' ];
        $firstdate = $this->input->get('firstdate');
        $seconddate = $this->input->get('seconddate');

        $this->db->select("*");
        $this->db->where("employee_id", $userid);
        if ($firstdate!=null && $seconddate!=null) {
            $f1_date=date('Y-m-d', strtotime($firstdate));
            $f2_date=date('Y-m-d', strtotime($seconddate));
            $this->db->where("attendance_date BETWEEN '$f1_date' AND '$f2_date'");
            $this->db->order_by("attendance_date", "desc");
            $data['alldata']   = $this->db->get('xin_attendance_time')->result();
            $data['tablebody'] = $this->load->view("admin/attendance/employee_at_tbale_body", $data, true);
            echo $data['tablebody'] ;
        } else {

            $first_date = date('Y-m-d', strtotime('-3 months'));
            $this->db->where("attendance_date >= '$first_date'");
            $this->db->order_by("attendance_date", "desc");
            $data['alldata'] = $this->db->get('xin_attendance_time')->result();

            $data["todaylog"]    = $this->Attendance_model->gettodaylog(date("Y-m-d"), $session['user_id']);
            $data['shift']       = $this->db->where('office_shift_id', 1)->get('xin_office_shift')->row();

            $data['session']     = $session;
            $data['title'] 		 = 'Attendance | '.$this->Xin_model->site_title();
            $data['breadcrumbs'] = 'Attendance';
            $data['tablebody'] 	 = $this->load->view("admin/attendance/employee_at_tbale_body", $data, true);

            $data['subview'] 	 = $this->load->view("admin/attendance/employee_attandance", $data, true);
            $this->load->view('admin/layout/layout_main', $data);
        }
    }
    public function punch_request(){
        $punch_type=$this->input->post('punch_type');
        $p_date=$this->input->post('p_date');
        $p_time=$this->input->post('p_time');
        $session = $this->session->userdata('username');
        $user_id  = $session[ 'user_id' ];
        $proxi_id = $this->db->where('emp_id', $user_id)->get('xin_proxi')->row()->proxi_id;

        $sql = "CREATE TABLE IF NOT EXISTS `xin_employee_punch_request` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `employee_id` int(11) NOT NULL,
            `proxi_id` int(11) NOT NULL,
            `punch_type` varchar(255) NOT NULL,
            `p_date` date NOT NULL,
            `p_time` time NOT NULL,
            `status` tinyint(1) NOT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        $this->db->query($sql);

        $data = array(
            'employee_id' => $session['user_id'],
            'proxi_id' => $proxi_id,
            'punch_type' => $punch_type,
            'p_date' => $p_date,
            'p_time' => $p_time,
            'status' => 0,
        );
        $this->db->insert('xin_employee_punch_request', $data);
        echo 'Success';
    }


    public function punch_request_list(){
        $session = $this->session->userdata('username');
        $userid  = $session[ 'user_id' ];
        $this->db->select("attendance_request.*, xin_employees.first_name, xin_employees.last_name");
        $this->db->from('attendance_request');
        $this->db->join('xin_employees', 'xin_employees.user_id = attendance_request.emp_id');
        $this->db->where('proxi_id !=', 0);
        $this->db->order_by("attendance_request.id", "desc");
        $data['alldata'] = $this->db->get()->result();

        $data['breadcrumbs'] = 'Punch Request List';
        $data['title'] = 'Punch Request List | '.$this->Xin_model->site_title();

        $data['subview'] = $this->load->view("admin/attendance/punch_request_list", $data, TRUE);
        $this->load->view('admin/layout/layout_main', $data);
    }

    public function accept_request_copy(){
        $id = $this->input->post('id');
        $data = array(
            'status' => 1
        );
        $this->db->where('id', $id);
        $this->db->update('attendance_request', $data);

        $r_data = $this->db->where('id', $id)->get('attendance_request')->row();

        $this->db->where("proxi_id", $r_data->proxi_id);
        $this->db->where("date_time", $r_data->time);
        $query1 = $this->db->get("xin_att_machine");
        $num_rows1 = $query1->num_rows();
        if($num_rows1 == 0) {
            $data = array(
                'proxi_id' 	=>  $r_data->proxi_id,
                'date_time'	=> $r_data->time,
                'device_id' => 0,
                'remarks' => $r_data->remarks,
                'type' => 1
            );
            $this->db->insert("xin_att_machine", $data);
        }
        $this->Attendance_model->attn_process($date, $r_data->employee_id);
        echo 'Success';
    }

    public function accept_request()
    {
        $id = $this->input->post('id');
        // Start Transaction
        $this->db->trans_begin();
        try {

            // Update request status
            $this->db->where('id', $id)->update('attendance_request', [ 'status' => 1 ]);

            // Get request data
            $r_data = $this->db->where('id', $id)->get('attendance_request')->row();
            if (!$r_data) {
                throw new Exception('Request not found');
            }

            // Check existing attendance
            $exists = $this->db->where('proxi_id', $r_data->proxi_id)->where('date_time', $r_data->time)->count_all_results('xin_att_machine');

            // Insert attendance if not exists
            if ($exists == 0) {
                $insertData = [
                    'proxi_id'  => $r_data->proxi_id,
                    'date_time' => $r_data->time,
                    'device_id' => 0,
                    'remarks'   => $r_data->remarks,
                    'type'      => 1
                ];
                $this->db->insert('xin_att_machine', $insertData);
            }

            // Attendance process
            $date = date('Y-m-d', strtotime($r_data->time));
            $this->Attendance_model->attn_process( $date, $r_data->employee_id );

            // Commit
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed');
            }

            $this->db->trans_commit();
            echo 'Success';

        } catch (Exception $e) {
            // Rollback all queries
            $this->db->trans_rollback();
            echo $e->getMessage();
        }
    }

    public function reject_request(){
        $id = $this->input->post('id');
        $data = array(
            'status' => 2
        );
        $this->db->where('id', $id);
        $this->db->update('attendance_request', $data);
        echo 'Success';
    }





    public function employee_movement($type = null)
    {
        if ($type == null) {
            $data = $this->employee_movement_flor();
        } elseif ($type == 1) {
            $data = $this->employee_movement_outside_office();
        } else {
            $data = $this->employee_movement_outside_dhaka();
        }
        // dd($data['alldata']);
        $this->load->view('admin/layout/layout_main', $data);
    }


    public function employee_movement_flor()
    {
        $session = $this->session->userdata('username');
        $userid  = $session[ 'user_id' ];
        $firstdate = $this->input->post('firstdate');
        $seconddate = $this->input->post('seconddate');
        $this->db->select('floor_status');
        $this->db->where('user_id', $userid);
        $data['empinfo']=$this->db->get('xin_employees')->row();
        $this->db->select('user_id, first_name,last_name');
        $this->db->where('floor_status !=', $data['empinfo']->floor_status);
        $this->db->where_in('user_role_id', array(2,3,4,5))->where_in('status', array(1,4,5,6));
        $data['emp_floor']=$this->db->get('xin_employees')->result();
        $this->db->select("xin_employee_floor_move.*");
        $this->db->where("user_id", $userid);
        if ($firstdate!=null && $seconddate!=null) {
            $f1_date=date('Y-m-d', strtotime($firstdate));
            $f2_date=date('Y-m-d', strtotime($seconddate));
            $this->db->where("date BETWEEN '$f1_date' AND '$f2_date'");
            $this->db->order_by("date", "desc");
            $data['alldata']   = $this->db->get('xin_employee_floor_move')->result();
            $data['tablebody'] = $this->load->view("admin/attendance/employee_movement_flor_table", $data, true);
            echo $data['tablebody'] ;
        } else {
            $this->db->order_by("date", "desc");
            $data['alldata'] = $this->db->get('xin_employee_floor_move')->result();
            $data["todaylog"]    = $this->Attendance_model->today_floor_movement($session['user_id']);
            $data['session']     = $session;
            $data['title'] 		 = 'Floor Movements';
            $data['breadcrumbs'] = 'Floor Movements';
            $data['tablebody'] 	 = $this->load->view("admin/attendance/employee_movement_flor_table", $data, true);
            $data['subview'] 	 = $this->load->view("admin/attendance/employee_movement_flor", $data, true);
            return $data;
        }
    }
    public function employee_movement_outside_office()
    {
        $session = $this->session->userdata('username');
        $userid  = $session[ 'user_id' ];
        $location_status=1;
        $data['location_status'] = $location_status;
        $firstdate = $this->input->post('firstdate');
        $seconddate = $this->input->post('seconddate');
        // dd('qkjfgnmdfnjbfnzdjkb z');
        $this->db->select("em.*, mr.title as reason, pl.address as place");
        $this->db->join("xin_employee_move_reason as mr", 'em.reason = mr.id', 'left');
        $this->db->join("xin_employee_move_place as pl", 'em.place_adress = pl.place_id', 'left');
        $this->db->where("employee_id", $userid);
        $this->db->where("location_status", 1);
        if ($firstdate!=null && $seconddate!=null) {
            $f1_date=date('Y-m-d', strtotime($firstdate));
            $f2_date=date('Y-m-d', strtotime($seconddate));
            $this->db->where("date BETWEEN '$f1_date' AND '$f2_date'");
            $this->db->order_by("id", "desc");
            $data['alldata']   = $this->db->get('xin_employee_move_register as em')->result();
            $data['tablebody'] = $this->load->view("admin/attendance/employee_movement_outside_office_table", $data, true);
            echo $data['tablebody'] ;
            exit;
        } else {
            $this->db->order_by("id", "desc");
            $data['alldata'] = $this->db->get('xin_employee_move_register as em')->result();
            $data['session']     = $session;
            $data['title'] 		 = 'Outside Office Movements';
            $data['breadcrumbs'] = 'Outside Office Movements';
            $data['tablebody'] 	 = $this->load->view("admin/attendance/employee_movement_outside_office_table", $data, true);
            $data['subview'] 	 = $this->load->view("admin/attendance/employee_movement_outside_office", $data, true);
            return $data;
        }
    }
    public function employee_movement_outside_dhaka()
    {
        $session = $this->session->userdata('username');
        $userid  = $session[ 'user_id' ];
        $location_status=2;
        $data['location_status'] = $location_status;
        $firstdate = $this->input->post('firstdate');
        $seconddate = $this->input->post('seconddate');
        $this->db->select("em.*, mr.title as reason, pl.address as place");
        $this->db->join("xin_employee_move_reason as mr", 'em.reason = mr.id', 'left');
        $this->db->join("xin_employee_move_place as pl", 'em.place_adress = pl.place_id', 'left');
        $this->db->where("employee_id", $userid);
        $this->db->where("location_status", $location_status);
        if ($firstdate!=null && $seconddate!=null) {
            $f1_date=date('Y-m-d', strtotime($firstdate));
            $f2_date=date('Y-m-d', strtotime($seconddate));
            $this->db->where("date BETWEEN '$f1_date' AND '$f2_date'");
            $this->db->order_by("id", "desc");
            $data['alldata']   = $this->db->get('xin_employee_move_register as em')->result();
            $data['tablebody'] = $this->load->view("admin/attendance/employee_movement_outside_office_table", $data, true);
            echo $data['tablebody'] ;
        } else {
            $this->db->order_by("id", "desc");
            $data['alldata']   = $this->db->get('xin_employee_move_register as em')->result();
            $data['session']     = $session;
            $data['title'] 		 = 'Outside Office Movements';
            $data['breadcrumbs'] = 'Outside Office Movements';
            $data['tablebody'] 	 = $this->load->view("admin/attendance/employee_movement_outside_office_table", $data, true);
            $data['subview'] 	 = $this->load->view("admin/attendance/employee_movement_outside_office", $data, true);
            return $data;
        }
    }

    public function add_move_register()
    {
        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }
        $userid  = $session[ 'user_id' ];
        if($this->input->post('location_status')==2) {
            $osd_status=0;
        } else {
            $osd_status=1;
        }
        $selectedOption = $this->input->post('reason');
        $reason=$selectedOption;
        if ($selectedOption === 'other') {
            $reasondata = $this->input->post('otherInput');
            $data = array(
                'title' => $reasondata
            );
            $this->db->insert('xin_employee_move_reason', $data);
            $insert_id = $this->db->insert_id();
            $reason=$insert_id;
        }
        $data = array(
            'employee_id' => $userid,
            'date' => date('Y-m-d'),
            'out_time' => date('Y-m-d H:i:s'),
            'in_time' => date('Y-m-d H:i:s'),
            'duration' => '00:00:00',
            'request_amount' => 0,
            'payable_amount' => 0,
            'status' => 0,
            'astatus' => 1,
            'osd_status' => $osd_status,
            'reason' => $reason,
            'location_status' => $this->input->post('location_status'),
            'in_out' => 1,
            'place_adress' => $this->input->post('place_adress'),
            'updated_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s')
        );
        if($this->db->insert("xin_employee_move_register", $data)) {
            $this->session->set_flashdata('success', 'Check in Successfully');
        } else {
            $this->session->set_flashdata('error', 'Check in Unuccessfully');
        }
        redirect('admin/attendance/employee_movement/'.$this->input->post('location_status'));
    }
    public function checkout($s)
    {
        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }
        $userid  = $session[ 'user_id' ];
        $this->db->select("*");
        $this->db->where("employee_id", $userid);
        $this->db->where("location_status", $s);
        $this->db->order_by("id", "desc");
        $this->db->limit(1); // Limit the result to 1 row
        $alldata = $this->db->get('xin_employee_move_register')->row();
        $targetDate = new DateTime($alldata->out_time);
        // Get the current date and time
        $currentDate = new DateTime();
        // Calculate the time difference
        $timeDiff = $currentDate->diff($targetDate);
        $timeDifferenceFormatted=$timeDiff->format('%d day, %H:%i:%s');
        $data = array(
            'in_time' => date('Y-m-d H:i:s'),
            'duration' => $timeDifferenceFormatted,
            'in_out' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        );
        $this->db->where('id', $alldata->id);
        $this->db->update('xin_employee_move_register', $data);
        $this->session->set_flashdata('success', 'Check Out Successfully');
        redirect('admin/attendance/employee_movement/'.$s);
    }

    public function ta_da_form($id)
    {
        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }
        $userid  = $session[ 'user_id' ];
        $data['move_id'] 		 = $id;
        $this->db->select("*");
        $this->db->where("move_id", $id);
        $movedata  = $this->db->get('xin_employee_move_details')->result();
        if (count($movedata) != 0) {
            $data['movedata'] = $movedata[0];
        }
        $this->db->select("*");
        $this->db->where("id", $id);
        $move  = $this->db->get('xin_employee_move_register')->row();
        $data['move'] = $move;

        $data['title'] 		 = 'Outside Office Movements Form';
        $data['breadcrumbs'] = 'Outside Office Movements Form';
        $data['subview'] 	 = $this->load->view("admin/attendance/ta_da_form", $data, true);
        $this->load->view('admin/layout/layout_main', $data);
    }
    public function add_ta_da()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $userid = $session['user_id'];
        $this->load->library('upload');
        $move_id = $this->input->post('move_id');
        $gonig_way_place = json_encode($this->input->post('gonig_way_place'));
        $gonig_way_transport = json_encode($this->input->post('gonig_way_transport'));
        $gonig_way_costing = json_encode($this->input->post('gonig_way_costing'));
        $coming_way_place = json_encode($this->input->post('coming_way_place'));
        $coming_way_transport = json_encode($this->input->post('coming_way_transport'));
        $coming_way_costing = json_encode($this->input->post('coming_way_costing'));
        $additional_cost = $this->input->post('additional_cost');
        $remark = $this->input->post('remark');
        $total_cost=0;
        $goingcosrarray=$this->input->post('gonig_way_costing');
        $comingcostrarray=$this->input->post('coming_way_costing');
        foreach ($goingcosrarray as  $value) {
            $total_cost+=$value;
        };
        foreach ($comingcostrarray as  $v) {
            $total_cost+=$v;
        };
        $total_cost+=$additional_cost;
        $data1 = array(
            'request_amount' => $total_cost, // Add the file location to the data array
            'status' => 1
        );
        $this->db->where('id', $move_id);
        $this->db->update('xin_employee_move_register', $data1);
        // File Upload Configuration
        $config['upload_path'] = './uploads/move_file/'; // Modify this path as needed
        $config['allowed_types'] = 'gif|jpg|png|pdf'; // Add more allowed file types as needed
        $config['encrypt_name'] = true; // Generate a unique encrypted filename
        $config['max_size'] = 10048; // Set maximum file size in kilobytes (2MB in this case)
        $this->upload->initialize($config);
        if ($this->upload->do_upload('additional_invoice')) {
            // File uploaded successfully
            $fileData = $this->upload->data();
            $fileLocation = base_url('uploads/move_file/') . $fileData['file_name'];
            $data = array(
                'move_id' => $move_id,
                'g_place' => $gonig_way_place,
                'g_transportation' => $gonig_way_transport,
                'g_costing' => $gonig_way_costing,
                'c_place' => $coming_way_place,
                'c_transportation' => $coming_way_transport,
                'c_costing' => $coming_way_costing,
                'additional_cost' => $additional_cost,
                'remark' => $remark,
                'costing_invoice' => $fileLocation // Add the file location to the data array
            );
        } else {
            // File upload failed or no file was uploaded
            $data = array(
                'move_id' => $move_id,
                'g_place' => $gonig_way_place,
                'g_transportation' => $gonig_way_transport,
                'g_costing' => $gonig_way_costing,
                'c_place' => $coming_way_place,
                'c_transportation' => $coming_way_transport,
                'c_costing' => $coming_way_costing,
                'additional_cost' => $additional_cost,
                'remark' => $remark,
            );
        }
        // Update the database
        $this->db->select("*");
        $this->db->where("move_id", $move_id);
        $movedata  = $this->db->get('xin_employee_move_details')->result();
        if (count($movedata) != 0) {
            $this->db->where('move_id', $move_id);
            $this->db->update('xin_employee_move_details', $data);
        }
        $this->db->insert('xin_employee_move_details', $data);
        redirect('admin/attendance/employee_movement/1');
    }
    public function moveplace()
    {
        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }
        $userid  = $session[ 'user_id' ];
        $data['session']     = $session;
        $data['title'] 		 = 'Attendance | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Attendance';
        $data['employees'] = $this->Attendance_model->get_move_place();
        $data['subview'] 	 =  $this->load->view('admin/attendance/move_place', $data, true);
        $this->load->view('admin/layout/layout_main', $data);
    }
    public function get_moveplace_ajax()
    {
        // Assuming you have a model called 'Attendance_model'
        $this->load->model('Attendance_model');
        // Fetch employee data from the model (adjust the method name as per your model)
        $employees = $this->Attendance_model->get_move_place();
        // Prepare the response data
        $response = array('status' => 'success', 'employees' => $employees);
        // Return the response as JSON
        $this->output->set_content_type('application/json')->set_output(json_encode($response));
    }
    public function manage_moveplace($action = null)
    {
        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }
        $userid  = $session[ 'user_id' ];
        $data['session']     = $session;
        $data['title'] 		 = 'Attendance | '.$this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Attendance';
        if ($action === 'add') {
            $data = array(
                'address' => $this->input->post('address'),
                'place_discreption' => $this->input->post('place_discreption'),
                'place_status' => $this->input->post('place_status')
            );
            $this->Attendance_model->add_move_place($data);
            echo json_encode(['status' => 'success']);
        } elseif ($action === 'update') {
            $data = array(
                'address' => $this->input->post('address'),
                'place_discreption' => $this->input->post('place_discreption'),
                'place_status' => $this->input->post('place_status')
            );
            $place_id = $this->input->post('place_id');
            $this->Attendance_model->update_move_place($place_id, $data);
            echo json_encode(['status' => 'success']);
        } elseif ($action === 'delete') {
            $place_id = $this->input->post('place_id');
            $this->Attendance_model->delete_move_place($place_id);
            echo json_encode(['status' => 'success']);
        } else {
            // Handle invalid action or show the view for other actions
            $data['employees'] = $this->Attendance_model->get_move_place();
            $data['subview'] 	 =  $this->load->view('admin/attendance/move_place', $data);
            $this->load->view('admin/layout/layout_main', $data);
        }
    }
    public function extra_present_approval(){
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $sql = $this->input->post('sql');
        $emp_id = explode(',', $sql);
      $this->db->select("xin_attendance_time.*, xin_employees.first_name, xin_employees.last_name,");
      $this->db->from("xin_attendance_time");
      $this->db->join("xin_employees", "xin_employees.user_id = xin_attendance_time.employee_id");
      $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
      $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'");
      $this->db->where_in("xin_attendance_time.status", array('Off Day', 'Holiday'));
      $this->db->where("xin_attendance_time.attendance_status", "Present");
      $this->db->order_by("xin_attendance_time.employee_id");
      $query = $this->db->get()->result();
      echo  json_encode($query);
    }
    public function extra_present_approval_press(){
        $data = array(
            'extra_ap' => $this->input->post('data')
        );
        $time_attendance_id = $this->input->post('time_attendance_id');
        $this->db->where('time_attendance_id', $time_attendance_id);
        $this->db->update('xin_attendance_time', $data);
        echo 'success';
    }

    public function firebase_testing(){
        $firebase_server_key = 'AIzaSyAocs5RyWdSwsPYKMAThQfwOAbyuaYXeVU';
        // Replace with the device's registration token
        $token = 'device_token_here';
        // Notification details
        $title = 'Test Notification';
        $body = 'This is a test notification';
        // Prepare data
        $data = [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'data' => [
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                'id' => '1',
                'status' => 'done'
            ]
        ];

        // Set CURL request options
        $url = 'https://fcm.googleapis.com/fcm/send';
        $headers = [
            'Authorization: key=' . $firebase_server_key,
            'Content-Type: application/json'
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        // Send a request and get the response
        $result = curl_exec($ch);
        if ($result === false) {
            die('Curl failed: ' . curl_error($ch));
        }
        curl_close($ch);

        // Print the response
        echo $result;
    }
}
