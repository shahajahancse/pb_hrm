<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Attendance_request extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
    }
    /**
     * demo method
     *
     * @link [api/user/demo]
     * @method POST
     * @return Response|void
     */

    public function index()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data=$user_info['user_info'];
            if (!empty($this->input->post('from_date'))) {
                $from_date=date('Y-m-d 00:00:00',strtotime($this->input->post('from_date')));
            } else {
                $from_date=date('Y-m-d 00:00:00');
            }
            if (!empty($this->input->post('to_date'))) {
                $to_date=date('Y-m-d 23:59:59',strtotime($this->input->post('to_date')));
            } else {
                $to_date=date('Y-m-d 23:59:59');
            }
            $userid=$user_data->user_id;
            $role_id=$user_data->user_role_id;
            $this->db->select("ca.*,xe.first_name,xe.last_name");
            $this->db->from("attendance_request ca")->join('xin_employees xe', 'ca.emp_id = xe.user_id');
            if ($role_id == 3) {
                $this->db->where("ca.emp_id", $userid);
            }
            $data['attendance_request'] = $this->db->where("ca.time BETWEEN '$from_date' AND '$to_date'")
                                        ->order_by('ca.id', 'desc')->get()->result();

            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  $data,
            ], 200);
        } else {
            $this->api_return([
                'status'  =>   false,
                'message'  =>   'Unauthorized User',
                'data'     =>   [],
            ], 404);
        }
    }

    public function add()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data=$user_info['user_info'];
            $userid=$user_data->user_id;
            $this->load->library('form_validation');
            $this->form_validation->set_rules('type', 'Type', 'trim|required');
            $this->form_validation->set_rules('location_latitude', 'Location Latitude', 'trim|required');
            $this->form_validation->set_rules('location_longitude', 'Location Longitude', 'trim|required');
            $this->form_validation->set_rules('remarks', 'Remarks', 'trim|required');
            $this->form_validation->set_rules('lunch_type', 'Lunch Type', 'trim');
            if ($this->form_validation->run() == true) {
                $emp_id = $userid;
                $type = $this->input->post('type');
                $location_latitude = $this->input->post('location_latitude');
                $location_longitude = $this->input->post('location_longitude');
                $remarks = $this->input->post('remarks');
                $lunch_type = $this->input->post('lunch_type');
                $time = date('Y-m-d H:i:s');
                $live_image = null;
                if (!empty($_POST['live_image'])) {
                    $base64String = $_POST['live_image'];
                    preg_match('/^data:image\/(.*);base64,/', $base64String, $output_array);
                    if(isset($output_array[1])){
                        $fileExtension = $output_array[1];
                        $base64String = preg_replace('/^data:image\/(.*);base64,/', '', $base64String);
                        $imageData = base64_decode($base64String);
                        $filename = 'live_image_' . time() . '.' . $fileExtension;
                        $imagePath = FCPATH . 'uploads/live_image/' . $filename;
                        if (!is_dir(FCPATH . 'uploads/live_image/')) {
                            mkdir(FCPATH . 'uploads/live_image/', 0777, true);
                        }
                        file_put_contents($imagePath, $imageData);
                        $live_image = 'uploads/live_image/' . $filename;
                    }else{
                        $this->api_return([
                            'status'  =>   false,
                            'message'  =>   'Image Problem Found',
                            'data'     =>   [],
                        ], 404);
                    }
                }

                // lunch type 1 means lunch take out side office, else means lunch take in the office
                $row = $this->db->where('date', date('Y-m-d'))->get('lunch')->row();
                if (!empty($lunch_type) && $lunch_type == 1 && empty($row)) {
                    $lunch_data = array(
                        'emp_id'     => $emp_id,
                        'off_day'    => date('Y-m-d'),
                        'status'     => 1, // 1 lunch off and 2 lunch on
                        'extra'      => 0, // 1 extra lunch on and 0 for normal
                        'extra_qty'  => 0,
                        'remark'    => 'Taking lunch outside',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    );
                    $check = $this->db->where('emp_id', $emp_id)->where('off_day', date('Y-m-d'))->get('lunch_today_off_request')->row();
                    if (empty($check)) {
                        $this->db->insert('lunch_today_off_request', $lunch_data);
                    } else {
                        $lunch_data = array(
                            'status'     => 1, // 1 lunch off and 2 lunch on
                            'extra'      => 0, // 1 extra lunch on and 0 for normal
                            'extra_qty'  => 0,
                            'remark'    => 'Taking lunch outside',
                            'updated_at' => date('Y-m-d H:i:s'),
                        );
                        $this->db->where('emp_id', $emp_id)->where('off_day', date('Y-m-d'))->update('lunch_today_off_request', $lunch_data);
                    }

                    // get lunch package price
                    $lunch_amt=$this->db->order_by('effective_date','DESC')->get('lunch_package')->row()->office_give_tk;
                    // insert into lunch package history to pay the amount to employee
                    $allowance = array(
                        'emp_id' => $emp_id,
                        'type' => 1, // 1 for lunch allowance
                        'pay_amount' => $lunch_amt,
                        'status' => 2, // 1 for approved and 2 for applied 0 for rejected
                        'effective_month' => date('Y-m-01'),
                        'remarks' => $remarks,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                        'created_by' => $emp_id,
                        'updated_by' => $emp_id,
                    );
                    $today = date('Y-m-d');
                    $this->db->where('created_at >=', $today . ' 00:00:00')->where('created_at <=', $today . ' 23:59:59');
                    $all_check=$this->db->where('emp_id', $emp_id)->where('type', 1)->get('xin_allowance_employees')->row();
                    if (empty($all_check)) {
                        $this->db->insert('xin_allowance_employees', $allowance);
                    }
                }

                $proxi_id  = $this->db->where('emp_id', $emp_id)->get('xin_proxi')->row()->proxi_id;
                $data = array(
                    'emp_id' => $emp_id,
                    'proxi_id' => $proxi_id,
                    'status' => 0,
                    'type' => $type,
                    'location_latitude' => $location_latitude,
                    'location_longitude' => $location_longitude,
                    'live_image' => $live_image,
                    'remarks' => $remarks,
                    'time' => $time,
                );
                $insert = $this->db->insert('attendance_request', $data);
                if ($insert) {
                    $this->api_return([
                        'status'    =>  true,
                        'message'    =>  'successful',
                        'lunch_status' => !empty($row) && $lunch_type == 1 ? 'Lunch already ordered' : '',
                        'data'       =>  $data,
                    ], 200);
                } else {
                    $this->api_return([
                        'status'  =>   false,
                        'message'  =>   'Unsuccessful',
                        'data'     =>   [],
                    ], 404);
                }
            } else {
                $this->api_return([
                    'status'  =>   false,
                    'message'  =>   validation_errors(),
                    'data'     =>   [],
                ], 404);
            }
        } else {
            $this->api_return([
                'status'  =>   false,
                'message'  =>   'Unauthorized User',
                'data'     =>   [],
            ], 404);
        }
    }

    public function lunch_outsite_office()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {
            $user_data=$user_info['user_info'];
            $userid=$user_data->user_id;
            $this->load->library('form_validation');
            $this->form_validation->set_rules('lunch_type', 'Lunch Type', 'trim|required');
            if ($this->form_validation->run() == true) {
                $emp_id = $userid;
                $lunch_type = $this->input->post('lunch_type');
                $remarks = $this->input->post('remarks');
                $time = date('Y-m-d H:i:s');

                // lunch type 1 means lunch take out side office, else means lunch take in the office
                $row = $this->db->where('date', date('Y-m-d'))->get('lunch')->row();
                if (empty($row)) {
                    $lunch_data = array(
                        'emp_id'     => $emp_id,
                        'off_day'    => date('Y-m-d'),
                        'status'     => 1, // 1 lunch off and 2 lunch on
                        'extra'      => 0, // 1 extra lunch on and 0 for normal
                        'extra_qty'  => 0,
                        'remark'    => $remarks,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    );
                    $check = $this->db->where('emp_id', $emp_id)->where('off_day', date('Y-m-d'))->get('lunch_today_off_request')->row();
                    if (empty($check)) {
                        $this->db->insert('lunch_today_off_request', $lunch_data);
                    } else {
                        $lunch_data = array(
                            'status'     => 1, // 1 lunch off and 2 lunch on
                            'extra'      => 0, // 1 extra lunch on and 0 for normal
                            'extra_qty'  => 0,
                            'remark'    => $remarks,
                            'updated_at' => date('Y-m-d H:i:s'),
                        );
                        $this->db->where('emp_id', $emp_id)->where('off_day', date('Y-m-d'))->update('lunch_today_off_request', $lunch_data);
                    }

                    // get lunch package price
                    $lunch_amt=$this->db->order_by('effective_date','DESC')->get('lunch_package')->row()->office_give_tk;
                    // insert into lunch package history to pay the amount to employee
                    $allowance = array(
                        'emp_id' => $emp_id,
                        'type' => 1, // 1 for lunch allowance else not lunch allowance
                        'pay_amount' => $lunch_amt,
                        'status' => 2, // 1 for approved and 2 for applied 0 for rejected
                        'effective_month' => date('Y-m-01'),
                        'remarks' => $remarks,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                        'created_by' => $emp_id,
                        'updated_by' => $emp_id,
                    );
                    $today = date('Y-m-d');
                    $this->db->where('created_at >=', $today . ' 00:00:00')->where('created_at <=', $today . ' 23:59:59');
                    $all_check=$this->db->where('emp_id', $emp_id)->where('type', 1)->get('xin_allowance_employees')->row();
                    if (empty($all_check)) {
                        $this->db->insert('xin_allowance_employees', $allowance);
                        $this->api_return([
                            'status'    =>  true,
                            'message'    =>  'successful',
                            'data'       =>  [],
                        ], 200);
                    }else{
                        $this->api_return([
                            'status'    =>  true,
                            'message'    =>  'Already Exist',
                            'data'       =>  [],
                        ], 200);
                    }

                } else {
                    $this->api_return([
                        'status'  =>   false,
                        'message'  =>   'Lunch already ordered',
                        'data'     =>   [],
                    ], 404);
                }
            } else {
                $this->api_return([
                    'status'  =>   false,
                    'message'  =>   validation_errors(),
                    'data'     =>   [],
                ], 404);
            }
        } else {
            $this->api_return([
                'status'  =>   false,
                'message'  =>   'Unauthorized User',
                'data'     =>   [],
            ], 404);
        }
    }

    public function get_division()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {

            $emp_divisions=$this->db->select('*')->from('emp_divisions')->get()->result();
            $data['emp_divisions']=$emp_divisions;


            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  $data,
            ], 200);
        } else {
            $this->api_return([
                'status'  =>   false,
                'message'  =>   'Unauthorized User',
                'data'     =>   [],
            ], 404);
        }
    }

    public function get_district()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {

            $emp_districts=$this->db->select('*')
                            ->from('emp_districts')
                            ->where('div_id', $this->input->post('division_id'))
                            ->get()->result();
            $data['emp_districts']=$emp_districts;






            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  $data,
            ], 200);

        } else {
            $this->api_return([
                'status'  =>   false,
                'message'  =>   'Unauthorized User',
                'data'     =>   [],
            ], 404);
        }
    }
    public function get_upazila()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);
        if ($user_info['status'] == true) {

            $emp_upazilas=$this->db->select('*')
            ->from('emp_upazilas')
            ->where('dis_id', $this->input->post('district_id'))
            ->where('div_id', $this->input->post('division_id'))
            ->get()->result();

            $data['emp_upazilas']=$emp_upazilas;
            $this->api_return([
                'status'    =>  true,
                'message'    =>  'successful',
                'data'       =>  $data,
            ], 200);
        } else {
            $this->api_return([
                'status'  =>   false,
                'message'  =>   'Unauthorized User',
                'data'     =>   [],
            ], 404);
        }
    }

}
