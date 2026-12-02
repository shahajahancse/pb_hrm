<?php
class Import extends CI_Controller {

	function __construct()
	{
		parent::__construct();
	}



	// //this code work to advance salary insert of 01-04-2023
	/* function index(){
		date_default_timezone_set('Asia/Dhaka');

		$file_name = "import/salary.txt";

		if (file_exists($file_name)){
			$lines = file($file_name);
			foreach(array_values($lines)  as $line) {
				list($id, $amt) = preg_split('/\s+/', trim($line));
				$data= array(
                    'grand_net_salary'      => $amt,
                    'other_payment'         => 0,
                    'total_other_payments'  => 0,
                    'modify_salary'         => 0,
                    'm_pay_day'             => 0,
                );
                $this->db->where('employee_id', $id);
                $this->db->where('salary_month', '2023-01');
                $this->db->update('xin_salary_payslips', $data);
			}
			echo "Upload successfully done";
		} else {
			echo "File not found";
		}
	}*/


	function index(){
		// dd("coming soon");
		date_default_timezone_set('Asia/Dhaka');

		// $file_name = "import/remote_emp.txt";
		$file_name = "import/remote_emp_v1.txt";

		if (file_exists($file_name)){
			$lines = file($file_name);
			foreach(array_values($lines) as $key => $line) {
				// dd(str_getcsv(trim($line), "\t"));
				list($fname, $lname, $department, $designation, $uname, $email, $emp_id, $doj, $gender, $dob, $contact, $address, $paddress, $role, $marital, $status, $shift, $salary, $bank, $acc_no) = str_getcsv(trim($line), "\t");

				if($status == 'regular'){
					$status = 1;
				}else if($status == 'left'){
					$status = 2;
				} else {
					$status = 3;
				}
				$dept_id = $this->get_department_id($department);
				$data = array(
					'employee_id'     => $emp_id,
					'first_name'      => $fname,
					'last_name'       => $lname,
					'office_shift_id' => $shift == 'morning' ? 1 : 2,
					'username'        => $uname,
					'email'           => $email,
					'password'        => '$2y$12$8Ay8Wccj3W/uKH0O.SVYKeMIpuLllCF2IPVUUTASoqzJkB6IXLhBS',
					'user_password'   => 'mhl@123',
					'date_of_birth'   => date('Y-m-d', strtotime($dob)),
					'gender'          => $gender,
					'status'          => $status,
					'e_status'        => 0,
					'is_emp_lead'     => 0,
					'lead_user_id'    => 0,
					'user_role_id'    => $this->get_role_id($role),
					'department_id'   => $dept_id,
					'designation_id'  => $this->get_designation_id($dept_id, $designation),
					'company_id'      => 1,
					'location_id'     => 1,
					'view_companies_id' => 1,
					'salary_template' => 1,
					'hourly_grade_id' => 1,
					'monthly_grade_id' => 1,
					'date_of_joining' => date('Y-m-d', strtotime($doj)),
					'notify_incre_prob' => '2023-12-31',
					'date_of_leaving' => '2023-12-31',
					'marital_status'  => $marital,
					'salary'		  => $salary,
					'wages_type'      => 'monthly',
					'address'         => $address,
					'per_address' 	  => $paddress,
					'state'           => 0,
					'city'            => 0,
					'zipcode'         => 0,
					'profile_picture' => 'no_image.png',
					'profile_background' => 'no_image.png',
					'resume'          => 'no_image.png',
					'skype_id'        => 'no_image.png',
					'contact_no'      => $contact,
					'facebook_link'   => 'no_image.png',
					'twitter_link'    => 'no_image.png',
					'blogger_link'    => 'no_image.png',
					'linkdedin_link'  => 'no_image.png',
					'google_plus_link' => 'no_image.png',
					'instagram_link'  => 'no_image.png',
					'nda_status'      => 0,
					'letter_status'   => 0,
					'is_active'       => 1,
					'created_at' 	  => date('Y-m-d H:i:s'),
				);
				// dd($data);
				$this->db->where('email', $email);
				$exists = $this->db->get('xin_employees')->row();
				if (!$exists) {
					$this->db->insert('xin_employees', $data);
					$id = $this->db->insert_id();
				} else {
					$id = $exists->user_id;
				}
				echo $key . " Processed: $fname $lname (ID: $id)<br>";
			}
			echo "Upload successfully done";
		} else {
			echo "File not found";
		}
	}

	function get_role_id($role_name){
		$role = $this->db->select('role_id')->from('xin_user_roles')->where('role_name', $role_name)->get()->row();
		return $role ? $role->role_id : 8; // default to 8 if not found and 8 is Remote Employee role
	}

	function get_department_id($name){
		$dpt = $this->db->select('department_id')->from('xin_departments')->where('department_name', $name)->get()->row();
		if (empty($dpt)) {
			$data = array(
				'department_name' => $name,
				'company_id'      => 1,
				'location_id'     => 1,
				'created_at'      => date('Y-m-d H:i:s'),
				'status'          => 1,
			);
			$this->db->insert('xin_departments', $data);
			return $this->db->insert_id();
		} else {
			return $dpt ? $dpt->department_id : 6; // default to 6 if not found and 6 is Technical Team id
		}
	}

	function get_designation_id($dept_id, $name){
		$dgn = $this->db->select('designation_id')->from('xin_designations')->where('designation_name', $name)->get()->row();
		if (empty($dgn)) {
			$data = array(
				'designation_name' => $name,
				'department_id'    => $dept_id,
				'company_id'       => 1,
				'created_at'       => date('Y-m-d H:i:s'),
				'status'           => 1,
			);
			$this->db->insert('xin_designations', $data);
			return $this->db->insert_id();
		} else {
			return $dgn ? $dgn->designation_id : 11; // default to 11 if not found and 11 is Software Engineer id
		}
	}


	function entry_email(){
		date_default_timezone_set('Asia/Dhaka');

		$file_name = "import/test.txt";
		$imdata='';

		if (file_exists($file_name)){
			$lines = file($file_name);
			foreach(array_values($lines)  as $line) {
				list($row, $id, $email) = preg_split('/\s+/', trim($line));

				$data= array(
                    'email'      => $email,
                );
                $this->db->where('user_id', $id);
                $this->db->update('xin_employees', $data);

				$pass = $this->db->select('user_password')
				->from('xin_employees')
				->where('user_id', $id)->get()->row();

				if ($pass->user_password) {
					$imdata.= $row .' '. $pass->user_password .'<br>';
				}else{
					$imdata.= $row .' '. '-' .'<br>';
				}
			};

			dd($imdata);
			echo "Upload successfully done";
		} else {
			echo "File not found";
		}
	}


}

?>
