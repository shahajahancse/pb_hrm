<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'libraries/API_Controller.php';

class New_movement extends API_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('api_helper');
        $this->load->model("New_movement_model");
        $this->load->model("New_movement_travel_model");
        $this->load->model("New_movement_meeting_model");
        $this->load->model('Xin_model');
        $this->load->model("Employees_model");
    }

    private function _get_request_param($key)
    {
        $val = $this->input->post($key);
        if ($val === null || $val === '') {
            $raw_input = json_decode($this->input->raw_input_stream, true);
            if (is_array($raw_input) && isset($raw_input[$key])) {
                return $raw_input[$key];
            }
        }
        return $val;
    }

    // GET: Dashboard Data (Current Status & History)
    public function dashboard()
    {
        $this->_APIConfig(['methods' => ['GET']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;

            // Check Active Status
            $active_movement = $this->New_movement_model->get_active_movement($user_id);
            $current_state = 'idle';
            $active_data = null;

            if ($active_movement) {
                // Check if traveling
                $active_travel = $this->New_movement_travel_model->get_active_travel($active_movement->id);
                if ($active_travel) {
                    $current_state = 'traveling';
                    $active_data = $active_travel;
                    if (isset($active_data->is_office_return)) {
                        $active_data->is_office_return = ($active_data->to_location == 'Office') ? 1 : 0;
                    }
                    $active_data->is_home_return = ($active_data->to_location == 'Home') ? 1 : 0;
                } else {
                    $active_meeting = $this->New_movement_meeting_model->get_active_meeting($active_movement->id);
                    if ($active_meeting) {
                        $current_state = 'meeting';
                        $active_data = $active_meeting;
                    } else {
                        // Check pending feedback
                        $pending_feedback = $this->New_movement_meeting_model->get_pending_feedback_meeting($active_movement->id);
                        if ($pending_feedback) {
                            $current_state = 'feedback_pending';
                            $active_data = $pending_feedback;
                        } else {
                            // In decision phase
                            $current_state = 'decision';
                        }
                    }
                }
            }

            // History
            $start_date = $this->input->get('start_date');
            $end_date = $this->input->get('end_date');

            $history = $this->New_movement_model->get_all_movements($user_id, $start_date, $end_date);
            $stats = $this->New_movement_model->get_ta_stats($user_id, $start_date, $end_date);

            $this->api_return([
                'status' => true,
                'message' => 'Dashboard Data',
                'data' => [
                    'current_state' => $current_state,
                    'active_movement' => $active_movement,
                    'active_data' => $active_data,
                    'stats' => $stats,
                    'history' => $history
                ]
            ], 200);

        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized User'], 401);
        }
    }

    // POST: Start Movement
    public function start()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;

            // Validation
            if (!$this->input->post('start_location')) {
                $this->api_return(['status' => false, 'message' => 'Start Location is required'], 400);
                return;
            }

            // Handle Photo Upload (Base64)
            $photo_path = null;
            if ($this->input->post('start_photo')) {
                $base64String = $this->input->post('start_photo');
                // Extract file type from base64 string
                preg_match('/^data:image\/(.*);base64,/', $base64String, $output_array);

                if (isset($output_array[1])) {
                    $fileExtension = $output_array[1];
                    // Remove header
                    $base64String = preg_replace('/^data:image\/(.*);base64,/', '', $base64String);
                    $base64String = str_replace(' ', '+', $base64String);
                    $imageData = base64_decode($base64String);

                    $filename = 'start_' . $user_id . '_' . time() . '.' . $fileExtension;
                    if (!is_dir('./uploads/movement_photos/'))
                        mkdir('./uploads/movement_photos/', 0777, true);

                    $fileLocation = './uploads/movement_photos/' . $filename;
                    file_put_contents($fileLocation, $imageData);

                    // Database stores 'uploads/movement_photos/filename.jpg'
                    $photo_path = 'uploads/movement_photos/' . $filename;
                }
            }

            // Create Movement
            $data = array(
                'employee_id' => $user_id,
                'start_location' => $this->input->post('start_location'),
                'start_latitude' => $this->input->post('latitude'),
                'start_longitude' => $this->input->post('longitude'),
                'purpose' => $this->input->post('purpose'),
                'type' => 1,
                'start_time' => date('Y-m-d H:i:s'),
                'start_photo' => $photo_path,
                'status' => 'active'
            );
            $movement_id = $this->New_movement_model->create_movement($data);

            // Start First Travel
            $travel_data = array(
                'movement_id' => $movement_id,
                'from_location' => $this->input->post('start_location'),
                'start_lat' => $this->input->post('latitude'),
                'start_lng' => $this->input->post('longitude'),
                'start_time' => date('Y-m-d H:i:s'),
                'status' => 'running'
            );
            $this->New_movement_travel_model->start_travel($travel_data);

            $this->api_return(['status' => true, 'message' => 'Movement Started', 'movement_id' => $movement_id], 200);
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized User'], 401);
        }
    }

    // POST: Reached Destination
    public function reached_destination()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;
            $movement = $this->New_movement_model->get_active_movement($user_id);

            if (!$movement) {
                $this->api_return(['status' => false, 'message' => 'No active movement'], 404);
                return;
            }

            $travel = $this->New_movement_travel_model->get_active_travel($movement->id);
            if ($travel) {
                // Calculate Distance
                $end_lat = $this->input->post('latitude');
                $end_lng = $this->input->post('longitude');
                $start_lat = $travel->start_lat;
                $start_lng = $travel->start_lng;
                $dist_km = 0;

                if ($start_lat && $start_lng && $end_lat && $end_lng) {
                    $theta = $start_lng - $end_lng;
                    $dist = sin(deg2rad($start_lat)) * sin(deg2rad($end_lat)) + cos(deg2rad($start_lat)) * cos(deg2rad($end_lat)) * cos(deg2rad($theta));

                    // Clamp $dist to [-1, 1] to avoid NaN from acos
                    if ($dist > 1)
                        $dist = 1;
                    if ($dist < -1)
                        $dist = -1;

                    $dist = acos($dist);
                    $dist = rad2deg($dist);
                    $miles = $dist * 60 * 1.1515;
                    $dist_km = $miles * 1.609344;

                    if (is_nan($dist_km))
                        $dist_km = 0;
                }

                $update_data = array(
                    'notes' => $this->input->post('notes') ? $this->input->post('notes') : '',
                    'end_time' => date('Y-m-d H:i:s'),
                    'status' => 'completed',
                    'to_location' => $this->input->post('current_location'),
                    'end_lat' => $end_lat,
                    'end_lng' => $end_lng,
                    'distance_km' => round($dist_km, 2)
                );
                $this->New_movement_travel_model->end_travel($travel->id, $update_data);
            }

            // Check if returning to office or home
            if ($this->input->post('is_office_return') == 1 || $this->input->post('is_home_return') == 1 || $this->input->post('to_location') == 'Home') {
                $this->New_movement_model->end_movement($movement->id, date('Y-m-d H:i:s'));
                $this->api_return(['status' => true, 'message' => 'Movement Completed'], 200);
            } else {
                $this->api_return(['status' => true, 'message' => 'Reached Destination'], 200);
            }
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized User'], 401);
        }
    }

    // POST: Start Meeting
    public function start_meeting()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;
            $movement = $this->New_movement_model->get_active_movement($user_id);

            if (!$movement) {
                $this->api_return(['status' => false, 'message' => 'No active movement'], 404);
                return;
            }

            $data = array(
                'movement_id' => $movement->id,
                'entity_type' => $this->_get_request_param('entity_type'),
                'client_name' => $this->_get_request_param('client_name'),
                'contact_person' => $this->_get_request_param('contact_person'),
                'contact_email' => $this->_get_request_param('contact_email'),
                'contact_phone' => $this->_get_request_param('contact_phone'),
                'contact_job_title' => $this->_get_request_param('contact_job_title'),
                'meeting_type' => $this->_get_request_param('meeting_type'),
                'location' => $this->_get_request_param('location'),
                'latitude' => $this->_get_request_param('latitude'),
                'longitude' => $this->_get_request_param('longitude'),
                'remarks' => $this->_get_request_param('remarks'),
                'start_time' => date('Y-m-d H:i:s')
            );

            // Handle CRM Lead ID if provided
            $crm_lead_id = $this->_get_request_param('crm_lead_id');
            if ($crm_lead_id) {
                $data['crm_lead_id'] = $crm_lead_id;
            }

            $meeting_id = $this->New_movement_meeting_model->start_meeting($data);

            // Check for Sales Team / General Employee and trigger Leads API
            $full_user_details = $this->Employees_model->read_employee_information($user_id);
            $meeting_source = $this->_get_request_param('meeting_source');
            if (!$meeting_source)
                $meeting_source = 'new';

            if (!empty($full_user_details) && (empty($full_user_details[0]->team_type) || $full_user_details[0]->team_type == 'sales')) {

                // Only create new lead if source is 'new'
                if ($meeting_source == 'new') {
                    $contact_phone = $this->_get_request_param('contact_phone');
                    if (empty($contact_phone)) {
                        $this->api_return(['status' => false, 'message' => 'Contact Phone is empty'], 400);
                        return;
                    }
                    $leads_url = 'https://crm.rokomariit.com.bd/index.php/leads_api/save';

                    $leads_data = [
                        'owner_email' => $full_user_details[0]->email,
                        'entity_type' => $this->_get_request_param('entity_type'),
                        'client_name' => $this->_get_request_param('client_name'),
                        'contact_person' => $this->_get_request_param('contact_person'),
                        'contact_email' => $this->_get_request_param('contact_email'),
                        'contact_phone' => $contact_phone,
                        'contact_job_title' => $this->_get_request_param('contact_job_title'),
                        'remarks' => $this->_get_request_param('remarks'),
                        'feedback' => ''
                    ];

                    $ch = curl_init();

                    curl_setopt_array($ch, [
                        CURLOPT_URL => $leads_url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => http_build_query($leads_data),

                        CURLOPT_CONNECTTIMEOUT => 30,
                        CURLOPT_TIMEOUT => 60,

                        // TLS 1.2 Force
                        CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2,

                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_SSL_VERIFYHOST => false,

                        CURLOPT_HTTPHEADER => [
                            'Content-Type: application/x-www-form-urlencoded'
                        ]
                    ]);

                    $response = curl_exec($ch);
                    $errno = curl_errno($ch);
                    $error = curl_error($ch);

                    curl_close($ch);

                    if ($errno) {
                        log_message('error', 'CRM Lead Save cURL Error: ' . $error);
                    } else {
                        if ($response) {
                            $res_data = json_decode($response, true);
                            log_message('debug', 'CRM Lead Save Response: ' . $response);

                            $fetched_lead_id = null;
                            if (isset($res_data['id']) && !empty($res_data['id'])) {
                                $fetched_lead_id = $res_data['id'];
                            } elseif (isset($res_data['lead_id']) && !empty($res_data['lead_id'])) {
                                $fetched_lead_id = $res_data['lead_id'];
                            } elseif (isset($res_data['data']['id']) && !empty($res_data['data']['id'])) {
                                $fetched_lead_id = $res_data['data']['id'];
                            }

                            if ((isset($res_data['success']) && ($res_data['success'] == true || $res_data['success'] == 1) || isset($res_data['status']) && $res_data['status'] == true) && $fetched_lead_id) {
                                $crm_lead_id = $fetched_lead_id;
                                // PDO driver does not implement reconnect(), so we must close and initialize
                                if (isset($this->db->dbdriver) && $this->db->dbdriver === 'pdo') {
                                    $this->db->close();
                                    $this->db->initialize();
                                } else {
                                    $this->db->reconnect();
                                }
                                $this->db->where('id', $meeting_id);
                                $this->db->update('new_movement_meetings', ['crm_lead_id' => $crm_lead_id]);
                            }
                        }
                    }
                }
            }

            $this->api_return(['status' => true, 'message' => 'Meeting Started', 'meeting_id' => $meeting_id], 200);
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized User'], 401);
        }
    }

    // POST: End Meeting
    public function end_meeting()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;

            // Check for direct IDs from Input
            $post_meeting_id = $this->_get_request_param('meeting_id');
            $post_move_id = $this->_get_request_param('move_id');

            if ($post_meeting_id) {
                // Use provided ID
                $meeting_id = $post_meeting_id;
                $movement_id = $post_move_id ? $post_move_id : 0;

                // End the meeting directly by ID
                $this->New_movement_meeting_model->end_meeting($meeting_id, date('Y-m-d H:i:s'));

                // If feedback is provided immediately
                $feedback_val = $this->_get_request_param('feedback');
                if ($feedback_val) {
                    $this->New_movement_meeting_model->update_meeting_feedback($meeting_id, $feedback_val);

                    // Update CRM lead status if linked
                    $meeting = $this->db->get_where('new_movement_meetings', ['id' => $meeting_id])->row();
                    $crm_status_val = $this->_get_request_param('crm_status');

                    if ($meeting && !empty($meeting->crm_lead_id) && $crm_status_val) {
                        $full_user_details = $this->Employees_model->read_employee_information($user_id);
                        if (!empty($full_user_details)) {
                            $leads_url = 'https://crm.rokomariit.com.bd/index.php/leads_api/update_lead_status';
                            $leads_data = [
                                'owner_email' => $full_user_details[0]->email,
                                'lead_id' => $meeting->crm_lead_id,
                                'status' => $crm_status_val,
                                'feedback' => $feedback_val,
                                'remarks' => $meeting->remarks,
                                'client_name' => $this->_get_request_param('client_name') ? $this->_get_request_param('client_name') : $meeting->client_name,
                                'contact_person' => $this->_get_request_param('contact_person') ? $this->_get_request_param('contact_person') : $meeting->contact_person,
                                'contact_email' => $this->_get_request_param('contact_email') ? $this->_get_request_param('contact_email') : $meeting->contact_email,
                                'contact_phone' => $this->_get_request_param('contact_phone') ? $this->_get_request_param('contact_phone') : $meeting->contact_phone,
                                'contact_job_title' => $this->_get_request_param('contact_job_title') ? $this->_get_request_param('contact_job_title') : $meeting->contact_job_title,
                            ];

                            $ch = curl_init();
                            curl_setopt_array($ch, [
                                CURLOPT_URL => $leads_url,
                                CURLOPT_RETURNTRANSFER => true,
                                CURLOPT_POST => true,
                                CURLOPT_POSTFIELDS => http_build_query($leads_data),
                                CURLOPT_CONNECTTIMEOUT => 30,
                                CURLOPT_TIMEOUT => 60,
                                CURLOPT_SSL_VERIFYPEER => false,
                                CURLOPT_SSL_VERIFYHOST => false,
                                CURLOPT_HTTPHEADER => [
                                    'Content-Type: application/x-www-form-urlencoded'
                                ]
                            ]);
                            $response = curl_exec($ch);
                            $errno = curl_errno($ch);
                            $error = curl_error($ch);
                            curl_close($ch);

                            if ($errno) {
                                log_message('error', 'CRM Lead Status Update cURL Error: ' . $error);
                            }
                        }
                    }
                }

                $this->api_return([
                    'status' => true,
                    'message' => 'Meeting Ended',
                    'meeting_id' => $meeting_id,
                    'move_id' => $movement_id
                ], 200);

            } else {
                // Fallback to Active State Logic
                $movement = $this->New_movement_model->get_active_movement($user_id);
                $meeting = $this->New_movement_meeting_model->get_active_meeting($movement ? $movement->id : 0);

                if ($meeting) {
                    $this->New_movement_meeting_model->end_meeting($meeting->id, date('Y-m-d H:i:s'));

                    $feedback_val = $this->_get_request_param('feedback');
                    if ($feedback_val) {
                        $this->New_movement_meeting_model->update_meeting_feedback($meeting->id, $feedback_val);

                        // Update CRM if linked
                        $crm_status_val = $this->_get_request_param('crm_status');
                        if (!empty($meeting->crm_lead_id) && $crm_status_val) {
                            $full_user_details = $this->Employees_model->read_employee_information($user_id);
                            if (!empty($full_user_details)) {
                                $leads_url = 'https://crm.rokomariit.com.bd/index.php/leads_api/update_lead_status';
                                $leads_data = [
                                    'owner_email' => $full_user_details[0]->email,
                                    'lead_id' => $meeting->crm_lead_id,
                                    'status' => $crm_status_val,
                                    'feedback' => $feedback_val,
                                    'remarks' => $meeting->remarks,
                                    'client_name' => $this->_get_request_param('client_name') ? $this->_get_request_param('client_name') : $meeting->client_name,
                                    'contact_person' => $this->_get_request_param('contact_person') ? $this->_get_request_param('contact_person') : $meeting->contact_person,
                                    'contact_email' => $this->_get_request_param('contact_email') ? $this->_get_request_param('contact_email') : $meeting->contact_email,
                                    'contact_phone' => $this->_get_request_param('contact_phone') ? $this->_get_request_param('contact_phone') : $meeting->contact_phone,
                                    'contact_job_title' => $this->_get_request_param('contact_job_title') ? $this->_get_request_param('contact_job_title') : $meeting->contact_job_title,
                                ];

                                $ch = curl_init();
                                curl_setopt_array($ch, [
                                    CURLOPT_URL => $leads_url,
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_POST => true,
                                    CURLOPT_POSTFIELDS => http_build_query($leads_data),
                                    CURLOPT_CONNECTTIMEOUT => 30,
                                    CURLOPT_TIMEOUT => 60,
                                    CURLOPT_SSL_VERIFYPEER => false,
                                    CURLOPT_SSL_VERIFYHOST => false,
                                    CURLOPT_HTTPHEADER => [
                                        'Content-Type: application/x-www-form-urlencoded'
                                    ]
                                ]);
                                $response = curl_exec($ch);
                                $errno = curl_errno($ch);
                                $error = curl_error($ch);
                                curl_close($ch);

                                if ($errno) {
                                    log_message('error', 'CRM Lead Status Update cURL Error: ' . $error);
                                }
                            }
                        }
                    }

                    $this->api_return(['status' => true, 'message' => 'Meeting Ended'], 200);
                } else {
                    $this->api_return(['status' => false, 'message' => 'No active meeting'], 404);
                }
            }
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // POST: Handle Decision (Next Travel)
    public function decision()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;
            $movement = $this->New_movement_model->get_active_movement($user_id);
            $choice = $this->input->post('choice'); // 'office' or 'travel'

            $travel_data = array(
                'movement_id' => $movement->id,
                'from_location' => $this->input->post('current_location'),
                'start_lat' => $this->input->post('latitude'),
                'start_lng' => $this->input->post('longitude'),
                'start_time' => date('Y-m-d H:i:s'),
                'status' => 'running'
            );

            if ($choice == 'office') {
                $travel_data['to_location'] = 'Office';
                // Note: The app should handle the flag locally or send a separate end request
            } elseif ($choice == 'home') {
                $travel_data['to_location'] = 'Home';
            }

            $this->New_movement_travel_model->start_travel($travel_data);
            $this->api_return(['status' => true, 'message' => 'Next Travel Started'], 200);
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // GET: Details including TA
    public function details()
    {
        $this->_APIConfig(['methods' => ['GET']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $movement_id = $this->input->get('movement_id');
            if (!$movement_id) {
                $this->api_return(['status' => false, 'message' => 'Movement ID required'], 400);
                return;
            }

            $movement = $this->New_movement_model->get_movement_by_id($movement_id);
            $travels = $this->New_movement_travel_model->get_travels_by_movement($movement_id);
            $meetings = $this->New_movement_meeting_model->get_meetings_by_movement($movement_id);
            $expenses = $this->New_movement_model->get_expenses_by_movement($movement_id);

            // Enrich with Address Names (Reverse Geocoding)
            if ($movement && isset($movement->start_latitude) && isset($movement->start_longitude)) {
                $movement->start_address_name = $this->_get_address($movement->start_latitude, $movement->start_longitude);
            }

            if ($travels) {
                foreach ($travels as $travel) {
                    if (isset($travel->start_lat) && isset($travel->start_lng)) {
                        $travel->start_address_name = $this->_get_address($travel->start_lat, $travel->start_lng);
                    }
                    if (isset($travel->end_lat) && isset($travel->end_lng)) {
                        $travel->end_address_name = $this->_get_address($travel->end_lat, $travel->end_lng);
                    }
                }
            }

            if ($meetings) {
                foreach ($meetings as $meeting) {
                    if (isset($meeting->latitude) && isset($meeting->longitude)) {
                        $meeting->address_name = $this->_get_address($meeting->latitude, $meeting->longitude);
                    }
                }
            }

            $this->api_return([
                'status' => true,
                'data' => [
                    'movement' => $movement,
                    'travels' => $travels,
                    'meetings' => $meetings,
                    'expenses' => $expenses
                ]
            ], 200);
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // POST: Apply TA
    public function apply_ta()
    {
        $this->_APIConfig(['methods' => ['POST']]);

        try {

            // 🔐 Authorization
            $authorization = $this->input->get_request_header('Authorization');
            $user_info = api_auth($authorization);

            if (!$user_info['status']) {
                return $this->api_return([
                    'status' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $user_id = $user_info['user_info']->user_id;

            // 📥 Read input (Support both JSON body and POST form data)
            $input = json_decode($this->input->raw_input_stream, true);

            $movement_id = !empty($input['movement_id']) ? $input['movement_id'] : $this->input->post('movement_id');
            $expenses = !empty($input['expenses']) ? $input['expenses'] : $this->input->post('expenses');

            // If expenses is JSON encoded string, decode it
            if (is_string($expenses)) {
                $expenses = json_decode($expenses, true);
            }

            // ✅ Validation
            if (empty($movement_id)) {
                return $this->api_return([
                    'status' => false,
                    'message' => 'Movement ID Required'
                ], 400);
            }

            if (!is_array($expenses) || empty($expenses)) {
                return $this->api_return([
                    'status' => false,
                    'message' => 'Expenses Required'
                ], 400);
            }

            $row = $this->db->where('id', $movement_id)->get('new_movement_movements')->row();
            if (!$row) {
                return $this->api_return([
                    'status' => false,
                    'message' => 'Movement not found'
                ], 400);
            }

            $created_at = strtotime($row->created_at);
            $now = time();
            $is_oct_26 = (date('Y-m-d', $created_at) == '2026-10-26' || (!empty($row->start_time) && date('Y-m-d', strtotime($row->start_time)) == '2026-10-26') || (!empty($row->end_time) && date('Y-m-d', strtotime($row->end_time)) == '2026-10-26'));
            $result = $is_oct_26 || ($row->id == 894) || ($created_at <= $now && ($now - $created_at) <= (72 * 60 * 60));
            if (!$result) {
                return $this->api_return([
                    'status' => false,
                    'message' => 'TA can only be applied within 48 hours of movement creation'
                ], 400);
            }

            // 🔄 Start Transaction
            $this->db->trans_begin();

            // 🗑️ Delete old expenses
            $this->db->where('movement_id', $movement_id)
                ->delete('new_movement_travel_expenses');

            $total_amount = 0;

            // 📌 Insert new expenses
            foreach ($expenses as $exp) {

                $exp_amount = isset($exp['amount']) ? (float) $exp['amount'] : 0;
                if ($exp_amount <= 0) {
                    continue;
                }
                $total_amount += $exp_amount;

                $data = [
                    'movement_id'    => $movement_id,
                    'travel_id'      => !empty($exp['travel_id']) ? $exp['travel_id'] : null,
                    'transport_type' => !empty($exp['type']) ? $exp['type'] : (!empty($exp['transport_type']) ? $exp['transport_type'] : 'Others'),
                    'amount'         => $exp_amount,
                    'approve_amount' => $exp_amount,
                    'note'           => !empty($exp['note']) ? $exp['note'] : null,
                    'created_at'     => date('Y-m-d H:i:s'),
                ];

                $this->db->insert('new_movement_travel_expenses', $data);
            }

            // 📝 Update movement table
            $this->db->where('id', $movement_id)
                ->update('new_movement_movements', [
                    'ta_status'  => 'pending',
                    'ta_amount'  => $total_amount,
                    'ta_app_amt' => $total_amount,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $user_id
                ]);

            // ❌ Transaction failed?
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed');
            }

            // ✅ Commit
            $this->db->trans_commit();

            return $this->api_return([
                'status' => true,
                'message' => 'TA Applied Successfully',
                'amount' => $total_amount
            ], 200);

        } catch (Exception $e) {

            // 🔙 Rollback on error
            $this->db->trans_rollback();

            return $this->api_return([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function apply_ta_sss()
    {
        $this->_APIConfig(['methods' => ['POST']]);

        try {
            $authorization = $this->input->get_request_header('Authorization');
            $user_info = api_auth($authorization);

            if (!$user_info['status']) {
                return $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
            }

            $user_id = $user_info['user_info']->user_id;
            $movement_id = $this->input->post('movement_id');
            $expenses = $this->input->post('expenses');

            if (empty($movement_id)) {
                return $this->api_return(['status' => false, 'message' => 'Movement ID Required'], 400);
            }

            // JSON string হলে decode
            if (is_string($expenses)) {
                $expenses = json_decode($expenses, true);
            }

            if (!is_array($expenses) || empty($expenses)) {
                return $this->api_return(['status' => false, 'message' => 'Expenses Required'], 400);
            }

            // dd($expenses);

            $this->db->trans_begin();

            // Delete old expenses
            $this->db->where('movement_id', $movement_id)
                ->delete('new_movement_travel_expenses');

            $amount = 0;

            foreach ($expenses as $exp) {

                $exp_amount = isset($exp['amount']) ? (float) $exp['amount'] : 0;
                $amount += $exp_amount;

                $data = [
                    'movement_id' => $movement_id,
                    'travel_id' => $exp['travel_id'] ? $exp['travel_id'] : null,
                    'transport_type' => $exp['type'] ? $exp['type'] : null,
                    'amount' => $exp_amount,
                    'approve_amount' => $exp_amount,
                    'note' => $exp['note'] ? $exp['note'] : null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $user_id
                ];

                // ✅ INSERT HERE
                $this->db->insert('new_movement_travel_expenses', $data);
            }

            // Update movement
            $this->db->where('id', $movement_id)
                ->update('new_movement_movements', [
                    'ta_status' => 'pending',
                    'ta_amount' => $amount,
                    'ta_app_amt' => $amount,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $user_id
                ]);

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Database transaction failed');
            }

            $this->db->trans_commit();

            return $this->api_return([
                'status' => true,
                'message' => 'TA Applied Successfully'
            ], 200);

        } catch (Exception $e) {
            $this->db->trans_rollback();

            return $this->api_return([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }



    // POST: Submit Feedback (Standalone)
    public function submit_feedback()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;
            $movement_id = $this->_get_request_param('movement_id');
            $feedback = $this->_get_request_param('feedback');

            $meeting = null;
            $post_meeting_id = $this->_get_request_param('meeting_id');
            if ($post_meeting_id) {
                $this->db->where('id', $post_meeting_id);
                $meeting = $this->db->get('new_movement_meetings')->row();
            } else {
                if (!$movement_id) {
                    $active_movement = $this->New_movement_model->get_active_movement($user_id);
                    if ($active_movement)
                        $movement_id = $active_movement->id;
                }

                if ($movement_id) {
                    $meeting = $this->New_movement_meeting_model->get_last_meeting($movement_id);
                }
            }

            if ($meeting) {
                // Prepare update data
                $update_data = ['feedback' => $feedback];

                // Add optional client details updates if provided
                $optional_fields = ['client_name', 'contact_person', 'contact_email', 'contact_phone', 'contact_job_title'];
                foreach ($optional_fields as $field) {
                    $val = $this->_get_request_param($field);
                    if ($val !== null && $val !== '') {
                        $update_data[$field] = $val;
                    }
                }

                $this->New_movement_meeting_model->update_meeting_feedback($meeting->id, $update_data);

                // Update CRM lead status if linked
                $crm_status = $this->_get_request_param('crm_status');
                if (!empty($meeting->crm_lead_id) && $crm_status) {
                    $full_user_details = $this->Employees_model->read_employee_information($user_id);
                    if (!empty($full_user_details)) {
                        $leads_url = 'https://crm.rokomariit.com.bd/index.php/leads_api/update_lead_status';
                        $leads_data = [
                            'owner_email' => $full_user_details[0]->email,
                            'lead_id' => $meeting->crm_lead_id,
                            'status' => $crm_status,
                            'feedback' => $feedback,
                            'remarks' => $meeting->remarks,
                            'client_name' => $this->_get_request_param('client_name') ? $this->_get_request_param('client_name') : $meeting->client_name,
                            'contact_person' => $this->_get_request_param('contact_person') ? $this->_get_request_param('contact_person') : $meeting->contact_person,
                            'contact_email' => $this->_get_request_param('contact_email') ? $this->_get_request_param('contact_email') : $meeting->contact_email,
                            'contact_phone' => $this->_get_request_param('contact_phone') ? $this->_get_request_param('contact_phone') : $meeting->contact_phone,
                            'contact_job_title' => $this->_get_request_param('contact_job_title') ? $this->_get_request_param('contact_job_title') : $meeting->contact_job_title,
                        ];

                        $ch = curl_init();
                        curl_setopt_array($ch, [
                            CURLOPT_URL => $leads_url,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_POST => true,
                            CURLOPT_POSTFIELDS => http_build_query($leads_data),
                            CURLOPT_CONNECTTIMEOUT => 30,
                            CURLOPT_TIMEOUT => 60,
                            CURLOPT_SSL_VERIFYPEER => false,
                            CURLOPT_SSL_VERIFYHOST => false,
                            CURLOPT_HTTPHEADER => [
                                'Content-Type: application/x-www-form-urlencoded'
                            ]
                        ]);
                        $response = curl_exec($ch);
                        $errno = curl_errno($ch);
                        $error = curl_error($ch);
                        curl_close($ch);

                        if ($errno) {
                            log_message('error', 'CRM Feedback Lead Update cURL Error: ' . $error);
                        }
                    }
                }

                $this->api_return(['status' => true, 'message' => 'Feedback Submitted'], 200);
            } else {
                $this->api_return(['status' => false, 'message' => 'No meeting found'], 404);
            }

        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // POST: Log Visit (Client Busy / No Meeting)
    public function log_visit()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;
            $movement = $this->New_movement_model->get_active_movement($user_id);

            if (!$movement) {
                $this->api_return(['status' => false, 'message' => 'No active movement'], 404);
                return;
            }

            $data = array(
                'movement_id' => $movement->id,
                'entity_type' => $this->_get_request_param('entity_type'),
                'client_name' => $this->_get_request_param('client_name'),
                'contact_person' => $this->_get_request_param('contact_person'),
                'contact_email' => $this->_get_request_param('contact_email'),
                'contact_phone' => $this->_get_request_param('contact_phone'),
                'contact_job_title' => $this->_get_request_param('contact_job_title'),
                'meeting_type' => 'visit_only', // Distinguish from normal meeting
                'location' => $this->_get_request_param('location'),
                'latitude' => $this->_get_request_param('latitude'),
                'longitude' => $this->_get_request_param('longitude'),
                'remarks' => $this->_get_request_param('remarks'),
                'start_time' => date('Y-m-d H:i:s'),
                'end_time' => date('Y-m-d H:i:s'), // Instant end
                'feedback' => 'Client Visit (Busy/No Meeting)'
            );

            // Handle CRM Lead ID
            $crm_lead_id = $this->_get_request_param('crm_lead_id');
            if ($crm_lead_id) {
                $data['crm_lead_id'] = $crm_lead_id;
            }

            $meeting_id = $this->New_movement_meeting_model->start_meeting($data);

            $this->api_return(['status' => true, 'message' => 'Visit Logged Successfully', 'meeting_id' => $meeting_id], 200);
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized User'], 401);
        }
    }

    // GET: Search Clients
    public function search_clients()
    {
        $this->_APIConfig(['methods' => ['GET']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $query = $this->input->get('query');
            if (empty($query)) {
                $this->api_return(['status' => true, 'data' => []], 200);
                return;
            }

            $results = $this->New_movement_meeting_model->search_clients($query);
            $this->api_return(['status' => true, 'data' => $results], 200);

        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // GET: Client Details (By Meeting/Visit ID)
    public function client_details()
    {
        $this->_APIConfig(['methods' => ['GET']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $meeting_id = $this->input->get('meeting_id');
            if (empty($meeting_id)) {
                $this->api_return(['status' => false, 'message' => 'Meeting ID is required'], 400);
                return;
            }

            $meeting = $this->New_movement_meeting_model->get_meeting_by_id($meeting_id);
            if (!$meeting) {
                $this->api_return(['status' => false, 'message' => 'Meeting not found'], 404);
                return;
            }

            $this->api_return([
                'status' => true,
                'data' => $meeting
            ], 200);
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // POST: Update Client Details (By Meeting/Visit ID)
    public function update_client_details()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $meeting_id = $this->_get_request_param('meeting_id');
            if (empty($meeting_id)) {
                $this->api_return(['status' => false, 'message' => 'Meeting ID is required'], 400);
                return;
            }

            $meeting = $this->New_movement_meeting_model->get_meeting_by_id($meeting_id);
            if (!$meeting) {
                $this->api_return(['status' => false, 'message' => 'Meeting not found'], 404);
                return;
            }

            $update_data = array();
            $allowed_fields = array(
                'entity_type',
                'client_name',
                'contact_person',
                'contact_email',
                'contact_phone',
                'contact_job_title',
                'location',
                'latitude',
                'longitude',
                'remarks',
                'feedback'
            );

            foreach ($allowed_fields as $field) {
                $val = $this->_get_request_param($field);
                if ($val !== null) {
                    $update_data[$field] = $val;
                }
            }

            if (empty($update_data)) {
                $this->api_return(['status' => false, 'message' => 'No data provided to update'], 400);
                return;
            }

            $this->New_movement_meeting_model->update_meeting_feedback($meeting_id, $update_data);

            // Re-sync with CRM if crm_lead_id exists
            if (!empty($meeting->crm_lead_id)) {
                $user_id = $user_info['user_info']->user_id;
                $full_user_details = $this->Employees_model->read_employee_information($user_id);
                if (!empty($full_user_details)) {
                    $crm_status = $this->_get_request_param('crm_status');
                    $leads_url = 'https://crm.rokomariit.com.bd/index.php/leads_api/update_lead_status';
                    $leads_data = [
                        'owner_email' => $full_user_details[0]->email,
                        'lead_id' => $meeting->crm_lead_id,
                        'status' => $crm_status ? $crm_status : 'updated',
                        'feedback' => isset($update_data['feedback']) ? $update_data['feedback'] : $meeting->feedback,
                        'remarks' => isset($update_data['remarks']) ? $update_data['remarks'] : $meeting->remarks,
                        'client_name' => isset($update_data['client_name']) ? $update_data['client_name'] : $meeting->client_name,
                        'contact_person' => isset($update_data['contact_person']) ? $update_data['contact_person'] : $meeting->contact_person,
                        'contact_email' => isset($update_data['contact_email']) ? $update_data['contact_email'] : $meeting->contact_email,
                        'contact_phone' => isset($update_data['contact_phone']) ? $update_data['contact_phone'] : $meeting->contact_phone,
                        'contact_job_title' => isset($update_data['contact_job_title']) ? $update_data['contact_job_title'] : $meeting->contact_job_title,
                    ];

                    $ch = curl_init();
                    curl_setopt_array($ch, [
                        CURLOPT_URL => $leads_url,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_POSTFIELDS => http_build_query($leads_data),
                        CURLOPT_CONNECTTIMEOUT => 30,
                        CURLOPT_TIMEOUT => 60,
                        CURLOPT_SSL_VERIFYPEER => false,
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_HTTPHEADER => [
                            'Content-Type: application/x-www-form-urlencoded'
                        ]
                    ]);
                    $response = curl_exec($ch);
                    $errno = curl_errno($ch);
                    $error = curl_error($ch);
                    curl_close($ch);

                    if ($errno) {
                        log_message('error', 'CRM Client Update Lead cURL Error: ' . $error);
                    }
                }
            }

            $this->api_return(['status' => true, 'message' => 'Client information updated successfully'], 200);
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // POST: Update TA Status (Admin/HR)
    public function update_ta_status()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $role_id = $user_info['user_info']->user_role_id;
            $movement_id = $this->input->post('movement_id');
            $status = $this->input->post('status'); // approved, hr_approved, handed_over

            $allowed = false;
            if ($role_id == 4 && in_array($status, ['hr_approved', 'handed_over'])) {
                $allowed = true;
            } elseif (($role_id == 1 || $role_id == 2) && $status == 'approved') {
                $allowed = true;
            }

            if ($allowed) {
                $this->db->where('id', $movement_id);
                $this->db->update('new_movement_movements', ['ta_status' => $status]);
                $this->api_return(['status' => true, 'message' => 'Status updated to ' . $status], 200);
            } else {
                $this->api_return(['status' => false, 'message' => 'Permission Denied'], 403);
            }
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }
    // GET: Admin Live Tracking
    public function live_tracking()
    {
        $this->_APIConfig(['methods' => ['GET']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $role_id = $user_info['user_info']->user_role_id;
            // Allow Admin (1), HR (2), maybe Manager (4)?
            if ($role_id == 1 || $role_id == 2 || $role_id == 4) {
                $data = $this->New_movement_model->get_all_active_movements();
                $this->api_return(['status' => true, 'data' => $data], 200);
            } else {
                $this->api_return(['status' => false, 'message' => 'Available for Admins/Managers only'], 403);
            }
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // Private method for reverse geocoding
    private function _get_address($lat, $lng)
    {

        return null;
    }

    // POST: Get CRM Schedules (Proxy)
    public function get_crm_schedules()
    {
        $this->_APIConfig(['methods' => ['POST']]);
        $authorization = $this->input->get_request_header('Authorization');
        $user_info = api_auth($authorization);

        if ($user_info['status'] == true) {
            $user_id = $user_info['user_info']->user_id;
            $full_user_details = $this->db->where('user_id', $user_id)->get('xin_employees')->row();

            if (!empty($full_user_details)) {
                $email = $full_user_details->email;

                $leads_url = 'https://crm.rokomariit.com.bd/index.php/leads_api/get_daily_schedules';
                $post_data = ['owner_email' => $email];

                $ch = curl_init($leads_url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
                curl_setopt($ch, CURLOPT_USERAGENT, 'SmartHRM API Client/1.0');

                $response = curl_exec($ch);
                curl_close($ch);

                // Return raw response from CRM as JSON
                // $this->output
                //     ->set_content_type('application/json')
                //     ->set_output($response);
                $this->api_return(['status' => true, 'message' => 'Success', 'data' => $response], 200);

            } else {
                $this->api_return(['status' => false, 'message' => 'User email not found'], 404);
            }
        } else {
            $this->api_return(['status' => false, 'message' => 'Unauthorized'], 401);
        }
    }

    // GET: AI Attendance Report
    public function generate_ai_report()
    {
        // GET request support
        $this->_APIConfig(['methods' => ['GET']]);

        $date = $this->input->get('date');

        if (empty($date)) {
            $date = date('Y-m-d');
        } else {
            $date = date('Y-m-d', strtotime($date));
        }

        $start_date = date('Y-m-01', strtotime($date));
        $end_date = $date;

        // Fetching attendance from DB (assuming 'xin_attendance_time' is the table)
        // You can change the table name if your database is different
        // Fetch all attendance records (No limit, since we summarize in PHP)
        $this->db->select('xin_attendance_time.employee_id, xin_attendance_time.attendance_date, xin_attendance_time.clock_in, xin_attendance_time.clock_out, xin_attendance_time.attendance_status, xin_employees.first_name, xin_employees.last_name');
        $this->db->from('xin_attendance_time');
        $this->db->join('xin_employees', 'xin_employees.user_id = xin_attendance_time.employee_id', 'left');
        $this->db->where('xin_attendance_time.attendance_date >=', $start_date);
        $this->db->where('xin_attendance_time.attendance_date <=', $end_date);
        $query = $this->db->get();

        $summary = [];
        $todays_logs = [];
        $late_time_threshold = '10:00:00'; // Default late time
        $early_leave_threshold = '17:00:00'; // Assume leaving before 5 PM is early

        if ($query) {
            foreach ($query->result_array() as $row) {
                $emp_id = $row['employee_id'];

                $fname = isset($row['first_name']) ? $row['first_name'] : '';
                $lname = isset($row['last_name']) ? $row['last_name'] : '';
                $name = trim($fname . ' ' . $lname);
                if (empty($name)) $name = 'Unknown';

                if (!isset($summary[$emp_id])) {
                    $summary[$emp_id] = [
                        'name' => $name,
                        'present' => 0,
                        'late' => 0,
                        'early_leave' => 0,
                        'half_days' => 0,
                        'weekend' => 0,
                        'total_hours' => 0
                    ];
                }

                $date = isset($row['attendance_date']) ? $row['attendance_date'] : '';
                $clock_in = isset($row['clock_in']) ? $row['clock_in'] : '';
                $clock_out = isset($row['clock_out']) ? $row['clock_out'] : '';

                // Weekend check (Friday = 5, Saturday = 6)
                if (!empty($date)) {
                    $day_of_week = date('N', strtotime($date));
                    if ($day_of_week == 5 || $day_of_week == 6) {
                        $summary[$emp_id]['weekend']++;
                    }
                }

                if (!empty($clock_in) && $clock_in != '00:00:00') {
                    $summary[$emp_id]['present']++;

                    // Late Check
                    if (strtotime($clock_in) > strtotime($late_time_threshold)) {
                        $summary[$emp_id]['late']++;
                    }

                    // Calculate Work Hours & Early Leaves
                    if (!empty($clock_out) && $clock_out != '00:00:00') {
                        $in_time = strtotime($clock_in);
                        $out_time = strtotime($clock_out);

                        // Early departure check
                        if ($out_time < strtotime($early_leave_threshold)) {
                            $summary[$emp_id]['early_leave']++;
                        }

                        if ($out_time > $in_time) {
                            $hours = ($out_time - $in_time) / 3600;
                            $summary[$emp_id]['total_hours'] += $hours;

                            // Half day check (less than 5 hours)
                            if ($hours < 5) {
                                $summary[$emp_id]['half_days']++;
                            }
                        }
                    }
                }

                // Track today's specific logs (for the requested date)
                if ($date === $end_date) {
                    $todays_logs[] = [
                        'name' => $name,
                        'in' => $clock_in,
                        'out' => $clock_out,
                        'status' => isset($row['attendance_status']) ? $row['attendance_status'] : ''
                    ];
                }
            }
        }

        // Finalize summary for AI
        $attendance_data = [];
        foreach ($summary as $emp) {
            $avg_hrs = $emp['present'] > 0 ? round($emp['total_hours'] / $emp['present'], 1) : 0;
            $attendance_data[] = [
                'name' => $emp['name'],
                'present' => $emp['present'],
                'late' => $emp['late'],
                'early' => $emp['early_leave'],
                'half_days' => $emp['half_days'],
                'weekend' => $emp['weekend'],
                'avg_hrs' => $avg_hrs
            ];
        }

        $final_payload = [
            'monthly_summary' => $attendance_data,
            'todays_detailed_logs' => $todays_logs
        ];

        // AI Prompt for JSON only
        $prompt = "You are an HR Analyst. I will give you attendance data from {$start_date} to {$end_date}.\n";
        $prompt .= "JSON Format Required:\n";
        $prompt .= "{\n";
        $prompt .= "  \"executive_summary\": \"A short professional 2-3 sentence overview of punctuality and attendance.\",\n";
        $prompt .= "  \"top_performers\": \"A short sentence praising 1-2 most dedicated employees based on average hours or present days.\",\n";
        $prompt .= "  \"concerning_trends\": \"A short sentence highlighting any issues like frequent late arrivals or early departures.\",\n";
        $prompt .= "  \"unethical_behavior\": \"Identify potentially unethical behavior (e.g. extremely low hours, clocking in/out instantly, ghosting, massive half-days). Name the employees if found.\",\n";
        $prompt .= "  \"recommendations\": \"Provide 1-2 actionable HR recommendations based on this data.\"\n";
        $prompt .= "}\n\n";
        $prompt .= "Data: " . json_encode($final_payload);

        // OpenAI API Key (set OPENAI_API_KEY env var or $config['openai_api_key'] in gitignored config.php)
        $api_key = getenv('OPENAI_API_KEY') ?: $this->config->item('openai_api_key');
        $url = 'https://api.openai.com/v1/chat/completions';

        $post_data = [
            "model" => "gpt-4o",
            "messages" => [
                [
                    "role" => "system",
                    "content" => "You are a JSON-only API. Only output valid JSON without markdown formatting."
                ],
                [
                    "role" => "user",
                    "content" => $prompt
                ]
            ],
            "response_format" => ["type" => "json_object"],
            "temperature" => 0.7
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            echo "<h2>AI API Request Failed: {$error}</h2>";
            exit;
        }

        $res_data = json_decode($response, true);
        $ai_json = [];
        if (isset($res_data['choices'][0]['message']['content'])) {
            $content = $res_data['choices'][0]['message']['content'];
            $ai_json = json_decode(trim($content), true);
        }

        $exec_summary = isset($ai_json['executive_summary']) ? $ai_json['executive_summary'] : 'Analysis not available.';
        $top_perf = isset($ai_json['top_performers']) ? $ai_json['top_performers'] : 'Data not available.';
        $concerns = isset($ai_json['concerning_trends']) ? $ai_json['concerning_trends'] : 'Data not available.';
        $unethical = isset($ai_json['unethical_behavior']) ? $ai_json['unethical_behavior'] : 'No unethical behavior detected.';
        $recommendations = isset($ai_json['recommendations']) ? $ai_json['recommendations'] : 'No recommendations available.';

        // PHP HTML Template
        $html = '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>HR Attendance Dashboard</title>
            <script src="https://cdn.tailwindcss.com"></script>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <style>
                body { background-color: #f3f4f6; font-family: "Inter", sans-serif; }
                .card { background: white; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); padding: 16px; margin-bottom: 16px; }
                th { background: #e5e7eb; font-weight: 600; text-align: left; padding: 8px; font-size: 0.85rem; }
                td { padding: 8px; border-bottom: 1px solid #e5e7eb; font-size: 0.85rem; }
            </style>
        </head>
        <body class="p-4 md:p-6 lg:p-8">
            <div class="max-w-6xl mx-auto">
                <h1 class="text-2xl font-bold mb-6 text-gray-800">Employee Attendance Dashboard</h1>

                <!-- AI Insights Cards (Row 1) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div class="card border-l-4 border-blue-500">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase">Executive Summary</h3>
                        <p class="text-sm mt-2 text-gray-700">'.$exec_summary.'</p>
                    </div>
                    <div class="card border-l-4 border-green-500">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase">Top Performers</h3>
                        <p class="text-sm mt-2 text-gray-700">'.$top_perf.'</p>
                    </div>
                    <div class="card border-l-4 border-yellow-500">
                        <h3 class="text-xs font-semibold text-gray-500 uppercase">Concerning Trends</h3>
                        <p class="text-sm mt-2 text-gray-700">'.$concerns.'</p>
                    </div>
                </div>

                <!-- AI Insights Cards (Row 2) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="card border-l-4 border-red-500">
                        <h3 class="text-xs font-semibold text-red-600 uppercase">Unethical Behavior / Alerts</h3>
                        <p class="text-sm mt-2 text-gray-700 font-medium">'.$unethical.'</p>
                    </div>
                    <div class="card border-l-4 border-purple-500">
                        <h3 class="text-xs font-semibold text-purple-600 uppercase">HR Recommendations</h3>
                        <p class="text-sm mt-2 text-gray-700">'.$recommendations.'</p>
                    </div>
                </div>

                <!-- Todays Logs -->
                <div class="card">
                    <h2 class="text-lg font-bold mb-4 text-gray-800">Today\'s Attendance Log ('.$end_date.')</h2>
                    <div class="overflow-x-auto max-h-96">
                        <table class="w-full">
                            <thead class="sticky top-0 bg-gray-200">
                                <tr>
                                    <th>Name</th>
                                    <th>In-Time</th>
                                    <th>Out-Time</th>
                                    <th>Status/Comments</th>
                                </tr>
                            </thead>
                            <tbody>';

                if (count($todays_logs) > 0) {
                    foreach ($todays_logs as $log) {
                        $html .= '<tr>
                            <td class="font-medium text-gray-800">'.$log['name'].'</td>
                            <td class="text-gray-600">'.$log['in'].'</td>
                            <td class="text-gray-600">'.$log['out'].'</td>
                            <td class="text-gray-600">'.$log['status'].'</td>
                        </tr>';
                    }
                } else {
                    $html .= '<tr><td colspan="4" class="text-center text-gray-500 py-4">No attendance logs available for today.</td></tr>';
                }

                $html .= '</tbody>
                        </table>
                    </div>
                </div>';

                $chart_names = [];
                $chart_avg_hours = [];

                foreach ($attendance_data as $emp) {
                    $chart_names[] = $emp['name'];
                    $chart_avg_hours[] = $emp['avg_hrs'];
                }

                $html .= '
                <!-- Chart -->
                <div class="card mt-6">
                    <h2 class="text-lg font-bold mb-4 text-gray-800">Average Hours Trend</h2>
                    <div class="w-full" style="height: 400px;">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>

            <script>
                const ctx = document.getElementById("myChart").getContext("2d");
                new Chart(ctx, {
                    type: "bar",
                    data: {
                        labels: '.json_encode($chart_names).',
                        datasets: [{
                            label: "Avg Work Hours",
                            data: '.json_encode($chart_avg_hours).',
                            backgroundColor: "rgba(59, 130, 246, 0.7)",
                            borderColor: "rgba(59, 130, 246, 1)",
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            </script>
        </body>
        </html>';

        header('Content-Type: text/html; charset=utf-8');
        echo $html;
        exit;
    }
}
