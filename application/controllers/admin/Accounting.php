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
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Accounting extends MY_Controller
{

    /*Function to set JSON output*/
    public function output($Return = array())
    {
        /*Set response header*/
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        /*Final JSON response*/
        exit(json_encode($Return));
    }

    public function __construct()
    {
        parent::__construct();
        //load the models
        $this->load->model('Xin_model');
        $this->load->model('Finance_model');
        $this->load->model('Expense_model');
        $this->load->model('Invoices_model');
        $this->load->model('Employees_model');
        $this->load->model('Department_model');
    }

    public function deposit()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_deposit') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_deposit');
        $data['path_url'] = 'accounting_deposit';
        $data['all_payers'] = $this->Finance_model->all_payers();
        $data['all_bank_cash'] = $this->Finance_model->all_bank_cash();
        $data['all_income_categories_list'] = $this->Finance_model->all_income_categories_list();
        $data['get_all_payment_method'] = $this->Finance_model->get_all_payment_method();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('75', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/deposit_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }
    public function payment_out_page()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = "Payment Out";
        $data['breadcrumbs'] =  "Payment Out";
		$data['purposes'] = $this->db->get('xin_payment_out_purpose')->result();

		$this->db->select('i.*, p.title');
		$this->db->from('xin_payment_out_invoice AS i');
		$this->db->join('xin_payment_out_purpose AS p', 'p.id = i.purposes', 'left');
		$query = $this->db->get()->result();
		$data['table_data'] = $query;
        $data['subview'] = $this->load->view("admin/accounting/payment_out_page", $data, true);
        $this->load->view('admin/layout/layout_main', $data); //page load
    }
    public function payout_form_submit()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
		$data= array(
			'purposes' => $this->input->post('purposes'),
            'amount' => $this->input->post('amount'),
            'Payment_Way' => $this->input->post('Payment_Way'),
            'Expense_Type' => $this->input->post('Expense_Type'),
            'date' => $this->input->post('date'),
            'note' => $this->input->post('note'),
		);

		$this->db->insert('xin_payment_out_invoice', $data);
		echo 'success';
    }
    public function get_purposes_amount()
    {
		$id=$this->input->get('id');
		$this->db->where('id',$id);
		$data = $this->db->get('xin_payment_out_purpose')->row();
		echo json_encode($data);
    }

    public function transfer()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_transfer') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_transfer');
        $data['path_url'] = 'accounting_transfer';
        $data['all_bank_cash'] = $this->Finance_model->all_bank_cash();
        $data['all_income_categories_list'] = $this->Finance_model->all_income_categories_list();
        $data['get_all_payment_method'] = $this->Finance_model->get_all_payment_method();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('77', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/transfer_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function expense()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_expense') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_expense');
        $data['path_url'] = 'accounting_expense';
        $data['all_payees'] = $this->Finance_model->all_payees();
        $data['all_employees'] = $this->Xin_model->all_employees();
        $data['all_companies'] = $this->Xin_model->get_companies();
        $data['all_expense_types'] = $this->Expense_model->all_expense_types();
        $data['all_bank_cash'] = $this->Finance_model->all_bank_cash();
        $data['all_income_categories_list'] = $this->Finance_model->all_income_categories_list();
        $data['get_all_payment_method'] = $this->Finance_model->get_all_payment_method();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('76', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/expense_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }
    // get company > employees
    public function get_employees()
    {

        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = array(
            'company_id' => $id,
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/get_employees", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }
    // get company > expense_types
    public function get_company_expense_types()
    {

        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = array(
            'company_id' => $id,
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/get_company_expense_types", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }
    // get company > expense_types
    public function get_expense_types()
    {

        $data['title'] = $this->Xin_model->site_title();
        $id = $this->uri->segment(4);

        $data = array(
            'company_id' => $id,
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/get_expense_types", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }
    public function payers()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_payers') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_payers');
        $data['path_url'] = 'accounting_payers';
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('81', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/payers_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function payees()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_payees') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_payees');
        $data['path_url'] = 'accounting_payees';
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('80', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/payees_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }
    public function bank_cash()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_accounts') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_accounts');
        $data['path_url'] = 'accounting_bank_cash';
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('72', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/bank_cash_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function account_balances()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_account_balances') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_account_balances');
        $data['path_url'] = 'accounting_account_balances';
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('73', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/account_balances", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function transactions()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_view_transactions') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_view_transactions');
        $data['path_url'] = 'accounting_transactions';
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('78', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/transaction_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function read()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('bankcash_id');
        $result = $this->Finance_model->read_bankcash_information($id);
        $data = array(
            'bankcash_id' => $result[0]->bankcash_id,
            'account_name' => $result[0]->account_name,
            'account_balance' => $result[0]->account_balance,
            'account_number' => $result[0]->account_number,
            'branch_code' => $result[0]->branch_code,
            'bank_branch' => $result[0]->bank_branch,
            'created_at' => $result[0]->created_at,
        );
        if (!empty($session)) {
            $this->load->view('admin/accounting/dialog_accounting', $data);
        } else {
            redirect('admin/');
        }
    }
    public function read_payer()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('payer_id');
        $result = $this->Finance_model->read_payer_info($id);
        $data = array(
            'payer_id' => $result[0]->payer_id,
            'payer_name' => $result[0]->payer_name,
            'contact_number' => $result[0]->contact_number,
            'created_at' => $result[0]->created_at,
        );
        if (!empty($session)) {
            $this->load->view('admin/accounting/dialog_accounting', $data);
        } else {
            redirect('admin/');
        }
    }

    public function read_payee()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('payee_id');
        $result = $this->Finance_model->read_payee_info($id);
        $data = array(
            'payee_id' => $result[0]->payee_id,
            'payee_name' => $result[0]->payee_name,
            'contact_number' => $result[0]->contact_number,
            'created_at' => $result[0]->created_at,
        );
        if (!empty($session)) {
            $this->load->view('admin/accounting/dialog_accounting', $data);
        } else {
            redirect('admin/');
        }
    }
    // payers list
    public function payers_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/payers_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $payer = $this->Finance_model->get_payers();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data = array();

        foreach ($payer->result() as $r) {

            // create at
            $created_at = $this->Xin_model->set_date_format($r->created_at);
            if (in_array('368', $role_resources_ids)) { //edit
                $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".payroll_template_modal"  data-payer_id="' . $r->payer_id . '"><span class="fa fa-pencil"></span></button></span>';
            } else {
                $edit = '';
            }
            if (in_array('369', $role_resources_ids)) { // delete
                $delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->payer_id . '"><span class="fa fa-trash"></span></button></span>';
            } else {
                $delete = '';
            }

            $combhr = $edit . $delete;
            $data[] = array(
                $combhr,
                $r->payer_name,
                $r->contact_number,
                $created_at,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $payer->num_rows(),
            "recordsFiltered" => $payer->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }
    // payees list
    public function payees_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/payees_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $payee = $this->Finance_model->get_payees();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data = array();

        foreach ($payee->result() as $r) {

            // create at
            $created_at = $this->Xin_model->set_date_format($r->created_at);
            if (in_array('365', $role_resources_ids)) { //edit
                $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".payroll_template_modal"  data-payee_id="' . $r->payee_id . '"><span class="fa fa-pencil"></span></button></span>';
            } else {
                $edit = '';
            }
            if (in_array('366', $role_resources_ids)) { // delete
                $delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->payee_id . '"><span class="fa fa-trash"></span></button></span>';
            } else {
                $delete = '';
            }

            $combhr = $edit . $delete;
            $data[] = array(
                $combhr,
                $r->payee_name,
                $r->contact_number,
                $created_at,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $payee->num_rows(),
            "recordsFiltered" => $payee->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }
    // bank and cash list
    public function bank_cash_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/bank_cash_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $bankcash = $this->Finance_model->get_bankcash();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data = array();

        foreach ($bankcash->result() as $r) {

            // get currency
            $account_balance = $this->Xin_model->currency_sign($r->account_balance);
            $bank_cash = $this->Finance_model->read_transaction_by_bank_info($r->bankcash_id);
            if (!is_null($bank_cash)) {
                $account = '<a data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_acc_ledger_view') . '" href="' . site_url('admin/accounting/accounts_ledger/' . $r->bankcash_id . '') . '" target="_blank">' . $r->account_name . '</a>';
            } else {
                $account = $r->account_name;
            }
            $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target="#edit-modal-data"  data-bankcash_id="' . $r->bankcash_id . '"><span class="fa fa-pencil"></span></button></span>';
            $delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->bankcash_id . '"><span class="fa fa-trash"></span></button></span>';

            $combhr = $edit . $delete;

            $data[] = array(
                $combhr,
                $account,
                $r->account_number,
                $r->branch_code,
                $account_balance,
                $r->bank_branch,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $bankcash->num_rows(),
            "recordsFiltered" => $bankcash->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // account balances list
    public function account_balances_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/account_balances", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $bankcash = $this->Finance_model->get_bankcash();

        $data = array();

        foreach ($bankcash->result() as $r) {

            // get currency
            $account_balance = $this->Xin_model->currency_sign($r->account_balance);
            $bank_cash = $this->Finance_model->read_transaction_by_bank_info($r->bankcash_id);
            if (!is_null($bank_cash)) {
                $account = '<a data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_acc_ledger_view') . '" href="' . site_url('admin/accounting/accounts_ledger/' . $r->bankcash_id . '') . '" target="_blank">' . $r->account_name . '</a>';
            } else {
                $account = $r->account_name;
            }

            $data[] = array(
                $account,
                $account_balance,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $bankcash->num_rows(),
            "recordsFiltered" => $bankcash->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // deposit list
    public function deposit_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/deposit_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $deposit = $this->Finance_model->get_deposit();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data = array();

        foreach ($deposit->result() as $r) {

            // get amount
            $amount = $this->Xin_model->currency_sign($r->amount);
            // account type
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account = $acc_type[0]->account_name;
            } else {
                $account = '--';
            }

            // get user > added by
            $payer = $this->Finance_model->read_payer_info($r->payer_payee_id);
            // user full name
            if (!is_null($payer)) {
                $full_name = $payer[0]->payer_name;
            } else {
                $full_name = '--';
            }

            // deposit date
            $deposit_date = $this->Xin_model->set_date_format($r->transaction_date);
            // category
            $category_id = $this->Finance_model->read_income_category($r->transaction_cat_id);
            if (!is_null($category_id)) {
                $category = $category_id[0]->name;
            } else {
                $category = '--';
            }
            // payment method
            $payment_method = $this->Xin_model->read_payment_method($r->payment_method_id);
            if (!is_null($payment_method)) {
                $method_name = $payment_method[0]->method_name;
            } else {
                $method_name = '--';
            }

            $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-deposit_id="' . $r->transaction_id . '"><span class="fa fa-pencil"></span></button></span>';
            $delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->transaction_id . '"><span class="fa fa-trash"></span></button></span>';
            $combhr = $edit . $delete;

            $data[] = array(
                $combhr,
                $account,
                $full_name,
                $amount,
                $category,
                $r->reference,
                $method_name,
                $deposit_date,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $deposit->num_rows(),
            "recordsFiltered" => $deposit->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // expense list
    public function expense_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/expense_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $expense = $this->Finance_model->get_expense();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data = array();

        foreach ($expense->result() as $r) {

            // get amount
            $amount = $this->Xin_model->currency_sign($r->amount);
            // account type
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account = $acc_type[0]->account_name;
            } else {
                $account = '--';
            }

            // get user > added by
            //$payee = $this->Finance_model->read_payee_info($r->payer_payee_id);
            $payee = $this->Xin_model->read_user_info($r->payer_payee_id);
            // user full name
            if (!is_null($payee)) {
                $full_name = $payee[0]->first_name . ' ' . $payee[0]->last_name;
            } else {
                $full_name = '--';
            }

            // deposit date
            $expense_date = $this->Xin_model->set_date_format($r->transaction_date);
            // category
            $expense_type = $this->Expense_model->read_expense_type_information($r->transaction_cat_id);
            if (!is_null($expense_type)) {
                $category = $expense_type[0]->name;
            } else {
                $category = '--';
            }

            // payment method
            $payment_method = $this->Xin_model->read_payment_method($r->payment_method_id);
            if (!is_null($payment_method)) {
                $method_name = $payment_method[0]->method_name;
            } else {
                $method_name = '--';
            }
            $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-expense_id="' . $r->transaction_id . '"><span class="fa fa-pencil"></span></button></span>';
            $delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->transaction_id . '"><span class="fa fa-trash"></span></button></span>';
            $combhr = $edit . $delete;

            $data[] = array(
                $combhr,
                $account,
                $full_name,
                $amount,
                $category,
                $r->reference,
                $method_name,
                $expense_date,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $expense->num_rows(),
            "recordsFiltered" => $expense->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // transactions list
    public function transaction_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/transaction_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $transaction = $this->Finance_model->get_transaction();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        $data = array();
        $balance2 = 0;
        foreach ($transaction->result() as $r) {

            // transaction date
            $transaction_date = $this->Xin_model->set_date_format($r->transaction_date);
            // get currency
            $total_amount = $this->Xin_model->currency_sign($r->amount);
            // credit
            $cr_dr = $r->dr_cr == "dr" ? "Debit" : "Credit";

            // account type
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account = '<a href="' . site_url('admin/accounting/accounts_ledger/' . $r->account_id . '') . '" title="' . $this->lang->line('xin_acc_ledger_view') . '" target="_blank">' . $acc_type[0]->account_name . '</a>';
            } else {
                $account = '--';
            }
            //
            if ($r->dr_cr == "cr") {
                $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".view-modal-data-bg"  data-deposit_id="' . $r->transaction_id . '"><span class="fa fa-pencil"></span></button></span>';
            } else {
                $edit = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_edit') . '"><button type="button" class="btn icon-btn btn-xs btn-default waves-effect waves-light"  data-toggle="modal" data-target=".edit-modal-data"  data-expense_id="' . $r->transaction_id . '"><span class="fa fa-pencil"></span></button></span>';
            }
            $delete = '<span data-toggle="tooltip" data-placement="top" title="' . $this->lang->line('xin_delete') . '"><button type="button" class="btn icon-btn btn-xs btn-danger waves-effect waves-light delete" data-toggle="modal" data-target=".delete-modal" data-record-id="' . $r->transaction_id . '"><span class="fa fa-trash"></span></button></span>';
            $combhr = $edit . $delete;

            $data[] = array(
                $transaction_date,
                $account,
                $cr_dr,
                $r->transaction_type,
                $total_amount,
                $r->reference,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $transaction->num_rows(),
            "recordsFiltered" => $transaction->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // Validate and add info in database
    public function add_deposit()
    {

        if ($this->input->post('add_type') == 'deposit') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            if ($this->input->post('bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_field');
            } else if ($this->input->post('amount') === '') {
                $Return['error'] = $this->lang->line('xin_error_amount_field');
            } else if ($this->input->post('deposit_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_deposit_date');
            } else if ($_FILES['deposit_file']['size'] == 0) {
                $fname = 'no_file';
            } else if (is_uploaded_file($_FILES['deposit_file']['tmp_name'])) {
                //checking image type
                //$Return['error'] = $this->lang->line('xin_acc_error_attachment');
                $allowed = array('PNG', 'JPG', 'JPEG', 'PDF', 'GIF', 'png', 'jpg', 'jpeg', 'pdf', 'gif', 'txt', 'doc', 'docx', 'xls', 'xlsx');
                $filename = $_FILES['deposit_file']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);

                if (in_array($ext, $allowed)) {
                    $tmp_name = $_FILES["deposit_file"]["tmp_name"];
                    $profile = "uploads/accounting/deposit/";
                    $set_img = base_url() . "uploads/accounting/deposit/";
                    // basename() may prevent filesystem traversal attacks;
                    // further validation/sanitation of the filename may be appropriate
                    $name = basename($_FILES["deposit_file"]["name"]);
                    $newfilename = 'deposit_' . round(microtime(true)) . '.' . $ext;
                    move_uploaded_file($tmp_name, $profile . $newfilename);
                    $fname = $newfilename;
                } else {
                    $Return['error'] = $this->lang->line('xin_acc_error_attachment');
                }
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'account_id' => $this->input->post('bank_cash_id'),
                'amount' => $this->input->post('amount'),
                'transaction_type' => 'income',
                'dr_cr' => 'dr',
                'transaction_date' => $this->input->post('deposit_date'),
                'attachment_file' => $fname,
                'transaction_cat_id' => $this->input->post('category_id'),
                'payer_payee_id' => $this->input->post('payer_id'),
                'payment_method_id' => $this->input->post('payment_method'),
                'description' => $qt_description,
                'reference' => $this->input->post('deposit_reference'),
                'invoice_id' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            );
            $result = $this->Finance_model->add_transactions($data);
            if ($result == true) {
                // add data to bank account>cr
                $account_id = $this->Finance_model->read_bankcash_information($this->input->post('bank_cash_id'));
                $acc_balance = $account_id[0]->account_balance + $this->input->post('amount');

                $data3 = array(
                    'account_balance' => $acc_balance,
                );
                $this->Finance_model->update_bankcash_record($data3, $this->input->post('bank_cash_id'));

                $Return['result'] = $this->lang->line('xin_acc_success_deposit_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;

        }
    }

    // Validate and add info in database
    public function add_expense()
    {

        if ($this->input->post('add_type') == 'expense') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);
            $bank_cash = $this->Finance_model->read_bankcash_information($this->input->post('bank_cash_id'));
            if ($this->input->post('bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_field');
            } else if ($this->input->post('amount') === '') {
                $Return['error'] = $this->lang->line('xin_error_amount_field');
            } else if ($this->input->post('amount') > $bank_cash[0]->account_balance) {
                $Return['error'] = $this->lang->line('xin_acc_error_amount_should_be_less_than_current');
            } else if ($this->input->post('expense_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_expense_date');
            } else if ($this->input->post('company') === '') {
                $Return['error'] = $this->lang->line('error_company_field');
            } else if ($this->input->post('employee_id') === '') {
                $Return['error'] = $this->lang->line('xin_error_employee_id');
            } else if ($_FILES['expense_file']['size'] == 0) {
                $fname = 'no_file';
            } else if (is_uploaded_file($_FILES['expense_file']['tmp_name'])) {
                //checking image type
                $allowed = array('png', 'jpg', 'jpeg', 'pdf', 'gif', 'txt', 'doc', 'docx', 'xls', 'xlsx');
                $filename = $_FILES['expense_file']['name'];
                $ext = pathinfo($filename, PATHINFO_EXTENSION);

                if (in_array($ext, $allowed)) {
                    $tmp_name = $_FILES["expense_file"]["tmp_name"];
                    $profile = "uploads/accounting/expense/";
                    $set_img = base_url() . "uploads/accounting/expense/";
                    // basename() may prevent filesystem traversal attacks;
                    // further validation/sanitation of the filename may be appropriate
                    $name = basename($_FILES["expense_file"]["name"]);
                    $newfilename = 'expense_' . round(microtime(true)) . '.' . $ext;
                    move_uploaded_file($tmp_name, $profile . $newfilename);
                    $fname = $newfilename;
                } else {
                    $Return['error'] = $this->lang->line('xin_acc_error_attachment');
                }
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'account_id' => $this->input->post('bank_cash_id'),
                'amount' => $this->input->post('amount'),
                'transaction_type' => 'expense',
                'dr_cr' => 'cr',
                'transaction_date' => $this->input->post('expense_date'),
                'attachment_file' => $fname,
                'transaction_cat_id' => $this->input->post('category_id'),
                'payer_payee_id' => $this->input->post('payee_id'),
                'company_id' => $this->input->post('company'),
                'payment_method_id' => $this->input->post('payment_method'),
                'description' => $qt_description,
                'reference' => $this->input->post('expense_reference'),
                'invoice_id' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            );
            $result = $this->Finance_model->add_transactions($data);
            if ($result == true) {
                // update data in bank account
                $account_id = $this->Finance_model->read_bankcash_information($this->input->post('bank_cash_id'));
                $acc_balance = $account_id[0]->account_balance - $this->input->post('amount');

                $data3 = array(
                    'account_balance' => $acc_balance,
                );
                $this->Finance_model->update_bankcash_record($data3, $this->input->post('bank_cash_id'));

                $Return['result'] = $this->lang->line('xin_acc_success_expense_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;

        }
    }

    // Validate and add info in database
    public function add_invoice_payment()
    {

        if ($this->input->post('add_type') == 'invoice_payment') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            $invoice_tr = $this->Finance_model->read_invoice_transaction($this->input->post('invoice_id'));
            if ($invoice_tr->num_rows() > 0) {
                $Return['error'] = $this->lang->line('xin_acc_inv_paid_already');
            }
            if ($Return['error'] != '') {
                $this->output($Return);
            }
            if ($this->input->post('bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_field');
            } else if ($this->input->post('amount') === '') {
                $Return['error'] = $this->lang->line('xin_error_amount_field');
            } else if ($this->input->post('add_invoice_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_deposit_date');
            } else if ($this->input->post('payment_method') === '') {
                $Return['error'] = $this->lang->line('xin_error_makepayment_payment_method');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }
            $invoice_id = $this->input->post('invoice_id');
            $data = array(
                'account_id' => $this->input->post('bank_cash_id'),
                'amount' => $this->input->post('amount'),
                'transaction_type' => 'income',
                'invoice_type' => 'customer',
                'dr_cr' => 'dr',
                'transaction_date' => $this->input->post('add_invoice_date'),
                'attachment_file' => '',
                'transaction_cat_id' => $this->input->post('category_id'),
                'payer_payee_id' => $this->input->post('payer_id'),
                'payment_method_id' => $this->input->post('payment_method'),
                'description' => $qt_description,
                'reference' => $this->input->post('reference'),
                'invoice_id' => $invoice_id,
                'created_at' => date('Y-m-d H:i:s'),
            );
            $result = $this->Finance_model->add_transactions($data);
            if ($result == true) {
                // add data to bank account>cr
                $account_id = $this->Finance_model->read_bankcash_information($this->input->post('bank_cash_id'));
                $acc_balance = $account_id[0]->account_balance + $this->input->post('amount');

                $data3 = array(
                    'account_balance' => $acc_balance,
                );
                $this->Finance_model->update_bankcash_record($data3, $this->input->post('bank_cash_id'));
                $data = array(
                    'status' => 1,
                );
                $result = $this->Invoices_model->update_invoice_record($data, $invoice_id);

                $Return['result'] = $this->lang->line('xin_acc_success_deposit_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;

        }
    }
    // Validate and add info in database
    public function add_direct_invoice_payment()
    {

        if ($this->input->post('add_type') == 'invoice_payment') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            $invoice_tr = $this->Finance_model->read_invoice_transaction($this->input->post('invoice_id'));
            if ($invoice_tr->num_rows() > 0) {
                $Return['error'] = $this->lang->line('xin_acc_inv_paid_already');
            }
            if ($Return['error'] != '') {
                $this->output($Return);
            }
            if ($this->input->post('bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_field');
            } else if ($this->input->post('amount') === '') {
                $Return['error'] = $this->lang->line('xin_error_amount_field');
            } else if ($this->input->post('add_invoice_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_deposit_date');
            } else if ($this->input->post('payment_method') === '') {
                $Return['error'] = $this->lang->line('xin_error_makepayment_payment_method');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }
            $invoice_id = $this->input->post('invoice_id');
            $data = array(
                'account_id' => $this->input->post('bank_cash_id'),
                'amount' => $this->input->post('amount'),
                'transaction_type' => 'income',
                'invoice_type' => 'direct',
                'dr_cr' => 'dr',
                'transaction_date' => $this->input->post('add_invoice_date'),
                'attachment_file' => '',
                'transaction_cat_id' => $this->input->post('category_id'),
                'payer_payee_id' => $this->input->post('payer_id'),
                'payment_method_id' => $this->input->post('payment_method'),
                'description' => $qt_description,
                'reference' => $this->input->post('reference'),
                'invoice_id' => $invoice_id,
                'created_at' => date('Y-m-d H:i:s'),
            );
            $result = $this->Finance_model->add_transactions($data);
            if ($result == true) {
                // add data to bank account>cr
                $account_id = $this->Finance_model->read_bankcash_information($this->input->post('bank_cash_id'));
                $acc_balance = $account_id[0]->account_balance + $this->input->post('amount');

                $data3 = array(
                    'account_balance' => $acc_balance,
                );
                $this->Finance_model->update_bankcash_record($data3, $this->input->post('bank_cash_id'));
                $data = array(
                    'status' => 1,
                );
                $result = $this->Invoices_model->update_direct_invoice_record($data, $invoice_id);

                $Return['result'] = $this->lang->line('xin_acc_success_deposit_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;

        }
    }

    // Validate and add info in database
    public function add_transfer()
    {

        if ($this->input->post('add_type') == 'transfer') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            if ($this->input->post('from_bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_from_account');
            } else if ($this->input->post('to_bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_to_account');
            } else if ($this->input->post('from_bank_cash_id') == $this->input->post('to_bank_cash_id')) {
                $Return['error'] = $this->lang->line('xin_acc_error_transer_to_same_account');
            } else if ($this->input->post('transfer_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_transer_date');
            } else if ($this->input->post('amount') === '') {
                $Return['error'] = $this->lang->line('xin_error_amount_field');
            } else if ($this->input->post('amount') > $this->input->post('account_balance')) {
                $Return['error'] = $this->lang->line('xin_acc_error_amount_should_be_less_than_current');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $from_account_id = $this->Finance_model->read_bankcash_information($this->input->post('from_bank_cash_id'));
            $frm_acc = $from_account_id[0]->account_balance - $this->input->post('amount');

            $to_bank_cash_id = $this->Finance_model->read_bankcash_information($this->input->post('to_bank_cash_id'));
            $to_acc = $to_bank_cash_id[0]->account_balance + $this->input->post('amount');

            $data = array(
                'account_id' => $this->input->post('from_bank_cash_id'),
                'amount' => $this->input->post('amount'),
                'transaction_type' => 'transfer',
                'dr_cr' => 'cr',
                'transaction_date' => $this->input->post('transfer_date'),
                'attachment_file' => '',
                'transaction_cat_id' => 0,
                'payer_payee_id' => 0,
                'payment_method_id' => $this->input->post('payment_method'),
                'description' => $qt_description,
                'reference' => $this->input->post('transfer_reference'),
                'invoice_id' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            );
            $result = $this->Finance_model->add_transactions($data);

            $data2 = array(
                'account_balance' => $frm_acc,
            );
            $result2 = $this->Finance_model->update_bankcash_record($data2, $this->input->post('from_bank_cash_id'));

            $data3 = array(
                'account_balance' => $to_acc,
            );
            $result3 = $this->Finance_model->update_bankcash_record($data3, $this->input->post('to_bank_cash_id'));

            if ($result == true) {

                $data4 = array(
                    'account_id' => $this->input->post('to_bank_cash_id'),
                    'amount' => $this->input->post('amount'),
                    'transaction_type' => 'transfer',
                    'dr_cr' => 'dr',
                    'transaction_date' => $this->input->post('transfer_date'),
                    'attachment_file' => '',
                    'transaction_cat_id' => 0,
                    'payer_payee_id' => 0,
                    'payment_method_id' => $this->input->post('payment_method'),
                    'description' => $qt_description,
                    'reference' => $this->input->post('transfer_reference'),
                    'invoice_id' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                );
                $result4 = $this->Finance_model->add_transactions($data4);

                $Return['result'] = $this->lang->line('xin_acc_success_transfer_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;

        }
    }

    // Validate and add info in database> add bank-cash
    public function add_bankcash()
    {

        if ($this->input->post('add_type') == 'bankcash') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            $bank_branch = $this->input->post('bank_branch');
            $qt_bank_branch = htmlspecialchars(addslashes($bank_branch), ENT_QUOTES);

            /* Server side PHP input validation */
            if ($this->input->post('account_name') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_name_field');
            } else if ($this->input->post('account_balance') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_balance_field');
            } else if ($this->input->post('account_number') === '') {
                $Return['error'] = $this->lang->line('xin_employee_error_acc_number');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'account_name' => $this->input->post('account_name'),
                'account_balance' => $this->input->post('account_balance'),
                'account_opening_balance' => $this->input->post('account_balance'),
                'account_number' => $this->input->post('account_number'),
                'branch_code' => $this->input->post('branch_code'),
                'bank_branch' => $qt_bank_branch,
                'created_at' => date('d-m-Y h:i:s'),

            );
            $result = $this->Finance_model->add_bankcash($data);
            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_acc_success_bank_cash_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    // Validate and add info in database> add bank-cash
    public function bankcash_update()
    {

        if ($this->input->post('edit_type') == 'bankcash') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            $bank_branch = $this->input->post('bank_branch');
            $qt_bank_branch = htmlspecialchars(addslashes($bank_branch), ENT_QUOTES);

            /* Server side PHP input validation */
            if ($this->input->post('account_name') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_name_field');
            } else if ($this->input->post('account_balance') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_balance_field');
            } else if ($this->input->post('account_number') === '') {
                $Return['error'] = $this->lang->line('xin_employee_error_acc_number');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'account_name' => $this->input->post('account_name'),
                'account_balance' => $this->input->post('account_balance'),
                'account_number' => $this->input->post('account_number'),
                'branch_code' => $this->input->post('branch_code'),
                'bank_branch' => $qt_bank_branch,
            );
            $result = $this->Finance_model->update_bankcash_record($data, $id);
            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_acc_success_bank_cash_updated');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    // delete record
    public function delete()
    {

        if ($this->input->post('is_ajax') == '2') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $result = $this->Finance_model->delete_bankcash_record($id);
            if (isset($id)) {
                $Return['result'] = $this->lang->line('xin_acc_success_bank_cash_deleted');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
        }
    }

    // delete record
    public function delete_deposit_transaction()
    {

        if ($this->input->post('is_ajax') == '2') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $result = $this->Finance_model->delete_transaction_record($id);
            if (isset($id)) {
                $Return['result'] = $this->lang->line('xin_acc_success_deposit_deleted');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
        }
    }

    // delete record
    public function delete_expense()
    {

        if ($this->input->post('is_ajax') == '2') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $result = $this->Finance_model->delete_transaction_record($id);
            if (isset($id)) {
                $Return['result'] = $this->lang->line('xin_acc_success_expense_deleted');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
        }
    }

    // delete record
    public function delete_transaction()
    {

        if ($this->input->post('is_ajax') == '2') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $result = $this->Finance_model->delete_transaction_record($id);
            if (isset($id)) {
                $Return['result'] = $this->lang->line('xin_acc_transaction_deleted');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
        }
    }

    public function read_invoice()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $invoice_id = $this->input->get('invoice_id');
        $invoice_type = $this->input->get('data');
        if ($invoice_type == 'customer') {
            $result = $this->Invoices_model->read_invoice_info($invoice_id);
        } else {
            $result = $this->Invoices_model->read_direct_invoice_info($invoice_id);
        }
        $data = array(
            'invoice_id' => $result[0]->invoice_id,
            'invoice_number' => $result[0]->invoice_number,
            'grand_total' => $result[0]->grand_total,
            'all_payers' => $this->Customers_model->get_all_customers(),
            'all_bank_cash' => $this->Finance_model->all_bank_cash(),
            'all_income_categories_list' => $this->Finance_model->all_income_categories_list(),
            'get_all_payment_method' => $this->Finance_model->get_all_payment_method(),
        );
        if (!empty($session)) {
            $this->load->view('admin/accounting/dialog_accounting', $data);
        } else {
            redirect('admin/');
        }
    }

    public function read_deposit()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('deposit_id');
        $result = $this->Finance_model->read_transaction_information($id);
        $data = array(
            'deposit_id' => $result[0]->transaction_id,
            'account_type_id' => $result[0]->account_id,
            'amount' => $result[0]->amount,
            'deposit_date' => $result[0]->transaction_date,
            'categoryid' => $result[0]->transaction_cat_id,
            'payer_id' => $result[0]->payer_payee_id,
            'payment_method_id' => $result[0]->payment_method_id,
            'deposit_reference' => $result[0]->reference,
            'deposit_file' => $result[0]->attachment_file,
            'description' => $result[0]->description,
            'created_at' => $result[0]->created_at,
            'all_payers' => $this->Finance_model->all_payers(),
            'all_bank_cash' => $this->Finance_model->all_bank_cash(),
            'all_income_categories_list' => $this->Finance_model->all_income_categories_list(),
            'get_all_payment_method' => $this->Finance_model->get_all_payment_method(),
        );
        if (!empty($session)) {
            $this->load->view('admin/accounting/dialog_accounting', $data);
        } else {
            redirect('admin/');
        }
    }

    // Validate and update info in database
    public function deposit_update()
    {

        if ($this->input->post('edit_type') == 'deposit') {

            $id = $this->uri->segment(4);

            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            if ($this->input->post('bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_field');
            } else if ($this->input->post('amount') === '') {
                $Return['error'] = $this->lang->line('xin_error_amount_field');
            } else if ($this->input->post('deposit_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_deposit_date');
            }
            /* Check if file uploaded..*/
            else if ($_FILES['deposit_file']['size'] == 0) {
                $fname = 'no_file';
                $data = array(
                    'account_id' => $this->input->post('bank_cash_id'),
                    'amount' => $this->input->post('amount'),
                    'transaction_date' => $this->input->post('deposit_date'),
                    'transaction_cat_id' => $this->input->post('category_id'),
                    'payer_payee_id' => $this->input->post('payer_id'),
                    'payment_method_id' => $this->input->post('payment_method'),
                    'description' => $qt_description,
                    'reference' => $this->input->post('deposit_reference'),
                );
                $result = $this->Finance_model->update_transaction_record($data, $id);
            } else {
                if (is_uploaded_file($_FILES['deposit_file']['tmp_name'])) {
                    //checking image type
                    $allowed = array('png', 'jpg', 'jpeg', 'gif');
                    $filename = $_FILES['deposit_file']['name'];
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);

                    if (in_array($ext, $allowed)) {
                        $tmp_name = $_FILES["deposit_file"]["tmp_name"];
                        $bill_copy = "uploads/accounting/deposit/";
                        // basename() may prevent filesystem traversal attacks;
                        // further validation/sanitation of the filename may be appropriate
                        $lname = basename($_FILES["deposit_file"]["name"]);
                        $newfilename = 'deposit_' . round(microtime(true)) . '.' . $ext;
                        move_uploaded_file($tmp_name, $bill_copy . $newfilename);
                        $fname = $newfilename;
                        $data = array(
                            'account_id' => $this->input->post('bank_cash_id'),
                            'amount' => $this->input->post('amount'),
                            'transaction_date' => $this->input->post('deposit_date'),
                            'attachment_file' => $fname,
                            'transaction_cat_id' => $this->input->post('category_id'),
                            'payer_payee_id' => $this->input->post('payer_id'),
                            'payment_method_id' => $this->input->post('payment_method'),
                            'description' => $qt_description,
                            'reference' => $this->input->post('deposit_reference'),
                        );
                        // update record > model
                        $result = $this->Finance_model->update_transaction_record($data, $id);
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_attatchment_type');
                    }
                }
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_acc_success_deposit_updated');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;
        }
    }

    // Validate and update info in database
    public function transaction_update()
    {

        if ($this->input->post('edit_type') == 'deposit') {

            $id = $this->uri->segment(4);
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            if ($this->input->post('deposit_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_deposit_date');
            }
            /* Check if file uploaded..*/
            else if ($_FILES['deposit_file']['size'] == 0) {
                $fname = 'no_file';
                $data = array(
                    'transaction_date' => $this->input->post('deposit_date'),
                    'transaction_cat_id' => $this->input->post('category_id'),
                    'payer_payee_id' => $this->input->post('payer_id'),
                    'payment_method_id' => $this->input->post('payment_method'),
                    'description' => $qt_description,
                    'reference' => $this->input->post('deposit_reference'),
                );
                $result = $this->Finance_model->update_transaction_record($data, $id);
            } else {
                if (is_uploaded_file($_FILES['deposit_file']['tmp_name'])) {
                    //checking image type
                    $allowed = array('png', 'jpg', 'jpeg', 'gif');
                    $filename = $_FILES['deposit_file']['name'];
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);

                    if (in_array($ext, $allowed)) {
                        $tmp_name = $_FILES["deposit_file"]["tmp_name"];
                        $bill_copy = "uploads/accounting/deposit/";
                        // basename() may prevent filesystem traversal attacks;
                        // further validation/sanitation of the filename may be appropriate
                        $lname = basename($_FILES["deposit_file"]["name"]);
                        $newfilename = 'deposit_' . round(microtime(true)) . '.' . $ext;
                        move_uploaded_file($tmp_name, $bill_copy . $newfilename);
                        $fname = $newfilename;
                        $data = array(
                            'transaction_date' => $this->input->post('deposit_date'),
                            'attachment_file' => $fname,
                            'transaction_cat_id' => $this->input->post('category_id'),
                            'payer_payee_id' => $this->input->post('payer_id'),
                            'payment_method_id' => $this->input->post('payment_method'),
                            'description' => $qt_description,
                            'reference' => $this->input->post('deposit_reference'),
                        );
                        // update record > model
                        $result = $this->Finance_model->update_transaction_record($data, $id);
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_attatchment_type');
                    }
                }
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_inv_transaction_edited_successfully');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;
        }
    }

    public function read_expense()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('expense_id');
        $result = $this->Finance_model->read_transaction_information($id);
        $data = array(
            'expense_id' => $result[0]->transaction_id,
            'account_type_id' => $result[0]->account_id,
            'amount' => $result[0]->amount,
            'expense_date' => $result[0]->transaction_date,
            'categoryid' => $result[0]->transaction_cat_id,
            'payee_id' => $result[0]->payer_payee_id,
            'company_id' => $result[0]->company_id,
            'payment_method_id' => $result[0]->payment_method_id,
            'expense_reference' => $result[0]->reference,
            'expense_file' => $result[0]->attachment_file,
            'description' => $result[0]->description,
            'created_at' => $result[0]->created_at,
            'all_payees' => $this->Finance_model->all_payees(),
            'all_bank_cash' => $this->Finance_model->all_bank_cash(),
            'all_expense_types' => $this->Expense_model->all_expense_types(),
            'all_income_categories_list' => $this->Finance_model->all_income_categories_list(),
            'get_all_payment_method' => $this->Finance_model->get_all_payment_method(),
            'all_employees' => $this->Xin_model->all_employees(),
            'all_companies' => $this->Xin_model->get_companies(),
        );
        if (!empty($session)) {
            $this->load->view('admin/accounting/dialog_accounting', $data);
        } else {
            redirect('admin/');
        }
    }

    // Validate and update info in database
    public function expense_update()
    {

        if ($this->input->post('edit_type') == 'expense') {

            $id = $this->uri->segment(4);

            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            $description = $this->input->post('description');
            $qt_description = htmlspecialchars(addslashes($description), ENT_QUOTES);

            if ($this->input->post('bank_cash_id') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_account_field');
            } else if ($this->input->post('amount') === '') {
                $Return['error'] = $this->lang->line('xin_error_amount_field');
            } /*else if($this->input->post('amount') > $this->input->post('account_balance')) {
            $Return['error'] = $this->lang->line('xin_acc_error_amount_should_be_less_than_current');
            }*/else if ($this->input->post('expense_date') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_expense_date');
            } else if ($this->input->post('company') === '') {
                $Return['error'] = $this->lang->line('error_company_field');
            } else if ($this->input->post('employee_id') === '') {
                $Return['error'] = $this->lang->line('xin_error_employee_id');
            }
            /* Check if file uploaded..*/
            else if ($_FILES['expense_file']['size'] == 0) {
                $fname = 'no_file';
                $data = array(
                    'account_id' => $this->input->post('bank_cash_id'),
                    'amount' => $this->input->post('amount'),
                    'transaction_date' => $this->input->post('expense_date'),
                    'transaction_cat_id' => $this->input->post('category_id'),
                    'payer_payee_id' => $this->input->post('payee_id'),
                    'company_id' => $this->input->post('company'),
                    'payment_method_id' => $this->input->post('payment_method'),
                    'description' => $qt_description,
                    'reference' => $this->input->post('expense_reference'),
                );
                $result = $this->Finance_model->update_transaction_record($data, $id);
            } else {
                if (is_uploaded_file($_FILES['expense_file']['tmp_name'])) {
                    //checking image type
                    $allowed = array('png', 'jpg', 'jpeg', 'gif');
                    $filename = $_FILES['expense_file']['name'];
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);

                    if (in_array($ext, $allowed)) {
                        $tmp_name = $_FILES["expense_file"]["tmp_name"];
                        $bill_copy = "uploads/accounting/deposit/";
                        // basename() may prevent filesystem traversal attacks;
                        // further validation/sanitation of the filename may be appropriate
                        $lname = basename($_FILES["expense_file"]["name"]);
                        $newfilename = 'expense_' . round(microtime(true)) . '.' . $ext;
                        move_uploaded_file($tmp_name, $bill_copy . $newfilename);
                        $fname = $newfilename;
                        $data = array(
                            'account_id' => $this->input->post('bank_cash_id'),
                            'amount' => $this->input->post('amount'),
                            'transaction_date' => $this->input->post('expense_date'),
                            'attachment_file' => $fname,
                            'transaction_cat_id' => $this->input->post('category_id'),
                            'payer_payee_id' => $this->input->post('payee_id'),
                            'company_id' => $this->input->post('company'),
                            'payment_method_id' => $this->input->post('payment_method'),
                            'description' => $qt_description,
                            'reference' => $this->input->post('expense_reference'),
                        );
                        // update record > model
                        $result = $this->Finance_model->update_transaction_record($data, $id);
                    } else {
                        $Return['error'] = $this->lang->line('xin_error_attatchment_type');
                    }
                }
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_acc_success_expense_updated');
            } else {
                $Return['error'] = $this->lang->line('xin_error');
            }
            $this->output($Return);
            exit;
        }
    }

    /****AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA*/////
    public function accounts_ledger()
    {

        $id = $this->uri->segment(4);
        $bac_id = $this->Finance_model->read_transaction_by_bank_info($id);
        if (is_null($bac_id)) {
            redirect('admin/accounting/transactions');
        }
        $system = $this->Xin_model->read_setting_info(1);
        $data['title'] = $this->lang->line('xin_acc_ledger_account') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_ledger_account');
        $data['path_url'] = 'accounting_bankwise_transactions';
        $session = $this->session->userdata('username');
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (!empty($session)) {
            if (in_array('4', $role_resources_ids)) {
                $data['subview'] = $this->load->view("admin/accounting/ledger_account_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/dashboard');
            }
        } else {
            redirect('admin/');
        }
    }

    public function ledger_accounts()
    {

        $system = $this->Xin_model->read_setting_info(1);
        $data['title'] = $this->lang->line('xin_acc_ledger_account') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_ledger_account');
        $data['path_url'] = 'xin_ledger_accounts';
        $session = $this->session->userdata('username');
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (!empty($session)) {
            if (in_array('4', $role_resources_ids)) {
                $data['subview'] = $this->load->view("admin/accounting/full_ledger_account_list", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/dashboard');
            }
        } else {
            redirect('admin/');
        }
    }

    public function account_statement()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_account_statement') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_account_statement');
        $data['path_url'] = 'accounting_report_statement';
        $data['all_bank_cash'] = $this->Finance_model->all_bank_cash();
        $data['all_income_categories_list'] = $this->Finance_model->all_income_categories_list();
        $data['get_all_payment_method'] = $this->Finance_model->get_all_payment_method();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('83', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/report_account_statement", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function expense_report()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_expense_reports') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_expense_reports');
        $data['path_url'] = 'accounting_report_expense';
        $data['all_bank_cash'] = $this->Finance_model->all_bank_cash();
        $data['all_companies'] = $this->Xin_model->get_companies();
        $data['all_expense_types'] = $this->Expense_model->all_expense_types();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('84', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/report_expense", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function income_report()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_income_reports') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_income_reports');
        $data['path_url'] = 'accounting_report_income';
        $data['all_bank_cash'] = $this->Finance_model->all_bank_cash();
        $data['all_income_categories_list'] = $this->Finance_model->all_income_categories_list();
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('85', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/report_income", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function transfer_report()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $system = $this->Xin_model->read_setting_info(1);
        if ($system[0]->module_accounting != 'true') {
            redirect('admin/dashboard');
        }
        $data['title'] = $this->lang->line('xin_acc_transfer_report') . ' | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = $this->lang->line('xin_acc_transfer_report');
        $data['path_url'] = 'accounting_report_transfer';
        $role_resources_ids = $this->Xin_model->user_role_resource();
        if (in_array('86', $role_resources_ids)) {
            if (!empty($session)) {
                $data['subview'] = $this->load->view("admin/accounting/report_transfer", $data, true);
                $this->load->view('admin/layout/layout_main', $data); //page load
            } else {
                redirect('admin/');
            }
        } else {
            redirect('admin/dashboard');
        }
    }

    public function read_transfer()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        $id = $this->input->get('transfer_id');
        $result = $this->Finance_model->read_transfer_information($id);
        $data = array(
            'transfer_id' => $result[0]->transfer_id,
            'from_account_id' => $result[0]->from_account_id,
            'to_account_id' => $result[0]->to_account_id,
            'transfer_date' => $result[0]->transfer_date,
            'transfer_amount' => $result[0]->transfer_amount,
            'payment_method_id' => $result[0]->payment_method,
            'transfer_reference' => $result[0]->transfer_reference,
            'description' => $result[0]->description,
            'created_at' => $result[0]->created_at,
            'all_bank_cash' => $this->Finance_model->all_bank_cash(),
            'get_all_payment_method' => $this->Finance_model->get_all_payment_method(),
        );
        if (!empty($session)) {
            $this->load->view('admin/accounting/dialog_accounting', $data);
        } else {
            redirect('admin/');
        }
    }

    /****Reports ***/

    // report account statement > search
    public function report_statement_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/report_account_statement", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $transactions = $this->Finance_model->account_statement_search($this->input->get('from_date'), $this->input->get('to_date'), $this->input->get('account_id'));

        $data = array();
        $crd_total = 0;
        $deb_total = 0;
        $balance = 0;
        $balance2 = 0;
        foreach ($transactions->result() as $r) {

            // transaction date
            $transaction_date = $this->Xin_model->set_date_format($r->transaction_date);
            // get currency
            $total_amount = $this->Xin_model->currency_sign($r->amount);
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account_balance = $acc_type[0]->account_opening_balance;
            } else {
                $account_balance = 0;
            }

            if ($r->dr_cr == 'cr') {
                $balance2 = $balance2 - $r->amount;
            } else {
                $balance2 = $balance2 + $r->amount;
            }
            if ($r->credit != 0):
                $crd = $r->credit;
                $crd_total += $crd;
            else:
                $crd = 0;
                $crd_total += $crd;
            endif;
            if ($r->debit != 0):
                $deb = $r->debit;
                $deb_total += $deb;
            else:
                $deb = 0;
                $deb_total += $deb;
            endif;
            //$fbalance = $account_balance + $balance2;

            $data[] = array(
                $transaction_date,
                $r->transaction_type,
                $r->description,
                $this->Xin_model->currency_sign($crd),
                $this->Xin_model->currency_sign($deb),
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $transactions->num_rows(),
            "recordsFiltered" => $transactions->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // get statement footer - data
    public function get_statement_footer()
    {

        $data['title'] = $this->Xin_model->site_title();

        $data = array(
            'from_date' => $this->input->get('from_date'),
            'to_date' => $this->input->get('to_date'),
            'account_id' => $this->input->get('account_id'),
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/footer/get_statement_footer", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }

    // report expense list
    public function report_expense_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/report_expense", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $expense = $this->Finance_model->get_expense_search($this->input->get('from_date'), $this->input->get('to_date'), $this->input->get('type_id'), $this->input->get('company_id'));

        $data = array();

        foreach ($expense->result() as $r) {

            // get amount
            $amount = $this->Xin_model->currency_sign($r->amount);
            // account type
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account = $acc_type[0]->account_name;
            } else {
                $account = '--';
            }

            // get payee
            $payee = $this->Xin_model->read_user_info($r->payer_payee_id);
            // user full name
            if (!is_null($payee)) {
                $full_name = $payee[0]->first_name . ' ' . $payee[0]->last_name;
            } else {
                $full_name = '--';
            }

            // deposit date
            $expense_date = $this->Xin_model->set_date_format($r->transaction_date);
            // category
            $expense_type = $this->Expense_model->read_expense_type_information($r->transaction_cat_id);
            if (!is_null($expense_type)) {
                $category = $expense_type[0]->name;
            } else {
                $category = '--';
            }

            $data[] = array(
                $expense_date,
                $account,
                $category,
                $full_name,
                $amount,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $expense->num_rows(),
            "recordsFiltered" => $expense->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // get expense footer - data
    public function get_expense_footer()
    {

        $data['title'] = $this->Xin_model->site_title();

        $data = array(
            'from_date' => $this->input->get('from_date'),
            'to_date' => $this->input->get('to_date'),
            'type_id' => $this->input->get('type_id'),
            'company_id' => $this->input->get('company_id'),
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/footer/get_expense_footer", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }

    // income report list
    public function report_income_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/report_income", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $deposit = $this->Finance_model->get_deposit_search($this->input->get('from_date'), $this->input->get('to_date'), $this->input->get('type_id'));

        $data = array();

        foreach ($deposit->result() as $r) {

            // account type
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account = $acc_type[0]->account_name;
            } else {
                $account = '--';
            }

            // get payee
            $payer = $this->Finance_model->read_payer_info($r->payer_payee_id);
            // user full name
            if (!is_null($payer)) {
                $full_name = $payer[0]->payer_name;
            } else {
                $full_name = '--';
            }

            // deposit date
            $deposit_date = $this->Xin_model->set_date_format($r->transaction_date);
            // category
            $category_id = $this->Finance_model->read_income_category($r->transaction_cat_id);
            if (!is_null($category_id)) {
                $category = $category_id[0]->name;
            } else {
                $category = '--';
            }
            // get amount
            $amount = $this->Xin_model->currency_sign($r->amount);

            $data[] = array(
                $deposit_date,
                $account,
                $category,
                $full_name,
                $amount,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $deposit->num_rows(),
            "recordsFiltered" => $deposit->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // report transfer list
    public function report_transfer_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/report_transfer", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $transfer = $this->Finance_model->get_transfer_search($this->input->get('from_date'), $this->input->get('to_date'));

        $data = array();

        foreach ($transfer->result() as $r) {

            // get amount
            $amount = $this->Xin_model->currency_sign($r->amount);
            if ($r->dr_cr == 'cr') {
                $xin_acc = $this->lang->line('xin_acc_credit');
            } else {
                $xin_acc = $this->lang->line('xin_acc_debit');
            }
            // transfer date
            $transfer_date = $this->Xin_model->set_date_format($r->transaction_date);
            // payment method
            $payment_method = $this->Xin_model->read_payment_method($r->payment_method_id);
            if (!is_null($payment_method)) {
                $method_name = $payment_method[0]->method_name;
            } else {
                $method_name = '--';
            }
            $r->dr_cr == "dr" ? $this->lang->line('xin_acc_debit') : $this->lang->line('xin_acc_credit');
            $r->debit != null ? $db_am = "- " . $this->Xin_model->currency_sign($r->debit) : $db_am = "";
            $r->credit != null ? $cr_am = "+ " . $this->Xin_model->currency_sign($r->credit) : $cr_am = "";
            // account type
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account = $acc_type[0]->account_name;
            } else {
                $account = '--';
            }
            $data[] = array(
                $transfer_date,
                $r->description,
                $account,
                $xin_acc,
                $db_am,
                $cr_am,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $transfer->num_rows(),
            "recordsFiltered" => $transfer->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // report income vs expense > search
    public function report_income_expense_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $account_statement = $this->Finance_model->get_income_expense_search($this->input->get('from_date'), $this->input->get('to_date'));

        $data = array();
        $debit = "";
        $debit_total = 0;
        $credit = "";
        $credit_total = 0;
        foreach ($account_statement->result() as $r) {

            if ($r->transaction_credit != 0.00 && $r->transaction_credit > 0) {
                $credit_total = $credit_total + $r->transaction_credit;
            } else if ($r->transaction_debit != 0.00 && $r->transaction_debit > 0) {
                $debit_total = $debit_total + $r->transaction_debit;
            }
        }

        $totalD = "<b class='pull-right'>" . $this->lang->line('xin_acc_total_credit') . ": " . $this->Xin_model->currency_sign($debit_total) . "</b>";
        $totalC = "<b class='pull-right'>" . $this->lang->line('xin_acc_total_debit') . ": " . $this->Xin_model->currency_sign($credit_total) . "</b>";
        $data[] = array(
            $totalC . ' ' . $totalC,
            $totalD . ' ' . $totalD,
        );

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $account_statement->num_rows(),
            "recordsFiltered" => $account_statement->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // ***** LISTING
    // sales_report_list
    public function accounts_ledger_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/full_ledger_account_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $acc_ledger = $this->Finance_model->get_ledger_accounts($this->input->get('from_date'), $this->input->get('to_date'));

        $data = array();
        $crd_total = 0;
        $deb_total = 0;
        $balance = 0;
        $balance2 = 0;
        foreach ($acc_ledger->result() as $r) {

            // transaction date
            $transaction_date = $this->Xin_model->set_date_format($r->transaction_date);
            // get currency
            $total_amount = $this->Xin_model->currency_sign($r->amount);
            $acc_type = $this->Finance_model->read_bankcash_information($r->account_id);
            if (!is_null($acc_type)) {
                $account_balance = $acc_type[0]->account_opening_balance;
            } else {
                $account_balance = 0;
            }

            if ($r->dr_cr == 'cr') {
                $balance2 = $balance2 - $r->amount;
            } else {
                $balance2 = $balance2 + $r->amount;
            }
            if ($r->credit != 0):
                $crd = $r->credit;
                $crd_total += $crd;
            else:
                $crd = 0;
                $crd_total += $crd;
            endif;
            if ($r->debit != 0):
                $deb = $r->debit;
                $deb_total += $deb;
            else:
                $deb = 0;
                $deb_total += $deb;
            endif;
            $fbalance = $account_balance + $balance2;

            $data[] = array(
                $transaction_date,
                $r->transaction_type,
                $r->description,
                $this->Xin_model->currency_sign($crd),
                $this->Xin_model->currency_sign($deb),
                $this->Xin_model->currency_sign($fbalance),
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $acc_ledger->num_rows(),
            "recordsFiltered" => $acc_ledger->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }

    // get sales footer - data
    public function get_accounts_ledger_footer()
    {

        $data['title'] = $this->Xin_model->site_title();

        $data = array(
            'from_date' => $this->input->get('from_date'),
            'to_date' => $this->input->get('to_date'),
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/footer/get_ledger_accounts_footer", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }
    // Validate and add info in database
    public function add_payer()
    {

        if ($this->input->post('add_type') == 'add_payer') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            if ($this->input->post('payer_name') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_payer_name');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'payer_name' => $this->input->post('payer_name'),
                'contact_number' => $this->input->post('contact_number'),
                'created_at' => date('d-m-Y h:i:s'),
            );

            $result = $this->Finance_model->add_payer_record($data);
            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_acc_success_payer_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    // Validate and add info in database
    public function add_payee()
    {

        if ($this->input->post('add_type') == 'add_payee') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $Return['csrf_hash'] = $this->security->get_csrf_hash();

            /* Server side PHP input validation */
            if ($this->input->post('payee_name') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_payee_name');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'payee_name' => $this->input->post('payee_name'),
                'contact_number' => $this->input->post('contact_number'),
                'created_at' => date('d-m-Y h:i:s'),
            );

            $result = $this->Finance_model->add_payee_record($data);
            if ($result == true) {
                $Return['result'] = $this->lang->line('xin_acc_success_payee_added');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    // Validate and add info in database
    public function update_payer()
    {

        if ($this->input->post('edit_type') == 'payer') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            /* Server side PHP input validation */
            if ($this->input->post('payer_name') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_payer_name');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'payer_name' => $this->input->post('payer_name'),
                'contact_number' => $this->input->post('contact_number'),
            );

            $result = $this->Finance_model->update_payer_record($data, $id);
            if ($id) {
                $Return['result'] = $this->lang->line('xin_acc_success_payer_updated');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }

    // Validate and add info in database
    public function update_payee()
    {

        if ($this->input->post('edit_type') == 'payee') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            /* Server side PHP input validation */
            if ($this->input->post('payee_name') === '') {
                $Return['error'] = $this->lang->line('xin_acc_error_payee_name');
            }

            if ($Return['error'] != '') {
                $this->output($Return);
            }

            $data = array(
                'payee_name' => $this->input->post('payee_name'),
                'contact_number' => $this->input->post('contact_number'),
            );

            $result = $this->Finance_model->update_payee_record($data, $id);
            if ($id) {
                $Return['result'] = $this->lang->line('xin_acc_success_payee_updated');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
            exit;
        }
    }
    // delete record
    public function delete_payer()
    {

        if ($this->input->post('is_ajax') == '2') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $result = $this->Finance_model->delete_payer_record($id);
            if (isset($id)) {
                $Return['result'] = $this->lang->line('xin_acc_success_payer_deleted');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
        }
    }

    // delete record
    public function delete_payee()
    {

        if ($this->input->post('is_ajax') == '2') {
            /* Define return | here result is used to return user data and error for error message */
            $Return = array('result' => '', 'error' => '', 'csrf_hash' => '');
            $id = $this->uri->segment(4);
            $Return['csrf_hash'] = $this->security->get_csrf_hash();
            $result = $this->Finance_model->delete_payee_record($id);
            if (isset($id)) {
                $Return['result'] = $this->lang->line('xin_acc_success_payee_deleted');
            } else {
                $Return['error'] = $this->lang->line('xin_error_msg');
            }
            $this->output($Return);
        }
    }
    // bank wise transactions list
    public function bankwise_transactions_list()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }
        $data['title'] = $this->Xin_model->site_title();
        if (!empty($session)) {
            $this->load->view("admin/accounting/full_ledger_account_list", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));

        $ac_id = $this->uri->segment(4);
        $transactions = $this->Finance_model->get_bankwise_transactions($ac_id);

        $data = array();
        $balance2 = 0;
        foreach ($transactions->result() as $r) {

            // transaction date
            $transaction_date = $this->Xin_model->set_date_format($r->transaction_date);
            // get currency
            $total_amount = $this->Xin_model->currency_sign($r->amount);
            // credit
            //$transaction_credit = $this->Xin_model->currency_sign($r->transaction_credit);
            // debit
            //$transaction_debit = $this->Xin_model->currency_sign($r->transaction_debit);
            // total credit
            // balance
            /*if($r->transaction_debit == 0) {
            $balance2 = $balance2 - $r->transaction_credit;
            } else {
            $balance2 = $balance2 + $r->transaction_debit;
            }
            $balance = $this->Xin_model->currency_sign($balance2);*/

            $data[] = array(
                $transaction_date,
                $r->transaction_type,
                $r->description,
                $total_amount,
                $r->description,
                $r->description,
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $transactions->num_rows(),
            "recordsFiltered" => $transactions->num_rows(),
            "data" => $data,
        );
        echo json_encode($output);
        exit();
    }
    // get income footer - data
    public function get_income_footer()
    {

        $data['title'] = $this->Xin_model->site_title();

        $data = array(
            'from_date' => $this->input->get('from_date'),
            'to_date' => $this->input->get('to_date'),
            'type_id' => $this->input->get('type_id'),
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/footer/get_income_footer", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }
    // get transfer footer - data
    public function get_transfer_footer()
    {

        $data['title'] = $this->Xin_model->site_title();

        $data = array(
            'from_date' => $this->input->get('from_date'),
            'to_date' => $this->input->get('to_date'),
        );
        $session = $this->session->userdata('username');
        if (!empty($session)) {
            $this->load->view("admin/accounting/footer/get_transfer_footer", $data);
        } else {
            redirect('admin/');
        }
        // Datatables Variables
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
    }
    public function account_report(){
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            redirect('admin/');
        }
        $data['title'] = "Report";
        $data['breadcrumbs'] =  "Report";
        $data['subview'] = $this->load->view("admin/accounting/account_report", $data, true);
        $this->load->view('admin/layout/layout_main', $data); //page load
    }

    public function bill_requisition_report (){
        $first_date = $this->input->post('first_date');
        $second_date = $this->input->post('second_date');
        $bill_type = $this->input->post('bill_type');
        $bill_status = $this->input->post('bill_status');
        $this->db->select('bill.*, p.title as purpose, xin_employees.first_name, xin_employees.last_name');
		$this->db->from('bill_requisition bill');
		$this->db->join('xin_employees', 'bill.user_id = xin_employees.user_id');
		$this->db->join('xin_payment_out_purpose p', 'p.id = bill.type', 'left');
        if ($first_date != "" && $second_date != "") {
            $this->db->where('bill.created_at >=', $first_date . ' 00:00:00');
            $this->db->where('bill.created_at <=', $second_date . ' 23:59:59');
        }
        if ($bill_type != "") {
            $this->db->where('bill.type', $bill_type);
        }
        if ($bill_status != "") {
            $this->db->where('bill.status', $bill_status);
        }
		$data['mobiles'] = $this->db->order_by('bill.id', 'desc')->get()->result();

        $data['first_date'] = $first_date;
        $data['second_date'] = $second_date;
        echo $this->load->view("admin/accounting/bill_requisition_report", $data, true);
    }

    public function payment_in_report (){
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            redirect('admin/');
        }
        $this->db->select('xin_project_invoice.*,xin_clients.name as client_name,xin_projects.title as project_name');
        $this->db->from('xin_project_invoice');
        $this->db->join('xin_clients', 'xin_clients.client_id = xin_project_invoice.clint_id');
        $this->db->join('xin_projects', 'xin_projects.project_id = xin_project_invoice.project_id');
        if ($_POST['payment_for']!="") {
            $this->db->where('xin_project_invoice.payment_for', $_POST['payment_for']);
        }
        if ($_POST['payment_type']!="") {
            $this->db->where('xin_project_invoice.payment_type', $_POST['payment_type']);
        }
        $this->db->where('xin_project_invoice.date >=', $_POST['first_date']);
        $this->db->where('xin_project_invoice.date <=', $_POST['second_date']);
        $data['data']=$this->db->get()->result();
        $data['first_date']=$_POST['first_date'];
        $data['second_date']=$_POST['second_date'];
        echo $this->load->view("admin/accounting/account_payment_in_report", $data, true);
    }
    public function payment_out_report (){
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            redirect('admin/');
        }
        $this->db->select('xin_payment_out_invoice.*,xin_payment_out_purpose.*');
        $this->db->from('xin_payment_out_invoice');
        $this->db->join('xin_payment_out_purpose', 'xin_payment_out_purpose.id = xin_payment_out_invoice.purposes');
        if ($_POST['payment_type']!="") {
            $this->db->where('xin_payment_out_invoice.Expense_Type', $_POST['payment_type']);
        }
        $this->db->where('xin_payment_out_invoice.date >=', $_POST['first_date']);
        $this->db->where('xin_payment_out_invoice.date <=', $_POST['second_date']);
        $data['data']=$this->db->get()->result();
        $data['first_date']=$_POST['first_date'];
        $data['second_date']=$_POST['second_date'];
        echo $this->load->view("admin/accounting/account_payment_out_report", $data, true);
    }
    public function client_payment_report (){
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            redirect('admin/');
        }

        $first_date  = isset($_POST['first_date'])  ? $_POST['first_date']  : date('Y-m-01');
        $second_date = isset($_POST['second_date']) ? $_POST['second_date'] : date('Y-m-t');

        $this->db->select('cscd.*, xin_clients.company_name, xin_clients.person_name_a,xin_clients.person_phn_a,
        xin_clients.person_email_a, xin_projects.assigned_to, csc.client_id, csc.project_name, csc.contact_end, csc.start_date as contract_start_date, csc.assign_persons as contract_assign_persons, csc.method,csc.service_type,csc.project_name,csc.service_type,csc.method,csc.amount');
        $this->db->from('client_service_charge_details as cscd');
        $this->db->join('client_service_charge as csc','csc.id = cscd.service_id');
        $this->db->join('xin_clients','xin_clients.client_id = csc.client_id');
        $this->db->join('xin_projects', 'xin_projects.title = csc.project_name', 'left');
        $this->db->where('cscd.next_pay_date >=', $first_date);
        $this->db->where('cscd.next_pay_date <=', $second_date);
        $this->db->order_by('cscd.next_pay_date', 'ASC');
        $raw_data = $this->db->get()->result();
        // dd($raw_data);

        $this->load->model('Xin_model');
        $grouped = [];
        foreach ($raw_data as $row) {
            $clientId = $row->client_id;
            if (!isset($grouped[$clientId])) {

                $assigned_names_str = 'N/A';
                $assigned_source = !empty($row->contract_assign_persons) ? $row->contract_assign_persons : $row->assigned_to;
                if (!empty($assigned_source)) {
                    $assigned_to_ids = explode(',', $assigned_source);
                    $assigned_names  = [];
                    foreach($assigned_to_ids as $uid){
                        $assigned_info = $this->Xin_model->read_user_info($uid);
                        if (!empty($assigned_info)) {
                           $assigned_names[] = $assigned_info[0]->first_name . ' ' . $assigned_info[0]->last_name;
                        }
                    }
                    if (!empty($assigned_names)) {
                        $assigned_names_str = implode(', ', $assigned_names);
                    }
                }

                $grouped[$clientId] = [
                    'client_name'    => $row->company_name,
                    'amount'    => $row->amount,
                    'project_name'    => $row->project_name,
                    'contact_person' => $row->person_name_a,
                    'start_date'     => $row->contract_start_date ?: $row->start_date,
                    'contact_end'    => $row->contact_end,
                    'assign_person'  => $assigned_names_str,
                    'person_phn_a'   => $row->person_phn_a,
                    'person_email_a' => $row->person_email_a,
                    'service_type' => $row->service_type,
                    'method' => $row->method,
                    'total_pay'      => 0,
                    'total_due'      => 0,
                    'pay_list'       => [],
                    'due_list'       => []
                ];
            }

            $grouped[$clientId]['total_pay'] += (float)$row->pay_amount;
            $grouped[$clientId]['total_due'] += (float)$row->due;

            if ((float)$row->pay_amount > 0) {
                $grouped[$clientId]['pay_list'][] = $row;
            }
            if ((float)$row->due > 0) {
                $grouped[$clientId]['due_list'][] = $row;
            }
        }

        $data['grouped_data'] = $grouped;
        $data['first_date']   = $first_date;
        $data['second_date']  = $second_date;
        // dd($data);
        $this->load->view("admin/accounting/account_client_payment_report", $data);
    }

    public function petty_cash(){
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            redirect('admin/');
        }

        $data['purposes'] = $this->db->get('xin_payment_out_purpose')->result();
        $data['title'] = "Petty Cash Book";
        $data['breadcrumbs'] =  "Petty Cash Book";
        $data['subview'] = $this->load->view("admin/accounting/petty_cash", $data, true);
        $this->load->view('admin/layout/layout_main', $data); //page load
    }

    public function get_data_petty_cash(){
        $date = $this->input->get('date');
        $petty = $this->db->where('date',$date)->get('petty_cash')->row();
        // dd($petty);
        if (!empty($petty)) {
            $in_data = $this->db->where('petty_id',$petty->id)->order_by('id', 'DESC')->get('petty_cash_in')->result();
            $this->db->select('po.*,pop.title as head');
            $this->db->from('petty_cash_out as po');
            $this->db->join('xin_payment_out_purpose pop', 'pop.id = po.head_id', 'left');
            $out_data = $this->db->where('po.petty_id',$petty->id)->order_by('po.id', 'DESC')->get()->result();

            $data['petty_cash_data'] = $petty;
            $data['petty_cash_in_data'] = $in_data;
            $data['petty_cash_out_data'] = $out_data;
            $data['status'] = 'success';
        }else{
            $petty = $this->db->get('petty_cash')->last_row();
            $data['petty_cash_data'] = $petty;
            $data['petty_cash_in_data'] = [];
            $data['petty_cash_out_data'] = [];
            $data['status'] = 'success';
        }
        echo json_encode($data);
    }

    public function petty_cash_in_add()
    {
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            echo 'Unauthorized User';
            exit;
        }
        $userid = $session['user_id'];
        $d = $this->input->post();
        if (!empty($d['in_id_hidden'])) {
            $this->petty_cash_in_edit($d['in_id_hidden']);
            exit();
        }

        if (empty($d['cash_received']) || empty($d['pay_method']) || empty($d['amount']) || empty($d['remarks'])) {
            echo 'Missing required fields.';
            exit();
        }

        if (empty($this->input->post('in_date'))) {
            $date = date('Y-m-d');
        } else {
            $date = date('Y-m-d', strtotime($this->input->post('in_date')));
        }

        // previous 2 days data
        $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
        if ($date < $previous_date) {
            echo 'Date is less than 2 days from today. Please select a valid date.';
            exit();
        }

        // check if date is greater than today
        if ($date > date('Y-m-d')) {
            echo 'Date is greater than today. Please select a valid date.';
            exit();
        }

        $received_to = $this->input->post('cash_received');
        $pay_method = $this->input->post('pay_method');
        $amount = $this->input->post('amount');
        $remarks = $this->input->post('remarks');

        $this->db->trans_begin();
        $petty_id = $this->apply_cash_in_effect($date,$pay_method,$amount,$userid);
        $cash_in = [
            'date'        => $date,
            'petty_id'    => $petty_id,
            'received_to' => $received_to,
            'pay_method'  => $pay_method,
            'amount'      => $amount,
            'remarks'     => $remarks,
            'created_at'   => date('Y-m-d H:i:s'),
            'created_by'  => $userid,
        ];
        $this->db->insert('petty_cash_in', $cash_in);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo 'Error while adding data.';
            exit();
        } else {
            $this->db->trans_commit();
            echo 'success';
        }
    }

    public function petty_cash_in_edit($id)
    {
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            echo 'Unauthorized User';
            exit;
        }
        $userid = $session['user_id'];

        // $id = $this->input->post('id');
        if (empty($id)) {
            echo 'ID is required.';
            exit();
        }

        $old = $this->db->where('id', $id)->get('petty_cash_in')->row();
        if (!$old) {
            echo 'Data not found.';
            exit();
        }

        $d = $this->input->post();
        if (empty($d['cash_received']) || empty($d['pay_method']) || empty($d['amount']) || empty($d['remarks'])) {
            echo 'Missing required fields.';
            exit();
        }

        $date = empty($d['date']) ? date('Y-m-d'): date('Y-m-d', strtotime($d['date']));
        $previous_date = date('Y-m-d', strtotime('-2 days'));
        if ($date < $previous_date) {
            echo 'Date is less than 2 days from today.';
            exit();
        }

        if ($date > date('Y-m-d')) {
            echo 'Date is greater than today.';
            exit();
        }

        $received_to = $d['cash_received'];
        $pay_method  = $d['pay_method'];
        $amount      = $d['amount'];
        $remarks     = $d['remarks'];

        $this->db->trans_begin();
        // Remove old effect
        $this->remove_cash_in_effect($old, $userid);
        // Apply new effect
        $petty_id = $this->apply_cash_in_effect($date,$pay_method,$amount,$userid);

        // Update cash in
        $update = [
            'date'         => $date,
            'petty_id'     => $petty_id,
            'received_to'  => $received_to,
            'pay_method'   => $pay_method,
            'amount'       => $amount,
            'remarks'      => $remarks,
            'updated_at'   => date('Y-m-d H:i:s'),
            'updated_by'   => $userid,
        ];
        $this->db->where('id', $id)->update('petty_cash_in', $update);

        // Activity Log
        $log = [
            'service_id'    => $id,
            'type'          => 'Petty Cash In Edit',
            'activity_json' => json_encode($old),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $userid,
        ];
        $this->db->insert('xin_activity_log', $log);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo 'Error while updating data.';
        } else {
            $this->db->trans_commit();
            echo 'success';
        }
    }

    public function petty_cash_in_delete()
    {
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            echo 'Unauthorized User';
            exit;
        }
        $userid = $session['user_id'];
        $id = $this->input->post('id');
        // dd($this->input->post());
        if (empty($id)) {
            echo 'ID is required.';
            exit;
        }

        $cash_in = $this->db->where('id', $id)->get('petty_cash_in')->row();
        if (!$cash_in) {
            echo 'Data not found.';
            exit;
        }

        if ($cash_in->date < date('Y-m-d', strtotime('-2 days'))) {
            echo 'Cash in cannot be deleted.';
            exit;
        }

        $this->db->trans_begin();
        $this->remove_cash_in_effect($cash_in,$userid);
        $data = array(
            'service_id' => $cash_in->id,
            'type' => 'Petty Cash In Delete',
            'activity_json' => json_encode($cash_in),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $userid
        );
        $this->db->insert('xin_activity_log', $data);
        $this->db->where('id', $id)->delete('petty_cash_in');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo 'Error while deleting data.';
        } else {
            $this->db->trans_commit();
            $msg = array(
                'status' => true,
                'message' => 'Deleted successfully.',
            );
            echo json_encode($msg);
            exit;
        }
    }

    private function apply_cash_in_effect($date, $pay_method, $amount, $userid)
    {
        $today_cash = $today_bank = $today_banking = 0;
        if ($pay_method == 'Cash') {
            $today_cash = $amount;
        } elseif ($pay_method == 'Bank') {
            $today_bank = $amount;
        } else {
            $today_banking = $amount;
        }

        // future balance recalculate
        if ($date != date('Y-m-d')) {
            $rows = $this->db->where('date >', $date)->order_by('date', 'ASC')->get('petty_cash')->result();
            foreach ($rows as $row) {
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'today_cash'=>$row->today_cash+$today_cash,
                    'today_bank'=>$row->today_bank+$today_bank,
                    'today_banking'=>$row->today_banking+$today_banking,
                    'today_cash_in'=>$row->today_cash_in+$amount,

                    'rest_cash'=>$row->rest_cash+$today_cash,
                    'rest_bank'=>$row->rest_bank+$today_bank,
                    'rest_banking'=>$row->rest_banking+$today_banking,
                    'rest_amount'=>$row->rest_amount+$amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        $petty = $this->db->where('date',$date)->get('petty_cash')->row();
        if($petty){
            $this->db->where('id',$petty->id)->update('petty_cash',[
                'today_cash'=>$petty->today_cash+$today_cash,
                'today_bank'=>$petty->today_bank+$today_bank,
                'today_banking'=>$petty->today_banking+$today_banking,
                'today_cash_in'=>$petty->today_cash_in+$amount,

                'rest_cash'=>$petty->rest_cash+$today_cash,
                'rest_bank'=>$petty->rest_bank+$today_bank,
                'rest_banking'=>$petty->rest_banking+$today_banking,
                'rest_amount'=>$petty->rest_amount+$amount,

                'updated_at'=>date('Y-m-d H:i:s'),
                'updated_by'=>$userid
            ]);
            return $petty->id;
        }

        $prev = $this->db->where('date <',$date)->order_by('date','DESC')->limit(1)->get('petty_cash')->row();
        $cash_prev=$bank_prev=$banking_prev=$balance=0;
        if($prev){
            $cash_prev=$prev->rest_cash;
            $bank_prev=$prev->rest_bank;
            $banking_prev=$prev->rest_banking;
            $balance=$prev->rest_amount;
        }

        $this->db->insert('petty_cash',[
            'cash_prev'=>$cash_prev,
            'bank_prev'=>$bank_prev,
            'banking_prev'=>$banking_prev,
            'previous_balance'=>$balance,

            'today_cash'=>$today_cash,
            'today_bank'=>$today_bank,
            'today_banking'=>$today_banking,
            'today_cash_in'=>$amount,

            'rest_cash'=>$cash_prev+$today_cash,
            'rest_bank'=>$bank_prev+$today_bank,
            'rest_banking'=>$banking_prev+$today_banking,
            'rest_amount'=>$balance+$amount,

            'date'=>$date,
            'updated_at'=>date('Y-m-d H:i:s'),
            'updated_by'=>$userid
        ]);
        return $this->db->insert_id();
    }

    private function remove_cash_in_effect($cash_in,$userid)
    {
        $today_cash=$today_bank=$today_banking=0;
        if($cash_in->pay_method=='Cash'){
            $today_cash=$cash_in->amount;
        }elseif($cash_in->pay_method=='Bank'){
            $today_bank=$cash_in->amount;
        }else{
            $today_banking=$cash_in->amount;
        }

        if($cash_in->date!=date('Y-m-d')){
            $rows=$this->db->where('date >',$cash_in->date)->order_by('date','ASC')->get('petty_cash')->result();
            foreach($rows as $row){
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'today_cash'=>$row->today_cash-$today_cash,
                    'today_bank'=>$row->today_bank-$today_bank,
                    'today_banking'=>$row->today_banking-$today_banking,
                    'today_cash_in'=>$row->today_cash_in-$cash_in->amount,

                    'rest_cash'=>$row->rest_cash-$today_cash,
                    'rest_bank'=>$row->rest_bank-$today_bank,
                    'rest_banking'=>$row->rest_banking-$today_banking,
                    'rest_amount'=>$row->rest_amount-$cash_in->amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        $petty=$this->db->where('id',$cash_in->petty_id)->get('petty_cash')->row();
        $this->db->where('id',$petty->id)->update('petty_cash',[
            'today_cash'=>$petty->today_cash-$today_cash,
            'today_bank'=>$petty->today_bank-$today_bank,
            'today_banking'=>$petty->today_banking-$today_banking,
            'today_cash_in'=>$petty->today_cash_in-$cash_in->amount,

            'rest_cash'=>$petty->rest_cash-$today_cash,
            'rest_bank'=>$petty->rest_bank-$today_bank,
            'rest_banking'=>$petty->rest_banking-$today_banking,
            'rest_amount'=>$petty->rest_amount-$cash_in->amount,

            'updated_at'=>date('Y-m-d H:i:s'),
            'updated_by'=>$userid
        ]);
    }

    public function petty_cash_out_add()
    {
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            echo 'Unauthorized User';
            exit;
        }
        $userid = $session['user_id'];

        if (!empty($this->input->post('out_id_hidden'))) {
            $this->petty_cash_out_edit($this->input->post('out_id_hidden'));
            exit;
        }

        $date = $this->input->post('out_date') ? date('Y-m-d', strtotime($this->input->post('out_date'))) : date('Y-m-d');

        // previous 2 days data
        $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
        if ($date < $previous_date) {
            echo 'Date is less than 2 days from today. Please select a valid date.';
            exit;
        }
        // check if date is greater than today
        if ($date > date('Y-m-d')) {
            echo 'Date is greater than today. Please select a valid date.';
            exit;
        }

        $head_id = $this->input->post('head_id');
        $pay_method = $this->input->post('pay_method');
        $amount = $this->input->post('cash_out_amount');
        $details = $this->input->post('cash_out_details');
        $remarks = $this->input->post('cash_out_remarks');

        if (empty($head_id) || empty($pay_method) || empty($amount) || empty($details) || empty($remarks)) {
            echo 'Missing required fields.';
            exit;
        }

        $this->db->trans_begin();
        $petty_id = $this->apply_cash_out_effect($date,$pay_method,$amount,$userid);
        $this->db->insert('petty_cash_out',[
            'date'=>$date,
            'petty_id'=>$petty_id,
            'head_id'=>$head_id,
            'pay_method'=>$pay_method,
            'amount'=>$amount,
            'details'=>$details,
            'remarks'=>$remarks,
            'created_at'=>date('Y-m-d H:i:s'),
            'created_by'=>$userid
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo 'Sorry, something went wrong. Please try again.';
        } else {
            $this->db->trans_commit();
            echo 'success';
        }
    }

    public function petty_cash_out_edit($id)
    {
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            echo 'Unauthorized User';
            exit;
        }
        $userid = $session['user_id'];
        $head_id = $this->input->post('head_id');
        $pay_method = $this->input->post('pay_method');
        $amount = $this->input->post('cash_out_amount');
        $details = $this->input->post('cash_out_details');
        $remarks = $this->input->post('cash_out_remarks');

        if (empty($id) || empty($head_id) || empty($pay_method) || empty($amount) || empty($details) || empty($remarks)) {
            echo 'Missing required fields.';
            exit;
        }

        $date = empty($this->input->post('date')) ? date('Y-m-d') : date('Y-m-d', strtotime($this->input->post('date')));
        if ($date < date('Y-m-d', strtotime('-2 days'))) {
            echo 'Date is less than 2 days from today. Please select a valid date.';
            exit;
        }

        if ($date > date('Y-m-d')) {
            echo 'Date is greater than today. Please select a valid date.';
            exit;
        }

        $old = $this->db->where('id', $id)->get('petty_cash_out')->row();
        if (!$old) {
            echo 'Data not found.';
            exit;
        }

        $this->db->trans_begin();
        // Remove previous effect
        $this->remove_cash_out_effect($old, $userid);
        // Apply new effect
        $petty_id = $this->apply_cash_out_effect($date,$pay_method,$amount,$userid);

        // Update record
        $this->db->where('id', $id)->update('petty_cash_out', [
            'date'       => $date,
            'petty_id'   => $petty_id,
            'head_id'    => $head_id,
            'pay_method' => $pay_method,
            'amount'     => $amount,
            'details'    => $details,
            'remarks'    => $remarks,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $userid,
        ]);

        // Activity Log
        $this->db->insert('xin_activity_log', [
            'service_id'    => $id,
            'type'          => 'Petty Cash Out Edit',
            'activity_json' => json_encode($old),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $userid,
        ]);

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo 'Sorry, something went wrong. Please try again.';
        } else {
            $this->db->trans_commit();
            echo 'success';
        }
    }

    public function petty_cash_out_delete()
    {
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            echo 'Unauthorized User';
            exit;
        }
        $userid = $session['user_id'];
        $id = $this->input->post('id');
        if (empty($id)) {
            echo 'ID is required.';
            exit;
        }

        $cash_out = $this->db->where('id', $id)->get('petty_cash_out')->row();
        if (!$cash_out) {
            echo 'Data not found.';
            exit;
        }

        if ($cash_out->date < date('Y-m-d', strtotime('-2 days'))) {
            echo 'Date is less than 2 days from today. Cannot delete.';
            exit;
        }

        $this->db->trans_begin();
        $this->remove_cash_out_effect($cash_out,$userid);

        // activity log
        $this->db->insert('xin_activity_log',[
            'service_id'=>$cash_out->id,
            'type'=>'Petty Cash Out Delete',
            'activity_json'=>json_encode($cash_out),
            'created_at'=>date('Y-m-d H:i:s'),
            'created_by'=>$userid
        ]);

        $this->db->where('id', $cash_out->id)->delete('petty_cash_out');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo 'Sorry, something went wrong. Please try again.';
        } else {
            $this->db->trans_commit();
            $msg = array(
                'status' => true,
                'message' => 'Deleted successfully.',
            );
            echo json_encode($msg);
            exit;
        }
    }

    private function apply_cash_out_effect($date, $pay_method, $amount, $userid)
    {
        $cash = $bank = $banking = 0;
        if ($pay_method == 'Cash') $cash = $amount;
        elseif ($pay_method == 'Bank') $bank = $amount;
        else $banking = $amount;

        // future update
        if ($date != date('Y-m-d')) {
            $rows = $this->db->where('date >',$date)->order_by('date','ASC')->get('petty_cash')->result();
            foreach($rows as $row){
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'ex_cash'        => $row->ex_cash + $cash,
                    'ex_bank'        => $row->ex_bank + $bank,
                    'ex_banking'     => $row->ex_banking + $banking,
                    'today_expenses' => $row->today_expenses + $amount,

                    'rest_cash'      => $row->rest_cash - $cash,
                    'rest_bank'      => $row->rest_bank - $bank,
                    'rest_banking'   => $row->rest_banking - $banking,
                    'rest_amount'    => $row->rest_amount - $amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        $petty = $this->db->where('date',$date)->get('petty_cash')->row();
        if($petty){
            $this->db->where('id',$petty->id)->update('petty_cash',[
                'ex_cash'=>$petty->ex_cash+$cash,
                'ex_bank'=>$petty->ex_bank+$bank,
                'ex_banking'=>$petty->ex_banking+$banking,
                'today_expenses'=>$petty->today_expenses+$amount,

                'rest_cash'=>$petty->rest_cash-$cash,
                'rest_bank'=>$petty->rest_bank-$bank,
                'rest_banking'=>$petty->rest_banking-$banking,
                'rest_amount'=>$petty->rest_amount-$amount,

                'updated_at'=>date('Y-m-d H:i:s'),
                'updated_by'=>$userid
            ]);
            return $petty->id;
        }

        // new date create
        $prev = $this->db->where('date <',$date)->order_by('date','DESC')->limit(1)->get('petty_cash')->row();
        $cash_prev=$bank_prev=$banking_prev=$balance=0;
        if($prev){
            $cash_prev=$prev->rest_cash;
            $bank_prev=$prev->rest_bank;
            $banking_prev=$prev->rest_banking;
            $balance=$prev->rest_amount;
        }

        $this->db->insert('petty_cash',[
            'cash_prev'=>$cash_prev,
            'bank_prev'=>$bank_prev,
            'banking_prev'=>$banking_prev,
            'previous_balance'=>$balance,

            'ex_cash'=>$cash,
            'ex_bank'=>$bank,
            'ex_banking'=>$banking,
            'today_expenses'=>$amount,

            'rest_cash'=>$cash_prev-$cash,
            'rest_bank'=>$bank_prev-$bank,
            'rest_banking'=>$banking_prev-$banking,
            'rest_amount'=>$balance-$amount,

            'date'=>$date,
            'updated_at'=>date('Y-m-d H:i:s'),
            'updated_by'=>$userid
        ]);
        return $this->db->insert_id();
    }

    private function remove_cash_out_effect($cash_out, $userid)
    {
        $cash = $bank = $banking = 0;
        if ($cash_out->pay_method == 'Cash') {
            $cash = $cash_out->amount;
        } elseif ($cash_out->pay_method == 'Bank') {
            $bank = $cash_out->amount;
        } else {
            $bank = $cash_out->amount;
        }

        // Future balance reverse
        if ($cash_out->date != date('Y-m-d')) {
            $rows = $this->db->where('date >', $cash_out->date)->order_by('date','ASC')->get('petty_cash')->result();
            foreach($rows as $row){
                $this->db->where('id',$row->id)->update('petty_cash',[
                    'ex_cash'=>$row->ex_cash-$cash,
                    'ex_bank'=>$row->ex_bank-$bank,
                    'ex_banking'=>$row->ex_banking-$banking,
                    'today_expenses'=>$row->today_expenses-$cash_out->amount,

                    'rest_cash'=>$row->rest_cash+$cash,
                    'rest_bank'=>$row->rest_bank+$bank,
                    'rest_banking'=>$row->rest_banking+$banking,
                    'rest_amount'=>$row->rest_amount+$cash_out->amount,

                    'updated_at'=>date('Y-m-d H:i:s'),
                    'updated_by'=>$userid
                ]);
            }
        }

        // Current day reverse
        $petty = $this->db->where('id',$cash_out->petty_id)->get('petty_cash')->row();
        if($petty){
            $this->db->where('id',$petty->id)->update('petty_cash',[
                'ex_cash'=>$petty->ex_cash-$cash,
                'ex_bank'=>$petty->ex_bank-$bank,
                'ex_banking'=>$petty->ex_banking-$banking,
                'today_expenses'=>$petty->today_expenses-$cash_out->amount,

                'rest_cash'=>$petty->rest_cash+$cash,
                'rest_bank'=>$petty->rest_bank+$bank,
                'rest_banking'=>$petty->rest_banking+$banking,
                'rest_amount'=>$petty->rest_amount+$cash_out->amount,

                'updated_at'=>date('Y-m-d H:i:s'),
                'updated_by'=>$userid
            ]);
        }
    }






    // old code
    public function petty_cash_in_cc(){
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            redirect('admin/');
        }
        $user_id = $session['user_id'];

        $date = $this->input->post('in_date') ? date('Y-m-d', strtotime($this->input->post('in_date'))) : date('Y-m-d');
        // previous 2 days data
        $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
        if ($date < $previous_date) {
            echo 'Date is less than 2 days from today. Please select a valid date.';
            exit;
        }

        // check if date is greater than today
        if ($date > date('Y-m-d')) {
            echo 'Date is greater than today. Please select a valid date.';
            exit;
        }

        $received_to = $this->input->post('cash_received_from');
        $pay_method = $this->input->post('pay_method');
        $received_amount = $this->input->post('received_amount');
        $cash_in_remarks = $this->input->post('cash_in_remarks');

        if (empty($received_to) || empty($pay_method) || empty($received_amount) || empty($cash_in_remarks)) {
            echo 'Missing required fields.';
            exit;
        }

        $today_cash = $today_bank = $today_banking = 0;
        if ($pay_method == 'Cash') {
            $today_cash = $received_amount;
        } elseif ($pay_method == 'Bank') {
            $today_bank = $received_amount;
        } else {
            $today_banking = $received_amount;
        }

        $this->db->trans_begin();
        if($date != date('Y-m-d')){
            $prev_results = $this->db->where('date >', $date)->order_by('date', 'ASC')->get('petty_cash')->result();
            if($prev_results){
                foreach($prev_results as $prev_result){
                    $prev_petty_id = $prev_result->id;
                    $prr = array(
                        'today_cash' => $prev_result->today_cash + $today_cash,
                        'today_bank' => $prev_result->today_bank + $today_bank,
                        'today_banking' => $prev_result->today_banking + $today_banking,
                        'today_cash_in' => $prev_result->today_cash_in + $amount,
                        'rest_cash' => $prev_result->rest_cash + $today_cash,
                        'rest_bank' => $prev_result->rest_bank + $today_bank,
                        'rest_banking' => $prev_result->rest_banking + $today_banking,
                        'rest_amount' => $prev_result->rest_amount + $amount,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => $userid,
                    );
                    $this->db->where('id', $prev_petty_id)->update('petty_cash', $prr);
                }
            }
        }

        // Snapshot of (*_prev) opening balance for display/report only.
        // Running balance calculation always uses rest_* fields.
        $petty_cash_data = $this->db->where('date',$date)->get('petty_cash')->row();
        // dd($today_banking);
        if($petty_cash_data){
            $petty_id = $petty_cash_data->id;
            $arr = array(
                'today_cash' => $today_cash + $petty_cash_data->today_cash,
                'today_bank' => $today_bank + $petty_cash_data->today_bank,
                'today_banking' => $today_banking + $petty_cash_data->today_banking,
                'today_cash_in' => $received_amount + $petty_cash_data->today_cash_in,
                'rest_cash' => $today_cash + $petty_cash_data->rest_cash,
                'rest_bank' => $today_bank + $petty_cash_data->rest_bank,
                'rest_banking' => $today_banking + $petty_cash_data->rest_banking,
                'rest_amount' => $received_amount + $petty_cash_data->rest_amount,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $user_id,
            );
            $this->db->where('date', $date);
            $this->db->update('petty_cash', $arr);
        }else{
            $petty_cash = $this->db->where('date <', $date)->order_by('date', 'DESC')->limit(1)->get('petty_cash')->row();
            $cash_prev = $bank_prev = $banking_prev = $rest_amount = 0;
            if (!empty($petty_cash)) {
                $cash_prev = $petty_cash->rest_cash;
                $bank_prev = $petty_cash->rest_bank;
                $banking_prev = $petty_cash->rest_banking;
                $rest_amount = $petty_cash->rest_amount;
            }
            $arr = array(
                'cash_prev' => $cash_prev,
                'bank_prev' => $bank_prev,
                'banking_prev' => $banking_prev,
                'previous_balance' => $rest_amount,
                'today_cash' => $today_cash,
                'today_bank' => $today_bank,
                'today_banking' => $today_banking,
                'today_cash_in' => $received_amount,
                'rest_cash' => $cash_prev + $today_cash,
                'rest_bank' => $bank_prev + $today_bank,
                'rest_banking' => $banking_prev + $today_banking,
                'rest_amount' => $rest_amount + $received_amount,
                'date' => $date,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $user_id,
            );
            $this->db->insert('petty_cash', $arr);
            $petty_id = $this->db->insert_id();
        }

        if ($petty_id) {
            $this->db->insert('petty_cash_in', [
                'date' => $date,
                'petty_id' => $petty_id,
                'received_to' => $received_to,
                'pay_method' => $pay_method,
                'amount' => $received_amount,
                'remarks' => $cash_in_remarks
            ]);
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                echo 'error';
            } else {
                $this->db->trans_commit();
                echo 'success';
            }
        }else{
            echo 'error';
        }
    }

    public function petty_cash_in_delete_cc()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo 'Unauthorized User';
            return;
        }
        $userid = $session['user_id'];
        $id = $this->input->post('id');
        if (empty($id)) {
            $arr = array('status' => false, 'message' => 'ID is required');
            $this->output($arr);
        }

        $cash_in = $this->db->where('id', $id)->get('petty_cash_in')->row();
        if (!$cash_in) {
            $arr = array('status' => false, 'message' => 'Cash in not found');
            $this->output($arr);
        }

        if ($cash_in->date < date('Y-m-d', strtotime('-2 days'))) {
            $arr = array('status' => false, 'message' => 'Cash in cannot be deleted');
            $this->output($arr);
        }

        $this->db->trans_begin();
        $petty_cash = $this->db->where('id', $cash_in->petty_id)->get('petty_cash')->row();
        if (!$petty_cash) {
            $this->db->trans_rollback();
            $arr = array('status' => false, 'message' => 'Petty cash not found');
            $this->output($arr);
        }

        if ($cash_in->date != date('Y-m-d')) {
            $next_results = $this->db->where('date >', $cash_in->date)->order_by('date', 'ASC')->get('petty_cash')->result();
            foreach ($next_results as $row) {
                $arr = [
                    'today_cash'    => $row->today_cash - ($cash_in->pay_method == 'Cash' ? $cash_in->amount : 0),
                    'today_bank'    => $row->today_bank - ($cash_in->pay_method == 'Bank' ? $cash_in->amount : 0),
                    'today_banking' => $row->today_banking - ($cash_in->pay_method == 'Banking' ? $cash_in->amount : 0),
                    'today_cash_in' => $row->today_cash_in - $cash_in->amount,
                    'rest_cash'     => $row->rest_cash - ($cash_in->pay_method == 'Cash' ? $cash_in->amount : 0),
                    'rest_bank'     => $row->rest_bank - ($cash_in->pay_method == 'Bank' ? $cash_in->amount : 0),
                    'rest_banking'  => $row->rest_banking - ($cash_in->pay_method == 'Banking' ? $cash_in->amount : 0),
                    'rest_amount'   => $row->rest_amount - $cash_in->amount,
                    'updated_at'    => date('Y-m-d H:i:s'),
                    'updated_by'    => $userid,
                ];
                $this->db->where('id', $row->id)->update('petty_cash', $arr);
            }
        }

        $today_cash = $petty_cash->today_cash;
        $today_bank = $petty_cash->today_bank;
        $today_banking = $petty_cash->today_banking;
        $rest_cash = $petty_cash->rest_cash;
        $rest_bank = $petty_cash->rest_bank;
        $rest_banking = $petty_cash->rest_banking;

        if ($cash_in->pay_method == 'Cash') {
            $today_cash -= $cash_in->amount;
            $rest_cash -= $cash_in->amount;
        } elseif ($cash_in->pay_method == 'Bank') {
            $today_bank -= $cash_in->amount;
            $rest_bank -= $cash_in->amount;
        } else {
            $today_banking -= $cash_in->amount;
            $rest_banking -= $cash_in->amount;
        }

        $update = [
            'today_cash'     => $today_cash,
            'today_bank'     => $today_bank,
            'today_banking'  => $today_banking,
            'today_cash_in'  => $petty_cash->today_cash_in - $cash_in->amount,
            'rest_cash'      => $rest_cash,
            'rest_bank'      => $rest_bank,
            'rest_banking'   => $rest_banking,
            'rest_amount'    => $petty_cash->rest_amount - $cash_in->amount,
            'updated_at'     => date('Y-m-d H:i:s'),
            'updated_by'     => $userid,
        ];
        $this->db->where('id', $cash_in->petty_id)->update('petty_cash', $update);

        $data = array(
            'service_id' => $cash_in->id,
            'type' => 'Petty Cash In',
            'activity_json' => json_encode($cash_in),
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => $userid
        );
        $this->db->insert('xin_activity_log', $data);

        $this->db->where('id', $id)->delete('petty_cash_in');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $arr = array('status' => false, 'message' => 'Cash in not deleted');
            $this->output($arr);
        } else {
            $this->db->trans_commit();
            $arr = array('status' => true, 'message' => 'Cash in deleted successfully');
            $this->output($arr);
        }
    }

    public function petty_cash_out_cc(){
        $session = $this->session->userdata('username');
        if (empty($session) && $session['role_id']==3) {
            redirect('admin/');
        }
        $user_id = $session['user_id'];
        $date = $this->input->post('out_date') ? date('Y-m-d', strtotime($this->input->post('out_date'))) : date('Y-m-d');

        // previous 2 days data
        $previous_date = date('Y-m-d', strtotime(date('Y-m-d') . ' - 2 days'));
        if ($date < $previous_date) {
            echo 'Date is less than 2 days from today. Please select a valid date.';
            exit;
        }
        // check if date is greater than today
        if ($date > date('Y-m-d')) {
            echo 'Date is greater than today. Please select a valid date.';
            exit;
        }

        $head_id = $this->input->post('head_id');
        $pay_method = $this->input->post('pay_method');
        $cash_out_amount = $this->input->post('cash_out_amount');
        $cash_out_details = $this->input->post('cash_out_details');
        $cash_out_remarks = $this->input->post('cash_out_remarks');

        if (empty($head_id) || empty($pay_method) || empty($cash_out_amount) || empty($cash_out_details) || empty($cash_out_remarks)) {
            echo 'Missing required fields.';
            exit;
        }

        $today_cash = $today_bank = $today_banking = 0;
        if ($pay_method == 'Cash') {
            $today_cash = $cash_out_amount;
        } elseif ($pay_method == 'Bank') {
            $today_bank = $cash_out_amount;
        } else {
            $today_banking = $cash_out_amount;
        }

        $this->db->trans_begin();
        if ($date != date('Y-m-d')) {
            $prev_results = $this->db->where('date >', $date)->order_by('date', 'ASC')->get('petty_cash')->result();
            if ($prev_results) {
                foreach ($prev_results as $prev_result) {
                    $prev_petty_id = $prev_result->id;
                    $arr = array(
                        'ex_cash' => $prev_result->ex_cash + $today_cash,
                        'ex_bank' => $prev_result->ex_bank + $today_bank,
                        'ex_banking' => $prev_result->ex_banking + $today_banking,
                        'today_expenses' => $prev_result->today_expenses + $cash_out_amount,
                        'rest_cash' => $prev_result->rest_cash - $today_cash,
                        'rest_bank' => $prev_result->rest_bank - $today_bank,
                        'rest_banking' => $prev_result->rest_banking - $today_banking,
                        'rest_amount' => $prev_result->rest_amount - $cash_out_amount,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'updated_by' => $user_id,
                    );
                    $this->db->where('id', $prev_petty_id)->update('petty_cash', $arr);
                }
            }
        }

        // Snapshot of (*_prev) opening balance for display/report only.
        // Running balance calculation always uses rest_* fields.
        $petty_cash_data=$this->db->where('date',$date)->get('petty_cash')->row();
        if($petty_cash_data){
            $petty_id = $petty_cash_data->id;
            $today_expenses = $petty_cash_data->today_expenses + $cash_out_amount;
            $rest_amount = $petty_cash_data->rest_amount - $cash_out_amount;
            $arr = array(
                'ex_cash' => $petty_cash_data->ex_cash + $today_cash,
                'ex_bank' => $petty_cash_data->ex_bank + $today_bank,
                'ex_banking' => $petty_cash_data->ex_banking + $today_banking,
                'today_expenses' => $today_expenses,
                'rest_cash' => $petty_cash_data->rest_cash - $today_cash,
                'rest_bank' => $petty_cash_data->rest_bank - $today_bank,
                'rest_banking' => $petty_cash_data->rest_banking - $today_banking,
                'rest_amount' => $rest_amount,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $user_id,
            );
            $this->db->where('id', $petty_id);
            $this->db->update('petty_cash', $arr);
        }else{
            $petty_last_data = $this->db->get('petty_cash')->last_row();
            $rest_cash = $rest_bank = $rest_banking = $rest_amount = 0;
            if (!empty($petty_last_data)) {
                $rest_cash = $petty_last_data->rest_cash - $today_cash;
                $rest_bank = $petty_last_data->rest_bank - $today_bank;
                $rest_banking = $petty_last_data->rest_banking - $today_banking;
                $rest_amount = $petty_last_data->rest_amount - $cash_out_amount;
            }
            $arr = array(
                'cash_prev' => $petty_last_data->rest_cash,
                'bank_prev' => $petty_last_data->rest_bank,
                'banking_prev' => $petty_last_data->rest_banking,
                'previous_balance' => $petty_last_data->rest_amount,
                'ex_cash' => $today_cash,
                'ex_bank' => $today_bank,
                'ex_banking' => $today_banking,
                'today_expenses' => $cash_out_amount,
                'rest_cash' => $rest_cash,
                'rest_bank' => $rest_bank,
                'rest_banking' => $rest_banking,
                'rest_amount' => $rest_amount,
                'date' => $date,
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $user_id,
            );
            $this->db->insert('petty_cash', $arr);
            $petty_id = $this->db->insert_id();
        }

        if ($petty_id) {
            $this->db->insert('petty_cash_out', [
                'date' => $date,
                'petty_id' => $petty_id,
                'head_id' => $head_id,
                'pay_method' => $pay_method,
                'amount' => $cash_out_amount,
                'details' => $cash_out_details,
                'remarks' => $cash_out_remarks,
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => $user_id
            ]);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                echo 'error';
            } else {
                $this->db->trans_commit();
                echo 'success';
            }
        }else{
            echo 'error';
        }
    }

    public function petty_cash_out_delete_cc()
    {
        $session = $this->session->userdata('username');
        if (empty($session)) {
            echo 'Unauthorized User';
            return;
        }
        $userid = $session['user_id'];
        $id = $this->input->post('id');
        if (empty($id)) {
            $arr = array('status' => false, 'message' => 'Data not found');
            $this->output($arr);
        }

        $cash_out = $this->db->where('id', $id)->get('petty_cash_out')->row();
        if (empty($cash_out)) {
            $arr = array('status' => false, 'message' => 'Data not found');
            $this->output($arr);
        }

        if ($cash_out->date < date('Y-m-d', strtotime('-2 days'))) {
            $arr = array('status' => false, 'message' => 'Data cannot be deleted');
            $this->output($arr);
        }

        $today_cash = $today_bank = $today_banking = 0;
        if ($cash_out->pay_method == 'Cash') {
            $today_cash = $cash_out->amount;
        } elseif ($cash_out->pay_method == 'Bank') {
            $today_bank = $cash_out->amount;
        } else {
            $today_banking = $cash_out->amount;
        }

        $this->db->trans_begin();
        $petty_cash = $this->db->where('id', $cash_out->petty_id)->get('petty_cash')->row();
        if (empty($petty_cash)) {
            $this->db->trans_rollback();
            $arr = array('status' => false, 'message' => 'Data not found');
            $this->output($arr);
        }

        if ($cash_out->date != date('Y-m-d')) {
            $next_results = $this->db->where('date >', $cash_out->date)->order_by('date', 'ASC')->get('petty_cash')->result();
            foreach ($next_results as $row) {
                $arr = [
                    'ex_cash'        => $row->ex_cash - ($cash_out->pay_method == 'Cash' ? $cash_out->amount : 0),
                    'ex_bank'        => $row->ex_bank - ($cash_out->pay_method == 'Bank' ? $cash_out->amount : 0),
                    'ex_banking'     => $row->ex_banking - ($cash_out->pay_method == 'Banking' ? $cash_out->amount : 0),
                    'today_expenses' => $row->today_expenses - $cash_out->amount,
                    'rest_cash'      => $row->rest_cash + ($cash_out->pay_method == 'Cash' ? $cash_out->amount : 0),
                    'rest_bank'      => $row->rest_bank + ($cash_out->pay_method == 'Bank' ? $cash_out->amount : 0),
                    'rest_banking'   => $row->rest_banking + ($cash_out->pay_method == 'Banking' ? $cash_out->amount : 0),
                    'rest_amount'    => $row->rest_amount + $cash_out->amount,
                    'updated_at'     => date('Y-m-d H:i:s'),
                    'updated_by'     => $userid,
                ];
                $this->db->where('id', $row->id)->update('petty_cash', $arr);
            }
        }

        $arr = [
            'ex_cash'        => $petty_cash->ex_cash - $today_cash,
            'ex_bank'        => $petty_cash->ex_bank - $today_bank,
            'ex_banking'     => $petty_cash->ex_banking - $today_banking,
            'today_expenses' => $petty_cash->today_expenses - $cash_out->amount,
            'rest_cash'      => $petty_cash->rest_cash + $today_cash,
            'rest_bank'      => $petty_cash->rest_bank + $today_bank,
            'rest_banking'   => $petty_cash->rest_banking + $today_banking,
            'rest_amount'    => $petty_cash->rest_amount + $cash_out->amount,
            'updated_at'     => date('Y-m-d H:i:s'),
            'updated_by'     => $userid,
        ];
        $this->db->where('id', $petty_cash->id)->update('petty_cash', $arr);

        $data = array(
            'service_id'    => $cash_out->id,
            'type'          => 'Petty Cash Out',
            'activity_json' => json_encode($cash_out),
            'created_at'    => date('Y-m-d H:i:s'),
            'created_by'    => $userid
        );
        $this->db->insert('xin_activity_log', $data);

        $this->db->where('id', $cash_out->id)->delete('petty_cash_out');
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $arr = array('status' => false, 'message' => 'Data not deleted');
            $this->output($arr);
        } else {
            $this->db->trans_commit();
            $arr = array('status' => true, 'message' => 'Data deleted successfully');
            $this->output($arr);
        }
    }

}
