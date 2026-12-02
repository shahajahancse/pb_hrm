<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Attendance_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        //$this->load->library('Zklibrary');
    }

    public function attn_process($process_date, $emp_ids, $status = null){
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        $role_id = $this->session->userdata('user_id')['role_id'];

        // check previous date process
        $processMonth = date('Y-m', strtotime($process_date));
        $currentMonth = date('Y-m');
        $previousMonth = date('Y-m', strtotime('-1 month'));
        $currentDay = date('d');

        // আগের মাসের আগে হলে কখনোই allow না
        if ($processMonth < $previousMonth) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Sorry! This month process is not allowed.'
            ]);
            exit;
        }   

        // Previous month শুধুমাত্র ১-১০ তারিখ পর্যন্ত allow
        if ($processMonth == $previousMonth && $currentDay > 10 && $status != true && $role_id != 1) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Previous month processing is allowed only until the 10th. Please use Final Process.'
            ]);
            exit;
        }
        // end check previous date process

        // check future date process
        if (strtotime("+1 day", strtotime(date('Y-m-d'))) <= strtotime($process_date)) {
            return json_encode([
                "status" => "success",
                "message" => 'Sorry! advanced process not allowed, Please first process '. date('Y-m-d')
            ]);
        }
        // end check future date process

        // check confirm attendance of 4 day before
        $confirm_date = date("Y-m-d", strtotime("-4 day", strtotime($process_date)));
        $confirm_check = $this->db->where('attn_date', $confirm_date)->get('xin_attendance_time_confirm')->row();
        if(empty($confirm_check) && $role_id != 1) {
            return json_encode([
                "status" => "success",
                "message" => 'Sorry! Please Confirm Attendance for '.date("Y-m-d", strtotime($confirm_date)).' first.'
            ]);
        }
        // end check confirm attendance of 4 day before

        // check attendance process of previous day
        $check_day = date("Y-m-d", strtotime("-1 day", strtotime($process_date)));
        $att_check = $this->db->where('attendance_date', $check_day)->get('xin_attendance_time');
        if($att_check->num_rows() < 1) {
            return json_encode([
                "status" => "success",
                "message" => 'Sorry! Please process '.date("Y-m-d", strtotime("-1 day", strtotime($process_date))).' first.'
            ]);
        }
        // end check attendance process of previous day

        // check salary final process
        $salary_final_date = date("Y-m-10", strtotime($process_date));
        $check_salary_month = date("Y-m-01", strtotime("-1 month", strtotime($process_date)));
        if ($check_salary_month == date("Y-m-01", strtotime($process_date))) {
            $check_salary_month = date("Y-m-01", strtotime("-1 month", strtotime($check_salary_month)));
        }

        if ($check_salary_month > '2026-01-01') {
            $salary_check = $this->db->where('salary_month', $check_salary_month)->get('xin_salary_final_block')->row();
            if(empty($salary_check) && $process_date > $salary_final_date && $role_id != 1) {
                return json_encode([
                    "status" => "success",
                    "message" => 'Sorry! Please complete the final payroll process for '.date("M-Y", strtotime($check_salary_month)).' Then it will work.'
                ]);
            }
        }
        // end check salary final process

        if (!empty($emp_ids)) {
            if (is_string($emp_ids)) {
                $emp_ids = explode(',', trim($emp_ids));
            }
            $emp_ids = array_values(array_unique(array_filter(array_map('trim', (array)$emp_ids))));
        }

        $employees = $this->get_employees($emp_ids, $status=null);
        foreach ($employees as $key => $row) {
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

            //IF ANY CONDITION IS FALSE THEN ID WILL NOT GO TO THE CORE PROCESS
            if($joining_date > $process_date) {
                $attn_delete = $this->attn_delete_for_eligibility_failed($emp_id, $process_date);
                continue;
            }

            $proxi_id   = $this->get_proxi($emp_id);
            $shift_schedule  = $this->get_shift_schedule($emp_id, $process_date, $shift_id);

            $in_start_time   = $shift_schedule->in_start;
            $late_start_time = $shift_schedule->late_start;
            $out_start_time  = $shift_schedule->out_start;
            $out_end_time    = $shift_schedule->out_end;
            $lunch_time      = $shift_schedule->lunch_time;
            $lunch_minute    = $shift_schedule->lunch_minute;
            $ot_start_time   = $shift_schedule->out_time;
            $off_days = json_decode($shift_schedule->of_day);

            $start_time      = date("Y-m-d H:i:s", strtotime($process_date.' '.$in_start_time));
            $actual_in_time  = date("Y-m-d H:i:s", strtotime($process_date.' '.$shift_schedule->in_time));
            $end_time        = date("Y-m-d H:i:s", strtotime($process_date.' '.$out_end_time));
            $out_start_time  = date("Y-m-d H:i:s", strtotime($process_date.' '.$out_start_time));
            $late_start_time = date("Y-m-d H:i:s", strtotime($process_date.' '.$late_start_time));

            $lunch_time      = date("Y-m-d H:i:s", strtotime($process_date.' '.$lunch_time));
            $lunch_end       = date('Y-m-d H:i:s', strtotime($lunch_time. ' +'.$lunch_minute. ' minutes'));
            $lunch_late_time = date('Y-m-d H:i:s', strtotime($lunch_end. ' +5 minutes'));
            $early_out_time  = date("Y-m-d H:i:s", strtotime($process_date.' '.$ot_start_time));

            // get lunch in and out time and check lunch late status
            $half_evening = date('Y-m-d H:i:s', strtotime($early_out_time. ' -3 hours'));
            $lunch_out   = $this->check_in_out_time($proxi_id, $lunch_time, $lunch_end, 'ASC');
            if ($lunch_out) {
                $oott= date('Y-m-d H:i:s', strtotime($lunch_out. ' +1 minutes'));
            }else {
                $oott= date('Y-m-d H:i:s', strtotime($lunch_time. ' +1 minutes'));
            }
            $lunch_in    = $this->check_in_out_time($proxi_id, $oott, $half_evening, 'DESC');
            if (strtotime($lunch_in) > strtotime($lunch_late_time)) {
                $lunch_late_status = 1;
            }

            // get in time
            $attn_in    = $this->check_get_in_time($proxi_id, $start_time, $half_evening, 'ASC');
            $in_time = $attn_in->date_time;
            $move_status = 0;
            $comment = '';
            if ($attn_in->device_id == 0 && !empty($attn_in->remarks)) {
                $move_status = 1;
                $comment = $attn_in->remarks;
            }

            $movement_time = $this->check_movement_time($emp_id, $process_date, 'ASC');
            if ($movement_time->num_rows() > 0) {
                // lunch late check
                $move_in_time = $movement_time->row()->in_time;
                if ($move_in_time != '' && strtotime($move_in_time) > strtotime($process_date.' '.$lunch_time)) {
                    $lunch_late_status = 0;
                }
            }

            // get out time
            $out_time   = $this->check_in_out_time($proxi_id, $out_start_time, $end_time, 'DESC');
            $movement_time = $this->check_movement_time($emp_id, $process_date, 'DESC');
            if ($movement_time->num_rows() > 0) {
                // lunch late check
                $move_in_time = $movement_time->row()->in_time;
                if ($move_in_time != '' && strtotime($move_in_time) > strtotime($process_date.' '.$lunch_time)) {
                    $lunch_late_status = 0;
                }
            }

            // check leave
            $leave = $this->leave_chech($process_date, $emp_id);
            $off_day = $this->dayoff_check($process_date);
            $holiday_day = $this->holiday_check($process_date);
            $half_morning = date("Y-m-d H:i:s", strtotime($process_date.' '.'12:00:01'));

            if ($leave['leave'] == true && $leave['Hleave'] == true) {
                $astatus = 'Hleave';
                $status = 'Hleave';
                $hr_status = 'Hleave';

            } elseif ($leave['leave'] == true) {
                $astatus = 'Leave';
                $status = 'Leave';
                $hr_status = 'Leave';
            } else {
                $work_min = (!empty($in_time) && !empty($out_time)) ? round((strtotime($out_time) - strtotime($in_time)) / 60) : 0;
                $extra_p_day = date('Y-m-d H:i:s', strtotime($early_out_time. ' -1 hours'));
                if ($holiday_day == true) {
                    if (($in_time != '' && strtotime($in_time)<strtotime($out_start_time)) && ($out_time !='' && (strtotime($out_time)>strtotime($early_out_time) || strtotime($out_time)>=strtotime($extra_p_day) || $work_min >= 360))) {
                        $astatus = 'Present';
                        $status = 'Holiday';
                        $hr_status = 'Holiday';
                    } else {
                        $astatus = 'Holiday';
                        $status = 'Holiday';
                        $hr_status = 'Holiday';
                    }
                } else if (($off_day == true)) {
                    if (($in_time != '' && strtotime($in_time)<strtotime($out_start_time)) && ($out_time !='' && (strtotime($out_time)>=strtotime($early_out_time) || strtotime($out_time)>=strtotime($extra_p_day) || $work_min >= 360))) {
                        $astatus = 'Present';
                        $status = 'Off Day';
                        $hr_status = 'Off Day';
                    } else {
                        $astatus = 'Off Day';
                        $status = 'Off Day';
                        $hr_status = 'Off Day';
                    }
                }elseif($in_time != '' && $out_time != '' && $in_time == $out_time) {  //23-06-26 new
                    $astatus = 'Absent';
                    $status = 'Absent';
                    $hr_status = 'Present';
                }elseif ($in_time == '' && $out_time == '') {
                    $astatus = 'Absent';
                    $status = 'Absent';
                    $hr_status = 'Absent';
                }elseif($in_time != '' && $out_time == '') {
                    $astatus = 'Absent';
                    $status = 'Absent';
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

            // half day rules 29-07-2026, New Rule: Lunch or after lunch IN = HalfDay
            // Half day calculation here
            // off_day, holiday_day বা full leave এর মধ্যে যেকোনো একটি true হলে $is_off_day হবে true
            $is_off_day = ($off_day || $holiday_day);

            // যদি ছুটির দিন না হয় (false হয়), তবেই হাফ-ডে লজিক কাজ করবে
            if (!$is_off_day) {

                // ১. ইন-টাইম অনুযায়ী হাফ-ডে চেক (সকালে দেরিতে ঢুকলে)
                if (!empty($in_time) && strtotime($in_time) >= strtotime($half_morning)) {
                    $astatus = 'HalfDay';
                    $status  = (!empty($leave['Hleave'])) ? 'Hleave' : 'HalfDay';
                    $late_status = 0;
                }
                // ২. আউট-টাইম অনুযায়ী হাফ-ডে চেক (বিকেলে আগে বের হয়ে গেলে)
                elseif (!empty($out_time) && strtotime($out_time) <= strtotime($half_evening)) {
                    $astatus = 'HalfDay';
                    $status  = (!empty($leave['Hleave'])) ? 'Hleave' : 'HalfDay';
                    $late_status = 0;
                }
            }

            if ((!empty($in_time) && !empty($out_time)) && $in_time == $out_time) {
                $astatus = 'Absent';
            }
            // half day calculation end


            // get extra present of off day / holiday
            $extra_p_day = date('Y-m-d H:i:s', strtotime($early_out_time. ' -1 hours'));
            if (($off_day == true) || $holiday_day == true) {
                $work_min = (!empty($in_time) && !empty($out_time)) ? round((strtotime($out_time) - strtotime($in_time)) / 60) : 0;
                if (($in_time != '' && strtotime($in_time)<strtotime($out_start_time)) && ($out_time !='' && (strtotime($out_time)>=strtotime($extra_p_day) || $work_min >= 360))) {
                    $astatus = 'Present';
                    $status = ($holiday_day == true) ? 'Holiday' : 'Off Day';
                    $late_status= 0;
                    // hard code this line
                    if (in_array($emp_id, array(46, 82))) {
                        $astatus = ($holiday_day == true) ? 'Holiday' : 'Off Day';
                    }
                }
            }

            // get extra present of off day / holiday
            if ((($off_day == true) || ($holiday_day == true)) && ($in_time != '' && strtotime($in_time)<strtotime($out_start_time)) && ($out_time !='' && (strtotime($out_time)>=strtotime($early_out_time) || strtotime($out_time)>=strtotime($extra_p_day) || $work_min >= 360))) {
                $astatus = 'Present';
                $status = ($holiday_day == true) ? 'Holiday' : 'Off Day';
            }

            // check late & calculation late minute
            if (strtotime($in_time) > strtotime($late_start_time) && strtotime($in_time) < strtotime($half_morning)) {
                if($status == 'Holiday' || $status == 'Off Day') {
                    $late_status = 0;
                    $late_time = 0;
                } else {
                    $late_status = 1;
                    $late_time = round((strtotime($in_time) - strtotime($actual_in_time)) / 60);
                }
            }

            // total calculation production time & over time (ot)
            $total_production = 0;
            if ($out_time != null && $in_time != null) {
                // base minutes
                $production = round((strtotime($out_time) - strtotime($in_time)) / 60);
                $total_production = $production;
                $in_ts  = strtotime($in_time);
                $out_ts = strtotime($out_time);
                $lunch_ts = strtotime($lunch_time);
                // lunch deduction ONLY if actually lunch crossed
                if ($in_ts < $lunch_ts && $out_ts > $lunch_ts) {
                    $production -= 60;
                }
                // actual full-day reference time
                $actual_p_time = round((strtotime($early_out_time) - strtotime($actual_in_time)) / 60) - $lunch_minute;
                // OT only for full present
                if ($status == 'Present') {
                    if ($production > $actual_p_time) {
                        $ot = $production - $actual_p_time;
                    }
                }
            }
            // dd($status .' == '. $astatus .' == '. $hr_status);
            // 16-05-2026
            if ($status == 'Present' && $hr_status == 'Present' && $in_time != '' && $out_time != '') {
                if ($total_production > 120 && $total_production < 360){
                    $astatus = 'HalfDay';
                    $status  = 'HalfDay';
                    // 17-06-2026 logic change shahajahan is provided by Imdad vi
                    if (strtotime($out_time) > strtotime($early_out_time)) {
                        $late_status = 0;
                    }
                } elseif ($total_production < 120) {
                    $astatus = 'Absent';
                    $status  = 'Absent';
                }
            }
            // end production time & over time

            // early out status
            if (strtotime($out_time) < strtotime($early_out_time) && strtotime($out_time) != null) {
                if($status == 'Holiday' || $status == 'Off Day') {
                    $early_out_status = 0;
                } else {
                    $early_out_status = 1;
                }
            }

            // 14-09-2025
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

            $this->db->where('emp_id', $emp_id)->where('off_day', $process_date)->where('status', 1);
            $rrl = $this->db->get('lunch_today_off_request')->row();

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
            // dd($data);

            // punishment set 14-09-2025
            $punish = $this->db->where('emp_id', $emp_id)->where('date', $process_date)->where_in('status', array(1, 2))->get('xin_attendance_time_punish');

            if (!empty($punish->row())) {
                $pppns = $punish->row();
                $data['clock_in']     = $pppns->modify_attn_type == 'HalfDay' ? $pppns->modify_in_time : '';
                $data['clock_out']     = $pppns->modify_attn_type == 'HalfDay' ? $pppns->modify_out_time : '';
                $data['late_time']     = 0;
                $data['lunch_in']     = '';
                $data['lunch_out']     = '';
                $data['late_status']     = 0;
                $data['attendance_status'] = $pppns->modify_attn_type;
                $data['status']     = $pppns->modify_attn_type;
                $data['hr_status']     = $pppns->modify_attn_type;
                $data['comment']     = $pppns->reason;
            }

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

            // $query = $this->db->where('employee_id', $emp_id)->where('attendance_date', $process_date)->get('xin_attendance_time')->row();
            // dd($query);


            // checking before after absent of holiday or off day
            if (empty($off_days[1])) {
                $off_day = $off_days[0];
            } else {
                $off_day = $off_days[1];
            }
            if ($status == 'Absent') {
                $day_name = date('D', strtotime($check_day));
                // if ($day_name == $off_day) {
                // }
                $this->checking_absent_before_offday_holiday($emp_id, $check_day);
                // $check_day = date("Y-m-d", strtotime("+1 day", strtotime($process_date)));
                // $day_name = date('D', strtotime($check_day));
                // if (in_array($day_name, $off_days)) {
                //     $this->checking_absent_after_offday_holiday($emp_id, $check_day);
                // }
            } elseif ($status == 'Leave') {
                $day_name = date('D', strtotime($check_day));
                if ($day_name == $off_day) {
                    $this->checking_absent_before_offday_holiday($emp_id, $check_day);
                }
                // $check_day = date("Y-m-d", strtotime("+1 day", strtotime($process_date)));
                // $day_name = date('D', strtotime($check_day));
                // if (in_array($day_name, $off_days)) {
                //     $this->checking_absent_after_offday_holiday($emp_id, $check_day);
                // }
            } elseif ($astatus == 'HalfDay') {
                $day_name = date('D', strtotime($check_day));
                if ($day_name == $off_day) {
                    $this->checking_absent_before_offday_holiday($emp_id, $check_day);
                }
                // $check_day = date("Y-m-d", strtotime("+1 day", strtotime($process_date)));
                // $day_name = date('D', strtotime($check_day));
                // if (in_array($day_name, $off_days)) {
                //     $this->checking_absent_after_offday_holiday($emp_id, $check_day);
                // }
            } else {
                true;
            }
            $this->leave_cal_all($emp_id,$process_date);
        }
        return json_encode([
            "status" => "success",
            "message" => "Successfully Process Done"
        ]);
        // return 'Successfully Process Done';
    }

    // checking absent before in holiday or off day
    public function checking_absent_before_offday_holiday($emp_id, $check_day)
    {
        $get_day = $check_day;
        // check off day
        $prev_offday = $this->check_off_day_prev($get_day, 'xin_holioff_days');
        if ($prev_offday['date'] != $check_day) {
            $get_day = $prev_offday['date'];
        }
        // check holiday
        $prev_holiday = $this->check_holiday_prev($get_day, 'xin_holidays');
        if ($prev_holiday['date'] != $get_day) {
            $get_day = $prev_holiday['date'];
        }
        // again check off day
        $prev_offday = $this->check_off_day_prev($get_day, 'xin_holioff_days');
        if ($prev_offday['date'] != $check_day) {
            $get_day = $prev_offday['date'];
        }
        $q = $this->db->where('employee_id', $emp_id)->where('attendance_date', $get_day)->get('xin_attendance_time')->row();
        // dd($get_day .'==='. $check_day);
        $get_day = date('Y-m-d', strtotime('+1 days', strtotime($get_day)));
        if(!empty($q) &&  $q->status == 'Absent') {
            $leave_d = $this->check_leave_day_next($emp_id, $get_day, 'xin_attendance_time');
            if ($leave_d > $get_day) {
                return true;
            }
            $this->db->where('attendance_date >=', $leave_d)->where('attendance_date <=', $check_day)->where('employee_id', $emp_id);
            $this->db->update('xin_attendance_time', array('status' => 'Absent', 'attendance_status' => 'Absent'));
        } elseif (!empty($q) && $q->status == 'Leave' && $q->attendance_status == 'Leave') {
            $leave_d = $this->check_leave_day_next($emp_id, $get_day, 'xin_attendance_time');
            if ($leave_d > $get_day) {
                return true;
            }
            $this->db->where('attendance_date >=', $leave_d)->where('attendance_date <=', $check_day)->where('employee_id', $emp_id);
            $this->db->update('xin_attendance_time', array('status' => 'Absent', 'attendance_status' => 'Absent'));
        } elseif(!empty($q) && $q->attendance_status == 'HalfDay') {
            $leave_d = $this->check_leave_day_next($emp_id, $get_day, 'xin_attendance_time');
            if ($leave_d > $get_day) {
                return true;
            }
            $this->db->where('attendance_date >=', $leave_d)->where('attendance_date <=', $check_day)->where('employee_id', $emp_id);
            $this->db->update('xin_attendance_time', array('status' => 'Absent', 'attendance_status' => 'Absent'));
        }
        return true;
    }

    function check_off_day_prev($date, $table) {
        $check = $this->db->where('start_date', $date)->get($table)->row();
        if (!empty($check)) {
            $date = date('Y-m-d', strtotime('-1 days', strtotime($date)));
            return $this->check_off_day_prev($date, $table);
        }
        return array('date' => $date);
    }
    function check_holiday_prev($date, $table) {
        $check = $this->db->where('start_date <=', $date)->where('end_date >=', $date)->get($table)->row();
        if (!empty($check)) {
            $date = date('Y-m-d', strtotime('-1 days', strtotime($date)));
            return $this->check_holiday_prev($date, $table);
        }
        return array('date' => $date);
    }
    function check_leave_day_next($emp_id, $check_day, $table) {
        $check = $this->db->where('employee_id', $emp_id)->where('attendance_date', $check_day)->get($table)->row();
        if (!empty($check) && $check->status == 'Leave') {
            $check_day = date('Y-m-d', strtotime('+1 days', strtotime($check_day)));
            return $this->check_leave_day_next($emp_id, $check_day, $table);
        }
        return $check_day;
    }

    function check_leave_day_prev($emp_id, $check_day, $table) {
        $check = $this->db->where('employee_id', $emp_id)->where('attendance_date', $check_day)->get($table)->row();
        if (!empty($check) && $check->status == 'Leave') {
            $check_day = date('Y-m-d', strtotime('-1 days', strtotime($check_day)));
            return $this->check_leave_day_prev($emp_id, $check_day, $table);
        }
        // dd($check_day .'===='. $table);
        return $check_day;
    }

    // checking absent after in holiday or off day
    public function checking_absent_after_offday_holiday($emp_id, $check_day)
    {
        $get_day = $check_day;
        // check off day
        $prev_offday = $this->check_off_day_next($get_day, 'xin_holioff_days');
        if ($prev_offday['date'] != $check_day) {
            $get_day = $prev_offday['date'];
        }
        // check holiday
        $prev_holiday = $this->check_holiday_next($get_day, 'xin_holidays');
        if ($prev_holiday['date'] != $get_day) {
            $get_day = $prev_holiday['date'];
        }
        // again check off day
        $prev_offday = $this->check_off_day_next($get_day, 'xin_holioff_days');
        if ($prev_offday['date'] != $check_day) {
            $get_day = $prev_offday['date'];
        }

        $q = $this->db->where('employee_id', $emp_id)->where('attendance_date', $get_day)->get('xin_attendance_time')->row();
        $get_day = date('Y-m-d', strtotime('-1 days', strtotime($get_day)));

        if ($get_day >= date('Y-m-d')) {
            return true;
        }

        if(!empty($q) && $q->status == 'Absent') {
            $this->db->where('attendance_date >=', $check_day);
            $this->db->where('attendance_date <=', $get_day);
            $this->db->where('employee_id', $emp_id);
            $this->db->update('xin_attendance_time', array('status' => 'Absent', 'attendance_status' => 'Absent'));
        } elseif (!empty($q) && $q->status == 'Leave' && $q->attendance_status == 'Leave') {
            $leave_d = $this->check_leave_day_next($emp_id, $check_day, 'xin_attendance_time');
            if ($leave_d > $get_day) {
                return true;
            }
            $this->db->where('attendance_date >=', $leave_d);
            $this->db->where('attendance_date <=', $get_day);
            $this->db->where('employee_id', $emp_id);
            $this->db->update('xin_attendance_time', array('status' => 'Absent', 'attendance_status' => 'Absent'));
        } elseif(!empty($q) && $q->attendance_status == 'HalfDay') {
            $this->db->where('attendance_date >=', $check_day);
            $this->db->where('attendance_date <=', $get_day);
            $this->db->where('employee_id', $emp_id);
            $this->db->update('xin_attendance_time', array('status' => 'Absent', 'attendance_status' => 'Absent'));
        }
        return true;
    }
    function check_off_day_next($date, $table) {
        $check = $this->db->where('start_date', $date)->get($table)->row();
        if (!empty($check)) {
            $date = date('Y-m-d', strtotime('+1 days', strtotime($date)));
            return $this->check_off_day_next($date, $table);
        }
        return array('date' => $date);
    }
    function check_holiday_next($date, $table) {
        $check = $this->db->where('start_date <=', $date)->where('end_date >=', $date)->get($table)->row();
        if (!empty($check)) {
            $date = date('Y-m-d', strtotime('+1 days', strtotime($date)));
            return $this->check_holiday_next($date, $table);
        }
        return array('date' => $date);
    }


    // ===============================================================================
    //=========== check long day absent and holiday to final process start ===========
    // check long day holiday process start
    function check_long_day_holiday($fromDate, $toDate, $emp_id, $day) {
        $count = 0;
        $log_init_date = null;
        $log_end_date = null;
        $currentDate = $fromDate;

        $this->db->where('employee_id', $emp_id)->where('attendance_date >=', $fromDate)->where('status', 'Off Day');
        $res_week = $this->db->limit(1)->order_by('attendance_date', 'ASC')->get('xin_attendance_time')->row();
        $weekend_date = date('Y-m-d', strtotime('-1 days', strtotime($res_week->attendance_date)));
        $check_status = true;
        while (strtotime($currentDate) <= strtotime($weekend_date)) {
            $this->db->where('employee_id', $emp_id)->where('attendance_date', $currentDate);
            $log = $this->db->get('xin_attendance_time')->row();
            if ($log->status == 'Present' || $log->status == 'HalfDay') {
                $check_status = false;
                break;
            }
            $currentDate = date("Y-m-d", strtotime($currentDate . " +1 day"));
        }

        if ($check_status) {
            $this->find_next_weekend($emp_id, $res_week->attendance_date);
        }
        return true;
    }

    private function find_next_weekend($emp_id, $date)
    {
        $this->db->where('employee_id', $emp_id)->where('attendance_date', $date)->where('status', 'Off Day');
        $row = $this->db->get('xin_attendance_time')->row();
        if (empty($row)) {
            return true;
        }

        $from_data = array('status' => 'Absent', 'attendance_status' => 'Absent', 'hr_status' => 'Absent');
        $this->db->where('employee_id', $emp_id)->where('attendance_date', $date);
        $this->db->update('xin_attendance_time', $from_data);

        $date = date('Y-m-d', strtotime('+1 days', strtotime($date)));
        return $this->find_next_weekend($emp_id, $date);
    }
    // check long day holiday process end

    // check long day absent process start
    function check_long_day_absent($fromDate, $toDate, $emp_id, $day) {
        $end_date = date('Y-m-d', strtotime($fromDate . "-" . $day . " days"));
        $count = 0;
        $log_end_date = null;
        $log_start_date = null;
        while (strtotime($end_date) <= strtotime($toDate)) {
            $this->db->where('employee_id', $emp_id)->where('attendance_date', $toDate);
            $log = $this->db->get('xin_attendance_time')->row();

            if (!empty($log) && $log->status == 'Absent') {
                $count++;
                if ($count == 1) {
                    $log_end_date = $log->attendance_date;
                }
                if ($count >= $day) {
                    $log_start_date = $log->attendance_date;
                }
            } else {
                $count = 0;
                $log_end_date = null;
                $log_start_date = null;
            }
            $toDate = date("Y-m-d", strtotime($toDate . "-1 day"));
        }

        $stu = 0;
        if (!empty($log_end_date) && !empty($log_start_date)) {
            if ($log_start_date <= $fromDate) {
                $log_start_date = $fromDate;
                $stu = 1;
            }
            $this->update_attn_long_absent($emp_id, $log_start_date, $log_end_date, $stu);
        }
        return true;
    }

    function update_attn_long_absent($emp_id, $start_date, $end_date, $stu) {
        if ($stu == 1) {
            $log_date = date('Y-m-d', strtotime('-1 days', strtotime($start_date)));
            $s_date = $this->check_long_off_day_prev($emp_id, $log_date, 'xin_attendance_time');
            $start_date = date('Y-m-d', strtotime('+1 days', strtotime($s_date)));
        }
        $log_end = date('Y-m-d', strtotime('+1 days', strtotime($end_date)));
        $e_date =  $this->check_long_off_day_next($emp_id, $log_end, 'xin_attendance_time');
        $end_date = date('Y-m-d', strtotime('-1 days', strtotime($e_date)));

        $from_data = array('status' => 'Absent', 'attendance_status' => 'Absent', 'hr_status' => 'Absent');
        $this->db->where('attendance_date >=', $start_date)->where('attendance_date <=', $end_date);
        $this->db->where('employee_id', $emp_id)->update('xin_attendance_time', $from_data);
        return true;
    }

    function check_long_off_day_prev($emp_id, $date, $table) {
        $check = $this->db->where('attendance_date', $date)->where('employee_id', $emp_id)->get($table)->row();
        if (!empty($check) && $check->status == 'Holiday') {
            $date = date('Y-m-d', strtotime('-1 days', strtotime($date)));
            return $this->check_long_off_day_prev($emp_id, $date, $table);
        } elseif (!empty($check) && $check->status == 'Off Day') {
            $date = date('Y-m-d', strtotime('-1 days', strtotime($date)));
            return $this->check_long_off_day_prev($emp_id, $date, $table);
        }
        return $date;
    }

    function check_long_off_day_next($emp_id, $date, $table) {
        $check = $this->db->where('attendance_date', $date)->where('employee_id', $emp_id)->get($table)->row();
        if (!empty($check) && $check->status == 'Holiday') {
            $date = date('Y-m-d', strtotime('+1 days', strtotime($date)));
            return $this->check_long_off_day_next($emp_id, $date, $table);
        } elseif (!empty($check) && $check->status == 'Off Day') {
            $date = date('Y-m-d', strtotime('+1 days', strtotime($date)));
            return $this->check_long_off_day_next($emp_id, $date, $table);
        }
        return $date;
    }
    // check long day absent process end
    // ========== check long day absent and holiday to final process end ==============
    // ===============================================================================


    public function leave_process($leave_id) {
        $data= $this->db->where('leave_id', $leave_id)->get('xin_leave_applications')->row();
        $first_date = date('Y-m-d', strtotime($data->from_date));
        $last_date = date('Y-m-d', strtotime($data->to_date));
        $employee_id = $data->employee_id;
        $currentDate = $first_date;
        do {
            $this->attn_process($currentDate, [$employee_id], 1);
            $currentDate = date('Y-m-d', strtotime($currentDate . ' +1 day'));
        } while ($currentDate <= $last_date);
    }

    public function get_attn_data_from_machine($date){
        $devices = array(
            array("ip" => "192.168.30.14", "port" => 4370),
            array("ip" => "192.168.30.20", "port" => 4370)
        );
        $startTime = strtotime($date.' 00:00:00');
        $endTime = strtotime($date.' 23:59:59');
        $batchData = array(); // Array to store batch insert data
        // Prepare an array to store employee IDs associated with prox IDs
        foreach ($devices as $index => $device){
            $attendance = $this->retrieveAttendance($device["ip"], $device["port"], $startTime, $endTime);
            foreach ($attendance as $at) {
                $proxi_id = $at[1];
                $time = $at[3];
                $in_time = date('Y-m-d H:i:s', strtotime($time));
                $this->db->where("proxi_id", $proxi_id);
                $this->db->where("date_time", $in_time);
                $query1 = $this->db->get("xin_att_machine");
                $num_rows1 = $query1->num_rows();
                if($num_rows1 == 0) {
                    $batchData[] = array(
                        'proxi_id'  => $proxi_id,
                        'date_time' => $in_time,
                        'device_id' => $index,
                    );
                }
            }
        }
        if (!empty($batchData)) {
            $this->db->insert_batch("xin_att_machine", $batchData);
        }
    }
    function retrieveAttendance($ip, $port, $startTime, $endTime)
    {
        $zk = new ZKLibrary($ip, $port);
        $zk->connect();
        $zk->disableDevice();
        $attendance = $zk->getAttendance();
        $zk->enableDevice();
        $zk->disconnect();
        $filteredAttendance = array();
        foreach ($attendance as $at) {
            $dateTime = strtotime($at[3]);
            if ($dateTime >= $startTime && $dateTime <= $endTime) {
                $filteredAttendance[] = $at;
            }
        }
        return $filteredAttendance;
    }

    public function attn_delete_for_eligibility_failed($emp_id, $att_date)
    {
        $this->db->where('employee_id', $emp_id);
        $this->db->where('attendance_date', $att_date);
        $this->db->delete('xin_attendance_time');
        return true;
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

    public function check_in_out_time($proxi_id, $start_time, $end_time, $order)
    {
        $date_time = '';
        $this->db->select("date_time");
        $this->db->where("date_time BETWEEN '$start_time' and '$end_time'");
        $this->db->where("proxi_id", $proxi_id);
        $this->db->order_by("date_time", $order);
        $this->db->limit("1");
        $query = $this->db->get('xin_att_machine');

        if($query->num_rows() > 0) {
            $date_time = $query->row()->date_time;
        }
        return $date_time;
    }

    public function check_get_in_time($proxi_id, $start_time, $end_time, $order)
    {
        $date_time = (object) array(
            'date_time' => '',
            'device_id' => 1,
            'remarks' => ''
        );

        $this->db->select("date_time, device_id, remarks");
        $this->db->where("date_time BETWEEN '$start_time' and '$end_time'");
        $this->db->where("proxi_id", $proxi_id);
        $this->db->order_by("date_time", $order);
        $this->db->limit("1");
        $query = $this->db->get('xin_att_machine');

        if($query->num_rows() > 0) {
            $date_time = $query->row();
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

    public function check_movement_time($emp_id, $process_date, $order)
    {
        $this->db->where('employee_id', $emp_id);
        $this->db->where('date', $process_date);
        $this->db->order_by("id", $order);
        return $this->db->get('xin_employee_move_register');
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
    public function leaves($emp_ids, $first_date, $second_date, $stutuss)
    {
        $this->db->select('*');
        $this->db->where_in('employee_id', $emp_ids);
        $this->db->where_in('status', $stutuss);
        $this->db->where('from_date >=', $first_date);
        $this->db->where('to_date <=', $second_date);
        $this->db->order_by('employee_id', 'ASC');
        return $this->db->get('xin_leave_applications')->result();
    }
    public function leavesm($emp_ids = null, $first_date = null, $second_date = null)
    {
        $this->db->select('xin_leave_applications.*');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_leave_applications.employee_id');
        if ( $emp_ids != null) {
            $this->db->where_in('xin_leave_applications.employee_id', $emp_ids);
        }
        $this->db->where('xin_employees.user_role_id', 3);

        $this->db->group_start()
            ->group_start()
                ->where('xin_leave_applications.from_date >=', $first_date)
                ->where('xin_leave_applications.to_date <=', $second_date)
            ->group_end()
            // ->or_like('from_date', $month, 'BOTH')
            ->or_group_start()
                ->where('xin_leave_applications.to_date >=', $first_date)
                ->where('xin_leave_applications.to_date <=', $second_date)
            ->group_end()
            ->or_group_start()
                ->where('xin_leave_applications.from_date >=', $first_date)
                ->where('xin_leave_applications.from_date <=', $second_date)
            ->group_end()
        ->group_end();
        $this->db->order_by('xin_leave_applications.employee_id', 'ASC');
        // $this->db->group_by('xin_leave_applications.employee_id');
        $data =  $this->db->get('xin_leave_applications')->result();
        return $data;
        // dd($this->db->last_query());
        // return $this->db->get('xin_leave_applications')->result();
    }
    public function leavesm_singale($emp_ids, $first_date, $second_date, $status=null)
    {
        $month = date('Y-m', strtotime($first_date));
        $this->db->select('*');
        $this->db->where('employee_id', $emp_ids);
        $this->db->group_start()
            ->group_start()
                ->where('from_date >=', $first_date)
                ->where('to_date <=', $second_date)
            ->group_end()
            // ->or_like('from_date', $month, 'BOTH')
            ->or_group_start()
                ->where('to_date >=', $first_date)
                ->where('to_date <=', $second_date)
            ->group_end()
            ->or_group_start()
                ->where('from_date >=', $first_date)
                ->where('from_date <=', $second_date)
            ->group_end()
        ->group_end();
        if ($status != null) {
            $this->db->where('status', $status);
        }
        $data =  $this->db->get('xin_leave_applications')->result();
        return $data;
    }


    public function get_proxi($emp_id)
    {
        $proxi = $this->db->select('proxi_id')->where('emp_id', $emp_id)->get('xin_proxi');

        if ($proxi->num_rows() < 1) {
            "Sorry! $emp_id  This Employee ID does not assign to Punch ID";
            // continue;
        } else {
            return $proxi->row()->proxi_id;
        }
    }


    public function get_emp_info($emp_ids = null)
    {
        $this->db->select('
                xin_employees.user_id,
                xin_employees.notify_incre_prob,
                xin_employees.marital_status,
                xin_employees.employee_id,
                xin_employees.leave_effective,
                xin_employees.office_shift_id as shift_id,
                xin_employees.first_name,
                xin_employees.salary,
                xin_employees.last_name,
                xin_employees.date_of_birth,
                xin_employees.date_of_joining,
                xin_employees.department_id,
                xin_employees.designation_id,
                xin_employees.company_id,
                xin_employees.profile_picture,
                xin_departments.department_name,
                xin_designations.designation_name,
            ');

        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->where('xin_employees.company_id', 1);
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where_in('xin_employees.user_id', $emp_ids);
        return $this->db->get()->result();

    }










    public function get_employee($emp_ids = null)
    {
        $this->db->select('*');
        $this->db->from('xin_employees');
        $this->db->where_in('xin_employees.user_id', $emp_ids);
        return $this->db->get()->result();

    }

    public function daily_report($attendance_date, $emp_id=null, $status = null, $late_status=null)
    {

        $this->db->select('
            xin_employees.user_id as emp_id,
            xin_employees.employee_id,
            xin_employees.user_role_id as role_id,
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
            xin_attendance_time.hr_status,
            xin_attendance_time.late_status,
            xin_attendance_time.early_out_status,
            xin_attendance_time.early_out_cmt,
            xin_attendance_time.early_leaving,
            xin_attendance_time.early_out_created_at,
            xin_attendance_time.comment,
        ');

        $this->db->from('xin_attendance_time');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_attendance_time.employee_id', 'left');
        $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id', 'left');
        $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id', 'left');

        if ($late_status != null && $late_status != 0 && $late_status != '') {
            $this->db->where("xin_attendance_time.late_status", 1);
        }

        $this->db->where_in("xin_employees.user_role_id", [3, 8]);
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);
        
        if (is_array($status) && isset($status[0]) && $status[0] == 'Early Out') {
            $this->db->where("xin_attendance_time.early_out_status", 1);
        } else if (is_array($status) && isset($status[0]) && $status[0] != 'all') {
            $this->db->where_in("xin_attendance_time.hr_status", $status);
        }

        if (!empty($emp_id)) {
            $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        }
        $this->db->order_by('xin_attendance_time.clock_in', "ASC");
        $data = $this->db->get()->result();

        if($data) {
            return $data;
        } else {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        }
    }

    public function daily_attn_summary($attendance_date, $emp_id=null)
    {

        $this->db->select('
            xin_employees.user_id as emp_id,
            xin_employees.employee_id,
            xin_employees.first_name,
            xin_employees.last_name,

            xin_attendance_time.clock_in,
            xin_attendance_time.clock_out,
            xin_attendance_time.status,
            xin_attendance_time.hr_status,
            xin_attendance_time.late_time,
            xin_attendance_time.comment,
        ');

        $this->db->from('xin_employees');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_employees.is_active", 1);
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);
        $this->db->where("xin_attendance_time.move_status", 1);
        if (!empty($emp_id)) {
            $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        }
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');
        $this->db->order_by('xin_attendance_time.clock_in', "ASC");
        $mdata = $this->db->get()->result();

        // absent list
        $this->db->select('
            xin_employees.user_id as emp_id,
            xin_employees.employee_id,
            xin_employees.first_name,
            xin_employees.last_name,

            xin_attendance_time.clock_in,
            xin_attendance_time.clock_out,
            xin_attendance_time.status,
            xin_attendance_time.hr_status,
            xin_attendance_time.late_time,
            xin_attendance_time.comment,
        ');
        $this->db->from('xin_employees');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_employees.is_active", 1);
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);
        $this->db->where("xin_attendance_time.hr_status", 'Absent');
        if (!empty($emp_id)) {
            $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        }
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');
        $this->db->order_by('xin_attendance_time.clock_in', "ASC");
        $adata = $this->db->get()->result();

        // late list
        $this->db->select('
            xin_employees.user_id as emp_id,
            xin_employees.employee_id,
            xin_employees.first_name,
            xin_employees.last_name,

            xin_attendance_time.clock_in,
            xin_attendance_time.clock_out,
            xin_attendance_time.status,
            xin_attendance_time.hr_status,
            xin_attendance_time.late_time,
            xin_attendance_time.comment,
        ');
        $this->db->from('xin_employees');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_employees.is_active", 1);
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);
        $this->db->where("xin_attendance_time.late_status", 1);
        if (!empty($emp_id)) {
            $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        }
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');
        $this->db->order_by('xin_attendance_time.clock_in', "ASC");
        $ldata = $this->db->get()->result();

        $data = array('mdata' => $mdata, 'adata' => $adata, 'ldata' => $ldata);
        return $data;
    }

    public function floor_movement($attendance_date, $emp_id)
    {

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
            xin_employee_floor_move.*,

        ');

        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->from('xin_employee_floor_move');
        $this->db->where("xin_employees.is_active", 1);
        $this->db->where("xin_employee_floor_move.date", $attendance_date);
        $this->db->where_in("xin_employee_floor_move.user_id", $emp_id);
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where('xin_employees.user_id = xin_employee_floor_move.user_id');
        $data = $this->db->get()->result();

        if($data) {
            return $data;
        } else {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        }
    }
    public function today_floor_movement($emp_id,$date=null)
    {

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
            xin_employee_floor_move.*,

        ');

        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->from('xin_employee_floor_move');
        $this->db->where("xin_employees.is_active", 1);
        if($date!=null) {
            $this->db->where("xin_employee_floor_move.date", $date);
        }else{
            $this->db->where("xin_employee_floor_move.date", date('Y-m-d'));
        }
        $this->db->where("xin_employee_floor_move.user_id", $emp_id);
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where('xin_employees.user_id = xin_employee_floor_move.user_id');
        $data = $this->db->get()->result();

        return $data;

    }

    public function latecomment($attendance_date, $emp_id)
    {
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
            xin_attendance_time.hr_status,
            xin_attendance_time.late_status,
            xin_attendance_time.comment,
        ');

        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_employees.is_active", 1);
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);

        $this->db->group_start();
            $this->db->where("xin_attendance_time.hr_status", 'Absent');
            $this->db->or_where("xin_attendance_time.move_status", 1);
            // $this->db->or_where("xin_attendance_time.late_status", 1);
        $this->db->group_end();

        $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');
        $this->db->order_by('xin_attendance_time.clock_in', "ASC");
        $data = $this->db->get()->result();

        if($data) {
            return $data;
        } else {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        }
    }

    public function get_total_present($value, $first_date, $second_date)
    {
        $this->db->select('SUM(CASE WHEN xin_attendance_time.status = "Present" THEN 1 WHEN xin_attendance_time.status = "HalfDay" THEN 0.5 ELSE 0 END) as total_present');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'");
        $this->db->where("xin_attendance_time.status", 'Present');
        $this->db->where("xin_attendance_time.employee_id", $value);
        $result = $this->db->get()->row();

        if (empty($result)) {
            return 0;
        }

        $data = $result;
        if (isset($data->total_present)) {
            return $data->total_present;
        } else {
            return 0;
        }
    }
    public function get_total_absent($value, $first_date, $second_date)
    {
        $this->db->select('SUM(CASE WHEN xin_attendance_time.status = "Absent" THEN 1 ELSE 0 END) as total_absent');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'");
        $this->db->where("xin_attendance_time.status", 'Absent');
        $this->db->where("xin_attendance_time.employee_id", $value);
        $result = $this->db->get();

        if ($result->num_rows() > 0) {
            $row = $result->row();
            return $row->total_absent;
        } else {
            return 0;
        }
    }

    public function get_total_late($value, $first_date, $second_date)
    {
        $this->db->select('xin_attendance_time.attendance_date');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'");
        $this->db->where("xin_attendance_time.late_status", 1);
        $this->db->where("xin_attendance_time.employee_id", $value);
        return count($this->db->get()->result());
    }
    public function get_total_late_monthly($first_date, $second_date, $role_id = null)
    {
        $this->db->select('xin_attendance_time.*, xin_employees.first_name, xin_employees.last_name');
        $this->db->from('xin_attendance_time');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_attendance_time.employee_id');
        if ($role_id) {
            $this->db->where("xin_employees.user_role_id", $role_id);
        } else {
            $this->db->where("xin_employees.user_role_id", 3);
        }
        $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'");
        $this->db->where("xin_attendance_time.late_status", 1);
        return $this->db->get()->result();
    }

	public function leave_cal_all($id,$date)
	{
		$user_info = $this->db->where('user_id', $id)
        ->get('xin_employees')->result();
		foreach ($user_info as $key => $row) {
            if ($row->is_leave_on == 0 ) {
                    $data = array(
                        'emp_id' => $row->user_id,
                        'el_total' => 0,
                        'sl_total' => 0,
                        'el_balanace' => 0,
                        'sl_balanace' => 0,
                        'year' => date('Y', strtotime($date)),
                    );
                }else{
                    $d1 = new DateTime(date('Y-12-31', strtotime($date)));
                    $d2 = new DateTime($row->leave_effective);
                    $d2->modify('-1 day');
                    if ($d1 < $d2) {
                        //dd('hi');
                        $data = array(
                            'emp_id' => $row->user_id,
                            'el_total' => 0,
                            'sl_total' => 0,
                            'el_balanace' => 0,
                            'sl_balanace' => 0,
                            'year' => date('Y', strtotime($date)),
                        );
                    } else{
                        $Months = $d2->diff($d1);
                        $month = $Months->m;
                        if ($Months->y > 0) {
                            $month = 12;
                        }

                        $qty = round(($month / 3), 2);
                        $numberString = (string) $qty;
                        $parts = explode('.', $numberString);
                        $integerPart = $parts[0];
                        if (isset($parts[1])) {
                            $decimalPart = $parts[1];
                        } else {
                            $decimalPart = 0;
                        }

                        if ($decimalPart > 50) {
                            $integerPart += 0.5;
                        }
                        $leave_en = $this->check_leave_balance($row->user_id, date('Y', strtotime($date)));
                        $data = array(
                            'emp_id' => $row->user_id,
                            'el_total' => $month,
                            'sl_total' => $integerPart,
                            'el_balanace' => ($month-$leave_en->el),
                            'sl_balanace' => ($integerPart-$leave_en->sl),
                            'year' => date('Y', strtotime($date)),
                        );
                    }
                }
            $pre=$this->db->where('emp_id', $row->user_id)->where('year', date('Y', strtotime($date)))->get('leave_balanace');
            if($pre->num_rows()==0){
                $this->db->insert('leave_balanace', $data);
            }else{
                $this->db->where('emp_id', $row->user_id)->where('year', date('Y', strtotime($date)))->update('leave_balanace', $data);
            }
		}
	}
    public function check_leave_balance($value, $year) {
        $this->db->select('COALESCE(SUM(CASE WHEN leave_type_id = 1 THEN qty ELSE 0 END), 0) as el, COALESCE(SUM(CASE WHEN leave_type_id = 2 THEN qty ELSE 0 END), 0) as sl', false);
        $this->db->from('xin_leave_applications');
        $this->db->where('employee_id', $value);
        $this->db->where('current_year', $year);
        $this->db->where('status', 2);
        return $this->db->get()->row();
    }

    public function get_total_overtime($value, $first_date, $second_date)
    {
        $this->db->select('xin_attendance_time.attendance_date');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_attendance_time.attendance_date BETWEEN '$first_date' AND '$second_date'");
        $this->db->where("xin_attendance_time.status", 'Present');
        $this->db->where("xin_attendance_time.ot >= 30");
        $this->db->where("xin_attendance_time.employee_id", $value);
        return count($this->db->get()->result());
    }
    public function get_total_leave($value, $first_date, $second_date)
    {
        $this->db->select('xin_leave_applications.*');
        $this->db->from('xin_leave_applications');
        $this->db->where("xin_leave_applications.from_date BETWEEN '$first_date' AND '$second_date'");
        $this->db->where("xin_leave_applications.status", 2);
        $this->db->where("xin_leave_applications.employee_id", $value);
        $data=$this->db->get()->result();
        $total = 0;
        foreach($data as $dat) {
            $total += $dat->qty;
        }
        return $total;
    }



    public function lunch_report($attendance_date, $emp_id, $status=null, $late_status=null)
    {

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
            xin_attendance_time.status,
            xin_attendance_time.lunch_in,
            xin_attendance_time.lunch_out,
            xin_attendance_time.lunch_late_status,
        ');


        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_employees.is_active", 1);
        if($late_status=='1') {
            $this->db->where("xin_attendance_time.lunch_late_status", 1 );
        }
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);

        $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        $this->db->where("xin_attendance_time.status", "Present");
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');
        $data = $this->db->get()->result();
        if($data) {
            return $data;
        } else {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        }
    }



    public function early_out_report($attendance_date, $emp_id, $status)
    {

        // dd($out_time);
        // $out_time= $this->db->select('ot_start_time')->from('xin_office_shift')->get()->result();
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
            xin_attendance_time.attendance_status,
            xin_attendance_time.clock_in,
            xin_attendance_time.clock_out,
            xin_attendance_time.early_out_status,
        ');



        $this->db->from('xin_employees');
        $this->db->from('xin_departments');
        $this->db->from('xin_designations');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_employees.is_active", 1);
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);
        $this->db->where_in("xin_attendance_time.employee_id", $emp_id);
        $this->db->where_in("xin_attendance_time.early_out_status", 1);
        $this->db->where("xin_attendance_time.attendance_status", "Present");
        $this->db->where('xin_employees.department_id = xin_departments.department_id');
        $this->db->where('xin_employees.designation_id = xin_designations.designation_id');
        $this->db->where('xin_employees.user_id = xin_attendance_time.employee_id');


        $data = $this->db->get()->result();
        // dd($data);

        if($data) {
            return $data;
        } else {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        }
    }


    public function movement_report($attendance_date, $emp_id)
    {


        $this->db->select('
            xin_employee_move_register.employee_id,
            xin_employee_move_register.date,
            xin_employee_move_register.out_time,
            xin_employee_move_register.in_time,
            xin_employee_move_register.reason,
            xin_employees.employee_id,
            xin_employees.first_name,
            xin_employees.last_name,

        ');

        $this->db->from('xin_employees');
        $this->db->from('xin_employee_move_register');
        $this->db->where_in("xin_employee_move_register.employee_id", $emp_id);
        $this->db->where("xin_employee_move_register.date", $attendance_date);
        $this->db->where("xin_employees.is_active", 1);
        $this->db->where('xin_employee_move_register.employee_id = xin_employees.user_id');
        $data = $this->db->get()->result();
        // dd($data);

        if($data) {
            return $data;
        } else {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        }
    }







    public function movment_status_report($f1_date, $f2_date, $statusC, $role_id = null)
    {

        $this->db->select('
        xin_employee_move_register.employee_id,
        xin_employee_move_register.date,
        xin_employee_move_register.out_time,
        xin_employee_move_register.in_time,
        xin_employee_move_register.reason,
        xin_employee_move_register.request_amount,
        xin_employee_move_register.payable_amount,
        xin_employees.department_id,
        xin_employees.designation_id,
        xin_departments.department_name,
        xin_designations.designation_name,
        xin_employees.employee_id,
        xin_employees.first_name,
        xin_employees.last_name
    ');

        $this->db->from('xin_employees');
        $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id');
        $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id');
        $this->db->join('xin_employee_move_register', 'xin_employee_move_register.employee_id = xin_employees.user_id');
        $this->db->where('xin_employees.is_active', 1);
        $this->db->where("xin_employee_move_register.date BETWEEN '$f1_date' AND '$f2_date'");
        if ($statusC!="all") {
            $this->db->where('xin_employee_move_register.status', $statusC);
        }
        if ($role_id) {
            $this->db->where('xin_employees.user_role_id', $role_id);
        } else {
            $this->db->where('xin_employees.user_role_id', 3);
        }
        $query = $this->db->get();
        $data = $query->result();



        if ($query->num_rows() > 0) {
            return $data;

        } else {
            return [];
        }
    }

  public function get_movement_register($id = null)
  {
      $this->db->select('
          empm.id, mr.title AS title, em.first_name, em.last_name, empm.employee_id AS emp_id, empm.date, empm.out_time, empm.in_time, empm.status
      ');

      $this->db->from('xin_employee_move_register as empm');

      if ($id != null) {
          $this->db->where('empm.employee_id', $id);
      }

      $this->db->join('xin_employees as em', 'em.user_id = empm.employee_id');
      $this->db->join('xin_employee_move_reason as mr', 'empm.reason = mr.id');

      $this->db->order_by('empm.id', 'DESC');

      return $this->db->get()->result();
  }



    public function apply_for_ta_da($id, $amount, $details)
    {

        $this->db->query("UPDATE  xin_employee_move_register
                       SET     `request_amount`  = '$amount',
                               `reason` = '$details',
                               `status`  = 1
                       WHERE   id        = '$id'
                    ");
        return "ok";
    }
    public function late_id($first_date, $second_date, $emp_id)
    {
        $this->db->select('xin_attendance_time.employee_id');
        $this->db->from('xin_attendance_time');
        $this->db->where('xin_attendance_time.attendance_date >=', $first_date);
        $this->db->where('xin_attendance_time.attendance_date <=', $second_date);
        $this->db->where('xin_attendance_time.late_status', 1);
        $this->db->where_in('xin_attendance_time.employee_id', $emp_id);
        $this->db->group_by('xin_attendance_time.employee_id');
        $subquery = $this->db->get_compiled_select();
        $this->db->select('employee_id');
        $this->db->from("($subquery) as subquery");
        $data = $this->db->get()->result();
        $lateid = array();
        foreach ($data as $row) {
            $lateid[] = $row->employee_id;
        }
       return $lateid;
    }

    public function update_ta_da($id, $amount, $status)
    {

        $this->db->query("UPDATE  xin_employee_move_register
                           SET     `payable_amount`  = '$amount',
                                   `status`  = '$status'
                           WHERE   id        = '$id'
                        ");
        return "update";
    }


    public function modify_for_ta_da($id)
    {
        $this->db->select("request_amount,reason,status")
                ->from('xin_employee_move_register')
                ->where('id', $id);
        return $result = $this->db->get()->result();
    }
    public function view_ta_da($id)
    {
        $this->db->select('emr.*, emd.*, e.first_name, e.last_name')
                ->from('xin_employee_move_register as emr')
                ->join('xin_employee_move_details as emd', 'emr.id = emd.move_id')
                ->join('xin_employees as e', 'emr.employee_id = e.user_id')
                ->where('emr.id', $id);

        $query = $this->db->get();
        return $query->result();
    }

    public function get_employee_ajax_request($status, $salary_month = null, $emp_type = null)
    {
        $first_date  = date('Y-m-01', strtotime($salary_month));
        $second_date = date('Y-m-t', strtotime($salary_month));
        $month_str   = date('Y-m', strtotime($salary_month));

        $this->db->select('e.user_id AS emp_id, e.first_name, e.last_name');
        $this->db->from('xin_employees e');
        $this->db->join('xin_employee_left_resign lr', 'lr.emp_id = e.user_id', 'left');
        
        // চলতি মাসের পে-স্লিপ টেবিলের সাথে LEFT JOIN
        $this->db->join('xin_salary_payslips sp', 'sp.employee_id = e.user_id AND sp.salary_month = "'.$month_str.'"', 'left');

        // [শর্ত ১]: Hold (salary_type = 2) হলে Regular লিস্টে কোনোভাবেই আসবে না
        $this->db->group_start();
            $this->db->where('sp.salary_type IS NULL'); // এখনও প্রসেস করা হয়নি
            $this->db->or_where('sp.salary_type !=', 2); // প্রসেস হলেও Hold নয়
        $this->db->group_end();

        if ($status == 1) {
            // ACTIVE EMPLOYEES
            $this->db->group_start();
                $this->db->where_in('e.status', [1, 4, 5]);
                $this->db->or_group_start();
                    $this->db->where('sp.salary_type', 3); // প্রসেস হলেও Hold নয়
                    $this->db->where_in('e.status', [2, 3]);
                    $this->db->where('lr.effective_date >=', $first_date)->where('lr.effective_date <', $second_date);
                $this->db->group_end();
            $this->db->group_end();
        } elseif ($status == 2) {
            // INACTIVE EMPLOYEES (শুধুমাত্র চলতি মাসে কার্যকর হওয়া Left/Resign)
            $this->db->where_in('e.status', [2, 3]);
            $this->db->where('lr.effective_date >=', $first_date)->where('lr.effective_date <=', $second_date);
            $this->db->where('sp.salary_type !=', 3); // প্রসেস হলেও Hold নয়
        }

        if ($emp_type) {
            $this->db->where('e.user_role_id', $emp_type);
        }

        $this->db->group_by('e.user_id');
        $this->db->order_by('e.user_id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_hold_salary_list_ajax($report_type, $salary_month, $emp_type = null, $status = null)
    {
        $month_str = date('Y-m', strtotime($salary_month));

        $this->db->distinct()->select('e.user_id AS emp_id, e.first_name, e.last_name');
        $this->db->from('xin_salary_payslips sp');
        $this->db->join('xin_employees e', 'e.user_id = sp.employee_id');

        $this->db->where([
            'sp.salary_type'  => $report_type, // 2 = hold salary
            'sp.salary_month' => $month_str
        ]);

        /***********************
        // Active বনাম Inactive ফিল্টার (টেবিলের emp_status অনুযায়ী)
        if ($status == 1) {
            // Active
            $this->db->where('sp.emp_status', 1);
        } elseif ($status == 2) {
            // Inactive (2 = Left, 3 = Resign)
            $this->db->where_in('sp.emp_status', [2, 3]);
        }
        */

        if ($emp_type) {
            $this->db->where('e.user_role_id', $emp_type);
        }

        $this->db->order_by('e.user_id', 'ASC');
        return $this->db->get()->result();
    }


    public function gettodaylog($date, $user_id)
    {
        $this->db->select('*');
        $this->db->from('xin_attendance_time');
        $this->db->where('employee_id', $user_id);
        $this->db->where('attendance_date', date('Y-m-d', strtotime($date)));
        $this->db->limit(1); // Limit the result to one row
        $data = $this->db->get()->row();
        return $data;
    }
    public function get_move_place()
    {
        $query = $this->db->order_by('place_id', 'DESC')->get('xin_employee_move_place');
        return $query->result();
    }
    public function add_move_place($data)
    {
        $this->db->insert('xin_employee_move_place', $data);
    }
    public function update_move_place($place_id, $data)
    {
        $this->db->where('place_id', $place_id);
        $this->db->update('xin_employee_move_place', $data);
    }
    public function delete_move_place($place_id)
    {
        $this->db->where('place_id', $place_id);
        $this->db->delete('xin_employee_move_place');
    }
    public function red_alert_check($id){
        // $this->db->where('leave_id', $id);
        // $data=$this->db->get('xin_leave_applications')->row();
        // $from_date=

    }
    public function get_total_meeting_monthly($first_date,$last_date, $role_id = null){
        $this->db->select('xin_employee_move_register.*, xin_employees.first_name, xin_employees.last_name');
        $this->db->from('xin_employee_move_register');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_employee_move_register.employee_id');
        if ($role_id) {
            $this->db->where("xin_employees.user_role_id", $role_id);
        } else {
            $this->db->where("xin_employees.user_role_id", 3);
        }
        $this->db->where('date BETWEEN "'.$first_date.'" AND "'.$last_date.'"');
        return $this->db->get()->result();
    }

    // Check & create xin_early_out_request table if not exists
    public function check_early_out_table() {
        if (!$this->db->table_exists('xin_early_out_request')) {
            $sql = "CREATE TABLE IF NOT EXISTS `xin_early_out_request` (
                `id` INT(11) NOT NULL AUTO_INCREMENT,
                `emp_id` INT(11) NOT NULL,
                `date` DATE NOT NULL,
                `early_leaving` VARCHAR(50) NULL,
                `reason` TEXT NULL,
                `hr_remarks` TEXT NULL,
                `status` TINYINT(1) NOT NULL DEFAULT 0,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;";
            $this->db->query($sql);
        }
    }

    // Get all requests (0=Pending, 1=Approved, 2=Rejected)
    public function get_early_out_requests($user_id = null, $is_admin = false) {
        $this->check_early_out_table();
        $this->db->select('req.*, req.id as time_attendance_id, req.emp_id as employee_id, req.date as attendance_date, req.reason as early_out_cmt, req.status as early_out_status, req.created_at as early_out_created_at, emp.first_name, emp.last_name, emp.employee_id as emp_code, att.clock_in, att.clock_out');
        $this->db->from('xin_early_out_request req');
        $this->db->join('xin_employees emp', 'emp.user_id = req.emp_id', 'left');
        $this->db->join('xin_attendance_time att', 'att.employee_id = req.emp_id AND att.attendance_date = req.date', 'left');
        $this->db->where_in('req.status', array(0, 1, 2));
        if (!$is_admin && !empty($user_id)) {
            $this->db->where('req.emp_id', $user_id);
        }
        return $this->db->order_by('req.date', 'DESC')->get()->result();
    }

    // Save or update early out request by date in xin_early_out_request
    public function save_early_out_by_date($user_id, $attendance_date, $reason, $early_leaving = null, $hr_remarks = null, $status = 0) {
        $this->check_early_out_table();
        $check = $this->db->get_where('xin_early_out_request', array('emp_id' => $user_id, 'date' => $attendance_date))->row();
        
        $now = date('Y-m-d H:i:s');
        $data = array(
            'early_leaving' => $early_leaving,
            'reason'        => $reason,
            'hr_remarks'    => $hr_remarks,
            'status'        => $status,
            'updated_at'    => $now
        );

        if ($check) {
            $this->db->where('id', $check->id);
            return $this->db->update('xin_early_out_request', $data);
        } else {
            $data['emp_id']     = $user_id;
            $data['date']       = $attendance_date;
            $data['created_at'] = $now;
            return $this->db->insert('xin_early_out_request', $data);
        }
    }
}



