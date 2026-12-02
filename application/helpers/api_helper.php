<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
if ( ! function_exists('api_auth'))
{
    function api_auth($var)
    {
        $Token = str_replace('Bearer ', '', $var);

        $CI =&  get_instance();
        $CI->db->from('api_keys')->where('api_key', $Token);
        $q = $CI->db->get()->row();
        if (!empty($q)) {
            // Check if token has expired
            if (!empty($q->expire_time) && strtotime($q->expire_time) <= time()) {
                return array(
                    'user_info' => '',
                    'status'    => false,
                    'message'   => 'Token has expired. Please login again.'
                );
            }
            $CI->db->select('
                e.user_id,
                e.username,
                e.employee_id,
                e.first_name,
                e.last_name,
                e.email,
                e.date_of_birth,
                e.gender,
                e.status,
                e.user_role_id,
                e.is_emp_lead,
                e.lead_user_id,
                e.is_management,
                e.active_lunch,
                e.department_id,
                e.designation_id,
                e.date_of_joining,
                e.notify_incre_prob,
                e.notify_incre_prob,
                e.marital_status,
                e.salary,
                e.basic_salary,
                e.floor_status,
                e.contact_no,
                d.department_name,
                de.designation_name,
                xin_employee_bankaccount.account_number,
                e.profile_picture
            ');
            $CI->db->from('xin_employees AS e');
            $CI->db->join('xin_departments AS d', 'e.department_id = d.department_id', 'left');
            $CI->db->join('xin_employee_bankaccount ', 'e.user_id = xin_employee_bankaccount.employee_id', 'left');
            $CI->db->join('xin_designations AS de', 'e.designation_id = de.designation_id', 'inner');
            $CI->db->where('e.user_id', $q->user_id);
            $query = $CI->db->get()->row();

            $imageUrl = base_url('uploads/profile/' . $query->profile_picture);
            $file_extention = $query->profile_picture;
            // dd($imageUrl);

            if ( $query->profile_picture == "") {
                $file_extention = ($query->gender == 'Male') ? 'default_male.jpg' : 'default_female.jpg';
                $imageUrl = base_url('uploads/profile/' . $file_extention);
            }

            // Use local file path for file_get_contents to avoid HTTP requests
            $localFilePath = FCPATH . 'uploads/profile/' . $file_extention;
            if (file_exists($localFilePath)) {
                $imageData = file_get_contents($localFilePath);
                $extension = pathinfo($file_extention, PATHINFO_EXTENSION);
                $base64Image = 'data:image/' . $extension . ';base64,' . base64_encode($imageData);
                $query->profile_picture = $base64Image;
            } else {
                // If file doesn't exist, set to null or default
                $query->profile_picture = null;
            }
            $sql = [];
            if (empty($sql)) {
                $sql = array('official_number'=> null );
            }
            $mergedObject = (object) array_merge((array) $query, (array) $sql);
            $data = array(
                'user_info' => $mergedObject,
                'status'    => true,
            );
        }else{
            $data = array(
                'user_info' => '',
                'status'    => false,
                'message'   => 'Unauthorized Access or Invalid Token'
            );
        }
        return $data;
    }
}
