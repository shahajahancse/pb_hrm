<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Snack_curd extends MY_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->model("Xin_model");
		$this->load->model("Snack_curd_model");
		$this->load->model("Attendance_model");
		$this->load->library('session');
		$this->load->helper(array('form', 'url', 'string'));
		$this->load->library('Pdf');
	}

	/* Helper function for JSON response output */
	public function output($Return = array()) {
		header("Access-Control-Allow-Origin: *");
		header("Content-Type: application/json; charset=UTF-8");
		exit(json_encode($Return));
	}

	/* Permission check helper */
	private function check_permission($resource_id = '12101') {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_resources_ids = $this->Xin_model->user_role_resource();

		// Super admin (user_role_id == 1) has full access
		if ($user_info[0]->user_role_id == 1 || in_array($resource_id, $role_resources_ids)) {
			return $user_info;
		} else {
			redirect('admin/dashboard');
		}
	}

	/* Default index method */
	public function index() {
		redirect('admin/snack_curd/dashboard');
	}

	/* 1. Dashboard View */
	public function dashboard() {
		$user_info = $this->check_permission('12101');

		$data['title']              = 'Snack Dashboard | ' . $this->Xin_model->site_title();
		$data['breadcrumbs']        = 'Snack Dashboard';
		$data['path_url']           = 'snack_curd_dashboard';
		$data['role_resources_ids'] = $this->Xin_model->user_role_resource();
		$data['user_role_id']       = $user_info[0]->user_role_id;

		// Real DB counts & charts
		$data['counts']            = $this->Snack_curd_model->get_dashboard_counts();
		$data['chart_daily']       = $this->Snack_curd_model->get_chart_daily_quantity(15);
		$data['chart_category']    = $this->Snack_curd_model->get_chart_category_distribution();
		$data['chart_unit']        = $this->Snack_curd_model->get_chart_unit_wise();
		$data['recent_items']      = $this->Snack_curd_model->get_items(array(), 10, 0);
		$data['active_items_list'] = $this->Snack_curd_model->get_active_items_list();

		$data['subview'] = $this->load->view("admin/snack_curd/dashboard", $data, TRUE);
		$this->load->view('admin/layout/layout_main', $data);
	}

	/* 2. Items Listing View */
	public function items() {
		$user_info = $this->check_permission('12106');

		$data['title']              = 'Snack Items | ' . $this->Xin_model->site_title();
		$data['breadcrumbs']        = 'Snack Items';
		$data['path_url']           = 'snack_curd_items';
		$data['role_resources_ids'] = $this->Xin_model->user_role_resource();
		$data['user_role_id']       = $user_info[0]->user_role_id;

		// Get filters from GET query
		$filters = array(
			'search'    => $this->input->get('search', TRUE),
			'name'      => $this->input->get('name', TRUE),
			'category'  => $this->input->get('category', TRUE),
			'unit'      => $this->input->get('unit', TRUE),
			'status'    => $this->input->get('status', TRUE),
			'date_from' => $this->input->get('date_from', TRUE),
			'date_to'   => $this->input->get('date_to', TRUE)
		);

		$data['filters']      = $filters;
		$data['items']        = $this->Snack_curd_model->get_items($filters);
		$data['units']        = $this->Snack_curd_model->get_unique_units();
		$data['user_role_id'] = $user_info[0]->user_role_id;

		$data['subview'] = $this->load->view("admin/snack_curd/item_list", $data, TRUE);
		$this->load->view('admin/layout/layout_main', $data);
	}

	/* 3. Add Item Form View */
	public function add_item() {
		$user_info = $this->check_permission('12102');

		$data['title']       = 'Add Snack Item | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Add Item';
		$data['path_url']    = 'snack_curd_add';
		$data['units']        = array('Piece', 'Packet', 'Kg', 'Gram', 'Liter', 'Box', 'Cup');

		$data['subview'] = $this->load->view("admin/snack_curd/add_item", $data, TRUE);
		$this->load->view('admin/layout/layout_main', $data);
	}

	/* 4. Save Item Action (POST Insert) */
	public function save_item() {
		$user_info = $this->check_permission('12102');
		$session   = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$this->form_validation->set_rules('name', 'Item Name', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('amount', 'Total Pieces', 'trim|required|numeric|greater_than[0]');
		$this->form_validation->set_rules('date', 'Date', 'trim|required');

		if ($this->form_validation->run() == FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('admin/snack_curd/add_item');
		} else {
			$picture = '';
			if (!empty($_FILES['picture']['name'])) {
				$config['upload_path']   = './uploads/snack_curd/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';
				$config['max_size']      = 5120; // 5MB limit
				$config['encrypt_name']  = TRUE;

				if (!file_exists($config['upload_path'])) {
					mkdir($config['upload_path'], 0777, true);
				}

				$this->load->library('upload', $config);
				if ($this->upload->do_upload('picture')) {
					$upload_data = $this->upload->data();
					$picture     = $upload_data['file_name'];
				} else {
					$this->session->set_flashdata('error', $this->upload->display_errors());
					redirect('admin/snack_curd/add_item');
					return;
				}
			}

			$pcs_per_box_in = $this->input->post('pcs_per_box', TRUE);
			if (!empty($pcs_per_box_in) && is_numeric($pcs_per_box_in)) {
				$pcs_per_box = (int)$pcs_per_box_in;
			} else {
				$pcs_per_box = NULL;
			}

			$category = $this->input->post('category', TRUE);
			if (empty($category)) {
				$category = 'snack';
			}

			$unit = $this->input->post('unit', TRUE);
			if (empty($unit)) {
				$unit = 'Piece';
			}

			$amount     = (float)$this->input->post('amount', TRUE);
			$unit_price = (float)$this->input->post('unit_price', TRUE);

			$tp_in = $this->input->post('total_price', TRUE);
			if ($tp_in !== null && $tp_in !== '') {
				$total_price = (float)$tp_in;
			} else {
				$total_price = $amount * $unit_price;
			}

			$ol_in = $this->input->post('order_level', TRUE);
			if ($ol_in !== null && is_numeric($ol_in)) {
				$order_level = (int)$ol_in;
			} else {
				$order_level = 5;
			}

			$st_in = $this->input->post('status');
			if ($st_in !== null) {
				$status_val = (int)$st_in;
			} else {
				$status_val = 1;
			}

			$data = array(
				'category'    => $category,
				'name'        => $this->input->post('name', TRUE),
				'unit'        => $unit,
				'pcs_per_box' => $pcs_per_box,
				'picture'     => $picture,
				'amount'      => $amount,
				'unit_price'  => $unit_price,
				'total_price' => $total_price,
				'date'        => $this->input->post('date', TRUE),
				'status'      => $status_val,
				'order_level' => $order_level,
				'created_by'  => $session['user_id'],
				'created_at'  => date('Y-m-d H:i:s')
			);

			$id = $this->Snack_curd_model->insert_item($data);
			if ($id) {
				$this->session->set_flashdata('success', 'Snack Item added successfully.');
				redirect('admin/snack_curd/items');
			} else {
				$this->session->set_flashdata('error', 'Failed to add item. Please try again.');
				redirect('admin/snack_curd/add_item');
			}
		}
	}

	/* 5. Edit Item Form View */
	public function edit_item($id = NULL) {
		$user_info = $this->check_permission('12103');

		if (empty($id)) {
			redirect('admin/snack_curd/items');
		}

		$item = $this->Snack_curd_model->get_item_by_id($id);
		if (empty($item)) {
			$this->session->set_flashdata('error', 'Item record not found.');
			redirect('admin/snack_curd/items');
		}

		$data['title']       = 'Edit Snack Item | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Edit Item';
		$data['path_url']    = 'snack_curd_edit';
		$data['item']        = $item;
		$data['units']       = array('Piece', 'Packet', 'Kg', 'Gram', 'Liter', 'Box', 'Cup');

		$data['subview'] = $this->load->view("admin/snack_curd/edit_item", $data, TRUE);
		$this->load->view('admin/layout/layout_main', $data);
	}

	/* 6. Update Item Action (POST Update) */
	public function update_item() {
		$user_info = $this->check_permission('12103');
		$session   = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$id = $this->input->post('id', TRUE);
		if (empty($id)) {
			redirect('admin/snack_curd/items');
		}

		$item = $this->Snack_curd_model->get_item_by_id($id);
		if (empty($item)) {
			$this->session->set_flashdata('error', 'Item not found.');
			redirect('admin/snack_curd/items');
		}

		$this->form_validation->set_rules('name', 'Item Name', 'trim|required|max_length[255]');
		$this->form_validation->set_rules('amount', 'Total Pieces', 'trim|required|numeric|greater_than[0]');
		$this->form_validation->set_rules('date', 'Date', 'trim|required');

		if ($this->form_validation->run() == FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('admin/snack_curd/edit_item/' . $id);
		} else {
			$picture = $item->picture;

			if (!empty($_FILES['picture']['name'])) {
				$config['upload_path']   = './uploads/snack_curd/';
				$config['allowed_types'] = 'jpg|jpeg|png|webp';
				$config['max_size']      = 5120; // 5MB limit
				$config['encrypt_name']  = TRUE;

				if (!file_exists($config['upload_path'])) {
					mkdir($config['upload_path'], 0777, true);
				}

				$this->load->library('upload', $config);
				if ($this->upload->do_upload('picture')) {
					$upload_data = $this->upload->data();
					// Remove previous image file if exists
					if (!empty($item->picture) && file_exists('./uploads/snack_curd/' . $item->picture)) {
						@unlink('./uploads/snack_curd/' . $item->picture);
					}
					$picture = $upload_data['file_name'];
				} else {
					$this->session->set_flashdata('error', $this->upload->display_errors());
					redirect('admin/snack_curd/edit_item/' . $id);
					return;
				}
			}

			$pcs_per_box_in = $this->input->post('pcs_per_box', TRUE);
			if (!empty($pcs_per_box_in) && is_numeric($pcs_per_box_in)) {
				$pcs_per_box = (int)$pcs_per_box_in;
			} else {
				$pcs_per_box = NULL;
			}

			$category = $this->input->post('category', TRUE);
			if (empty($category)) {
				$category = 'snack';
			}

			$unit = $this->input->post('unit', TRUE);
			if (empty($unit)) {
				$unit = 'Piece';
			}

			$amount     = (float)$this->input->post('amount', TRUE);
			$unit_price = (float)$this->input->post('unit_price', TRUE);

			$tp_in = $this->input->post('total_price', TRUE);
			if ($tp_in !== null && $tp_in !== '') {
				$total_price = (float)$tp_in;
			} else {
				$total_price = $amount * $unit_price;
			}

			$ol_in = $this->input->post('order_level', TRUE);
			if ($ol_in !== null && is_numeric($ol_in)) {
				$order_level = (int)$ol_in;
			} else {
				$order_level = 5;
			}

			$st_in = $this->input->post('status');
			if ($st_in !== null) {
				$status_val = (int)$st_in;
			} else {
				$status_val = 1;
			}

			$data = array(
				'category'    => $category,
				'name'        => $this->input->post('name', TRUE),
				'unit'        => $unit,
				'pcs_per_box' => $pcs_per_box,
				'picture'     => $picture,
				'amount'      => $amount,
				'unit_price'  => $unit_price,
				'total_price' => $total_price,
				'date'        => $this->input->post('date', TRUE),
				'status'      => $status_val,
				'order_level' => $order_level,
				'updated_by'  => $session['user_id'],
				'updated_at'  => date('Y-m-d H:i:s')
			);

			$updated = $this->Snack_curd_model->update_item($id, $data);
			if ($updated) {
				$this->session->set_flashdata('success', 'Snack Item updated successfully.');
				redirect('admin/snack_curd/items');
			} else {
				$this->session->set_flashdata('error', 'Failed to update item.');
				redirect('admin/snack_curd/edit_item/' . $id);
			}
		}
	}

	/* 7. Delete Item Action (Soft Delete) */
	public function delete_item($id = NULL) {
		$user_info = $this->check_permission('12104');

		if (!empty($id)) {
			$item = $this->Snack_curd_model->get_item_by_id($id);
			if ($item) {
				$this->Snack_curd_model->delete_item($id);
				$this->session->set_flashdata('success', 'Item record deleted successfully.');
			} else {
				$this->session->set_flashdata('error', 'Item record not found.');
			}
		}
		redirect('admin/snack_curd/items');
	}

	/* 8. AJAX Details Modal View */
	public function view_details_ajax($id = NULL) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			$this->output(array('status' => false, 'message' => 'Unauthorized session.'));
		}

		if (empty($id)) {
			$id = $this->input->get('id', TRUE);
		}

		$item = $this->Snack_curd_model->get_item_by_id($id);
		if ($item) {
			$data['item'] = $item;
			$html = $this->load->view('admin/snack_curd/view_item_modal', $data, TRUE);
			$this->output(array('status' => true, 'html' => $html, 'data' => $item));
		} else {
			$this->output(array('status' => false, 'message' => 'Item not found.'));
		}
	}

	/* Helper to safely extract request filters */
	private function get_request_filters() {
		$keys = array('search', 'name', 'category', 'unit', 'status', 'date_from', 'date_to');
		$filters = array();
		foreach ($keys as $k) {
			$v = $this->input->post($k, TRUE);
			if ($v === NULL) {
				$v = $this->input->get($k, TRUE);
			}
			$filters[$k] = $v;
		}
		return $filters;
	}

	/* 8a. AJAX Dashboard Details Modal Content */
	public function get_dashboard_card_details_ajax() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			$this->output(array('status' => false, 'message' => 'Unauthorized session.'));
		}

		$type = $this->input->post('type', TRUE);
		if ($type === NULL) {
			$type = $this->input->get('type', TRUE);
		}

		$date = $this->input->post('date', TRUE);
		if ($date === NULL) {
			$date = $this->input->get('date', TRUE);
		}

		$status = $this->input->post('status', TRUE);
		if ($status === NULL) {
			$status = $this->input->get('status', TRUE);
		}

		$html = '';
		$title = '';

		if ($type === 'today_entry') {
			$today = date('Y-m-d');
			$items = $this->Snack_curd_model->get_items(array('date_from' => $today, 'date_to' => $today));
			$title = '<i class="fa fa-arrow-circle-down" style="color: #16a34a;"></i> Today\'s Snack Entry Details (' . date('d M Y') . ')';

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#f1f5f9;"><th>SL</th><th>Item Name</th><th class="text-center">Quantity (Pcs)</th><th class="text-right">Unit Price</th><th class="text-right">Total Price</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1; $tot_pcs = 0; $tot_amt = 0;
				foreach ($items as $it) {
					if ($it->total_price > 0) {
						$tp = $it->total_price;
					} else {
						$tp = $it->amount * $it->unit_price;
					}
					$tot_pcs += (int)$it->amount; $tot_amt += $tp;
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center"><span class="badge" style="background:#e0f2fe; color:#0369a1; font-weight:700;">'.(int)$it->amount.' Pcs</span></td><td class="text-right">৳ '.number_format($it->unit_price, 2).'</td><td class="text-right">৳ '.number_format($tp, 2).'</td></tr>';
				}
				$html .= '<tr style="background:#f0f9ff; font-weight:bold;"><td colspan="2" class="text-right">Total Today Entry:</td><td class="text-center">'.$tot_pcs.' Pcs</td><td></td><td class="text-right">৳ '.number_format($tot_amt, 2).'</td></tr>';
			} else {
				$html .= '<tr><td colspan="5" class="text-center text-muted">No snack entries recorded today.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'today_stock_out') {
			$today = date('Y-m-d');
			$stock_outs = array();
			if ($this->db->table_exists('xin_snack_curd_stock_out')) {
				$stock_outs = $this->db->where('date', $today)->order_by('id', 'DESC')->get('xin_snack_curd_stock_out')->result();
			}
			$title = '<i class="fa fa-arrow-circle-up" style="color: #dc2626;"></i> Today\'s Stock Out Details (' . date('d M Y') . ')';

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#fef2f2;"><th>SL</th><th>Item Name</th><th class="text-center">Stock Out (Pcs)</th><th>Remarks / Reason</th><th>Date</th></tr></thead><tbody>';
			if (!empty($stock_outs)) {
				$sl = 1; $tot_out = 0;
				foreach ($stock_outs as $so) {
					$tot_out += (int)$so->qty;
					$rem = '-';
					if (!empty($so->remarks)) {
						$rem = $so->remarks;
					}
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($so->item_name).'</strong></td><td class="text-center"><span class="badge" style="background:#fef2f2; color:#dc2626; font-weight:700;">'.(int)$so->qty.' Pcs</span></td><td>'.htmlspecialchars($rem).'</td><td>'.date('d-m-Y', strtotime($so->date)).'</td></tr>';
				}
				$html .= '<tr style="background:#fef2f2; font-weight:bold;"><td colspan="2" class="text-right">Total Stock Out Today:</td><td class="text-center">'.$tot_out.' Pcs</td><td colspan="2"></td></tr>';
			} else {
				$html .= '<tr><td colspan="5" class="text-center text-muted">No stock out transactions recorded today.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'current_stock') {
			$title = '<i class="fa fa-archive" style="color: #0284c7;"></i> Current Available Stock Breakdown';
			$items = $this->Snack_curd_model->get_active_items_list();
			$stock_summary = $this->Snack_curd_model->get_stock_summary();

			$s_today_entry = 0;
			if (isset($stock_summary['today_entry'])) {
				$s_today_entry = $stock_summary['today_entry'];
			}
			$s_today_out = 0;
			if (isset($stock_summary['today_stock_out'])) {
				$s_today_out = $stock_summary['today_stock_out'];
			}
			$s_current_stock = 0;
			if (isset($stock_summary['current_stock'])) {
				$s_current_stock = $stock_summary['current_stock'];
			}

			$html .= '<div style="background:#f0f9ff; border:1px solid #bae6fd; padding:15px; border-radius:8px; margin-bottom:15px;" class="row">';
			$html .= '<div class="col-md-4 text-center"><strong>Today Entry:</strong><br/><span style="font-size:18px; font-weight:700; color:#16a34a;">'.number_format($s_today_entry).' Pcs</span></div>';
			$html .= '<div class="col-md-4 text-center"><strong>Today Stock Out:</strong><br/><span style="font-size:18px; font-weight:700; color:#dc2626;">'.number_format($s_today_out).' Pcs</span></div>';
			$html .= '<div class="col-md-4 text-center"><strong>Current Available Stock:</strong><br/><span style="font-size:22px; font-weight:800; color:#0284c7;">'.number_format($s_current_stock).' Pcs</span></div>';
			$html .= '</div>';

			$html .= '<h5 style="font-weight:700; color:#000;">Active Items Available Stock:</h5>';
			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#f1f5f9;"><th>SL</th><th>Item Name</th><th class="text-center">Total Quantity (Pcs)</th><th class="text-center">Available Stock (Pcs)</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1;
				foreach ($items as $it) {
					$avail_st = 0;
					if (isset($it->available_stock)) {
						$avail_st = $it->available_stock;
					}
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center">'.(int)$it->amount.' Pcs</td><td class="text-center"><span class="badge" style="background:#e0f2fe; color:#0369a1; font-weight:700;">'.(int)$avail_st.' Pcs</span></td></tr>';
				}
			} else {
				$html .= '<tr><td colspan="4" class="text-center text-muted">No active items found.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'low_stock') {
			$title = '<i class="fa fa-exclamation-triangle" style="color: #dc2626;"></i> Low Stock Items Alert (Available Stock &le; Order Level)';
			$low_items = $this->Snack_curd_model->get_low_stock_items();

			$html .= '<div style="background:#fef2f2; border:1px solid #fecaca; padding:12px 15px; border-radius:8px; margin-bottom:15px; color:#991b1b; font-size:13px;">';
			$html .= '<strong><i class="fa fa-warning"></i> Low Stock Alert:</strong> The items listed below have reached or fallen below their minimum order notification level.';
			$html .= '</div>';

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#fef2f2; color:#991b1b;"><th>SL</th><th>Item Name</th><th class="text-center">Total Quantity (Pcs)</th><th class="text-center">Available Stock (Pcs)</th><th class="text-center">Order Level (Limit)</th><th class="text-center">Action</th></tr></thead><tbody>';
			if (!empty($low_items)) {
				$sl = 1;
				foreach ($low_items as $it) {
					$avail_st = 0;
					if (isset($it->available_stock)) {
						$avail_st = (int)$it->available_stock;
					}
					$ord_lvl = 5;
					if (isset($it->order_level)) {
						$ord_lvl = (int)$it->order_level;
					}
					$html .= '<tr>';
					$html .= '<td>'.$sl++.'</td>';
					$html .= '<td><strong style="color:#0f172a;">'.htmlspecialchars($it->name).'</strong></td>';
					$html .= '<td class="text-center">'.(int)$it->amount.' Pcs</td>';
					$html .= '<td class="text-center"><span class="badge" style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca; font-size:12px; font-weight:700; padding:4px 8px;">'.$avail_st.' Pcs</span></td>';
					$html .= '<td class="text-center"><span class="badge" style="background:#f1f5f9; color:#475569; font-size:12px; font-weight:700; padding:4px 8px;">'.$ord_lvl.' Pcs</span></td>';
					$html .= '<td class="text-center"><a href="'.site_url('admin/snack_curd/edit_item/'.$it->id).'" class="btn btn-xs btn-primary" style="background:#0284c7; border-color:#0284c7;"><i class="fa fa-pencil"></i> Edit Item</a></td>';
					$html .= '</tr>';
				}
			} else {
				$html .= '<tr><td colspan="6" class="text-center text-muted">No items are currently below low stock level. All stocks are sufficient!</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'total_items') {
			$title = '<i class="fa fa-cubes" style="color: #0284c7;"></i> Total Registered Items';
			$items = $this->Snack_curd_model->get_items(array());

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#f1f5f9;"><th>SL</th><th>Item Name</th><th class="text-center">Quantity</th><th class="text-right">Unit Price</th><th class="text-center">Status</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1;
				foreach ($items as $it) {
					if ($it->status == 1) {
						$st_badge = '<span class="label label-success">Active</span>';
					} else {
						$st_badge = '<span class="label label-danger">Inactive</span>';
					}
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center">'.(int)$it->amount.' Pcs</td><td class="text-right">৳ '.number_format($it->unit_price, 2).'</td><td class="text-center">'.$st_badge.'</td></tr>';
				}
			} else {
				$html .= '<tr><td colspan="5" class="text-center text-muted">No registered items.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'today_amount') {
			$today = date('Y-m-d');
			$items = $this->Snack_curd_model->get_items(array('date_from' => $today, 'date_to' => $today));
			$title = '<i class="fa fa-calendar-check-o" style="color: #16a34a;"></i> Today\'s Items Entry Quantity (' . date('d M Y') . ')';

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#f0fdf4;"><th>SL</th><th>Item Name</th><th class="text-center">Quantity (Pcs)</th><th class="text-right">Total Price</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1; $tot_pcs = 0; $tot_amt = 0;
				foreach ($items as $it) {
					if ($it->total_price > 0) {
						$tp = $it->total_price;
					} else {
						$tp = $it->amount * $it->unit_price;
					}
					$tot_pcs += (int)$it->amount; $tot_amt += $tp;
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center"><span class="badge" style="background:#dcfce7; color:#15803d; font-weight:700;">'.(int)$it->amount.' Pcs</span></td><td class="text-right">৳ '.number_format($tp, 2).'</td></tr>';
				}
				$html .= '<tr style="background:#f0fdf4; font-weight:bold;"><td colspan="2" class="text-right">Total:</td><td class="text-center">'.$tot_pcs.' Pcs</td><td class="text-right">৳ '.number_format($tot_amt, 2).'</td></tr>';
			} else {
				$html .= '<tr><td colspan="4" class="text-center text-muted">No items entered today.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'month_amount') {
			$first_day = date('Y-m-01');
			$last_day  = date('Y-m-t');
			$items = $this->Snack_curd_model->get_items(array('date_from' => $first_day, 'date_to' => $last_day));
			$title = '<i class="fa fa-calendar" style="color: #d97706;"></i> Current Month Quantity (' . date('F Y') . ')';

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#fffbeb;"><th>SL</th><th>Date</th><th>Item Name</th><th class="text-center">Quantity (Pcs)</th><th class="text-right">Total Price</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1; $tot_pcs = 0; $tot_amt = 0;
				foreach ($items as $it) {
					if ($it->total_price > 0) {
						$tp = $it->total_price;
					} else {
						$tp = $it->amount * $it->unit_price;
					}
					$tot_pcs += (int)$it->amount; $tot_amt += $tp;
					$html .= '<tr><td>'.$sl++.'</td><td>'.date('d-m-Y', strtotime($it->date)).'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center"><span class="badge" style="background:#fef3c7; color:#b45309; font-weight:700;">'.(int)$it->amount.' Pcs</span></td><td class="text-right">৳ '.number_format($tp, 2).'</td></tr>';
				}
				$html .= '<tr style="background:#fffbeb; font-weight:bold;"><td colspan="3" class="text-right">Monthly Total:</td><td class="text-center">'.$tot_pcs.' Pcs</td><td class="text-right">৳ '.number_format($tot_amt, 2).'</td></tr>';
			} else {
				$html .= '<tr><td colspan="5" class="text-center text-muted">No entries for this month.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'active_items') {
			$title = '<i class="fa fa-check-square-o" style="color: #9333ea;"></i> Active Items Listing';
			$items = $this->Snack_curd_model->get_items(array('status' => '1'));

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#faf5ff;"><th>SL</th><th>Item Name</th><th class="text-center">Quantity</th><th class="text-right">Unit Price</th><th class="text-center">Entry Date</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1;
				foreach ($items as $it) {
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center"><span class="badge" style="background:#f3e8ff; color:#7e22ce; font-weight:700;">'.(int)$it->amount.' Pcs</span></td><td class="text-right">৳ '.number_format($it->unit_price, 2).'</td><td class="text-center">'.date('d-m-Y', strtotime($it->date)).'</td></tr>';
				}
			} else {
				$html .= '<tr><td colspan="5" class="text-center text-muted">No active items.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'date_details' && !empty($date)) {
			$title = '<i class="fa fa-line-chart" style="color: #0284c7;"></i> Snack Entries for Date: ' . date('d M Y', strtotime($date));
			$items = $this->Snack_curd_model->get_items(array('date_from' => $date, 'date_to' => $date));

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#f0f9ff;"><th>SL</th><th>Item Name</th><th class="text-center">Quantity (Pcs)</th><th class="text-right">Unit Price</th><th class="text-right">Total Price</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1; $tot_pcs = 0; $tot_amt = 0;
				foreach ($items as $it) {
					if ($it->total_price > 0) {
						$tp = $it->total_price;
					} else {
						$tp = $it->amount * $it->unit_price;
					}
					$tot_pcs += (int)$it->amount; $tot_amt += $tp;
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center"><span class="badge" style="background:#e0f2fe; color:#0369a1; font-weight:700;">'.(int)$it->amount.' Pcs</span></td><td class="text-right">৳ '.number_format($it->unit_price, 2).'</td><td class="text-right">৳ '.number_format($tp, 2).'</td></tr>';
				}
				$html .= '<tr style="background:#f0f9ff; font-weight:bold;"><td colspan="2" class="text-right">Total:</td><td class="text-center">'.$tot_pcs.' Pcs</td><td></td><td class="text-right">৳ '.number_format($tot_amt, 2).'</td></tr>';
			} else {
				$html .= '<tr><td colspan="5" class="text-center text-muted">No entries recorded on this date.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} elseif ($type === 'status_details') {
			if ($status === 'inactive' || $status === '0') {
				$st_val = '0';
			} else {
				$st_val = '1';
			}

			if ($st_val === '1') {
				$st_label = 'Active Items';
			} else {
				$st_label = 'Inactive Items';
			}

			$title = '<i class="fa fa-pie-chart" style="color: #0284c7;"></i> ' . $st_label;
			$items = $this->Snack_curd_model->get_items(array('status' => $st_val));

			$html .= '<div class="table-responsive"><table class="table table-bordered table-striped" style="font-size:13px;">
				<thead><tr style="background:#f1f5f9;"><th>SL</th><th>Item Name</th><th class="text-center">Quantity</th><th class="text-right">Unit Price</th><th class="text-center">Date</th></tr></thead><tbody>';
			if (!empty($items)) {
				$sl = 1;
				foreach ($items as $it) {
					$html .= '<tr><td>'.$sl++.'</td><td><strong>'.htmlspecialchars($it->name).'</strong></td><td class="text-center">'.(int)$it->amount.' Pcs</td><td class="text-right">৳ '.number_format($it->unit_price, 2).'</td><td class="text-center">'.date('d-m-Y', strtotime($it->date)).'</td></tr>';
				}
			} else {
				$html .= '<tr><td colspan="5" class="text-center text-muted">No items found for this status.</td></tr>';
			}
			$html .= '</tbody></table></div>';

		} else {
			$title = 'Details';
			$html = '<p class="text-muted">No details available.</p>';
		}

		$this->output(array('status' => true, 'title' => $title, 'html' => $html));
	}

	/* 8. Save Notification Level Action (POST) */
	public function save_notification_level() {
		$this->check_permission('12101');
		$level = $this->input->post('notification_level', TRUE);
		if ($level !== NULL && is_numeric($level)) {
			$this->Snack_curd_model->update_notification_level((int)$level);
			$this->session->set_flashdata('success', 'Notification Level updated to ' . (int)$level . ' pcs.');
		} else {
			$this->session->set_flashdata('error', 'Invalid notification level provided.');
		}
		redirect('admin/snack_curd/dashboard');
	}

	/* 8b. Save Stock Out Action (POST) */
	public function save_stock_out() {
		$user_info = $this->check_permission('12101');
		$session   = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$item_name = $this->input->post('item_name', TRUE);
		$qty       = (float)$this->input->post('qty', TRUE);

		$date_in   = $this->input->post('date', TRUE);
		if (!empty($date_in)) {
			$date = $date_in;
		} else {
			$date = date('Y-m-d');
		}

		$remarks   = $this->input->post('remarks', TRUE);
		$item_id   = $this->input->post('item_id', TRUE);

		if (empty($item_name) || $qty <= 0) {
			$this->session->set_flashdata('error', 'Please select an item and enter valid stock out quantity.');
			redirect('admin/snack_curd/dashboard');
			return;
		}

		if (!empty($item_id)) {
			$item_id_val = (int)$item_id;
		} else {
			$item_id_val = NULL;
		}

		$data = array(
			'item_id'    => $item_id_val,
			'item_name'  => $item_name,
			'qty'        => $qty,
			'date'       => $date,
			'remarks'    => $remarks,
			'created_by' => $session['user_id'],
			'created_at' => date('Y-m-d H:i:s')
		);

		$inserted = $this->Snack_curd_model->insert_stock_out($data);
		if ($inserted) {
			$this->session->set_flashdata('success', 'Stock out of ' . (int)$qty . ' pcs recorded successfully.');
		} else {
			$this->session->set_flashdata('error', 'Failed to record stock out.');
		}

		$redirect_to = $this->input->post('redirect_to', TRUE);
		if ($redirect_to === 'items') {
			redirect('admin/snack_curd/items');
		} else {
			redirect('admin/snack_curd/dashboard');
		}
	}

	/* 9. Reports Section View - redirect to Dynamic Dashboard Common Report Panel */
	public function reports() {
		$this->check_permission('12106');
		redirect('admin/dynamic_dashboard/admin_report?tab=snack');
	}

	/* 10. Export to CSV / Excel */
	public function export_excel() {
		$this->check_permission('12106');

		$filters = $this->get_request_filters();
		$items   = $this->Snack_curd_model->get_items($filters);
		$summary = $this->Snack_curd_model->get_report_summary($filters);

		$filename = 'snack_report_' . date('Ymd_His') . '.csv';

		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; charset=UTF-8");

		$output = fopen("php://output", "w");
		// Write UTF-8 BOM for Excel
		fputs($output, "\xEF\xBB\xBF");

		if (!empty($filters['date_from'])) {
			$p_from = $filters['date_from'];
		} else {
			$p_from = 'All';
		}
		if (!empty($filters['date_to'])) {
			$p_to = $filters['date_to'];
		} else {
			$p_to = 'All';
		}

		$gtp = 0;
		if (isset($summary['grand_total_price'])) {
			$gtp = $summary['grand_total_price'];
		}

		$s_in = $summary['total_quantity'];
		if (isset($summary['total_in'])) {
			$s_in = $summary['total_in'];
		}
		$s_out = 0;
		if (isset($summary['total_out'])) {
			$s_out = $summary['total_out'];
		}
		$s_st = 0;
		if (isset($summary['total_stock'])) {
			$s_st = $summary['total_stock'];
		}

		// Header title
		fputcsv($output, array('SNACK MANAGEMENT REPORT'));
		fputcsv($output, array('Period:', $p_from . ' to ' . $p_to));
		fputcsv($output, array('Total Records:', $summary['total_records']));
		fputcsv($output, array('Total In (Pcs):', $s_in));
		fputcsv($output, array('Total Out (Pcs):', $s_out));
		fputcsv($output, array('Current Stock (Pcs):', $s_st));
		fputcsv($output, array()); // Blank line

		// Data Headers
		fputcsv($output, array('SL', 'Date', 'Item Name', 'In (Pcs)', 'Out (Pcs)', 'Stock (Pcs)'));

		$sl = 1;
		$tot_in = 0;
		$tot_out = 0;
		$tot_st = 0;
		foreach ($items as $item) {
			$in_val = (int)$item->amount;
			if (isset($item->in_qty)) {
				$in_val = (int)$item->in_qty;
			}
			$out_val = 0;
			if (isset($item->out_qty)) {
				$out_val = (int)$item->out_qty;
			}
			$st_val = max(0, $in_val - $out_val);
			if (isset($item->available_stock)) {
				$st_val = (int)$item->available_stock;
			}

			$tot_in += $in_val;
			$tot_out += $out_val;
			$tot_st += $st_val;

			fputcsv($output, array(
				$sl++,
				date('d-m-Y', strtotime($item->date)),
				$item->name,
				$in_val,
				$out_val,
				$st_val
			));
		}

		fputcsv($output, array('', '', 'GRAND TOTAL', $tot_in, $tot_out, $tot_st));

		fclose($output);
		exit();
	}

	/* 11. Export PDF Document */
	public function export_pdf() {
		$this->check_permission('12106');

		$filters = $this->get_request_filters();
		$items   = $this->Snack_curd_model->get_items($filters);
		$summary = $this->Snack_curd_model->get_report_summary($filters);

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);
		$pdf->SetMargins(10, 10, 10);
		$pdf->SetAutoPageBreak(TRUE, 10);
		$pdf->SetFont('dejavusans', '', 8, '', true);

		$pdf->AddPage();

		if (!empty($filters['date_from'])) {
			$p_from = date('d-m-Y', strtotime($filters['date_from']));
		} else {
			$p_from = 'Start';
		}
		if (!empty($filters['date_to'])) {
			$p_to = date('d-m-Y', strtotime($filters['date_to']));
		} else {
			$p_to = 'Present';
		}
		$period_str = $p_from . ' to ' . $p_to;

		$s_in = $summary['total_quantity'];
		if (isset($summary['total_in'])) {
			$s_in = $summary['total_in'];
		}
		$s_out = 0;
		if (isset($summary['total_out'])) {
			$s_out = $summary['total_out'];
		}
		$s_st = 0;
		if (isset($summary['total_stock'])) {
			$s_st = $summary['total_stock'];
		}

		$html = '
		<style>
			.h-title { font-size: 14pt; font-weight: bold; color: #0284C7; text-align: center; }
			.h-sub { font-size: 8pt; color: #64748B; text-align: center; }
			.card-summary { background-color: #F8FAFC; border: 1px solid #CBD5E1; padding: 6px; margin-bottom: 10px; }
			.rpt-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
			.rpt-table th { background-color: #F1F5F9; font-weight: bold; color: #334155; font-size: 7.5pt; border: 1px solid #CBD5E1; padding: 4px; }
			.rpt-table td { font-size: 7.5pt; color: #334155; border: 1px solid #E2E8F0; padding: 4px; }
			.total-row { background-color: #F0F9FF; font-weight: bold; }
		</style>
		<table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 8px;">
			<tr>
				<td align="center">
					<div class="h-title">SNACK MANAGEMENT REPORT</div>
					<div class="h-sub">Generated: ' . date('d M Y, h:i A') . ' &nbsp;|&nbsp; Period: ' . $period_str . '</div>
				</td>
			</tr>
		</table>
		<table class="card-summary" width="100%" cellpadding="4" cellspacing="0" border="0">
			<tr>
				<td width="25%"><strong>Total Records:</strong> ' . $summary['total_records'] . '</td>
				<td width="25%"><strong>Total In:</strong> ' . number_format($s_in) . ' Pcs</td>
				<td width="25%"><strong>Total Out:</strong> ' . number_format($s_out) . ' Pcs</td>
				<td width="25%"><strong>Current Stock:</strong> ' . number_format($s_st) . ' Pcs</td>
			</tr>
		</table>
		<table class="rpt-table" cellpadding="4" cellspacing="0">
			<thead>
				<tr>
					<th width="6%" align="center">#</th>
					<th width="15%" align="center">Date</th>
					<th width="40%">Item Name</th>
					<th width="13%" align="center">In</th>
					<th width="13%" align="center">Out</th>
					<th width="13%" align="center">Stock</th>
				</tr>
			</thead>
			<tbody>';

		$sl = 1;
		$tot_in = 0;
		$tot_out = 0;
		$tot_st = 0;
		foreach ($items as $item) {
			$in_val = (int)$item->amount;
			if (isset($item->in_qty)) {
				$in_val = (int)$item->in_qty;
			}
			$out_val = 0;
			if (isset($item->out_qty)) {
				$out_val = (int)$item->out_qty;
			}
			$st_val = max(0, $in_val - $out_val);
			if (isset($item->available_stock)) {
				$st_val = (int)$item->available_stock;
			}

			$tot_in += $in_val;
			$tot_out += $out_val;
			$tot_st += $st_val;

			$html .= '
			<tr>
				<td width="6%" align="center">' . $sl++ . '</td>
				<td width="15%" align="center">' . date('d-m-Y', strtotime($item->date)) . '</td>
				<td width="40%">' . htmlspecialchars($item->name) . '</td>
				<td width="13%" align="center">' . $in_val . ' Pcs</td>
				<td width="13%" align="center">' . $out_val . ' Pcs</td>
				<td width="13%" align="center"><strong>' . $st_val . ' Pcs</strong></td>
			</tr>';
		}

		$html .= '
			<tr class="total-row">
				<td colspan="3" width="61%" align="right"><strong>GRAND TOTAL:</strong></td>
				<td width="13%" align="center"><strong>' . number_format($tot_in) . ' Pcs</strong></td>
				<td width="13%" align="center"><strong>' . number_format($tot_out) . ' Pcs</strong></td>
				<td width="13%" align="center"><strong>' . number_format($tot_st) . ' Pcs</strong></td>
			</tr>
			</tbody>
		</table>';

		$pdf->writeHTML($html, true, false, false, false, '');

		ob_start();
		$pdf->Output('snack_report_' . date('Ymd_His') . '.pdf', 'I');
		ob_end_flush();
	}

	/* 12. Print Friendly View */
	public function print_report() {
		$this->check_permission('12106');

		$filters         = $this->get_request_filters();
		$data['items']   = $this->Snack_curd_model->get_items($filters);
		$data['summary'] = $this->Snack_curd_model->get_report_summary($filters);
		$data['filters'] = $filters;

		$this->load->view('admin/snack_curd/print_report', $data);
	}

	/* =========================================================================
	   13. SET SNACK (snack_vendor_setting)
	   ========================================================================= */

	public function set_snack() {
		$user_info = $this->check_permission('12107');

		$data['title']       = 'Snack Package | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Snack Package';
		$data['path_url']    = 'snack_curd_set_snack';
		$data['settings']    = $this->Snack_curd_model->get_snack_settings();

		$data['subview'] = $this->load->view("admin/snack_curd/set_snack", $data, true);
		$this->load->view('admin/layout/layout_main', $data);
	}

	public function snack_vendor_setting() {
		$this->set_snack();
	}

	public function snack_package() {
		$this->set_snack();
	}

	public function save_snack_setting() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
			return;
		}

		// Only Admin (role_id == 1) can create or update rate settings
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_id = isset($user_info[0]->user_role_id) ? (int)$user_info[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
		if ($role_id != 1) {
			echo json_encode(array('status' => 'error', 'message' => 'Permission Denied! Only Admin can create or update rate settings.'));
			return;
		}

		$id         = $this->input->post('id');
		$day_name   = $this->input->post('day_name') ? trim($this->input->post('day_name')) : 'All Days';
		$snack_name = $this->input->post('snack_name') ? trim($this->input->post('snack_name')) : null;
		$amount     = $this->input->post('amount');
		$date     = $this->input->post('date');
		$status   = $this->input->post('status');

		if (empty($snack_name)) {
			echo json_encode(array('status' => 'error', 'message' => 'Please enter snack name'));
			return;
		}

		if (empty($amount) || (float)$amount <= 0) {
			echo json_encode(array('status' => 'error', 'message' => 'Please enter a valid rate amount'));
			return;
		}

		if (empty($date)) {
			echo json_encode(array('status' => 'error', 'message' => 'Please select an effective date'));
			return;
		}

		// Duplicate check: Same Day must not duplicate
		$this->db->where('day_name', $day_name);
		if (!empty($id)) {
			$this->db->where('id !=', $id);
		}
		$existing = $this->db->get('snack_vendor_setting')->row();
		if (!empty($existing)) {
			echo json_encode(array(
				'status'  => 'error',
				'message' => "Duplicate Error: Setting for '{$day_name}' already exists (Rate: " . number_format($existing->amount, 2) . " TK, Effective: " . date('d M, Y', strtotime($existing->date)) . "). Duplicate entries for the same Day are not allowed. Please edit the existing entry."
			));
			return;
		}

		$data = array(
			'day_name'   => $day_name,
			'snack_name' => $snack_name,
			'amount'     => (float)$amount,
			'date'       => $date,
			'status'     => isset($status) ? (int)$status : 1
		);

		if (!empty($id)) {
			$res = $this->Snack_curd_model->save_snack_setting($data, $id);
			$msg = 'Snack Rate Setting Updated Successfully';
		} else {
			$res = $this->Snack_curd_model->save_snack_setting($data);
			$msg = 'Snack Rate Setting Created Successfully';
		}

		if ($res) {
			echo json_encode(array('status' => 'success', 'message' => $msg));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to save snack setting'));
		}
	}

	public function get_snack_setting_ajax($id) {
		$setting = $this->Snack_curd_model->get_snack_setting_by_id($id);
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($setting);
	}

	public function activate_snack_setting($id) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
			return;
		}

		// Only Admin (role_id == 1) can activate rate settings
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_id = isset($user_info[0]->user_role_id) ? (int)$user_info[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
		if ($role_id != 1) {
			echo json_encode(array('status' => 'error', 'message' => 'Permission Denied! Only Admin can activate rate settings.'));
			return;
		}

		$res = $this->Snack_curd_model->activate_snack_setting($id);
		header('Content-Type: application/json; charset=utf-8');
		if ($res) {
			echo json_encode(array('status' => 'success', 'message' => 'Setting activated successfully'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to activate setting'));
		}
	}

	public function delete_snack_setting($id) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(array('status' => 'error', 'message' => 'Unauthorized'));
			return;
		}

		// Only Admin (role_id == 1) can delete rate settings
		$user_info = $this->Xin_model->read_user_info($session['user_id']);
		$role_id = isset($user_info[0]->user_role_id) ? (int)$user_info[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
		if ($role_id != 1) {
			echo json_encode(array('status' => 'error', 'message' => 'Permission Denied! Only Admin can delete rate settings.'));
			return;
		}

		$res = $this->Snack_curd_model->delete_snack_setting($id);
		header('Content-Type: application/json; charset=utf-8');
		if ($res) {
			echo json_encode(array('status' => 'success', 'message' => 'Setting deleted successfully'));
		} else {
			echo json_encode(array('status' => 'error', 'message' => 'Failed to delete setting'));
		}
	}

	/* =========================================================================
	   14. VENDOR SNACK (snack_vendor_meals) - Image 1 Style
	   ========================================================================= */

	public function vendor_snack() {
		$user_info = $this->check_permission('12104');
		$session = $this->session->userdata('username');
		$user_info_auth = $this->Xin_model->read_user_info($session['user_id']);
		$role_id = isset($user_info_auth[0]->user_role_id) ? (int)$user_info_auth[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
		$is_admin = ($role_id == 1);
		$data['is_admin'] = $is_admin;

		$data['title']        = 'Vendor Snack Meal | ' . $this->Xin_model->site_title();
		$data['breadcrumbs']  = 'Vendor Snack Meal';
		$data['path_url']     = 'snack_curd_vendor_snack';
		$data['pass_data']    = $this->Snack_curd_model->get_latest_vendor_snack_payment();

		$pass_data = $data['pass_data'];
		$last_paid_to_date = (!empty($pass_data) && $pass_data->to_date != 'Not Calculated') ? $pass_data->to_date : null;
		$min_entry_date = $last_paid_to_date ? date('Y-m-d', strtotime($last_paid_to_date . ' +1 day')) : null;
		$default_entry_date = date('Y-m-d');
		if ($min_entry_date && $default_entry_date < $min_entry_date) {
			$default_entry_date = $min_entry_date;
		}

		$default_setting      = $this->Snack_curd_model->get_setting_by_date($default_entry_date);
		$data['default_rate'] = $this->Snack_curd_model->get_snack_rate($default_entry_date);
		if ($data['default_rate'] <= 0) {
			$data['default_rate'] = 15.00;
		}
		$data['default_snack_name'] = (!empty($default_setting) && !empty($default_setting->snack_name)) ? $default_setting->snack_name : '';
		$data['vendors']      = $this->Snack_curd_model->get_vendor_list();

		$data['subview'] = $this->load->view("admin/snack_curd/vendor_snack", $data, true);
		$this->load->view('admin/layout/layout_main', $data);
	}

	public function get_snack_rate_by_date() {
		$date = $this->input->post('date');
		if (empty($date)) {
			$date = date('Y-m-d');
		} else {
			$date = date('Y-m-d', strtotime($date));
		}
		$setting = $this->Snack_curd_model->get_setting_by_date($date);
		$rate = (!empty($setting) && isset($setting->amount)) ? (float)$setting->amount : 0.00;
		if ($rate <= 0) {
			$rate = (float)$this->Snack_curd_model->get_snack_rate($date);
		}
		if ($rate <= 0) {
			$snack = $this->db->get_where('snack', array('date' => $date))->row();
			if (!empty($snack) && isset($snack->rate) && (float)$snack->rate > 0) {
				$rate = (float)$snack->rate;
			}
		}
		if ($rate <= 0) {
			$rate = 15.00;
		}
		$snack_name = (!empty($setting) && !empty($setting->snack_name)) ? $setting->snack_name : '';
		$day_name = date('l', strtotime($date));
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(array('rate' => $rate, 'day_name' => $day_name, 'snack_name' => $snack_name));
	}

	public function get_vendor_snack_data_list() {
		$first_date  = $this->input->post('first_date');
		$second_date = $this->input->post('second_date');

		$summary = $this->Snack_curd_model->get_vendor_snack_meals_summary($first_date, $second_date);
		$data['payment_data'] = $this->Snack_curd_model->get_vendor_snack_meals($first_date, $second_date);
		$data['vendors']      = $this->Snack_curd_model->get_vendor_list();
		$data['last_payment'] = $this->Snack_curd_model->get_latest_vendor_snack_payment();

		$table = $this->load->view("admin/snack_curd/snacktable", $data, true);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(array(
			'total_qty'      => $summary['total_qty'],
			'total_amt'      => $summary['total_amt'],
			'vendor_one_qty' => $summary['vendor_one_qty'],
			'vendor_one_amt' => $summary['vendor_one_amt'],
			'vendor_two_qty' => $summary['vendor_two_qty'],
			'vendor_two_amt' => $summary['vendor_two_amt'],
			'table'          => $table
		));
	}

	public function validate_vendor_snack_meal() {
		header('Content-Type: application/json; charset=utf-8');
		$session = $this->session->userdata('username');
		$is_admin = (!empty($session) && ($session['role_id'] == 1));

		$id        = $this->input->post('id') ? $this->input->post('id') : $this->input->post('vendor_id');
		$date      = $this->input->post('date');
		$total_qty = $this->input->post('total_qty') !== null ? (int)$this->input->post('total_qty') : (int)$this->input->post('total_meal');
		$snack_name = $this->input->post('snack_name') ? trim($this->input->post('snack_name')) : '';
		$rate      = (float)$this->input->post('rate');

		if (empty($date)) {
			echo json_encode(array('status' => false, 'message' => 'Please enter date'));
			return;
		}

		if ($this->input->post('snack_name') !== null && empty($snack_name)) {
			echo json_encode(array('status' => false, 'message' => 'Please enter snack name'));
			return;
		}

		if ($this->input->post('rate') !== null && $rate <= 0) {
			echo json_encode(array('status' => false, 'message' => 'Please enter valid snack rate'));
			return;
		}

		$date = date('Y-m-d', strtotime($date));
		$prev_date = date('Y-m-d', strtotime('-1 days', strtotime($date)));

		// 1. Check if final payment process is already completed for or after this date (locked for everyone)
		$final = $this->db->where('to_date >=', $date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		if (!empty($final)) {
			echo json_encode(array(
				'status'  => false,
				'message' => 'Final snack payment process already completed for ' . date('d-m-Y', strtotime($final->to_date)) . '. Cannot add or update data for this date.'
			));
			return;
		}

		// 2. Check if data already exists for this date
		$this->db->where('date', $date);
		if (!empty($id)) {
			$this->db->where('id !=', $id);
		}
		$exists = $this->db->get('snack_vendor_meals')->row();
		if (!empty($exists) && empty($id)) {
			echo json_encode(array(
				'status'  => false,
				'message' => 'Data already exists for ' . date('d-m-Y', strtotime($date)) . '.'
			));
			return;
		}

		// 3. Checking employee snack entry exists (only when total_qty > 0; allowed 0 on Friday/off day)
		$check_emp_snack = $this->db->where('date', $date)->get('snack')->row();
		if ($total_qty > 0) {
			if (empty($check_emp_snack)) {
				echo json_encode(array(
					'status'  => false,
					'message' => 'Please make an employee snack request first.'
				));
				return;
			}

			// 4. Checking employee snack and vendor snack quantity match (qty match)
			if ($check_emp_snack->total_m != $total_qty) {
				echo json_encode(array(
					'status'  => false,
					'message' => 'Employee snack quantity and vendor snack quantity does not match.'
				));
				return;
			}
		} else {
			if (!empty($check_emp_snack) && (int)$check_emp_snack->total_m > 0) {
				echo json_encode(array(
					'status'  => false,
					'message' => 'Employee snack request exists for ' . (int)$check_emp_snack->total_m . ' snacks. Vendor snack quantity cannot be 0.'
				));
				return;
			}
		}

		// 5. Checking previous vendor snack entry (walk back past unentered holidays/dayoffs)
		$check_date = date('Y-m-d', strtotime('-1 days', strtotime($date)));
		$iterations = 0;
		while ($iterations < 60 && ($this->holiday_check($check_date) || $this->dayoff_check($check_date))) {
			$holiday_entry = $this->db->where('date', $check_date)->get('snack_vendor_meals')->row();
			if (!empty($holiday_entry)) {
				break;
			}
			$check_date = date('Y-m-d', strtotime('-1 days', strtotime($check_date)));
			$iterations++;
		}

		$is_settled_before = (!empty($final) && $final->to_date != 'Not Calculated' && $check_date <= $final->to_date);
		if (!$is_settled_before) {
			$prev_vendor_snack = $this->db->where('date', $check_date)->get('snack_vendor_meals')->row();
			if (empty($prev_vendor_snack)) {
				echo json_encode(array(
					'status'  => false,
					'message' => 'No vendor snack entry for ' . date('d-m-Y', strtotime($check_date))
				));
				return;
			}
		}

		echo json_encode(array(
			'status'  => true,
			'message' => 'Ok, You can update vendor snack now.'
		));
	}

	public function save_vendor_snack_meal() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(array('status' => false, 'message' => 'Unauthorized'));
			return;
		}
		$user_info_auth = $this->Xin_model->read_user_info($session['user_id']);
		$role_id = isset($user_info_auth[0]->user_role_id) ? (int)$user_info_auth[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
		$is_admin = ($role_id == 1);

		$id             = $this->input->post('id');
		$date           = $this->input->post('date');
		$snack_name     = $this->input->post('snack_name') ? trim($this->input->post('snack_name')) : null;
		$input_rate     = (float)$this->input->post('rate');
		if ($input_rate <= 0) {
			echo json_encode(array('status' => false, 'message' => 'Please enter valid snack rate'));
			return;
		}
		$rate = $input_rate;

		$vendor_one     = (int)$this->input->post('vendor_one');
		$vendor_one_qty = (int)$this->input->post('vendor_one_qty');
		$vendor_one_amt = (float)$this->input->post('vendor_one_amt');
		$prefile1       = $this->input->post('prefile1') ? $this->input->post('prefile1') : $this->input->post('prefile');

		$vendor_two     = (int)$this->input->post('vendor_two');
		$vendor_two_qty = (int)$this->input->post('vendor_two_qty');
		$vendor_two_amt = (float)$this->input->post('vendor_two_amt');
		$prefile2       = $this->input->post('prefile2');

		$remarks        = $this->input->post('remarks');

		if (empty($date)) {
			echo json_encode(array('status' => false, 'message' => 'Please enter date'));
			return;
		}

		if (empty($snack_name)) {
			echo json_encode(array('status' => false, 'message' => 'Please enter snack name'));
			return;
		}

		$date = date('Y-m-d', strtotime($date));

		// Check if payment process already completed for or after this date (locked for everyone)
		$final = $this->db->where('to_date >=', $date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		if (!empty($final)) {
			echo json_encode(array(
				'status'  => false,
				'message' => 'Final snack payment process already completed up to ' . date('d-m-Y', strtotime($final->to_date)) . '. Cannot add or update data for this date.'
			));
			return;
		}

		// Check if data already exists for this date
		$this->db->where('date', $date);
		if (!empty($id)) {
			$this->db->where('id !=', $id);
		}
		$exists = $this->db->get('snack_vendor_meals')->row();
		if (!empty($exists) && empty($id)) {
			echo json_encode(array(
				'status'  => false,
				'message' => 'Data already exists for ' . date('d-m-Y', strtotime($date)) . '.'
			));
			return;
		}

		$total_qty = $vendor_one_qty + $vendor_two_qty;
		if ($total_qty < 0) {
			echo json_encode(array('status' => false, 'message' => 'Please enter valid snack quantity'));
			return;
		}

		if ($rate <= 0) {
			echo json_encode(array('status' => false, 'message' => 'Please enter a valid rate'));
			return;
		}

		// Check employee snack request exists (only when total_qty > 0; allowed 0 on Friday/off day)
		$check_emp_snack = $this->db->where('date', $date)->get('snack')->row();
		if ($total_qty > 0) {
			if (empty($check_emp_snack)) {
				echo json_encode(array('status' => false, 'message' => 'Please make an employee snack request first.'));
				return;
			}

			// Check employee snack and vendor snack quantity match (qty match)
			if ($check_emp_snack->total_m != $total_qty) {
				echo json_encode(array('status' => false, 'message' => 'Employee snack quantity and vendor snack quantity does not match.'));
				return;
			}
		} else {
			if (!empty($check_emp_snack) && (int)$check_emp_snack->total_m > 0) {
				echo json_encode(array('status' => false, 'message' => 'Employee snack request exists for ' . (int)$check_emp_snack->total_m . ' snacks. Vendor snack quantity cannot be 0.'));
				return;
			}
		}

		// Check previous vendor snack entry (walk back past unentered holidays/dayoffs)
		$check_date = date('Y-m-d', strtotime('-1 days', strtotime($date)));
		$iterations = 0;
		while ($iterations < 60 && ($this->holiday_check($check_date) || $this->dayoff_check($check_date))) {
			$holiday_entry = $this->db->where('date', $check_date)->get('snack_vendor_meals')->row();
			if (!empty($holiday_entry)) {
				break;
			}
			$check_date = date('Y-m-d', strtotime('-1 days', strtotime($check_date)));
			$iterations++;
		}

		$is_settled_before = (!empty($final) && $final->to_date != 'Not Calculated' && $check_date <= $final->to_date);
		if (!$is_settled_before) {
			$prev_vendor_snack = $this->db->where('date', $check_date)->get('snack_vendor_meals')->row();
			if (empty($prev_vendor_snack)) {
				echo json_encode(array('status' => false, 'message' => 'No vendor snack entry for ' . date('d-m-Y', strtotime($check_date))));
				return;
			}
		}

		// Vendor One validation: if qty > 0, vendor and file are required
		if ($vendor_one_qty > 0) {
			if (empty($vendor_one)) {
				echo json_encode(array('status' => false, 'message' => 'Please select vendor one'));
				return;
			}
			if (empty($prefile1) && empty($_FILES['file1']['name']) && empty($_FILES['file']['name'])) {
				echo json_encode(array('status' => false, 'message' => 'Please upload file for vendor one'));
				return;
			}
		}

		// Vendor Two validation: if qty > 0, vendor and file are required
		if ($vendor_two_qty > 0) {
			if (empty($vendor_two)) {
				echo json_encode(array('status' => false, 'message' => 'Please select vendor two'));
				return;
			}
			if (empty($prefile2) && empty($_FILES['file2']['name'])) {
				echo json_encode(array('status' => false, 'message' => 'Please upload file for vendor two'));
				return;
			}
		}

		if ($vendor_one > 0 && $vendor_two > 0 && $vendor_one === $vendor_two && $vendor_one_qty > 0 && $vendor_two_qty > 0) {
			echo json_encode(array('status' => false, 'message' => 'Vendor One and Vendor Two cannot be the same!'));
			return;
		}

		if (empty(trim($remarks))) {
			echo json_encode(array('status' => false, 'message' => 'Please enter remarks'));
			return;
		}

		if ($vendor_one_amt <= 0 && $vendor_one_qty > 0) {
			$vendor_one_amt = $vendor_one_qty * $rate;
		}
		if ($vendor_two_amt <= 0 && $vendor_two_qty > 0) {
			$vendor_two_amt = $vendor_two_qty * $rate;
		}
		$total_amt = $vendor_one_amt + $vendor_two_amt;

		// Base upload configuration
		$upload_dir = './uploads/snack_vendor/';
		if (!is_dir($upload_dir)) {
			@mkdir($upload_dir, 0777, true);
			@chmod($upload_dir, 0777);
		}
		if (!is_dir($upload_dir) || !is_really_writable($upload_dir)) {
			$upload_dir = './uploads/vendor_file/';
			if (!is_dir($upload_dir)) {
				@mkdir($upload_dir, 0777, true);
				@chmod($upload_dir, 0777);
			}
		}
		$relative_upload_dir = ltrim($upload_dir, './');

		$config['upload_path']   = $upload_dir;
		$config['allowed_types'] = 'pdf|jpg|jpeg|png|webp';
		$config['max_size']      = 5120;
		$this->load->library('upload');

		// File 1 upload handling
		$fileLocation1 = $prefile1;
		if (!empty($_FILES['file1']['name'])) {
			$config['file_name'] = 'snack_v1_' . $date . '_' . time();
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('file1')) {
				echo json_encode(array(
					'status'  => false,
					'message' => strip_tags($this->upload->display_errors())
				));
				return;
			}

			if (!empty($prefile1) && file_exists('./' . $prefile1)) {
				unlink('./' . $prefile1);
			}

			$uploadData1   = $this->upload->data();
			$fileLocation1 = $relative_upload_dir . $uploadData1['file_name'];
		} elseif (!empty($_FILES['file']['name'])) {
			$config['file_name'] = 'snack_v1_' . $date . '_' . time();
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('file')) {
				echo json_encode(array(
					'status'  => false,
					'message' => strip_tags($this->upload->display_errors())
				));
				return;
			}

			if (!empty($prefile1) && file_exists('./' . $prefile1)) {
				unlink('./' . $prefile1);
			}

			$uploadData1   = $this->upload->data();
			$fileLocation1 = $relative_upload_dir . $uploadData1['file_name'];
		}

		// File 2 upload handling
		$fileLocation2 = $prefile2;
		if (!empty($_FILES['file2']['name'])) {
			$config['file_name'] = 'snack_v2_' . $date . '_' . time();
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('file2')) {
				echo json_encode(array(
					'status'  => false,
					'message' => strip_tags($this->upload->display_errors())
				));
				return;
			}

			if (!empty($prefile2) && file_exists('./' . $prefile2)) {
				unlink('./' . $prefile2);
			}

			$uploadData2   = $this->upload->data();
			$fileLocation2 = $relative_upload_dir . $uploadData2['file_name'];
		}

		$data = array(
			'date'           => $date,
			'snack_name'     => $snack_name,
			'vendor_one'     => $vendor_one ? $vendor_one : 1,
			'vendor_one_qty' => $vendor_one_qty,
			'vendor_one_amt' => $vendor_one_amt,
			'vendor_two'     => $vendor_two ? $vendor_two : 2,
			'vendor_two_qty' => $vendor_two_qty,
			'vendor_two_amt' => $vendor_two_amt,
			'qty'            => $total_qty,
			'rate'           => $rate,
			'total_amt'      => $total_amt,
			'remarks'        => $remarks,
			'file'           => $fileLocation1,
			'file2'          => $fileLocation2,
			'status'         => 1,
			'user_id'        => isset($session['user_id']) ? $session['user_id'] : null
		);

		if (!empty($id)) {
			$res = $this->Snack_curd_model->save_vendor_snack_meal($data, $id);
			$msg = 'Vendor snack meal updated successfully.';
		} else {
			$res = $this->Snack_curd_model->save_vendor_snack_meal($data);
			$msg = 'Vendor snack meal added successfully.';
		}

		header('Content-Type: application/json; charset=utf-8');
		if ($res) {
			echo json_encode(array('status' => true, 'message' => $msg));
		} else {
			echo json_encode(array('status' => false, 'message' => 'Failed to save vendor snack meal.'));
		}
	}

	public function edit_vendor_snack_data() {
		$id = $this->input->post('id');
		$row = $this->Snack_curd_model->get_vendor_snack_meal_by_id($id);
		if ($row) {
			$final = $this->db->where('to_date >=', $row->date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
			$row->is_settled = !empty($final);
			$row->settled_to_date = !empty($final) ? $final->to_date : null;
		}
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($row);
	}

	public function delete_vendor_snack_data() {
		$id = $this->input->post('id');
		$row = $this->Snack_curd_model->get_vendor_snack_meal_by_id($id);
		if (!$row) {
			echo json_encode(array('status' => false, 'message' => 'Record not found.'));
			return;
		}

		// Check if payment process already completed for this date (locked for everyone)
		$final = $this->db->where('to_date >=', $row->date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		if (!empty($final)) {
			echo json_encode(array(
				'status'  => false,
				'message' => 'Cannot delete! Payment already completed up to ' . date('d-m-Y', strtotime($final->to_date)) . '.'
			));
			return;
		}

		if (!empty($row->file) && file_exists('./' . $row->file)) {
			unlink('./' . $row->file);
		}
		if (!empty($row->file2) && file_exists('./' . $row->file2)) {
			unlink('./' . $row->file2);
		}
		$res = $this->Snack_curd_model->delete_vendor_snack_meal($id);
		header('Content-Type: application/json; charset=utf-8');
		if ($res) {
			echo json_encode(array('status' => true, 'message' => 'Record deleted successfully.'));
		} else {
			echo json_encode(array('status' => false, 'message' => 'Failed to delete record.'));
		}
	}

	public function print_vendor_snack_data() {
		$from_date = $this->input->post('from_date');
		$to_date   = $this->input->post('to_date');

		$data['from_date'] = $from_date ? $from_date : date('Y-m-01');
		$data['to_date']   = $to_date ? $to_date : date('Y-m-d');
		$data['meals']     = $this->Snack_curd_model->get_vendor_snack_meals($data['from_date'], $data['to_date']);
		$data['vendors']   = $this->Snack_curd_model->get_vendor_list();

		$this->load->view('admin/snack_curd/print_vendor_snack', $data);
	}

	public function dayoff_check($process_date) {
		$this->db->where("start_date", $process_date);
		$query = $this->db->get("xin_holioff_days");
		return $query->num_rows() > 0;
	}

	public function holiday_check($process_date) {
		$this->db->group_start();
		$this->db->where("start_date", $process_date);
		$this->db->or_group_start();
		$this->db->where("start_date <=", $process_date);
		$this->db->where("end_date >=", $process_date);
		$this->db->group_end();
		$this->db->group_end();
		$query = $this->db->get("xin_holidays");
		return $query->num_rows() > 0;
	}

	/* =========================================================================
	   15. VENDOR SNACK PAY (snack_vendor_pay) - Image 2 Style
	   ========================================================================= */

	public function vendor_snack_pay() {
		$user_info = $this->check_permission('12105');

		$data['title']            = 'Vendor Snack Payment | ' . $this->Xin_model->site_title();
		$data['breadcrumbs']      = 'Vendor Snack Payment';
		$data['path_url']         = 'snack_curd_vendor_snack_pay';
		$data['result']           = $this->Snack_curd_model->get_latest_vendor_snack_payment();
		$data['payment_data']     = $this->Snack_curd_model->get_vendor_snack_payments();
		$data['vendors']          = $this->Snack_curd_model->get_vendor_list();

		// Find earliest date if no previous payment
		$first_meal = $this->db->order_by('date', 'ASC')->get('snack_vendor_meals', 1)->row();
		$data['first_snack_date'] = !empty($first_meal) ? $first_meal->date : date('Y-m-01');

		$data['subview'] = $this->load->view("admin/snack_curd/vendor_snack_pay", $data, true);
		$this->load->view('admin/layout/layout_main', $data);
	}

	public function cal_snack_payment_data() {
		$from_date = $this->input->post('from_date');
		$to_date   = $this->input->post('to_date');

		$calc = $this->Snack_curd_model->check_snack_meals_between($from_date, $to_date);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(array(
			'total_qty'      => $calc['total_qty'],
			'total_amt'      => $calc['total_amt'],
			'vendor_one_qty' => $calc['vendor_one_qty'],
			'vendor_one_amt' => $calc['vendor_one_amt'],
			'vendor_two_qty' => $calc['vendor_two_qty'],
			'vendor_two_amt' => $calc['vendor_two_amt']
		));
	}

	public function make_snack_pay_due() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(array('status' => false, 'message' => 'Unauthorized'));
			return;
		}

		$pre_due            = (float)$this->input->post('pre_due');
		$from_date          = $this->input->post('fromDate');
		$paid_amount        = (float)$this->input->post('payAmount');
		$due_amount         = (float)$this->input->post('dueAmount');
		$remarks            = $this->input->post('remarks');
		$last_collection_id = $this->input->post('last_collection_id');

		$vendor_one         = $this->input->post('vendor_one') ? $this->input->post('vendor_one') : 1;
		$payable_amount_one = (float)$this->input->post('payable_amount_one');
		$pay_amount_one     = (float)$this->input->post('pay_amount_one');
		$due_one            = (float)$this->input->post('due_one');

		$vendor_two         = $this->input->post('vendor_two') ? $this->input->post('vendor_two') : 2;
		$payable_amount_two = (float)$this->input->post('payable_amount_two');
		$pay_amount_two     = (float)$this->input->post('pay_amount_two');
		$due_two            = (float)$this->input->post('due_two');

		if (!empty($last_collection_id)) {
			$this->db->where('id', $last_collection_id)->update('snack_vendor_pay', array('status' => 1));
		}

		$date = !empty($from_date) ? date('Y-m-d', strtotime('-1 day', strtotime($from_date))) : date('Y-m-d');

		$data = array(
			'date'           => date('Y-m-d'),
			'from_date'      => $date,
			'to_date'        => $date,
			'previous_due'   => $pre_due,

			'vendor_one'     => $vendor_one,
			'vendor_one_qty' => 0,
			'vendor_one_amt' => $payable_amount_one,
			'one_net_pay'    => $payable_amount_one,
			'one_paid_amt'   => $pay_amount_one,
			'vendor_one_due' => $due_one,

			'vendor_two'     => $vendor_two,
			'vendor_two_qty' => 0,
			'vendor_two_amt' => $payable_amount_two,
			'two_net_pay'    => $payable_amount_two,
			'two_paid_amt'   => $pay_amount_two,
			'vendor_two_due' => $due_two,

			'total_qty'      => 0,
			'pay_amount'     => $pre_due,
			'net_payment'    => $pre_due,
			'paid_amount'    => $paid_amount,
			'due'            => $due_amount,
			'remarks'        => $remarks,
			'status'         => ($due_amount <= 0) ? 1 : 0,
			'user_id'        => isset($session['user_id']) ? $session['user_id'] : null
		);

		$res = $this->Snack_curd_model->save_vendor_snack_payment($data);

		header('Content-Type: application/json; charset=utf-8');
		if ($res) {
			echo json_encode(array('status' => true, 'message' => 'Due payment recorded successfully.'));
		} else {
			echo json_encode(array('status' => false, 'message' => 'Failed to record due payment.'));
		}
	}

	public function save_snack_vendor_payment() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			echo json_encode(array('status' => false, 'message' => 'Unauthorized'));
			return;
		}

		$from_date          = $this->input->post('from_date');
		$to_date            = $this->input->post('to_date');
		$last_collection_id = $this->input->post('last_collection_id');

		$vendor_one         = $this->input->post('vendor_one') ? $this->input->post('vendor_one') : 1;
		$vendor_one_qty     = (int)$this->input->post('vendor_one_qty');
		$vendor_one_amt     = (float)$this->input->post('vendor_one_amt');
		$one_net_pay        = (float)$this->input->post('one_net_pay');
		$one_paid_amt       = (float)$this->input->post('one_paid_amt');
		$vendor_one_due     = (float)$this->input->post('vendor_one_due');

		$vendor_two         = $this->input->post('vendor_two') ? $this->input->post('vendor_two') : 2;
		$vendor_two_qty     = (int)$this->input->post('vendor_two_qty');
		$vendor_two_amt     = (float)$this->input->post('vendor_two_amt');
		$two_net_pay        = (float)$this->input->post('two_net_pay');
		$two_paid_amt       = (float)$this->input->post('two_paid_amt');
		$vendor_two_due     = (float)$this->input->post('vendor_two_due');

		$total_qty          = (int)$this->input->post('total_qty');
		$pay_amount         = (float)$this->input->post('pay_amount');
		$previous_due       = (float)$this->input->post('previous_due');
		$net_payment        = (float)$this->input->post('net_payment');
		$paid_amount        = (float)$this->input->post('paid_amount');
		$due                = (float)$this->input->post('due');
		$remarks            = $this->input->post('remarks');

		if (empty($from_date) || empty($to_date)) {
			echo json_encode(array('status' => false, 'message' => 'Please select date range'));
			return;
		}

		if (!empty($last_collection_id)) {
			$this->db->where('id', $last_collection_id)->update('snack_vendor_pay', array('status' => 1));
		}

		$data = array(
			'date'           => date('Y-m-d'),
			'from_date'      => $from_date,
			'to_date'        => $to_date,
			'previous_due'   => $previous_due,

			'vendor_one'     => $vendor_one,
			'vendor_one_qty' => $vendor_one_qty,
			'vendor_one_amt' => $vendor_one_amt,
			'one_net_pay'    => $one_net_pay,
			'one_paid_amt'   => $one_paid_amt,
			'vendor_one_due' => $vendor_one_due,

			'vendor_two'     => $vendor_two,
			'vendor_two_qty' => $vendor_two_qty,
			'vendor_two_amt' => $vendor_two_amt,
			'two_net_pay'    => $two_net_pay,
			'two_paid_amt'   => $two_paid_amt,
			'vendor_two_due' => $vendor_two_due,

			'total_qty'      => $total_qty,
			'pay_amount'     => $pay_amount,
			'net_payment'    => $net_payment,
			'paid_amount'    => $paid_amount,
			'due'            => $due,
			'remarks'        => $remarks,
			'status'         => ($due <= 0) ? 1 : 0,
			'user_id'        => isset($session['user_id']) ? $session['user_id'] : null
		);

		$res = $this->Snack_curd_model->save_vendor_snack_payment($data);

		header('Content-Type: application/json; charset=utf-8');
		if ($res) {
			echo json_encode(array('status' => true, 'message' => 'Vendor payment recorded successfully.'));
		} else {
			echo json_encode(array('status' => false, 'message' => 'Failed to record vendor payment.'));
		}
	}

	public function delete_snack_vendor_payment($id) {
		$res = $this->Snack_curd_model->delete_vendor_snack_payment($id);
		header('Content-Type: application/json; charset=utf-8');
		if ($res) {
			echo json_encode(array('status' => true, 'message' => 'Payment record deleted successfully.'));
		} else {
			echo json_encode(array('status' => false, 'message' => 'Failed to delete payment record.'));
		}
	}

	public function print_snack_voucher($id, $vendor_target = null) {
		$data['payment'] = $this->Snack_curd_model->get_vendor_snack_payment_by_id($id);
		if (empty($data['payment'])) {
			echo "Payment record not found.";
			return;
		}
		$data['vendors'] = $this->Snack_curd_model->get_vendor_list();
		$data['vendor_target'] = $vendor_target;
		$this->load->view('admin/snack_curd/snack_voucher_print', $data);
	}

	/* =========================================================================
	   19. TODAY SNACK (admin/snack_curd/today_snack)
	   ========================================================================= */

	public function today_snack($id = null) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$user_info = $this->check_permission('12102');
		$user_info_auth = $this->Xin_model->read_user_info($session['user_id']);
		$role_id = isset($user_info_auth[0]->user_role_id) ? (int)$user_info_auth[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
		$is_admin_user = ($role_id == 1);
		$data['is_admin'] = $is_admin_user;

		$edit_snack = null;
		if ($id != null) {
			$edit_snack = $this->db->get_where('snack', array('id' => $id))->row();
			if (empty($edit_snack)) {
				$id = null;
			}
		}

		$date = $this->input->post('date') ? date('Y-m-d', strtotime($this->input->post('date'))) : null;
		if ($date == null) {
			if (!empty($edit_snack)) {
				$date = $edit_snack->date;
			} else {
				$date = date('Y-m-d');
			}
		}

		$is_admin = (!empty($session) && ($session['role_id'] == 1 || $session['role_id'] == 2));
		$has_edit_perm = false;
		if (!empty($id)) {
			$check_s = $this->db->where('id', $id)->get('snack')->row();
			if (!empty($check_s) && $check_s->if_eidit == 1) {
				$has_edit_perm = true;
			}
		}
		if (!$has_edit_perm && !empty($date)) {
			$check_s = $this->db->where('date', $date)->get('snack')->row();
			if (!empty($check_s) && $check_s->if_eidit == 1) {
				$has_edit_perm = true;
			}
		}

		if (!$is_admin && !$has_edit_perm && $date <= date('Y-m-d', strtotime('-5 days'))) {
			$this->session->set_flashdata('error', 'Not allowed to apply for snack on or before 5 days from today.');
			$this->load->library('user_agent');
			redirect($this->agent->referrer());
		}

		$data['date'] = $date;
		$query = $this->db->get_where('snack', array('date' => $date));

		$is_save_post = ($this->input->server('REQUEST_METHOD') === 'POST' && $this->input->post('change') !== null && (int)$this->input->post('change') === 0);

		if ($is_save_post) {
			$empid = $this->input->post('empid');
			$m_amount = $this->input->post('m_amount');
			$comment = $this->input->post('comment');
			$p_status = $this->input->post('p_status');
			$bigcomment = $this->input->post('bigcomment');
			$guest_m = (int)$this->input->post('guest');
			$guest_comment = $this->input->post('guest_comment');
			$status = ($this->input->post('status') == 1) ? 2 : 1;

			if (!is_array($empid)) {
				$empid = array();
			}
			if (!is_array($m_amount)) {
				$m_amount = array();
			}

			$total_input_meal = (is_array($m_amount) ? array_sum($m_amount) : 0) + $guest_m;
			$prev_date = date('Y-m-d', strtotime('-1 days', strtotime($date)));

			// checking final employee snack payment process status (locked for everyone)
			$final_snack = $this->db->where('to_date >=', $date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
			if (!empty($final_snack)) {
				$this->session->set_flashdata('error', 'Final snack payment process already completed for ' . date('d-m-Y', strtotime($final_snack->to_date)) . '. Cannot add or update data for this date.');
				$this->load->library('user_agent');
				redirect($this->agent->referrer());
			}

			// checking employee snack entry exists (for new entry by non-admin)
			$exists = $this->db->where('date', $date)->get('snack')->row();
			if (empty($id) && !empty($exists) && $date != date('Y-m-d') && !$is_admin) {
				$this->session->set_flashdata('error', 'Data already exists for this date.');
				$this->load->library('user_agent');
				redirect($this->agent->referrer());
			}

			// checking previous day entries (non-admin / non-permitted only)
			if (!$is_admin && !$has_edit_perm) {
				// checking employee snack previous day entry
				$prev_emp_snack = $this->db->where('date', $prev_date)->get('snack')->row();
				if (empty($prev_emp_snack)) {
					$this->session->set_flashdata('error', 'Sorry, No employee snack entry for ' . date('d-m-Y', strtotime($prev_date)));
					$this->load->library('user_agent');
					redirect($this->agent->referrer());
				}

				// checking vendor snack previous day entry
				$check_vendor_snack = $this->db->where('date', $prev_date)->get('snack_vendor_meals')->row();
				if (empty($check_vendor_snack) && !$this->holiday_check($prev_date) && !$this->dayoff_check($prev_date)) {
					$this->session->set_flashdata('error', 'Sorry, No vendor snack entry for ' . date('d-m-Y', strtotime($prev_date)));
					$this->load->library('user_agent');
					redirect($this->agent->referrer());
				}
			}

			// checking vendor snack and employee snack quantity match (if vendor snack exists)
			$vendor_snack = $this->db->where('date', $date)->get('snack_vendor_meals')->row();
			if (!empty($vendor_snack) && $vendor_snack->qty != $total_input_meal) {
				$this->session->set_flashdata('error', 'Employee snack and vendor snack quantity does not match.');
				$this->load->library('user_agent');
				redirect($this->agent->referrer());
			}

			$input_rate = $this->input->post('rate');
			if ($is_admin_user && $input_rate !== null && $input_rate !== '' && is_numeric($input_rate) && (float)$input_rate > 0) {
				$rate = (float)$input_rate;
			} elseif (!empty($edit_snack) && isset($edit_snack->rate) && (float)$edit_snack->rate > 0) {
				$rate = (float)$edit_snack->rate;
			} elseif (!empty($query->row()) && isset($query->row()->rate) && (float)$query->row()->rate > 0) {
				$rate = (float)$query->row()->rate;
			} else {
				$rate = (float)$this->Snack_curd_model->get_snack_rate($date);
				if ($rate <= 0) {
					$rate = 15.00;
				}
			}

			$total_m = 0;
			$emp_m = 0;
			$total_cost = 0;
			$emp_cost = 0;
			$guest_cost = 0;

			if ($id != null) {
				$snack_id = $id;
			} elseif (!empty($query->row())) {
				$snack_id = $query->row()->id;
			} else {
				$data_ins = array(
					'total_m'           => $total_m,
					'emp_m'             => $emp_m,
					'guest_m'           => $guest_m,
					'total_cost'        => $total_cost,
					'emp_cost'          => $emp_cost,
					'guest_cost'        => $guest_cost,
					'rate'              => $rate,
					'bigcomment'        => $bigcomment,
					'guest_ref_comment' => $guest_comment,
					'date'              => $date,
					'status'            => $status,
				);
				$this->db->insert('snack', $data_ins);
				$snack_id = $this->db->insert_id();
			}

			$row = $this->db->where('snack_id', $snack_id)->get('snack_details');
			if ($row->num_rows() > 0) {
				if (!empty($empid)) {
					$this->db->where('date', $date)->where_not_in('emp_id', $empid)->update('snack_details', array('meal_amount' => 0));
				} else {
					$this->db->where('date', $date)->update('snack_details', array('meal_amount' => 0));
				}
				for ($i = 0; $i < count($empid); $i++) {
					$emp_m += isset($m_amount[$i]) ? (int)$m_amount[$i] : 0;
					$form_data = array(
						'meal_amount' => isset($m_amount[$i]) ? (int)$m_amount[$i] : 0,
						'p_stutus'    => isset($p_status[$i]) ? $p_status[$i] : '',
						'comment'     => isset($comment[$i]) ? $comment[$i] : '',
					);
					$rows = $this->db->where('date', $date)->where('emp_id', $empid[$i])->get('snack_details');
					if ($rows->num_rows() > 0) {
						$this->db->where('date', $date);
						$this->db->where('emp_id', $empid[$i])->update('snack_details', $form_data);
					} else {
						$datas = array(
							'snack_id'    => $snack_id,
							'emp_id'      => $empid[$i],
							'meal_amount' => isset($m_amount[$i]) ? (int)$m_amount[$i] : 0,
							'p_stutus'    => isset($p_status[$i]) ? $p_status[$i] : '',
							'comment'     => isset($comment[$i]) ? $comment[$i] : '',
							'date'        => $date,
						);
						$this->db->insert('snack_details', $datas);
					}
				}
			} else {
				$form_data = array();
				for ($i = 0; $i < count($empid); $i++) {
					$emp_m += isset($m_amount[$i]) ? (int)$m_amount[$i] : 0;
					$form_data[] = array(
						'snack_id'    => $snack_id,
						'emp_id'      => $empid[$i],
						'meal_amount' => isset($m_amount[$i]) ? (int)$m_amount[$i] : 0,
						'p_stutus'    => isset($p_status[$i]) ? $p_status[$i] : '',
						'comment'     => isset($comment[$i]) ? $comment[$i] : '',
						'date'        => $date,
					);
				}
				if (!empty($form_data)) {
					$this->db->insert_batch('snack_details', $form_data);
				}
			}

			$total_m = $emp_m + $guest_m;
			$emp_cost = $emp_m * $rate;
			$guest_cost = $guest_m * $rate;
			$total_cost = $emp_cost + $guest_cost;

			$data2 = array(
				'total_m'           => $total_m,
				'emp_m'             => $emp_m,
				'guest_m'           => $guest_m,
				'total_cost'        => $total_cost,
				'emp_cost'          => $emp_cost,
				'guest_cost'        => $guest_cost,
				'rate'              => $rate,
				'bigcomment'        => $bigcomment,
				'guest_ref_comment' => $guest_comment,
				'status'            => $status,
			);
			$this->db->where('id', $snack_id)->update('snack', $data2);
			$this->session->set_flashdata('message', 'Today snack data saved successfully.');
			redirect('admin/snack_curd/snack_list');
		}

		if ($query->num_rows() > 0) {
			$data['results'] = $this->Snack_curd_model->get_snack_info(true, $date);
			$data['guest'] = $query->row();
			$data['emp_meal_id'] = 1;
		} else {
			$data['results'] = $this->Snack_curd_model->get_snack_info(false, $date);
			$data['guest'] = '';
			$data['emp_meal_id'] = '';
		}

		if ($is_admin_user && $this->input->post('rate') !== null && $this->input->post('rate') !== '' && is_numeric($this->input->post('rate')) && (float)$this->input->post('rate') > 0 && $this->input->post('change') == 0) {
			$data['rate'] = (float)$this->input->post('rate');
		} elseif ($query->num_rows() > 0 && isset($query->row()->rate) && (float)$query->row()->rate > 0) {
			$data['rate'] = (float)$query->row()->rate;
		} else {
			$default_rate = (float)$this->Snack_curd_model->get_snack_rate($date);
			$data['rate'] = ($default_rate > 0) ? $default_rate : 15.00;
		}

		$data['title'] = 'Today Snack | ' . $this->Xin_model->site_title();
		$data['breadcrumbs'] = 'Today Snack';
		$data['path_url'] = 'snack_curd_today_snack';
		$data['session'] = $session;
		$data['if_eidit'] = (!empty($edit_snack)) ? 1 : 0;
		if (!empty($edit_snack)) {
			$data['date'] = $edit_snack->date;
		}

		$final_snack_check = $this->db->where('to_date >=', $date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		$data['is_settled'] = !empty($final_snack_check);
		$data['last_paid_to_date'] = !empty($final_snack_check) ? $final_snack_check->to_date : null;
		$data['is_admin'] = $is_admin_user;

		$data['subview'] = $this->load->view("admin/snack_curd/today_snack", $data, true);
		$this->load->view('admin/layout/layout_main', $data);
	}

	public function validate_employee_snack() {
		header('Content-Type: application/json; charset=utf-8');

		$session = $this->session->userdata('username');
		$is_admin = (!empty($session) && ($session['role_id'] == 1 || $session['role_id'] == 2));

		$emp_meal_id = $this->input->post('emp_meal_id');
		$date = empty($this->input->post('date')) ? date('Y-m-d') : $this->input->post('date');
		$total_meal = (int)$this->input->post('total_meal');
		$date = date('Y-m-d', strtotime($date));
		$prev_date = date('Y-m-d', strtotime('-1 days', strtotime($date)));

		$has_edit_perm = false;
		$existing_snack = $this->db->where('date', $date)->get('snack')->row();
		if (!empty($existing_snack) && $existing_snack->if_eidit == 1) {
			$has_edit_perm = true;
		}

		// 1. checking final snack payment process status (strictly locked for everyone)
		$final_snack = $this->db->where('to_date >=', $date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		if (!empty($final_snack)) {
			echo json_encode([
				'status'  => false,
				'message' => 'Final snack payment process already completed for ' . date('d-m-Y', strtotime($final_snack->to_date)) . '. Cannot add or update data for this date.'
			]);
			return;
		}

		if (!$is_admin && !$has_edit_perm) {
			// 2. checking employee snack entry exists
			if (empty($emp_meal_id) && !empty($existing_snack) && $date != date('Y-m-d')) {
				echo json_encode([
					'status'  => false,
					'message' => 'Data already exists for this date.'
				]);
				return;
			}

			// 3. checking employee snack previous day entry
			$prev_emp_snack = $this->db->where('date', $prev_date)->get('snack')->row();
			if (empty($prev_emp_snack)) {
				echo json_encode([
					'status'  => false,
					'message' => 'Sorry, No employee snack entry for ' . date('d-m-Y', strtotime($prev_date))
				]);
				return;
			}

			// 4. checking vendor snack previous day entry
			$check_vendor_snack = $this->db->where('date', $prev_date)->get('snack_vendor_meals')->row();
			if (empty($check_vendor_snack) && !$this->holiday_check($prev_date) && !$this->dayoff_check($prev_date)) {
				echo json_encode([
					'status'  => false,
					'message' => 'Sorry, No vendor snack entry for ' . date('d-m-Y', strtotime($prev_date))
				]);
				return;
			}
		}

		// 5. checking vendor snack and employee snack quantity match (if vendor snack already exists)
		$vendor_snack = $this->db->where('date', $date)->get('snack_vendor_meals')->row();
		if (!empty($vendor_snack) && $vendor_snack->qty != $total_meal) {
			echo json_encode([
				'status'  => false,
				'message' => 'Employee snack and vendor snack quantity does not match.'
			]);
			return;
		}

		echo json_encode([
			'status'  => true,
			'message' => 'Ok, You can update employee snack now.'
		]);
	}

	public function snack_off() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$reason = $this->input->post('reason');
		$dateoff = $this->input->post('dateoff');

		// Check if payment already completed for this date
		$final_snack = $this->db->where('to_date >=', $dateoff)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		if (!empty($final_snack)) {
			echo "Payment already completed for this date. Cannot change snack status.";
			return;
		}

		$query = $this->db->get_where('snack', array('date' => $dateoff))->result();
		if (count($query) > 0) {
			$data = array(
				'total_m'           => 0,
				'emp_m'             => 0,
				'guest_m'           => 0,
				'total_cost'        => 0,
				'emp_cost'          => 0,
				'guest_cost'        => 0.00,
				'package_id'        => 0,
				'status'            => 2,
				'bigcomment'        => $reason,
				'guest_ref_id'      => '',
				'guest_ref_comment' => '',
			);

			$this->db->where('date', $dateoff);
			if ($this->db->update('snack', $data)) {
				$snack_id = $query[0]->id;
				$data2 = array(
					'meal_amount' => 0,
					'comment'     => '',
				);
				$this->db->where('snack_id', $snack_id);
				$this->db->update('snack_details', $data2);
				echo "success";
			} else {
				echo "there was an error";
			}
		} else {
			$data = array(
				'total_m'           => 0,
				'emp_m'             => 0,
				'guest_m'           => 0,
				'total_cost'        => 0,
				'emp_cost'          => 0,
				'guest_cost'        => 0.00,
				'package_id'        => 0,
				'status'            => 2,
				'bigcomment'        => $reason,
				'guest_ref_id'      => '',
				'guest_ref_comment' => '',
				'date'              => $dateoff,
			);

			if ($this->db->insert('snack', $data)) {
				$snack_id = $this->db->insert_id();
				$dateoff = date("Y-m-d", strtotime($dateoff));
				$emp = $this->db->select('user_id')
					->where('user_role_id', 3)
					->where_in('status', array(1, 4, 5))
					->where('date_of_joining <=', $dateoff)
					->get('xin_employees')->result();

				$details = array();
				foreach ($emp as $row) {
					$details[] = array(
						'snack_id'    => $snack_id,
						'emp_id'      => $row->user_id,
						'meal_amount' => 0,
						'p_stutus'    => 'Absent',
						'comment'     => '',
						'date'        => $dateoff,
					);
				}
				if (!empty($details)) {
					$this->db->insert_batch('snack_details', $details);
				}
				echo "success";
			} else {
				echo "there was an error";
			}
		}
	}

	public function today_snack_off() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$emp_id = $session['user_id'];
		$date = date('Y-m-d', strtotime($this->input->post('p_date')));
		$row = $this->db->where('date', $date)->get('snack')->row();
		if (!empty($row)) {
			echo 'Sorry, A snack request has already been made on this date.';
		} else {
			$snack_status = $this->input->post('snack_status');
			$extra_quantity = $this->input->post('extra_quantity');
			$extra_check = $this->input->post('extra_check');

			$data = array(
				'emp_id'     => $emp_id,
				'off_day'    => $date,
				'status'     => $snack_status,
				'extra'      => $extra_check == 'true' ? 1 : 0,
				'extra_qty'  => $extra_quantity,
				'created_at' => date('Y-m-d H:i:s'),
				'updated_at' => date('Y-m-d H:i:s'),
			);
			$check = $this->db->where('emp_id', $emp_id)->where('off_day', $date)->get('snack_today_off_request')->row();
			if (empty($check)) {
				$this->db->insert('snack_today_off_request', $data);
			} else {
				$data = array(
					'status'     => $snack_status,
					'extra'      => $extra_check == 'true' ? 1 : 0,
					'extra_qty'  => $extra_quantity,
					'updated_at' => date('Y-m-d H:i:s'),
				);
				$this->db->where('emp_id', $emp_id)->where('off_day', $date)->update('snack_today_off_request', $data);
			}
			echo 'Successfully applied for snack off';
		}
	}

	/* =========================================================================
	   20. SNACK LIST & CRUD (admin/snack_curd/snack_list)
	   ========================================================================= */

	public function snack_list() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$this->check_permission('12103');

		$latest_payment = $this->Snack_curd_model->get_latest_vendor_snack_payment();
		$first_date = (!empty($latest_payment) && !empty($latest_payment->to_date)) ? $latest_payment->to_date : date('Y-m-01');

		$data['first_date']   = $first_date;
		$data['title']        = 'Snack List | ' . $this->Xin_model->site_title();
		$data['breadcrumbs']  = 'Snack List';
		$data['path_url']     = 'snack_curd_snack_list';
		$data['session']      = $session;

		$data['subview'] = $this->load->view("admin/snack_curd/snack_list", $data, true);
		$this->load->view('admin/layout/layout_main', $data);
	}

	public function get_snack_data_list() {
		$data['session'] = $this->session->userdata('username');
		$first_date = $this->input->post('first_date');
		$second_date = $this->input->post('second_date');

		$total_m = $this->Snack_curd_model->chack_snack_employee($first_date, $second_date);
		$data['results'] = $this->Snack_curd_model->get_snack_list($first_date, $second_date);

		$latest_payment = $this->Snack_curd_model->get_latest_vendor_snack_payment();
		$data['last_paid_to_date'] = (!empty($latest_payment) && !empty($latest_payment->to_date)) ? $latest_payment->to_date : null;

		$snack_list_table = $this->load->view('admin/snack_curd/snack_list_table', $data, true);

		$response = [
			'total'            => $total_m,
			'snack_list_table' => $snack_list_table
		];
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($response);
	}

	public function details($snack_id, $date) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}
		$this->check_permission('12103');

		$data['snack']         = $this->Snack_curd_model->get_snack_by_id($snack_id);
		$data['snack_details'] = $this->Snack_curd_model->get_snack_details_by_id($snack_id, $date);
		$data['title']         = 'Snack Details | ' . $this->Xin_model->site_title();
		$data['breadcrumbs']   = 'Snack Details';
		$data['path_url']      = 'snack_curd_snack_list';
		$data['session']       = $session;

		$data['subview'] = $this->load->view("admin/snack_curd/snack_details", $data, true);
		$this->load->view('admin/layout/layout_main', $data);
	}

	public function delete_snack($id) {
		$session = $this->session->userdata('username');
		if (empty($session) || ($session['role_id'] != 1 && $session['role_id'] != 2)) {
			echo json_encode(['status' => false, 'message' => 'Unauthorized']);
			return;
		}

		$snack = $this->db->where('id', $id)->get('snack')->row();
		if (!$snack) {
			echo json_encode(['status' => false, 'message' => 'Record not found']);
			return;
		}

		// Check if payment already completed for this date (locked for everyone)
		$final_snack = $this->db->where('to_date >=', $snack->date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		if (!empty($final_snack)) {
			echo json_encode(['status' => false, 'message' => 'Cannot delete! Payment already completed up to ' . date('d-m-Y', strtotime($final_snack->to_date)) . '.']);
			return;
		}

		$this->Snack_curd_model->delete_snack($id);
		echo json_encode(['status' => true, 'message' => 'Snack record deleted successfully.']);
	}

	public function set_snack_edit_perm() {
		$session = $this->session->userdata('username');
		if (empty($session) || $session['role_id'] != 1) {
			echo 'unauthorized';
			return;
		}
		$id = $this->input->post('id');
		$snack = $this->db->where('id', $id)->get('snack')->row();
		if (!$snack) {
			echo 'not_found';
			return;
		}
		// If payment is completed for this date, permission cannot be granted/toggled
		$final_snack = $this->db->where('to_date >=', $snack->date)->order_by('to_date', 'desc')->get('snack_vendor_pay')->row();
		if (!empty($final_snack)) {
			echo 'locked';
			return;
		}

		$status = $this->input->post('status');
		$if_eidit = ($status == 1) ? 0 : 1;
		$this->db->where('id', $id)->update('snack', ['if_eidit' => $if_eidit]);
		echo 'success';
	}

	public function sethrp() {
		$this->set_snack_edit_perm();
	}

	/* =========================================================================
	   22. COMMON SNACK REPORTS CONTROLLER METHODS
	   ========================================================================= */

	public function snack_reports($excel = null) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$first_date  = $this->input->post('first_date') ? $this->input->post('first_date') : date('Y-m-d');
		$second_date = $this->input->post('second_date') ? $this->input->post('second_date') : $first_date;
		$sql         = $this->input->post('sql');
		$status      = $this->input->post('status') ? (int)$this->input->post('status') : 1;
		$is_all      = (int)$this->input->post('is_all');

		$emp_ids = array();
		if (!empty($sql)) {
			$emp_ids = array_filter(array_map('trim', explode(',', $sql)));
		}

		$data['first_date']   = $first_date;
		$data['second_date']  = $second_date;
		$data['sql']          = $sql;
		$data['status']       = $status;
		$data['is_all']       = $is_all;
		$data['emp_ids']      = $emp_ids;
		$data['snack_master'] = $this->db->where('date', $first_date)->get('snack')->row();

		if ($excel == 1) {
			$data['snack_data'] = $this->Snack_curd_model->get_snack_reports_data($first_date, $second_date);
			$this->load->view('admin/snack_curd/reports/snack_report_cont_exl', $data);
		} else {
			if ($status == 1) {
				$data['snack_data'] = $this->Snack_curd_model->get_snack_reports_data($first_date, $second_date);
				$filter_ids = ($is_all == 1 || empty($emp_ids)) ? array() : $emp_ids;
				$data['snack_details'] = $this->Snack_curd_model->get_snack_details_report($first_date, $second_date, $filter_ids, 1);
				$this->load->view('admin/snack_curd/reports/snack_report_view', $data);
			} elseif ($status == 5) {
				$data['snack_data'] = $this->Snack_curd_model->get_snack_reports_data($first_date, $second_date);
				$data['snack_details'] = $this->Snack_curd_model->get_snack_inactive_report($first_date, $second_date, $emp_ids, $is_all);
				$this->load->view('admin/snack_curd/reports/snack_report_view_absent', $data);
			} elseif ($status == 3) {
				$data['snack_data'] = $this->Snack_curd_model->get_snack_reports_data($first_date, $second_date);
				$this->load->view('admin/snack_curd/reports/snack_report_cont', $data);
			}
		}
	}

	public function snack_conemp($excel = null) {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$first_date  = $this->input->post('first_date') ? $this->input->post('first_date') : date('Y-m-d');
		$second_date = $this->input->post('second_date') ? $this->input->post('second_date') : $first_date;
		$sql         = $this->input->post('sql');
		$status      = $this->input->post('status') ? (int)$this->input->post('status') : 1;

		$emp_ids = array();
		if (!empty($sql)) {
			$emp_ids = array_filter(array_map('trim', explode(',', $sql)));
		}

		$data['first_date']  = $first_date;
		$data['second_date'] = $second_date;
		$data['sql']         = $sql;
		$data['status']      = $status;

		if ($status == 1) {
			$data['all_employees'] = !empty($emp_ids) ? $this->Attendance_model->get_emp_info($emp_ids) : array();
			if ($excel == 1) {
				$this->load->view('admin/snack_curd/reports/snack_con_report_ex', $data);
			} else {
				$this->load->view('admin/snack_curd/reports/snack_con_report', $data);
			}
		} else {
			$guest_res = $this->Snack_curd_model->get_data_date_wise_guest($first_date, $second_date);
			$data['guest_data'] = !empty($guest_res['guest_data']) ? $guest_res['guest_data'] : array();
			$this->load->view('admin/snack_curd/reports/snack_guest_report', $data);
		}
	}

	public function snack_jobcard() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$first_date  = $this->input->post('first_date') ? $this->input->post('first_date') : date('Y-m-d');
		$second_date = $this->input->post('second_date') ? $this->input->post('second_date') : $first_date;
		$sql         = $this->input->post('sql');

		$emp_ids = array();
		if (!empty($sql)) {
			$emp_ids = array_filter(array_map('trim', explode(',', $sql)));
		}

		$data['first_date']    = $first_date;
		$data['second_date']   = $second_date;
		$data['all_employees'] = !empty($emp_ids) ? $this->Attendance_model->get_emp_info($emp_ids) : array();
		$data['company_info']  = $this->Xin_model->get_company_info(1);

		echo $this->load->view('admin/snack_curd/reports/snack_jobcard', $data, true);
	}

	public function snack_daily_summary() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$first_date = $this->input->post('first_date') ? $this->input->post('first_date') : date('Y-m-d');

		$data['date']         = $first_date;
		$data['summary_data'] = $this->Snack_curd_model->get_daily_snack_summary($first_date);

		echo $this->load->view('admin/snack_curd/reports/snack_daily_summary', $data, true);
	}

	public function snack_vendor_payment_report() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$first_date  = $this->input->post('first_date') ? $this->input->post('first_date') : date('Y-m-01');
		$second_date = $this->input->post('second_date') ? $this->input->post('second_date') : date('Y-m-d');

		$data['first_date']  = $first_date;
		$data['second_date'] = $second_date;
		$data['payments']    = $this->Snack_curd_model->get_vendor_snack_payments_list($first_date, $second_date);
		$data['vendors']     = $this->Snack_curd_model->get_vendor_list();

		echo $this->load->view('admin/snack_curd/reports/snack_vendor_pay_report', $data, true);
	}

	public function snack_extra_analysis() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$first_date  = $this->input->post('first_date') ? $this->input->post('first_date') : date('Y-m-01');
		$second_date = $this->input->post('second_date') ? $this->input->post('second_date') : date('Y-m-d');

		$data['first_date']  = $first_date;
		$data['second_date'] = $second_date;
		$data['analysis']    = $this->Snack_curd_model->get_snack_extra_analysis($first_date, $second_date);

		echo $this->load->view('admin/snack_curd/reports/snack_extra_analysis', $data, true);
	}

	public function snack_collection_sheet() {
		$session = $this->session->userdata('username');
		if (empty($session)) {
			redirect('admin/');
		}

		$first_date  = $this->input->post('first_date') ? $this->input->post('first_date') : date('Y-m-01');
		$second_date = $this->input->post('second_date') ? $this->input->post('second_date') : date('Y-m-d');
		$sql         = $this->input->post('sql');

		$emp_ids = array();
		if (!empty($sql)) {
			$emp_ids = array_filter(array_map('trim', explode(',', $sql)));
		}

		$data['first_date']      = $first_date;
		$data['second_date']     = $second_date;
		$data['collection_data'] = $this->Snack_curd_model->get_snack_collection_data($first_date, $second_date, $emp_ids);

		echo $this->load->view('admin/snack_curd/reports/snack_collection_sheet', $data, true);
	}
}


