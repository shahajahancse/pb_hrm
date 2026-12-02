<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Device_movement extends API_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
    }

    /**
     * Helper to get status label string
     */
    private function get_status_label($status)
    {
        switch ((int)$status) {
            case 1:
                return 'Pending HR Approval';
            case 2:
                return 'Active';
            case 3:
                return 'Rejected';
            case 4:
                return 'Free';
            default:
                return 'Unknown';
        }
    }

    /**
     * Helper to fetch device map lookup array
     */
    private function get_device_map()
    {
        $all_accs = $this->db->select('
            pa.id,
            pa.device_name_id,
            pac.cat_name,
            pac.cat_short_name,
            pam.model_name
        ')
        ->from('product_accessories pa')
        ->join('product_accessory_categories pac', 'pac.id = pa.cat_id', 'left')
        ->join('product_accessories_model pam', 'pam.id = pa.device_model', 'left')
        ->get()->result();

        $device_map = array();
        if (!empty($all_accs)) {
            foreach ($all_accs as $acc) {
                $dev_code = "MHL-" . (!empty($acc->cat_short_name) ? $acc->cat_short_name : 'ITEM') . "-" . (!empty($acc->device_name_id) ? $acc->device_name_id : $acc->id);
                $cat_name = !empty($acc->cat_name) ? $acc->cat_name : '';
                $model_name = !empty($acc->model_name) ? $acc->model_name : '';
                $dev_label = $dev_code . (!empty($cat_name) || !empty($model_name) ? " (" . trim($cat_name . " " . $model_name) . ")" : "");
                
                if (!empty($acc->device_name_id)) {
                    $device_map[$acc->device_name_id] = $dev_label;
                }
                $device_map[$acc->id] = $dev_label;
            }
        }
        return $device_map;
    }

    /**
     * Get Device Movements List (Employee & HR ends)
     * GET/POST api/device_movement/moves_list or index
     */
    public function index()
    {
        $this->moves_list();
    }

    public function moves_list()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $user_id   = $user_data->user_id;
            $role_id   = isset($user_data->user_role_id) ? (int)$user_data->user_role_id : 0;
            $is_admin  = in_array($role_id, [1, 2, 4]);

            $has_actor = $this->db->field_exists('actor_id', 'move_list');
            $has_hr_remark = $this->db->field_exists('hr_remark', 'move_list');

            $this->db->select('
                move_list.*,
                emp.first_name as emp_first_name,
                emp.last_name as emp_last_name
            ');
            if ($has_actor) {
                $this->db->select('
                    actor.first_name as actor_first_name,
                    actor.last_name as actor_last_name
                ');
            }
            $this->db->from('move_list');
            $this->db->join('xin_employees emp', 'emp.user_id = move_list.user_id', 'left');
            if ($has_actor) {
                $this->db->join('xin_employees actor', 'actor.user_id = move_list.actor_id', 'left');
            }

            // Employee (role 3) sees only their own movement requests
            if (!$is_admin && $role_id == 3) {
                $this->db->where('move_list.user_id', $user_id);
            }

            $this->db->order_by('move_list.id', 'DESC');
            $movements = $this->db->get()->result();

            $device_map = $this->get_device_map();

            $formatted_data = array();
            foreach ($movements as $m) {
                $d_ids = !empty($m->device_id) ? explode(',', $m->device_id) : array();
                $d_labels = array();
                foreach ($d_ids as $did) {
                    $did = trim($did);
                    if (isset($device_map[$did])) {
                        $d_labels[] = $device_map[$did];
                    } else if ($did !== '') {
                        $d_labels[] = "Device #" . $did;
                    }
                }

                $can_edit = $is_admin || ($m->status == 1 && $m->user_id == $user_id);

                $emp_first_name = !empty($m->emp_first_name) ? $m->emp_first_name : '';
                $emp_last_name  = !empty($m->emp_last_name) ? $m->emp_last_name : '';
                $actor_first_name = !empty($m->actor_first_name) ? $m->actor_first_name : '';
                $actor_last_name  = !empty($m->actor_last_name) ? $m->actor_last_name : '';

                $formatted_data[] = array(
                    'id'            => (int)$m->id,
                    'user_id'       => (int)$m->user_id,
                    'employee_name' => trim($emp_first_name . ' ' . $emp_last_name),
                    'actor_id'      => isset($m->actor_id) ? (int)$m->actor_id : null,
                    'actor_name'    => isset($m->actor_first_name) ? trim($actor_first_name . ' ' . $actor_last_name) : null,
                    'device_ids'    => $m->device_id ? $m->device_id : '',
                    'device_labels' => $d_labels,
                    'purpose'       => $m->purpose ? $m->purpose : '',
                    'floor'         => $m->floor ? $m->floor : '',
                    'remark'        => $m->remark ? $m->remark : '',
                    'hr_remark'     => ($has_hr_remark && isset($m->hr_remark)) ? $m->hr_remark : '',
                    'status'        => (int)$m->status,
                    'status_label'  => $this->get_status_label($m->status),
                    'created_at'    => $m->created_at ? $m->created_at : '',
                    'start_time'    => isset($m->start_time) ? $m->start_time : '',
                    'close_time'    => isset($m->close_time) ? $m->close_time : '',
                    'can_edit'      => $can_edit
                );
            }

            $this->api_return([
                'status'  => true,
                'message' => 'Device movements retrieved successfully.',
                'data'    => $formatted_data,
            ], 200);
        } else {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User',
                'data'    => [],
            ], 401);
        }
    }

    /**
     * Get Available Movement Devices
     * GET/POST api/device_movement/available_devices
     */
    public function available_devices()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            // Find devices currently busy in pending (1) or active (2) move_list requests
            $busy = $this->db->select('device_id')->where_in('status', [1, 2])->get('move_list')->result();
            $busy_ids = array();
            foreach ($busy as $b) {
                if (!empty($b->device_id)) {
                    $parts = explode(',', $b->device_id);
                    foreach ($parts as $p) {
                        $p = trim($p);
                        if ($p !== '') {
                            $busy_ids[] = $p;
                        }
                    }
                }
            }
            $busy_ids = array_unique($busy_ids);

            // Fetch available devices with status = 5 (Movement items) and move_status != 2
            $this->db->select('
                pa.id,
                pa.device_name_id,
                pa.cat_id,
                pa.move_status,
                pac.cat_name,
                pac.cat_short_name,
                pam.model_name
            ');
            $this->db->from('product_accessories pa');
            $this->db->join('product_accessory_categories pac', 'pac.id = pa.cat_id', 'left');
            $this->db->join('product_accessories_model pam', 'pam.id = pa.device_model', 'left');
            $this->db->where('pa.status', 5);

            $this->db->group_start();
            $this->db->where('pa.move_status', 1);
            $this->db->or_where('pa.move_status', NULL);
            $this->db->or_where('pa.move_status !=', 2);
            $this->db->group_end();

            if (!empty($busy_ids)) {
                $this->db->where_not_in('pa.device_name_id', $busy_ids);
                $this->db->where_not_in('pa.id', $busy_ids);
            }

            $devices = $this->db->get()->result();

            $formatted_devices = array();
            foreach ($devices as $dev) {
                $dev_code = "MHL-" . (!empty($dev->cat_short_name) ? $dev->cat_short_name : 'ITEM') . "-" . (!empty($dev->device_name_id) ? $dev->device_name_id : $dev->id);
                $cat_name = !empty($dev->cat_name) ? $dev->cat_name : '';
                $model_name = !empty($dev->model_name) ? $dev->model_name : '';
                $dev_label = $dev_code . (!empty($cat_name) || !empty($model_name) ? " (" . trim($cat_name . " " . $model_name) . ")" : "");

                $formatted_devices[] = array(
                    'id'             => (int)$dev->id,
                    'device_name_id' => $dev->device_name_id,
                    'cat_id'         => (int)$dev->cat_id,
                    'cat_name'       => $dev->cat_name ? $dev->cat_name : '',
                    'cat_short_name' => $dev->cat_short_name ? $dev->cat_short_name : '',
                    'model_name'     => $dev->model_name ? $dev->model_name : '',
                    'device_code'    => $dev_code,
                    'device_label'   => $dev_label
                );
            }

            $this->api_return([
                'status'  => true,
                'message' => 'Available devices retrieved successfully.',
                'data'    => $formatted_devices,
            ], 200);
        } else {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User',
                'data'    => [],
            ], 401);
        }
    }

    /**
     * Create Device Movement Request
     * POST api/device_movement/create
     */
    public function create()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $logged_user_id = $user_data->user_id;
            $role_id = isset($user_data->user_role_id) ? (int)$user_data->user_role_id : 0;
            $is_admin = in_array($role_id, [1, 2, 4]);

            $device_ids = $this->input->post('device_id');
            if (is_array($device_ids)) {
                $device_str = implode(',', array_filter($device_ids));
            } else {
                $device_str = $device_ids ? trim($device_ids) : '';
            }

            $target_user_id = $logged_user_id;
            if ($is_admin) {
                if ($this->input->post('user_id')) {
                    $target_user_id = $this->input->post('user_id');
                } else if ($this->input->post('emp_id')) {
                    $target_user_id = $this->input->post('emp_id');
                }
            }

            $purpose = $this->input->post('purpose');
            $floor   = $this->input->post('floor');
            $remark  = $this->input->post('remark');

            if (empty($purpose) && empty($floor)) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Purpose or floor is required.',
                    'data'    => [],
                ], 400);
                exit();
            }

            $insert_data = array(
                'device_id'  => $device_str,
                'user_id'    => $target_user_id,
                'purpose'    => $purpose,
                'floor'      => $floor,
                'remark'     => $remark,
                'status'     => 1, // Pending HR Approval
                'created_at' => date('Y-m-d H:i:s')
            );

            $this->db->insert('move_list', $insert_data);
            $new_id = $this->db->insert_id();

            if ($new_id) {
                $this->api_return([
                    'status'  => true,
                    'message' => 'Device movement request submitted successfully. Pending HR Approval.',
                    'data'    => ['id' => $new_id],
                ], 200);
            } else {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Failed to submit device movement request.',
                    'data'    => [],
                ], 500);
            }
        } else {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User',
                'data'    => [],
            ], 401);
        }
    }

    /**
     * Update Device Movement Request
     * POST api/device_movement/update
     */
    public function update()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $logged_user_id = $user_data->user_id;
            $role_id = isset($user_data->user_role_id) ? (int)$user_data->user_role_id : 0;
            $is_admin = in_array($role_id, [1, 2, 4]);

            $id = $this->input->post('id');
            if (empty($id)) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement ID is required.',
                    'data'    => [],
                ], 400);
                exit();
            }

            $move = $this->db->where('id', $id)->get('move_list')->row();
            if (!$move) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement record not found.',
                    'data'    => [],
                ], 404);
                exit();
            }

            // Employee security check: non-admin can only edit pending requests before approval
            if (!$is_admin && $role_id == 3) {
                if ($move->status != 1 || $move->user_id != $logged_user_id) {
                    $this->api_return([
                        'status'  => false,
                        'message' => 'You can only edit pending movement requests before HR approval.',
                        'data'    => [],
                    ], 403);
                    exit();
                }
            }

            $update = array();
            if ($this->db->field_exists('actor_id', 'move_list')) {
                $update['actor_id'] = $logged_user_id;
            }

            $device_ids = $this->input->post('device_id');
            if ($device_ids !== null) {
                if (is_array($device_ids)) {
                    $update['device_id'] = implode(',', array_filter($device_ids));
                } else {
                    $update['device_id'] = trim($device_ids);
                }
            }

            if ($this->input->post('purpose') !== null) {
                $update['purpose'] = $this->input->post('purpose');
            }
            if ($this->input->post('floor') !== null) {
                $update['floor'] = $this->input->post('floor');
            }
            if ($this->input->post('remark') !== null) {
                $update['remark'] = $this->input->post('remark');
            }

            if ($is_admin && $this->input->post('hr_remark') !== null) {
                if ($this->db->field_exists('hr_remark', 'move_list')) {
                    $update['hr_remark'] = $this->input->post('hr_remark');
                }
            }

            // If request is active (status == 2), update accessory statuses accordingly
            if ($move->status == 2 && isset($update['device_id'])) {
                if (!empty($move->device_id)) {
                    $old_ids = explode(',', $move->device_id);
                    foreach ($old_ids as $oid) {
                        $oid = trim($oid);
                        if ($oid !== '') {
                            $this->db->where('device_name_id', $oid)->or_where('id', $oid)->update('product_accessories', ['move_status' => 1]);
                        }
                    }
                }
                $new_ids = explode(',', $update['device_id']);
                foreach ($new_ids as $nid) {
                    $nid = trim($nid);
                    if ($nid !== '') {
                        $this->db->where('device_name_id', $nid)->or_where('id', $nid)->update('product_accessories', ['move_status' => 2]);
                    }
                }
            }

            $this->db->where('id', $id)->update('move_list', $update);

            $this->api_return([
                'status'  => true,
                'message' => 'Movement request updated successfully.',
                'data'    => [],
            ], 200);
        } else {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User',
                'data'    => [],
            ], 401);
        }
    }

    /**
     * Approve Device Movement Request (HR / Admin End)
     * POST api/device_movement/approve
     */
    public function approve()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $logged_user_id = $user_data->user_id;
            $role_id = isset($user_data->user_role_id) ? (int)$user_data->user_role_id : 0;
            $is_admin = in_array($role_id, [1, 2, 4]);

            if (!$is_admin) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Access denied. HR / Admin privilege required.',
                    'data'    => [],
                ], 403);
                exit();
            }

            $id = $this->input->post('id');
            if (empty($id)) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement ID is required.',
                    'data'    => [],
                ], 400);
                exit();
            }

            $move = $this->db->where('id', $id)->get('move_list')->row();
            if (!$move) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement record not found.',
                    'data'    => [],
                ], 404);
                exit();
            }

            $update = array(
                'status'     => 2, // Active / Approved
                'start_time' => date('Y-m-d H:i:s')
            );
            if ($this->db->field_exists('actor_id', 'move_list')) {
                $update['actor_id'] = $logged_user_id;
            }

            $this->db->where('id', $id)->update('move_list', $update);

            if (!empty($move->device_id)) {
                $device_ids = explode(',', $move->device_id);
                foreach ($device_ids as $d_id) {
                    $d_id = trim($d_id);
                    if ($d_id !== '') {
                        $this->db->where('device_name_id', $d_id)->or_where('id', $d_id)->update('product_accessories', ['move_status' => 2]);
                    }
                }
            }

            $this->api_return([
                'status'  => true,
                'message' => 'Device movement approved successfully. Timer started.',
                'data'    => [],
            ], 200);
        } else {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User',
                'data'    => [],
            ], 401);
        }
    }

    /**
     * Reject Device Movement Request (HR / Admin End)
     * POST api/device_movement/reject
     */
    public function reject()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_data = $user_info['user_info'];
            $logged_user_id = $user_data->user_id;
            $role_id = isset($user_data->user_role_id) ? (int)$user_data->user_role_id : 0;
            $is_admin = in_array($role_id, [1, 2, 4]);

            if (!$is_admin) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Access denied. HR / Admin privilege required.',
                    'data'    => [],
                ], 403);
                exit();
            }

            $id = $this->input->post('id');
            if (empty($id)) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement ID is required.',
                    'data'    => [],
                ], 400);
                exit();
            }

            $move = $this->db->where('id', $id)->get('move_list')->row();
            if (!$move) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement record not found.',
                    'data'    => [],
                ], 404);
                exit();
            }

            $update = array(
                'status'     => 3, // Rejected
                'close_time' => date('Y-m-d H:i:s')
            );
            if ($this->db->field_exists('actor_id', 'move_list')) {
                $update['actor_id'] = $logged_user_id;
            }

            $this->db->where('id', $id)->update('move_list', $update);

            $this->api_return([
                'status'  => true,
                'message' => 'Device movement request rejected.',
                'data'    => [],
            ], 200);
        } else {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User',
                'data'    => [],
            ], 401);
        }
    }

    /**
     * Free / Return Device Movement
     * POST api/device_movement/free
     */
    public function free()
    {
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $id = $this->input->post('id');
            if (empty($id)) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement ID is required.',
                    'data'    => [],
                ], 400);
                exit();
            }

            $move = $this->db->where('id', $id)->get('move_list')->row();
            if (!$move) {
                $this->api_return([
                    'status'  => false,
                    'message' => 'Movement record not found.',
                    'data'    => [],
                ], 404);
                exit();
            }

            if (!empty($move->device_id)) {
                $d_ids = explode(',', $move->device_id);
                foreach ($d_ids as $d_id) {
                    $d_id = trim($d_id);
                    if ($d_id !== '') {
                        $this->db->where('device_name_id', $d_id)->or_where('id', $d_id)->update('product_accessories', ['move_status' => 1]);
                    }
                }
            }

            $this->db->where('id', $id)->update('move_list', [
                'status'     => 4, // Free / Returned
                'close_time' => date('Y-m-d H:i:s')
            ]);

            $this->api_return([
                'status'  => true,
                'message' => 'Device successfully freed / returned.',
                'data'    => [],
            ], 200);
        } else {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User',
                'data'    => [],
            ], 401);
        }
    }
}
