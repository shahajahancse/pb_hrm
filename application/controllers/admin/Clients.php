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
defined('BASEPATH') or exit('No direct script access allowed');

class Clients extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        //load the models
        $this->load->model("Clients_model");
        $this->load->model("Xin_model");
        $this->load->model("Employees_model");
        $this->load->library('email');
    }

    /*Function to set JSON output*/
    public function output($Return = array())
    {
        /*Set response header*/
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        /*Final JSON response*/
        exit(json_encode($Return));
    }

    public function index()
    {
        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if($system[0]->module_projects_tasks != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_project_clients').' | '.$this->Xin_model->site_title();
        $data['all_countries'] = $this->Xin_model->get_countries();
        $data['breadcrumbs'] = $this->lang->line('xin_project_clients');
        $data['path_url'] = 'clients';
        // $role_resources_ids = $this->Xin_model->user_role_resource();
        $data['subview'] = $this->load->view("admin/clients/clients_list", $data, true);
        $this->load->view('admin/layout/layout_main', $data); //page load
    }

    public function clients_list()
    {
        $data['title'] = $this->Xin_model->site_title();
        $session = $this->session->userdata('username');
        if(!empty($session)) {
            $this->load->view("admin/clients/clients_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

		$this->db->select('c.*, csc.id as csc_id')->from('xin_clients as c');
		$this->db->join('client_service_charge as csc', 'csc.client_id = c.client_id', 'left');
		$client = $this->db->get();

        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data = array();
        foreach($client->result() as $r) {
            // get country
            $country = $this->Xin_model->read_country_info($r->country);
            if(!is_null($country)) {
                $c_name = $country[0]->country_name;
            } else {
                $c_name = '--';
            }

			$edit = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_edit').'"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-client_id="'. $r->client_id . '"><span class="fa fa-pencil"></span></button></span>';

			$delete = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_delete').'"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="'. $r->client_id . '"><span class="fa fa-trash"></span></button></span>';

			$view = '<span data-toggle="tooltip" data-placement="top" title="'.$this->lang->line('xin_view').'"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".view-modal-data" data-client_id="'. $r->client_id . '"><span class="fa fa-eye"></span></button></span>';

			// hide "Add existing" when client has any projects in xin_projects
			$proj_exists = $this->db->where('client_id', $r->client_id)->count_all_results('xin_projects') > 0;
			if ($proj_exists) {
				$add_client_info = '';
			} else {
				$add_client_info = '<span data-toggle="tooltip" data-placement="top" title="Add existing"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light" data-toggle="modal" data-target=".add_client_info-modal-data" data-service-id="'. $r->csc_id . '" data-client_id="'. $r->client_id . '"><span class="fa fa-pencil text-success"></span></button></span>';
			}
		    $combhr = $edit.$view.$delete.$add_client_info;
            $data[] = array(
				$combhr,
				$r->name,
				$r->company_name,
				$r->email,
				$r->website_url,
				$c_name,
            );
        }

        $output = array(
			"draw" => $draw,
			"recordsTotal" => $client->num_rows(),
			"recordsFiltered" => $client->num_rows(),
			"data" => $data
		);
        echo json_encode($output);
        exit();
    }

	public function add_client()
	{
		if($this->input->post('add_type') == 'client') {
			// Check validation for user input
			$this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
			$this->form_validation->set_rules('website', 'Website', 'trim|required|xss_clean');
			$this->form_validation->set_rules('city', 'City', 'trim|required|xss_clean');
			$name = $this->input->post('name');
			$company_name = $this->input->post('company_name');
			$client_type = $this->input->post('client_type');
			$email = $this->input->post('email');
			$contact_number = $this->input->post('contact_number');
			$website = $this->input->post('website');
			$address_1 = $this->input->post('address_1');
			$address_2 = $this->input->post('address_2');
			$city = $this->input->post('city');
			$state = $this->input->post('state');
			$data['all_countries'] = $this->Xin_model->get_countries();


			$file = $_FILES['client_photo']['tmp_name'];

			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			/* Server side PHP input validation */
			if($name === '') {
				$Return['error'] = $this->lang->line('xin_error_name_field');
			} elseif($email === '') {
				$Return['error'] = $this->lang->line('xin_error_cemail_field');
			} elseif($this->Xin_model->check_client_email($email) > 0) {
				$Return['error'] = $this->lang->line('xin_check_client_email_error');
			} elseif($country === '') {
				$Return['error'] = $this->lang->line('xin_error_country_field');
			}

			/* Check if file uploaded..*/
			elseif($_FILES['client_photo']['size'] == 0) {
				$fname = 'no file';
				$options = array('cost' => 12);
				$password_hash = password_hash($this->input->post('password'), PASSWORD_BCRYPT, $options);

				$data = array(
					'name' => $this->input->post('name'),
					'type' => $this->input->post('client_type'),
					'company_name' => $this->input->post('company_name'),
					'email' => $this->input->post('email'),
					'client_password' => $password_hash,
					'client_profile' => '',
					'contact_number' => $this->input->post('contact_number'),
					'website_url' => $this->input->post('website'),
					'address_1' => $this->input->post('address_1'),
					'address_2' => $this->input->post('address_2'),
					'city' => $this->input->post('city'),
					'state' => $this->input->post('state'),
					'zipcode' => $this->input->post('zipcode'),
					'person_name_a' => $this->input->post('person_name_a'),
					'person_phn_a' => $this->input->post('person_phn_a'),
					'person_email_a' => $this->input->post('person_email_a'),
					'person_name_b' => $this->input->post('person_name_b'),
					'person_phn_b' => $this->input->post('person_phn_b'),
					'person_email_b' => $this->input->post('person_email_b'),
					'country' => $this->input->post('country'),
					'is_active' => 1,
					'created_at' => date('Y-m-d H:i:s'),
				);

				$result = $this->Clients_model->add($data);
				if ($result == true) {
					//get setting info
					$setting = $this->Xin_model->read_setting_info(1);
					$company = $this->Xin_model->read_company_setting_info(1);
					if($setting[0]->enable_email_notification == 'yes') {
						// load email library
						//$this->load->library('email');
						$this->email->set_mailtype("html");

						//get company info
						$cinfo = $this->Xin_model->read_company_setting_info(1);
						//get email template
						$template = $this->Xin_model->read_email_template(16);

						$subject = $template[0]->subject.' - '.$cinfo[0]->company_name;
						$logo = base_url().'uploads/logo/signin/'.$company[0]->sign_in_logo;

						// get user full name
						$full_name = $this->input->post('name');

						$message = '
							<div style="background:#f6f6f6;font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px;margin:0;padding:0;padding: 20px;">
							<img src="'.$logo.'" title="'.$cinfo[0]->company_name.'"><br>'.str_replace(array("{var site_name}","{var site_url}","{var client_name}","{var email}","{var password}"), array($cinfo[0]->company_name,site_url(),$full_name,$this->input->post('email'),$this->input->post('password')), htmlspecialchars_decode(stripslashes($template[0]->message))).'</div>';

						hrsale_mail($cinfo[0]->email, $cinfo[0]->company_name, $this->input->post('email'), $subject, $message);
					}
				}
			} else {
				$fname = '';
				if(is_uploaded_file($_FILES['client_photo']['tmp_name'])) {
					//checking image type
					$allowed =  array('png','jpg','jpeg','gif');
					$filename = $_FILES['client_photo']['name'];
					$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

					if(in_array($ext, $allowed)) {
						$tmp_name = $_FILES["client_photo"]["tmp_name"];
						$bill_copy = FCPATH."uploads/clients/";
						$newfilename = 'client_photo_'.round(microtime(true)).'.'.$ext;
						if(!is_dir($bill_copy) && !mkdir($bill_copy, 0755, true)) {
							$Return['error'] = $this->lang->line('xin_error_msg');
						} elseif(!move_uploaded_file($tmp_name, $bill_copy.$newfilename)) {
							$Return['error'] = $this->lang->line('xin_error_msg');
						} else {
							$fname = $newfilename;
						}
					} else {
						$Return['error'] = $this->lang->line('xin_error_attatchment_type');
					}
				}
				if($Return['error'] != '') {
					$this->output($Return);
				}
				$options = array('cost' => 12);
				$password_hash = password_hash($this->input->post('password'), PASSWORD_BCRYPT, $options);

				$data = array(
					'name' => $this->input->post('name'),
					'type' => $this->input->post('client_type'),
					'company_name' => $this->input->post('company_name'),
					'email' => $this->input->post('email'),
					'client_password' => $password_hash,
					'client_profile' => $fname,
					'contact_number' => $this->input->post('contact_number'),
					'website_url' => $this->input->post('website'),
					'address_1' => $this->input->post('address_1'),
					'address_2' => $this->input->post('address_2'),
					'city' => $this->input->post('city'),
					'state' => $this->input->post('state'),
					'zipcode' => $this->input->post('zipcode'),
					'person_name_a' => $this->input->post('person_name_a'),
					'person_phn_a' => $this->input->post('person_phn_a'),
					'person_email_a' => $this->input->post('person_email_a'),
					'person_name_b' => $this->input->post('person_name_b'),
					'person_phn_b' => $this->input->post('person_phn_b'),
					'person_email_b' => $this->input->post('person_email_b'),
					'country' => $this->input->post('country'),
					'is_active' => 1,
					'created_at' => date('Y-m-d H:i:s'),
				);
				$result = $this->Clients_model->add($data);
				if ($result == true) {
					//get setting info
					$setting = $this->Xin_model->read_setting_info(1);
					$company = $this->Xin_model->read_company_setting_info(1);
					if($setting[0]->enable_email_notification == 'yes') {
						// load email library
						//$this->load->library('email');
						$this->email->set_mailtype("html");

						//get company info
						$cinfo = $this->Xin_model->read_company_setting_info(1);
						//get email template
						$template = $this->Xin_model->read_email_template(16);

						$subject = $template[0]->subject.' - '.$cinfo[0]->company_name;
						$logo = base_url().'uploads/logo/signin/'.$company[0]->sign_in_logo;

						// get user full name
						$full_name = $this->input->post('name');

						$message = '
							<div style="background:#f6f6f6;font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px;margin:0;padding:0;padding: 20px;">
							<img src="'.$logo.'" title="'.$cinfo[0]->company_name.'"><br>'.str_replace(array("{var site_name}","{var site_url}","{var username}","{var email}","{var password}"), array($cinfo[0]->company_name,site_url(),$this->input->post('username'),$this->input->post('email'),$this->input->post('password')), htmlspecialchars_decode(stripslashes($template[0]->message))).'</div>';

						hrsale_mail($cinfo[0]->email, $cinfo[0]->company_name, $this->input->post('email'), $subject, $message);
					}
				}
			}

			if($Return['error'] != '') {
				$this->output($Return);
			}

			if ($result == true) {
				$Return['result'] = $this->lang->line('xin_project_client_added');
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;
		}
	}

	public function add_client_modal()
	{
		if ($this->input->post('add_type') == 'client_modal') {
			$Return = array('result' => '', 'error' => '', 'client_id' => '', 'client_name' => '');

			if ($this->input->post('name') === '') {
				$Return['error'] = $this->lang->line('xin_error_name_field');
			} elseif ($this->input->post('email') === '') {
				$Return['error'] = $this->lang->line('xin_error_cemail_field');
			} elseif ($this->Xin_model->check_client_email($this->input->post('email')) > 0) {
				$Return['error'] = $this->lang->line('xin_check_client_email_error');
			} elseif ($this->input->post('address') === '') {
				$Return['error'] = 'The Address field is required.';
			}

			if ($Return['error'] != '') {
				$this->output($Return);
			}

			$data = array(
				'name' => $this->input->post('name'),
				'email' => $this->input->post('email'),
				'address_1' => $this->input->post('address'),
				'is_active' => 1,
				'country'	=> 18,
				'created_at' => date('Y-m-d H:i:s'),
			);
			$result = $this->Clients_model->add($data);
			if ($result == TRUE) {
				$client_id = $this->db->insert_id();
				$Return['result'] = 'Client added.';
				$Return['client_id'] = $client_id;
				$Return['client_name'] = $this->input->post('name');
			} else {
				$Return['error'] = 'Bug Something wrong, please try again.';
			}
			$this->output($Return);
			exit;
		}
	}

	/**
	 * Add client service charge and project details (from modal)
	 */
	public function add_client_service()
	{
		if($this->input->post('add_type') == 'client_service') {
			$Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
			$Return['csrf_hash'] = $this->security->get_csrf_hash();

			$service_type_raw = $this->input->post('service_type');
			$project_name = trim((string)$this->input->post('project_name'));
			$amount = $this->input->post('amount');
			$start_date = $this->input->post('start_date');
			$next_pay_date = $this->input->post('next_pay_date');
			$client_id = $this->input->post('client_id');
			$service_charge_id = $this->input->post('service_charge_id') ? $this->input->post('service_charge_id') : null;

			// mapping helpers: label -> numeric and numeric -> label
			$type_label_to_num = array('weekly' => 1, 'monthly' => 2, 'yearly' => 3);
			$type_num_to_label = array(1 => 'weekly', 2 => 'monthly', 3 => 'yearly');

			// normalize incoming service_type to numeric (1,2,3)
			$cur_type_num = null;
			if (is_numeric($service_type_raw)) {
				$stn = intval($service_type_raw);
				if (isset($type_num_to_label[$stn])) {
					$cur_type_num = $stn;
				}
			} else {
				$st = strtolower(trim($service_type_raw));
				if (isset($type_label_to_num[$st])) {
					$cur_type_num = $type_label_to_num[$st];
				}
			}

			// Service interval calculation for next_pay_date
			if ($cur_type_num === 1) {
				$expected_interval = '+7 days';
			} elseif ($cur_type_num === 3) {
				$expected_interval = '+1 year';
			} else {
				$expected_interval = '+1 month';
			}
			$expected_next_date = date('Y-m-d', strtotime($expected_interval, strtotime($start_date)));

			if (empty($service_charge_id) && $expected_next_date != date('Y-m-d', strtotime($next_pay_date))) {
				$Return['error'] = 'Next pay date is not valid.';
			} elseif (strtotime($next_pay_date) < strtotime($start_date)) {
				$Return['error'] = 'Next pay date cannot be earlier than start date.';
			}
			if($client_id === '') {
				$Return['error'] = 'Client id is required.';
			} elseif($project_name === '') {
				$Return['error'] = 'Project title is required.';
			} elseif($cur_type_num === null) {
				$Return['error'] = 'Service type is required.';
			} elseif($amount === '' || !is_numeric($amount)) {
				$Return['error'] = 'Service amount is required and must be numeric.';
			} elseif($start_date === '') {
				$Return['error'] = 'Start date is required.';
			} elseif($next_pay_date === '') {
				$Return['error'] = 'Next pay date is required.';
			}

			if($Return['error'] != '') {
				$this->output($Return);
				exit;
			}

			// Process assign_persons early for duplicate detection
			$assign_persons_arr = $this->input->post('assign_persons');
			$assign_persons = (!empty($assign_persons_arr) && is_array($assign_persons_arr))
				? implode(',', array_map('intval', $assign_persons_arr)) : '';

			// check against last saved record for this client to avoid duplicates
			$method = (int)$this->input->post('method');
			$contact_end = $this->input->post('contact_end');
			if (empty($contact_end)) $contact_end = null;
			$last = $this->Clients_model->get_last_service_charge($client_id, $service_charge_id);
			$is_same = false;
			if ($last) {
				$last_type_num = null;
				if (is_numeric($last->service_type)) {
					$last_type_num = intval($last->service_type);
				} else {
					$lt = strtolower(trim($last->service_type));
					if (isset($type_label_to_num[$lt])) {
						$last_type_num = $type_label_to_num[$lt];
					}
				}
				$amount_same = (floatval($amount) == floatval($last->amount));
				$start_same = (date('Y-m-d', strtotime($start_date)) === date('Y-m-d', strtotime($last->start_date)));
				$next_same = (date('Y-m-d', strtotime($next_pay_date)) === date('Y-m-d', strtotime($last->next_pay_date)));
				$project_same = (trim((string)$project_name) === trim((string)$last->project_name));
				$assign_same = ($assign_persons === trim((string)$last->assign_persons));
				$method_same = ($method === (int)$last->method);
				$last_contact_end = (!empty($last->contact_end) && $last->contact_end != '0000-00-00') ? date('Y-m-d', strtotime($last->contact_end)) : null;
				$contact_end_same = ($contact_end === $last_contact_end);
				if ($cur_type_num === $last_type_num && $amount_same && $start_same && $next_same && $project_same && $assign_same && $method_same && $contact_end_same) {
					$is_same = true;
				}
			}

			if ($is_same) {
				$Return['error'] = 'No changes detected.';
				$this->output($Return);
				exit;
			}

			// Handle file upload for agreement file
			$agreement_file = '';
			if(!empty($_FILES['agreement_file']['name'])) {
				if(is_uploaded_file($_FILES['agreement_file']['tmp_name'])) {
					$tmp_name = $_FILES["agreement_file"]["tmp_name"];
					$agreement_copy = FCPATH."uploads/agreements/";
					$newfilename = 'agreement_'.round(microtime(true)).'_'.$_FILES['agreement_file']['name'];
					if(!is_dir($agreement_copy) && !mkdir($agreement_copy, 0755, true)) {
						$Return['error'] = 'Error creating upload directory.';
					} elseif(!move_uploaded_file($tmp_name, $agreement_copy.$newfilename)) {
						$Return['error'] = 'Error uploading agreement file.';
					} else {
						$agreement_file = $newfilename;
					}
					if($Return['error'] != '') {
						$this->output($Return);
					}
				}
			}

			// Service Charge Data
			$service_data = array(
				'project_name' => $project_name,
				'assign_persons' => $assign_persons,
				'service_type' => $cur_type_num,
				'amount' => $amount,
				'start_date' => $start_date,
				'next_pay_date' => $next_pay_date,
				'method' => $method,
				'contact_end' => $contact_end,
			);
			// dd($service_data);

			// If existing service charge found for this client, update that row.
			// Otherwise insert a new row.
			if (!empty($service_charge_id)) {
				$service_result = $this->db->where('id', $service_charge_id)->update('client_service_charge', $service_data);
			} else {
				$service_data['client_id'] = $client_id;
				$service_result = $this->db->insert('client_service_charge', $service_data);
				$service_charge_id = $this->db->insert_id();
				if ($service_charge_id) {
					$existing_child = $this->db->where('service_id', $service_charge_id)->get('client_service_charge_details')->row();
					if (!$existing_child) {
						$pay_month = ($method === 1)
							? date('M Y', strtotime($start_date))
							: date('M Y', strtotime($start_date . ' -1 month'));
						$this->db->insert('client_service_charge_details', array(
							'service_id' => $service_charge_id,
							'start_date' => $start_date,
							'next_pay_date' => $next_pay_date,
							'pay_month' => $pay_month,
							'pay_status' => 0,
							'created_at' => date('Y-m-d H:i:s'),
						));
					}
				}
			}
			if ($service_result == true) {
				$Return['result'] = 'Service charge saved successfully.';
			} else {
				$Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
			exit;

			// do not auto insert missing cycles if the service charge was not saved successfully, yet we still want to return the result of the add_service_charge operation.
			// 12-08-2026 shahajahan

			if (isset($service_result) && $service_result == true) {
				// Auto insert missing cycles up to the last completed cycle before today.
				$today = date('Y-m-d');
				$current_next = $next_pay_date;

				$latest_parent = $this->db->select('next_pay_date, service_type')
					->from('client_service_charge')
					->where('client_id', $client_id)
					->where('project_name', $project_name)
					->order_by('id', 'DESC')
					->limit(1)
					->get()
					->row();

				if ($latest_parent && !empty($latest_parent->next_pay_date)) {
					$current_next = $latest_parent->next_pay_date;
					$cur_type_num = (int)$latest_parent->service_type;
				}

				$safety_counter = 0;
				while (strtotime($today) > strtotime($current_next) && $safety_counter < 500) {
					if ($this->is_same_service_cycle($current_next, $today, $cur_type_num)) {
						break;
					}

					try {
						$dt = new DateTime($current_next);
						if ($cur_type_num === 1) {
							$dt->modify('+7 day');
						} elseif ($cur_type_num === 2) {
							$dt->modify('+1 month');
						} elseif ($cur_type_num === 3) {
							$dt->modify('+1 year');
						} else {
							break;
						}
						$new_next = $dt->format('Y-m-d');

						$insert_data = $service_data;
						$insert_data['start_date'] = $current_next;
						$insert_data['next_pay_date'] = $new_next;
						$insert_data['pay_status'] = 0;
						$insert_data['cycle_insert'] = true;

						$this->Clients_model->add_service_charge($insert_data);

						$current_next = $new_next;
						$safety_counter++;
					} catch (Exception $e) {
						break;
					}
				}
			}

			$this->output($Return);
			exit;
		}
	}

	private function get_service_charge_next_date($start_date, $service_type)
	{
		if (empty($start_date)) {
			return '';
		}
		try {
			$dt = new DateTime($start_date);
			if ((int)$service_type === 1) {
				$dt->modify('+7 day');
			} elseif ((int)$service_type === 2) {
				$dt->modify('+1 month');
			} elseif ((int)$service_type === 3) {
				$dt->modify('+1 year');
			} else {
				return '';
			}
			return $dt->format('Y-m-d');
		} catch (Exception $e) {
			return '';
		}
	}

	private function is_same_service_cycle($date1, $date2, $service_type)
	{
		if (empty($date1) || empty($date2)) {
			return false;
		}
		if ((int)$service_type === 1) {
			return date('o-W', strtotime($date1)) === date('o-W', strtotime($date2));
		} elseif ((int)$service_type === 2) {
			return date('Y-m', strtotime($date1)) === date('Y-m', strtotime($date2));
		} elseif ((int)$service_type === 3) {
			return date('Y', strtotime($date1)) === date('Y', strtotime($date2));
		}
		return false;
	}

	public function client_read()
    {
        $session = $this->session->userdata('username');
        if(empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('client_id');
        $service_id = $this->input->get('service_id') ? $this->input->get('service_id') : '';
		$result = $this->Clients_model->read_client_info($id);
		if ($result === false || !isset($result[0])) {
			$r = (object) array(
				'client_id' => '',
				'name' => '',
				'type' => '',
				'company_name' => '',
				'client_profile' => '',
				'email' => '',
				'contact_number' => '',
				'website_url' => '',
				'address_1' => '',
				'address_2' => '',
				'city' => '',
				'state' => '',
				'zipcode' => '',
				'person_name_a' => '',
				'person_phn_a' => '',
				'person_email_a' => '',
				'person_name_b' => '',
				'person_phn_b' => '',
				'person_email_b' => '',
				'country' => '',
				'is_active' => ''
			);
		} else {
			$r = $result[0];
		}

		$data = array(
			'service_id' => $service_id,
			'client_id' => $r->client_id,
			'name' => $r->name,
			'type' => $r->type,
			'company_name' => $r->company_name,
			'client_profile' => $r->client_profile,
			'email' => $r->email,
			'contact_number' => $r->contact_number,
			'website_url' => $r->website_url,
			'address_1' => $r->address_1,
			'address_2' => $r->address_2,
			'city' => $r->city,
			'state' => $r->state,
			'zipcode' => $r->zipcode,
			'person_name_a' => $r->person_name_a,
			'person_phn_a' => $r->person_phn_a,
			'person_email_a' => $r->person_email_a,
			'person_name_b' => $r->person_name_b,
			'person_phn_b' => $r->person_phn_b,
			'person_email_b' =>$r->person_email_b,
			'countryid' => $r->country,
			'is_active' => $r->is_active,
			'all_countries' => $this->Xin_model->get_countries(),
		);

		// load existing service charges for the modal
		$data['service_charges'] = $this->Clients_model->get_service_charges($id);
		// last service charge to prefill form
		$last_service_charge = $this->Clients_model->get_last_service_charge($id, $service_id);
		$data['last_service_charge'] = $last_service_charge;
		if (empty($service_id) && $last_service_charge && !empty($last_service_charge->id)) {
			$service_id = $last_service_charge->id;
		}
		$data['service_id'] = $service_id;
		// employees for assign person list
		$data['all_employees'] = $this->Employees_model->get_employees()->result();

        $this->load->view('admin/clients/dialog_clients', $data);
    }
    public function update()
    {

        if($this->input->post('edit_type') == 'client') {

            $id = $this->uri->segment(4);
            if(empty($id)) {
                $id = $this->input->post('_token');
            }
            // Check validation for user input
            $this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
            $this->form_validation->set_rules('website', 'Website', 'trim|required|xss_clean');
            $this->form_validation->set_rules('city', 'City', 'trim|required|xss_clean');

            $name = $this->input->post('name');
            $company_name = $this->input->post('company_name');
            $email = $this->input->post('email');
            $contact_number = $this->input->post('contact_number');
            $website = $this->input->post('website');
            $address_1 = $this->input->post('address_1');
            $address_2 = $this->input->post('address_2');
            $city = $this->input->post('city');
            $state = $this->input->post('state');
            $zipcode = $this->input->post('zipcode');
            $country = $this->input->post('country');

            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $result = false;

            /* Server side PHP input validation */
            if($name === '') {
                $Return['error'] = $this->lang->line('xin_error_name_field');
            }
            elseif($email === '') {
                $Return['error'] = $this->lang->line('xin_error_cemail_field');
            } elseif(!empty($id) && $this->db->where('email', $email)->where('client_id !=', $id)->get('xin_clients')->num_rows() > 0) {
                $Return['error'] = $this->lang->line('xin_check_client_email_error');
            } elseif(empty($id) && $this->Xin_model->check_client_email($email) > 0) {
                $Return['error'] = $this->lang->line('xin_check_client_email_error');
            } elseif($country === '') {
                $Return['error'] = $this->lang->line('xin_error_country_field');
            }
            elseif(empty($_FILES['client_photo']['name']) || !isset($_FILES['client_photo']['size']) || $_FILES['client_photo']['size'] == 0) {
                //$fname = 'no file';
                $no_logo_data = array(
            'name' => $this->input->post('name'),
            'company_name' => $this->input->post('company_name'),
            'email' => $this->input->post('email'),
            'contact_number' => $this->input->post('contact_number'),
            'website_url' => $this->input->post('website'),
            'address_1' => $this->input->post('address_1'),
            'address_2' => $this->input->post('address_2'),
            'city' => $this->input->post('city'),
            'state' => $this->input->post('state'),
            'zipcode' => $this->input->post('zipcode'),
            'person_name_a' => $this->input->post('person_name_a'),
			'person_phn_a' => $this->input->post('person_phn_a'),
			'person_email_a' => $this->input->post('person_email_a'),
			'person_name_b' => $this->input->post('person_name_b'),
			'person_phn_b' => $this->input->post('person_phn_b'),
			'person_email_b' => $this->input->post('person_email_b'),
            'country' => $this->input->post('country'),
            'is_active' => $this->input->post('status'),
            );
                $result = $this->Clients_model->update_record($no_logo_data, $id);
            } else {
                if(is_uploaded_file($_FILES['client_photo']['tmp_name'])) {
                    //checking image type
                    $allowed =  array('png','jpg','jpeg','gif');
                    $filename = $_FILES['client_photo']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                    if(in_array($ext, $allowed)) {
                        $tmp_name = $_FILES["client_photo"]["tmp_name"];
                        $bill_copy = FCPATH."uploads/clients/";
                        $newfilename = 'client_photo_'.round(microtime(true)).'.'.$ext;
                        if(!is_dir($bill_copy) && !mkdir($bill_copy, 0755, true)) {
                            $Return['error'] = $this->lang->line('xin_error_msg');
                        } elseif(!move_uploaded_file($tmp_name, $bill_copy.$newfilename)) {
                            $Return['error'] = $this->lang->line('xin_error_msg');
                        } else {
                            $fname = $newfilename;
                            $data = array(
                            'name' => $this->input->post('name'),
                            'company_name' => $this->input->post('company_name'),
                            'email' => $this->input->post('email'),
                            //'client_username' => $this->input->post('username'),
                            'client_profile' => $fname,
                            'contact_number' => $this->input->post('contact_number'),
                            'website_url' => $this->input->post('website'),
                            'address_1' => $this->input->post('address_1'),
                            'address_2' => $this->input->post('address_2'),
                            'city' => $this->input->post('city'),
                            'state' => $this->input->post('state'),
                            'zipcode' => $this->input->post('zipcode'),
                            'person_name_a' => $this->input->post('person_name_a'),
                            'person_phn_a' => $this->input->post('person_phn_a'),
                            'person_email_a' => $this->input->post('person_email_a'),
                            'person_name_b' => $this->input->post('person_name_b'),
                            'person_phn_b' => $this->input->post('person_phn_b'),
                            'person_email_b' => $this->input->post('person_email_b'),
                            'country' => $this->input->post('country'),
                            'is_active' => $this->input->post('status'),
                            );
                            // update record > model
                            $result = $this->Clients_model->update_record($data, $id);
                        }
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_attatchment_type');
                    }
                } else {
                    $Return['error'] = $this->lang->line('xin_error_msg');
                }
            }

            if($Return['error'] != '') {
                $this->output($Return);
            }

            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_project_client_updated');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }
    public function delete() {

		if($this->input->post('is_ajax')==2) {
			$session = $this->session->userdata('username');
			if(empty($session)){
				redirect('admin/');
			}
			/* Define return | here result is used to return user data and error for error message */
			$Return = array('result'=>'', 'error'=>'', 'csrf_hash'=>'');
			$id = $this->uri->segment(4);
			$Return['csrf_hash'] = $this->security->get_csrf_hash();
			$result = $this->Clients_model->delete_record($id);
			if(isset($id)) {
				$Return['result'] = $this->lang->line('xin_project_client_deleted');
			} else {
				$Return['error'] = $Return['error'] = $this->lang->line('xin_error_msg');
			}
			$this->output($Return);
		}
	}
}





