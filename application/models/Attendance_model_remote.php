<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Attendance_model_remote extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function remote_attn_process($process_date, $emp_ids, $status = null){
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        $role_id = $this->session->userdata('user_id')['role_id'];

        // check future date process
        if (strtotime("+1 day", strtotime(date('Y-m-d'))) < strtotime($process_date)) {
            return json_encode([
                "status" => "error",
                "message" => 'Sorry! advanced process not allowed, Please first process '. date('Y-m-d')
            ]);
        }
        // end check future date process

        if (!empty($emp_ids)) {
            if (is_string($emp_ids)) {
                $emp_ids = explode('-', trim($emp_ids));
            }
            $emp_ids = array_values(array_unique(array_filter(array_map('trim', (array)$emp_ids))));
        }

        $employees = $this->get_employees($emp_ids, $status=null);
        // dd($employees);
        foreach ($employees as $key => $row) {
            // insert machine time for temporary use
            // $this->insert_attn_machine_time($row->user_id, $process_date);
            // db reconnect
            if($key % 10 == 0){
                $this->db->reconnect();
            }
            $joining_date = $row->date_of_joining;
            $emp_id      = $row->user_id;
            $shift_id = $row->shift_id;
            $in_time  = '';
            $out_time = '';
            $clock_in_out = 0;
            $late_status = 0;
            $late_time = 0;
            $production = 0;
            $ot = 0;
            $lunch_in = '';
            $lunch_out = '';
            $lunch_late_status = 0;
            $early_out_status = 0;
            $astatus = 'Absent';
            $status = 'Absent';
            $hr_status = 'Absent';
            $move_status = 0;
            $comment = '';

            //IF ANY CONDITION IS FALSE THEN ID WILL NOT GO TO THE CORE PROCESS
            if($joining_date > $process_date) {
                $attn_delete = $this->attn_delete_for_eligibility_failed($emp_id, $process_date);
                continue;
            }

            $proxi_id   = $emp_id;
            $shift_schedule  = $this->get_shift_schedule($emp_id, $process_date, $shift_id);
            $off_days = json_decode($shift_schedule->of_day);

            $in_start_time   = $shift_schedule->in_start;
            $in_end_time     = $shift_schedule->in_end;
            $in_start_time   = date("Y-m-d H:i:s", strtotime($process_date.' '.$in_start_time));
            $in_end_time     = date("Y-m-d H:i:s", strtotime($process_date.' '.$in_end_time));
            $actual_in_time  = date("Y-m-d H:i:s", strtotime($process_date.' '.$shift_schedule->in_time));

            $late_start_time = $shift_schedule->late_start;
            $late_start_time = date("Y-m-d H:i:s", strtotime($process_date.' '.$late_start_time));

            $out_start_time  = $shift_schedule->out_start;
            $out_end_time    = $shift_schedule->out_end;
            $out_start_time  = date("Y-m-d H:i:s", strtotime($process_date.' '.$out_start_time));
            $out_end_time    = date("Y-m-d H:i:s", strtotime($process_date.' '.$out_end_time));

            $ot_start_time   = $shift_schedule->out_time;
            $early_out_time  = date("Y-m-d H:i:s", strtotime($process_date.' '.$ot_start_time));

            // get in time
            $in_time   = $this->check_in_out_time($proxi_id, $in_start_time, $in_end_time, 'ASC');
            // get out time
            $out_time   = $this->check_in_out_time($proxi_id, $out_start_time, $out_end_time, 'DESC');

            // check leave
            $leave = $this->leave_chech($process_date, $emp_id);
            $off_day = $this->dayoff_check($process_date);
            $holiday_day = $this->holiday_check($process_date);

            if ($leave['leave'] == true) {
                $astatus = 'Leave';
                $status = 'Leave';
                $hr_status = 'Leave';
            } else if (($off_day == true)) {
                $astatus = 'Off Day';
                $status = 'Off Day';
                $hr_status = 'Off Day';
            } else if ($holiday_day == true) {
                $astatus = 'Holiday';
                $status = 'Holiday';
                $hr_status = 'Holiday';
            } else {
                if ($in_time == '' && $out_time == '') {
                    $astatus = 'Absent';
                    $status = 'Absent';
                    $hr_status = 'Absent';
                }elseif($in_time != '' && $out_time == '') {
                    $astatus = 'HalfDay';
                    $status = 'HalfDay';
                    $hr_status = 'Present';
                }elseif($in_time == '' && $out_time != '') {
                    $astatus = 'Absent';
                    $status = 'Absent';
                    $hr_status = 'Absent';
                }else{
                    $astatus = 'Absent';
                    $status = 'Present';
                    $hr_status = 'Present';
                }
            }

            // check late & calculation late minute
            if (strtotime($in_time) > strtotime($late_start_time)) {
                $late_status = 1;
                $late_time = round((strtotime($in_time) - strtotime($actual_in_time)) / 60);
            }

            // early out status
            if (strtotime($out_time) < strtotime($early_out_time) && strtotime($out_time) != null) {
                $early_out_status = 1;
            }

            if ($status == 'Leave') {
                $in_time = '';
                $out_time = '';
                $production = 0;
                $ot = 0;
                $lunch_in = '';
                $lunch_out = '';
                $late_status = 0;
                $lunch_late_status = 0;
                $early_out_status = 0;
            }

            $data = array(
                'clock_in'          => $in_time,
                'clock_out'         => $out_time,
                'production'        => $production,
                'ot'                => $ot,
                'late_time'         => $late_time,
                'lunch_in'          => $lunch_in ? $lunch_in : '',
                'lunch_out'         => $lunch_out ? $lunch_out : '',
                'move_status'       => $move_status,
                'attendance_status' => $astatus,
                'status'            => $status,
                'hr_status'         => $hr_status,
                'late_status'       => $late_status,
                'lunch_late_status' => $lunch_late_status,
                'early_out_status'  => $early_out_status,
                'today_lunchOff'    => empty($rrl) ? 0 : 1,
            );

            $query = $this->db->where('employee_id', $emp_id)->where('attendance_date', $process_date)->get('xin_attendance_time');
            if($query->num_rows() > 0) {
                if ($query->num_rows() > 1) {
                    $rows = $query->result();
                    $keep_id = $rows[0]->time_attendance_id;
                    $this->db->where('employee_id', $emp_id)
                             ->where('attendance_date', $process_date)
                             ->where('time_attendance_id !=', $keep_id)
                             ->delete('xin_attendance_time');
                }
                $this->db->where('attendance_date', $process_date);
                $this->db->where('employee_id', $emp_id);
                $this->db->update('xin_attendance_time', $data);
            } else {
                $data['employee_id']     = $emp_id;
                $data['comment']         = $comment;
                $data['attendance_date'] = $process_date;
                $data['schedule_id']     = $shift_schedule->id;
                $data['office_shift_id'] = $shift_id;
                $insert_sql = $this->db->insert_string('xin_attendance_time', $data);
                $update_fields = [];
                foreach ($data as $f_key => $f_val) {
                    if ($f_key != 'employee_id' && $f_key != 'attendance_date') {
                        $update_fields[] = "`$f_key` = VALUES(`$f_key`)";
                    }
                }
                $upsert_sql = $insert_sql . " ON DUPLICATE KEY UPDATE " . implode(', ', $update_fields);
                $this->db->query($upsert_sql);
            }
            // dd($data);
        }

        return json_encode([
            "status" => "success",
            "message" => "Successfully Process Done"
        ]);
    }

    public function check_in_out_time($emp_id, $start_time, $end_time, $order)
    {
        $date_time = '';
        $this->db->select("date_time");
        $this->db->where("date_time BETWEEN '$start_time' and '$end_time'");
        $this->db->where("emp_id", $emp_id);
        $this->db->order_by("date_time", $order);
        $this->db->limit("1");
        $query = $this->db->get('xin_att_machine');

        if($query->num_rows() > 0) {
            $date_time = $query->row()->date_time;
        }
        return $date_time;
    }

    public function dayoff_check($process_date)
    {
        $this->db->where("start_date <=", $process_date);
        $this->db->where("start_date >=", $process_date);
        $query = $this->db->get("xin_holioff_days");
        if($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function holiday_check($process_date)
    {
        $this->db->where("start_date <=", $process_date);
        $this->db->where("end_date >=", $process_date);
        $query = $this->db->get("xin_holidays");
        if($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function leave_chech($process_date, $emp_id)
    {
        // dd($process_date .' = '. $emp_id);
        $this->db->where("from_date <=", $process_date);
        $this->db->where("to_date >=", $process_date);
        $this->db->where("employee_id", $emp_id);
        $this->db->where("status", 2);
        $query = $this->db->get("xin_leave_applications");
         //dd($query->result());
        if($query->num_rows() > 0) {
            if ($query->row()->is_half_day == 1) {
                $leave = array(
                    'Hleave' => true,
                    'leave'  => true
                );
            } else {
                $leave = array(
                    'Hleave' => false,
                    'leave'  => true
                );
            }
        } else {
            $leave = array(
                'Hleave' => false,
                'leave'  => false
            );
        }
        return $leave;
    }

    public function get_employees($emp_ids, $status = null)
    {
        if(empty($emp_ids)){
            return array();
        };

        if (is_array($emp_ids)) {
            $emp_ids = array_values(array_unique(array_filter($emp_ids)));
        }

        $this->db->select('user_id, office_shift_id as shift_id, date_of_joining');
        $this->db->where('company_id', 1);
        $this->db->where_in('user_id', $emp_ids);
        $results = $this->db->get('xin_employees')->result();

        $unique = array();
        $seen = array();
        foreach ($results as $emp) {
            if (!isset($seen[$emp->user_id])) {
                $seen[$emp->user_id] = true;
                $unique[] = $emp;
            }
        }
        return $unique;
    }

    public function get_shift_schedule($emp_id, $process_date = null, $shift_id = null)
    {
        $this->db->select("schedule_id");
        $this->db->where("employee_id", $emp_id);
        $this->db->where("attendance_date", $process_date);
        $query = $this->db->get('xin_attendance_time');
        if($query->num_rows() > 0) {
            $schedule_id = $query->row()->schedule_id;
        } else {
            $row = $this->db->where('id', $shift_id)->get('emp_shift_manage')->row();
            $schedule_id = $row->schedule_id;
        }
        $row = $this->db->where('id', $schedule_id)->get('emp_shift_schedule')->row();
        $row->shift_id = $shift_id;
        return $row;
    }

    public function attn_delete_for_eligibility_failed($emp_id, $att_date)
    {
        $this->db->where('employee_id', $emp_id);
        $this->db->where('attendance_date', $att_date);
        $this->db->delete('xin_attendance_time');
        return true;
    }
    // end attendance process

    // start attendance data generate for remote employee
    public function time_leave_absent_late($process_date, $emp_ids)
    {
        // 1. Prevent duplicate generation
        $check = $this->db->where('date', $process_date)->get('xin_attendance_time_remote')->row();
        if (!empty($check)) {
            return json_encode([
                'status'  => 'error',
                'message' => 'Data already generated for this day'
            ]);
        }

        $total = count($emp_ids);
        $leaves  = round($total / 15);
        $absents = round(($total - $leaves) / 30);
        $lates   = round(($total - $leaves - $absents) / 12);

        // 2. Shuffle employees
        shuffle($emp_ids);
        $leaves_arr = array_slice($emp_ids, 0, $leaves);
        $absent_arr = array_slice($emp_ids, $leaves, $absents);
        $lates_arr  = array_slice($emp_ids, $leaves + $absents, $lates);

        // 3. Fast lookup (important)
        $leaves_arr = array_flip($leaves_arr);
        $absent_arr = array_flip($absent_arr);
        $lates_arr  = array_flip($lates_arr);

        // 4. Transaction start
        $this->db->trans_start();
        foreach ($emp_ids as $emp_id) {
            $data = $this->get_monthly_attendance_summary($emp_id, $process_date);
            // ===================== LEAVE (max 5/month) =====================
            if (isset($leaves_arr[$emp_id])) {
                if ($data->leave_count < 5) {
                    $ok = $this->insert_leave_this_month($emp_id, $process_date);
                    if (!$ok) throw new Exception("Leave insert failed for $emp_id");
                } else {
                    $ok = $this->insert_attn_machine_time($emp_id, $process_date);
                    if (!$ok) throw new Exception("Attendance insert failed for Employee ID: $emp_id");
                }
            }
            // ===================== ABSENT (max 3/month) =====================
            elseif (isset($absent_arr[$emp_id])) {
                if ($data->absent_count < 7) {
                    continue; // skip insert to keep absent count accurate
                } else {
                    $ok = $this->insert_attn_machine_time($emp_id, $process_date);
                    if (!$ok) throw new Exception( "Attendance absent insert failed for Employee ID: {$emp_id}" );
                }
            }
            // ===================== LATE (max 7/month) =====================
            elseif (isset($lates_arr[$emp_id])) {
                if ($data->late_count < 7) {
                    $ok = $this->insert_attn_machine_time($emp_id, $process_date, 1);
                    if (!$ok) throw new Exception( "Attendance late insert failed for Employee ID: {$emp_id}" );
                } else {
                    $ok = $this->insert_attn_machine_time($emp_id, $process_date);
                    if (!$ok) throw new Exception( "Attendance present insert failed for Employee ID: {$emp_id}" );
                }
            }
            // ===================== PRESENT =====================
            else {
                $ok = $this->insert_attn_machine_time($emp_id, $process_date);
                if (!$ok) throw new Exception("Present insert failed for $emp_id");
            }
        }

        // 5. Block duplicate generation for this date
        $this->db->insert('xin_attendance_time_remote', [
            'date'       => $process_date,
            'status'     => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        // 6. Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return json_encode([
                'status'  => 'error',
                'message' => 'Transaction failed, everything rolled back'
            ]);
        }

        return json_encode([
            'status'  => 'success',
            'message' => 'Attendance generated successfully'
        ]);
    }
    // end attendance data generate for remote employee

    // count attendance for the month
    public function get_monthly_attendance_summary($emp_id, $process_date)
    {
        $month_start = date('Y-m-01', strtotime($process_date));
        $month_end   = date('Y-m-t', strtotime($process_date));
        $this->db->select("
            SUM(CASE WHEN status = 'Leave' THEN 1 ELSE 0 END) as leave_count,
            SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_count,
            SUM(CASE WHEN late_status = 1 THEN 1 ELSE 0 END) as late_count,
            SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_count
        ", false);

        $this->db->from('xin_attendance_time')->where('employee_id', $emp_id);
        $this->db->where('attendance_date >=', $month_start)->where('attendance_date <=', $month_end);
        $row = $this->db->get()->row();
        return $row;
    }
    // end

    // INSERT LEAVE
    private function insert_leave_this_month($emp_id, $date)
    {
        $data = [
            'company_id' => 1,
            'employee_id' => $emp_id,
            'leave_type_id' => 1,
            'leave_type' => 'el',
            'qty' => 1,
            'applyed_from_date' => $date,
            'applyed_to_date' => $date,
            'from_date' => $date,
            'to_date' => $date,
            'applied_on' => date('Y-m-d H:i:s'),
            'reason' => 'This Leave is generated by Auto to keep attendance accurate',
            'status' => 2, // Approved
            'created_at' => date('Y-m-d H:i:s'),
            'current_year' => date('Y')
        ];
        return $this->db->insert('xin_leave_applications', $data);
    }

    // INSERT PRESENT / LATE TIME
    private function insert_attn_machine_time($emp_id, $date, $status = null)
    {
        $shift = $this->db->where('sh_type', 'General Shift')->get('emp_shift_schedule')->row();
        if (!$shift) {
            log_message('error', "Shift not found for emp_id: {$emp_id}");
            return false;
        }
        // ========================= IN TIME GENERATION =========================
        if ($status == 1) {
            $in_time = $this->random_time( $shift->late_start, $shift->in_end );
        } else {
            $in_start = date('H:i:s', strtotime($shift->in_time . ' -1 hour'));
            $in_end   = date('H:i:s', strtotime($shift->late_start . ' -1 second'));
            $in_time = $this->random_time($in_start, $in_end);
        }

        // ========================= OUT TIME GENERATION =========================
        $out_time = $this->random_time($shift->out_time, date('H:i:s', strtotime($shift->out_time . ' +2 hour')));

        $data_in = [
            'emp_id'    => $emp_id,
            'date_time' => $date .' '. $in_time,
            'device_id' => '0',
            'remarks' => 'this time generated by auto',
            'type' => '1',
        ];

        $data_out = [
            'emp_id'    => $emp_id,
            'date_time' => $date .' '. $out_time,
            'device_id' => '0',
            'remarks' => 'this time generated by auto',
            'type' => '1',
        ];

        // ========================= TRANSACTION =========================
        $this->db->trans_start();
        $this->db->insert('xin_att_machine', $data_in);
        $this->db->insert('xin_att_machine', $data_out);
        $this->db->trans_complete();

        if (!$this->db->trans_status()) {
            log_message(
                'error', "Attendance insert failed. Emp ID: {$emp_id}, Date: {$date}"
            );
            return false;
        }
        return true;
    }

    private function random_time($start, $end)
    {
        $start_ts = strtotime($start);
        $end_ts   = strtotime($end);
        $rand_ts = rand($start_ts, $end_ts);
        return date('H:i:s', $rand_ts);
    }

}
