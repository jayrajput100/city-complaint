<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ajax_admin extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function update_role_permission()
    {

        $user_type = $this->session->userdata('user_type');
        $admin_id = $this->session->userdata('admin_id');

        $name = $this->input->post('name');
        $status = $this->input->post('status');
        if(!empty($name))
        {
            $arr = explode('-', $name);

            $admin_usertype_id = $arr[0];
            $admin_module_id = $arr[1];
            $operation = strtolower(trim($arr[2]));

            $where = [
                'admin_usertype_id' => $admin_usertype_id,
                'admin_module_id' => $admin_module_id,
                'operation' => $operation,
            ];

            $values = [
                'admin_usertype_id' => $admin_usertype_id,
                'admin_module_id' => $admin_module_id,
                'operation' => $operation,
                'status' => $status,
            ];

            $permission = $this->M_function->get('*', $where, 'permission');

            if (!$permission) {
                $this->M_function->insert($values, 'permission');
            } else {
                $this->M_function->update($where, $values, 'permission');
            }

            // Save logs
            $log_data = [];
            $log_data['data'] = $values;
            $log_data['user_type'] = $user_type;
            $log_data['from_user_id'] = $admin_id;
            $log_data['type'] = 'admin_permission_changed';
            $this->save_logs($log_data);

            $this->ajax_json_response_true('Updated.');
        }
    }

    public function get_role_wise_permission($admin_usertype_id)
    {
        $where = ['admin_usertype_id' => $admin_usertype_id, 'status' => 1];
        $data = $this->M_function->get_all('*', $where, 'permission');
        if ($data) {
            echo json_encode(['status' => true, 'data' => $data]);
        } else {
            echo json_encode(['status' => false, 'data' => []]);
        }
    }

    /*public function get_admin_permission($admin_id)
    {
        $where = ['admin_id' => $admin_id, 'status' => 1];
        $data = $this->M_function->get_all('*', $where, 'permission');
        if ($data) {
            echo json_encode(['status' => true, 'data' => $data]);
        } else {
            echo json_encode(['status' => false, 'data' => []]);
        }
    }

    public function update_admin_permission()
    {

        $name = $this->input->post('name');
        $status = $this->input->post('status');

        $arr = explode('-', $name);

        $admin_id = $arr[0];
        $admin_module_id = $arr[1];
        $operation = strtolower(trim($arr[2]));

        $where = [
            'admin_id' => $admin_id,
            'admin_module_id' => $admin_module_id,
            'operation' => $operation,
        ];

        $values = [
            'admin_id' => $admin_id,
            'admin_module_id' => $admin_module_id,
            'operation' => $operation,
            'status' => $status,
        ];

        $permission = $this->M_function->get('*', $where, 'permission');

        if (!$permission) {
            $this->M_function->insert($values, 'permission');
        } else {
            $this->M_function->update($where, $values, 'permission');
        }

        // Save logs
        $log_data = [];
        $log_data['data'] = $values;
        $log_data['user_type'] = $this->session->userdata('user_type');
        $log_data['from_user_id'] = $this->session->userdata('admin_id');
        $log_data['type'] = 'admin_permission_changed';
        $this->save_logs($log_data);

        $this->ajax_json_response_true('Updated.');

    }*/

    public function ajaxChangePassword()
    {

        $loggedin_userdata = $this->get_admin_userdata();

        $this->load->library('form_validation');
        $this->form_validation->set_rules('old_password', 'Old Password', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');
        $this->form_validation->set_rules('confirm_password', 'Confirm password', 'trim|required|matches[password]');
        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

        if ($this->form_validation->run() !== false) {

            $old_password = $this->input->post('old_password');

            if (sha1($old_password) != $loggedin_userdata['password']) {
                $this->ajax_json_response_false('Old password is incorrect.');
            } else {

                $values = ['password' => sha1($this->input->post('password'))];
                $this->M_function->update(['admin_id' => $loggedin_userdata['admin_id']], $values, 'admin');

                // Save logs
                $log_data = [];
                $log_data['user_type'] = $this->session->userdata('user_type');
                $log_data['from_user_id'] = $this->session->userdata('admin_id');
                $log_data['type'] = 'admin_change_password';
                $log_data['data'] = $this->input->post();
                $this->save_logs($log_data);

                // Return Response
                $this->ajax_json_response_true('Password successfully changed.');

            }

        } else {
            $this->ajax_json_response_false('Fill required fields.');
        }
    }

    public function ajaxRestPassowrd()
    {

        $this->load->library('form_validation');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');

        if ($this->form_validation->run() !== false) {

            $email = strtolower($this->input->post('email'));
            $where = ['email' => $email];
            $userdata = $this->M_function->get('*', $where, 'admin');

            if ($userdata['status'] == '0') {
                $this->ajax_json_response_false('Email not verified. Please verify your email');
            } else if ($userdata['status'] == '2') {
                $this->ajax_json_response_false('Account is temporary diactivated. Please contact administrator.');
            } else if ($userdata['status'] == '1') {

                $password = substr(sha1(rand()), 1, 6) . 'Aa';

                $values = [
                    'password' => sha1($password),
                    'password_updated' => 0,
                ];

                $this->M_function->update(['email' => $email], $values, 'admin');

                $admin_name = ucfirst($userdata['first_name']) . ' ' . $userdata['last_name'];

                $template = $this->M_function->get_email_template('admin_forgot_password', 'admin');
                if ($template) {

                    $subject = $template['subject'];
                    $message = $template['message'];

                    $login_url = site_url('admin/login');
                    $login_url = '<a href="' . $login_url . '">Login</a>';

                    $message = str_replace('{{user_name}}', $admin_name, $message);
                    $message = str_replace('{{email}}', $email, $message);
                    $message = str_replace('{{password}}', $password, $message);
                    $message = str_replace('{{login_url}}', $login_url, $message);

                    $mail_data = [];
                    $mail_data['subject'] = $subject;
                    $mail_data['message'] = $message;

                    $msg = $this->load->view('mail_tmp/common', $mail_data, true);

                    $this->load->helper('email');
                    send_mail($email, $subject, $msg);
                }

                // Save Logs
                $log_data = [];
                $log_data['user_type'] = 'admin';
                $log_data['from_user_id'] = $userdata['admin_id'];
                $log_data['type'] = 'admin_forgot_password';
                $log_data['data'] = $_POST;
                $this->save_logs($log_data);

                $this->ajax_json_response_true('Temporary password has been sent your email.');

            } else {

                $this->ajax_json_response_false('Email ID not registered.');

            }

        }

    }
}
