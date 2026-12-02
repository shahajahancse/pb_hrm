<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH . 'libraries/API_Controller.php';
/**
 * Cron Controller
 *
 * Handles scheduled tasks for attendance processing and push notifications.
 *
 * Cron Job Setup:
 *   Noon Reminder (12:00 PM):
 *     0 6 * * * curl -s "https://yourserver.com/smarthr/index.php/cron/noon_reminder?key=SMART_HRM_CRON_2025" > /dev/null 2>&1
 *
 *   Night Summary (10:00 PM):
 *     0 16 * * * curl -s "https://yourserver.com/smarthr/index.php/cron/daily_attendance?key=SMART_HRM_CRON_2025" > /dev/null 2>&1
 *
 *  (Server time is UTC, so 12 PM BD = 6 AM UTC, 10 PM BD = 4 PM UTC)
 */
class Cron extends API_Controller
{
    // Secret key to prevent unauthorized access
    private $cron_key = 'ijfiowejfweijweiwe0i98ik0d9ew8rwij0u';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Attendance_model');
        $this->load->helper('general');
        set_time_limit(0);
        ini_set('memory_limit', '512M');
    }

    // =========================================================
    // PRIVATE: Verify secret key
    // =========================================================
    private function _verify_key()
    {
        $key = $this->input->get('key');
        if ($key !== $this->cron_key) {
            $this->output
                ->set_status_header(403)
                ->set_output(json_encode(['status' => false, 'message' => 'Unauthorized']));
            exit;
        }
    }

    public function noon_reminder()
    {
        $today = date('Y-m-d');
        $notified = 0;

        // --- Group 1: যারা punch-in করেছে — individual (in-time আলাদা) ---
        $punched_in = $this->db
            ->select('a.clock_in, a.late_status, e.device_id')
            ->from('xin_attendance_time as a')
            ->join('xin_employees as e', 'e.user_id = a.employee_id', 'left')
            ->where('a.attendance_date', $today)
            ->where('a.clock_in IS NOT NULL')
            ->where('a.clock_in !=', '')
            ->where_not_in('a.status', ['Holiday', 'Off Day', 'Leave'])
            ->where('e.device_id IS NOT NULL')
            ->where('e.device_id !=', '')
            ->where_in('e.status', [1, 4, 5]) // Active, Intern, etc
            ->where_not_in('e.user_role_id', [1]) // Exclude Admin roles only
            ->get()->result();

        foreach ($punched_in as $i => $row) {
            if (empty($row->device_id))
                continue;
            if ($i % 10 === 0)
                $this->db->reconnect();
            $in = date('h:i A', strtotime($row->clock_in));
            $late = $row->late_status == 1 ? ' ⚠️ (লেট)' : ' ✅';
            send_firebase_notification(
                [$row->device_id],
                "📋 উপস্থিতি নিশ্চিতকরণ - " . date('d M Y'),
                "ইন-টাইম{$late}: {$in}",
                ['type' => 'attendance_noon_confirm', 'date' => $today]
            );
            $notified++;
        }

        // --- Group 2: যারা আসেনি — একটাই batch call ---
        $not_in = $this->db
            ->select('e.device_id')
            ->from('xin_employees as e')
            ->where_in('e.status', [1, 4, 5])
            ->where('e.device_id IS NOT NULL')
            ->where('e.device_id !=', '')
            ->where_not_in('e.user_role_id', [1]) // Exclude Admin roles only
            ->where("e.user_id NOT IN (
                SELECT employee_id FROM xin_attendance_time
                WHERE attendance_date = '{$today}'
                AND clock_in IS NOT NULL AND clock_in != ''
                AND status NOT IN ('Holiday', 'Off Day', 'Leave')
            )")
            ->get()->result();

        $absent_tokens = array_values(array_filter(array_column($not_in, 'device_id')));
        if (!empty($absent_tokens)) {
            // FCM allows up to 500 tokens per call — chunk if needed
            foreach (array_chunk($absent_tokens, 400) as $chunk) {
                send_firebase_notification(
                    $chunk,
                    "⚠️ উপস্থিতি রিমাইন্ডার - " . date('d M Y'),
                    "আপনার আজকের উপস্থিতি এখনও রেকর্ড হয়নি। অফিসে আসুন বা HR-কে জানান।",
                    ['type' => 'attendance_reminder', 'date' => $today]
                );
            }
            $notified += count($absent_tokens);
        }

        echo json_encode([
            'status' => 'success',
            'date' => $today,
            'confirmed' => count($punched_in),
            'reminded' => count($not_in),
            'total_notified' => $notified
        ]);
    }


    public function daily_attendance()
    {
        $today = date('Y-m-d');

        // Fetch all attendance results in ONE query
        $results = $this->db
            ->select('a.status, a.clock_in, a.clock_out, a.late_status, e.device_id')
            ->from('xin_attendance_time as a')
            ->join('xin_employees as e', 'e.user_id = a.employee_id', 'left')
            ->where('a.attendance_date', $today)
            ->where('e.device_id IS NOT NULL')
            ->where('e.device_id !=', '')
            ->where_in('e.status', [1, 4, 5]) // Active, Intern, etc
            ->where_not_in('e.user_role_id', [1]) // Exclude Admin roles only, allow managers/employees
            ->where_not_in('a.status', ['Holiday', 'Off Day'])
            ->get()->result();

        // Separate: Absent/Leave can be batched, others are individual
        $batch_absent = [];
        $batch_leave = [];
        $individual = []; // Present, HalfDay — have different times
        foreach ($results as $row) {
            if (empty($row->device_id))
                continue;
            if ($row->status === 'Absent')
                $batch_absent[] = $row->device_id;
            elseif ($row->status === 'Leave')
                $batch_leave[] = $row->device_id;
            else
                $individual[] = $row;
        }

        $title = "📋 আজকের উপস্থিতি - " . date('d M Y');
        $notified = 0;

        // Batch: Absent
        foreach (array_chunk($batch_absent, 400) as $chunk) {
            send_firebase_notification($chunk, $title, "অনুপস্থিত ❌ | আজকের উপস্থিতি রেকর্ড হয়নি।", ['type' => 'attendance_summary', 'date' => $today]);
        }
        $notified += count($batch_absent);

        // Batch: Leave
        foreach (array_chunk($batch_leave, 400) as $chunk) {
            send_firebase_notification($chunk, $title, "ছুটি 🏖️ | আপনার অনুমোদিত ছুটি আজ।", ['type' => 'attendance_summary', 'date' => $today]);
        }
        $notified += count($batch_leave);

        // Individual: Present / HalfDay (different in/out times per person)
        foreach ($individual as $i => $row) {
            if ($i % 10 === 0)
                $this->db->reconnect();
            send_firebase_notification(
                [$row->device_id],
                $title,
                $this->_build_notification_body($row, 'আজকের', 'আজ'),
                ['type' => 'attendance_summary', 'date' => $today]
            );
            $notified++;
        }

        echo json_encode([
            'status' => 'success',
            'date' => $today,
            'notified' => $notified
        ]);
    }

    public function yesterday_attendance()
    {
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        $emp_ids = $this->db
            ->select('user_id')
            ->where_in('status', [1, 4, 5])
            ->get('xin_employees')
            ->result_array();
        $emp_ids = array_column($emp_ids, 'user_id');

        // Optional: Run attn_process for yesterday if not already run?
        // Usually daily_attendance handles it, but just in case
        // $this->Attendance_model->attn_process($yesterday, $emp_ids, null);

        // Fetch all attendance results in ONE query
        $results = $this->db
            ->select('a.status, a.clock_in, a.clock_out, a.late_status, e.device_id')
            ->from('xin_attendance_time as a')
            ->join('xin_employees as e', 'e.user_id = a.employee_id', 'left')
            ->where('a.attendance_date', $yesterday)
            ->where('e.device_id IS NOT NULL')
            ->where('e.device_id !=', '')
            ->where_in('e.status', [1, 4, 5]) // Active, Intern, etc
            ->where_not_in('e.user_role_id', [1]) // Exclude Admin roles only, allow managers/employees
            ->where_not_in('a.status', ['Holiday', 'Off Day'])
            ->get()->result();

        // Separate: Absent/Leave can be batched, others are individual
        $batch_absent = [];
        $batch_leave = [];
        $individual = []; // Present, HalfDay — have different times
        foreach ($results as $row) {
            if (empty($row->device_id)) {
                continue;
            }
            if ($row->status === 'Absent') {
                $batch_absent[] = $row->device_id;
            } elseif ($row->status === 'Leave') {
                $batch_leave[] = $row->device_id;
            } else {
                $individual[] = $row;
            }
        }

        $title = "📋 গতকালের উপস্থিতি - " . date('d M Y', strtotime($yesterday));
        $notified = 0;

        // Batch: Absent
        foreach (array_chunk($batch_absent, 400) as $chunk) {
            send_firebase_notification($chunk, $title, "অনুপস্থিত ❌ | গতকালের উপস্থিতি রেকর্ড হয়নি।", ['type' => 'attendance_summary', 'date' => $yesterday]);
        }
        $notified += count($batch_absent);

        // Batch: Leave
        foreach (array_chunk($batch_leave, 400) as $chunk) {
            send_firebase_notification($chunk, $title, "ছুটি 🏖️ | আপনার অনুমোদিত ছুটি ছিলো।", ['type' => 'attendance_summary', 'date' => $yesterday]);
        }
        $notified += count($batch_leave);

        // Individual: Present / HalfDay (different in/out times per person)
        foreach ($individual as $i => $row) {
            if ($i % 10 === 0)
                $this->db->reconnect();
            send_firebase_notification(
                [$row->device_id],
                $title,
                $this->_build_notification_body($row, 'গতকালের', 'গতকাল'),
                ['type' => 'attendance_summary', 'date' => $yesterday]
            );
            $notified++;
        }

        echo json_encode([
            'status' => 'success',
            'date' => $yesterday,
            'notified' => $notified
        ]);
    }

    // =========================================================
    // PRIVATE: Build notification message based on status
    // =========================================================
    private function _build_notification_body($row, $day_label = 'আজকের', $day_label_short = 'আজ')
    {
        $in = !empty($row->clock_in) ? date('h:i A', strtotime($row->clock_in)) : '-';
        $out = !empty($row->clock_out) ? date('h:i A', strtotime($row->clock_out)) : '-';
        $status = $row->status;

        switch ($status) {
            case 'Present':
                if ($row->late_status == 1) {
                    return "উপস্থিত ⚠️ (লেট) | ইন: {$in} | আউট: {$out} ";
                }
                return "উপস্থিত ✅ | ইন: {$in} | আউট: {$out} ";

            case 'HalfDay':
                return "ইন: {$in} | আউট: {$out} ";

            case 'Absent':
                return "অনুপস্থিত ❌ | {$day_label} উপস্থিতি রেকর্ড হয়নি।";

            case 'Leave':
                return "ছুটি 🏖️ | আপনার অনুমোদিত ছুটি {$day_label_short}।";

            default:
                return "{$day_label} উপস্থিতি: {$status} | ইন: {$in} | আউট: {$out} ";
        }
    }

    /**
     * ZK Device Cron Sync
     * URL: http://yourserver/smarthr/index.php/cron/zk_sync_cron
     */
    public function getAttendanceFromDevice($ipAddress, $portNumber, $fromDate, $toDate)
    {
        try {
            $base_url = "http://139.59.106.24:5000/get-attendance";
            $curlOptions = [
                CURLOPT_URL => $base_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'ip' => $ipAddress,
                    'port' => (int)$portNumber,
                    'from_date' => $fromDate,
                    'to_date' => $toDate
                ]),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json'
                ]
            ];
            $curlHandle = curl_init();
            curl_setopt_array($curlHandle, $curlOptions);
            $response = curl_exec($curlHandle);
            curl_close($curlHandle);
            return $response;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * ZK Device Cron Sync via Microservice
     * URL: http://yourserver/smarthr/index.php/cron/zk_sync_cron
     */
    public function zk_sync_cron()
    {
        $ip = $this->input->get('ip') ? $this->input->get('ip') : '103.237.78.94';
        $port = $this->input->get('port') ? intval($this->input->get('port')) : 4370;
        $fromDate = $this->input->get('from_date') ? $this->input->get('from_date') : date('Y-m-d');
        $toDate = $this->input->get('to_date') ? $this->input->get('to_date') : date('Y-m-d');

        $rawResponse = $this->getAttendanceFromDevice($ip, $port, $fromDate, $toDate);

        if (!$rawResponse) {
            echo json_encode(['status' => false, 'message' => 'No response from ZK Microservice']);
            return;
        }

        $resData = json_decode($rawResponse, true);

        if (!$resData) {
            echo json_encode(['status' => false, 'message' => 'Invalid JSON from Microservice', 'raw' => $rawResponse]);
            return;
        }

        if (isset($resData['status']) && $resData['status'] === 'error') {
            echo json_encode([
                'status' => false,
                'message' => 'Device Error: ' . (isset($resData['message']) ? $resData['message'] : 'Unknown error'),
                'data' => $resData
            ]);
            return;
        }

        $logs = [];
        if (isset($resData['data']) && is_array($resData['data'])) {
            $logs = $resData['data'];
        } else if (is_array($resData) && !isset($resData['status'])) {
            $logs = $resData;
        }

        $new_count = 0;
        foreach ($logs as $item) {
            $user_id = isset($item['user_id']) ? $item['user_id'] : (isset($item['member_id']) ? $item['member_id'] : (isset($item['uid']) ? $item['uid'] : null));
            $check_time = isset($item['timestamp']) ? $item['timestamp'] : (isset($item['date_time']) ? $item['date_time'] : null);

            if (empty($user_id) || empty($check_time)) continue;

            $user_id = trim($user_id);
            $check_time = trim($check_time);

            $start_window = date('Y-m-d H:i:s', strtotime($check_time) - 60);
            $end_window   = date('Y-m-d H:i:s', strtotime($check_time) + 60);

            $exist = $this->db->where('proxi_id', $user_id)
                ->where('date_time >=', $start_window)
                ->where('date_time <=', $end_window)
                ->count_all_results('xin_att_machine');

            if ($exist == 0) {
                $data = [
                    'proxi_id' => $user_id,
                    'date_time' => $check_time
                ];
                $this->db->insert('xin_att_machine', $data);
                $new_count++;

                $employee = $this->db->where('proxi_id', $user_id)->get('xin_proxi')->row();
                if (!empty($employee) && !empty($employee->emp_id)) {
                    $employeeIds = [$employee->emp_id];
                    try {
                        $this->Attendance_model->attn_process(date('Y-m-d', strtotime($check_time)), $employeeIds);
                    } catch (Exception $e) {}

                    try {
                        $emp_info = $this->db->where('user_id', $employee->emp_id)->get('xin_employees')->row();
                        if (!empty($emp_info) && !empty($emp_info->device_id)) {
                            $formatted_time_12h = date('Y-m-d h:i:s A', strtotime($check_time));
                            send_firebase_notification(
                                [$emp_info->device_id],
                                'লগ পাওয়া গেছে',
                                'পাঞ্চ লগ পাওয়া গেছে ' . $formatted_time_12h . ' সময়ে'
                            );
                        }
                    } catch (Exception $e) {}
                }
            }
        }

        echo json_encode([
            'status' => true,
            'message' => 'ZK Device sync completed',
            'total_fetched' => count($logs),
            'new_inserted' => $new_count,
            'microservice_response' => $resData
        ]);
    }

}
