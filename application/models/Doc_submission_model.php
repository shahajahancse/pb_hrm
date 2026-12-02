<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Doc_submission_model extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->load->database();
		$this->init_tables();
	}

	/* Auto-create tables if they do not exist */
	private function init_tables() {
		$this->db->query("CREATE TABLE IF NOT EXISTS proposals (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			proposal_no VARCHAR(50) NOT NULL UNIQUE,
			project_title VARCHAR(500) NOT NULL,
			document_type ENUM('RFP','EOI','Tender','e-GP','UI Design','UI/UX','Proposal','AMC','General') NOT NULL,
			ministry VARCHAR(255),
			division VARCHAR(255),
			client_name VARCHAR(255),
			tender_ref_no VARCHAR(150),
			tender_fee DECIMAL(12,2) DEFAULT 0,
			published_date DATE,
			submission_datetime DATETIME,
			submission_address TEXT,
			contact_person VARCHAR(255),
			contact_phone VARCHAR(50),
			is_jv TINYINT(1) DEFAULT 0,
			jv_company VARCHAR(255),
			priority ENUM('Low','Medium','High','Critical') DEFAULT 'Medium',
			progress DECIMAL(5,2) DEFAULT 0,
			remaining_progress DECIMAL(5,2) DEFAULT 100,
			work_start DATETIME,
			work_end DATETIME,
			total_minutes INT DEFAULT 0,
			status ENUM('Draft','In Progress','Completed','Submitted','Won','Lost','Cancelled') DEFAULT 'Draft',
			remarks TEXT,
			created_by BIGINT,
			updated_by BIGINT,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME DEFAULT Null,
			deleted_at DATETIME NULL,
			INDEX(status),
			INDEX(submission_datetime),
			INDEX(client_name),
			INDEX(document_type)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		@$this->db->query("ALTER TABLE proposals MODIFY COLUMN status ENUM('Draft','In Progress','Completed','Submitted','Won','Lost','Cancelled') DEFAULT 'Draft'");

		if (!$this->db->field_exists('noa_status', 'proposals')) {
			$this->db->query("ALTER TABLE proposals ADD COLUMN noa_status VARCHAR(100) DEFAULT 'Awaiting...'");
		}
		if (!$this->db->field_exists('work_order_status', 'proposals')) {
			$this->db->query("ALTER TABLE proposals ADD COLUMN work_order_status VARCHAR(100) DEFAULT 'Awaiting...'");
		}
		if (!$this->db->field_exists('submission_mode', 'proposals')) {
			$this->db->query("ALTER TABLE proposals ADD COLUMN submission_mode ENUM('Online','Offline') DEFAULT 'Online'");
		}
		@$this->db->query("ALTER TABLE proposals MODIFY COLUMN document_type ENUM('RFP','EOI','RFQ','Tender','e-GP','UI','Design','UI Design','UI/UX','Proposal','AMC','General') NOT NULL");

		$this->db->query("CREATE TABLE IF NOT EXISTS proposal_assignments (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			proposal_id BIGINT UNSIGNED NOT NULL,
			employee_id BIGINT UNSIGNED NOT NULL,
			role VARCHAR(100),
			assigned_date DATETIME,
			start_datetime DATETIME,
			end_datetime DATETIME,
			total_minutes INT DEFAULT 0,
			progress DECIMAL(5,2) DEFAULT 0,
			task_status VARCHAR(50) DEFAULT 'Pending',
			remarks TEXT,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			INDEX(proposal_id),
			INDEX(employee_id),
			FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		if (!$this->db->field_exists('task_status', 'proposal_assignments')) {
			$this->db->query("ALTER TABLE proposal_assignments ADD COLUMN task_status VARCHAR(50) DEFAULT 'Pending'");
		}

		$this->db->query("CREATE TABLE IF NOT EXISTS proposal_time_logs (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			assignment_id BIGINT UNSIGNED NOT NULL,
			proposal_id BIGINT UNSIGNED NOT NULL,
			employee_id BIGINT UNSIGNED NOT NULL,
			start_datetime DATETIME NOT NULL,
			end_datetime DATETIME NULL,
			total_minutes INT DEFAULT 0,
			remarks TEXT,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			INDEX(assignment_id),
			INDEX(proposal_id),
			INDEX(employee_id),
			FOREIGN KEY (assignment_id) REFERENCES proposal_assignments(id) ON DELETE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		$this->db->query("CREATE TABLE IF NOT EXISTS proposal_comments (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			proposal_id BIGINT UNSIGNED NOT NULL,
			employee_id BIGINT,
			comment_type ENUM('Internal','Client','Meeting','Email','Phone','Follow-up') DEFAULT 'Internal',
			comments TEXT,
			next_followup_date DATE,
			attachment VARCHAR(255),
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			INDEX(proposal_id),
			FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		$this->db->query("CREATE TABLE IF NOT EXISTS proposal_documents (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			proposal_id BIGINT UNSIGNED NOT NULL,
			uploaded_by BIGINT,
			document_type ENUM('Notice','RFP Document','Technical Proposal','Financial Proposal','Schedule','Other') DEFAULT 'Other',
			file_name VARCHAR(255) NOT NULL,
			original_name VARCHAR(255),
			file_size INT,
			file_ext VARCHAR(10),
			uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			INDEX(proposal_id),
			FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		$this->db->query("CREATE TABLE IF NOT EXISTS proposal_notifications (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			proposal_id BIGINT UNSIGNED NOT NULL,
			employee_id BIGINT,
			title VARCHAR(255),
			message TEXT,
			is_read TINYINT(1) DEFAULT 0,
			due_date DATE,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			INDEX(proposal_id),
			INDEX(employee_id)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		$this->db->query("CREATE TABLE IF NOT EXISTS proposal_logs (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			proposal_id BIGINT UNSIGNED NOT NULL,
			employee_id BIGINT,
			action VARCHAR(100),
			old_value TEXT,
			new_value TEXT,
			ip_address VARCHAR(50),
			browser VARCHAR(255),
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			INDEX(proposal_id),
			FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		$this->db->query("CREATE TABLE IF NOT EXISTS proposal_issues (
			id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
			proposal_id BIGINT UNSIGNED NOT NULL,
			progress DECIMAL(5,2) DEFAULT 0,
			issue_details TEXT NOT NULL,
			solution_comment TEXT NULL,
			status ENUM('Pending','Solved') DEFAULT 'Pending',
			created_by BIGINT,
			created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			updated_at DATETIME NULL,
			INDEX(proposal_id),
			FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

		if (!$this->db->field_exists('solution_comment', 'proposal_issues')) {
			$this->db->query("ALTER TABLE proposal_issues ADD COLUMN solution_comment TEXT NULL");
		}

		// Super Dynamic auto sync status & remaining_progress based on progress %
		$this->db->query("UPDATE proposals SET status = 'Draft', remaining_progress = 100 WHERE progress = 0 AND status NOT IN ('Won', 'Lost', 'Cancelled')");
		$this->db->query("UPDATE proposals SET status = 'In Progress', remaining_progress = (100 - progress) WHERE progress > 0 AND progress < 100 AND status NOT IN ('Won', 'Lost', 'Cancelled')");
		$this->db->query("UPDATE proposals SET status = 'Completed', remaining_progress = 0 WHERE progress >= 100 AND status NOT IN ('Submitted', 'Won', 'Lost', 'Cancelled')");
	}

	/* Generate Unique Proposal Number Year & Month wise e.g. PROP-2026-07-001, PROP-2026-07-002 */
	public function generate_proposal_no() {
		$prefix = 'PROP-' . date('Y-m-');
		$query = $this->db->like('proposal_no', $prefix, 'after')
			->order_by('id', 'DESC')
			->limit(1)
			->get('proposals');

		if ($query && $query->num_rows() > 0) {
			$row = $query->row();
			$parts = explode('-', $row->proposal_no);
			$last_str = end($parts);
			$pad_len = max(3, strlen($last_str));
			$last_num = (int)$last_str;
			$next_num = sprintf('%0' . $pad_len . 'd', $last_num + 1);
		} else {
			$next_num = '001';
		}
		return $prefix . $next_num;
	}

	/* Dashboard Summary Counters */
	public function get_dashboard_counts($member_id = NULL, $start_date = NULL, $end_date = NULL, $submission_type = NULL, $document_type = NULL) {
		$statuses = array('total' => NULL, 'active' => 'In Progress', 'draft' => 'Draft', 'submitted' => 'Submitted', 'won' => 'Won', 'lost' => 'Lost', 'cancelled' => 'Cancelled');
		$result = array();

		foreach ($statuses as $key => $status) {
			$this->db->from('proposals p');
			$this->db->where('p.deleted_at IS NULL', NULL, FALSE);
			if ($status) {
				$this->db->where('p.status', $status);
			}
			if (!empty($member_id)) {
				$this->db->join('proposal_assignments pa_cnt', 'pa_cnt.proposal_id = p.id', 'inner');
				$this->db->where('pa_cnt.employee_id', $member_id);
			}
			if (!empty($start_date)) {
				$this->db->where('p.submission_datetime >=', $start_date . ' 00:00:00');
			}
			if (!empty($end_date)) {
				$this->db->where('p.submission_datetime <=', $end_date . ' 23:59:59');
			}
			if (!empty($submission_type)) {
				$this->db->where('p.submission_type', $submission_type);
			}
			if (!empty($document_type)) {
				$this->db->where('p.document_type', $document_type);
			}
			$result[$key] = $this->db->count_all_results();
		}

		// Online Count
		$this->db->from('proposals p');
		$this->db->where('p.deleted_at IS NULL', NULL, FALSE);
		$this->db->where('p.submission_type', 'Online');
		if (!empty($member_id)) {
			$this->db->join('proposal_assignments pa_cnt', 'pa_cnt.proposal_id = p.id', 'inner');
			$this->db->where('pa_cnt.employee_id', $member_id);
		}
		if (!empty($start_date)) {
			$this->db->where('p.submission_datetime >=', $start_date . ' 00:00:00');
		}
		if (!empty($end_date)) {
			$this->db->where('p.submission_datetime <=', $end_date . ' 23:59:59');
		}
		if (!empty($submission_type)) {
			$this->db->where('p.submission_type', $submission_type);
		}
		if (!empty($document_type)) {
			$this->db->where('p.document_type', $document_type);
		}
		$result['online'] = $this->db->count_all_results();

		// Offline Count
		$this->db->from('proposals p');
		$this->db->where('p.deleted_at IS NULL', NULL, FALSE);
		$this->db->where('p.submission_type', 'Offline');
		if (!empty($member_id)) {
			$this->db->join('proposal_assignments pa_cnt', 'pa_cnt.proposal_id = p.id', 'inner');
			$this->db->where('pa_cnt.employee_id', $member_id);
		}
		if (!empty($start_date)) {
			$this->db->where('p.submission_datetime >=', $start_date . ' 00:00:00');
		}
		if (!empty($end_date)) {
			$this->db->where('p.submission_datetime <=', $end_date . ' 23:59:59');
		}
		if (!empty($submission_type)) {
			$this->db->where('p.submission_type', $submission_type);
		}
		if (!empty($document_type)) {
			$this->db->where('p.document_type', $document_type);
		}
		$result['offline'] = $this->db->count_all_results();

		return $result;
	}

	/* Get Proposals List with Optional Filters */
	public function get_proposals($filters = array()) {
		$this->db->select('p.*, u.first_name as creator_fn, u.last_name as creator_ln, pl.remarks as progress_log');
		$this->db->from('proposals p');
		$this->db->join('xin_employees u', 'u.user_id = p.created_by', 'left');
		$this->db->join('proposal_logs pl', 'pl.id = (SELECT MAX(pl2.id) FROM proposal_logs pl2 WHERE pl2.proposal_id = p.id AND pl2.action = "UPDATE_PROGRESS")', 'left');
		$this->db->where('p.deleted_at IS NULL', NULL, FALSE);

		if (!empty($filters['submission_type'])) {
			$this->db->where('p.submission_type', $filters['submission_type']);
		}
		if (!empty($filters['document_type'])) {
			$this->db->where('p.document_type', $filters['document_type']);
		}
		if (!empty($filters['status'])) {
			$this->db->where('p.status', $filters['status']);
		}
		if (!empty($filters['is_jv'])) {
			$this->db->where('p.is_jv', $filters['is_jv']);
		}
		if (!empty($filters['client_name'])) {
			$this->db->like('p.client_name', $filters['client_name']);
		}
		if (!empty($filters['member_id'])) {
			$this->db->join('proposal_assignments pa_filter', 'pa_filter.proposal_id = p.id', 'inner');
			$this->db->where('pa_filter.employee_id', $filters['member_id']);
			$this->db->group_by('p.id');
		}
		if (!empty($filters['search'])) {
			$this->db->group_start();
			$this->db->like('p.proposal_no', $filters['search']);
			$this->db->or_like('p.project_title', $filters['search']);
			$this->db->or_like('p.client_name', $filters['search']);
			$this->db->or_like('p.tender_ref_no', $filters['search']);
			$this->db->group_end();
		}

		// Handle Date Range Presets
		if (!empty($filters['date_preset'])) {
			$today = date('Y-m-d');
			switch ($filters['date_preset']) {
				case 'today':
					$this->db->where("p.published_date =", $today);
					break;
				case 'last_7_days':
					$this->db->where("p.published_date >=", date('Y-m-d', strtotime('-7 days')));
					break;
				case 'last_15_days':
					$this->db->where("p.published_date >=", date('Y-m-d', strtotime('-15 days')));
					break;
				case 'this_week':
					$this->db->where("YEARWEEK(p.published_date, 1) =", date('YW'));
					break;
				case 'this_month':
					$this->db->where("p.published_date >=", date('Y-m-01'));
					break;
				case 'last_2_months':
					$this->db->where("p.published_date >=", date('Y-m-d', strtotime('-2 months')));
					break;
			}
		} else if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
			$this->db->where("p.submission_datetime >=", $filters['start_date'] . ' 00:00:00');
			$this->db->where("p.submission_datetime <=", $filters['end_date'] . ' 23:59:59');
		} else if (!empty($filters['start_date'])) {
			$this->db->where("p.submission_datetime >=", $filters['start_date'] . ' 00:00:00');
		} else if (!empty($filters['end_date'])) {
			$this->db->where("p.submission_datetime <=", $filters['end_date'] . ' 23:59:59');
		}

		// Default sort by submission_datetime ASC (earliest deadline first, NULLs last)
		if (!empty($filters['order_by'])) {
			$order_dir = !empty($filters['order_dir']) ? $filters['order_dir'] : 'ASC';
			$this->db->order_by($filters['order_by'], $order_dir);
		} else {
			$this->db->order_by('(p.submission_datetime IS NULL)', 'ASC', FALSE);
			$this->db->order_by('p.submission_datetime', 'ASC');
			$this->db->order_by('p.id', 'DESC');
		}
		return $this->db->get()->result();
	}

	/* Count Proposals Filtered by Mode & Document Type */
	public function count_proposals_by_mode($filters = array(), $mode = NULL) {
		$this->db->from('proposals p');
		$this->db->where('p.deleted_at IS NULL', NULL, FALSE);

		if (!empty($filters['document_type'])) {
			$this->db->where('p.document_type', $filters['document_type']);
		}

		if (!empty($filters['status'])) {
			$this->db->where('p.status', $filters['status']);
		}

		if (!empty($mode)) {
			if ($mode == 'Online') {
				$this->db->group_start();
				$this->db->where('p.submission_mode', 'Online');
				$this->db->or_where('p.document_type', 'e-GP');
				$this->db->or_like('p.submission_address', 'http');
				$this->db->or_like('p.submission_address', 'online');
				$this->db->group_end();
			} else if ($mode == 'Offline') {
				$this->db->group_start();
				$this->db->where('p.submission_mode', 'Offline');
				$this->db->or_where('p.submission_mode IS NULL', NULL, FALSE);
				$this->db->group_end();
				$this->db->where('p.document_type !=', 'e-GP');
			}
		}

		if (!empty($filters['member_id'])) {
			$this->db->join('proposal_assignments pa', 'pa.proposal_id = p.id', 'inner');
			$this->db->where('pa.employee_id', $filters['member_id']);
			$res = $this->db->select('COUNT(DISTINCT p.id) as total')->get()->row();
			return $res ? (int)$res->total : 0;
		}

		if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
			$this->db->where("p.published_date >=", $filters['start_date']);
			$this->db->where("p.published_date <=", $filters['end_date']);
		} else if (!empty($filters['start_date'])) {
			$this->db->where("p.published_date >=", $filters['start_date']);
		} else if (!empty($filters['end_date'])) {
			$this->db->where("p.published_date <=", $filters['end_date']);
		}

		return (int)$this->db->count_all_results();
	}

	/* Get Proposals Filtered by Mode (Online/Offline/All) & Document Type with Pagination */
	public function get_proposals_by_mode($filters = array(), $mode = NULL, $limit = NULL, $offset = 0) {
		$this->db->select('p.*, u.first_name as creator_fn, u.last_name as creator_ln');
		$this->db->from('proposals p');
		$this->db->join('xin_employees u', 'u.user_id = p.created_by', 'left');
		$this->db->where('p.deleted_at IS NULL', NULL, FALSE);

		if (!empty($filters['document_type'])) {
			$this->db->where('p.document_type', $filters['document_type']);
		}

		if (!empty($filters['status'])) {
			$this->db->where('p.status', $filters['status']);
		}

		if (!empty($mode)) {
			if ($mode == 'Online') {
				$this->db->group_start();
				$this->db->where('p.submission_mode', 'Online');
				$this->db->or_where('p.document_type', 'e-GP');
				$this->db->or_like('p.submission_address', 'http');
				$this->db->or_like('p.submission_address', 'online');
				$this->db->group_end();
			} else if ($mode == 'Offline') {
				$this->db->group_start();
				$this->db->where('p.submission_mode', 'Offline');
				$this->db->or_where('p.submission_mode IS NULL', NULL, FALSE);
				$this->db->group_end();
				$this->db->where('p.document_type !=', 'e-GP');
			}
		}

		if (!empty($filters['member_id'])) {
			$this->db->join('proposal_assignments pa', 'pa.proposal_id = p.id', 'inner');
			$this->db->where('pa.employee_id', $filters['member_id']);
			$this->db->group_by('p.id');
		}

		if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
			$this->db->where("p.published_date >=", $filters['start_date']);
			$this->db->where("p.published_date <=", $filters['end_date']);
		} else if (!empty($filters['start_date'])) {
			$this->db->where("p.published_date >=", $filters['start_date']);
		} else if (!empty($filters['end_date'])) {
			$this->db->where("p.published_date <=", $filters['end_date']);
		}

		$this->db->order_by('p.id', 'DESC');

		if ($limit !== NULL && (int)$limit > 0) {
			$this->db->limit((int)$limit, (int)$offset);
		}

		$proposals = $this->db->get()->result();

		foreach ($proposals as &$p) {
			$p->assigned_employees = $this->db->select('e.first_name, e.last_name, pa.role')
				->from('proposal_assignments pa')
				->join('xin_employees e', 'e.user_id = pa.employee_id', 'left')
				->where('pa.proposal_id', $p->id)
				->get()->result();
		}

		return $proposals;
	}

	/* Get Upcoming Deadlines (within X days) */
	public function get_upcoming_deadlines($days = 15, $member_id = NULL) {
		$now = date('Y-m-d H:i:s');
		$future = date('Y-m-d H:i:s', strtotime("+$days days"));
		$this->db->select('p.*, DATEDIFF(p.submission_datetime, NOW()) as days_left');
		$this->db->from('proposals p');
		$this->db->where('p.deleted_at IS NULL', NULL, FALSE);
		$this->db->where('p.submission_datetime >=', $now);
		$this->db->where('p.submission_datetime <=', $future);
		if (!empty($member_id)) {
			$this->db->join('proposal_assignments pa_dl', 'pa_dl.proposal_id = p.id', 'inner');
			$this->db->where('pa_dl.employee_id', $member_id);
			$this->db->group_by('p.id');
		}
		$this->db->order_by('p.submission_datetime', 'ASC');
		return $this->db->get()->result();
	}

	/* Get Single Proposal by ID */
	public function get_proposal_by_id($id) {
		return $this->db->where('id', $id)->where('deleted_at IS NULL', NULL, FALSE)->get('proposals')->row();
	}

	/* Insert Proposal */
	public function insert_proposal($data) {
		$this->db->insert('proposals', $data);
		return $this->db->insert_id();
	}

	/* Update Proposal (Super Dynamic Progress-to-Status Engine) */
	public function update_proposal($id, $data) {
		if (isset($data['progress'])) {
			$progress_val = (float)$data['progress'];
			if ($progress_val < 0) { $progress_val = 0; }
			if ($progress_val > 100) { $progress_val = 100; }

			$data['progress'] = $progress_val;
			$data['remaining_progress'] = 100.00 - $progress_val;

			// If status is not explicitly provided in $data, compute auto status transition
			if (!isset($data['status']) || empty($data['status'])) {
				$current = $this->db->select('status')->where('id', $id)->get('proposals')->row();
				$curr_status = $current ? $current->status : '';

				if (!in_array($curr_status, array('Completed', 'Submitted', 'Won', 'Lost', 'Cancelled'))) {
					if ($progress_val == 0) {
						$data['status'] = 'Draft';
					} else if ($progress_val > 0 && $progress_val < 100) {
						$data['status'] = 'In Progress';
					} else if ($progress_val >= 100) {
						$data['status'] = 'Completed';
					}
				}
			}
		}
		$this->db->where('id', $id);
		return $this->db->update('proposals', $data);
	}

	/* Soft Delete Proposal */
	public function delete_proposal($id) {
		$this->db->where('id', $id);
		return $this->db->update('proposals', array('deleted_at' => date('Y-m-d H:i:s')));
	}

	/* Get Employees List for Assignment (Only Business Team Employees) */
	public function get_employees() {
		$this->db->select('e.user_id, e.first_name, e.last_name, e.email, e.designation_id, e.department_id, d.department_name');
		$this->db->from('xin_employees e');
		$this->db->join('xin_departments d', 'd.department_id = e.department_id', 'left');
		$this->db->join('xin_designations des', 'des.designation_id = e.designation_id', 'left');
		$this->db->where('e.is_active', 1);
		$this->db->group_start();
			$this->db->where('e.department_id', 5);
			$this->db->or_like('d.department_name', 'Business');
			$this->db->or_like('des.designation_name', 'Business');
		$this->db->group_end();
		$this->db->order_by('e.first_name', 'ASC');
		return $this->db->get()->result();
	}

	/* Get Employees with Designation "Business Development Executive" */
	public function get_bde_employees() {
		$this->db->select('e.user_id, e.first_name, e.last_name, e.email, e.designation_id, des.designation_name');
		$this->db->from('xin_employees e');
		$this->db->join('xin_designations des', 'des.designation_id = e.designation_id', 'left');
		$this->db->where('e.is_active', 1);
		$this->db->group_start();
			$this->db->like('des.designation_name', 'Business Development Executive');
			$this->db->or_like('des.designation_name', 'Business Development');
			$this->db->or_like('des.designation_name', 'BDE');
		$this->db->group_end();
		$this->db->order_by('e.first_name', 'ASC');
		$result = $this->db->get()->result();

		if (empty($result)) {
			return $this->get_employees();
		}
		return $result;
	}

	/* Resource Assignments CRUD & Time Log Session Engine */
	public function get_assignments($proposal_id = NULL, $member_id = NULL) {
		$this->db->select('pa.*, p.proposal_no, p.project_title, e.first_name, e.last_name');
		$this->db->from('proposal_assignments pa');
		$this->db->join('proposals p', 'p.id = pa.proposal_id', 'left');
		$this->db->join('xin_employees e', 'e.user_id = pa.employee_id', 'left');
		if ($proposal_id) {
			$this->db->where('pa.proposal_id', $proposal_id);
		}
		if (!empty($member_id)) {
			$this->db->where('pa.employee_id', $member_id);
		}
		$this->db->order_by('pa.proposal_id', 'DESC');
		$this->db->order_by('pa.id', 'ASC');
		$assignments = $this->db->get()->result();

		foreach ($assignments as &$a) {
			// Get total logged minutes from proposal_time_logs
			$sum_query = $this->db->select('SUM(total_minutes) as sum_mins, COUNT(id) as session_cnt')
				->where('assignment_id', $a->id)
				->get('proposal_time_logs')->row();

			if ($sum_query && $sum_query->session_cnt > 0) {
				$a->session_count = (int)$sum_query->session_cnt;
				$a->total_minutes = (int)$sum_query->sum_mins;
			} else {
				$a->session_count = (!empty($a->start_datetime) ? 1 : 0);
			}

			// Check for active running timer session (end_datetime IS NULL)
			$running = $this->db->where('assignment_id', $a->id)
				->where('end_datetime IS NULL', NULL, FALSE)
				->order_by('id', 'DESC')
				->limit(1)
				->get('proposal_time_logs')->row();

			if ($running) {
				$a->is_timer_running = true;
				$a->active_log_id = $running->id;
				$a->current_start_datetime = $running->start_datetime;
				$a->task_status = 'In Progress';
			} else {
				$a->is_timer_running = false;
				$a->active_log_id = NULL;
				$a->current_start_datetime = NULL;
				if (empty($a->task_status) || $a->task_status == 'Pending') {
					if (!empty($a->end_datetime) && empty($a->task_status)) {
						$a->task_status = 'Completed';
					} else if (!empty($a->start_datetime) || $a->session_count > 0) {
						$a->task_status = 'Paused';
					} else {
						$a->task_status = 'Pending';
					}
				}
			}
		}

		return $assignments;
	}

	public function get_assignment_by_id($assignment_id) {
		$this->db->select('pa.*, p.proposal_no, p.project_title, e.first_name, e.last_name');
		$this->db->from('proposal_assignments pa');
		$this->db->join('proposals p', 'p.id = pa.proposal_id', 'left');
		$this->db->join('xin_employees e', 'e.user_id = pa.employee_id', 'left');
		$this->db->where('pa.id', $assignment_id);
		$a = $this->db->get()->row();
		if ($a) {
			$sum_query = $this->db->select('SUM(total_minutes) as sum_mins, COUNT(id) as session_cnt')
				->where('assignment_id', $a->id)
				->get('proposal_time_logs')->row();

			if ($sum_query && $sum_query->session_cnt > 0) {
				$a->session_count = (int)$sum_query->session_cnt;
				$a->total_minutes = (int)$sum_query->sum_mins;
			} else {
				$a->session_count = (!empty($a->start_datetime) ? 1 : 0);
				$a->total_minutes = (int)$a->total_minutes;
			}

			$running = $this->db->where('assignment_id', $a->id)
				->where('end_datetime IS NULL', NULL, FALSE)
				->order_by('id', 'DESC')
				->limit(1)
				->get('proposal_time_logs')->row();

			if ($running) {
				$a->is_timer_running = true;
				$a->active_log_id = $running->id;
				$a->current_start_datetime = $running->start_datetime;
				$a->current_start_formatted = date('d M, h:i A', strtotime($running->start_datetime));
				$a->task_status = 'In Progress';
			} else {
				$a->is_timer_running = false;
				$a->active_log_id = NULL;
				$a->current_start_datetime = NULL;
				$a->current_start_formatted = NULL;
				if (empty($a->task_status) || $a->task_status == 'Pending') {
					if (!empty($a->end_datetime) && empty($a->task_status)) {
						$a->task_status = 'Completed';
					} else if (!empty($a->start_datetime) || $a->session_count > 0) {
						$a->task_status = 'Paused';
					} else {
						$a->task_status = 'Pending';
					}
				}
			}

			$total_mins = (int)$a->total_minutes;
			$hours = floor($total_mins / 60);
			$mins  = $total_mins % 60;
			$a->formatted_time = ($hours > 0 ? "{$hours}h {$mins}m" : "{$mins}m");
		}
		return $a;
	}

	public function insert_assignment($data) {
		if (!isset($data['task_status'])) {
			$data['task_status'] = 'Pending';
		}
		$this->db->insert('proposal_assignments', $data);
		return $this->db->insert_id();
	}

	public function update_assignment($id, $data) {
		$this->db->where('id', $id);
		return $this->db->update('proposal_assignments', $data);
	}

	/* Time Logs Session Helper Methods */
	public function get_time_logs($assignment_id) {
		$this->db->select('ptl.*, e.first_name, e.last_name');
		$this->db->from('proposal_time_logs ptl');
		$this->db->join('xin_employees e', 'e.user_id = ptl.employee_id', 'left');
		$this->db->where('ptl.assignment_id', $assignment_id);
		$this->db->order_by('ptl.id', 'DESC');
		return $this->db->get()->result();
	}

	public function start_session_timer($assignment_id) {
		$assignment = $this->db->where('id', $assignment_id)->get('proposal_assignments')->row();
		if (!$assignment) { return FALSE; }

		// Check if already running
		$running = $this->db->where('assignment_id', $assignment_id)
			->where('end_datetime IS NULL', NULL, FALSE)
			->get('proposal_time_logs')->row();

		if (!$running) {
			$now = date('Y-m-d H:i:s');
			$log_data = array(
				'assignment_id'  => $assignment_id,
				'proposal_id'    => $assignment->proposal_id,
				'employee_id'    => $assignment->employee_id,
				'start_datetime' => $now,
				'created_at'     => $now
			);
			$this->db->insert('proposal_time_logs', $log_data);

			$update_assignment = array('task_status' => 'In Progress');
			if (empty($assignment->start_datetime)) {
				$update_assignment['start_datetime'] = $now;
			}
			$this->db->where('id', $assignment_id)->update('proposal_assignments', $update_assignment);
			return TRUE;
		}
		return FALSE;
	}

	public function stop_session_timer($assignment_id, $remarks = '') {
		$running = $this->db->where('assignment_id', $assignment_id)
			->where('end_datetime IS NULL', NULL, FALSE)
			->order_by('id', 'DESC')
			->limit(1)
			->get('proposal_time_logs')->row();

		if ($running) {
			$end_time = date('Y-m-d H:i:s');
			$start_ts = strtotime($running->start_datetime);
			$end_ts   = strtotime($end_time);
			$minutes  = max(1, round(($end_ts - $start_ts) / 60));

			$log_update = array(
				'end_datetime'  => $end_time,
				'total_minutes' => $minutes
			);
			if (!empty($remarks)) {
				$log_update['remarks'] = $remarks;
			}
			$this->db->where('id', $running->id)->update('proposal_time_logs', $log_update);

			// Recalculate cumulative minutes for assignment
			$this->recalculate_assignment_time($assignment_id);
			return $minutes;
		}
		return FALSE;
	}

	public function recalculate_assignment_time($assignment_id) {
		$sum_query = $this->db->select('SUM(total_minutes) as sum_mins, MAX(end_datetime) as max_end')
			->where('assignment_id', $assignment_id)
			->get('proposal_time_logs')->row();

		$total_mins = $sum_query ? (int)$sum_query->sum_mins : 0;
		$last_end   = $sum_query ? $sum_query->max_end : NULL;

		$update_data = array('total_minutes' => $total_mins);
		if ($last_end) {
			$update_data['end_datetime'] = $last_end;
		}

		$assignment = $this->db->where('id', $assignment_id)->get('proposal_assignments')->row();
		if ($assignment && $assignment->task_status !== 'Completed') {
			$update_data['task_status'] = 'Paused';
		}

		$this->db->where('id', $assignment_id)->update('proposal_assignments', $update_data);
	}

	public function complete_assignment($assignment_id) {
		// Stop running timer if any
		$this->stop_session_timer($assignment_id, 'Completed task session');
		$this->db->where('id', $assignment_id)->update('proposal_assignments', array('task_status' => 'Completed'));
	}

	public function reopen_assignment($assignment_id) {
		$this->db->where('id', $assignment_id)->update('proposal_assignments', array('task_status' => 'Paused'));
	}

	public function delete_time_log($log_id) {
		$log = $this->db->where('id', $log_id)->get('proposal_time_logs')->row();
		if ($log) {
			$assignment_id = $log->assignment_id;
			$this->db->where('id', $log_id)->delete('proposal_time_logs');
			$this->recalculate_assignment_time($assignment_id);
			return TRUE;
		}
		return FALSE;
	}

	/* Comments & Communication Log CRUD */
	public function get_comments($proposal_id = NULL, $member_id = NULL) {
		$this->db->select('pc.*, p.proposal_no, p.project_title, e.first_name, e.last_name');
		$this->db->from('proposal_comments pc');
		$this->db->join('proposals p', 'p.id = pc.proposal_id', 'left');
		$this->db->join('xin_employees e', 'e.user_id = pc.employee_id', 'left');
		if ($proposal_id) {
			$this->db->where('pc.proposal_id', $proposal_id);
		}
		if (!empty($member_id)) {
			$this->db->join('proposal_assignments pa_com', 'pa_com.proposal_id = pc.proposal_id', 'inner');
			$this->db->where('pa_com.employee_id', $member_id);
			$this->db->group_by('pc.id');
		}
		$this->db->order_by('pc.id', 'DESC');
		return $this->db->get()->result();
	}

	public function insert_comment($data) {
		$this->db->insert('proposal_comments', $data);
		return $this->db->insert_id();
	}

	public function update_comment($id, $data) {
		$this->db->where('id', $id);
		return $this->db->update('proposal_comments', $data);
	}

	public function delete_comment($id) {
		$this->db->where('id', $id);
		return $this->db->delete('proposal_comments');
	}

	/* Documents & Notices CRUD */
	public function get_documents($proposal_id = NULL, $member_id = NULL) {
		$this->db->select('pd.*, p.proposal_no, p.project_title, e.first_name, e.last_name');
		$this->db->from('proposal_documents pd');
		$this->db->join('proposals p', 'p.id = pd.proposal_id', 'left');
		$this->db->join('xin_employees e', 'e.user_id = pd.uploaded_by', 'left');
		if ($proposal_id) {
			$this->db->where('pd.proposal_id', $proposal_id);
		}
		if (!empty($member_id)) {
			$this->db->join('proposal_assignments pa_doc', 'pa_doc.proposal_id = pd.proposal_id', 'inner');
			$this->db->where('pa_doc.employee_id', $member_id);
			$this->db->group_by('pd.id');
		}
		$this->db->order_by('pd.id', 'DESC');
		return $this->db->get()->result();
	}

	public function insert_document($data) {
		$this->db->insert('proposal_documents', $data);
		return $this->db->insert_id();
	}

	public function get_document_by_id($id) {
		return $this->db->where('id', $id)->get('proposal_documents')->row();
	}

	public function delete_document($id) {
		$this->db->where('id', $id);
		return $this->db->delete('proposal_documents');
	}

	/* System Audit Logging */
	public function log_action($proposal_id, $employee_id, $action, $old_val = '', $new_val = '', $remarks = '') {
		$log = array(
			'proposal_id' => $proposal_id,
			'employee_id' => $employee_id,
			'action' => $action,
			'old_value' => is_array($old_val) ? json_encode($old_val) : $old_val,
			'new_value' => is_array($new_val) ? json_encode($new_val) : $new_val,
			'remarks' => $remarks,
			'ip_address' => $this->input->ip_address(),
			'browser' => $this->input->user_agent(),
			'created_at' => date('Y-m-d H:i:s')
		);
		$this->db->insert('proposal_logs', $log);
	}

	/* Get Activity Logs */
	public function get_logs($limit = 20, $proposal_id = NULL, $member_id = NULL) {
		$this->db->select('pl.*, p.proposal_no, p.project_title, e.first_name, e.last_name');
		$this->db->from('proposal_logs pl');
		$this->db->join('proposals p', 'p.id = pl.proposal_id', 'left');
		$this->db->join('xin_employees e', 'e.user_id = pl.employee_id', 'left');
		if ($proposal_id) {
			$this->db->where('pl.proposal_id', $proposal_id);
		}
		if (!empty($member_id)) {
			$this->db->join('proposal_assignments pa_log', 'pa_log.proposal_id = pl.proposal_id', 'inner');
			$this->db->where('pa_log.employee_id', $member_id);
			$this->db->group_by('pl.id');
		}
		$this->db->order_by('pl.id', 'DESC');
		$this->db->limit($limit);
		return $this->db->get()->result();
	}

	/* Insert Proposal Issue */
	public function insert_issue($data) {
		$this->db->insert('proposal_issues', $data);
		return $this->db->insert_id();
	}

	/* Get Proposal Issues */
	public function get_issues($proposal_id) {
		return $this->db->select('pi.*, e.first_name, e.last_name')
			->from('proposal_issues pi')
			->join('xin_employees e', 'e.user_id = pi.created_by', 'left')
			->where('pi.proposal_id', $proposal_id)
			->order_by('pi.progress', 'ASC')
			->order_by('pi.id', 'ASC')
			->get()->result();
	}

	/* Update Proposal Issue Status & Solution Comment */
	public function update_issue_status($issue_id, $status, $solution_comment = NULL) {
		$data = array(
			'status' => $status,
			'updated_at' => date('Y-m-d H:i:s')
		);
		if ($solution_comment !== NULL) {
			$data['solution_comment'] = $solution_comment;
		}
		return $this->db->where('id', $issue_id)->update('proposal_issues', $data);
	}

	/* Get Single Proposal Issue by ID */
	public function get_issue_by_id($issue_id) {
		return $this->db->select('pi.*, e.first_name, e.last_name')
			->from('proposal_issues pi')
			->join('xin_employees e', 'e.user_id = pi.created_by', 'left')
			->where('pi.id', $issue_id)
			->get()->row();
	}

	/* Delete Proposal Issue by ID */
	public function delete_issue($issue_id) {
		$this->db->where('id', $issue_id);
		return $this->db->delete('proposal_issues');
	}
}
