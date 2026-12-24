<?php

ob_start();

defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{

    public $logged_in = false;
    public $user_type = false;

    public $slug = '';
    public $permission = [];

    public function __construct()
    {
        parent::__construct();
        $this->clear_cache();

        $this->slug = $this->uri->segment(1);
       $logged_in= $this->session->userdata('logged_in');
       if($logged_in)
       {
        $this->get_permission();
        $this->permission = json_decode($this->session->userdata('permission'), true);
       }
    }

    public function clear_cache()
    {
        $this->output->set_header("Cache-Control: no-store, no-cache, must-revalidate, no-transform, max-age=0, post-check=0, pre-check=0");
        $this->output->set_header("Pragma: no-cache");
    }

    public function logout_user_if_idle()
    {

        $timeout = $this->session->userdata('timeout');

        if ($timeout) {

            $user_type = $this->get_user_type();

            // 1 hour for admin
            $inactive = 3600;

            $timenow = time();
            $session_life = $timenow - $inactive;

            if ($session_life > $timeout) {

                // Logout...

                $login_as_admin = $this->session->userdata('login_as_admin');

                if ($login_as_admin) {
                    $admin_id = $this->session->userdata('admin_id');
                }

                if ($user_type == 'admin') {

                    $from_user_id = $this->session->userdata('admin_id');

                    $login_url = 'admin';

                }

                if (!$from_user_id) {
                    $this->session->sess_destroy();
                    redirect('home');
                }

                $log_data = [];
                $log_data['user_type'] = $user_type;
                $log_data['from_user_id'] = $from_user_id;
                $log_data['type'] = 'logout';
                $log_data['data'] = $_POST;
                $this->save_logs($log_data);

                if ($login_as_admin && $user_type != 'admin') {

                    /* If admin logged in another user type */
                    $this->session->set_userdata('logged_in', true);
                    $this->session->set_userdata('user_type', 'admin');
                    $this->session->set_userdata('admin_id', $admin_id);

                    redirect('admin/dashboard');

                } else {

                    $this->empty_token();

                    $this->session->unset_userdata('logged_in');

                    $this->session->sess_destroy();

                    redirect($login_url);

                }

            }

        }

        $this->session->set_userdata('timeout', time());

    }

    public function unset_csrf()
    {
        //    CI FORM VALIDATION
        unset($_POST['mycsrftokenname']);
    }

    public function mpr($post)
    {
        echo '<pre>';
        print_r($post);
    }

    public function mprd($post)
    {
        echo '<pre>';
        print_r($post);
        die();
    }

    public function web_check_required_param($field, $title, $validate = 'trim|required')
    {
        // for website
        $this->load->library('form_validation');
        $this->form_validation->set_rules($field, $title, $validate);
        $this->form_validation->set_error_delimiters('', '');
        if ($this->form_validation->run() == false) {
            $this->ajax_json_response_false("$title is required field.");
        }
    }

    public function check_required_param($field, $title, $validate = 'trim|required')
    {

        // for app
        $this->load->library('form_validation');
        $this->form_validation->set_rules($field, $title, $validate);
        $this->form_validation->set_error_delimiters('', '');
        if ($this->form_validation->run() == false) {
            $this->api_response_false("$title is required field.");
        }

    }

    public function notnull($data = [])
    {

        if (!$data) {
            return array();
        }

        foreach ($data as $key => $value) {
            $value = is_array($value) ? $this->notnull($value) : $value;
            $data[$key] = ($value != null && $value) ? $value : '';
        }

        return $data;

    }

    public function check_admin_session($index = 0)
    {

        $logged_in = $this->session->userdata('logged_in');
        $admin_id = $this->session->userdata('admin_id');
        $user_type = $this->session->userdata('user_type');

        if (!$logged_in && $index == 0) {
            // if no one logged in then..
            redirect('home');
        } else if ($logged_in && $index == 1) {
            // if admin login ..
            redirect(site_url('admin/dashboard'));
        }

    }

    public function get_admin_userdata()
    {
        return $this->M_function->get('*', ['admin_id' => $this->session->userdata('admin_id')], 'admin');
    }

    public function unlink_profile_pic($image)
    {
        $path = PROFILE_PIC_URL . $image;
        if (file_exists($path)) {
            unlink($path);
        }
        return true;
    }

    public function get_visitor_ip()
    {
        return $this->session->userdata('local_ip_address');
    }

    public function check_phone_exist_in_system($post)
    {

        // check if phone number registered in system.

        $phone = $post['phone'];

        $user_type = $post['user_type'];

        $user_id = $post['user_id'];

        if ($user_type == 'patient') {

            // if patient profile

            if ($this->exists_patient_phone($phone, $user_id)) {

                // if not exist as patient

                return true;

            } else if ($this->exists_provider_phone($phone)) {
                // if not exist as practitioner
                return true;

            } else if ($this->exists_pharmacy_phone($phone)) {

                // if not exist as pharmacy

                return true;

            }

        }

        if ($user_type == 'provider') {

            // if patient practitioner

            if ($this->exists_provider_phone($phone, $user_id)) {

                // if not exist as patient

                return true;

            } else if ($this->exists_patient_phone($phone)) {

                // if not exist as practitioner

                return true;

            } else if ($this->exists_pharmacy_phone($phone)) {

                // if not exist as pharmacy

                return true;

            }

        }

        if ($user_type == 'pharmacy') {

            // if patient pharmacy

            if ($this->exists_pharmacy_phone($phone, $user_id)) {

                // if not exist as patient

                return true;

            } else if ($this->exists_patient_phone($phone)) {

                // if not exist as practitioner

                return true;

            } else if ($this->exists_provider_phone($phone)) {

                // if not exist as pharmacy

                return true;

            }

        }

        return false;

    }

    public function to_decimal($no)
    {
        return number_format($no, 2, '.', '');
    }

    public function cart_empty()
    {

        $patient_id = $this->session->userdata('patient_id');

        $this->M_function->delete(['patient_id' => $patient_id], 'cart');

        return true;

    }

    public function check_cart_empty()
    {
        $patient_id = $this->session->userdata('patient_id');
        return $this->M_function->get('cart_id,ip,patient_id,service_type,service_type,service_type_price', ['patient_id' => $patient_id], 'cart');
    }

    public function get_setting_values($keys = [])
    {
        $return = [];
        if ($keys) {
            $where = ['setting_key' => $keys];
        } else {
            $where = [];
        }
        $data = $this->M_function->get_all('setting_key,setting_value', $where, 'setting');
        foreach ($data as $row) {
            $return[$row['setting_key']] = $row['setting_value'];
        }
        return $return;
    }

    public function get_visitor_data()
    {

        $this->load->library('user_agent');

        return array(

            'ip' => $this->session->userdata('local_ip_address'),

            'browser' => $this->agent->browser(),

            'browser_ver' => $this->agent->version(),

            'os' => $this->agent->platform(),

            'mobile' => $this->agent->mobile(),

        );

    }

    public function save_logs($post)
    {
        $values = [];
        $user_agent = $this->get_visitor_data();
        $user_agent['data'] = isset($post['data']) ? $post['data'] : [];
        $login_as_admin = $this->session->userdata('login_as_admin');
        if ($login_as_admin) {
            $user_agent['login_as_admin'] = $login_as_admin;
        }
        $values['user_type'] = isset($post['user_type']) ? $post['user_type'] : '';
        $values['from_user_id'] = $post['from_user_id'];
        $values['type'] = $post['type'];
        $values['log_data'] = serialize($user_agent);
        $this->M_function->insert($values, 'logs');
    }

    public function get_user_type()
    {
        // FROM SESSION GET CURRENT LOGGED USER TYPE
        $user_type = $this->session->userdata('user_type');
        if ($user_type == 'admin' || $user_type == 'super_admin' || $user_type == 'admin_user') {
            return 'admin';
        }
    }

    public function ajax_json_response_false($message = 'Something went wrong. Try again.')
    {
        echo json_encode(['status' => false, 'response_message' => $message]);
        die;
    }

    public function ajax_json_response_true($message = 'Success.')
    {
        echo json_encode(['status' => true, 'response_message' => $message]);
        die;
    }

    // API FUNCTIONS

    public function api_response_false($message = 'Something went wrong. Try again.')
    {
        $this->response[] = array(
            'status' => false,
            'response_message' => $message,
        );
        echo json_encode(array('response' => $this->response));
        die;
    }

    public function api_response_true($message = 'Success.')
    {
        $this->response[] = array(
            'status' => true,
            'response_message' => $message,
        );
        echo json_encode(array('response' => $this->response));
        die;
    }

    public function get_auth_token()
    {

        // FOR PATIENT ONLY

        // FOR PRACTITIONER CHECK get_provider_auth_token();

        $token = $this->input->get_request_header('XAuthorization');

        if (!$token) {

            $this->response[] = array(

                'status' => false,

                'screen_code' => 1001, // logout user

                'response_message' => 'Authorization failed. Token not set.',

            );

            echo json_encode(array('response' => $this->response));

            die;

        } else {

            if (!isset($_REQUEST['patient_id']) || !$_REQUEST['patient_id']) {

                $this->response[] = array(

                    'status' => false,

                    'screen_code' => 1001, // logout user

                    'response_message' => 'Authorization failed. Patient ID not set.',

                );

                echo json_encode(array('response' => $this->response));

                die;

            } else {

                $where = [
                    'patient_id' => $_REQUEST['patient_id'],
                    'login_token' => $token,
                    'status' => 1,
                ];

                $userdata = $this->M_function->get_patient_data($_REQUEST['patient_id']);

                if (!$userdata) {
                    $this->response[] = array(
                        'status' => false,
                        'screen_code' => 1001, // logout user
                        'response_message' => 'Authorization failed. Token mismatch.',
                    );
                    echo json_encode(array('response' => $this->response));
                    die;
                }

                $userdata['dob'] = date('d-m-Y', strtotime($userdata['dob']));

                return $userdata;

            }

        }

    }

    public function get_timezones()
    {

        $return = '<option value="">Select timezone</option>';

        $data = $this->M_function->get_all_timezone();

        if ($data) {

            foreach ($data as $row) {

                $return .= '<option value="' . $row['timezone_id'] . '">' . $row['timezone'] . '</option>';

            }

        }

        return $return;

    }

    public function curl_send($post)
    {

        $headers = array(

            'Authorization: key=' . FIREBASE_SERVER_KEY,

            'Content-Type: application/json',

        );

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');

        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);

        $result = curl_exec($ch);

        curl_close($ch);

        return $result;

    }

    public function save_update_profile_log($old_userdata, $new_userdata)
    {

        if ($old_userdata && $new_userdata) {

            $changes = false;

            foreach ($old_userdata as $old_userdata_field => $old_userdata_val) {

                foreach ($new_userdata as $new_userdata_field => $new_userdata_val) {

                    if (($old_userdata_field == $new_userdata_field) && (trim($old_userdata_val) != trim($new_userdata_val))) {

                        // Save Logs

                        $changes[] = array(

                            'field' => $old_userdata_field,

                            'old_value' => $old_userdata_val,

                            'new_value' => $new_userdata_val,

                        );

                        // Save Logs

                    }

                }

            }

            if ($changes) {

                $data = $this->get_visitor_data();

                $data['changes'] = $changes;

                $log_data['user_type'] = 'patient';

                $log_data['from_user_id'] = $old_userdata['patient_id'];

                $log_data['type'] = 'personal_profile_update';

                $log_data['log_data'] = serialize($data);

                $this->M_function->insert($log_data, 'logs');

            }

        }

        return true;

    }

    public function alpha_dash_space()
    {
        return true;
    }

    public function validate_phone_num($input)
    {
        return (!preg_match("/^[0-9*#+]+$/", $input)) ? false : true;
    }

    public function check_boolean($field)
    {

        if (!$field || $field == 'false' || $field == '0') {

            return 0;

        } else {

            return 1;

        }

    }

    public function get_permission()
    {
        $this->load->model('M_role');

            $admin_id=$this->session->userdata('admin_id');
            $admin_usertype_id=$this->session->userdata('admin_usertype_id');

        $user_wise_data = $this->M_role->get_admin_permissions($admin_id);
        $role_wise_data = $this->M_role->get_role_permissions($admin_usertype_id);

        if ($user_wise_data && $role_wise_data) {
            $permission = array_replace_recursive($user_wise_data, $role_wise_data);
        } else if ($user_wise_data) {
            $permission = $user_wise_data;
        } else if ($role_wise_data) {
            $permission = $role_wise_data;
        }

        // $this->mprd($permission);

        $this->session->set_userdata('permission', json_encode($permission));

        reset($permission);
        $redirectTo = site_url(key($permission));

        return $redirectTo;

    }
}
