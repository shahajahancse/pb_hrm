<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accessories extends MY_Controller
{

    public $category = "<script>window.location.replace('category')</script>";
    public $model = "<script>window.location.replace('device_model')</script>";
    public $item = "<script>window.location.replace('index')</script>";
    public $number = "<script>window.location.replace('number_add')</script>";

    public function __construct()
    {
        parent::__construct();
        //load the models
        $this->load->model("Accessories_model");
        $this->load->model("Xin_model");
        $this->load->helper('form');

    }
    public function page_loads()
    {
        $data = $this->session->userdata('username');
        if (empty($data)) {
            redirect('admin/');
        }
        return $data;
    }

    public function index()
    {
        $data = $this->page_loads();
        $data['title'] = 'Item List' . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = "Item List";
        //  $data['path_url'] = "Index";
        $data['results'] = $this->Accessories_model->get_product_reports_info($id = null, $status = null, $category = null);
        $datas['subview'] = $this->load->view('admin/accessories/index', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function category($id = null)
    {
        $data = $this->page_loads();
        $data['title'] = 'Add Category' . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = "Add Category";
        //  $data['path_url'] = "Category";
        $this->form_validation->set_rules('cat_name', 'Category Name', 'required|trim');
        $this->form_validation->set_rules('cat_short_name', 'Category Short Name', 'required|trim');
        $this->form_validation->set_rules('status', 'Status ', 'required|trim');
        if ($this->form_validation->run() == true) {
            $form_data = array(
                'cat_name' => $this->input->post('cat_name'),
                'cat_short_name' => $this->input->post('cat_short_name'),
                'status' => $this->input->post('status'),
            );
            if ($hid = $this->input->post('hidden_id')) {
                $this->db->where('id', $hid)->update('product_accessory_categories', $form_data);
                $this->session->set_flashdata('success', 'Successfully Updated Done');
                echo $this->category;
            } else {
                if ($this->Accessories_model->add_category('product_accessory_categories', $form_data)) {
                    $this->session->set_flashdata('success', 'Successfully Insert Done');
                    echo $this->category;
                } else {
                    $this->session->set_flashdata('success', 'Sorry Something Wrong.');
                    echo $this->category;
                }
            }
        }

        if ($id != null) {
            $data['row'] = $this->db->where('id', $id)->get("product_accessory_categories")->row();
        }

        $data['results'] = $this->db->select('*')->get('product_accessory_categories')->result();
        $datas['subview'] = $this->load->view('admin/accessories/category', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    // public function device_model($id = null){
    //      $data = $this->page_loads();
    //      $data['title'] = 'Add Device Model'.' | '.$this->Xin_model->site_title();
    // 	 $data['breadcrumbs'] = "Add Model";
    //      $this->form_validation->set_rules('cat_id', 'Category Name', 'required|trim');
    //      $this->form_validation->set_rules('model_name', 'Device Model', 'required|trim');
    //      $this->form_validation->set_rules('status', 'Status ', 'required|trim');
    //     if ($this->form_validation->run() == true){

    //         if(!empty($_FILES['image']['name'])){
    //             $config['upload_path'] = 'uploads/accessory_images/';
    //             $config['allowed_types'] = 'jpg|jpeg|png|gif';
    //             $config['file_name'] = $_FILES['image']['name'];
    //             //Load upload library and initialize configuration
    //             $this->load->library('upload',$config);
    //             $this->upload->initialize($config);

    //             if($this->upload->do_upload('image')){
    //                 $uploadData = $this->upload->data();
    //                 $picture = $uploadData['file_name'];
    //             }else{
    //                 $picture = '';
    //             }
    //         } else{
    //                 $picture = '';
    //         }

    //         $form_data = array(
    //             'cat_id'    => $this->input->post('cat_id'),
    //             'model_name'=> $this->input->post('model_name'),
    //             'details'   => $this->input->post('details'),
    //             'status'    => $this->input->post('status'),
    //             'image'     => $picture,
    //         );
    //         if ($hid = $this->input->post('hidden_id')) {
    //             $this->db->where('id', $hid)->update('product_accessories_model', $form_data);
    //             $this->session->set_flashdata('success', 'Successfully Updated Done');
    //              echo $this->model;
    //         } else {
    //             if($this->Accessories_model->add_device('product_accessories_model', $form_data)){
    //                 $this->session->set_flashdata('success', 'Successfully Insert Done');
    //                  echo $this->model;
    //             } else {
    //                 $this->session->set_flashdata('success', 'Sorry Something Wrong.');
    //                  echo $this->model;
    //             }
    //         }
    //     }

    //     if($id != null) {
    //       $data['row']      = $this->Accessories_model->get_cat_model_info($id); // get id wise data
    //     }
    //     $data['categories'] = $this->db->select('*')->get('product_accessory_categories')->result(); //showing category list
    //     $data['results']    = $this->Accessories_model->get_cat_model_info(); //showing data
    //     $datas['subview']   = $this->load->view('admin/accessories/device_model',$data,TRUE);
    //                           $this->load->view('admin/layout/layout_main', $datas);
    // }

    public function device_model($id = null)
    {
        $data = $this->page_loads();
        $data['title'] = 'Add Device Model | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = "Add Model";

        $this->form_validation->set_rules('cat_id', 'Category Name', 'required|trim');
        $this->form_validation->set_rules('model_name', 'Device Model', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|trim');

        if ($this->form_validation->run() == true) {

            $picture = null;

            // ===== IMAGE UPLOAD =====
            if (!empty($_FILES['image']['name'])) {

                $config['upload_path'] = FCPATH . 'uploads/accessory_images/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['encrypt_name'] = true; // 🔥 unique name
                $config['max_size'] = 2048;

                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload('image')) {
                    $uploadData = $this->upload->data();
                    $picture = $uploadData['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }

            // ===== FORM DATA =====
            $form_data = [
                'cat_id' => $this->input->post('cat_id'),
                'model_name' => $this->input->post('model_name'),
                'details' => $this->input->post('details'),
                'status' => $this->input->post('status'),
            ];

            // only set image if uploaded
            if ($picture !== null) {
                $form_data['image'] = $picture;
            }

            // ===== UPDATE =====
            if ($hid = $this->input->post('hidden_id')) {

                $this->db->where('id', $hid)->update('product_accessories_model', $form_data);
                $this->session->set_flashdata('success', 'Successfully Updated');

            }
            // ===== INSERT =====
            else {

                $this->Accessories_model->add_device('product_accessories_model', $form_data);
                $this->session->set_flashdata('success', 'Successfully Inserted');
            }

            redirect('admin/accessories/device_model');
        }

        if ($id != null) {
            $data['row'] = $this->Accessories_model->get_cat_model_info($id);
        }

        $data['categories'] = $this->db->get('product_accessory_categories')->result();
        $data['results'] = $this->Accessories_model->get_cat_model_info();

        $datas['subview'] = $this->load->view('admin/accessories/device_model', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }


    public function number_add($id = null)
    {
        $data = $this->page_loads();
        $data['title'] = 'Add Number' . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = "Add Number";
        // $data['path_url'] = "Number";
        $this->form_validation->set_rules('number', 'Number', 'required|trim');
        $this->form_validation->set_rules('status', 'Number', 'required|trim');
        if ($this->form_validation->run() == true) {
            $form_data = array(
                'number' => $this->input->post('number'),
                'status' => $this->input->post('status'),
            );
            if ($hid = $this->input->post('hidden_id')) {
                $this->db->where('id', $hid)->update('mobile_numbers', $form_data);
                $this->session->set_flashdata('success', 'Successfully Updated Done');
                echo $this->number;
            } else {
                if ($this->Accessories_model->add_category('mobile_numbers', $form_data)) {
                    $this->session->set_flashdata('success', 'Successfully Insert Done');
                    echo $this->number;
                } else {
                    $this->session->set_flashdata('success', 'Sorry Something Wrong.');
                    echo $this->number;
                }
            }
        }
        if ($id != null) {
            $data['row'] = $this->db->where('id', $id)->get("mobile_numbers")->row();
        }
        $data['results'] = $this->db->select('*')->get('mobile_numbers')->result();
        $datas['subview'] = $this->load->view('admin/accessories/number_add', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function delete($id, $table, $url)
    {
        $delete = $this->db->where('id', $id)->delete($table);
        if ($delete) {
            $this->session->set_flashdata('success', 'Successfully Delete Done');
            redirect('admin/accessories/' . $url, ['msg' => 1]);
        } else {
            $this->session->set_flashdata('success', 'Sorry Something Wrong.');
            redirect('admin/accessories/' . $url);
        }

    }

    public function reports()
    {
        $data = $this->page_loads();
        $data['title'] = 'Report' . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = "Report";
        $datas['subview'] = $this->load->view('admin/accessories/reports', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function inventory_report($id = null)
    {
        $this->page_loads();
        $first_date = $this->input->post('first_date') ?: $this->input->get('first_date');
        $second_date = $this->input->post('second_date') ?: $this->input->get('second_date');
        $status = $this->input->post('status') ?: $this->input->get('status');
        $category = $this->input->post('category') ?: $this->input->get('category');
        $user_id = $this->input->post('user_id') ?: $this->input->get('user_id');

        $data['reports'] = $this->Accessories_model->get_product_reports_info(null, $status, $category, $user_id, $first_date, $second_date);

        if (is_string($data["reports"])) {
            echo $data["reports"];
        } else {
            $this->load->view('admin/accessories/inventory_report', $data);
        }
    }

    public function user_report()
    {
        $this->page_loads();
        $user_id = $this->input->get('user_id');
        $status = $this->input->get('status');
        $category = $this->input->get('category');

        if (!empty($user_id) && $user_id !== 'null' && $user_id !== 'undefined') {
            // Single User Report
            $this->db->select('
                employee_using_device.user_id,
                xin_employees.first_name,
                xin_employees.last_name,
                xin_departments.department_name,
                xin_designations.designation_name,
                product_accessories.id as a_id,
                product_accessories.cat_id,
                product_accessories.device_model,
                product_accessories.device_name_id,
                product_accessories.description,
                product_accessories.status,
                product_accessories.remark,
                product_accessory_categories.cat_name,
                product_accessory_categories.cat_short_name,
                product_accessories_model.model_name,
                IFNULL(product_accessories.image, product_accessories_model.image) as image,
                mobile_numbers.number
            ');
            $this->db->from('employee_using_device');
            $this->db->join('xin_employees', 'xin_employees.user_id = employee_using_device.user_id', 'left');
            $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id', 'left');
            $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id', 'left');
            $this->db->join('product_accessories', 'product_accessories.id = employee_using_device.device_id', 'left');
            $this->db->join('product_accessories_model', 'product_accessories_model.id = product_accessories.device_model', 'left');
            $this->db->join('product_accessory_categories', 'product_accessory_categories.id = product_accessories.cat_id', 'left');
            $this->db->join('mobile_numbers', 'product_accessories.number = mobile_numbers.id', 'left');
            $this->db->where('employee_using_device.user_id', $user_id);

            if (!empty($status) && $status !== 'null' && $status !== 'undefined') {
                $this->db->where('product_accessories.status', $status);
            }
            if (!empty($category) && $category !== 'null' && $category !== 'undefined') {
                $this->db->where('product_accessories.cat_id', $category);
            }

            $reports = $this->db->get()->result();

            if (empty($reports)) {
                $emp = $this->db->select('xin_employees.user_id, xin_employees.first_name, xin_employees.last_name, xin_departments.department_name, xin_designations.designation_name')
                    ->from('xin_employees')
                    ->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id', 'left')
                    ->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id', 'left')
                    ->where('xin_employees.user_id', $user_id)
                    ->get()->row();
                if ($emp) {
                    $dummy = new stdClass();
                    $dummy->user_id = $emp->user_id;
                    $dummy->first_name = $emp->first_name;
                    $dummy->last_name = $emp->last_name;
                    $dummy->department_name = $emp->department_name;
                    $dummy->designation_name = $emp->designation_name;
                    $dummy->cat_name = '';
                    $dummy->model_name = 'No Device Assigned';
                    $dummy->device_name_id = 0;
                    $dummy->cat_short_name = '';
                    $dummy->number = '';
                    $dummy->image = '';
                    $reports = array($dummy);
                }
            }

            $data['reports'] = $reports;
            $this->load->view('admin/accessories/user_report', $data);
        } else {
            // All Users Report
            $this->db->select('
                xin_employees.user_id,
                xin_employees.first_name,
                xin_employees.last_name,
                xin_departments.department_name,
                xin_designations.designation_name
            ');
            $this->db->from('xin_employees');
            $this->db->join('employee_using_device', 'employee_using_device.user_id = xin_employees.user_id', 'inner');
            $this->db->join('product_accessories', 'product_accessories.id = employee_using_device.device_id', 'left');
            $this->db->join('xin_departments', 'xin_departments.department_id = xin_employees.department_id', 'left');
            $this->db->join('xin_designations', 'xin_designations.designation_id = xin_employees.designation_id', 'left');

            if (!empty($status) && $status !== 'null' && $status !== 'undefined') {
                $this->db->where('product_accessories.status', $status);
            }
            if (!empty($category) && $category !== 'null' && $category !== 'undefined') {
                $this->db->where('product_accessories.cat_id', $category);
            }

            $this->db->group_by('xin_employees.user_id');
            $this->db->order_by('xin_employees.first_name', 'ASC');

            $data['reports'] = $this->db->get()->result();
            $data['status'] = $status;
            $data['category'] = $category;
            $this->load->view('admin/accessories/all_user_report', $data);
        }
    }

    public function get_model($id = null, $dem = null)
    {
        $rows = $this->db->select('*')->where('cat_id', $id)->get('product_accessories_model')->result();
        $this->load->view('admin/accessories/get_model', array('models' => $rows, 'deivice_id' => $dem));
    }

    public function item_add($id = null)
    {
        $data = $this->page_loads();
        if ($id != null) {
            $data['title'] = 'Update Item' . ' | ' . $this->Xin_model->site_title();
            $data['breadcrumbs'] = "Update Item";
        } else {
            $data['title'] = 'Add Item' . ' | ' . $this->Xin_model->site_title();
            $data['breadcrumbs'] = "Add Item";
        }
        $this->form_validation->set_rules('cat_id', 'Category Name', 'required|trim');
        if ($id != null) {
            $data['row'] = $this->db->select('*')->where('id', $id)->get("product_accessories")->row();
        }
        // dd($data['row']);

        if ($this->form_validation->run() == true) {
            if ($this->input->post('status') == 1) {
                $user_id = $this->input->post('user_id');
            } else {
                $user_id = null;
            }
            $form_data = array(
                'cat_id' => $this->input->post('cat_id'),
                'device_name_id' => $this->input->post('device_name_id'),
                'device_model' => $this->input->post('device_model'),
                'description' => $this->input->post('description'),
                'remark' => $this->input->post('remark'),
                'status' => $this->input->post('status'),
                'number' => $this->input->post('number'),
            );
            if ($hid = $this->input->post('hidden_id')) {
                $this->db->where('id', $hid)->update('product_accessories', $form_data);
                $this->session->set_flashdata('success', 'Successfully Updated Done');
                echo $this->item;
            } else {
                if ($insert = $this->Accessories_model->add_device('product_accessories', $form_data)) {
                    if ($insert) {
                        $lastInsertedId = $this->db->insert_id();
                        $query = $this->db->get_where('product_accessories', array('id' => $lastInsertedId));
                        $result = $query->row();
                        if ($result->id != null) {
                            $data = array(
                                'p_a_id' => $result->id,
                                'provide_by' => $data['user_id'],
                                'provide_date' => date('Y-m-d H:i:s'),
                                'created_by' => $data['user_id'],
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_by' => $data['user_id'],
                                'updated_at' => date('Y-m-d H:i:s'),
                                'status' => 1,
                            );
                            $insert_data = $this->db->insert('product_accessories_working', $data);
                            if ($insert_data) {
                                $this->session->set_flashdata('success', 'Successfully Insert Done');
                                echo $this->item;
                            }
                        } else {
                            $this->session->set_flashdata('success', 'Successfully Insert Done');
                            echo $this->item;
                        }
                    }
                } else {
                    $this->session->set_flashdata('success', 'Sorry Something Wrong.');
                    echo $this->item;
                }
            }
        }
        $data['categories'] = $this->db->select('*')->get('product_accessory_categories')->result();
        $data['models'] = $this->db->select('*')->get('product_accessories_model')->result();
        $data['users'] = $this->db->select('*')->get('xin_employees')->result();
        $datas['subview'] = $this->load->view('admin/accessories/item_add', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function item_lists($id)
    {
        // dd($id);
        if ($id == 1) {
            $data['rows'] = $this->Accessories_model->get_product_reports_info(null, $id, null);
            $this->load->view('admin/accessories/on_working', $data);
        }
        if ($id == 2) {
            $data['rows'] = $this->Accessories_model->get_product_reports_info(null, $id, null);
            $this->load->view('admin/accessories/on_stored', $data);
        }
        if ($id == 3) {
            $data['rows'] = $this->Accessories_model->get_product_reports_info(null, $id, null);
            $this->load->view('admin/accessories/on_servicing', $data);
        }
        if ($id == 4) {
            $data['rows'] = $this->Accessories_model->get_product_reports_info(null, $id, null);
            $this->load->view('admin/accessories/on_destroyed', $data);
        }
        if ($id == 5) {
            $data['rows'] = $this->Accessories_model->get_product_reports_info(null, $id, null);
            $this->load->view('admin/accessories/on_movement', $data);
        }
        if ($id == 6) {
            $data['rows'] = $this->Accessories_model->get_product_reports_info(null, null, null);
            $this->load->view('admin/accessories/on_all', $data);
        }


    }

    public function desk_add()
    {
        $data = $this->page_loads();
        $data['title'] = 'Desk List' . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = "Desk List";
        $datas['subview'] = $this->load->view('admin/accessories/desk_add', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function get_desk_list()
    {
        $tableData = $this->db->select('xin_employees.first_name,xin_employees.last_name,xin_employee_desk.*')
            ->from('xin_employee_desk')
            ->join('xin_employees', 'xin_employees.user_id = xin_employee_desk.user_id', 'left')
            ->order_by('desk_no', 'ASC')
            ->get()
            ->result();

        // Send the data as JSON response
        header('Content-Type: application/json');
        echo json_encode($tableData);
    }

    public function add_desk()
    {
        // dd($_POST);
        $data['desk_no'] = $_POST['desk_no'];
        $data['status'] = $_POST['status'];
        $data['user_id'] = $_POST['user_id'] == null ? '' : $_POST['user_id'];
        $data['floor'] = $_POST['floor'];
        $data['after_desk'] = $_POST['after_desk'];
        $data['description'] = $_POST['description'];

        // dd($_POST);
        $insert = $this->db->insert('xin_employee_desk', $data);
        if ($insert && $_POST['user_id'] != null) {
            $this->db->where('user_id', $_POST['user_id'])->update('xin_employees', ['floor_status' => $_POST['floor']]);
            header('Content-Type: application/json');
            echo json_encode("Desk added successfully");
        }
    }

    public function get_single_desk()
    {
        $recordId = $this->input->get('recordId');
        $recordId = $this->db->escape_str($recordId); // Escape the input to prevent SQL injection

        $query = $this->db->get_where('xin_employee_desk', array('id' => $recordId));

        if ($query->num_rows() > 0) {
            $row = $query->row_array();
            echo json_encode($row);
        } else {
            echo json_encode(['error' => 'Record not found']);
        }

    }

    public function update_desk()
    {
        // dd($_POST);
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $recordId = $this->input->post('recordId');
            $deskNo = $this->input->post('desk_no');
            $after_desk = $this->input->post('after_desk');
            $status = $this->input->post('status');
            $floor = $this->input->post('floor');
            $description = $this->input->post('description');
            $userId = $this->input->post('user_id');
            $data = array(
                'desk_no' => $deskNo,
                'after_desk' => $after_desk,
                'status' => $status,
                'floor' => $floor,
                'description' => $description,
                'user_id' => $userId
            );
            $this->db->where('id', $recordId);
            $result = $this->db->update('xin_employee_desk', $data);
            $msg = "Update successfully";
            $err = 'Update failed';
            $inval = 'Invalid request';
            if ($result) {
                header('Content-Type: application/json');
                echo json_encode($msg);
            } else {
                header('Content-Type: application/json');
                echo json_encode($err);
            }
        } else {
            header('Content-Type: application/json');
            echo json_encode($inval);
        }
    }

    public function check_duplicate($id)
    {
        $this->db->select('*');
        $this->db->where('desk_no', $id);
        $query = $this->db->get('xin_employee_desk');

        $num_rows = $query->num_rows();
        if ($num_rows > 0) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'true']);
        }

    }

    public function delete_desk_list()
    {
        $item_id = $this->input->post('id');
        $this->db->where('id', $item_id);
        return $this->db->delete('xin_employee_desk');
    }

    public function employee_using_device()
    {
        $data['title'] = 'Employee Using Device' . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = "Item List";
        $datas['subview'] = $this->load->view('admin/accessories/employee_using_device', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }
    public function employee_using_device_list()
    {
        // CREATE TABLE `admin_smarthr`.`employee_using_device` ( `id` INT(255) NOT NULL AUTO_INCREMENT ,  `user_id` INT(255) NOT NULL ,  `device_id` INT(255) NOT NULL ,    PRIMARY KEY  (`id`)) ENGINE = InnoDB;

        $employee_id = $this->input->post('employee_id');
        $this->db->select('
        employee_using_device.*,
        xin_employees.first_name,
        xin_employees.last_name,
        product_accessories.id as product_id,
        product_accessories.device_name_id,
        product_accessories_model.model_name,
        product_accessory_categories.cat_name,
        product_accessory_categories.cat_short_name

        ');

        $this->db->from('employee_using_device');
        $this->db->join('xin_employees', 'xin_employees.user_id = employee_using_device.user_id', 'left');
        $this->db->join('product_accessories', 'product_accessories.id = employee_using_device.device_id', 'left');
        $this->db->join('product_accessories_model', 'product_accessories_model.id = product_accessories.device_model', 'left');
        $this->db->join('product_accessory_categories', 'product_accessory_categories.id = product_accessories.cat_id', 'left');
        $this->db->where('employee_using_device.user_id', $employee_id);
        $query = $this->db->get();
        $data = $query->result();
        echo json_encode($data);
    }
    public function employee_device_list_by_cat()
    {

        $cat_id = $this->input->post('cat_id');
        $this->db->select('
        product_accessories.id as product_id,
        product_accessories.device_name_id,
        product_accessories_model.model_name,
        product_accessory_categories.cat_name,
        product_accessory_categories.cat_short_name

        ');

        $this->db->from('product_accessories');
        $this->db->join('product_accessories_model', 'product_accessories_model.id = product_accessories.device_model', 'left');
        $this->db->join('product_accessory_categories', 'product_accessory_categories.id = product_accessories.cat_id', 'left');
        $this->db->where('product_accessories.cat_id', $cat_id);
        $this->db->where('product_accessories.status', 2);
        $this->db->order_by('product_accessories.device_name_id', 'ASC');
        $query = $this->db->get();
        $data = $query->result();
        echo json_encode($data);
    }
    public function update_device_using()
    {
        $device_id = $this->input->post('device_id');
        $employee_id = $this->input->post('employee_id');

        // Prevent duplicate assignment
        $this->db->where('device_id', $device_id);
        if ($this->db->count_all_results('employee_using_device') > 0) {
            exit();
        }

        // Assign device
        $this->db->insert('employee_using_device', [
            'user_id' => $employee_id,
            'device_id' => $device_id,
        ]);

        // Log the assignment
        $sess = $this->session->userdata('username');
        $this->db->insert('device_usage_log', [
            'device_id' => $device_id,
            'user_id' => $employee_id,
            'action' => 'assigned',
            'action_at' => date('Y-m-d H:i:s'),
            'action_by' => ($sess ? $sess['user_id'] : null),
        ]);

        // Get device label for notification
        $dev = $this->db
            ->select('pa.device_name_id, pac.cat_short_name')
            ->from('product_accessories pa')
            ->join('product_accessory_categories pac', 'pac.id = pa.cat_id', 'left')
            ->where('pa.id', $device_id)
            ->get()->row();
        $device_label = $dev ? 'MHL-' . $dev->cat_short_name . '-' . $dev->device_name_id : 'Device';

        // Notify employee
        // $this->load->helper('general');
        // send_firebase_notification_with_user_id(
        //     $employee_id,
        //     '📱 Device Assigned',
        //     'Device "' . $device_label . '" has been assigned to you. Please use it responsibly.'
        // );

        // Mark device as in-use
        $this->db->where('id', $device_id)->update('product_accessories', ['status' => 1]);
    }
    public function remove_device_using()
    {
        $device_id = $this->input->post('product_id');

        // Get current holder before deleting, to log who returned it
        $row = $this->db->where('device_id', $device_id)->get('employee_using_device')->row();
        $holder_id = $row ? $row->user_id : null;

        // Get device label for notification (before any changes)
        $dev = $this->db
            ->select('pa.device_name_id, pac.cat_short_name')
            ->from('product_accessories pa')
            ->join('product_accessory_categories pac', 'pac.id = pa.cat_id', 'left')
            ->where('pa.id', $device_id)
            ->get()->row();
        $device_label = $dev ? 'MHL-' . $dev->cat_short_name . '-' . $dev->device_name_id : 'Device';

        // Remove assignment
        $this->db->where('device_id', $device_id)->delete('employee_using_device');

        // Log the return
        $sess2 = $this->session->userdata('username');
        $this->db->insert('device_usage_log', [
            'device_id' => $device_id,
            'user_id' => $holder_id,
            'action' => 'returned',
            'action_at' => date('Y-m-d H:i:s'),
            'action_by' => ($sess2 ? $sess2['user_id'] : null),
        ]);

        // Update log: set returned_at on last 'assigned' row for this device+user
        $this->db->query("
            UPDATE device_usage_log
            SET returned_at = NOW()
            WHERE device_id = ? AND user_id = ? AND action = 'assigned' AND returned_at IS NULL
            ORDER BY id DESC LIMIT 1
        ", array($device_id, $holder_id));

        // Notify employee that the device has been taken back
        // if ($holder_id) {
        //     $this->load->helper('general');
        //     send_firebase_notification_with_user_id(
        //         $holder_id,
        //         '📱 Device Returned',
        //         'Device "' . $device_label . '" has been removed from your assignment. Please contact inventory if needed.'
        //     );
        // }

        // Mark device as stored
        $this->db->where('id', $device_id)->update('product_accessories', ['status' => 2]);
    }

    /* ── Device History ─────────────────────────────── */

    public function device_history()
    {
        $data = $this->page_loads();
        $data['title'] = 'Device History | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Device Usage History';
        $datas['subview'] = $this->load->view('admin/accessories/device_history', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function device_history_list()
    {
        $device_id = $this->input->post('device_id');
        $date_from = $this->input->post('date_from');
        $date_to = $this->input->post('date_to');

        $this->db->select('
            device_usage_log.id,
            device_usage_log.action,
            device_usage_log.action_at,
            device_usage_log.returned_at,
            device_usage_log.user_id,
            CONCAT(emp.first_name, " ", emp.last_name) AS employee_name,
            CONCAT(actor.first_name, " ", actor.last_name) AS action_by_name,
            pa.device_name_id,
            pac.cat_name,
            pac.cat_short_name,
            TIMESTAMPDIFF(DAY, device_usage_log.action_at,
                IFNULL(device_usage_log.returned_at, NOW())) AS days_held
        ');
        $this->db->from('device_usage_log');
        $this->db->join('xin_employees emp', 'emp.user_id = device_usage_log.user_id', 'left');
        $this->db->join('xin_employees actor', 'actor.user_id = device_usage_log.action_by', 'left');
        $this->db->join('product_accessories pa', 'pa.id = device_usage_log.device_id', 'left');
        $this->db->join('product_accessory_categories pac', 'pac.id = pa.cat_id', 'left');

        if ($device_id)
            $this->db->where('device_usage_log.device_id', $device_id);
        if ($date_from)
            $this->db->where('DATE(device_usage_log.action_at) >=', $date_from);
        if ($date_to)
            $this->db->where('DATE(device_usage_log.action_at) <=', $date_to);

        $this->db->order_by('device_usage_log.id', 'DESC');
        echo json_encode($this->db->get()->result());
    }


    /* ======================================================
     * ROOM MANAGEMENT (Device Assignment Rooms)
     * ====================================================== */

    public function room_list()
    {
        $data = $this->page_loads();
        $data['title']       = 'Room List | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Room / Lab List';
        $data['rooms']       = $this->db->order_by('room_name', 'ASC')->get('rooms')->result();
        $datas['subview']    = $this->load->view('admin/accessories/room_list', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function save_room()
    {
        $this->page_loads();
        $hidden_id = $this->input->post('hidden_id');
        $form_data = [
            'room_name'   => $this->input->post('room_name'),
            'room_code'   => $this->input->post('room_code'),
            'description' => $this->input->post('description'),
            'status'      => (int) $this->input->post('status'),
        ];
        if ($hidden_id) {
            $this->db->where('id', $hidden_id)->update('rooms', $form_data);
            $this->session->set_flashdata('success', 'Room updated successfully.');
        } else {
            $this->db->insert('rooms', $form_data);
            $this->session->set_flashdata('success', 'Room added successfully.');
        }
        redirect('admin/accessories/room_list');
    }

    public function delete_room($id)
    {
        $this->page_loads();
        $devices = $this->db->where('room_id', $id)->get('room_devices')->result();
        foreach ($devices as $d) {
            $this->db->where('id', $d->device_id)->update('product_accessories', ['status' => 2]);
        }
        $this->db->where('room_id', $id)->delete('room_devices');
        $this->db->where('id', $id)->delete('rooms');
        $this->session->set_flashdata('success', 'Room deleted. Devices returned to storage.');
        redirect('admin/accessories/room_list');
    }

    public function room_using_device()
    {
        $data = $this->page_loads();
        $data['title']       = 'Room Using Device | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Room Device Assignment';
        $datas['subview']    = $this->load->view('admin/accessories/room_using_device', $data, TRUE);
        $this->load->view('admin/layout/layout_main', $datas);
    }

    public function get_room_device_list()
    {
        $room_id = $this->input->post('room_id');
        $this->db->select('room_devices.id as rd_id, product_accessories.id as product_id, product_accessories.device_name_id, product_accessories_model.model_name, product_accessory_categories.cat_name, product_accessory_categories.cat_short_name');
        $this->db->from('room_devices');
        $this->db->join('product_accessories',          'product_accessories.id = room_devices.device_id', 'left');
        $this->db->join('product_accessories_model',    'product_accessories_model.id = product_accessories.device_model', 'left');
        $this->db->join('product_accessory_categories', 'product_accessory_categories.id = product_accessories.cat_id', 'left');
        $this->db->where('room_devices.room_id', $room_id);
        $this->db->order_by('product_accessory_categories.cat_name', 'ASC');
        $this->db->order_by('product_accessories.device_name_id', 'ASC');
        echo json_encode($this->db->get()->result());
    }

    public function get_available_devices_for_room()
    {
        $cat_id = $this->input->post('cat_id');
        $search = trim($this->input->post('search'));
        $this->db->select('product_accessories.id as product_id, product_accessories.device_name_id, product_accessories_model.model_name, product_accessory_categories.cat_name, product_accessory_categories.cat_short_name');
        $this->db->from('product_accessories');
        $this->db->join('product_accessories_model',    'product_accessories_model.id = product_accessories.device_model', 'left');
        $this->db->join('product_accessory_categories', 'product_accessory_categories.id = product_accessories.cat_id', 'left');
        $this->db->where('product_accessories.status', 2);
        $this->db->where('product_accessories.id NOT IN (SELECT device_id FROM employee_using_device)', NULL, FALSE);
        $this->db->where('product_accessories.id NOT IN (SELECT device_id FROM room_devices)', NULL, FALSE);
        if ($cat_id) { $this->db->where('product_accessories.cat_id', $cat_id); }
        if ($search) {
            $this->db->group_start();
            $this->db->like('product_accessories.device_name_id', $search);
            $this->db->or_like('product_accessory_categories.cat_short_name', $search);
            $this->db->or_like('product_accessory_categories.cat_name', $search);
            $this->db->or_like('product_accessories_model.model_name', $search);
            $this->db->group_end();
        }
        $this->db->order_by('product_accessories.device_name_id', 'ASC');
        echo json_encode($this->db->get()->result());
    }

    public function assign_room_device()
    {
        $room_id   = $this->input->post('room_id');
        $device_id = $this->input->post('device_id');
        $sess      = $this->session->userdata('username');
        if ($this->db->where('device_id', $device_id)->count_all_results('employee_using_device') > 0) {
            http_response_code(409);
            echo json_encode(['error' => 'Device already assigned to employee']);
            return;
        }
        if ($this->db->where('device_id', $device_id)->count_all_results('room_devices') > 0) {
            http_response_code(409);
            echo json_encode(['error' => 'Device already assigned to a room']);
            return;
        }
        $this->db->insert('room_devices', ['room_id' => $room_id, 'device_id' => $device_id, 'assigned_at' => date('Y-m-d H:i:s'), 'assigned_by' => $sess ? $sess['user_id'] : null]);
        $this->db->insert('device_usage_log', ['device_id' => $device_id, 'user_id' => null, 'action' => 'room_assigned', 'action_at' => date('Y-m-d H:i:s'), 'action_by' => ($sess ? $sess['user_id'] : null)]);
        $this->db->where('id', $device_id)->update('product_accessories', ['status' => 1]);
        echo json_encode(['success' => true]);
    }

    public function remove_room_device()
    {
        $device_id = $this->input->post('device_id');
        $sess      = $this->session->userdata('username');
        $this->db->where('device_id', $device_id)->delete('room_devices');
        $this->db->insert('device_usage_log', ['device_id' => $device_id, 'user_id' => null, 'action' => 'room_returned', 'action_at' => date('Y-m-d H:i:s'), 'action_by' => ($sess ? $sess['user_id'] : null)]);
        $this->db->query("UPDATE device_usage_log SET returned_at = NOW() WHERE device_id = ? AND action = 'room_assigned' AND returned_at IS NULL ORDER BY id DESC LIMIT 1", [$device_id]);
        $this->db->where('id', $device_id)->update('product_accessories', ['status' => 2]);
        echo json_encode(['success' => true]);
    }

}

?>
