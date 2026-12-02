<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Doc_submission extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model("Xin_model");
		$this->load->model("Doc_submission_model");
		$this->load->library('session');
		$this->load->helper(array('form', 'url'));
	}

	/* Helper function for JSON response output */
	public function output($Return = array()) {
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		exit(json_encode($Return));
	}

	/* Default index method - Redirects to Dashboard */
	public function index() {
		redirect('admin/doc_submission/dashboard');
	}

	/* 1. Dashboard View (Fully Dynamic) */
	public function dashboard() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11002', $role_resources_ids) || in_array('11001', $role_resources_ids)) {
			$data['title'] = 'Doc Submission Dashboard | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Doc Submission Dashboard';
			$data['path_url'] = 'doc_submission_dashboard';

			// Filter by assigned member if user_role_id is not 1 (e.g. emp_role_id 3)
			$member_id = ($user_info[0]->user_role_id == 3) ? $session['user_id'] : NULL;

			// Date Range, Sub Type & Document Type Filters (Default: Past 7 days to next 2 months)
			$from_date = $this->input->get('from_date', TRUE);
			$to_date   = $this->input->get('to_date', TRUE);
			$sub_type  = $this->input->get('submission_type', TRUE);
			$doc_type  = $this->input->get('doc_type', TRUE);

			$start_date = !empty($from_date) ? $from_date : date('Y-m-d', strtotime('-7 days'));
			$end_date   = !empty($to_date) ? $to_date : date('Y-m-d', strtotime('+2 months'));
			$submission_type = !empty($sub_type) ? $sub_type : NULL;
			$document_type   = !empty($doc_type) ? $doc_type : NULL;

			$filters = array(
				'start_date'      => $start_date,
				'end_date'        => $end_date,
				'submission_type' => $submission_type,
				'document_type'   => $document_type
			);
			if ($member_id) {
				$filters['member_id'] = $member_id;
			}

			// Real DB summary counts & data
			$counts             = $this->Doc_submission_model->get_dashboard_counts($member_id, $start_date, $end_date, $submission_type, $document_type);
			$all_proposals      = $this->Doc_submission_model->get_proposals($filters);

			// AJAX handling: return JSON if requested via AJAX on change
			if ($this->input->is_ajax_request() || $this->input->get('ajax') == '1') {
				$date_text = date('d M Y', strtotime($start_date)) . ' &mdash; ' . date('d M Y', strtotime($end_date));
				$this->output
					->set_content_type('application/json')
					->set_output(json_encode(array(
						'status'          => 'success',
						'counts'          => $counts,
						'proposals'       => $all_proposals,
						'date_range_text' => $date_text,
						'start_date'      => $start_date,
						'end_date'        => $end_date,
						'submission_type' => $submission_type,
						'document_type'   => $document_type
					)));
				return;
			}

			$data['counts']             = $counts;
			$data['all_proposals']      = $all_proposals;
			$data['proposals']          = $all_proposals;
			$data['start_date']         = $start_date;
			$data['end_date']           = $end_date;
			$data['submission_type']    = $submission_type;
			$data['document_type']      = $document_type;
			$data['upcoming_deadlines'] = $this->Doc_submission_model->get_upcoming_deadlines(15, $member_id); // Due in next 15 days
			$data['assignments']        = $this->Doc_submission_model->get_assignments(NULL, $member_id);
			$data['comments']           = $this->Doc_submission_model->get_comments(NULL, $member_id);
			$data['logs']               = $this->Doc_submission_model->get_logs(20, NULL, $member_id);

			$data['subview'] = $this->load->view("admin/doc_submission/dashboard", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}

	/* 2. Proposal & Tender Tracking View (Fully Dynamic) */
	public function proposal_tracking() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11003', $role_resources_ids) || in_array('11001', $role_resources_ids)) {
			$data['title'] = 'Tender Notice Tracker | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Tender Notice Tracker';
			$data['path_url'] = 'doc_submission_proposals';

			// Get filters from GET query
			$from_date = $this->input->get('from_date', TRUE);
			$to_date   = $this->input->get('to_date', TRUE);

			// Default: show from 7 days prior onwards
			if ($from_date === NULL) {
				$from_date = date('Y-m-d', strtotime('-7 days'));
			}

			$filters = array(
				'submission_type' => $this->input->get('submission_type', TRUE),
				'document_type'   => $this->input->get('doc_type', TRUE),
				'status'          => $this->input->get('status', TRUE),
				'start_date'      => $from_date,
				'end_date'        => $to_date,
				'search'          => $this->input->get('search', TRUE)
			);
			if ($user_info[0]->user_role_id == 3) {
				$filters['member_id'] = $session['user_id'];
			}

			$data['from_date'] = $from_date;
			$data['to_date']   = $to_date;
			$data['proposals'] = $this->Doc_submission_model->get_proposals($filters);
			$data['new_proposal_no'] = $this->Doc_submission_model->generate_proposal_no();
			$data['user_role_id'] = $user_info[0]->user_role_id;

			$data['subview'] = $this->load->view("admin/doc_submission/proposal_list", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}

	/* 3. Save Proposal Action (POST Insert to Database) */
	public function save_proposal() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$project_title = $this->input->post('project_title', TRUE);
		$document_type = $this->input->post('document_type', TRUE);
		$client_name   = $this->input->post('client_name', TRUE);
		$submission_dt = $this->input->post('submission_datetime', TRUE);

		if (empty($project_title) || empty($document_type) || empty($client_name)) {
			$this->session->set_flashdata('error', 'Please fill in all mandatory fields.');
			redirect('admin/doc_submission/proposal_tracking');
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

		$id = $this->input->post('id', TRUE);
		if (!empty($id)) {
			$existing = $this->Doc_submission_model->get_proposal_by_id($id);
			$update_data = array(
				'project_title'       => $project_title,
				'document_type'       => $document_type,
				'ministry'            => $this->input->post('ministry', TRUE),
				'division'            => $this->input->post('division', TRUE),
				'client_name'         => $client_name,
				'tender_ref_no'       => $this->input->post('tender_ref_no', TRUE),
				'tender_fee'          => $this->input->post('tender_fee', TRUE) ?: 0.00,
				'published_date'      => $this->input->post('published_date', TRUE) ?: NULL,
				'submission_datetime' => !empty($submission_dt) ? date('Y-m-d H:i:s', strtotime($submission_dt)) : NULL,
				'submission_type'     => $this->input->post('submission_type', TRUE) ?: 'Online',
				'submission_address'  => $this->input->post('submission_address', TRUE),
				'contact_person'      => $this->input->post('contact_person', TRUE),
				'contact_phone'       => $this->input->post('contact_phone', TRUE),
				'is_jv'               => $this->input->post('is_jv', TRUE) ? 1 : 0,
				'jv_company'          => $this->input->post('jv_company', TRUE),
				'priority'            => $this->input->post('priority', TRUE) ?: 'Medium',
				'remarks'             => $this->input->post('remarks', TRUE),
				'updated_at'          => date('Y-m-d H:i:s')
			);
			if ($this->input->post('status')) {
				$update_data['status'] = $this->input->post('status', TRUE);
			}
			if ($this->input->post('progress') !== NULL && $this->input->post('progress') !== '') {
				$update_data['progress'] = (float)$this->input->post('progress', TRUE);
			}

			if (!empty($file_name)) {
				$update_data['file_name'] = $file_name;
			}

			$this->Doc_submission_model->update_proposal($id, $update_data);
			$this->Doc_submission_model->log_action($id, $session['user_id'], 'UPDATE_PROPOSAL', '', 'Updated proposal specifications');

			$this->session->set_flashdata('result', "Proposal " . ($existing ? $existing->proposal_no : '') . " updated successfully.");
			redirect('admin/doc_submission/proposal_tracking');
			return;
		}

		$proposal_no = $this->Doc_submission_model->generate_proposal_no();

		$data = array(
			'proposal_no'         => $proposal_no,
			'project_title'       => $project_title,
			'document_type'       => $document_type,
			'ministry'            => $this->input->post('ministry', TRUE),
			'division'            => $this->input->post('division', TRUE),
			'client_name'         => $client_name,
			'tender_ref_no'       => $this->input->post('tender_ref_no', TRUE),
			'tender_fee'          => $this->input->post('tender_fee', TRUE) ?: 0.00,
			'published_date'      => $this->input->post('published_date', TRUE) ?: NULL,
			'submission_datetime' => !empty($submission_dt) ? date('Y-m-d H:i:s', strtotime($submission_dt)) : NULL,
			'submission_type'     => $this->input->post('submission_type', TRUE) ?: 'Online',
			'submission_address'  => $this->input->post('submission_address', TRUE),
			'contact_person'      => $this->input->post('contact_person', TRUE),
			'contact_phone'       => $this->input->post('contact_phone', TRUE),
			'is_jv'               => $this->input->post('is_jv', TRUE) ? 1 : 0,
			'jv_company'          => $this->input->post('jv_company', TRUE),
			'priority'            => $this->input->post('priority', TRUE) ?: 'Medium',
			'progress'            => 0.00,
			'remaining_progress'  => 100.00,
			'status'              => $this->input->post('status', TRUE) ?: 'Draft',
			'remarks'             => $this->input->post('remarks', TRUE),
			'file_name'           => $file_name,
			'created_by'          => $session['user_id'],
			'created_at'          => date('Y-m-d H:i:s')
		);
		// dd($data);
		$insert_id = $this->Doc_submission_model->insert_proposal($data);
		$this->Doc_submission_model->log_action($insert_id, $session['user_id'], 'CREATE_PROPOSAL', '', $proposal_no);

		$this->session->set_flashdata('result', "Proposal $proposal_no created successfully.");
		redirect('admin/doc_submission/proposal_tracking');
	}

	/* Delete Proposal Action (Soft Delete) */
	public function delete_proposal($id) {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		$this->Doc_submission_model->delete_proposal($id);
		$this->Doc_submission_model->log_action($id, $session['user_id'], 'DELETE_PROPOSAL', "ID $id", "Soft Deleted");

		$this->session->set_flashdata('result', 'Proposal deleted successfully.');
		redirect('admin/doc_submission/proposal_tracking');
	}

	/* 4. Resource Allocation View (Fully Dynamic) */
	public function resource_allocation() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11004', $role_resources_ids) || in_array('11001', $role_resources_ids)) {
			$data['title'] = 'Resource Allocation & Time Tracking | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Resource Allocation & Time Tracking';
			$data['path_url'] = 'doc_submission_resources';

			$member_id = ($user_info[0]->user_role_id == 3) ? $session['user_id'] : NULL;
			$filters = ($member_id) ? array('member_id' => $member_id) : array();

			$data['assignments'] = $this->Doc_submission_model->get_assignments(NULL, $member_id);
			$data['proposals']   = $this->Doc_submission_model->get_proposals($filters);
			$data['employees']   = $this->Doc_submission_model->get_employees();
			$data['user_role_id'] = $user_info[0]->user_role_id;

			$data['subview'] = $this->load->view("admin/doc_submission/resource_allocation", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}

	/* Save Resource Assignment Action (POST - Supports Multiple Employees with Multiselect Roles) */
	public function save_assignment() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		$proposal_id    = $this->input->post('proposal_id', TRUE);
		$employee_ids   = $this->input->post('employee_id');
		$employee_roles = $this->input->post('employee_roles'); // Array: user_id => individual_role (array or string)
		$remarks        = $this->input->post('remarks', TRUE);

		if (!empty($proposal_id) && !empty($employee_ids)) {
			if (is_array($employee_ids)) {
				$assigned_count = 0;
				foreach ($employee_ids as $emp_id) {
					if (!empty($emp_id)) {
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
				$this->Doc_submission_model->log_action($proposal_id, $session['user_id'], 'ASSIGN_RESOURCE', '', "$assigned_count employees assigned with individual roles");
				$this->session->set_flashdata('result', "$assigned_count resource(s) assigned with individual roles successfully.");
			} else {
				$emp_role_str = 'Member';
				$data = array(
					'proposal_id'   => $proposal_id,
					'employee_id'   => $employee_ids,
					'role'          => $emp_role_str,
					'assigned_date' => date('Y-m-d H:i:s'),
					'remarks'       => $remarks
				);
				$this->Doc_submission_model->insert_assignment($data);
				$this->Doc_submission_model->log_action($proposal_id, $session['user_id'], 'ASSIGN_RESOURCE', '', "Employee ID $employee_ids as $emp_role_str");
				$this->session->set_flashdata('result', 'Resource assigned successfully.');
			}
		}
		redirect('admin/doc_submission/resource_allocation');
	}

	/* Start Work Session Timer Action (Multi-Trigger Support) */
	public function start_work($assignment_id) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			if ($this->input->is_ajax_request()) { exit(json_encode(array('success' => false, 'message' => 'Unauthorized'))); }
			redirect('admin/');
		}

		$success = $this->Doc_submission_model->start_session_timer($assignment_id);
		if ($this->input->is_ajax_request()) {
			$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);
			$this->output(array(
				'success' => $success,
				'message' => $success ? 'Work timer started for this session.' : 'A work session timer is already running for this employee.',
				'assignment' => $assignment
			));
		}

		if ($success) {
			$this->session->set_flashdata('result', 'Work timer started for this session.');
		} else {
			$this->session->set_flashdata('error', 'A work session timer is already running for this employee.');
		}
		redirect('admin/doc_submission/resource_allocation');
	}

	/* Stop/Pause Work Session Timer Action */
	public function end_work($assignment_id) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			if ($this->input->is_ajax_request()) { exit(json_encode(array('success' => false, 'message' => 'Unauthorized'))); }
			redirect('admin/');
		}

		$remarks = $this->input->post('session_remarks', TRUE) ?: $this->input->post('remarks', TRUE);
		$minutes = $this->Doc_submission_model->stop_session_timer($assignment_id, $remarks);

		if ($this->input->is_ajax_request()) {
			$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);
			$this->output(array(
				'success' => ($minutes !== FALSE),
				'message' => ($minutes !== FALSE) ? "Work session paused & recorded ($minutes mins spent)." : "No active running timer found.",
				'minutes' => $minutes,
				'assignment' => $assignment
			));
		}

		if ($minutes !== FALSE) {
			$this->session->set_flashdata('result', 'Work session paused & recorded (' . $minutes . ' mins spent in this trigger).');
		} else {
			$this->session->set_flashdata('error', 'No active running timer found for this task.');
		}
		redirect('admin/doc_submission/resource_allocation');
	}

	/* Complete Assignment Task Action */
	public function complete_work($assignment_id) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			if ($this->input->is_ajax_request()) { exit(json_encode(array('success' => false, 'message' => 'Unauthorized'))); }
			redirect('admin/');
		}

		$this->Doc_submission_model->complete_assignment($assignment_id);
		if ($this->input->is_ajax_request()) {
			$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);
			$this->output(array(
				'success' => true,
				'message' => 'Task assignment marked as Completed.',
				'assignment' => $assignment
			));
		}

		$this->session->set_flashdata('result', 'Task assignment marked as Completed.');
		redirect('admin/doc_submission/resource_allocation');
	}

	/* Re-open Assignment Task Action */
	public function reopen_work($assignment_id) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			if ($this->input->is_ajax_request()) { exit(json_encode(array('success' => false, 'message' => 'Unauthorized'))); }
			redirect('admin/');
		}

		$this->Doc_submission_model->reopen_assignment($assignment_id);
		if ($this->input->is_ajax_request()) {
			$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);
			$this->output(array(
				'success' => true,
				'message' => 'Task assignment re-opened for new work triggers.',
				'assignment' => $assignment
			));
		}

		$this->session->set_flashdata('result', 'Task assignment re-opened for new work triggers.');
		redirect('admin/doc_submission/resource_allocation');
	}

	/* AJAX Get Session Time Logs History */
	public function get_time_logs_ajax($assignment_id) {
		$session = $this->session->userdata('username');
		if (empty($session)) { exit(json_encode(array('success' => false, 'message' => 'Unauthorized'))); }

		$logs = $this->Doc_submission_model->get_time_logs($assignment_id);
		$assignment = $this->Doc_submission_model->get_assignment_by_id($assignment_id);

		$this->output(array(
			'success' => true,
			'logs' => $logs,
			'total_minutes' => $assignment ? $assignment->total_minutes : 0,
			'formatted_time' => $assignment ? $assignment->formatted_time : '0 mins'
		));
	}

	/* Delete Specific Time Log Entry */
	public function delete_time_log($log_id) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			if ($this->input->is_ajax_request()) { exit(json_encode(array('success' => false, 'message' => 'Unauthorized'))); }
			redirect('admin/');
		}

		$log = $this->db->where('id', $log_id)->get('proposal_time_logs')->row();
		$assignment_id = $log ? $log->assignment_id : NULL;

		$success = $this->Doc_submission_model->delete_time_log($log_id);
		if ($this->input->is_ajax_request()) {
			$assignment = $assignment_id ? $this->Doc_submission_model->get_assignment_by_id($assignment_id) : NULL;
			$this->output(array(
				'success' => $success,
				'message' => 'Work session time log deleted successfully.',
				'assignment' => $assignment
			));
		}

		$this->session->set_flashdata('result', 'Work session time log deleted successfully.');
		redirect('admin/doc_submission/resource_allocation');
	}

	/* 5. Work Progress View (Fully Dynamic) */
	public function work_progress() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11005', $role_resources_ids) || in_array('11001', $role_resources_ids)) {
			$data['title'] = 'Work Progress % Dashboard | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Work Progress % Dashboard';
			$data['path_url'] = 'doc_submission_progress';

			$member_id = ($user_info[0]->user_role_id == 3) ? $session['user_id'] : NULL;
			$filters = ($member_id) ? array('member_id' => $member_id) : array();

			$data['proposals'] = $this->Doc_submission_model->get_proposals($filters);

			$data['subview'] = $this->load->view("admin/doc_submission/work_progress", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}

	/* Update Progress Action */
	public function update_progress() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		$proposal_id       = $this->input->post('proposal_id', TRUE);
		$progress          = (float)$this->input->post('progress', TRUE);
		$status            = $this->input->post('status', TRUE);
		$noa_status        = $this->input->post('noa_status', TRUE);
		$work_order_status = $this->input->post('work_order_status', TRUE);
		$remarks           = $this->input->post('remarks', TRUE);
		$proposal_issue    = $this->input->post('proposal_issue', TRUE);

		if (!empty($proposal_id)) {
			$data = array('progress' => $progress);
			if (!empty($status)) {
				$data['status'] = $status;
			}
			if ($noa_status !== NULL) {
				$data['noa_status'] = $noa_status;
			}
			if ($work_order_status !== NULL) {
				$data['work_order_status'] = $work_order_status;
			}

			$this->Doc_submission_model->update_proposal($proposal_id, $data);
			$this->Doc_submission_model->log_action($proposal_id, $session['user_id'], 'UPDATE_PROGRESS', '', "Progress updated to $progress% (Status: " . ($status ?: 'Auto') . ", NOA: " . ($noa_status ?: 'Awaiting...') . ", Work Order: " . ($work_order_status ?: 'Awaiting...') . ")", $remarks);

			if (!empty($proposal_issue)) {
				$issue_data = array(
					'proposal_id'   => $proposal_id,
					'progress'      => $progress,
					'issue_details' => $proposal_issue,
					'status'        => 'Pending',
					'created_by'    => $session['user_id'],
					'created_at'    => date('Y-m-d H:i:s')
				);
				$this->Doc_submission_model->insert_issue($issue_data);
			}

			$this->session->set_flashdata('result', 'Progress, Status & Milestones updated successfully.');
		}
		redirect('admin/doc_submission/work_progress');
	}

	/* Update Proposal Issue Status */
	public function update_issue_status() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			if ($this->input->is_ajax_request()) { exit(json_encode(array('success' => false, 'message' => 'Unauthorized'))); }
			redirect('admin/');
		}

		$issue_id         = $this->input->post('issue_id', TRUE);
		$status           = $this->input->post('status', TRUE);
		$solution_comment = $this->input->post('solution_comment', TRUE);

		if (!empty($issue_id) && !empty($status)) {
			$this->Doc_submission_model->update_issue_status($issue_id, $status, $solution_comment);
			if ($this->input->is_ajax_request()) {
				$this->output(array('success' => true, 'message' => 'Issue status updated to ' . $status));
			}
			$this->session->set_flashdata('result', 'Issue status updated to ' . $status);
		}

		if (!$this->input->is_ajax_request()) {
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	/* 6. Communication & Follow-up Log View (Fully Dynamic) */
	public function communication_log() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11006', $role_resources_ids) || in_array('11001', $role_resources_ids)) {
			$data['title'] = 'Communication & Follow-up Log | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Communication & Follow-up Log';
			$data['path_url'] = 'doc_submission_communication';

			$member_id = ($user_info[0]->user_role_id == 3) ? $session['user_id'] : NULL;
			$filters = ($member_id) ? array('member_id' => $member_id) : array();

			$data['comments']  = $this->Doc_submission_model->get_comments(NULL, $member_id);
			$data['proposals'] = $this->Doc_submission_model->get_proposals($filters);

			$data['subview'] = $this->load->view("admin/doc_submission/communication_log", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}

	/* Save/Update Comment Action (POST) */
	public function save_comment() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		$id           = $this->input->post('id', TRUE);
		$proposal_id  = $this->input->post('proposal_id', TRUE);
		$comment_type = $this->input->post('comment_type', TRUE);
		$comments     = $this->input->post('comments', TRUE);

		if (!empty($proposal_id) && !empty($comments)) {
			$data = array(
				'proposal_id'        => $proposal_id,
				'employee_id'        => $session['user_id'],
				'comment_type'       => $comment_type ?: 'Internal',
				'comments'           => $comments,
				'next_followup_date' => $this->input->post('next_followup_date', TRUE) ?: NULL
			);

			if (!empty($id)) {
				$this->Doc_submission_model->update_comment($id, $data);
				$this->Doc_submission_model->log_action($proposal_id, $session['user_id'], 'UPDATE_COMMENT', "ID $id", $comment_type);
				$this->session->set_flashdata('result', 'Follow-up log updated successfully.');
			} else {
				$data['created_at'] = date('Y-m-d H:i:s');
				$this->Doc_submission_model->insert_comment($data);
				$this->Doc_submission_model->log_action($proposal_id, $session['user_id'], 'ADD_COMMENT', '', $comment_type);
				$this->session->set_flashdata('result', 'Follow-up log saved successfully.');
			}
		}
		redirect('admin/doc_submission/communication_log');
	}

	/* Delete Comment Action */
	public function delete_comment($id) {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		$this->Doc_submission_model->delete_comment($id);
		$this->Doc_submission_model->log_action($id, $session['user_id'], 'DELETE_COMMENT', "ID $id", "Deleted comment");
		$this->session->set_flashdata('result', 'Communication log deleted successfully.');
		redirect('admin/doc_submission/communication_log');
	}

	/* 7. Docs & Notice Management View (Fully Dynamic) */
	public function notice_management() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11007', $role_resources_ids) || in_array('11001', $role_resources_ids)) {
			$data['title'] = 'Docs & Notice Management | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Docs & Notice Management';
			$data['path_url'] = 'doc_submission_notices';

			$member_id = ($user_info[0]->user_role_id == 3) ? $session['user_id'] : NULL;
			$filters = ($member_id) ? array('member_id' => $member_id) : array();

			$data['documents'] = $this->Doc_submission_model->get_documents(NULL, $member_id);
			$data['proposals'] = $this->Doc_submission_model->get_proposals($filters);

			$data['subview'] = $this->load->view("admin/doc_submission/notice_management", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}

	/* Upload Document / Notice Action (POST) */
	public function upload_document() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		$proposal_id   = $this->input->post('proposal_id', TRUE);
		$document_type = $this->input->post('document_type', TRUE);

		if (!empty($_FILES['file']['name']) && !empty($proposal_id)) {
			$config['upload_path']   = './uploads/documents/';
			$config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|zip|rar|jpg|png|jpeg';
			$config['max_size']      = 51200; // 50MB max
			$config['file_name']     = 'doc_' . time() . '_' . rand(100, 999);

			if (!is_dir($config['upload_path'])) {
				mkdir($config['upload_path'], 0777, TRUE);
			}

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('file')) {
				$file_data = $this->upload->data();
				$data = array(
					'proposal_id'    => $proposal_id,
					'document_type'  => $document_type ?: 'Other',
					'file_name'      => $file_data['file_name'],
					'original_name'  => $file_data['orig_name'],
					'file_size'      => $file_data['file_size'],
					'file_extension' => $file_data['file_ext'],
					'uploaded_by'    => $session['user_id'],
					'uploaded_at'    => date('Y-m-d H:i:s')
				);
				$this->Doc_submission_model->insert_document($data);
				$this->Doc_submission_model->log_action($proposal_id, $session['user_id'], 'UPLOAD_DOCUMENT', '', $file_data['file_name']);
				$this->session->set_flashdata('result', 'Document uploaded successfully.');
			} else {
				$this->session->set_flashdata('error', $this->upload->display_errors());
			}
		}
		redirect('admin/doc_submission/notice_management');
	}

	/* Delete Document / Notice Action */
	public function delete_document($id) {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		$doc = $this->Doc_submission_model->get_document_by_id($id);
		if ($doc) {
			$file_path = './uploads/documents/' . $doc->file_name;
			if (file_exists($file_path)) {
				@unlink($file_path);
			}
			$this->Doc_submission_model->delete_document($id);
			$this->Doc_submission_model->log_action($doc->proposal_id, $session['user_id'], 'DELETE_DOCUMENT', $doc->file_name, "Deleted document ID $id");
			$this->session->set_flashdata('result', 'Document file deleted successfully.');
		} else {
			$this->session->set_flashdata('error', 'Document record not found.');
		}
		redirect('admin/doc_submission/notice_management');
	}

	/* 8. Advanced Reports View (Fully Dynamic Reports & Exporters) */
	public function advanced_reports() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11008', $role_resources_ids) || in_array('11001', $role_resources_ids)) {
			$data['title'] = 'Advanced Reports | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Advanced Reports';
			$data['path_url'] = 'doc_submission_reports';

			$filters = array(
				'document_type' => $this->input->get('document_type', TRUE),
				'status'        => $this->input->get('status', TRUE),
				'is_jv'         => $this->input->get('is_jv', TRUE),
				'member_id'     => $this->input->get('member_id', TRUE),
				'date_preset'   => $this->input->get('date_preset', TRUE),
				'start_date'    => $this->input->get('start_date', TRUE),
				'end_date'      => $this->input->get('end_date', TRUE)
			);

			if ($user_info[0]->user_role_id == 3) {
				$filters['member_id'] = $session['user_id'];
			}

			$data['proposals'] = $this->Doc_submission_model->get_proposals($filters);
			$data['employees'] = $this->Doc_submission_model->get_employees();

			$data['subview'] = $this->load->view("admin/doc_submission/advanced_reports", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}

	/* Export Reports to CSV / Excel */
	public function export_csv() {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		$filters = array(
			'document_type' => $this->input->get('document_type', TRUE),
			'status'        => $this->input->get('status', TRUE),
			'is_jv'         => $this->input->get('is_jv', TRUE),
			'member_id'     => $this->input->get('member_id', TRUE),
			'date_preset'   => $this->input->get('date_preset', TRUE),
			'start_date'    => $this->input->get('start_date', TRUE),
			'end_date'      => $this->input->get('end_date', TRUE)
		);

		if ($user_info[0]->user_role_id == 3) {
			$filters['member_id'] = $session['user_id'];
		}

		$proposals = $this->Doc_submission_model->get_proposals($filters);

		$filename = "Proposal_Report_" . date('Ymd_His') . ".csv";
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; ");

		$file = fopen('php://output', 'w');
		fputcsv($file, array('Proposal No', 'Project Title', 'Document Type', 'Ministry', 'Client Name', 'Tender Ref', 'Tender Fee', 'Submission Date', 'Progress %', 'Remaining %', 'JV Deal', 'Status', 'Created At'));

		foreach ($proposals as $p) {
			fputcsv($file, array(
				$p->proposal_no,
				$p->project_title,
				$p->document_type,
				$p->ministry,
				$p->client_name,
				$p->tender_ref_no,
				$p->tender_fee,
				$p->submission_datetime,
				$p->progress . '%',
				$p->remaining_progress . '%',
				$p->is_jv ? 'Yes (' . $p->jv_company . ')' : 'No',
				$p->status,
				$p->created_at
			));
		}
		fclose($file);
		exit;
	}

	/* 9. Overall Tender & Proposal Details Page (360-Degree View) */
	public function details($id) {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }
		$user_info = $this->Xin_model->read_user_info($session['user_id']);

		if ($user_info[0]->user_role_id == 3) {
			$is_assigned = $this->db->where('proposal_id', $id)
				->where('employee_id', $session['user_id'])
				->get('proposal_assignments')->row();

			if (!$is_assigned) {
				$this->session->set_flashdata('error', 'You do not have access to view this proposal details.');
				redirect('admin/doc_submission/dashboard');
				return;
			}
		}

		$proposal = $this->Doc_submission_model->get_proposal_by_id($id);
		if (empty($proposal)) {
			$this->session->set_flashdata('error', 'Proposal record not found.');
			redirect('admin/doc_submission/proposal_tracking');
		}

		$data['title'] = 'Tender Details — ' . $proposal->proposal_no . ' | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Tender Details';
		$data['path_url'] = 'doc_submission_proposals';

		$data['proposal']    = $proposal;
		$data['assignments'] = $this->Doc_submission_model->get_assignments($id);
		$data['documents']   = $this->Doc_submission_model->get_documents($id);
		$data['comments']    = $this->Doc_submission_model->get_comments($id);
		$data['logs']        = $this->Doc_submission_model->get_logs(50, $id);
		$data['issues']      = $this->Doc_submission_model->get_issues($id);

		$data['subview'] = $this->load->view("admin/doc_submission/proposal_details", $data, TRUE);
		$this->load->view('admin/layout/layout_main', $data);
	}

	/* Secure File Preview Action for Web Admin Interface */
	public function preview_file($file_name = NULL) {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		if (empty($file_name)) {
			$file_name = $this->input->get('file_name', TRUE) ?: $this->input->get('file', TRUE);
		}
		$doc_id = (int)$this->input->get('doc_id', TRUE);
		$proposal_id = (int)$this->input->get('proposal_id', TRUE);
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
			show_404();
			return;
		}

		$clean_name = basename($file_name);
		$upload_dir = realpath('./uploads/documents');
		$file_path  = realpath('./uploads/documents/' . $clean_name);

		if (!$file_path || !$upload_dir || strpos($file_path, $upload_dir) !== 0 || !file_exists($file_path)) {
			show_404();
			return;
		}

		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if ($user_info[0]->user_role_id == 3 && $proposal_id > 0) {
			$is_assigned = $this->db->where('proposal_id', $proposal_id)
				->where('employee_id', $session['user_id'])
				->get('proposal_assignments')->row();

			if (!$is_assigned) {
				show_error('Access Denied. You do not have permission to view this file.', 403);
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

	/* Secure File Download Action for Web Admin Interface */
	public function download_file($file_name = NULL) {
		$session = $this->session->userdata('username');
		if (empty($session)) { redirect('admin/'); }

		if (empty($file_name)) {
			$file_name = $this->input->get('file_name', TRUE) ?: $this->input->get('file', TRUE);
		}
		$doc_id = (int)$this->input->get('doc_id', TRUE);
		$proposal_id = (int)$this->input->get('proposal_id', TRUE);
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
			show_404();
			return;
		}

		$clean_name = basename($file_name);
		$upload_dir = realpath('./uploads/documents');
		$file_path  = realpath('./uploads/documents/' . $clean_name);

		if (!$file_path || !$upload_dir || strpos($file_path, $upload_dir) !== 0 || !file_exists($file_path)) {
			show_404();
			return;
		}

		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		if ($user_info[0]->user_role_id == 3 && $proposal_id > 0) {
			$is_assigned = $this->db->where('proposal_id', $proposal_id)
				->where('employee_id', $session['user_id'])
				->get('proposal_assignments')->row();

			if (!$is_assigned) {
				show_error('Access Denied. You do not have permission to download this file.', 403);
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

	/* 10. Doc. Type Base Report View */
	public function doc_type_report($type_slug = 'rfp') {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		if ($user_info[0]->user_role_id == 1 || in_array('11008', $role_resources_ids) || in_array('11001', $role_resources_ids) || in_array('11003', $role_resources_ids)) {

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
			$doc_type_name = isset($type_map[$selected_slug]) ? $type_map[$selected_slug] : 'RFP';

			$data['title'] = 'Doc. Type Base Report — ' . $doc_type_name . ' | ' . $this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Doc. Type Base Report — ' . $doc_type_name;
			$data['path_url'] = 'doc_sub_doc_type_rep';
			$data['doc_type_slug'] = $selected_slug;
			$data['doc_type_name'] = $doc_type_name;
			$data['type_map'] = $type_map;

			$start_date  = $this->input->post('start_date', TRUE) ?: $this->input->get('start_date', TRUE);
			$end_date    = $this->input->post('end_date', TRUE) ?: $this->input->get('end_date', TRUE);
			$member_id   = $this->input->post('member_id', TRUE) ?: $this->input->get('member_id', TRUE);
			$status      = $this->input->post('status', TRUE) ?: $this->input->get('status', TRUE);
			$active_tab  = $this->input->post('tab', TRUE) ?: ($this->input->get('tab', TRUE) ?: 'all');

			$page        = max(1, (int)($this->input->post('page', TRUE) ?: ($this->input->get('page', TRUE) ?: 1)));
			$per_page_in = $this->input->post('limit', TRUE) ?: ($this->input->post('per_page', TRUE) ?: ($this->input->get('limit', TRUE) ?: $this->input->get('per_page', TRUE)));
			$per_page    = ($per_page_in !== NULL && $per_page_in !== '' && $per_page_in !== 'all') ? (int)$per_page_in : (($per_page_in === 'all' || $per_page_in === 0 || $per_page_in === '0') ? 0 : 10);

			if ($user_info[0]->user_role_id == 3 && empty($member_id)) {
				$member_id = $session['user_id'];
			}

			$base_filters = array(
				'document_type' => $doc_type_name,
				'status'        => $status,
				'start_date'    => $start_date,
				'end_date'      => $end_date,
				'member_id'     => $member_id
			);

			// Real DB total counts for tabs
			$count_all     = $this->Doc_submission_model->count_proposals_by_mode($base_filters, NULL);
			$count_online  = $this->Doc_submission_model->count_proposals_by_mode($base_filters, 'Online');
			$count_offline = $this->Doc_submission_model->count_proposals_by_mode($base_filters, 'Offline');

			if ($active_tab === 'online') {
				$total_records = $count_online;
			} else if ($active_tab === 'offline') {
				$total_records = $count_offline;
			} else {
				$total_records = $count_all;
			}

			$limit  = ($per_page > 0) ? $per_page : NULL;
			$offset = ($limit > 0) ? ($page - 1) * $limit : 0;

			$data['all_proposals']     = $this->Doc_submission_model->get_proposals_by_mode($base_filters, NULL, $limit, $offset);
			$data['online_proposals']  = $this->Doc_submission_model->get_proposals_by_mode($base_filters, 'Online', $limit, $offset);
			$data['offline_proposals'] = $this->Doc_submission_model->get_proposals_by_mode($base_filters, 'Offline', $limit, $offset);

			$total_pages   = ($limit > 0) ? max(1, (int)ceil($total_records / $limit)) : 1;
			$has_next_page = ($limit > 0) ? ($page < $total_pages) : false;
			$has_prev_page = ($page > 1);

			$data['pagination'] = array(
				'current_page'  => $page,
				'per_page'      => $per_page,
				'total_records' => $total_records,
				'total_pages'   => $total_pages,
				'has_next_page' => $has_next_page,
				'has_prev_page' => $has_prev_page,
				'count_all'     => $count_all,
				'count_online'  => $count_online,
				'count_offline' => $count_offline
			);

			$data['employees']   = $this->Doc_submission_model->get_bde_employees();
			$data['status']      = $status;
			$data['start_date']  = $start_date;
			$data['end_date']    = $end_date;
			$data['member_id']   = $member_id;
			$data['active_tab']  = $active_tab;

			$data['subview'] = $this->load->view("admin/doc_submission/doc_type_report", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data);
		} else {
			redirect('admin/dashboard');
		}
	}
}
