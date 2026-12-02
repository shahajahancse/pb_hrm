<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Doc_submission extends API_Controller {

	public function __construct() {
		parent::__construct();

		// Set Security Headers
		header("Access-Control-Allow-Origin: *");
		header("Access-Control-Allow-Headers: Authorization, Content-Type, X-Requested-With, Accept");
		header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
		header("X-Content-Type-Options: nosniff");
		header("X-Frame-Options: SAMEORIGIN");
		header("X-XSS-Protection: 1; mode=block");

		if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
			exit(0);
		}

		$this->load->model("Xin_model");
		$this->load->model("Doc_submission_model");
		$this->load->helper(array('form', 'url', 'api_helper'));
	}

	/* Central Authentication Helper: Validates Token Header, Query Param, or Session */
	private function authenticate_user() {
		$authorization = $this->input->get_request_header('Authorization', TRUE);
		if (empty($authorization)) {
			$authorization = $this->input->get('token', TRUE) ?: $this->input->get('auth_token', TRUE);
		}

		if (!empty($authorization)) {
			$user_info = api_auth($authorization);
			if (isset($user_info['status']) && $user_info['status'] == true) {
				$user_obj = isset($user_info['user_info']) ? $user_info['user_info'] : NULL;
				return array(
					'user_id' => ($user_obj && isset($user_obj->user_id)) ? (int)$user_obj->user_id : 1,
					'role_id' => ($user_obj && isset($user_obj->user_role_id)) ? (int)$user_obj->user_role_id : 1,
					'info'    => $user_obj
				);
			}
		}

		// Fallback to active Web Session if token is absent
		$session = $this->session->userdata('username');
		if (!empty($session) && !empty($session['user_id'])) {
			return array(
				'user_id' => (int)$session['user_id'],
				'role_id' => isset($session['role_id']) ? (int)$session['role_id'] : (isset($session['user_role_id']) ? (int)$session['user_role_id'] : 1),
				'info'    => $session
			);
		}

		return false;
	}

	/* Helper function to get sanitized input data from POST, GET, or raw JSON body */
	private function get_request_data() {
		$post_data = $this->input->post(NULL, TRUE); // Enable XSS filtering
		if (empty($post_data)) {
			$raw_input = file_get_contents('php://input');
			$json_data = json_decode($raw_input, true);
			if (is_array($json_data)) {
				// Sanitize array recursively
				array_walk_recursive($json_data, function(&$value) {
					if (is_string($value)) {
						$value = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
					}
				});
				$post_data = $json_data;
			}
		}
		$get_data = $this->input->get(NULL, TRUE); // Enable XSS filtering
		return array_merge((array)$get_data, (array)$post_data);
	}

	/* Standardized Response Formatter */
	private function send_response($status = true, $message = '', $data = array(), $http_code = 200) {
		$response = array(
			'status'  => $status,
			'message' => $message,
			'data'    => $data
		);
		$this->api_return($response, $http_code);
	}

	/* =========================================================================
	   1. DASHBOARD API
	   ========================================================================= */

	public function dashboard() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$counts = $this->Doc_submission_model->get_dashboard_counts();
		$all_proposals = $this->Doc_submission_model->get_proposals();
		$upcoming_deadlines = $this->Doc_submission_model->get_upcoming_deadlines(15);
		$assignments = $this->Doc_submission_model->get_assignments();
		$comments = $this->Doc_submission_model->get_comments();
		$logs = $this->Doc_submission_model->get_logs(20);

		$data = array(
			'counts'             => $counts,
			'proposals'          => $all_proposals,
			'upcoming_deadlines' => $upcoming_deadlines,
			'assignments'        => $assignments,
			'comments'           => $comments,
			'logs'               => $logs
		);

		$this->send_response(true, 'Doc Submission Dashboard data fetched successfully.', $data);
	}

	/* =========================================================================
	   2. PROPOSAL TRACKING APIs (List, Details, Save/Update, Delete)
	   ========================================================================= */

	public function proposals() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$filters = array(
			'document_type' => !empty($req['doc_type']) ? $req['doc_type'] : (!empty($req['document_type']) ? $req['document_type'] : NULL),
			'status'        => !empty($req['status']) ? $req['status'] : NULL,
			'search'        => !empty($req['search']) ? $req['search'] : NULL,
			'client_name'   => !empty($req['client_name']) ? $req['client_name'] : NULL,
			'is_jv'         => isset($req['is_jv']) ? (int)$req['is_jv'] : NULL,
			'date_preset'   => !empty($req['date_preset']) ? $req['date_preset'] : NULL,
			'start_date'    => !empty($req['start_date']) ? $req['start_date'] : NULL,
			'end_date'      => !empty($req['end_date']) ? $req['end_date'] : NULL
		);

		$proposals = $this->Doc_submission_model->get_proposals($filters);
		$new_proposal_no = $this->Doc_submission_model->generate_proposal_no();

		$data = array(
			'proposals'       => $proposals,
			'new_proposal_no' => $new_proposal_no
		);

		$this->send_response(true, 'Proposals list fetched successfully.', $data);
	}

	public function proposal_details($id = NULL) {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		if (empty($id)) {
			$id = !empty($req['id']) ? (int)$req['id'] : (!empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0);
		} else {
			$id = (int)$id;
		}

		if ($id <= 0) {
			$this->send_response(false, 'Valid Proposal ID is required.', array(), 400);
			return;
		}

		$proposal = $this->Doc_submission_model->get_proposal_by_id($id);
		if (!$proposal) {
			$this->send_response(false, 'Proposal not found.', array(), 404);
			return;
		}

		$assignments = $this->Doc_submission_model->get_assignments($id);
		$comments    = $this->Doc_submission_model->get_comments($id);
		$documents   = $this->Doc_submission_model->get_documents($id);
		$logs        = $this->Doc_submission_model->get_logs(50, $id);
		$issues      = $this->Doc_submission_model->get_issues($id);

		if (!empty($proposal->file_name)) {
			$proposal->preview_url  = base_url('api/doc_submission/preview_file?proposal_id=' . $proposal->id);
			$proposal->download_url = base_url('api/doc_submission/download_file?proposal_id=' . $proposal->id);
		}

		// Add secure preview & download URLs to documents
		foreach ($documents as &$doc) {
			$doc->file_url     = base_url('uploads/documents/' . rawurlencode($doc->file_name));
			$doc->preview_url  = base_url('api/doc_submission/preview_file?doc_id=' . $doc->id);
			$doc->download_url = base_url('api/doc_submission/download_file?doc_id=' . $doc->id);
		}

		$data = array(
			'proposal'    => $proposal,
			'assignments' => $assignments,
			'comments'    => $comments,
			'documents'   => $documents,
			'issues'      => $issues,
			'logs'        => $logs
		);

		$this->send_response(true, 'Proposal details fetched successfully.', $data);
	}

	public function save_proposal() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();

		$project_title = !empty($req['project_title']) ? trim($req['project_title']) : '';
		$document_type = !empty($req['document_type']) ? trim($req['document_type']) : '';
		$client_name   = !empty($req['client_name']) ? trim($req['client_name']) : '';
		$submission_dt = !empty($req['submission_datetime']) ? $req['submission_datetime'] : '';
		$created_by    = $auth['user_id'];

		if (empty($project_title) || empty($document_type) || empty($client_name)) {
			$this->send_response(false, 'Please provide mandatory fields: project_title, document_type, and client_name.', array(), 400);
			return;
		}

		$file_name = NULL;
		if (!empty($_FILES['file_name']['name'])) {
			$file_name = $_FILES['file_name']['name'];
			$ex = pathinfo($file_name, PATHINFO_EXTENSION);
			$config['upload_path']   = './uploads/documents/';
			$config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|zip|rar|jpg|png|jpeg';
			$config['max_size']      = 51200; // 50MB max
			$config['file_name']     = 'doc_' . time() . '_' . rand(100, 999) . '.' . $ex;

			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, TRUE);
			}

			$this->load->library('upload', $config);
			if ($this->upload->do_upload('file_name')) {
				$file_data = $this->upload->data();
				$file_name = $file_data['file_name'];
			}
		}

		$id = !empty($req['id']) ? (int)$req['id'] : 0;
		if ($id > 0) {
			$existing = $this->Doc_submission_model->get_proposal_by_id($id);
			if (!$existing) {
				$this->send_response(false, 'Proposal to update not found.', array(), 404);
				return;
			}

			$update_data = array(
				'project_title'       => $project_title,
				'document_type'       => $document_type,
				'ministry'            => !empty($req['ministry']) ? $req['ministry'] : NULL,
				'division'            => !empty($req['division']) ? $req['division'] : NULL,
				'client_name'         => $client_name,
				'tender_ref_no'       => !empty($req['tender_ref_no']) ? $req['tender_ref_no'] : NULL,
				'tender_fee'          => !empty($req['tender_fee']) ? (float)$req['tender_fee'] : 0.00,
				'published_date'      => !empty($req['published_date']) ? $req['published_date'] : NULL,
				'submission_datetime' => !empty($submission_dt) ? date('Y-m-d H:i:s', strtotime($submission_dt)) : NULL,
				'submission_address'  => !empty($req['submission_address']) ? $req['submission_address'] : NULL,
				'contact_person'      => !empty($req['contact_person']) ? $req['contact_person'] : NULL,
				'contact_phone'       => !empty($req['contact_phone']) ? $req['contact_phone'] : NULL,
				'is_jv'               => !empty($req['is_jv']) ? 1 : 0,
				'jv_company'          => !empty($req['jv_company']) ? $req['jv_company'] : NULL,
				'priority'            => !empty($req['priority']) ? $req['priority'] : 'Medium',
				'remarks'             => !empty($req['remarks']) ? $req['remarks'] : NULL,
				'updated_at'          => date('Y-m-d H:i:s')
			);

			if (!empty($req['status'])) {
				$update_data['status'] = $req['status'];
			}
			if (isset($req['progress']) && $req['progress'] !== '') {
				$update_data['progress'] = max(0.00, min(100.00, (float)$req['progress']));
			}

			if (!empty($file_name)) {
				$update_data['file_name'] = $file_name;
			}

			$this->Doc_submission_model->update_proposal($id, $update_data);
			$this->Doc_submission_model->log_action($id, $created_by, 'UPDATE_PROPOSAL', '', 'Updated proposal specifications via API');

			$updated_proposal = $this->Doc_submission_model->get_proposal_by_id($id);
			$this->send_response(true, "Proposal {$existing->proposal_no} updated successfully.", array('proposal' => $updated_proposal));
			return;
		}

		$proposal_no = $this->Doc_submission_model->generate_proposal_no();

		$insert_data = array(
			'proposal_no'         => $proposal_no,
			'project_title'       => $project_title,
			'document_type'       => $document_type,
			'ministry'            => !empty($req['ministry']) ? $req['ministry'] : NULL,
			'division'            => !empty($req['division']) ? $req['division'] : NULL,
			'client_name'         => $client_name,
			'tender_ref_no'       => !empty($req['tender_ref_no']) ? $req['tender_ref_no'] : NULL,
			'tender_fee'          => !empty($req['tender_fee']) ? (float)$req['tender_fee'] : 0.00,
			'published_date'      => !empty($req['published_date']) ? $req['published_date'] : NULL,
			'submission_datetime' => !empty($submission_dt) ? date('Y-m-d H:i:s', strtotime($submission_dt)) : NULL,
			'submission_address'  => !empty($req['submission_address']) ? $req['submission_address'] : NULL,
			'contact_person'      => !empty($req['contact_person']) ? $req['contact_person'] : NULL,
			'contact_phone'       => !empty($req['contact_phone']) ? $req['contact_phone'] : NULL,
			'is_jv'               => !empty($req['is_jv']) ? 1 : 0,
			'jv_company'          => !empty($req['jv_company']) ? $req['jv_company'] : NULL,
			'priority'            => !empty($req['priority']) ? $req['priority'] : 'Medium',
			'progress'            => 0.00,
			'remaining_progress'  => 100.00,
			'status'              => !empty($req['status']) ? $req['status'] : 'Draft',
			'file_name'           => !empty($file_name) ? $file_name : NULL,
			'remarks'             => !empty($req['remarks']) ? $req['remarks'] : NULL,
			'created_by'          => $created_by,
			'created_at'          => date('Y-m-d H:i:s')
		);

		$insert_id = $this->Doc_submission_model->insert_proposal($insert_data);
		$this->Doc_submission_model->log_action($insert_id, $created_by, 'CREATE_PROPOSAL', '', $proposal_no);

		$new_proposal = $this->Doc_submission_model->get_proposal_by_id($insert_id);
		$this->send_response(true, "Proposal $proposal_no created successfully.", array('proposal' => $new_proposal), 201);
	}

	public function delete_proposal($id = NULL) {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		if (empty($id)) {
			$id = !empty($req['id']) ? (int)$req['id'] : (!empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0);
		} else {
			$id = (int)$id;
		}
		$user_id = $auth['user_id'];

		if ($id <= 0) {
			$this->send_response(false, 'Valid Proposal ID is required.', array(), 400);
			return;
		}

		$existing = $this->Doc_submission_model->get_proposal_by_id($id);
		if (!$existing) {
			$this->send_response(false, 'Proposal not found.', array(), 404);
			return;
		}

		$this->Doc_submission_model->delete_proposal($id);
		$this->Doc_submission_model->log_action($id, $user_id, 'DELETE_PROPOSAL', "ID $id", "Soft Deleted via API");

		$this->send_response(true, "Proposal {$existing->proposal_no} deleted successfully.");
	}

	/* =========================================================================
	   3. RESOURCE ALLOCATION & TIME TRACKING APIs
	   ========================================================================= */

	public function resource_allocation() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$proposal_id = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : NULL;

		$assignments = $this->Doc_submission_model->get_assignments($proposal_id);
		$proposals   = $this->Doc_submission_model->get_proposals();
		$employees   = $this->Doc_submission_model->get_employees();

		$data = array(
			'assignments' => $assignments,
			'proposals'   => $proposals,
			'employees'   => $employees
		);

		$this->send_response(true, 'Resource allocations fetched successfully.', $data);
	}

	public function save_assignment() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();

		$proposal_id    = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0;
		$employee_ids   = !empty($req['employee_id']) ? $req['employee_id'] : (!empty($req['employee_ids']) ? $req['employee_ids'] : NULL);
		$employee_roles = !empty($req['employee_roles']) ? $req['employee_roles'] : array();
		$remarks        = !empty($req['remarks']) ? trim($req['remarks']) : NULL;
		$user_id        = $auth['user_id'];

		if ($proposal_id <= 0 || empty($employee_ids)) {
			$this->send_response(false, 'proposal_id and employee_id(s) are required.', array(), 400);
			return;
		}

		if (!is_array($employee_ids)) {
			$employee_ids = array($employee_ids);
		}

		$assigned_count = 0;
		foreach ($employee_ids as $emp_id) {
			$emp_id = (int)$emp_id;
			if ($emp_id > 0) {
				$emp_role_str = '';
				if (is_array($employee_roles) && isset($employee_roles[$emp_id])) {
					$ind_val = $employee_roles[$emp_id];
					if (is_array($ind_val)) {
						$emp_role_str = implode(', ', array_filter($ind_val));
					} else if (!empty($ind_val)) {
						$emp_role_str = trim($ind_val);
					}
				}

				if (empty($emp_role_str)) {
					$emp_role_str = 'Member';
				}

				$data = array(
					'proposal_id'   => $proposal_id,
					'employee_id'   => $emp_id,
					'role'          => $emp_role_str,
					'assigned_date' => date('Y-m-d H:i:s'),
					'remarks'       => $remarks
				);
				$this->Doc_submission_model->insert_assignment($data);
				$assigned_count++;
			}
		}

		$this->Doc_submission_model->log_action($proposal_id, $user_id, 'ASSIGN_RESOURCE', '', "$assigned_count employee(s) assigned via API");
		$assignments = $this->Doc_submission_model->get_assignments($proposal_id);

		$this->send_response(true, "$assigned_count resource(s) assigned successfully.", array('assignments' => $assignments), 201);
	}

	public function start_work() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$assignment_id = !empty($req['assignment_id']) ? (int)$req['assignment_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);

		if ($assignment_id <= 0) {
			$this->send_response(false, 'Valid assignment_id is required.', array(), 400);
			return;
		}

		$success = $this->Doc_submission_model->start_session_timer($assignment_id);
		$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);

		if ($success) {
			$this->send_response(true, 'Work timer session started.', array('assignment' => $assignment));
		} else {
			$this->send_response(false, 'A work session timer is already running for this assignment.', array('assignment' => $assignment), 400);
		}
	}

	public function end_work() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$assignment_id = !empty($req['assignment_id']) ? (int)$req['assignment_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);
		$remarks = !empty($req['session_remarks']) ? trim($req['session_remarks']) : (!empty($req['remarks']) ? trim($req['remarks']) : '');

		if ($assignment_id <= 0) {
			$this->send_response(false, 'Valid assignment_id is required.', array(), 400);
			return;
		}

		$minutes = $this->Doc_submission_model->stop_session_timer($assignment_id, $remarks);
		$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);

		if ($minutes !== FALSE) {
			$this->send_response(true, "Work session paused & recorded ($minutes mins spent).", array('minutes' => $minutes, 'assignment' => $assignment));
		} else {
			$this->send_response(false, 'No active running work session found for this assignment.', array('assignment' => $assignment), 400);
		}
	}

	public function complete_work() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$assignment_id = !empty($req['assignment_id']) ? (int)$req['assignment_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);

		if ($assignment_id <= 0) {
			$this->send_response(false, 'Valid assignment_id is required.', array(), 400);
			return;
		}

		$this->Doc_submission_model->complete_assignment($assignment_id);
		$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);

		$this->send_response(true, 'Task assignment marked as Completed.', array('assignment' => $assignment));
	}

	public function reopen_work() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$assignment_id = !empty($req['assignment_id']) ? (int)$req['assignment_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);

		if ($assignment_id <= 0) {
			$this->send_response(false, 'Valid assignment_id is required.', array(), 400);
			return;
		}

		$this->Doc_submission_model->reopen_assignment($assignment_id);
		$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);

		$this->send_response(true, 'Task assignment re-opened for new work triggers.', array('assignment' => $assignment));
	}

	public function get_time_logs() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$assignment_id = !empty($req['assignment_id']) ? (int)$req['assignment_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);

		if ($assignment_id <= 0) {
			$this->send_response(false, 'Valid assignment_id is required.', array(), 400);
			return;
		}

		$logs = $this->Doc_submission_model->get_time_logs($assignment_id);
		$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);

		$data = array(
			'logs'           => $logs,
			'total_minutes'  => $assignment ? (int)$assignment->total_minutes : 0,
			'formatted_time' => $assignment ? $assignment->formatted_time : '0m'
		);

		$this->send_response(true, 'Session time logs history fetched.', $data);
	}

	public function delete_time_log() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$log_id = !empty($req['log_id']) ? (int)$req['log_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);

		if ($log_id <= 0) {
			$this->send_response(false, 'Valid log_id is required.', array(), 400);
			return;
		}

		$log = $this->db->where('id', $log_id)->get('proposal_time_logs')->row();
		$assignment_id = $log ? $log->assignment_id : NULL;

		$success = $this->Doc_submission_model->delete_time_log($log_id);
		$assignment = $assignment_id ? $this->Doc_submission_model->get_assignment_by_id($assignment_id) : NULL;

		if ($success) {
			$this->send_response(true, 'Session trigger log deleted.', array('assignment' => $assignment));
		} else {
			$this->send_response(false, 'Log entry not found.', array(), 404);
		}
	}

	/* =========================================================================
	   4. WORK PROGRESS APIs (List & Progress % Updates)
	   ========================================================================= */

	public function work_progress() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$proposals = $this->Doc_submission_model->get_proposals();
		$this->send_response(true, 'Work progress dashboard list fetched.', array('proposals' => $proposals));
	}

	public function update_progress() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$proposal_id = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);
		$progress    = isset($req['progress']) ? max(0.00, min(100.00, (float)$req['progress'])) : NULL;
		$status      = !empty($req['status']) ? trim($req['status']) : NULL;
		$user_id     = $auth['user_id'];
		$remarks     = !empty($req['remarks']) ? trim($req['remarks']) : '';

		if ($proposal_id <= 0 || $progress === NULL) {
			$this->send_response(false, 'proposal_id and progress % (0-100) are required.', array(), 400);
			return;
		}

		$data = array('progress' => $progress);
		if (!empty($status)) {
			$data['status'] = $status;
		}

		$this->Doc_submission_model->update_proposal($proposal_id, $data);
		$this->Doc_submission_model->log_action($proposal_id, $user_id, 'UPDATE_PROGRESS', '', "Progress updated to $progress% via API", $remarks);

		$updated_proposal = $this->Doc_submission_model->get_proposal_by_id($proposal_id);
		$this->send_response(true, 'Progress & Status updated successfully.', array('proposal' => $updated_proposal));
	}

	/* =========================================================================
	   5. COMMUNICATION LOG APIs (List, Save/Update, Delete)
	   ========================================================================= */

	public function communication_log() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$proposal_id = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : NULL;

		$comments  = $this->Doc_submission_model->get_comments($proposal_id);
		$proposals = $this->Doc_submission_model->get_proposals();

		$data = array(
			'comments'  => $comments,
			'proposals' => $proposals
		);

		$this->send_response(true, 'Communication & follow-up logs fetched.', $data);
	}

	public function save_comment() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();

		$id           = !empty($req['id']) ? (int)$req['id'] : (!empty($req['comment_id']) ? (int)$req['comment_id'] : 0);
		$proposal_id  = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0;
		$comment_type = !empty($req['comment_type']) ? trim($req['comment_type']) : 'Internal';
		$comments     = !empty($req['comments']) ? trim($req['comments']) : '';
		$user_id      = $auth['user_id'];
		$next_date    = !empty($req['next_followup_date']) ? $req['next_followup_date'] : NULL;

		if ($proposal_id <= 0 || empty($comments)) {
			$this->send_response(false, 'proposal_id and comments text are required.', array(), 400);
			return;
		}

		$data = array(
			'proposal_id'        => $proposal_id,
			'employee_id'        => $user_id,
			'comment_type'       => $comment_type,
			'comments'           => $comments,
			'next_followup_date' => $next_date
		);

		if ($id > 0) {
			$this->Doc_submission_model->update_comment($id, $data);
			$this->Doc_submission_model->log_action($proposal_id, $user_id, 'UPDATE_COMMENT', "ID $id", $comment_type);
			$msg = 'Follow-up log updated successfully.';
		} else {
			$data['created_at'] = date('Y-m-d H:i:s');
			$id = $this->Doc_submission_model->insert_comment($data);
			$this->Doc_submission_model->log_action($proposal_id, $user_id, 'ADD_COMMENT', '', $comment_type);
			$msg = 'Follow-up log saved successfully.';
		}

		$all_comments = $this->Doc_submission_model->get_comments($proposal_id);
		$this->send_response(true, $msg, array('comments' => $all_comments), 200);
	}

	public function delete_comment() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$id = !empty($req['id']) ? (int)$req['id'] : (!empty($req['comment_id']) ? (int)$req['comment_id'] : 0);
		$user_id = $auth['user_id'];

		if ($id <= 0) {
			$this->send_response(false, 'Valid Comment ID is required.', array(), 400);
			return;
		}

		$this->Doc_submission_model->delete_comment($id);
		$this->Doc_submission_model->log_action($id, $user_id, 'DELETE_COMMENT', "ID $id", "Deleted comment via API");

		$this->send_response(true, 'Communication log deleted successfully.');
	}

	/* =========================================================================
	   6. DOCS & NOTICE MANAGEMENT APIs (List, Upload, Delete)
	   ========================================================================= */

	public function notice_management() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$proposal_id = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : NULL;

		$documents = $this->Doc_submission_model->get_documents($proposal_id);
		$proposals = $this->Doc_submission_model->get_proposals();

		foreach ($documents as &$doc) {
			$doc->file_url = base_url('uploads/documents/' . rawurlencode($doc->file_name));
		}

		$data = array(
			'documents' => $documents,
			'proposals' => $proposals
		);

		$this->send_response(true, 'Documents & notices fetched successfully.', $data);
	}

	public function upload_document() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();

		$proposal_id   = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0;
		$document_type = !empty($req['document_type']) ? trim($req['document_type']) : 'Other';
		$user_id       = $auth['user_id'];

		if ($proposal_id <= 0) {
			$this->send_response(false, 'Valid proposal_id is required.', array(), 400);
			return;
		}

		if (empty($_FILES['file']['name'])) {
			$this->send_response(false, 'Please choose a file to upload.', array(), 400);
			return;
		}

		// Security Check 1: File Extension Blacklisting (Block PHP/executable scripts)
		$original_filename = $_FILES['file']['name'];
		$file_ext = strtolower(pathinfo($original_filename, PATHINFO_EXTENSION));

		$forbidden_extensions = array(
			'php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'exe', 'sh', 'bat',
			'cmd', 'cgi', 'pl', 'htaccess', 'js', 'vbs', 'py', 'asp', 'aspx'
		);

		if (in_array($file_ext, $forbidden_extensions)) {
			$this->send_response(false, 'Security Alert: Uploading executable or script file types is strictly prohibited.', array(), 400);
			return;
		}

		// Security Check 2: Strict Extension Whitelisting
		$allowed_extensions = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip', 'rar', 'jpg', 'jpeg', 'png', 'csv', 'txt');
		if (!in_array($file_ext, $allowed_extensions)) {
			$this->send_response(false, 'Invalid file format. Allowed formats: PDF, DOC, DOCX, XLS, XLSX, ZIP, RAR, JPG, PNG, CSV, TXT.', array(), 400);
			return;
		}

		$upload_dir = './uploads/documents/';
		if (!is_dir($upload_dir)) {
			@mkdir($upload_dir, 0755, TRUE);
			@file_put_contents($upload_dir . 'index.html', '<html><head><title>403 Forbidden</title></head><body>Directory access forbidden</body></html>');
		}

		// Security Check 3: Random, unguessable file name (prevents Shell Uploads & File Overwrites)
		if (function_exists('random_bytes')) {
			$random_hex = bin2hex(random_bytes(8));
		} elseif (function_exists('openssl_random_pseudo_bytes')) {
			$random_hex = bin2hex(openssl_random_pseudo_bytes(8));
		} else {
			$random_hex = substr(md5(uniqid(mt_rand(), true)), 0, 16);
		}
		$random_filename = 'doc_' . date('Ymd_His') . '_' . $random_hex;

		$config['upload_path']   = $upload_dir;
		$config['allowed_types'] = implode('|', $allowed_extensions);
		$config['max_size']      = 51200; // 50MB max
		$config['file_name']     = $random_filename;

		$this->load->library('upload', $config);

		if ($this->upload->do_upload('file')) {
			$file_data = $this->upload->data();
			$data = array(
				'proposal_id'    => $proposal_id,
				'document_type'  => $document_type,
				'file_name'      => $file_data['file_name'],
				'original_name'  => htmlspecialchars($original_filename, ENT_QUOTES, 'UTF-8'),
				'file_size'      => $file_data['file_size'],
				'file_extension' => '.' . $file_ext,
				'uploaded_by'    => $user_id,
				'uploaded_at'    => date('Y-m-d H:i:s')
			);

			$doc_id = $this->Doc_submission_model->insert_document($data);
			$this->Doc_submission_model->log_action($proposal_id, $user_id, 'UPLOAD_DOCUMENT', '', $file_data['file_name']);

			$data['id'] = $doc_id;
			$data['file_url'] = base_url('uploads/documents/' . rawurlencode($file_data['file_name']));

			$this->send_response(true, 'Document uploaded successfully.', array('document' => $data), 201);
		} else {
			$this->send_response(false, strip_tags($this->upload->display_errors()), array(), 400);
		}
	}

	public function delete_document() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$id = !empty($req['id']) ? (int)$req['id'] : (!empty($req['document_id']) ? (int)$req['document_id'] : 0);
		$user_id = $auth['user_id'];

		if ($id <= 0) {
			$this->send_response(false, 'Valid Document ID is required.', array(), 400);
			return;
		}

		$doc = $this->Doc_submission_model->get_document_by_id($id);
		if ($doc) {
			// Security Check: Path Traversal Protection
			$clean_filename = basename($doc->file_name);
			$target_dir     = realpath('./uploads/documents');
			$full_file_path = realpath('./uploads/documents/' . $clean_filename);

			if ($full_file_path && $target_dir && strpos($full_file_path, $target_dir) === 0 && file_exists($full_file_path)) {
				@unlink($full_file_path);
			}

			$this->Doc_submission_model->delete_document($id);
			$this->Doc_submission_model->log_action($doc->proposal_id, $user_id, 'DELETE_DOCUMENT', $clean_filename, "Deleted document ID $id via API");
			$this->send_response(true, 'Document file deleted successfully.');
		} else {
			$this->send_response(false, 'Document record not found.', array(), 404);
		}
	}

	/* =========================================================================
	   7. ADVANCED REPORTS API
	   ========================================================================= */

	public function advanced_reports() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$filters = array(
			'document_type' => !empty($req['doc_type']) ? $req['doc_type'] : (!empty($req['document_type']) ? $req['document_type'] : NULL),
			'status'        => !empty($req['status']) ? $req['status'] : NULL,
			'search'        => !empty($req['search']) ? $req['search'] : NULL,
			'client_name'   => !empty($req['client_name']) ? $req['client_name'] : NULL,
			'date_preset'   => !empty($req['date_preset']) ? $req['date_preset'] : NULL,
			'start_date'    => !empty($req['start_date']) ? $req['start_date'] : NULL,
			'end_date'      => !empty($req['end_date']) ? $req['end_date'] : NULL
		);

		$proposals = $this->Doc_submission_model->get_proposals($filters);
		$dashboard_counts = $this->Doc_submission_model->get_dashboard_counts();

		// Calculate aggregated metrics
		$total_tender_fee = 0;
		$status_breakdown = array();
		$doc_type_breakdown = array();

		foreach ($proposals as $p) {
			$total_tender_fee += (float)$p->tender_fee;

			$st = $p->status ?: 'Draft';
			if (!isset($status_breakdown[$st])) { $status_breakdown[$st] = 0; }
			$status_breakdown[$st]++;

			$dt = $p->document_type ?: 'General';
			if (!isset($doc_type_breakdown[$dt])) { $doc_type_breakdown[$dt] = 0; }
			$doc_type_breakdown[$dt]++;
		}

		$data = array(
			'summary_counts'     => $dashboard_counts,
			'total_proposals'    => count($proposals),
			'total_tender_fee'   => number_format($total_tender_fee, 2, '.', ''),
			'status_breakdown'   => $status_breakdown,
			'doc_type_breakdown' => $doc_type_breakdown,
			'proposals'          => $proposals
		);

		$this->send_response(true, 'Advanced reports data fetched successfully.', $data);
	}

	/* =========================================================================
	   8. DOC TYPE BASE REPORT API
	   ========================================================================= */

	public function doc_type_report($type_slug = NULL) {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();

		// Priority for document type slug: URL parameter > Request data > Default ('rfp')
		if (empty($type_slug)) {
			if (!empty($req['type_slug'])) {
				$type_slug = $req['type_slug'];
			} elseif (!empty($req['doc_type_slug'])) {
				$type_slug = $req['doc_type_slug'];
			} elseif (!empty($req['type'])) {
				$type_slug = $req['type'];
			} elseif (!empty($req['doc_type'])) {
				$type_slug = $req['doc_type'];
			} elseif (!empty($req['document_type'])) {
				$type_slug = $req['document_type'];
			} else {
				$type_slug = 'rfp';
			}
		}

		$type_map = array(
			'rfp'      => 'RFP',
			'eoi'      => 'EOI',
			'rfq'      => 'RFQ',
			'tender'   => 'Tender',
			'egp'      => 'e-GP',
			'ui'       => 'UI',
			'design'   => 'Design',
			'ui_ux'    => 'UI/UX',
			'proposal' => 'Proposal',
			'amc'      => 'AMC',
			'general'  => 'General'
		);

		$selected_slug = strtolower(trim($type_slug));
		$doc_type_name = isset($type_map[$selected_slug]) ? $type_map[$selected_slug] : (in_array(strtoupper($selected_slug), $type_map) ? strtoupper($selected_slug) : 'RFP');

		$start_date = !empty($req['start_date']) ? $req['start_date'] : NULL;
		$end_date   = !empty($req['end_date']) ? $req['end_date'] : NULL;
		$member_id  = !empty($req['member_id']) ? (int)$req['member_id'] : NULL;
		$status     = !empty($req['status']) ? $req['status'] : NULL;
		$active_tab = !empty($req['tab']) ? $req['tab'] : (!empty($req['mode']) ? $req['mode'] : 'all');

		$page_in = NULL;
		if (isset($req['page']) && $req['page'] !== '') {
			$page_in = $req['page'];
		} elseif (isset($req['p']) && $req['p'] !== '') {
			$page_in = $req['p'];
		} elseif (isset($req['page_no']) && $req['page_no'] !== '') {
			$page_in = $req['page_no'];
		}
		$page = max(1, (int)($page_in !== NULL ? $page_in : 1));

		$per_page_in = NULL;
		if (isset($req['limit']) && $req['limit'] !== '') {
			$per_page_in = $req['limit'];
		} elseif (isset($req['per_page']) && $req['per_page'] !== '') {
			$per_page_in = $req['per_page'];
		} elseif (isset($req['page_size']) && $req['page_size'] !== '') {
			$per_page_in = $req['page_size'];
		}

		if ($per_page_in === 'all' || $per_page_in === '0' || $per_page_in === 0) {
			$per_page = 0;
		} elseif ($per_page_in !== NULL) {
			$per_page = max(1, (int)$per_page_in);
		} else {
			$per_page = 10;
		}

		if ($auth['role_id'] == 3 && empty($member_id)) {
			$member_id = $auth['user_id'];
		}

		$base_filters = array(
			'document_type' => $doc_type_name,
			'status'        => $status,
			'start_date'    => $start_date,
			'end_date'      => $end_date,
			'member_id'     => $member_id
		);

		// Accurate DB Counts
		$count_all     = $this->Doc_submission_model->count_proposals_by_mode($base_filters, NULL);
		$count_online  = $this->Doc_submission_model->count_proposals_by_mode($base_filters, 'Online');
		$count_offline = $this->Doc_submission_model->count_proposals_by_mode($base_filters, 'Offline');

		$limit  = ($per_page > 0) ? $per_page : NULL;
		$offset = ($limit > 0) ? ($page - 1) * $limit : 0;

		$all_proposals     = $this->Doc_submission_model->get_proposals_by_mode($base_filters, NULL, $limit, $offset);
		$online_proposals  = $this->Doc_submission_model->get_proposals_by_mode($base_filters, 'Online', $limit, $offset);
		$offline_proposals = $this->Doc_submission_model->get_proposals_by_mode($base_filters, 'Offline', $limit, $offset);
		$employees         = $this->Doc_submission_model->get_bde_employees();

		if ($active_tab === 'online') {
			$total_records    = $count_online;
			$active_proposals = $online_proposals;
		} else if ($active_tab === 'offline') {
			$total_records    = $count_offline;
			$active_proposals = $offline_proposals;
		} else {
			$total_records    = $count_all;
			$active_proposals = $all_proposals;
		}

		$total_pages   = ($limit > 0) ? max(1, (int)ceil($total_records / $limit)) : 1;
		$has_next_page = ($limit > 0) ? ($page < $total_pages) : false;
		$has_prev_page = ($page > 1);

		$data = array(
			'doc_type_slug'    => $selected_slug,
			'doc_type_name'    => $doc_type_name,
			'type_map'         => $type_map,
			'pagination'       => array(
				'current_page'  => $page,
				'per_page'      => $per_page > 0 ? $per_page : $total_records,
				'total_records' => $total_records,
				'total_pages'   => $total_pages,
				'has_next_page' => $has_next_page,
				'has_prev_page' => $has_prev_page
			),
			'filters'          => array(
				'status'     => $status,
				'start_date' => $start_date,
				'end_date'   => $end_date,
				'member_id'  => $member_id,
				'active_tab' => $active_tab,
				'page'       => $page,
				'limit'      => $per_page > 0 ? $per_page : 'all',
				'per_page'   => $per_page > 0 ? $per_page : 'all'
			),
			'counts'           => array(
				'all'     => $count_all,
				'online'  => $count_online,
				'offline' => $count_offline
			),
			'proposals'        => $active_proposals,
			'all_proposals'    => $all_proposals,
			'online_proposals' => $online_proposals,
			'offline_proposals'=> $offline_proposals,
			'employees'        => $employees
		);

		$this->send_response(true, 'Doc. Type Base Report (' . $doc_type_name . ') fetched successfully.', $data);
	}

	/* =========================================================================
	   9. SECURE FILE PREVIEW & DOWNLOAD APIs
	   ========================================================================= */

	/* Secure File Preview API (Renders inline image / PDF / document preview) */
	public function preview_file($file_name = NULL) {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid token or session required for file preview.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		if (empty($file_name)) {
			$file_name = !empty($req['file_name']) ? $req['file_name'] : (!empty($req['file']) ? $req['file'] : NULL);
		}

		$doc_id = !empty($req['doc_id']) ? (int)$req['doc_id'] : (!empty($req['document_id']) ? (int)$req['document_id'] : 0);
		$proposal_id = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0;

		$original_title = NULL;

		if ($doc_id > 0) {
			$doc = $this->Doc_submission_model->get_document_by_id($doc_id);
			if ($doc) {
				$file_name = $doc->file_name;
				$original_title = $doc->original_name ?: $doc->file_name;
				$proposal_id = $doc->proposal_id;
			}
		} else if ($proposal_id > 0 && empty($file_name)) {
			$proposal = $this->Doc_submission_model->get_proposal_by_id($proposal_id);
			if ($proposal && !empty($proposal->file_name)) {
				$file_name = $proposal->file_name;
				$original_title = $proposal->file_name;
			}
		}

		if (empty($file_name)) {
			$this->send_response(false, 'Valid file_name, doc_id, or proposal_id is required for preview.', array(), 400);
			return;
		}

		// Security Check: Path Traversal Protection
		$clean_name = basename($file_name);
		$upload_dir = realpath('./uploads/documents');
		$file_path  = realpath('./uploads/documents/' . $clean_name);

		if (!$file_path || !$upload_dir || strpos($file_path, $upload_dir) !== 0 || !file_exists($file_path)) {
			$this->send_response(false, 'Requested file not found or path is invalid.', array(), 404);
			return;
		}

		// Security Authorization Check for Role ID 3 (Employee)
		if ($auth['role_id'] == 3 && $proposal_id > 0) {
			$is_assigned = $this->db->where('proposal_id', $proposal_id)
				->where('employee_id', $auth['user_id'])
				->get('proposal_assignments')->row();

			if (!$is_assigned) {
				$this->send_response(false, 'Access denied. You are not assigned to this proposal document.', array(), 403);
				return;
			}
		}

		$file_ext = strtolower(pathinfo($clean_name, PATHINFO_EXTENSION));
		$mime_types = array(
			'jpg'  => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'png'  => 'image/png',
			'gif'  => 'image/gif',
			'webp' => 'image/webp',
			'svg'  => 'image/svg+xml',
			'pdf'  => 'application/pdf',
			'txt'  => 'text/plain',
			'html' => 'text/html',
			'csv'  => 'text/csv'
		);

		$content_type = isset($mime_types[$file_ext]) ? $mime_types[$file_ext] : 'application/octet-stream';
		$display_name = $original_title ?: $clean_name;

		// Clean output buffer before sending binary stream
		if (ob_get_level()) { ob_end_clean(); }

		header('Content-Type: ' . $content_type);
		header('Content-Disposition: inline; filename="' . rawurlencode($display_name) . '"');
		header('Content-Length: ' . filesize($file_path));
		header('Cache-Control: private, max-age=86400');
		header('X-Content-Type-Options: nosniff');
		header('X-Frame-Options: SAMEORIGIN');
		header('X-XSS-Protection: 1; mode=block');

		readfile($file_path);
		exit;
	}

	/* Secure File Download API (Forces secure file download stream) */
	public function download_file($file_name = NULL) {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid token or session required for file download.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		if (empty($file_name)) {
			$file_name = !empty($req['file_name']) ? $req['file_name'] : (!empty($req['file']) ? $req['file'] : NULL);
		}

		$doc_id = !empty($req['doc_id']) ? (int)$req['doc_id'] : (!empty($req['document_id']) ? (int)$req['document_id'] : 0);
		$proposal_id = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0;

		$original_title = NULL;

		if ($doc_id > 0) {
			$doc = $this->Doc_submission_model->get_document_by_id($doc_id);
			if ($doc) {
				$file_name = $doc->file_name;
				$original_title = $doc->original_name ?: $doc->file_name;
				$proposal_id = $doc->proposal_id;
			}
		} else if ($proposal_id > 0 && empty($file_name)) {
			$proposal = $this->Doc_submission_model->get_proposal_by_id($proposal_id);
			if ($proposal && !empty($proposal->file_name)) {
				$file_name = $proposal->file_name;
				$original_title = $proposal->file_name;
			}
		}

		if (empty($file_name)) {
			$this->send_response(false, 'Valid file_name, doc_id, or proposal_id is required for download.', array(), 400);
			return;
		}

		// Security Check: Path Traversal Protection
		$clean_name = basename($file_name);
		$upload_dir = realpath('./uploads/documents');
		$file_path  = realpath('./uploads/documents/' . $clean_name);

		if (!$file_path || !$upload_dir || strpos($file_path, $upload_dir) !== 0 || !file_exists($file_path)) {
			$this->send_response(false, 'Requested file not found or path is invalid.', array(), 404);
			return;
		}

		// Security Authorization Check for Role ID 3 (Employee)
		if ($auth['role_id'] == 3 && $proposal_id > 0) {
			$is_assigned = $this->db->where('proposal_id', $proposal_id)
				->where('employee_id', $auth['user_id'])
				->get('proposal_assignments')->row();

			if (!$is_assigned) {
				$this->send_response(false, 'Access denied. You are not assigned to this proposal document.', array(), 403);
				return;
			}
		}

		$display_name = $original_title ?: $clean_name;

		if (ob_get_level()) { ob_end_clean(); }

		header('Content-Description: File Transfer');
		header('Content-Type: application/octet-stream');
		header('Content-Disposition: attachment; filename="' . rawurlencode($display_name) . '"');
		header('Content-Length: ' . filesize($file_path));
		header('Content-Transfer-Encoding: binary');
		header('Expires: 0');
		header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		header('Pragma: public');
		header('X-Content-Type-Options: nosniff');

		readfile($file_path);
		exit;
	}

	/* =========================================================================
	   10. PROPOSAL ISSUES APIs (List, Create, Update Status, Delete)
	   ========================================================================= */

	/* Get Proposal Issues List */
	public function issues() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$proposal_id = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);

		if ($proposal_id <= 0) {
			$this->send_response(false, 'Valid proposal_id is required.', array(), 400);
			return;
		}

		$issues = $this->Doc_submission_model->get_issues($proposal_id);
		$proposal = $this->Doc_submission_model->get_proposal_by_id($proposal_id);

		$data = array(
			'proposal' => $proposal,
			'issues'   => $issues
		);

		$this->send_response(true, 'Proposal issues list fetched successfully.', $data);
	}

	/* Alias for issues */
	public function get_issues() {
		$this->issues();
	}

	/* Create / Report a New Proposal Issue */
	public function create_issue() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();

		$proposal_id      = !empty($req['proposal_id']) ? (int)$req['proposal_id'] : 0;
		$issue_details    = !empty($req['issue_details']) ? trim($req['issue_details']) : (!empty($req['issue']) ? trim($req['issue']) : '');
		$progress         = isset($req['progress']) ? max(0.00, min(100.00, (float)$req['progress'])) : 0.00;
		$status           = !empty($req['status']) ? trim($req['status']) : 'Pending';
		$solution_comment = !empty($req['solution_comment']) ? trim($req['solution_comment']) : NULL;
		$user_id          = $auth['user_id'];

		if ($proposal_id <= 0 || empty($issue_details)) {
			$this->send_response(false, 'proposal_id and issue_details are required.', array(), 400);
			return;
		}

		$issue_data = array(
			'proposal_id'      => $proposal_id,
			'progress'         => $progress,
			'issue_details'    => $issue_details,
			'solution_comment' => $solution_comment,
			'status'           => $status,
			'created_by'       => $user_id,
			'created_at'       => date('Y-m-d H:i:s')
		);

		$issue_id = $this->Doc_submission_model->insert_issue($issue_data);
		$this->Doc_submission_model->log_action($proposal_id, $user_id, 'CREATE_ISSUE', '', "Reported proposal issue (ID: $issue_id)");

		$created_issue = $this->Doc_submission_model->get_issue_by_id($issue_id);
		$this->send_response(true, 'Proposal issue created successfully.', array('issue' => $created_issue), 201);
	}

	/* Alias for create_issue */
	public function save_issue() {
		$this->create_issue();
	}

	/* Update Proposal Issue Status & Solution Comment */
	public function update_issue_status() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();

		$issue_id         = !empty($req['issue_id']) ? (int)$req['issue_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);
		$status           = !empty($req['status']) ? trim($req['status']) : NULL;
		$solution_comment = isset($req['solution_comment']) ? trim($req['solution_comment']) : NULL;
		$user_id          = $auth['user_id'];

		if ($issue_id <= 0 || empty($status)) {
			$this->send_response(false, 'issue_id and status (Pending or Solved) are required.', array(), 400);
			return;
		}

		$existing_issue = $this->Doc_submission_model->get_issue_by_id($issue_id);
		if (!$existing_issue) {
			$this->send_response(false, 'Proposal issue not found.', array(), 404);
			return;
		}

		$this->Doc_submission_model->update_issue_status($issue_id, $status, $solution_comment);
		$this->Doc_submission_model->log_action($existing_issue->proposal_id, $user_id, 'UPDATE_ISSUE', "Status: {$existing_issue->status}", "Status updated to $status");

		$updated_issue = $this->Doc_submission_model->get_issue_by_id($issue_id);
		$this->send_response(true, "Proposal issue status updated to $status.", array('issue' => $updated_issue));
	}

	/* Delete Proposal Issue */
	public function delete_issue() {
		$auth = $this->authenticate_user();
		if (!$auth) {
			$this->send_response(false, 'Unauthorized access. Valid Authorization header token required.', array(), 401);
			return;
		}

		$req = $this->get_request_data();
		$issue_id = !empty($req['issue_id']) ? (int)$req['issue_id'] : (!empty($req['id']) ? (int)$req['id'] : 0);
		$user_id = $auth['user_id'];

		if ($issue_id <= 0) {
			$this->send_response(false, 'Valid issue_id is required.', array(), 400);
			return;
		}

		$existing_issue = $this->Doc_submission_model->get_issue_by_id($issue_id);
		if (!$existing_issue) {
			$this->send_response(false, 'Proposal issue not found.', array(), 404);
			return;
		}

		$this->Doc_submission_model->delete_issue($issue_id);
		$this->Doc_submission_model->log_action($existing_issue->proposal_id, $user_id, 'DELETE_ISSUE', "Issue ID $issue_id", "Deleted proposal issue");

		$this->send_response(true, 'Proposal issue deleted successfully.');
	}
}
