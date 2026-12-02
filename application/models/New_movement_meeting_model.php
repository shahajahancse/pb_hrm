<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class New_movement_meeting_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function start_meeting($data)
    {
        $this->db->insert('new_movement_meetings', $data);
        return $this->db->insert_id();
    }

    public function get_active_meeting($movement_id)
    {
        $this->db->where('movement_id', $movement_id);
        $this->db->where('end_time', NULL); // Assuming active meeting has no end_time
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('new_movement_meetings');
        return $query->row();
    }

    public function get_meetings_by_movement($movement_id)
    {
        $this->db->where('movement_id', $movement_id);
        $query = $this->db->get('new_movement_meetings');
        return $query->result();
    }

    public function end_meeting($id, $end_time)
    {
        $this->db->where('id', $id);
        return $this->db->update('new_movement_meetings', ['end_time' => $end_time]);
    }
    public function get_last_meeting($movement_id)
    {
        $this->db->where('movement_id', $movement_id);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('new_movement_meetings');
        return $query->row();
    }

    public function update_meeting_feedback($id, $feedback_or_data)
    {
        $this->db->where('id', $id);

        $data = [];
        if (is_array($feedback_or_data)) {
            $data = $feedback_or_data;
        } else {
            $data = ['feedback' => $feedback_or_data];
        }

        return $this->db->update('new_movement_meetings', $data);
    }

    public function get_pending_feedback_meeting($movement_id)
    {
        $this->db->where('movement_id', $movement_id);
        $this->db->where('end_time !=', NULL);
        $this->db->where('feedback', NULL);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        return $this->db->get('new_movement_meetings')->row();
    }

    public function search_clients($query)
    {
        $this->db->select('id, client_name, contact_person, contact_email, contact_phone, contact_job_title, location, latitude, longitude');
        $this->db->from('new_movement_meetings');
        $this->db->like('client_name', $query);
        $this->db->order_by('client_name', 'ASC');
        $this->db->order_by('id', 'ASC');
        $rows = $this->db->get()->result_array();

        $grouped_clients = [];
        foreach ($rows as $row) {
            $client_name = isset($row['client_name']) ? trim($row['client_name']) : '';
            if ($client_name === '') {
                continue;
            }

            if (!isset($grouped_clients[$client_name])) {
                $grouped_clients[$client_name] = [
                    'id' => (int) $row['id'],
                    'contact_id' => (int) $row['id'],
                    'client_name' => $client_name,
                    'contact_person' => isset($row['contact_person']) ? $row['contact_person'] : '',
                    'contact_email' => isset($row['contact_email']) ? $row['contact_email'] : '',
                    'contact_phone' => isset($row['contact_phone']) ? $row['contact_phone'] : '',
                    'contact_job_title' => isset($row['contact_job_title']) ? $row['contact_job_title'] : '',
                    'location' => isset($row['location']) ? $row['location'] : '',
                    'latitude' => isset($row['latitude']) ? $row['latitude'] : '',
                    'longitude' => isset($row['longitude']) ? $row['longitude'] : '',
                    'contacts' => []
                ];
            }

            $contact_key = strtolower(trim((isset($row['contact_person']) ? $row['contact_person'] : '') . '|' . (isset($row['contact_email']) ? $row['contact_email'] : '') . '|' . (isset($row['contact_phone']) ? $row['contact_phone'] : '')));

            if (!isset($grouped_clients[$client_name]['contacts'][$contact_key])) {
                $grouped_clients[$client_name]['contacts'][$contact_key] = [
                    'id' => (int) $row['id'],
                    'contact_id' => (int) $row['id'],
                    'contact_person' => isset($row['contact_person']) ? $row['contact_person'] : '',
                    'contact_email' => isset($row['contact_email']) ? $row['contact_email'] : '',
                    'contact_phone' => isset($row['contact_phone']) ? $row['contact_phone'] : '',
                    'contact_job_title' => isset($row['contact_job_title']) ? $row['contact_job_title'] : '',
                    'location' => isset($row['location']) ? $row['location'] : '',
                    'latitude' => isset($row['latitude']) ? $row['latitude'] : '',
                    'longitude' => isset($row['longitude']) ? $row['longitude'] : ''
                ];
            }
        }

        $result = [];
        foreach ($grouped_clients as $client_data) {
            $client_data['contacts'] = array_values($client_data['contacts']);
            $result[] = $client_data;
            if (count($result) >= 10) {
                break;
            }
        }

        return $result;
    }

    public function get_meeting_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('new_movement_meetings')->row();
    }

}
