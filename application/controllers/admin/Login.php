<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Login extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {

        $this->check_admin_session(1);

        $data = array(
            'action_url' => current_url(),
        );

        $this->load->view('admin/auth/login', $data);
    }

    public function logout()
    {

        log_message('error', $this->uri->uri_string() . ' => admin logout session --- ' . json_encode($ci->session->userdata));

        $admin_id = $this->session->userdata('admin_id');
        $user_type = $this->session->userdata('user_type');
        $user_data = $this->session->all_userdata();

        foreach ($user_data as $key => $value) {
            if ($key != 'session_id' && $key != 'ip_address' && $key != 'user_agent' && $key != 'last_activity') {
                $this->session->unset_userdata($key);
            }
        }

        $this->session->set_userdata('logged_in', false);
        $this->session->set_userdata('user_type', '');

        /* Save Logs */
        $log_data = [];
        $log_data['user_type'] = $user_type;
        $log_data['from_user_id'] = $admin_id;
        $log_data['type'] = 'logout';
        $log_data['data'] = $_POST;
        $this->save_logs($log_data);

        redirect('admin/login');

    }

    public function change_password()
    {
        $this->data = ['title' => 'Change Password'];
        $this->load->view('admin/auth/change_password');
    }

    public function reset_password()
    {
        $this->load->view('admin/auth/reset_password');
    }

    public function ajaxSignIn()
    {

        $this->load->library('form_validation');

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

        if ($this->form_validation->run() !== false) {

            $email = strtolower($this->input->post('email'));
            $password = $this->input->post('password');

            $post_data = array(
                'email' => $email,
                'password' => sha1($password),
            );

            $userdata = $this->M_function->get('*', $post_data, 'admin');

            if ($userdata && $userdata['status'] == '0') {
                $error = 'Account is inactive.';
            } else if ($userdata) {

                $where = ['admin_usertype_id' => $userdata['admin_usertype_id']];
                $roles = $this->M_function->get('user_type', $where, 'admin_usertype');
                $user_type = $roles['user_type'];

                // Save Logs
                $log_data = [];
                $log_data['user_type'] = $user_type;
                $log_data['from_user_id'] = $userdata['admin_id'];
                $log_data['type'] = 'login';
                $log_data['data'] = $_POST;
                $this->save_logs($log_data);
                // Save Logs

                $session_arr = array(
                    'logged_in' => true,
                    'admin_id' => $userdata['admin_id'],
                    'admin_usertype_id' => $userdata['admin_usertype_id'],
                    'user_type' => $user_type,
                    'admin_first_name' => $userdata['first_name'],
                    'admin_last_name' => $userdata['last_name'],
                );

                $this->session->set_userdata($session_arr);

                // get user/role wise permission
                $redirectTo = $this->get_permission();
                
                $returnArr = [
                    'status' => true,
                    'response_message' => 'Sign In Successfull.',
                    'redirectTo' => $redirectTo,
                ];

                echo json_encode($returnArr);
                die;

            } else {

                $error = 'Invalid email or password';
            }

            $this->ajax_json_response_false($error);
        }
    }

}
