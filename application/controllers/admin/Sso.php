<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Sso extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Xin_model');
		$this->config->load('sso');
	}

	/**
	 * One-way SSO receiver from Prio Bondhon -> PB HRM.
	 * Endpoint: /admin/sso?payload=...&sig=...
	 */
	public function index()
	{
		$payloadB64 = trim((string) $this->input->get('payload', FALSE));
		$signature  = trim((string) $this->input->get('sig', FALSE));

		$secret = (string) $this->config->item('sso_secret');
		$issuer = (string) $this->config->item('sso_issuer');
		$maxTtl = (int) $this->config->item('sso_max_ttl');

		if ($payloadB64 === '' || $signature === '' || $secret === '') {
			show_error('Invalid SSO request or SSO is not configured.', 400, 'SSO Error');
			return;
		}

		$expectedSig = hash_hmac('sha256', $payloadB64, $secret);
		if (!hash_equals($expectedSig, $signature)) {
			show_error('Invalid SSO signature.', 403, 'SSO Error');
			return;
		}

		$padded = strtr($payloadB64, '-_', '+/');
		$mod = strlen($padded) % 4;
		if ($mod > 0) {
			$padded .= str_repeat('=', 4 - $mod);
		}

		$json = base64_decode($padded, true);
		$data = $json !== false ? json_decode($json, true) : null;

		if (!is_array($data) || empty($data['email']) || empty($data['exp']) || empty($data['iss'])) {
			show_error('Malformed SSO payload.', 400, 'SSO Error');
			return;
		}

		if ($data['iss'] !== $issuer) {
			show_error('Untrusted SSO issuer.', 403, 'SSO Error');
			return;
		}

		$now = time();
		if ((int) $data['exp'] < $now || (!empty($data['iat']) && (int) $data['iat'] > ($now + 30))) {
			show_error('SSO token has expired. Please try again from Prio Bondhon.', 403, 'SSO Expired');
			return;
		}

		if ($maxTtl > 0 && !empty($data['iat']) && ((int) $data['exp'] - (int) $data['iat']) > $maxTtl) {
			show_error('SSO token lifetime exceeds maximum allowed TTL.', 403, 'SSO Error');
			return;
		}

		$email = trim((string) $data['email']);
		$user = $this->findActiveEmployeeByEmail($email);

		if ($user === null) {
			$emailMap = $this->config->item('sso_email_map');
			if (is_array($emailMap) && isset($emailMap[$email])) {
				$user = $this->findActiveEmployeeByEmail($emailMap[$email]);
			}
		}

		if ($user === null) {
			show_error('No active PB HRM employee account found for email: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8'), 404, 'Account Not Found');
			return;
		}

		$session_data = array(
			'user_id'      => $user->user_id,
			'role_id'      => $user->user_role_id,
			'is_emp_lead'  => $user->is_emp_lead,
			'lead_user_id' => $user->lead_user_id,
			'username'     => $user->username,
			'email'        => $user->email,
			'base_url'     => base_url(),
		);

		$this->session->set_userdata('username', $session_data);
		$this->session->set_userdata('user_id', $session_data);

		$last_data = array(
			'last_login_date' => date('d-m-Y H:i:s'),
			'last_login_ip'   => $this->input->ip_address(),
			'is_logged_in'    => '1',
		);
		$this->Xin_model->login_update_record($last_data, $user->user_id);
		$this->session->set_flashdata('expire_official_document', 'expire_official_document');

		redirect(base_url('admin/dashboard'));
	}

	private function findActiveEmployeeByEmail($email)
	{
		$query = $this->db->query(
			'SELECT * FROM xin_employees WHERE email = ? AND is_active = ? LIMIT 1',
			array(trim($email), 1)
		);

		return $query->num_rows() > 0 ? $query->row() : null;
	}
}
