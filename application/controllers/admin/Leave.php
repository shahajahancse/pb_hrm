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
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Leave extends MY_Controller
{

	public function __construct()
   {
      parent::__construct();
      //load the login model
      $this->load->model('Company_model');
		$this->load->model('Xin_model');
		$this->load->model('Timesheet_model');
   }

   /*Function to set JSON output*/
	public function output($Return=array()){
		/*Set response header*/
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		/*Final JSON response*/
		exit(json_encode($Return));
	}


	//leave calendar
	public function calendar() {

		$session = $this->session->userdata('username');
		if(empty($session)){
			redirect('admin/');
		}
		$data['title'] = $this->lang->line('xin_hr_leave_calendar');
		$data['breadcrumbs'] = $this->lang->line('xin_hr_leave_calendar');
		$data['path_url'] = 'calendar_leave';
		$role_resources_ids = $this->Xin_model->user_role_resource();
		if(in_array('102',$role_resources_ids)) {
			$data['subview'] = $this->load->view("admin/leave/leave_calendar", $data, TRUE);
			$this->load->view('admin/layout/layout_main', $data); //page load
		} else {
			redirect('admin/dashboard');
		}
	}

	// attandance view code here
	public function emp_leave(){
		$session = $this->session->userdata( 'username' );
		$userid  = $session[ 'user_id' ];
		$firstdate = $this->input->post('firstdate');
		$seconddate = $this->input->post('seconddate');

		$this->db->select("*");
		$this->db->where("employee_id", $userid);
		if ($firstdate!=null && $seconddate!=null){
			$f1_date=date('Y-m-d',strtotime($firstdate));
			$f2_date=date('Y-m-d',strtotime($seconddate));

			$this->db->where("from_date BETWEEN '$f1_date' AND '$f2_date'");
			$this->db->order_by("from_date", "desc");
			$data['alldata'] = $this->db->get('xin_leave_applications')->result();
			$data['tablebody'] 		= $this->load->view("admin/leave/emp_leave_table", $data, TRUE);
			echo $data['tablebody'] ;
		}else{

			$f1_date = date('Y-m-d', strtotime('-1 year'));
			$today = date('Y-m-d');
			//$this->db->where('from_date >=', $f1_date)->where('from_date <=', $today)->order_by('from_date', 'DESC');
			$data['alldata'] = $this->db->order_by("from_date", "desc")->get('xin_leave_applications')->result();
			// dd($data['alldata'] );

			$data['session'] 			= $session;
			$data['title'] 			= 'Leave | '.$this->Xin_model->site_title();

			$data['breadcrumbs']	= 'Leave | Employee Leave';
			$data['tablebody'] 		= $this->load->view("admin/leave/emp_leave_table", $data, TRUE);
			$data['subview'] 		= $this->load->view("admin/leave/emp_leave", $data, TRUE);
									$this->load->view('admin/layout/layout_main', $data);
	    }
    }

	// attandance view code here
	public function emp_applied_leave(){
		$session = $this->session->userdata( 'username' );
		$user_id = $session[ 'user_id' ];
		$extra_result = $this->db->select('user_id')
			->from('xin_employees')
			->where('lead_user_id', $user_id)
			->get()
			->result_array();

		$extra = array_column($extra_result, 'user_id');
		$f1_date = date('Y-m-d', strtotime('-1 year'));
		$data['alldata'] = array();
		if (!empty($extra)) {
			$data['alldata'] = $this->db->select('xin_leave_applications.*, xin_employees.first_name, xin_employees.last_name')
						->from('xin_leave_applications')
						->join('xin_employees', 'xin_employees.user_id = xin_leave_applications.employee_id', 'LEFT')
						->where_in('xin_employees.status', [1,4,5])
						->where_in('xin_leave_applications.employee_id', $extra)
						->where('xin_leave_applications.from_date >=', $f1_date) // 🔥 same fix এখানে
						->order_by('xin_leave_applications.leave_id', 'DESC')
						->get()
						->result();
		}
		$data['session'] 			= $session;
		$data['title'] 			= 'Leave | '.$this->Xin_model->site_title();
		$data['breadcrumbs']	= 'Leave | Employee Leave';
		$data['subview'] 		= $this->load->view("admin/leave/emp_applied_leave", $data, TRUE);
								$this->load->view('admin/layout/layout_main', $data);
   }


   public function leave_delete($id)
   {
		$session = $this->session->userdata( 'username' );
		$userid  = $session[ 'user_id' ];
		$row = $this->db->where('leave_id', $id)->get('xin_leave_applications')->row();
		if (!empty($row) && $this->db->where('leave_id', $id)->delete('xin_leave_applications')) {
			$data = array(
				'service_id' => $id,
				'type' => 'leave',
				'activity_json' => json_encode($row),
				'created_at' => date('Y-m-d H:i:s'),
				'created_by' => $userid
			);
			$this->db->insert('xin_activity_log', $data);
		}

		$this->session->set_flashdata('error', 'Successfully Delete Done');
		redirect('admin/leave/emp_leave');
   }

    public function emp_holyday(){
		$session = $this->session->userdata('username');
		//  dd($session['user_id']);
		if(empty($session)){
			redirect('admin/');
		}
		$session = $this->session->userdata( 'username' );
		$userid  = $session[ 'user_id' ];
		$firstdate = $this->input->post('firstdate');
		$seconddate = $this->input->post('seconddate');

		$this->db->select("*");
		if ($firstdate!=null && $seconddate!=null){
			$f1_date=date('Y-m-d',strtotime($firstdate));
			$f2_date=date('Y-m-d',strtotime($seconddate));
			$this->db->where("start_date BETWEEN '$f1_date' AND '$f2_date'");
			$this->db->order_by("holiday_id", "desc");
			$data['allevent']   = $this->db->get('xin_holidays')->result();
			$data['tablebody'] = $this->load->view("admin/leave/emp_holyday_table", $data, TRUE);
			echo $data['tablebody'] ;
		}else{
			$this->db->order_by("holiday_id", "desc");
			$data['allevent'] = $this->db->get('xin_holidays')->result();
			$data['session']     = $session;
			$data['title'] 		 = 'Holyday | '.$this->Xin_model->site_title();
			$data['breadcrumbs'] = 'Holyday';
			$data['tablebody'] 	 = $this->load->view("admin/leave/emp_holyday_table", $data, TRUE);


			$data['subview'] 	 = $this->load->view("admin/leave/emp_holyday", $data, TRUE);
								   $this->load->view('admin/layout/layout_main', $data);
		}
	}
}
?>
