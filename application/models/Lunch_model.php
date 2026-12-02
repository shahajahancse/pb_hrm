<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lunch_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    public function getOnOffMeal($emp_id,$date)
    {
        $meal = $this->db->where('emp_id', $emp_id)->where('off_day', $date)->where('status', 2)->get('lunch_today_off_request')->row();
        if (!empty($meal)) {
            $data = array(
                'meal_qty' => $meal->extra_qty,
                'status'    => true
            );
            return $data;
        } else {
            $data = array(
                'meal_qty' => 0,
                'status'    => false
            );
            return $data;
        }
    }

    public function get_lunch_info($status,$date)
    {
        $this->db->select('
                u.user_id as emp_id,
                u.first_name,
                u.status,
                u.last_name,
                at.hr_status as p_stutus,
                at.clock_in,
                at.status as at_status,
                at.early_out_created_at,
                at.today_lunchOff
            ');
        $this->db->from('xin_employees as u');
        $this->db->join('xin_attendance_time as at', 'u.user_id = at.employee_id', 'left');
        $this->db->where('at.attendance_date', $date);
        // $this->db->where_in('at.employee_id', [11,143,156,161]);
        $this->db->where('u.active_lunch', 1)->distinct();
        $data = $this->db->order_by('at.hr_status', 'DESC')->get()->result();

        if ($status == true) {
            foreach ($data as $key => $row) {
                $this->db->select('lunch_id, meal_amount, comment, p_stutus');
                $this->db->from('lunch_details')->where('date', $date)->where('emp_id', $row->emp_id);
                $data2 = $this->db->get()->row();
                if (!empty($data2)) {
                    $data[$key]->meal_amount = $data2->meal_amount;
                    $data[$key]->comment = $data2->comment;
                    $data[$key]->lunch_id = $data2->lunch_id;
                    if (!empty($data2->p_stutus)) {
                        $data[$key]->p_stutus = $data2->p_stutus;
                    }
                } else {
                    $data[$key]->meal_amount = null;
                    $data[$key]->comment = '';
                    $data[$key]->lunch_id = null;
                    if (!empty($row->clock_in) || $row->p_stutus == 'Present' || $row->p_stutus == '1' || $row->early_out_created_at == 'Present') {
                        $data[$key]->p_stutus = 'Present';
                    } elseif (!empty($row->at_status)) {
                        $data[$key]->p_stutus = $row->at_status;
                    } else {
                        $data[$key]->p_stutus = 'Absent';
                    }
                }
            }
        } else {
            foreach ($data as $key => $row) {
                if (!empty($row->clock_in) || $row->p_stutus == 'Present' || $row->p_stutus == '1' || $row->early_out_created_at == 'Present') {
                    $data[$key]->p_stutus = 'Present';
                } elseif (!empty($row->at_status)) {
                    $data[$key]->p_stutus = $row->at_status;
                } else {
                    $data[$key]->p_stutus = 'Absent';
                }
            }
        }
        foreach ($data as $k => $r) {
            if ($r->status == 2 || $r->status == 3) {
                $this->db->select('effective_date');
                $this->db->from('xin_employee_left_resign');
                $this->db->where('emp_id', $r->emp_id);
                $resign_data = $this->db->get()->row();
                // If the employee has resigned and effective date is before $date, remove from array
                if ($resign_data && $resign_data->effective_date < $date) {
                    unset($data[$k]);
                }
            }
        }

        // Group Present employees first, then Absent / Leave employees
        $present = array();
        $absent = array();
        foreach ($data as $r) {
            if (strtolower(trim((string)$r->p_stutus)) == 'present' || $r->p_stutus == '1') {
                $r->p_stutus = 'Present';
                $present[] = $r;
            } else {
                $absent[] = $r;
            }
        }
        return array_merge($present, $absent);
    }

    public function all_employees($status = null)
    {
        $query = $this->db->where('user_role_id', 3)->where_in('status', $status)->get('xin_employees');
        return $query->result();
    }

    public function process($firstDate, $secondDate, $probable_date)
    {
        $firstDate = date('Y-m-d', strtotime($firstDate));
        $secondDate = date('Y-m-d', strtotime($secondDate));
        $probable_date = date('Y-m-d', strtotime($probable_date));

        $query = $this->all_employees(array(1,4,5,6));
        foreach($query as $row){

            $emp_id = $row->user_id;
            $doj = $row->date_of_joining;

            $this->db->select('meal_amount,date');
            $this->db->where('date >=', $firstDate);
            $this->db->where('date <=', $secondDate);
            $this->db->where('emp_id', $emp_id);
            $this->db->order_by('date', 'ASC');
            $result = $this->db->get('lunch_details')->result();

            $prev_meal = 0;
            $prev_cost = 0;
            foreach($result as  $lu){
                $lunch_package = lunch_package($lu->date);
                $stuf_rate = (!empty($lunch_package) && isset($lunch_package->stuf_give_tk)) ? (float)$lunch_package->stuf_give_tk : 50;
                $prev_meal += (float)$lu->meal_amount;
                $prev_cost += (float)$lu->meal_amount * $stuf_rate;
            }

            $prev_pay = 0;
            $this->db->where('emp_id', $row->user_id);
            $this->db->where('end_date <', $firstDate);
            $this->db->order_by('end_date', 'DESC');
            $this->db->order_by('id', 'DESC');
            $preepay = $this->db->get('lunch_payment')->row();
            if (!empty($preepay) && $preepay->status == 1){
                $prev_pay += (float)$preepay->pay_amount;
            }

            // prev amount calculation
            $prev_amount = $prev_pay - $prev_cost;

            $pay_amount = 0;
            $probable_meal = 0;
            $collection_amount = 0;
            $status = 0;

            if ($row->active_lunch == 1) {
                // Advance month date: check latest active package for advance period (DESC order)
                $advance_date = date('Y-m-d', strtotime($secondDate . ' +1 day'));
                $lunch_package_advance = lunch_package($probable_date);
                if (empty($lunch_package_advance) || empty($lunch_package_advance->stuf_give_tk)) {
                    $lunch_package_advance = lunch_package($advance_date);
                }
                if (empty($lunch_package_advance) || empty($lunch_package_advance->stuf_give_tk)) {
                    $lunch_package_advance = lunch_package($secondDate);
                }
                $advance_rate = (!empty($lunch_package_advance) && isset($lunch_package_advance->stuf_give_tk)) ? (float)$lunch_package_advance->stuf_give_tk : 50;

                $probable_meal = $this->chackprobalemeal($secondDate, $probable_date, $emp_id, $doj);
                $pay_amount = $probable_meal * $advance_rate;
                $collection_amount = $pay_amount - ($prev_amount);
            }else{
                if ($prev_amount <= 0) {
                    continue;
                }
                $pay_amount = $prev_amount;
                $collection_amount = -$pay_amount;
            }

            $data = array(
                'emp_id' => $emp_id,
                'emp_status' => 1,
                'prev_meal' => $prev_meal,
                'prev_cost' => $prev_cost,
                'prev_pay' => $prev_pay,
                'prev_amount' => $prev_amount,
                'pay_amount' => $pay_amount,
                'probable_meal' => $probable_meal,
                'collection_amount' => $collection_amount,
                'from_date' => $firstDate,
                'end_date' => $secondDate,
                'next_date' => $probable_date,
                'salary_month' => date('Y-m', strtotime($firstDate)),
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            );
            // dd($data);

            $this->db->where('from_date', $firstDate);
            $this->db->where('end_date', $secondDate);
            $this->db->where('emp_id', $row->user_id);
            $rc = $this->db->get('lunch_payment');
            // dd($rc->row());
            if ($rc->num_rows() > 0) {
                $r = $rc->row();
                $this->db->where('id', $r->id);
                $this->db->update('lunch_payment', $data);
            } else {
                $this->db->insert('lunch_payment', $data);
            }
        }
    }

    public function chackprobalemeal($first_date, $second_date, $emp_id = null, $doj = null) {
        // First 3 days not meal provide to New joining man power
        if ($first_date <= $doj) {
           $first_date = date("Y-m-d", strtotime("+ 3 day", strtotime($doj)));
        }

        $date1 = new DateTime($first_date);
        $date2 = new DateTime($second_date);
        $interval = $date1->diff($date2);
        $count = ($interval->days);
        //dd($count);
        $total_day = 1;

        $off_day = array('Friday','Saturday');
        for ($i=0; $i < $count; $i++) {

            $process_date = date("Y-m-d", strtotime("+{$i} day", strtotime($first_date)));
            $day = date("l", strtotime($process_date));

            if (in_array($day, $off_day)) {
                $total_day = $total_day + 1;
            }else{
                $this->db->where("start_date <=", $process_date);
                $this->db->where("end_date >=", $process_date);
                $query = $this->db->get("xin_holidays")->num_rows();
                if ($query > 0) {
                    $total_day = $total_day + 1;
                }
            }
        }
        return $count - $total_day;
    }

    public function employees($id)
    {
        $query = $this->db->query("SELECT * FROM xin_employees WHERE user_id = $id ");
        return $query->result();
    }

    public function paymentreport($status = null, $first_date = null, $second_date = null, $sql = null)
    {
        $target_month = null;

        if (!empty($first_date)) {
            $month = date('Y-m', strtotime($first_date));
            $check = $this->db->query("SELECT salary_month FROM lunch_payment WHERE salary_month = '$month' LIMIT 1")->row();
            if (!empty($check)) {
                $target_month = $check->salary_month;
            } else {
                $check_date = $this->db->query("SELECT salary_month FROM lunch_payment WHERE from_date = '$first_date' OR end_date = '$first_date' LIMIT 1")->row();
                if (!empty($check_date)) {
                    $target_month = $check_date->salary_month;
                }
            }
        }

        if (empty($target_month)) {
            $latest = $this->db->query("SELECT salary_month FROM lunch_payment ORDER BY id DESC LIMIT 1")->row();
            if (!empty($latest)) {
                $target_month = $latest->salary_month;
            }
        }

        $this->db->select('xin_employees.first_name, xin_employees.last_name, lunch_payment.*');
        $this->db->join('xin_employees', 'lunch_payment.emp_id = xin_employees.user_id');

        if (!empty($target_month)) {
            $this->db->where('lunch_payment.salary_month', $target_month);
        }

        // Exclude inactive lunch employees and minus/return rows (handled by payroll section)
        $this->db->where('xin_employees.active_lunch', 1);
        $this->db->where('lunch_payment.collection_amount >=', 0);

        if ($status === 0 || $status === '0') {
            $this->db->where('lunch_payment.status', 0);
        } elseif ($status === 1 || $status === '1') {
            $this->db->where('lunch_payment.status', 1);
        }

        if (!empty($sql)) {
            $emp_ids = array_filter(explode(',', trim($sql)));
            if (!empty($emp_ids)) {
                $this->db->where_in('lunch_payment.emp_id', $emp_ids);
            }
        }

        $this->db->order_by('lunch_payment.id', 'ASC');
        $result = $this->db->get('lunch_payment')->result();
        return $result;
    }

    public function prever_report($date = null)
    {
        $this->db->select('xin_employees.first_name, xin_employees.last_name, lunch_payment.*');
        $this->db->join('xin_employees', 'lunch_payment.emp_id = xin_employees.user_id');
        $this->db->where('xin_employees.active_lunch', 1);

        if (!empty($date)) {
            $month = date('Y-m', strtotime($date));
            $check = $this->db->query("SELECT id FROM lunch_payment WHERE end_date = '$date' LIMIT 1")->row();
            if (!empty($check)) {
                $this->db->where('lunch_payment.end_date', $date);
            } else {
                $check_month = $this->db->query("SELECT id FROM lunch_payment WHERE salary_month = '$month' LIMIT 1")->row();
                if (!empty($check_month)) {
                    $this->db->where('lunch_payment.salary_month', $month);
                } else {
                    $latest = $this->db->query("SELECT end_date FROM lunch_payment ORDER BY id DESC LIMIT 1")->row();
                    if (!empty($latest)) {
                        $this->db->where('lunch_payment.end_date', $latest->end_date);
                    }
                }
            }
        } else {
            $latest = $this->db->query("SELECT end_date FROM lunch_payment ORDER BY id DESC LIMIT 1")->row();
            if (!empty($latest)) {
                $this->db->where('lunch_payment.end_date', $latest->end_date);
            }
        }

        $this->db->order_by('lunch_payment.id', 'ASC');
        $result = $this->db->get('lunch_payment')->result();
        return $result;
    }

    public function getpay($id)
    {
        $query = $this->db->query("SELECT * FROM lunch_payment WHERE user_id = $id ");
        return $query->result();
    }

    public function add_lunch_details($lastId, $empid, $m_amount, $p_status, $comment, $guest_m, $guest_comment, $date)
    {
        foreach ($empid as $i => $eid) {
            $data = array(
                'lunch_id' => $lastId,
                'emp_id' => $eid,
                'meal_amount' => $m_amount[$i],
                'p_stutus' => $p_status[$i],
                'comment' => $comment[$i],
                'date' => $date,
            );
            $this->db->insert('lunch_details', $data);
        }

        $data = array(
            'lunch_id' => $lastId,
            'emp_id' => 1,
            'meal_amount' => $guest_m,
            'p_stutus' => 'guest',
            'comment' => $guest_comment,
            'date' => $date,
        );
        $this->db->insert('lunch_details', $data);
    }

    public function add_lunch_update($luncid, $empid, $m_amount, $p_status, $comment, $guest_m, $guest_comment, $date)
    {
        foreach ($empid as $i => $eid) {
            $data = array(
                'meal_amount' => $m_amount[$i],
                'comment' => $comment[$i],
            );
            $this->db->where('lunch_id', $luncid);
            $this->db->where('emp_id', $eid);
            $this->db->update('lunch_details', $data);
        }

        $data = array(
            'meal_amount' => $guest_m,
            'comment' => $guest_comment,
        );
        $this->db->where('lunch_id', $luncid);
        $this->db->where('emp_id', 1);
        $this->db->update('lunch_details', $data);
    }

    public function daily_report($attendance_date)
    {
        $this->db->select('xin_attendance_time.employee_id, xin_attendance_time.attendance_date');
        $this->db->from('xin_attendance_time');
        $this->db->where("xin_attendance_time.attendance_date", $attendance_date);
        $this->db->where("xin_attendance_time.status", 'Present');
        $data = $this->db->get()->result();
        if ($data) {
            return $data;
        } else {
            return 0;
        }
    }

    public function get_all_data() {
        $this->db->order_by('date', 'DESC');
        $query = $this->db->get('lunch');
        return $query->result();
    }



    public function get_lunch_data($first_date,$second_date) {
        $this->db->where('date >=', $first_date);
        $this->db->where('date <=', $second_date);
        $result = $this->db->get('lunch')->result();
        return $result;
    }

    public function get_lunch_details($first_date, $second_date, $emp_ids) {
            $this->db->select('lunch_details.id,lunch_details.emp_id, lunch_details.lunch_id, lunch_details.meal_amount, lunch_details.p_stutus, lunch_details.comment, lunch_details.date, xin_employees.first_name, xin_employees.last_name');
            $this->db->from('lunch_details');
            $this->db->join('xin_employees', 'xin_employees.user_id = lunch_details.emp_id');
            $this->db->where_in('lunch_details.emp_id', $emp_ids);
            $this->db->where('date >=', $first_date);
            $this->db->where('date <=', $second_date);
            return $this->db->get()->result();
    }

    public function get_lunch_details_active($first_date, $second_date, $emp_ids) {
            $this->db->select('lunch_details.id,lunch_details.emp_id, lunch_details.lunch_id, lunch_details.meal_amount, lunch_details.p_stutus, lunch_details.comment, lunch_details.date, xin_employees.first_name, xin_employees.last_name');
            $this->db->from('lunch_details');
            $this->db->join('xin_employees', 'xin_employees.user_id = lunch_details.emp_id');
            $this->db->where_in('lunch_details.emp_id', $emp_ids);
            $this->db->where('date >=', $first_date);
            $this->db->where('date <=', $second_date);
            $this->db->where('meal_amount >=', 1);
            return $this->db->get()->result();
    }

    public function get_lunch_details_inactive($first_date, $second_date, $emp_ids) {
            $this->db->select('lunch_details.id,lunch_details.emp_id, lunch_details.lunch_id, lunch_details.meal_amount, lunch_details.p_stutus, lunch_details.comment, lunch_details.date, xin_employees.first_name, xin_employees.last_name');
            $this->db->from('lunch_details');
            $this->db->join('xin_employees', 'xin_employees.user_id = lunch_details.emp_id');
            $this->db->where_in('lunch_details.emp_id', $emp_ids);
            $this->db->where('date >=', $first_date);
            $this->db->where('date <=', $second_date);
            $this->db->where('meal_amount<=', 0);
            return $this->db->get()->result();
    }

    public function get_meal($emp_id,$date) {
            $this->db->select('lunch_details.id,lunch_details.emp_id, lunch_details.lunch_id, lunch_details.meal_amount, lunch_details.p_stutus, lunch_details.comment, lunch_details.date');
            $this->db->from('lunch_details');
            $this->db->where('lunch_details.emp_id', $emp_id);
            $this->db->where('date ', $date);
            return $this->db->get()->result();
    }

    public function get_proccess_data($emp_id,$first_date, $second_date) {
            $this->db->select('lunch_details.id,lunch_details.emp_id, lunch_details.lunch_id, lunch_details.meal_amount, lunch_details.p_stutus, lunch_details.comment, lunch_details.date');
            $this->db->from('lunch_details');
            $this->db->where('lunch_details.emp_id', $emp_id);
            $this->db->where('date >=', $first_date);
            $this->db->where('date <=', $second_date);
            return $this->db->get()->result();
    }

    public  function holiday_check($first_date,$second_date)
    {
            $this->db->where("start_date <=", $first_date);
            $this->db->where("end_date >=", $second_date);
            $query = $this->db->get("xin_holidays");
            if($query->num_rows() > 0 ){
                return true;
            } else {
                return false;
            }
    }
    public function chack_meal($first_date,$second_date){
        $this->db->select('*');
        $this->db->where('date >=', $first_date);
        $this->db->where('date <=', $second_date);
        $data = $this->db->get('lunch_vendor_meal')->result();
        if (count($data) > 0) {
            $total_m=0;
            $total_am=0;
            $vendor_one_meal = 0;
            $vendor_one_amt = 0;
            $vendor_two_meal = 0;
            $vendor_two_amt = 0;

            foreach($data as $m){
                $lunch_package=lunch_package($m->date);

                $vendor_one_meal += $m->vendor_one_meal;
                $vendor_one_amt += $m->vendor_one_meal*$lunch_package->permeal;
                $vendor_two_meal += $m->vendor_two_meal;
                $vendor_two_amt += $m->vendor_two_meal*$lunch_package->permeal;

                $total_m+=$m->meal_qty;
                $total_am+=$m->meal_qty*$lunch_package->permeal;
            }
            $data['vendor_one_meal']=$vendor_one_meal;
            $data['vendor_one_amt']=$vendor_one_amt;
            $data['vendor_two_meal']=$vendor_two_meal;
            $data['vendor_two_amt']=$vendor_two_amt;
            $data['total_m']=$total_m;
            $data['total_am']=$total_am;
            return $data;
        }else{
            $data['total_m']=0;
            $data['total_am']=0;
            $data['vendor_one_meal']=0;
            $data['vendor_one_amt']=0;
            $data['vendor_two_meal']=0;
            $data['vendor_two_amt']=0;
            return $data ;
        }
    }
    
    public function chack_meal_employee($first_date,$second_date){
        $this->db->select('*');
        $this->db->where('date >=', $first_date);
        $this->db->where('date <=', $second_date);
        $data = $this->db->get('lunch')->result();
        if (count($data) > 0) {
            $total_m = 0;
            $total_emp_m = 0;
            $total_emp_cost = 0;
            $total_ge_m = 0;
            $total_ge_cost = 0;
            $total_cost = 0;

            foreach ($data as $m) {
                $total_m += $m->total_m;
                $total_emp_m += $m->emp_m;
                $total_emp_cost += $m->emp_cost;
                $total_ge_m += $m->guest_m;
                $total_ge_cost += $m->guest_cost;
                $total_cost += $m->total_cost;
            }

            $result = [
                'total_m' => $total_m,
                'total_emp_m' => $total_emp_m,
                'total_emp_cost' => $total_emp_cost,
                'total_ge_m' => $total_ge_m,
                'total_ge_cost' => $total_ge_cost,
                'total_cost' => $total_cost,
                'first_date' => $first_date,
                'second_date' => $second_date
            ];
        } else {
            $result = [
                'total_m' => 0,
                'total_emp_m' => 0,
                'total_emp_cost' => 0,
                'total_ge_m' => 0,
                'total_ge_cost' => 0,
                'total_cost' => 0,
                'first_date' => $first_date,
                'second_date' => $second_date
            ];
        }
        return $result;

    }

    public function chack_meal_data($first_date, $second_date) {
        $this->db->select('*');
        $this->db->where('date >=', $first_date);
        $this->db->where('date <=', $second_date);
        $this->db->order_by('date', 'desc');
        $data = $this->db->get('lunch_vendor_meal')->result();
        return $data;
    }


    public function vendor_status_report($first_date,$second_date){
        $this->db->select('*');
        $this->db->where('date >=', $first_date);
        $this->db->where('date <=', $second_date);
        $this->db->order_by('id', 'desc');
        $query = $this->db->get('lunch_payment_vendor');
        $data = $query->result();

        if ($query->num_rows() > 0) {
         return $data;

     } else {
         return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
     }

    }
    public function get_data_date_wise($grid_firstdate, $grid_seconddate, $emp_id){
        $data = array();
		$grid_firstdate = date("Y-m-d", strtotime($grid_firstdate));
		$grid_seconddate = date("Y-m-d", strtotime($grid_seconddate));


		$this->db->select('*');
		$this->db->from('lunch_details');
		$this->db->where('emp_id', $emp_id);
		$this->db->where("date >=", $grid_firstdate);
		$this->db->where("date <=", $grid_seconddate);
		$this->db->order_by("date");
		$query = $this->db->get()->result();

		$data['emp_data'] = $query;
		// dd($data);

		return $data;

    }
    public function get_data_date_wise_geust($grid_firstdate, $grid_seconddate){
        $data = array();
		$grid_firstdate = date("Y-m-d", strtotime($grid_firstdate));
		$grid_seconddate = date("Y-m-d", strtotime($grid_seconddate));

		$this->db->select('*');
		$this->db->from('lunch');
		$this->db->where("date >=", $grid_firstdate);
		$this->db->where("date <=", $grid_seconddate);
		$this->db->where("guest_m >", 0);
		$this->db->order_by("date");
		$query = $this->db->get()->result();
		$data['emp_data'] = $query;
		// dd($data);
		return $data;

    }
    public function save($table, $data){
        return $this->db->insert($table, $data);
     }

    public function pay_vend_ajax_request($id)
    {
        $this->db->select('*');
        $this->db->where('id', $id);
        $query = $this->db->get('lunch_payment_vendor');
        $data = $query->result();

        if ($query->num_rows() > 0) {
            return $data;

        } else {
            return "<h4 style='color:red; text-align:center'>Requested list is empty</h4>";
        }
    }


    public function get_payment_status($emp_id,$date){
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $this->db->where('emp_id', $emp_id);
        $query = $this->db->get('lunch_payment');

        if ($query->num_rows() > 0) {

            $end_date = $query->row()->end_date;

            $date3 = date('Y-m-d', strtotime('-3 days', strtotime($date)));
            $paymentreport=0;
            if ($date3>=$end_date) {
                if($query->row()->status==0){
                    $paymentreport=0;
                }else{
                    $paymentreport=1;
                }
            }else{
                $paymentreport=1;
            }
        }else{
            $paymentreport=0;
        }
       return $paymentreport;

    }
}
?>
