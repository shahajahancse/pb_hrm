<?php
	defined('BASEPATH') OR exit('No direct script access allowed');
	class Clients_model extends CI_Model
	{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

	public function get_clients() {
	  return $query = $this->db->query("SELECT * from xin_clients");
	}

	public function get_all_clients() {
	  $query = $this->db->query("SELECT * from xin_clients");
	  return $query->result();
	}

	public function read_client_info($id) {

		$sql = "SELECT * FROM xin_clients WHERE client_id = ?";
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	// Read data using username and password
	public function login($data) {

		$sql = "SELECT * FROM xin_clients WHERE email = ? AND is_active = ?";
		$binds = array($data['username'],1);
		$query = $this->db->query($sql, $binds);

	    $options = array('cost' => 12);
		$password_hash = password_hash($data['password'], PASSWORD_BCRYPT, $options);
		if ($query->num_rows() > 0) {
			$rw_password = $query->result();
			if(password_verify($data['password'],$rw_password[0]->client_password)){
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// get single user > by email
	public function read_client_info_byemail($email) {

		$sql = "SELECT * FROM xin_clients WHERE email = ?";
		$binds = array($email);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// Read data from database to show data in admin page
	public function read_client_information($username) {

		$sql = "SELECT * FROM xin_clients WHERE email = ?";
		$binds = array($username);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	// Function to add record in table
	public function add($data){
		$this->db->insert('xin_clients', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to Delete selected record from table
	public function delete_record($id){
		$this->db->where('client_id', $id);
		$this->db->delete('xin_clients');

	}

	// Function to update record in table
	public function update_record($data, $id){
		$this->db->where('client_id', $id);
		if( $this->db->update('xin_clients',$data)) {
			return true;
		} else {
			return false;
		}
	}

	/**
	 * Add/Update a client service charge (Parent) and its first installment (Child)
	 * @param array $data
	 * @return bool
	 */
	public function add_service_charge($data){

        // 1. Handle Parent (client_service_charge)
        $parent_data = array(
            'client_id' => $data['client_id'],
            'project_name' => $data['project_name'],
            'service_type' => $data['service_type'],
            'amount' => $data['amount'],
            'assign_persons' => isset($data['assign_persons']) ? $data['assign_persons'] : '',
            'method' => isset($data['method']) ? $data['method'] : 0,
            'contact_end' => isset($data['contact_end']) ? $data['contact_end'] : null,
            'start_date' => $data['start_date'],
            'next_pay_date' => $data['next_pay_date'],
        );

        // Check if the latest Parent already exists for this client and project
        $this->db->where('client_id', $data['client_id']);
		if (!empty($data['service_charge_id'])) {
			$this->db->where('id', $data['service_charge_id']);
		}
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $existing_parent = $this->db->get('client_service_charge')->row();
		// dd($parent_data);

		if ($existing_parent) {
			$parent_id = $existing_parent->id;
			$child_count = $this->db->where('service_id', $parent_id)->count_all_results('client_service_charge_details');
			$parent_update = $parent_data;
			if ($child_count === 0) {
				if (isset($parent_update['start_date'])) {
					unset($parent_update['start_date']);
				}
			}
			$this->db->where('id', $parent_id)->update('client_service_charge', $parent_update);
		} else {
			$this->db->insert('client_service_charge', $parent_data);
			$parent_id = $this->db->insert_id();
		}

		if ($parent_id > 0) {
			// 2. Ensure the parent's start_date exists as the first child row in client_service_charge_details
			// If parent existed, prefer its original start_date so updates don't change it
		if ($existing_parent && !empty($data['cycle_insert']) && $data['cycle_insert'] === true) {
			$child_start = isset($data['start_date']) ? $data['start_date'] : null;
		} elseif ($existing_parent && isset($existing_parent->start_date) && $existing_parent->start_date) {
				$child_start = $existing_parent->start_date;
			} else {
				$child_start = isset($parent_data['start_date']) ? $parent_data['start_date'] : (isset($data['start_date']) ? $data['start_date'] : null);
			}

			// Determine service type for computing next date if needed
			$service_type = isset($parent_data['service_type']) ? (int)$parent_data['service_type'] : (isset($data['service_type']) ? (int)$data['service_type'] : 2);

			// Prefer next_pay_date passed in, otherwise compute from start_date
			$child_next = isset($parent_data['next_pay_date']) ? $parent_data['next_pay_date'] : (isset($data['next_pay_date']) ? $data['next_pay_date'] : null);
			if (empty($child_next) && !empty($child_start)) {
				try {
					$dt = new DateTime($child_start);
					if ($service_type === 1) {
						$dt->modify('+7 day');
					} elseif ($service_type === 2) {
						$dt->modify('+1 month');
					} elseif ($service_type === 3) {
						$dt->modify('+1 year');
					}
					$child_next = $dt->format('Y-m-d');
				} catch (Exception $e) {
					$child_next = null;
				}
			}

			// Check if this specific cycle (start_date) already exists in Child
			$this->db->where('service_id', $parent_id);
			$this->db->where('start_date', $child_start);
			$existing_child = $this->db->get('client_service_charge_details')->row();

			$now = date('Y-m-d H:i:s');
			$child_data = array(
				'service_id' => $parent_id,
				'client_id' => $data['client_id'],
				'pay_amount' => 0,
				'due' => $data['amount'],
				'prv_month_due' => 0,
				'pay_month' => ($child_next ? date('M Y', strtotime($child_next)) : ''),
				'amount' => $data['amount'],
				'start_date' => $child_start,
				'next_pay_date' => $child_next,
				'pay_status' => isset($data['pay_status']) ? $data['pay_status'] : 0,
				'created_at' => $now,
				'updated_at' => $now,
			);

			if ($existing_child) {
				// Preserve existing unpaid installment details instead of overwriting them.
				if ($existing_child->pay_status == 0) {
					$this->db->where('id', $existing_child->id)->update('client_service_charge_details', array('updated_at' => $now));
				}
			} else {
				$this->db->insert('client_service_charge_details', $child_data);
			}

			// Sync parent next_pay_date to the earliest unpaid child's next_pay_date
			try {
				$next_unpaid = $this->db->where('service_id', $parent_id)->where('pay_status', 0)->order_by('start_date', 'ASC')->get('client_service_charge_details')->row();
				if ($next_unpaid && !empty($next_unpaid->next_pay_date)) {
					$this->db->where('id', $parent_id)->update('client_service_charge', array('next_pay_date' => $next_unpaid->next_pay_date));
				} else {
					// no unpaid child found: fallback to latest child next_pay_date (if exists)
					$last_child = $this->db->where('service_id', $parent_id)->order_by('start_date', 'DESC')->get('client_service_charge_details')->row();
					if ($last_child && !empty($last_child->next_pay_date)) {
						$this->db->where('id', $parent_id)->update('client_service_charge', array('next_pay_date' => $last_child->next_pay_date));
					}
				}
			} catch (Exception $e) {
				// ignore sync errors
			}

			return true;
		}
		return false;
	}

	public function add_service_charge_child($data){
        // Check if the latest Parent already exists for this client and project
		$child_start = isset($data['start_date']) ? $data['start_date'] : null;
		$child_next = isset($data['next_pay_date']) ? $data['next_pay_date'] : null;
		$method = isset($data['method']) ? (int)$data['method'] : 0;

		$this->db->where('service_id', $data['service_id']);
		if ($method === 1) {
			$pay_month = !empty($child_start) ? date('M Y', strtotime($child_start)) : date('M Y');
			$this->db->where('next_pay_date', $child_next);
		} else {
			$pay_month = !empty($child_start) ? date('M Y', strtotime($child_start . ' -1 month')) : date('M Y');
			$this->db->where('start_date', $child_start);
		}
		if (!empty($data['pay_month'])) {
			$pay_month = $data['pay_month'];
		}
		$existing_child = $this->db->get('client_service_charge_details')->row();
		// dd($existing_child);
		// Check if this specific cycle (start_date) already exists in Child
		$now = date('Y-m-d H:i:s');
		$child_data = array(
			'service_id' => $data['service_id'],
			'client_id' => $data['client_id'],
			'pay_amount' => 0,
			'due' => $data['amount'],
			'prv_month_due' => 0,
			'pay_month' => $pay_month,
			'amount' => $data['amount'],
			'start_date' => $child_start,
			'next_pay_date' => $child_next,
			'pay_status' => isset($data['pay_status']) ? $data['pay_status'] : 0,
			'created_at' => $now,
			'updated_at' => $now,
		);

		if (empty($existing_child)) {
			$this->db->insert('client_service_charge_details', $child_data);
			$this->db->where('id', $data['service_id'])->update('client_service_charge', array('next_pay_date' => $child_next));
		} else {
			return false; // Child already exists for this cycle, do not insert duplicate
		}
		return true;
	}

	/**
	 * Get service installments (Child) for a client joined with Parent info
	 * @param int $client_id
	 * @return array
	 */
	public function get_service_charges($client_id) {
        $this->db->select('cscd.*, csc.client_id, csc.project_name, csc.service_type, csc.assign_persons, csc.method, csc.contact_end');
        $this->db->from('client_service_charge_details as cscd');
        $this->db->join('client_service_charge as csc', 'cscd.service_id = csc.id');
		$this->db->where('csc.client_id', $client_id);
        $this->db->order_by('cscd.start_date', 'DESC');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		}
		return array();
	}

	/**
	 * Get the most recent service installment for a client
	 * @param int $client_id
	 * @return object|null
	 */
	public function get_last_service_charge($client_id, $service_id = null) {
		if ($service_id) {
			$sc = $this->db->where('id', $service_id)->get('client_service_charge')->row();
			if ($sc) {
				return $sc;
			}
		}
		if ($client_id) {
			$sc = $this->db->where('client_id', $client_id)->order_by('id', 'DESC')->get('client_service_charge')->row();
			if ($sc) {
				return $sc;
			}
		}
		return null;
	}

	/// leads
	public function get_leads() {
	  return $query = $this->db->query("SELECT * from xin_leads");
	}

	public function get_all_leads() {
	  $query = $this->db->query("SELECT * from xin_leads");
	  return $query->result();
	}

	public function read_lead_info($id) {

		$sql = "SELECT * FROM xin_leads WHERE client_id = ?";
		$binds = array($id);
		$query = $this->db->query($sql, $binds);
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	// get single user > by email
	public function read_lead_info_byemail($email) {

		$sql = "SELECT * FROM xin_leads WHERE email = ?";
		$binds = array($email);
		$query = $this->db->query($sql, $binds);

		return $query;
	}

	// Read data from database to show data in admin page
	public function read_lead_information($username) {

		$sql = "SELECT * FROM xin_leads WHERE email = ?";
		$binds = array($username);
		$query = $this->db->query($sql, $binds);

		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return false;
		}
	}

	// Function to add record in table
	public function add_lead($data){
		$this->db->insert('xin_leads', $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	// Function to Delete selected record from table
	public function delete_lead_record($id){
		$this->db->where('client_id', $id);
		$this->db->delete('xin_leads');

	}

	// Function to update record in table
	public function update_lead_record($data, $id){
		$this->db->where('client_id', $id);
		if( $this->db->update('xin_leads',$data)) {
			return true;
		} else {
			return false ;
		}
	}

	/**
	 * Add project data to xin_projects table
	 * @param array $project_data
	 * @return bool
	 */
	public function add_project($project_data) {
		$this->db->insert('xin_projects', $project_data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	/**
	 * Get last project record for a client
	 * @param int $client_id
	 * @return object|null
	 */
	public function get_last_project($client_id) {
		if (!$client_id) return null;
		$this->db->where('client_id', $client_id);
		$this->db->order_by('created_at', 'DESC');
		$this->db->limit(1);
		$q = $this->db->get('xin_projects');
		if ($q && $q->num_rows() > 0) {
			return $q->row();
		}
		return null;
	}
}
?>
