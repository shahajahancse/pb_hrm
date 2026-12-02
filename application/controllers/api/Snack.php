<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

/**
 * Snack REST API Controller
 * 
 * Provides endpoints with rich filtering for:
 * 1. Employee + Guest Snack Entry List (api/snack/employee_guest_entries)
 * 2. Vendor Snack Entry List (api/snack/vendor_entries)
 * 3. Vendor Payment List & Summary (api/snack/payment_summary)
 */
class Snack extends API_Controller
{
    public function __construct()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit(0);
        }

        parent::__construct();
        $this->load->helper('api_helper');
        $this->load->model('Snack_curd_model');
        $this->load->model('Xin_model');
    }

    /**
     * Check authentication (Bearer Token or Active Session)
     */
    private function authenticate()
    {
        $authorization = $this->input->get_request_header('Authorization');
        if (!empty($authorization)) {
            $user_info = api_auth($authorization);
            if (!empty($user_info) && isset($user_info['status']) && $user_info['status'] == true) {
                return $user_info['user_info'];
            }
        }

        $session = $this->session->userdata('username');
        if (!empty($session)) {
            return (object)$session;
        }

        return null;
    }

    /**
     * Helper to read input parameters from POST, GET, or JSON body
     */
    private function get_param($key, $default = null)
    {
        $val = $this->input->post($key);
        if ($val !== null && $val !== '') {
            return $val;
        }

        $val = $this->input->get($key);
        if ($val !== null && $val !== '') {
            return $val;
        }

        $raw = json_decode($this->input->raw_input_stream, true);
        if (is_array($raw) && isset($raw[$key]) && $raw[$key] !== '') {
            return $raw[$key];
        }

        return $default;
    }

    public function index()
    {
        $this->employee_guest_entries();
    }

    /**
     * 1. Employee + Guest Snack Entry List API
     *
     * URL: [GET/POST] api/snack/employee_guest_entries
     * Parameters:
     * - from_date: YYYY-MM-DD (default: 1st day of current month)
     * - to_date: YYYY-MM-DD (default: today)
     * - employee_id: single user ID or comma-separated user IDs (optional)
     * - type: 'all' (default), 'employee', 'guest'
     */
    public function employee_guest_entries()
    {
        $user = $this->authenticate();
        if (!$user) {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User. Please provide a valid Bearer token or session.',
                'data'    => []
            ], 401);
            return;
        }

        $from_date   = $this->get_param('from_date', $this->get_param('first_date'));
        $to_date     = $this->get_param('to_date', $this->get_param('second_date'));
        $employee_id = $this->get_param('employee_id', $this->get_param('emp_id'));
        $type        = $this->get_param('type', 'all');

        $filters = array(
            'from_date'   => !empty($from_date) ? date('Y-m-d', strtotime($from_date)) : null,
            'to_date'     => !empty($to_date) ? date('Y-m-d', strtotime($to_date)) : null,
            'employee_id' => $employee_id,
            'type'        => $type,
        );

        $result = $this->Snack_curd_model->get_api_employee_guest_entries($filters);

        $active_filters = array();
        foreach ($filters as $k => $v) {
            if ($v !== null && $v !== '') {
                $active_filters[$k] = $v;
            }
        }

        $this->api_return([
            'status'  => true,
            'message' => 'Employee and guest snack entry list fetched successfully',
            'filters' => $active_filters,
            'summary' => $result['summary'],
            'data'    => $result['data']
        ], 200);
    }

    public function employee_guest_list()
    {
        $this->employee_guest_entries();
    }

    /**
     * 2. Vendor Snack Entry List API with filtering
     *
     * URL: [GET/POST] api/snack/vendor_entries
     * Filters:
     * - from_date / first_date: YYYY-MM-DD (optional)
     * - to_date / second_date: YYYY-MM-DD (optional)
     * - vendor_id: int (filter by specific vendor)
     * - limit, offset: optional pagination
     */
    public function vendor_entries()
    {
        $user = $this->authenticate();
        if (!$user) {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User. Please provide a valid Bearer token or session.',
                'data'    => []
            ], 401);
            return;
        }

        $from_date   = $this->get_param('from_date', $this->get_param('first_date'));
        $to_date     = $this->get_param('to_date', $this->get_param('second_date'));
        $vendor_id   = $this->get_param('vendor_id');

        $filters = array(
            'from_date'   => !empty($from_date) ? date('Y-m-d', strtotime($from_date)) : null,
            'to_date'     => !empty($to_date) ? date('Y-m-d', strtotime($to_date)) : null,
            'vendor_id'   => $vendor_id,
        );

        $result = $this->Snack_curd_model->get_api_vendor_entries($filters);

        $active_filters = array();
        foreach ($filters as $k => $v) {
            if ($v !== null && $v !== '') {
                $active_filters[$k] = $v;
            }
        }

        $this->api_return([
            'status'  => true,
            'message' => 'Vendor snack entry list fetched successfully',
            'filters' => $active_filters,
            'summary' => $result['summary'],
            'data'    => $result['data']
        ], 200);
    }

    public function vendor_snack_list()
    {
        $this->vendor_entries();
    }

    /**
     * 3. Vendor Payment List & Summary API with filtering
     *
     * URL: [GET/POST] api/snack/payment_summary (or api/snack/payment_list)
     * Filters:
     * - from_date / first_date: YYYY-MM-DD (optional)
     * - to_date / second_date: YYYY-MM-DD (optional)
     * - vendor_id: int (filter by specific vendor)
     * - status: string|int (e.g. 'Paid', 'Due', 0, 1)
     * - limit, offset: optional pagination
     */
    public function payment_summary()
    {
        $user = $this->authenticate();
        if (!$user) {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User. Please provide a valid Bearer token or session.',
                'data'    => []
            ], 401);
            return;
        }

        $from_date   = $this->get_param('from_date', $this->get_param('first_date'));
        $to_date     = $this->get_param('to_date', $this->get_param('second_date'));
        $vendor_id   = $this->get_param('vendor_id');
        $status      = $this->get_param('status');

        $filters = array(
            'from_date'   => !empty($from_date) ? date('Y-m-d', strtotime($from_date)) : null,
            'to_date'     => !empty($to_date) ? date('Y-m-d', strtotime($to_date)) : null,
            'vendor_id'   => $vendor_id,
            'status'      => $status,
        );

        $result = $this->Snack_curd_model->get_api_payment_summary($filters);

        $active_filters = array();
        foreach ($filters as $k => $v) {
            if ($v !== null && $v !== '') {
                $active_filters[$k] = $v;
            }
        }

        $this->api_return([
            'status'  => true,
            'message' => 'Vendor snack payment list and summary fetched successfully',
            'filters' => $active_filters,
            'summary' => $result['summary'],
            'data'    => $result['data']
        ], 200);
    }

    public function payment_list()
    {
        $this->payment_summary();
    }

    /**
     * Combined Snack Dashboard Summary API
     *
     * URL: [GET/POST] api/snack/dashboard_summary
     */
    public function dashboard_summary()
    {
        $user = $this->authenticate();
        if (!$user) {
            $this->api_return([
                'status'  => false,
                'message' => 'Unauthorized User. Please provide a valid Bearer token or session.',
                'data'    => []
            ], 401);
            return;
        }

        $first_date  = $this->get_param('first_date', date('Y-m-01'));
        $second_date = $this->get_param('second_date', date('Y-m-d'));

        $filters = array(
            'first_date'  => date('Y-m-d', strtotime($first_date)),
            'second_date' => date('Y-m-d', strtotime($second_date)),
        );

        $emp_guest = $this->Snack_curd_model->get_api_employee_guest_entries($filters);
        $vendor    = $this->Snack_curd_model->get_api_vendor_entries($filters);
        $payments  = $this->Snack_curd_model->get_api_payment_summary($filters);

        $this->api_return([
            'status'  => true,
            'message' => 'Snack dashboard summary fetched successfully',
            'period'  => [
                'first_date'  => $filters['first_date'],
                'second_date' => $filters['second_date'],
            ],
            'employee_guest_summary' => $emp_guest['summary'],
            'vendor_meals_summary'   => $vendor['summary'],
            'vendor_payment_summary' => $payments['summary']
        ], 200);
    }
}
