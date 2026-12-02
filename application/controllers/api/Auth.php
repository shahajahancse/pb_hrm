<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class Auth extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load Authorization Library or Load in autoload config file
        $this->load->library('Authorization_Token');
        $this->load->helper('api_helper');
    }

    /**
     * Check API Key
     *
     * @return key|string
     */
    private function key()
    {
        // use database query for get valid key

        return 1452;
    }


    /**
     * login method
     *
     * @link [api/user/login]
     * @method POST
     * @return Response|void
     */
    public function login()
    {
        header("Access-Control-Allow-Origin: *");
        // API Configuration
        $this->_apiConfig([
            'methods' => ['POST'],
        ]);
        $data = array(
            'email' => $this->input->post('username'),
            'password' => $this->input->post('password'),
        );
        $auth = $this->login_auth($data);
        if ($auth['status'] == true) {

            // Check if expire_time column exists in api_keys table
            if (!$this->db->field_exists('expire_time', 'api_keys')) {
                $this->load->dbforge();
                $this->dbforge->add_column('api_keys', array(
                    'expire_time' => array(
                        'type' => 'DATETIME',
                        'null' => TRUE,
                        'after' => 'date_modified'
                    )
                ));
            }

            // Check if user already has a valid (unexpired) token
            $row = $this->db->where('user_id', $auth['user_id'])->get('api_keys')->row();
            $now = date('Y-m-d H:i:s');
            $device_token = $this->input->post('device_token');
            $device_id = $this->input->post('device_id') ? $this->input->post('device_id') : $device_token;

            $token = null;
            $token_valid = false;

            if (!empty($row) && !empty($row->api_key)) {
                // If expire_time exists and is in the future (not expired), reuse existing token
                if (!empty($row->expire_time) && strtotime($row->expire_time) > strtotime($now)) {
                    $token_valid = true;
                    $token = $row->api_key;
                }
            }

            if ($token_valid) {
                // Token is still valid (within 15 days): Reuse same token without overwriting it
                $update_data = array('date_modified' => date('Y-m-d H:i:s'));
                if (!empty($device_token)) {
                    $update_data['device_token'] = $device_token;
                }
                $this->db->where('user_id', $auth['user_id'])->update('api_keys', $update_data);
            } else {
                // Token is expired or missing: Generate a new token with 15 days expiration
                $token = $this->authorization_token->generateToken($data);
                $expire_time = date('Y-m-d H:i:s', strtotime('+15 days'));

                if (empty($row)) {
                    $this->db->insert('api_keys', array(
                        'api_key' => $token,
                        'user_id' => $auth['user_id'],
                        'device_token' => $device_token,
                        'expire_time' => $expire_time,
                        'date_created' => date('Y-m-d'),
                        'date_modified' => date('Y-m-d H:i:s')
                    ));
                } else {
                    $this->db->where('user_id', $auth['user_id'])->update('api_keys', array(
                        'api_key' => $token,
                        'device_token' => $device_token,
                        'expire_time' => $expire_time,
                        'date_modified' => date('Y-m-d H:i:s')
                    ));
                }
            }

            // Save device_id to xin_employees
            if ($device_id) {
                $this->db->where('user_id', $auth['user_id'])->update('xin_employees', array('device_id' => $device_id));
            }
            $user_info = api_auth($token);
            if ($user_info && isset($user_info['status']) && $user_info['status'] == true) {
                $user_info['user_info']->token = $token;
                $user_info['user_info']->device_token = $device_token;
                $this->api_return([
                    'status' => true,
                    'message' => 'User login successful.',
                    'token' => $token,
                    'data' => $user_info['user_info'],
                ], 200);
            } else {
                $this->api_return([
                    'status' => false,
                    'message' => isset($user_info['message']) ? $user_info['message'] : 'User login unsuccessful.',
                    'token' => null,
                    'data' => [],
                ], 404);
            }

        } else {
            $this->api_return([
                'status' => false,
                'message' => 'User login unsuccessful.',
                'data' => [],
            ], 404);
        }
    }
    public function logout()
    {
        $authorization = $this->input->get_request_header('Authorization');
        // Validate and sanitize the authorization value
        if (!empty($authorization) && is_string($authorization)) {
            $token = str_replace('Bearer ', '', trim($authorization));
            // Verify the validity of the API key before deleting it
            $existingKey = $this->db->where('api_key', $token)->get('api_keys')->row();
            if ($existingKey) {
                // Delete the API key record
                $this->db->where('id', $existingKey->id)->delete('api_keys');
                // Success response
                $this->api_return([
                    'status' => true,
                    'message' => 'User logout successful.',
                    'data' => [],
                ], 200);

            } else {
                // Error response for invalid API key
                $this->api_return([
                    'status' => false,
                    'message' => 'User logout unsuccessful.',
                    'data' => [],
                ], 404);
            }
        } else {
            // Error response for missing or invalid authorization header
            $this->api_return([
                'status' => false,
                'message' => 'User logout unsuccessful.',
                'data' => [],
            ], 404);
        }
    }
    // Read data using username or email and password
    private function login_auth($data)
    {
      $login_id = trim((string) $data['email']);
      $sql = 'SELECT * FROM xin_employees WHERE (username = ? OR email = ?) AND is_active = ? AND status IN (?, ?, ?,?)';
      $binds = array($login_id, $login_id, 1, 1, 4, 5, 0);
      $query = $this->db->query($sql, $binds);
        if ($query->num_rows() > 0) {
            $rw_password = $query->result();
            if(password_verify($data['password'], $rw_password[0]->password)) {
                $data = array(
                    'user_id' => $rw_password[0]->user_id,
                    'user_role_id' => $rw_password[0]->user_role_id,
                    'email' => $rw_password[0]->email,
                    'status' => true,
                );
                return $data;
            } else {
                $data = array(
                    'user_id' => '',
                    'status' => false,
                );
                return $data;
            }
        } else {
            $data = array(
                'user_id' => '',
                'status' => false,
            );
            return $data;
        }
    }


    /**
     * demo method
     *
     * @link [api/user/demo]
     * @method POST
     * @return Response|void
     */
    public function demo()
    {
        header("Access-Control-Allow-Origin: *");

        // API Configuration
        $this->_apiConfig([
            /**
             * By Default Request Method `GET`
             */
            'methods' => ['POST'], // 'GET', 'OPTIONS'

            /**
             * Number limit, type limit, time limit (last minute)
             */
            'limit' => [5, 'ip', 'everyday'],

            /**
             * type :: ['header', 'get', 'post']
             * key  :: ['table : Check Key in Database', 'key']
             */
            'key' => ['POST', $this->key() ], // type, {key}|table (by default)
        ]);

        // return data
        $this->api_return(
            [
                'status' => true,
                "result" => "Return API Response",
            ],
            200
        );
    }

    /**
     * view method
     *
     * @link [api/user/view]
     * @method POST
     * @return Response|void
     */
    public function view()
    {
        header("Access-Control-Allow-Origin: *");

        // API Configuration [Return Array: User Token Data]
        $user_data = $this->_apiConfig([
            'methods' => ['POST'],
            'requireAuthorization' => true,
        ]);

        // return data
        $this->api_return(
            [
                'status' => true,
                "result" => [
                    'user_data' => $user_data['token_data']
                ],
            ],
            200
        );
    }
    public function update_profile()
    {
        header("Access-Control-Allow-Origin: *");
        $this->_apiConfig([
            'methods' => ['POST'],
            'requireAuthorization' => true,
        ]);

        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;

            $data = array();
            if($this->input->post('first_name')) $data['first_name'] = $this->input->post('first_name');
            if($this->input->post('last_name')) $data['last_name'] = $this->input->post('last_name');
            if($this->input->post('contact_no')) $data['contact_no'] = $this->input->post('contact_no');
            if($this->input->post('address')) $data['address'] = $this->input->post('address');

            if (!empty($data)) {
                $this->db->where('user_id', $user_id);
                if ($this->db->update('xin_employees', $data)) {
                    $this->api_return([
                        'status' => true,
                        'message' => 'Profile updated successfully.',
                        'data' => [],
                    ], 200);
                } else {
                    $this->api_return(['status' => false, 'message' => 'Failed to update profile.'], 500);
                }
            } else {
                $this->api_return(['status' => false, 'message' => 'No data to update.'], 400);
            }
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized.'], 401);
        }
    }
}
