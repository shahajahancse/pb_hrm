<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Leave extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
        $this->load->model("Timesheet_model");
        $this->load->library('upload');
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
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;
            $this->db->select("*");
            $this->db->where("employee_id", $userid);
            $this->db->order_by("from_date", "desc");
            $data['leavedata'] = $this->db->get('xin_leave_applications')->result();

            $this->db->where('emp_id', $userid);
            $this->db->where('year', date('Y'));
            $emp_leave = $this->db->get('leave_balanace')->row();

            $data['leave_cal'] = $emp_leave;

            $data['leave_type'] = array(
                'Earn_leave' => 1,
                'Sick_leave' => 2,
            );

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
    public function add_leave()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $auth = api_auth($authorization);
        if ($auth['status'] == TRUE) {
            $user_info = $auth['user_info'];
            $userid = $user_info->user_id;
            $d = $this->input->post();
            $d['employee_id'] = $userid;
            $d['role_id'] = $user_info->user_role_id;

            if (empty($d['leave_type']) || empty($d['start_date']) || empty($d['end_date']) || empty($d['reason'])) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            $validation = $this->validate_leave_request($d, null, null);
            if (!$validation['status']) {
                $this->api_return([
                    'status' => false,
                    'message' => $validation['message'],
                    'data' => [],
                ], 404);
                exit;
            }

            if (!empty($_POST['attachment'])) {
                // Get the base64 encoded image string
                $base64String = $_POST['attachment'];
                // dd($base64String);
                // Extract file type from base64 string
                preg_match('/^data:image\/(.*);base64,/', $base64String, $output_array);
                // dd($output_array);
                $fileExtension = $output_array[1];
                // Remove data:image/...;base64, from the beginning of the string
                $base64String = preg_replace('/^data:image\/(.*);base64,/', '', $base64String);
                // Decode the base64 string
                $imageData = base64_decode($base64String);
                // Generate a unique filename for the image
                $filename = 'image_' . time() . '.' . $fileExtension;
                // Specify the path where you want to save the image
                $imagePath = FCPATH . 'uploads/leave/' . $filename;
                // Save the image to the specified path
                file_put_contents($imagePath, $imageData);
                $fileLocation = 'uploads/leave/' . $filename;
            } else {
                $fileLocation = '';
            }

            $data = array(
                'employee_id' => $userid,
                'company_id' => 1,
                'leave_type_id' => $this->input->post('leave_type'),
                'leave_type' => ($this->input->post('leave_type') == 1) ? 'el' : 'sl',
                'applyed_from_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
                'applyed_to_date' => date('Y-m-d', strtotime($this->input->post('end_date'))),
                'from_date' => date('Y-m-d', strtotime($this->input->post('start_date'))),
                'to_date' => date('Y-m-d', strtotime($this->input->post('end_date'))),
                'applied_on' => date('Y-m-d h:i:s'),
                'reason' => $this->input->post('reason'),
                'qty' => $validation['no_of_days'],
                'leave_attachment' => $fileLocation,
                'status' => '1',
                'notify_leave' => '1',
                'is_half_day' => $validation['half_day'],
                'created_at' => date('Y-m-d h:i:s'),
                'current_year' => date('Y'),
            );
            $result = $this->Timesheet_model->add_leave_record($data);
            if ($result == true) {
                // send_firebase_notification_to_managment('Leave Apply Notification', $massage);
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

	// Validate and add info in database
	private function validate_leave_request($post, $is_edit = false, $leave_id = null)
	{
		// normalize field names
		$post = $post ? $post : $this->input->post();
		$employee_id = $post['employee_id'];
		$role_id    = $post['role_id'];
		$start_date    = isset($post['start_date']) ? $post['start_date'] : $post['from_date'];
		$end_date      = isset($post['end_date']) ? $post['end_date'] : $post['to_date'];
		$leave_type_id = isset($post['leave_type_id']) ? $post['leave_type_id'] : $post['leave_type'];
		$leave_half_day = isset($post['leave_half_day']) ? $post['leave_half_day'] : 0;
		$prev_day = date('Y-m-d', strtotime($start_date . ' -1 day'));
		$next_day = date('Y-m-d', strtotime($end_date . ' +1 day'));
		$year = date('Y', strtotime($start_date));

		// --------------------------------------------------
		// 1. EMPTY CHECK
		// --------------------------------------------------
		if (empty($start_date) || empty($end_date)) {
			return ['status' => false, 'message' => 'Start and end date required'];
		}
		// --------------------------------------------------
		// 2. DATE ORDER CHECK (LOGICAAL CHECK)
		// --------------------------------------------------
		if ($start_date > $end_date) {
			return ['status' => false, 'message' => 'Start date must be less than end date'];
		}

		// --------------------------------------------------
		// 3. HOLIDAY / OFF DAY CONTINUITY CHECK (PREV)
		// --------------------------------------------------
		$prev_st = $this->check_off_day_prev($prev_day, 'xin_holioff_days');
		if ($prev_st['status']) {
			$leave = $this->check_prev_leave_apply($prev_st['date'], $employee_id);
			if (!empty($leave)) {
				$new_start = date('Y-m-d', strtotime($leave->applyed_to_date . ' +1 day'));
				return ['status' => false, 'message' => 'Start leave from ' . $new_start];
			}
		}
		// --------------------------------------------------
		// 4. HOLIDAY / OFF DAY CONTINUITY CHECK (NEXT)
		// --------------------------------------------------
		$next_st = $this->check_off_day_next($next_day, 'xin_holioff_days');
		if ($next_st['status']) {
			$nxt = date('Y-m-d', strtotime($next_st['date'] . ' +1 day'));
			$leave = $this->check_next_leave_apply($nxt, $employee_id);
			if (!empty($leave)) {
				return ['status' => false, 'message' => 'End leave properly before ' . $next_st['date']];
			}
		}
		// --------------------------------------------------
		// 5. HOLIDAY TABLE CONTINUITY (PREV)
		// --------------------------------------------------
		$prev_st = $this->check_off_day_prev($prev_day, 'xin_holidays');
		if ($prev_st['status']) {
			$leave = $this->check_prev_leave_apply($prev_st['date'], $employee_id);
			if (!empty($leave)) {
				$new_start = date('Y-m-d', strtotime($leave->applyed_to_date . ' +1 day'));
				return ['status' => false, 'message' => 'Start leave from ' . $new_start];
			}
		}
		// --------------------------------------------------
		// 6. HOLIDAY TABLE CONTINUITY (NEXT)
		// --------------------------------------------------
		$next_st = $this->check_off_day_next($next_day, 'xin_holidays');
		if ($next_st['status']) {
			$nxt = date('Y-m-d', strtotime($next_st['date'] . ' +1 day'));
			$leave = $this->check_next_leave_apply($nxt, $employee_id);
			if (!empty($leave)) {
				return ['status' => false, 'message' => 'End leave before ' . $next_st['date']];
			}
		}
		// --------------------------------------------------
		// 7. BACKDATED LEAVE LIMIT (3 DAYS RULE)
		// --------------------------------------------------
		if ($end_date <= date('Y-m-d', strtotime('-4 day')) && $role_id == 3) {
			return ['status' => false, 'message' => 'Cannot apply leave after 3 days past date'];
		}
		// --------------------------------------------------
		// 8. LEAVE TYPE REQUIRED
		// --------------------------------------------------
		if (empty($leave_type_id)) {
			return ['status' => false, 'message' => 'Leave type required'];
		}
		// --------------------------------------------------
		// 9. DUPLICATE LEAVE OVERLAP CHECK (IMPORTANT)
		// --------------------------------------------------
		$this->db->where('status !=', 3);
		$this->db->where('employee_id', $employee_id);
		$this->db->where('from_date <=', $end_date);
		$this->db->where('to_date >=', $start_date);
		if ($is_edit) {
			$this->db->where('leave_id !=', $leave_id);
		}
		$exists = $this->db->get('xin_leave_applications')->row();
		if (!empty($exists)) {
			return ['status' => false, 'message' => 'Leave date already exists'];
		}
		// --------------------------------------------------
		// 10. HALF DAY LOGIC
		// --------------------------------------------------
		$half_day = (!empty($leave_half_day) && $leave_half_day == 1) ? 1 : 0;
		$start = new DateTime($start_date);
		$end   = new DateTime($end_date);
		$diff  = $start->diff($end);
		$no_of_days = $diff->days + 1;
		if ($half_day && $no_of_days > 1) {
			return ['status' => false, 'message' => 'Half day only for single date'];
		}
		if ($half_day) {
			$no_of_days = 0.5;
		}
		// --------------------------------------------------
		// 12. check leave balance
		// --------------------------------------------------
		$emp_leave = $this->db->where('emp_id', $employee_id)->where('year', $year)->get('leave_balanace')->row();
		if (!empty($emp_leave)) {
			if ($this->input->post('leave_type') == 2) {
				$type_name = " Sick leave";
				if ($emp_leave->sl_balanace < $no_of_days) {
					return ['status' => false, 'message' => 'You have only '.$emp_leave->sl_balanace.$type_name.' left.'];
				}
			} else {
				$type_name = " Earn leave";
				if ($emp_leave->el_balanace < $no_of_days) {
					return ['status' => false, 'message' => 'You have only '.$emp_leave->el_balanace.$type_name.' left.'];
				}
			}
		} else {
			return ['status' => false, 'message' => 'Please contact with hr'];
		}
		// --------------------------------------------------
		// 13. check employee leave enabled
		// --------------------------------------------------
		$emp = $this->db->where('user_id', $employee_id)->get('xin_employees')->row();
		if ($emp->is_leave_on != 1) {
			return ['status' => false, 'message' => 'Please contact with hr'];
		}
		// --------------------------------------------------
		// 14. check employee leave effective
		// --------------------------------------------------
		if (strtotime($emp->leave_effective) > strtotime($start_date)) {
			return ['status' => false, 'message' => 'You will not be able to apply leave before '.$emp->leave_effective];
		}
		// --------------------------------------------------
		// 15. LEAVE HALF DAY VALIDATION
		// --------------------------------------------------
		if ($half_day == 1) {
			$get_day_attn = $this->Timesheet_model->attendance_first_in_check($employee_id, $start_date)->row();
			$status = !empty($get_day_attn) ? $get_day_attn->status : 'Absent';
			$production = !empty($get_day_attn) ? $get_day_attn->production : 0;

			$is_valid = ($status == 'HalfDay' && $production > 120 && $production < 360) || ($status == 'Absent' && $production == 0);
			if (!$is_valid) {
				if ($status == 'HalfDay') {
					$message = 'Half Day leave requires production between 121 and 359 minutes.';
				} elseif ($status == 'Absent') {
					$message = 'Half Day leave is applicable for absent day only when production is 0.';
				} else {
					$message = "Half Day leave is not applicable for {$status} attendance record.";
				}
				return ['status' => false, 'message' => $message];
			}
		} else {
			// --------------------------------------------------
			// 16. LEAVE FULL DAY VALIDATION
			// --------------------------------------------------
			$input_date = $start_date;
			while (strtotime($input_date) <= strtotime($end_date)) {
				$get_day_attn = $this->Timesheet_model->attendance_first_in_check($employee_id, $input_date)->row();
				$status = !empty($get_day_attn) ? $get_day_attn->status : 'Absent';
				$production = !empty($get_day_attn) ? $get_day_attn->production : 0;

				$is_valid = ($status == 'Absent') || ($status == 'HalfDay' && $production < 120);
				if (!$is_valid) {
					if ($status == 'HalfDay') {
						$message = 'Full Day leave cannot be applied because HalfDay production is 120 or more.';
					} else {
						$message = "Full Day leave cannot be applied on {$status} day.";
					}
					return ['status' => false, 'message' => $message];
				}
				$input_date = date('Y-m-d', strtotime($input_date . ' +1 day'));
			}
		}

		return [
			'status'     => true,
			'no_of_days' => $no_of_days,
			'half_day'   => $half_day,
		];
	}

    public function leave_delete()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;
            $id = $this->input->post('leave_id');

            if (empty($id)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required fields',
                    'data' => [],
                ], 404);
                exit();
            }

            $this->db->where('employee_id', $userid);
            $this->db->where('leave_id', $id);
            $leave_data = $this->db->get('xin_leave_applications')->row();

            if (empty($leave_data)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Leave Not Found',
                    'data' => [],
                ], 404);
                exit();
            }

			$data = array(
				'service_id' => $id,
				'type' => 'leave',
				'activity_json' => json_encode($leave_data),
				'created_at' => date('Y-m-d H:i:s'),
				'created_by' => $userid
			);
			$this->db->insert('xin_activity_log', $data);

            $this->db->where('leave_id', $id);
            $this->db->where('employee_id', $userid);
            $this->db->delete('xin_leave_applications');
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

    public function emp_applied_leave()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;

            $extra_result = $this->db->select('user_id')
                ->from('xin_employees')
                ->where('lead_user_id', $userid)
                ->get()
                ->result_array();

            $extra = array_column($extra_result, 'user_id');
            $f1_date = date('Y-m-d', strtotime('-1 year'));
            $results = array();
            if (!empty($extra)) {
                $results = $this->db->select('xin_leave_applications.*, xin_employees.first_name, xin_employees.last_name')
                            ->from('xin_leave_applications')
                            ->join('xin_employees', 'xin_employees.user_id = xin_leave_applications.employee_id', 'LEFT')
                            ->where_in('xin_employees.status', [1,4,5])
                            ->where_in('xin_leave_applications.employee_id', $extra)
                            ->where('xin_leave_applications.from_date >=', $f1_date) // 🔥 same fix এখানে
                            ->order_by('xin_leave_applications.leave_id', 'DESC')
                            ->get()
                            ->result();
            }

            $this->api_return([
                'status' => true,
                'message' => 'successful',
                'data' => $results,
            ], 200);

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'Unauthorized User',
                'data' => [],
            ], 401);
        }
    }

    function update_emp_applied_leave() {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $userid = $user_data->user_id;
            $id = $this->input->post('leave_id');
            $comments = $this->input->post('comments');

            if (empty($id)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required leave id fields',
                    'data' => [],
                ], 404);
                exit();
            }

            if (empty($comments)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Missing required comments fields',
                    'data' => [],
                ], 404);
                exit();
            }

            $this->db->where('leave_id', $id);
            $leave_data = $this->db->get('xin_leave_applications')->row();
            if (empty($leave_data)) {
                $this->api_return([
                    'status' => false,
                    'message' => 'Leave Not Found',
                    'data' => [],
                ], 404);
                exit();
            }

            $this->db->where('leave_id', $id);
            $this->db->update('xin_leave_applications', ['team_lead_comment' => $comments]);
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

    //  validation helping functions
	function check_off_day_prev($date, $table)
	{
		$check = $this->db->where('start_date', $date)->get($table)->row();
		if (empty($check)) {
			return [
				'status' => false,
				'date'   => $date
			];
		}
		while (true) {
			$date = date('Y-m-d', strtotime($date . ' -1 day'));
			$check = $this->db->where('start_date', $date)->get($table)->row();
			if (empty($check)) {
				return [
					'status' => true,
					'date'   => $date
				];
			}
		}
	}
	function check_prev_leave_apply($date, $emp)
	{
		$this->db->where('applyed_to_date', $date)->where('employee_id', $emp)->where('status !=', 3);
		return $this->db->order_by('applyed_to_date', 'DESC')->get('xin_leave_applications')->row();
	}
	function check_off_day_next($date, $table)
	{
		// Check current date first
		$check = $this->db->where('start_date', $date)->get($table)->row();
		if (empty($check)) {
			return [
				'status' => false,
				'date'   => $date
			];
		}

		while (true) {
			$date = date('Y-m-d', strtotime($date . ' +1 day'));
			$check = $this->db->where('start_date', $date)->get($table)->row();
			if (empty($check)) {
				return [
					'status' => true,
					'date'   => $date
				];
			}
		}
	}
	function check_next_leave_apply($date, $emp)
	{
		$this->db->where('applyed_from_date', $date)->where('employee_id', $emp)->where('status !=', 3);
		return $this->db->order_by('applyed_from_date', 'DESC')->get('xin_leave_applications')->row();
	}
}
