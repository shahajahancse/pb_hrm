<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Snack_curd_model extends CI_Model {

	public function __construct() {
		parent::__construct();
		$this->load->database();
		$this->ensure_snack_vendor_setting_schema();
	}

	/* 1. Fetch filtered items */
	public function get_items($filters = array(), $limit = NULL, $offset = NULL) {
		$this->db->select('s.*, CONCAT(u.first_name, " ", u.last_name) as creator_name');
		$this->db->from('xin_snack_curd_items s');
		$this->db->join('xin_employees u', 'u.user_id = s.created_by', 'left');
		$this->db->where('s.deleted_at IS NULL');

		if (!empty($filters['search'])) {
			$this->db->like('s.name', $filters['search']);
		}
		if (!empty($filters['name'])) {
			$this->db->like('s.name', $filters['name']);
		}
		if (!empty($filters['category'])) {
			$this->db->where('s.category', $filters['category']);
		}
		if (!empty($filters['unit'])) {
			$this->db->where('s.unit', $filters['unit']);
		}
		if (isset($filters['status']) && $filters['status'] !== '') {
			$this->db->where('s.status', (int)$filters['status']);
		}
		if (!empty($filters['date_from'])) {
			$this->db->where('s.date >=', $filters['date_from']);
		}
		if (!empty($filters['date_to'])) {
			$this->db->where('s.date <=', $filters['date_to']);
		}

		$this->db->order_by('s.date', 'DESC');
		$this->db->order_by('s.id', 'DESC');

		$items = $this->db->get()->result();

		// Attach stock out and available stock calculation
		$stock_outs = array();
		if ($this->db->table_exists('xin_snack_curd_stock_out')) {
			$so_res = $this->db->select('item_name, MAX(item_id) as item_id, SUM(qty) as total_out')
				->group_by('item_name')
				->get('xin_snack_curd_stock_out')->result();
			foreach ($so_res as $so) {
				if (!empty($so->item_id)) {
					$stock_outs['id_' . $so->item_id] = (float)$so->total_out;
				}
				if (!empty($so->item_name)) {
					$stock_outs['name_' . trim(strtolower($so->item_name))] = (float)$so->total_out;
				}
			}
		}

		foreach ($items as &$item) {
			$entered     = (float)$item->amount;
			$out_by_id   = 0;
			if (isset($stock_outs['id_' . $item->id])) {
				$out_by_id = $stock_outs['id_' . $item->id];
			}
			$out_by_name = 0;
			if (isset($stock_outs['name_' . trim(strtolower($item->name))])) {
				$out_by_name = $stock_outs['name_' . trim(strtolower($item->name))];
			}
			$total_out   = max($out_by_id, $out_by_name);
			$item->in_qty = $entered;
			$item->out_qty = $total_out;
			$item->available_stock = max(0, $entered - $total_out);
		}

		return $items;
	}

	/* 2. Count filtered items */
	public function get_items_count($filters = array()) {
		$this->db->from('xin_snack_curd_items s');
		$this->db->where('s.deleted_at IS NULL');

		if (!empty($filters['search'])) {
			$this->db->like('s.name', $filters['search']);
		}
		if (!empty($filters['name'])) {
			$this->db->like('s.name', $filters['name']);
		}
		if (!empty($filters['category'])) {
			$this->db->where('s.category', $filters['category']);
		}
		if (!empty($filters['unit'])) {
			$this->db->where('s.unit', $filters['unit']);
		}
		if (isset($filters['status']) && $filters['status'] !== '') {
			$this->db->where('s.status', (int)$filters['status']);
		}
		if (!empty($filters['date_from'])) {
			$this->db->where('s.date >=', $filters['date_from']);
		}
		if (!empty($filters['date_to'])) {
			$this->db->where('s.date <=', $filters['date_to']);
		}

		return $this->db->count_all_results();
	}

	/* 3. Fetch single item by ID */
	public function get_item_by_id($id) {
		$this->db->select('s.*, CONCAT(uc.first_name, " ", uc.last_name) as creator_name, CONCAT(uu.first_name, " ", uu.last_name) as updater_name');
		$this->db->from('xin_snack_curd_items s');
		$this->db->join('xin_employees uc', 'uc.user_id = s.created_by', 'left');
		$this->db->join('xin_employees uu', 'uu.user_id = s.updated_by', 'left');
		$this->db->where('s.id', $id);
		$this->db->where('s.deleted_at IS NULL');
		$query = $this->db->get();
		return $query->row();
	}

	/* 4. Insert item */
	public function insert_item($data) {
		$this->db->insert('xin_snack_curd_items', $data);
		return $this->db->insert_id();
	}

	/* 5. Update item */
	public function update_item($id, $data) {
		$this->db->where('id', $id);
		return $this->db->update('xin_snack_curd_items', $data);
	}

	/* 6. Soft delete item */
	public function delete_item($id) {
		$this->db->where('id', $id);
		return $this->db->update('xin_snack_curd_items', array(
			'deleted_at' => date('Y-m-d H:i:s')
		));
	}

	/* 7. Get Notification Level Setting */
	public function get_notification_level() {
		if (!$this->db->table_exists('xin_snack_curd_settings')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `xin_snack_curd_settings` (
				`id` INT AUTO_INCREMENT PRIMARY KEY,
				`setting_key` VARCHAR(100) NOT NULL UNIQUE,
				`setting_value` TEXT NULL,
				`updated_at` DATETIME NULL
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

			$this->db->insert('xin_snack_curd_settings', array(
				'setting_key'   => 'notification_level',
				'setting_value' => '5',
				'updated_at'    => date('Y-m-d H:i:s')
			));
			return 5;
		}

		$row = $this->db->where('setting_key', 'notification_level')->get('xin_snack_curd_settings')->row();
		if ($row && is_numeric($row->setting_value)) {
			return (int)$row->setting_value;
		}
		return 5;
	}

	/* 8. Update Notification Level Setting */
	public function update_notification_level($level) {
		$this->get_notification_level(); // Ensure table exists
		$level = max(0, (int)$level);
		$this->db->where('setting_key', 'notification_level');
		$count = $this->db->count_all_results('xin_snack_curd_settings');
		if ($count > 0) {
			$this->db->where('setting_key', 'notification_level');
			return $this->db->update('xin_snack_curd_settings', array(
				'setting_value' => $level,
				'updated_at'    => date('Y-m-d H:i:s')
			));
		} else {
			return $this->db->insert('xin_snack_curd_settings', array(
				'setting_key'   => 'notification_level',
				'setting_value' => $level,
				'updated_at'    => date('Y-m-d H:i:s')
			));
		}
	}

	/* 9. Get Stock Summary: Today Entry, Today Stock Out, Current Stock */
	public function get_stock_summary() {
		$today = date('Y-m-d');

		// 1. Today's Snack Entry
		$r_today_entry = $this->db->select('SUM(amount) as total')
			->where('deleted_at IS NULL')
			->where('date', $today)
			->where('status', 1)
			->where_in('category', array('snack', 'curd', 'entry'))
			->where('amount >', 0)
			->get('xin_snack_curd_items')->row();
		$today_entry = 0.00;
		if ($r_today_entry && $r_today_entry->total) {
			$today_entry = (float)$r_today_entry->total;
		}

		// 2. Today's Stock Out
		$r_today_out = $this->db->select('SUM(ABS(amount)) as total')
			->where('deleted_at IS NULL')
			->where('date', $today)
			->group_start()
				->where_in('category', array('stock_out', 'snack_out', 'curd_out', 'out'))
				->or_where('amount <', 0)
			->group_end()
			->get('xin_snack_curd_items')->row();
		$today_stock_out = 0.00;
		if ($r_today_out && $r_today_out->total) {
			$today_stock_out = (float)$r_today_out->total;
		}

		if ($this->db->table_exists('xin_snack_curd_stock_out')) {
			$r_so_today = $this->db->select('SUM(qty) as total')->where('date', $today)->get('xin_snack_curd_stock_out')->row();
			if ($r_so_today && $r_so_today->total) {
				$today_stock_out += (float)$r_so_today->total;
			}
		}

		// 3. Total Entries All Time
		$r_total_entry = $this->db->select('SUM(amount) as total')
			->where('deleted_at IS NULL')
			->where('status', 1)
			->where_in('category', array('snack', 'curd', 'entry'))
			->where('amount >', 0)
			->get('xin_snack_curd_items')->row();
		$total_entry_all = 0.00;
		if ($r_total_entry && $r_total_entry->total) {
			$total_entry_all = (float)$r_total_entry->total;
		}

		// 4. Total Stock Out All Time
		$r_total_out = $this->db->select('SUM(ABS(amount)) as total')
			->where('deleted_at IS NULL')
			->group_start()
				->where_in('category', array('stock_out', 'snack_out', 'curd_out', 'out'))
				->or_where('amount <', 0)
			->group_end()
			->get('xin_snack_curd_items')->row();
		$total_stock_out_all = 0.00;
		if ($r_total_out && $r_total_out->total) {
			$total_stock_out_all = (float)$r_total_out->total;
		}

		if ($this->db->table_exists('xin_snack_curd_stock_out')) {
			$r_so_all = $this->db->select('SUM(qty) as total')->get('xin_snack_curd_stock_out')->row();
			if ($r_so_all && $r_so_all->total) {
				$total_stock_out_all += (float)$r_so_all->total;
			}
		}

		// 5. Current Stock
		$current_stock = max(0, $total_entry_all - $total_stock_out_all);

		return array(
			'today_entry'     => $today_entry,
			'today_stock_out' => $today_stock_out,
			'current_stock'   => $current_stock
		);
	}

	/* 10. Get Dashboard Summary Statistics */
	public function get_dashboard_counts() {
		$today = date('Y-m-d');
		$first_day_month = date('Y-m-01');
		$last_day_month  = date('Y-m-t');

		// Total Items
		$total_items = $this->db->where('deleted_at IS NULL')->count_all_results('xin_snack_curd_items');

		// Active Items
		$active_items = $this->db->where('deleted_at IS NULL')->where('status', 1)->count_all_results('xin_snack_curd_items');

		// Today's Quantity
		$r_today = $this->db->select('SUM(amount) as total')->where('deleted_at IS NULL')->where('date', $today)->get('xin_snack_curd_items')->row();
		$today_amount = 0.00;
		if ($r_today && $r_today->total) {
			$today_amount = (float)$r_today->total;
		}

		// Current Month Quantity
		$r_month = $this->db->select('SUM(amount) as total')->where('deleted_at IS NULL')->where('date >=', $first_day_month)->where('date <=', $last_day_month)->get('xin_snack_curd_items')->row();
		$month_amount = 0.00;
		if ($r_month && $r_month->total) {
			$month_amount = (float)$r_month->total;
		}

		// Snack Quantity Total
		$r_snack = $this->db->select('SUM(amount) as total')->where('deleted_at IS NULL')->where('category', 'snack')->get('xin_snack_curd_items')->row();
		$snack_quantity = 0.00;
		if ($r_snack && $r_snack->total) {
			$snack_quantity = (float)$r_snack->total;
		}

		// Curd Quantity Total
		$r_curd = $this->db->select('SUM(amount) as total')->where('deleted_at IS NULL')->where('category', 'curd')->get('xin_snack_curd_items')->row();
		$curd_quantity = 0.00;
		if ($r_curd && $r_curd->total) {
			$curd_quantity = (float)$r_curd->total;
		}

		$stock_summary      = $this->get_stock_summary();
		$notification_level = $this->get_notification_level();
		$low_stock_items    = $this->get_low_stock_items();
		$low_stock_count    = count($low_stock_items);

		return array(
			'total_items'        => $total_items,
			'active_items'       => $active_items,
			'today_amount'       => $today_amount,
			'month_amount'       => $month_amount,
			'snack_quantity'     => $snack_quantity,
			'curd_quantity'      => $curd_quantity,
			'today_entry'        => $stock_summary['today_entry'],
			'today_stock_out'    => $stock_summary['today_stock_out'],
			'current_stock'      => $stock_summary['current_stock'],
			'notification_level' => $notification_level,
			'low_stock_count'    => $low_stock_count
		);
	}

	/* 8. Daily Quantity Chart (Date vs Total Amount) */
	public function get_chart_daily_quantity($days = 15) {
		$start_date = date('Y-m-d', strtotime("-{$days} days"));
		$this->db->select('date, SUM(amount) as total_amount');
		$this->db->from('xin_snack_curd_items');
		$this->db->where('deleted_at IS NULL');
		$this->db->where('date >=', $start_date);
		$this->db->group_by('date');
		$this->db->order_by('date', 'ASC');
		return $this->db->get()->result();
	}

	/* 9. Category Distribution Chart (Snack, Curd, Other) */
	public function get_chart_category_distribution() {
		$this->db->select('category, SUM(amount) as total_amount, COUNT(id) as total_items');
		$this->db->from('xin_snack_curd_items');
		$this->db->where('deleted_at IS NULL');
		$this->db->group_by('category');
		return $this->db->get()->result();
	}

	/* 10. Unit-wise Quantity Chart */
	public function get_chart_unit_wise() {
		$this->db->select('unit, SUM(amount) as total_amount, COUNT(id) as total_items');
		$this->db->from('xin_snack_curd_items');
		$this->db->where('deleted_at IS NULL');
		$this->db->group_by('unit');
		$this->db->order_by('total_amount', 'DESC');
		return $this->db->get()->result();
	}

	/* 11. Distinct Units for Filter Dropdown */
	public function get_unique_units() {
		$this->db->select('DISTINCT(unit) as unit');
		$this->db->from('xin_snack_curd_items');
		$this->db->where('deleted_at IS NULL');
		$this->db->order_by('unit', 'ASC');
		$res = $this->db->get()->result();
		$units = array();
		foreach ($res as $r) {
			if (!empty($r->unit)) {
				$units[] = $r->unit;
			}
		}
		return $units;
	}

	/* 12. Report Summary Totals */
	public function get_report_summary($filters = array()) {
		$items = $this->get_items($filters);

		$total_records     = count($items);
		$total_quantity    = 0.00;
		$grand_total_price = 0.00;
		$total_in          = 0.00;
		$total_out         = 0.00;
		$total_stock       = 0.00;

		foreach ($items as $item) {
			$amt = (float)$item->amount;
			$total_quantity += $amt;
			if ($item->total_price > 0) {
				$tp = $item->total_price;
			} else {
				$tp = $item->amount * $item->unit_price;
			}
			$grand_total_price += $tp;

			$in_v = $amt;
			if (isset($item->in_qty)) {
				$in_v = (float)$item->in_qty;
			}
			$out_v = 0;
			if (isset($item->out_qty)) {
				$out_v = (float)$item->out_qty;
			}
			$st_v = max(0, $in_v - $out_v);
			if (isset($item->available_stock)) {
				$st_v = (float)$item->available_stock;
			}

			$total_in += $in_v;
			$total_out += $out_v;
			$total_stock += $st_v;
		}

		return array(
			'total_records'     => $total_records,
			'total_quantity'    => $total_quantity,
			'grand_total_price' => $grand_total_price,
			'total_in'          => $total_in,
			'total_out'         => $total_out,
			'total_stock'       => $total_stock
		);
	}

	/* 13. Insert Stock Out Record */
	public function insert_stock_out($data) {
		if (!$this->db->table_exists('xin_snack_curd_stock_out')) {
			$this->db->query("CREATE TABLE IF NOT EXISTS `xin_snack_curd_stock_out` (
				`id` INT AUTO_INCREMENT PRIMARY KEY,
				`item_id` INT NULL,
				`item_name` VARCHAR(255) NOT NULL,
				`qty` DECIMAL(10,2) NOT NULL,
				`date` DATE NOT NULL,
				`remarks` VARCHAR(255) NULL,
				`created_by` INT NOT NULL,
				`created_at` DATETIME NOT NULL
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;");
		}
		$this->db->insert('xin_snack_curd_stock_out', $data);
		return $this->db->insert_id();
	}

	/* 14. Get Active Items for Stock Out Dropdown with Available Stock */
	public function get_active_items_list() {
		$this->db->select('id, name, amount, unit, order_level');
		$this->db->from('xin_snack_curd_items');
		$this->db->where('deleted_at IS NULL');
		$this->db->where('status', 1);
		$this->db->order_by('name', 'ASC');
		$items = $this->db->get()->result();

		// Fetch all stock out sums grouped by item_name/item_id if table exists
		$stock_outs = array();
		if ($this->db->table_exists('xin_snack_curd_stock_out')) {
			$so_res = $this->db->select('item_name, MAX(item_id) as item_id, SUM(qty) as total_out')
				->group_by('item_name')
				->get('xin_snack_curd_stock_out')->result();
			foreach ($so_res as $so) {
				if (!empty($so->item_id)) {
					$stock_outs['id_' . $so->item_id] = (float)$so->total_out;
				}
				if (!empty($so->item_name)) {
					$stock_outs['name_' . trim(strtolower($so->item_name))] = (float)$so->total_out;
				}
			}
		}

		foreach ($items as &$item) {
			$entered     = (float)$item->amount;
			$out_by_id   = 0;
			if (isset($stock_outs['id_' . $item->id])) {
				$out_by_id = $stock_outs['id_' . $item->id];
			}
			$out_by_name = 0;
			if (isset($stock_outs['name_' . trim(strtolower($item->name))])) {
				$out_by_name = $stock_outs['name_' . trim(strtolower($item->name))];
			}
			$total_out   = max($out_by_id, $out_by_name);
			$item->available_stock = max(0, $entered - $total_out);
		}

		return $items;
	}

	/* 15. Get Low Stock Items List (where available_stock <= order_level) */
	public function get_low_stock_items() {
		$items = $this->get_active_items_list();
		$low_stock = array();
		foreach ($items as $item) {
			$order_lvl = 5;
			if (isset($item->order_level) && is_numeric($item->order_level)) {
				$order_lvl = (int)$item->order_level;
			}
			$avail_st = 0;
			if (isset($item->available_stock)) {
				$avail_st = (float)$item->available_stock;
			}
			if ($avail_st <= $order_lvl) {
				$low_stock[] = $item;
			}
		}
		return $low_stock;
	}

	/* =========================================================================
	   16. SNACK VENDOR SETTING (snack_vendor_setting)
	   ========================================================================= */

	/**
	 * Auto check & add snack_name column to snack_vendor_setting and snack_vendor_meals tables if not exists.
	 * Ensures live server automatically runs the migration when accessed without manual SQL.
	 */
	public function ensure_snack_vendor_setting_schema() {
		static $checked = false;
		if ($checked) {
			return;
		}
		$checked = true;
		if ($this->db->table_exists('snack_vendor_setting')) {
			if (!$this->db->field_exists('snack_name', 'snack_vendor_setting')) {
				$this->db->query("ALTER TABLE `snack_vendor_setting` ADD COLUMN `snack_name` VARCHAR(127) NULL DEFAULT NULL AFTER `day_name`");
			}
		}
		if ($this->db->table_exists('snack_vendor_meals')) {
			if (!$this->db->field_exists('snack_name', 'snack_vendor_meals')) {
				$this->db->query("ALTER TABLE `snack_vendor_meals` ADD COLUMN `snack_name` VARCHAR(127) NULL DEFAULT NULL AFTER `date`");
			}
		}
	}

	public function get_snack_settings() {
		$this->ensure_snack_vendor_setting_schema();
		return $this->db->order_by('date', 'DESC')->order_by('id', 'DESC')->get('snack_vendor_setting')->result();
	}

	public function get_snack_setting_by_id($id) {
		return $this->db->where('id', $id)->get('snack_vendor_setting')->row();
	}

	public function get_snack_rate($date = null) {
		$setting = $this->get_setting_by_date($date);
		$rate = (!empty($setting) && isset($setting->amount)) ? (float)$setting->amount : 0.00;
		return ($rate > 0) ? $rate : 15.00;
	}

	public function get_setting_by_date($date = null) {
		if (empty($date)) {
			$date = date('Y-m-d');
		} else {
			$date = date('Y-m-d', strtotime($date));
		}
		$day_name = date('l', strtotime($date));

		// 1. Active setting for this specific day on or before date
		$setting = $this->db->where('date <=', $date)
			->where('status', 1)
			->where('day_name', $day_name)
			->order_by('date', 'DESC')
			->order_by('id', 'DESC')
			->get('snack_vendor_setting')->row();

		// 2. Active setting for this specific day (any date)
		if (empty($setting)) {
			$setting = $this->db->where('status', 1)
				->where('day_name', $day_name)
				->order_by('date', 'DESC')
				->order_by('id', 'DESC')
				->get('snack_vendor_setting')->row();
		}

		// 3. Active setting for 'All Days' on or before date
		if (empty($setting)) {
			$setting = $this->db->where('date <=', $date)
				->where('status', 1)
				->group_start()
					->where('day_name', 'All Days')
					->or_where('day_name IS NULL')
					->or_where('day_name', '')
				->group_end()
				->order_by('date', 'DESC')
				->order_by('id', 'DESC')
				->get('snack_vendor_setting')->row();
		}

		// 4. Active setting for 'All Days' (any date)
		if (empty($setting)) {
			$setting = $this->db->where('status', 1)
				->group_start()
					->where('day_name', 'All Days')
					->or_where('day_name IS NULL')
					->or_where('day_name', '')
				->group_end()
				->order_by('date', 'DESC')
				->order_by('id', 'DESC')
				->get('snack_vendor_setting')->row();
		}

		// 5. Any active setting
		if (empty($setting)) {
			$setting = $this->db->where('status', 1)
				->order_by('date', 'DESC')
				->order_by('id', 'DESC')
				->get('snack_vendor_setting')->row();
		}

		// 6. Fallback to latest
		if (empty($setting)) {
			$setting = $this->db->order_by('date', 'DESC')
				->order_by('id', 'DESC')
				->get('snack_vendor_setting')->row();
		}

		return $setting;
	}

	public function save_snack_setting($data, $id = null) {
		$this->ensure_snack_vendor_setting_schema();
		if (!empty($id)) {
			$this->db->where('id', $id);
			return $this->db->update('snack_vendor_setting', $data);
		} else {
			return $this->db->insert('snack_vendor_setting', $data);
		}
	}

	public function activate_snack_setting($id) {
		$this->db->where('id', $id);
		return $this->db->update('snack_vendor_setting', array('status' => 1));
	}

	public function delete_snack_setting($id) {
		$this->db->where('id', $id);
		return $this->db->delete('snack_vendor_setting');
	}

	/* =========================================================================
	   17. SNACK VENDOR MEALS (snack_vendor_meals)
	   ========================================================================= */

	public function get_vendor_list() {
		return $this->db->order_by('id', 'ASC')->get('lunch_vendor_list')->result();
	}

	public function get_vendor_snack_meals($first_date = null, $second_date = null) {
		if (!empty($first_date)) {
			$this->db->where('date >=', $first_date);
		}
		if (!empty($second_date)) {
			$this->db->where('date <=', $second_date);
		}
		$this->db->order_by('date', 'DESC');
		$this->db->order_by('id', 'DESC');
		return $this->db->get('snack_vendor_meals')->result();
	}

	public function get_vendor_snack_meals_summary($first_date = null, $second_date = null) {
		$this->db->select('SUM(qty) as total_qty, SUM(total_amt) as total_amt, 
		                   SUM(vendor_one_qty) as vendor_one_qty, SUM(vendor_one_amt) as vendor_one_amt, 
		                   SUM(vendor_two_qty) as vendor_two_qty, SUM(vendor_two_amt) as vendor_two_amt');
		if (!empty($first_date)) {
			$this->db->where('date >=', $first_date);
		}
		if (!empty($second_date)) {
			$this->db->where('date <=', $second_date);
		}
		$row = $this->db->get('snack_vendor_meals')->row();
		return array(
			'total_qty'      => (!empty($row) && $row->total_qty) ? (int)$row->total_qty : 0,
			'total_amt'      => (!empty($row) && $row->total_amt) ? (float)$row->total_amt : 0.00,
			'vendor_one_qty' => (!empty($row) && $row->vendor_one_qty) ? (int)$row->vendor_one_qty : 0,
			'vendor_one_amt' => (!empty($row) && $row->vendor_one_amt) ? (float)$row->vendor_one_amt : 0.00,
			'vendor_two_qty' => (!empty($row) && $row->vendor_two_qty) ? (int)$row->vendor_two_qty : 0,
			'vendor_two_amt' => (!empty($row) && $row->vendor_two_amt) ? (float)$row->vendor_two_amt : 0.00
		);
	}

	public function get_vendor_snack_meal_by_id($id) {
		return $this->db->where('id', $id)->get('snack_vendor_meals')->row();
	}

	public function save_vendor_snack_meal($data, $id = null) {
		$this->ensure_snack_vendor_setting_schema();
		if (!empty($id)) {
			$this->db->where('id', $id);
			return $this->db->update('snack_vendor_meals', $data);
		} else {
			return $this->db->insert('snack_vendor_meals', $data);
		}
	}

	public function delete_vendor_snack_meal($id) {
		$this->db->where('id', $id);
		return $this->db->delete('snack_vendor_meals');
	}

	public function check_snack_meals_between($from_date, $to_date) {
		$this->db->select('SUM(qty) as total_qty, SUM(total_amt) as total_amt,
		                   SUM(vendor_one_qty) as vendor_one_qty, SUM(vendor_one_amt) as vendor_one_amt,
		                   SUM(vendor_two_qty) as vendor_two_qty, SUM(vendor_two_amt) as vendor_two_amt');
		$this->db->where('date >=', $from_date);
		$this->db->where('date <=', $to_date);
		$row = $this->db->get('snack_vendor_meals')->row();
		return array(
			'total_qty'      => (!empty($row) && $row->total_qty) ? (int)$row->total_qty : 0,
			'total_amt'      => (!empty($row) && $row->total_amt) ? (float)$row->total_amt : 0.00,
			'vendor_one_qty' => (!empty($row) && $row->vendor_one_qty) ? (int)$row->vendor_one_qty : 0,
			'vendor_one_amt' => (!empty($row) && $row->vendor_one_amt) ? (float)$row->vendor_one_amt : 0.00,
			'vendor_two_qty' => (!empty($row) && $row->vendor_two_qty) ? (int)$row->vendor_two_qty : 0,
			'vendor_two_amt' => (!empty($row) && $row->vendor_two_amt) ? (float)$row->vendor_two_amt : 0.00
		);
	}

	/* =========================================================================
	   18. SNACK VENDOR PAY (snack_vendor_pay)
	   ========================================================================= */

	public function get_vendor_snack_payments() {
		return $this->db->order_by('id', 'DESC')->get('snack_vendor_pay')->result();
	}

	public function get_latest_vendor_snack_payment() {
		return $this->db->order_by('id', 'DESC')->get('snack_vendor_pay', 1)->row();
	}

	public function get_last_payment_date() {
		$row = $this->db->order_by('to_date', 'DESC')->order_by('id', 'DESC')->get('snack_vendor_pay', 1)->row();
		return (!empty($row) && !empty($row->to_date)) ? $row->to_date : null;
	}

	public function get_vendor_snack_payment_by_id($id) {
		return $this->db->where('id', $id)->get('snack_vendor_pay')->row();
	}

	public function save_vendor_snack_payment($data, $id = null) {
		if (!empty($id)) {
			$this->db->where('id', $id);
			return $this->db->update('snack_vendor_pay', $data);
		} else {
			return $this->db->insert('snack_vendor_pay', $data);
		}
	}

	public function delete_vendor_snack_payment($id) {
		$this->db->where('id', $id);
		return $this->db->delete('snack_vendor_pay');
	}

	/* =========================================================================
	   19. TODAY SNACK & EMPLOYEE SNACK (snack, snack_details, snack_today_off_request)
	   ========================================================================= */

	public function getOnOffMeal($emp_id, $date) {
		$meal = $this->db->where('emp_id', $emp_id)->where('off_day', $date)->where('status', 2)->get('snack_today_off_request')->row();
		if (!empty($meal)) {
			return array(
				'meal_qty' => $meal->extra_qty,
				'status'   => true
			);
		} else {
			return array(
				'meal_qty' => 0,
				'status'   => false
			);
		}
	}

	public function get_payment_status($emp_id, $date) {
		// Snack payment status - currently 1 (paid/clear)
		return 1;
	}

	public function get_snack_info($status, $date) {
		$this->db->select('
				u.user_id as emp_id,
				u.first_name,
				u.status,
				u.last_name,
				at.hr_status as p_stutus,
				at.clock_in,
				at.attendance_status,
				at.status as at_status,
				at.early_out_created_at,
				at.extra_ap
			');
		$this->db->from('xin_employees as u');
		$this->db->join('xin_attendance_time as at', 'u.user_id = at.employee_id AND at.attendance_date = "' . $date . '"', 'left');
		$this->db->where('u.user_role_id', 3);
		$this->db->where_in('u.status', array(1, 4, 5));
		$this->db->distinct();
		$data = $this->db->order_by('at.hr_status', 'DESC')->order_by('u.user_id', 'ASC')->get()->result();

		// Check resigned / left employees
		foreach ($data as $k => $r) {
			if ($r->status == 2 || $r->status == 3) {
				$this->db->select('effective_date');
				$this->db->from('xin_employee_left_resign');
				$this->db->where('emp_id', $r->emp_id);
				$resign_data = $this->db->get()->row();
				if ($resign_data && $resign_data->effective_date <= $date) {
					unset($data[$k]);
				}
			}
		}

		// Exclude Absent and Leave employees (Absent and leave employee akhane asbe na)
		foreach ($data as $k => $row) {
			$p_st     = strtolower(trim((string)$row->p_stutus));
			$att_st   = strtolower(trim((string)$row->attendance_status));
			$at_st    = strtolower(trim((string)$row->at_status));
			$early_st = strtolower(trim((string)$row->early_out_created_at));
			$extra_ap = strtolower(trim((string)$row->extra_ap));

			// 1. Check Leave from xin_attendance_time
			$is_leave = (
				strpos($p_st, 'leave') !== false
				|| strpos($att_st, 'leave') !== false
				|| strpos($at_st, 'leave') !== false
				|| strpos($early_st, 'leave') !== false
				|| $at_st === 'halfday'
				|| $early_st === 'hleave'
			);

			// 2. Check Present from xin_attendance_time
			$has_clock_in = (!empty($row->clock_in) && $row->clock_in != '00:00:00');
			$is_present   = (
				!$is_leave
				&& $p_st !== 'absent'
				&& (
					$has_clock_in
					|| $p_st === 'present'
					|| $p_st === '1'
					|| $early_st === 'present'
					|| $att_st === 'present'
					|| $extra_ap === 'present'
				)
			);

			// If editing an existing snack record, keep employees who already had meal_amount > 0
			$has_saved_snack = false;
			if ($status == true) {
				$saved_snack = $this->db->where('date', $date)->where('emp_id', $row->emp_id)->get('snack_details')->row();
				if (!empty($saved_snack) && (int)$saved_snack->meal_amount > 0) {
					$has_saved_snack = true;
				}
			}

			// Exclude Absent and Leave employees
			if (($is_leave || !$is_present) && !$has_saved_snack) {
				unset($data[$k]);
				continue;
			}

			// Set clean Present display status
			$data[$k]->p_stutus = 'Present';
		}

		$data = array_values($data);

		// Check if individual snack off request exists
		foreach ($data as $key => $row) {
			$off_req = $this->db->where('emp_id', $row->emp_id)->where('off_day', $date)->get('snack_today_off_request')->row();
			$data[$key]->today_snackOff = (!empty($off_req) && $off_req->status == 1) ? 1 : 0;
			$data[$key]->today_lunchOff = $data[$key]->today_snackOff; // for template compatibility
		}

		if ($status == true) {
			foreach ($data as $key => $row) {
				$this->db->select('snack_id, meal_amount, comment');
				$this->db->from('snack_details')->where('date', $date)->where('emp_id', $row->emp_id);
				$data2 = $this->db->get()->row();
				@$data[$key]->meal_amount = (!empty($data2) && isset($data2->meal_amount)) ? $data2->meal_amount : null;
				@$data[$key]->comment = (!empty($data2) && isset($data2->comment)) ? $data2->comment : '';
				@$data[$key]->snack_id = (!empty($data2) && isset($data2->snack_id)) ? $data2->snack_id : null;
			}
		}
		return array_values($data);
	}

	public function chack_snack_employee($first_date, $second_date) {
		$this->db->select('*');
		$this->db->where('date >=', $first_date);
		$this->db->where('date <=', $second_date);
		$data = $this->db->get('snack')->result();

		$total_m = 0;
		$total_emp_m = 0;
		$total_emp_cost = 0;
		$total_ge_m = 0;
		$total_ge_cost = 0;
		$total_cost = 0;

		if (!empty($data)) {
			foreach ($data as $m) {
				$total_m += (int)$m->total_m;
				$total_emp_m += (int)$m->emp_m;
				$total_emp_cost += (float)$m->emp_cost;
				$total_ge_m += (int)$m->guest_m;
				$total_ge_cost += (float)$m->guest_cost;
				$total_cost += (float)$m->total_cost;
			}
		}

		return [
			'total_m'        => $total_m,
			'total_emp_m'    => $total_emp_m,
			'total_emp_cost' => $total_emp_cost,
			'total_ge_m'     => $total_ge_m,
			'total_ge_cost'  => $total_ge_cost,
			'total_cost'     => $total_cost,
			'first_date'     => $first_date,
			'second_date'    => $second_date
		];
	}

	public function get_snack_list($first_date = null, $second_date = null) {
		if (!empty($first_date)) {
			$this->db->where('date >=', $first_date);
		}
		if (!empty($second_date)) {
			$this->db->where('date <=', $second_date);
		}
		return $this->db->order_by('date', 'DESC')->get('snack')->result();
	}

	public function get_snack_by_id($id) {
		return $this->db->where('id', $id)->get('snack')->row();
	}

	public function get_snack_details_by_id($snack_id, $date) {
		$this->db->select('snack_details.id, snack_details.snack_id, snack_details.meal_amount, snack_details.p_stutus, snack_details.comment, snack_details.date, xin_employees.first_name, xin_employees.last_name');
		$this->db->from('snack_details');
		$this->db->join('xin_employees', 'xin_employees.user_id = snack_details.emp_id');
		$this->db->where('snack_details.snack_id', $snack_id);
		$this->db->where('snack_details.date', $date);
		return $this->db->get()->result();
	}

	public function delete_snack($id) {
		$this->db->where('snack_id', $id)->delete('snack_details');
		$this->db->where('id', $id)->delete('snack');
		return true;
	}

	/* =========================================================================
	   21. SNACK COMMON REPORTS MODEL METHODS
	   ========================================================================= */

	public function get_snack_reports_data($first_date, $second_date) {
		$this->db->select('s.*, svm.snack_name');
		$this->db->from('snack s');
		$this->db->join('snack_vendor_meals svm', 'svm.date = s.date', 'left');
		$this->db->where('s.date >=', $first_date);
		$this->db->where('s.date <=', $second_date);
		$this->db->order_by('s.date', 'ASC');
		return $this->db->get()->result();
	}

	public function get_snack_details_report($first_date, $second_date, $emp_ids = array(), $status = 1) {
		$this->db->select('sd.id, sd.emp_id, sd.snack_id, sd.meal_amount, 
		                   COALESCE(NULLIF(sd.p_stutus, ""), at.hr_status, at.attendance_status, "Present") as p_stutus, 
		                   sd.comment, sd.date, 
		                   xe.first_name, xe.last_name, xe.employee_id, 
		                   xd.department_name, xdg.designation_name,
		                   COALESCE(s.rate, 15.00) as rate, s.total_cost,
		                   svm.snack_name');
		$this->db->from('snack_details sd');
		$this->db->join('xin_employees xe', 'xe.user_id = sd.emp_id', 'left');
		$this->db->join('xin_departments xd', 'xd.department_id = xe.department_id', 'left');
		$this->db->join('xin_designations xdg', 'xdg.designation_id = xe.designation_id', 'left');
		$this->db->join('snack s', 's.id = sd.snack_id', 'left');
		$this->db->join('snack_vendor_meals svm', 'svm.date = sd.date', 'left');
		$this->db->join('xin_attendance_time at', 'at.employee_id = sd.emp_id AND at.attendance_date = sd.date', 'left');

		if (!empty($emp_ids)) {
			$this->db->where_in('sd.emp_id', $emp_ids);
		}
		$this->db->where('sd.date >=', $first_date);
		$this->db->where('sd.date <=', $second_date);

		if ($status == 1) {
			$this->db->where('sd.meal_amount >', 0);
		} elseif ($status == 5) {
			$this->db->where('sd.meal_amount <=', 0);
		}

		$this->db->order_by('sd.date', 'ASC');
		$this->db->order_by('xe.employee_id', 'ASC');
		return $this->db->get()->result();
	}

	public function get_snack_inactive_report($first_date, $second_date, $emp_ids = array(), $is_all = 0) {
		$this->db->select('xe.user_id as emp_id, xe.employee_id, xe.first_name, xe.last_name, 
		                   xd.department_name, xdg.designation_name, 
		                   COALESCE(at.hr_status, at.attendance_status, "Absent / Off") as p_stutus, 
		                   at.attendance_status,
		                   s_off.remark as off_comment');
		$this->db->from('xin_employees xe');
		$this->db->join('xin_departments xd', 'xd.department_id = xe.department_id', 'left');
		$this->db->join('xin_designations xdg', 'xdg.designation_id = xe.designation_id', 'left');
		$this->db->join('xin_attendance_time at', 'at.employee_id = xe.user_id AND at.attendance_date = "' . $first_date . '"', 'left');
		$this->db->join('snack_today_off_request s_off', 's_off.emp_id = xe.user_id AND s_off.off_day = "' . $first_date . '" AND s_off.status = 1', 'left');
		$this->db->join('snack_details sd', 'sd.emp_id = xe.user_id AND sd.date = "' . $first_date . '" AND sd.meal_amount > 0', 'left');

		if (!empty($emp_ids)) {
			$this->db->where_in('xe.user_id', $emp_ids);
		} else {
			$this->db->where_in('xe.status', array(1, 4, 5));
			$this->db->where('xe.company_id', 1);
			$this->db->where('xe.user_role_id', 3);
		}

		$this->db->where('sd.id IS NULL');
		$this->db->order_by('xe.employee_id', 'ASC');
		return $this->db->get()->result();
	}

	public function get_data_date_wise($first_date, $second_date, $emp_id) {
		$first_date = date("Y-m-d", strtotime($first_date));
		$second_date = date("Y-m-d", strtotime($second_date));

		$this->db->select('sd.*, s.rate');
		$this->db->from('snack_details sd');
		$this->db->join('snack s', 's.id = sd.snack_id', 'left');
		$this->db->where('sd.emp_id', $emp_id);
		$this->db->where('sd.date >=', $first_date);
		$this->db->where('sd.date <=', $second_date);
		$this->db->order_by('sd.date', 'ASC');
		$query = $this->db->get()->result();

		return array('emp_data' => $query);
	}

	public function get_data_date_wise_guest($first_date, $second_date) {
		$first_date = date("Y-m-d", strtotime($first_date));
		$second_date = date("Y-m-d", strtotime($second_date));

		$this->db->select('s.*, svm.snack_name');
		$this->db->from('snack s');
		$this->db->join('snack_vendor_meals svm', 'svm.date = s.date', 'left');
		$this->db->where('s.date >=', $first_date);
		$this->db->where('s.date <=', $second_date);
		$this->db->where('s.guest_m >', 0);
		$this->db->order_by('s.date', 'ASC');
		$query = $this->db->get()->result();

		return array('guest_data' => $query);
	}

	public function get_daily_snack_summary($date) {
		$this->db->where('date', $date);
		$snack = $this->db->get('snack')->row();

		$this->db->select('COUNT(DISTINCT emp_id) as active_emp_count');
		$this->db->where('date', $date);
		$this->db->where('meal_amount >', 0);
		$emp_row = $this->db->get('snack_details')->row();

		$vendor_meal = $this->db->where('date', $date)->get('snack_vendor_meals')->row();
		$setting_meal = $this->get_setting_by_date($date);
		$snack_name = !empty($vendor_meal->snack_name) ? $vendor_meal->snack_name : (!empty($setting_meal->snack_name) ? $setting_meal->snack_name : '');

		return array(
			'snack'            => $snack,
			'snack_name'       => $snack_name,
			'active_emp_count' => (!empty($emp_row) && $emp_row->active_emp_count) ? (int)$emp_row->active_emp_count : 0
		);
	}

	public function get_vendor_snack_payments_list($first_date = null, $second_date = null) {
		if (!empty($first_date)) {
			$this->db->where('date >=', $first_date);
		}
		if (!empty($second_date)) {
			$this->db->where('date <=', $second_date);
		}
		$this->db->order_by('date', 'DESC');
		$this->db->order_by('id', 'DESC');
		return $this->db->get('snack_vendor_pay')->result();
	}

	public function get_snack_collection_data($first_date, $second_date, $emp_ids = array()) {
		$this->db->select('sd.emp_id, xe.first_name, xe.last_name, xe.employee_id, 
		                   xd.department_name, xdg.designation_name,
		                   COUNT(CASE WHEN sd.meal_amount > 0 THEN 1 END) as total_days,
		                   SUM(sd.meal_amount) as total_snacks,
		                   AVG(s.rate) as avg_rate');
		$this->db->from('snack_details sd');
		$this->db->join('xin_employees xe', 'xe.user_id = sd.emp_id', 'left');
		$this->db->join('xin_departments xd', 'xd.department_id = xe.department_id', 'left');
		$this->db->join('xin_designations xdg', 'xdg.designation_id = xe.designation_id', 'left');
		$this->db->join('snack s', 's.id = sd.snack_id', 'left');
		if (!empty($emp_ids)) {
			$this->db->where_in('sd.emp_id', $emp_ids);
		}
		$this->db->where('sd.date >=', $first_date);
		$this->db->where('sd.date <=', $second_date);
		$this->db->group_by('sd.emp_id');
		$this->db->order_by('xe.employee_id', 'ASC');
		return $this->db->get()->result();
	}

	public function get_snack_extra_analysis($first_date, $second_date) {
		$this->db->select('s.*, svm.snack_name');
		$this->db->from('snack s');
		$this->db->join('snack_vendor_meals svm', 'svm.date = s.date', 'left');
		$this->db->where('s.date >=', $first_date);
		$this->db->where('s.date <=', $second_date);
		$this->db->order_by('s.date', 'ASC');
		$records = $this->db->get()->result();

		$tot_emp_snacks   = 0;
		$tot_guest_snacks = 0;
		$tot_snacks       = 0;
		$tot_emp_cost     = 0;
		$tot_guest_cost   = 0;
		$tot_cost         = 0;

		foreach ($records as $r) {
			$tot_emp_snacks   += (int)$r->emp_m;
			$tot_guest_snacks += (int)$r->guest_m;
			$tot_snacks       += (int)$r->total_m;
			$tot_emp_cost     += (float)$r->emp_cost;
			$tot_guest_cost   += (float)$r->guest_cost;
			$tot_cost         += (float)$r->total_cost;
		}

		$total_days = count($records);
		$extra_percent = ($tot_snacks > 0) ? round(($tot_guest_snacks / $tot_snacks) * 100, 1) : 0;
		$avg_extra_per_day = ($total_days > 0) ? round($tot_guest_snacks / $total_days, 1) : 0;
		$avg_emp_per_day = ($total_days > 0) ? round($tot_emp_snacks / $total_days, 1) : 0;

		return array(
			'records'           => $records,
			'tot_emp_snacks'    => $tot_emp_snacks,
			'tot_guest_snacks'  => $tot_guest_snacks,
			'tot_snacks'        => $tot_snacks,
			'tot_emp_cost'      => $tot_emp_cost,
			'tot_guest_cost'    => $tot_guest_cost,
			'tot_cost'          => $tot_cost,
			'total_days'        => $total_days,
			'extra_percent'     => $extra_percent,
			'avg_extra_per_day' => $avg_extra_per_day,
			'avg_emp_per_day'   => $avg_emp_per_day
		);
	}

	/* =========================================================================
	   22. REST API HELPER METHODS (EMPLOYEE+GUEST, VENDOR MEALS, PAYMENTS)
	   ========================================================================= */

	public function get_api_employee_guest_entries($filters = array()) {
		$from_date   = !empty($filters['from_date']) ? date('Y-m-d', strtotime($filters['from_date'])) : (!empty($filters['first_date']) ? date('Y-m-d', strtotime($filters['first_date'])) : null);
		$to_date     = !empty($filters['to_date']) ? date('Y-m-d', strtotime($filters['to_date'])) : (!empty($filters['second_date']) ? date('Y-m-d', strtotime($filters['second_date'])) : null);
		$type        = !empty($filters['type']) ? strtolower($filters['type']) : 'all'; // all, employee, guest, continue
		$emp_ids     = array();

		$emp_val = !empty($filters['employee_id']) ? $filters['employee_id'] : (!empty($filters['emp_id']) ? $filters['emp_id'] : (!empty($filters['emp_ids']) ? $filters['emp_ids'] : null));
		if (!empty($emp_val)) {
			if (is_array($emp_val)) {
				$emp_ids = $emp_val;
			} else {
				$emp_ids = array_filter(array_map('trim', explode(',', $emp_val)));
			}
		}

		// 1. Continuous Snack Report (Daily Summary from `snack` table, matching Continuous Report)
		$this->db->select('*');
		$this->db->from('snack');
		if (!empty($from_date)) {
			$this->db->where('date >=', $from_date);
		}
		if (!empty($to_date)) {
			$this->db->where('date <=', $to_date);
		}
		$this->db->order_by('date', 'DESC');
		$snack_master_rows = $this->db->get()->result();

		$continue_report = array();
		$c_sl = 1;
		$tot_c_emp_m      = 0;
		$tot_c_guest_m    = 0;
		$tot_c_all_m      = 0;
		$tot_c_emp_cost   = 0;
		$tot_c_guest_cost = 0;
		$tot_c_all_cost   = 0;

		foreach ($snack_master_rows as $srow) {
			$tot_c_emp_m      += (int)$srow->emp_m;
			$tot_c_guest_m    += (int)$srow->guest_m;
			$tot_c_all_m      += (int)$srow->total_m;
			$tot_c_emp_cost   += (float)$srow->emp_cost;
			$tot_c_guest_cost += (float)$srow->guest_cost;
			$tot_c_all_cost   += (float)$srow->total_cost;

			$continue_report[] = array(
				'sl'             => $c_sl++,
				'id'             => (int)$srow->id,
				'date'           => $srow->date,
				'date_formatted' => date('d-m-Y', strtotime($srow->date)),
				'day'            => date('l', strtotime($srow->date)),
				'emp_snacks'     => (int)$srow->emp_m,
				'emp_m'          => (int)$srow->emp_m,
				'guest_snacks'   => (int)$srow->guest_m,
				'guest_m'        => (int)$srow->guest_m,
				'total_snacks'   => (int)$srow->total_m,
				'total_m'        => (int)$srow->total_m,
				'rate'           => (float)$srow->rate,
				'emp_cost'       => (float)$srow->emp_cost,
				'guest_cost'     => (float)$srow->guest_cost,
				'total_cost'     => (float)$srow->total_cost,
				'remarks'        => $srow->bigcomment ? $srow->bigcomment : '',
				'guest_remarks'  => $srow->guest_ref_comment ? $srow->guest_ref_comment : '',
			);
		}

		// 2. Itemized Employee Entries
		$employee_entries = array();
		$emp_ids_set      = array();
		if ($type === 'all' || $type === 'employee') {
			$this->db->select('sd.id, sd.date, sd.emp_id, sd.meal_amount, sd.p_stutus, sd.comment,
			                   COALESCE(s.rate, 15.00) as rate,
			                   (sd.meal_amount * COALESCE(s.rate, 15.00)) as amount,
			                   xe.first_name, xe.last_name, xe.employee_id as employee_code,
			                   xe.contact_no, xe.email,
			                   xd.department_name, xdg.designation_name');
			$this->db->from('snack_details sd');
			$this->db->join('xin_employees xe', 'xe.user_id = sd.emp_id', 'left');
			$this->db->join('xin_departments xd', 'xd.department_id = xe.department_id', 'left');
			$this->db->join('xin_designations xdg', 'xdg.designation_id = xe.designation_id', 'left');
			$this->db->join('snack s', 's.id = sd.snack_id', 'left');

			if (!empty($from_date)) {
				$this->db->where('sd.date >=', $from_date);
			}
			if (!empty($to_date)) {
				$this->db->where('sd.date <=', $to_date);
			}
			$this->db->where('sd.meal_amount >', 0);

			if (!empty($emp_ids)) {
				$this->db->where_in('sd.emp_id', $emp_ids);
			}

			$this->db->order_by('sd.date', 'DESC');
			$this->db->order_by('xe.employee_id', 'ASC');

			$raw_emp = $this->db->get()->result();
			$e_sl = 1;
			foreach ($raw_emp as $erow) {
				$emp_ids_set[$erow->emp_id] = true;
				$employee_entries[] = array(
					'sl'               => $e_sl++,
					'id'               => (int)$erow->id,
					'date'             => $erow->date,
					'date_formatted'   => date('d-m-Y', strtotime($erow->date)),
					'day'              => date('l', strtotime($erow->date)),
					'emp_id'           => (int)$erow->emp_id,
					'employee_code'    => $erow->employee_code,
					'name'             => trim($erow->first_name . ' ' . $erow->last_name),
					'first_name'       => $erow->first_name,
					'last_name'        => $erow->last_name,
					'department_name'  => $erow->department_name,
					'designation_name' => $erow->designation_name,
					'meal_amount'      => (int)$erow->meal_amount,
					'snack_qty'        => (int)$erow->meal_amount,
					'rate'             => (float)$erow->rate,
					'amount'           => (float)$erow->amount,
					'cost'             => (float)$erow->amount,
					'comment'          => $erow->comment ? $erow->comment : '',
				);
			}
		}

		// 3. Itemized Guest Entries
		$guest_entries = array();
		if ($type === 'all' || $type === 'guest') {
			$this->db->select('id, date, guest_m, rate, guest_cost, guest_ref_comment, bigcomment');
			$this->db->from('snack');
			if (!empty($from_date)) {
				$this->db->where('date >=', $from_date);
			}
			if (!empty($to_date)) {
				$this->db->where('date <=', $to_date);
			}
			$this->db->where('guest_m >', 0);
			$this->db->order_by('date', 'DESC');
			$raw_guest = $this->db->get()->result();
			$g_sl = 1;
			foreach ($raw_guest as $grow) {
				$guest_entries[] = array(
					'sl'                => $g_sl++,
					'id'                => (int)$grow->id,
					'date'              => $grow->date,
					'date_formatted'    => date('d-m-Y', strtotime($grow->date)),
					'day'               => date('l', strtotime($grow->date)),
					'guest_meal'        => (int)$grow->guest_m,
					'guest_snacks'      => (int)$grow->guest_m,
					'rate'              => (float)$grow->rate,
					'guest_cost'        => (float)$grow->guest_cost,
					'guest_ref_comment' => $grow->guest_ref_comment ? $grow->guest_ref_comment : '',
					'remarks'           => $grow->bigcomment ? $grow->bigcomment : '',
				);
			}
		}

		return array(
			'summary' => array(
				'from_date'             => $from_date,
				'to_date'               => $to_date,
				'first_date'           => $from_date,
				'second_date'          => $to_date,
				'total_days'            => count($snack_master_rows),
				'total_employee_snacks' => $tot_c_emp_m,
				'total_emp_m'           => $tot_c_emp_m,
				'total_guest_snacks'    => $tot_c_guest_m,
				'total_guest_m'         => $tot_c_guest_m,
				'grand_total_snacks'    => $tot_c_all_m,
				'total_all_m'           => $tot_c_all_m,
				'total_employee_cost'   => round($tot_c_emp_cost, 2),
				'total_emp_cost'        => round($tot_c_emp_cost, 2),
				'total_guest_cost'      => round($tot_c_guest_cost, 2),
				'grand_total_cost'      => round($tot_c_all_cost, 2),
				'total_all_cost'        => round($tot_c_all_cost, 2),
				'total_employees_count' => count($emp_ids_set),
			),
			'data' => array(
				'continue_report'  => $continue_report,
				'employee_entries' => $employee_entries,
				'guest_entries'    => $guest_entries,
			)
		);
	}

	public function get_api_vendor_entries($filters = array()) {
		$first_date  = !empty($filters['first_date']) ? date('Y-m-d', strtotime($filters['first_date'])) : (!empty($filters['from_date']) ? date('Y-m-d', strtotime($filters['from_date'])) : null);
		$second_date = !empty($filters['second_date']) ? date('Y-m-d', strtotime($filters['second_date'])) : (!empty($filters['to_date']) ? date('Y-m-d', strtotime($filters['to_date'])) : null);
		$vendor_id   = !empty($filters['vendor_id']) ? (int)$filters['vendor_id'] : null;

		// Fetch default vendor names (matching Web Report)
		$vendors = $this->get_vendor_list();
		$v1_default_name = isset($vendors[0]) ? $vendors[0]->name : 'Vendor 1';
		$v2_default_name = isset($vendors[1]) ? $vendors[1]->name : 'Vendor 2';

		$this->db->select('svm.*, 
		                   v1.name as vendor_one_name, 
		                   v2.name as vendor_two_name');
		$this->db->from('snack_vendor_meals svm');
		$this->db->join('lunch_vendor_list v1', 'v1.id = svm.vendor_one', 'left');
		$this->db->join('lunch_vendor_list v2', 'v2.id = svm.vendor_two', 'left');

		if (!empty($first_date)) {
			$this->db->where('svm.date >=', $first_date);
		}
		if (!empty($second_date)) {
			$this->db->where('svm.date <=', $second_date);
		}

		if (!empty($vendor_id)) {
			$this->db->group_start();
				$this->db->where('svm.vendor_one', $vendor_id);
				$this->db->or_where('svm.vendor_two', $vendor_id);
			$this->db->group_end();
		}

		$this->db->order_by('svm.date', 'DESC');
		$this->db->order_by('svm.id', 'DESC');

		$rows = $this->db->get()->result();

		// Calculate summary matching the Web Report:
		// Report footer: Vendor 1 Qty, Vendor 2 Qty, Total Snack, Rate, Total Amount
		$tot_v1               = 0;
		$tot_v2               = 0;
		$total_qty            = 0;
		$total_amt            = 0;
		$vendor_one_total_amt = 0;
		$vendor_two_total_amt = 0;

		$formatted_rows = array();
		$sl = 1;

		foreach ($rows as $r) {
			$v1_q = isset($r->vendor_one_qty) ? (int)$r->vendor_one_qty : (int)$r->qty;
			$v2_q = isset($r->vendor_two_qty) ? (int)$r->vendor_two_qty : 0;

			$tot_v1               += $v1_q;
			$tot_v2               += $v2_q;
			$total_qty            += (int)$r->qty;
			$total_amt            += (float)$r->total_amt;
			$vendor_one_total_amt += (float)$r->vendor_one_amt;
			$vendor_two_total_amt += (float)$r->vendor_two_amt;

			$v1_name = !empty($r->vendor_one_name) ? $r->vendor_one_name : $v1_default_name;
			$v2_name = !empty($r->vendor_two_name) ? $r->vendor_two_name : $v2_default_name;

			$formatted_rows[] = array(
				'sl'                   => $sl++,
				'id'                   => (int)$r->id,
				'date'                 => $r->date,
				'date_formatted'       => date('d-m-Y', strtotime($r->date)),
				'day'                  => date('l', strtotime($r->date)),
				'vendor_one_id'        => (int)$r->vendor_one,
				'vendor_one_name'      => $v1_name,
				'vendor_one_qty'       => $v1_q,
				'vendor_one_amt'       => (float)$r->vendor_one_amt,
				'vendor_two_id'        => (int)$r->vendor_two,
				'vendor_two_name'      => $v2_name,
				'vendor_two_qty'       => $v2_q,
				'vendor_two_amt'       => (float)$r->vendor_two_amt,
				'total_snack'          => (int)$r->qty,
				'qty'                  => (int)$r->qty,
				'rate'                 => (float)$r->rate,
				'total_amount'         => (float)$r->total_amt,
				'total_amt'            => (float)$r->total_amt,
				'remarks'              => $r->remarks ? $r->remarks : '',
				'file'                 => $r->file,
				'file2'                => $r->file2,
				'status'               => (int)$r->status,
				'created_at'           => $r->created_at,
			);
		}

		return array(
			'summary' => array(
				'from_date'            => $first_date,
				'to_date'              => $second_date,
				'first_date'           => $first_date,
				'second_date'          => $second_date,
				'total_entries'        => count($formatted_rows),
				'total_records'        => count($formatted_rows),
				'vendor_one_name'      => $v1_default_name,
				'vendor_one_total_qty' => $tot_v1,
				'vendor_one_total_amt' => round($vendor_one_total_amt, 2),
				'vendor_two_name'      => $v2_default_name,
				'vendor_two_total_qty' => $tot_v2,
				'vendor_two_total_amt' => round($vendor_two_total_amt, 2),
				'total_snack'          => $total_qty,
				'total_qty'            => $total_qty,
				'total_amount'         => round($total_amt, 2),
				'total_amt'            => round($total_amt, 2),
				'vendor_one'           => array(
					'name'      => $v1_default_name,
					'total_qty' => $tot_v1,
					'total_amt' => round($vendor_one_total_amt, 2),
				),
				'vendor_two'           => array(
					'name'      => $v2_default_name,
					'total_qty' => $tot_v2,
					'total_amt' => round($vendor_two_total_amt, 2),
				),
			),
			'data' => $formatted_rows
		);
	}

	public function get_api_payment_summary($filters = array()) {
		$from_date = !empty($filters['from_date']) ? date('Y-m-d', strtotime($filters['from_date'])) : (!empty($filters['first_date']) ? date('Y-m-d', strtotime($filters['first_date'])) : null);
		$to_date   = !empty($filters['to_date']) ? date('Y-m-d', strtotime($filters['to_date'])) : (!empty($filters['second_date']) ? date('Y-m-d', strtotime($filters['second_date'])) : null);
		$vendor_id = !empty($filters['vendor_id']) ? (int)$filters['vendor_id'] : null;
		$status    = isset($filters['status']) && $filters['status'] !== '' ? $filters['status'] : null;

		// Fetch default vendor names (matching Web Report)
		$vendors = $this->get_vendor_list();
		$v1_default_name = isset($vendors[0]) ? $vendors[0]->name : 'Vendor 1';
		$v2_default_name = isset($vendors[1]) ? $vendors[1]->name : 'Vendor 2';

		$this->db->select('svp.*, 
		                   v1.name as vendor_one_name, 
		                   v2.name as vendor_two_name');
		$this->db->from('snack_vendor_pay svp');
		$this->db->join('lunch_vendor_list v1', 'v1.id = svp.vendor_one', 'left');
		$this->db->join('lunch_vendor_list v2', 'v2.id = svp.vendor_two', 'left');

		if (!empty($from_date)) {
			$this->db->where('svp.date >=', $from_date);
		}
		if (!empty($to_date)) {
			$this->db->where('svp.date <=', $to_date);
		}

		if (!empty($vendor_id)) {
			$this->db->group_start();
				$this->db->where('svp.vendor_one', $vendor_id);
				$this->db->or_where('svp.vendor_two', $vendor_id);
			$this->db->group_end();
		}

		if ($status !== null) {
			if (strcasecmp($status, 'Paid') === 0) {
				$this->db->where('svp.due <=', 0);
			} elseif (strcasecmp($status, 'Due') === 0) {
				$this->db->where('svp.due >', 0);
			} elseif (is_numeric($status)) {
				$this->db->where('svp.status', (int)$status);
			}
		}

		$this->db->order_by('svp.date', 'DESC');
		$this->db->order_by('svp.id', 'DESC');

		$rows = $this->db->get()->result();

		// Calculate summary matching the Web Report:
		// Report footer: Grand Total Qty, Vendor 1 Total Amt, Vendor 2 Total Amt, Net Payable Total, Total Paid, Total Due
		$sl = 1;
		$tot_all_qty  = 0;
		$tot_v1_qty   = 0;
		$tot_v1_amt   = 0;
		$tot_v2_qty   = 0;
		$tot_v2_amt   = 0;
		$tot_net_pay  = 0;
		$tot_paid     = 0;
		$tot_due      = 0;
		$tot_prev_due = 0;

		$formatted_data = array();

		foreach ($rows as $r) {
			$tot_all_qty  += (int)$r->total_qty;
			$tot_v1_qty   += (int)$r->vendor_one_qty;
			$tot_v1_amt   += (float)$r->vendor_one_amt;
			$tot_v2_qty   += (int)$r->vendor_two_qty;
			$tot_v2_amt   += (float)$r->vendor_two_amt;
			$tot_net_pay  += (float)$r->net_payment;
			$tot_paid     += (float)$r->paid_amount;
			$tot_due      += (float)$r->due;
			$tot_prev_due += (float)$r->previous_due;

			$v1_curr_name = !empty($r->vendor_one_name) ? $r->vendor_one_name : $v1_default_name;
			$v2_curr_name = !empty($r->vendor_two_name) ? $r->vendor_two_name : $v2_default_name;

			$bill_period = (!empty($r->from_date) && !empty($r->to_date)) 
				? date('d-m-Y', strtotime($r->from_date)) . ' to ' . date('d-m-Y', strtotime($r->to_date))
				: '';

			$status_text = ((float)$r->due <= 0) ? 'Paid' : 'Due';

			$formatted_data[] = array(
				'sl'                 => $sl++,
				'id'                 => (int)$r->id,
				'pay_date'           => $r->date,
				'pay_date_formatted' => date('d-m-Y', strtotime($r->date)),
				'bill_period'        => $bill_period,
				'from_date'          => $r->from_date,
				'to_date'            => $r->to_date,
				'total_qty'          => (int)$r->total_qty,
				'vendor_one_id'      => (int)$r->vendor_one,
				'vendor_one_name'    => $v1_curr_name,
				'vendor_one_qty'     => (int)$r->vendor_one_qty,
				'vendor_one_amt'     => (float)$r->vendor_one_amt,
				'vendor_two_id'      => (int)$r->vendor_two,
				'vendor_two_name'    => $v2_curr_name,
				'vendor_two_qty'     => (int)$r->vendor_two_qty,
				'vendor_two_amt'     => (float)$r->vendor_two_amt,
				'net_payable'        => (float)$r->net_payment,
				'net_payment'        => (float)$r->net_payment,
				'previous_due'       => (float)$r->previous_due,
				'prev_due'           => (float)$r->previous_due,
				'paid_amount'        => (float)$r->paid_amount,
				'total_paid'         => (float)$r->paid_amount,
				'due'                => (float)$r->due,
				'current_due'        => (float)$r->due,
				'status'             => $status_text,
				'db_status'          => (int)$r->status,
				'remarks'            => $r->remarks ? $r->remarks : '',
				'created_at'         => $r->created_at,
			);
		}

		$latest_due = !empty($rows) ? (float)$rows[0]->due : 0.00;

		return array(
			'summary' => array(
				'from_date'            => $from_date,
				'to_date'              => $to_date,
				'first_date'           => $from_date,
				'second_date'          => $to_date,
				'total_records'        => count($formatted_data),
				'total_qty'            => $tot_all_qty,
				'vendor_one_name'      => $v1_default_name,
				'vendor_one_total_qty' => $tot_v1_qty,
				'vendor_one_total_amt' => round($tot_v1_amt, 2),
				'vendor_two_name'      => $v2_default_name,
				'vendor_two_total_qty' => $tot_v2_qty,
				'vendor_two_total_amt' => round($tot_v2_amt, 2),
				'total_net_payment'    => round($tot_net_pay, 2),
				'net_payable_total'    => round($tot_net_pay, 2),
				'total_paid'           => round($tot_paid, 2),
				'total_paid_amount'    => round($tot_paid, 2),
				'total_due'            => round($tot_due, 2),
				'latest_due'           => round($latest_due, 2),
				'vendor_one'           => array(
					'name'      => $v1_default_name,
					'total_qty' => $tot_v1_qty,
					'total_amt' => round($tot_v1_amt, 2),
				),
				'vendor_two'           => array(
					'name'      => $v2_default_name,
					'total_qty' => $tot_v2_qty,
					'total_amt' => round($tot_v2_amt, 2),
				),
			),
			'data' => $formatted_data
		);
	}
}
