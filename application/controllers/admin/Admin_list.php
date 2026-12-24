<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Admin_list extends MY_Controller
{

    public $table = 'admin';

    public function __construct()
    {
        parent::__construct();
        $this->check_admin_session();
    }

    public function index()
    {
        // validate access right
        validate_permission($this->slug);

        $this->data = [
            'title' => 'Admin list',
            'active_' . $this->slug => true,
        ];

        // $this->mprd($this->data);
        $this->load->view('admin/pages/admin_list');
    }

    public function ajax_get_all_admin_user()
    {

        $data = array();

        $select = 'admin.admin_id,admin.first_name,admin.middle_name,admin.last_name,admin.email,admin.status,
        admin_usertype.user_type';

        // $colsArr=explode($select,',');
        $colsArr = [
            'admin.admin_id',
            'admin.first_name',
            'admin.email',
            'admin.status',
            'admin_usertype.user_type',
        ];

        $_POST['select'] = $select;
        $_POST['table'] = 'admin';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr;

        $_POST['join'] = [
            [
                'table' => 'admin_usertype',
                'column' => 'admin_usertype_id',
                'type' => 'inner',
                'ref' => 'admin.admin_usertype_id',
            ],
        ];

        $_POST['where'] = [
            // 'appointment.in_rural' => 0
        ];

        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['admin.status'] = $_POST['status'];
        }

        if (isset($_POST['admin_usertype_id']) && $_POST['admin_usertype_id'] != '') {
            $_POST['where']['admin.admin_usertype_id'] = $_POST['admin_usertype_id'];
        }

        $response = $this->M_function->get_all_datatable_record();

        if ($response) {

            foreach ($response as $row) {

                if ($row['status'] == 1) {
                    // Active status
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['admin_id'] . '" data-status="2" data-table="' . $this->table . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                } else if ($row['status'] == 2) {
                    // DeActive status
                    $row['status'] = '<label class="label label-danger">Deactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['admin_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                } else {
                    // InActive status(Email Not verified)
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['admin_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

                $btn_update = '<a href="javascript:void(0);" data-target="#mdlSaveAdmin" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['admin_id'] . '" data-table="' . $this->table . '"><i class="fa fa-edit"></i> Edit</a>';

                //$btn_permission = '<a href="admin-permissions/' . $row['admin_id'] . '" class="dropdown-item" data-id="' . $row['admin_id'] . '" data-table="' . $this->table . '"><i class="fa fa-lock"></i> Permissions</a>';

                // Action Dropdown button
                $btn_group = '<div class="btn-group">
                <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Action
                </button>
                <div class="dropdown-menu">';

                $btn_group .= $btn_active_inactive;
                $btn_group .= $btn_update;
                //$btn_group .= $btn_permission;

                $btn_group .= '</div></div>';

                $name = ucfirst($row['first_name']) . ' ' . $row['middle_name'] . ' ' . $row['last_name'];
                $row['user_type'] = ucfirst(str_replace('_', ' ', $row['user_type']));

                // return data
                $data[] = array(
                    $name,
                    $row['user_type'],
                    $row['email'],
                    $row['status'],
                    $btn_group,
                );
            }

        }

        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->M_function->count_filtered(),
            "recordsFiltered" => $this->M_function->count_filtered(),
            "data" => $data,
        );

        echo json_encode($output);

    }

    public function update_admin_user()
    {

        $admin_id = $this->input->post('admin_id');
        $first_name = $this->input->post('first_name');
        $middle_name = $this->input->post('middle_name');
        $last_name = $this->input->post('last_name');
        $email = $this->input->post('email');
        $admin_usertype_id = $this->input->post('admin_usertype_id');

        $where = [
            'admin_id !=' => $admin_id,
            'email' => $email,
        ];

        if ($this->M_function->get('admin_id', $where, 'admin')) {
            echo json_encode(['status' => false, 'response_message' => 'Email already registered.']);
            die;
        } else {

            $values = [
                'first_name' => $first_name,
                'middle_name' => $middle_name,
                'last_name' => $last_name,
                'email' => $email,
                'admin_usertype_id' => $admin_usertype_id,
            ];

            if ($admin_id) {
                $this->M_function->update(['admin_id' => $admin_id], $values, 'admin');
                $this->ajax_json_response_true('Successfully Saved.');
            } else {

                $password = rand(111111, 999999);

                $values['password'] = sha1($password);

                if ($this->M_function->insert($values, 'admin')) {

                    $template = $this->M_function->get_email_template('admin_user_create', 'admin');

                    if ($template) {

                        $subject = $template['subject'];
                        $message = $template['message'];

                        $name = ucfirst($first_name) . ' ' . $last_name;

                        $login_url = site_url('admin/login');
                        $login_url = '<a href="' . $login_url . '">Login</a>';

                        $message = str_replace('{{user_name}}', $name, $message);
                        $message = str_replace('{{email}}', $email, $message);
                        $message = str_replace('{{password}}', $password, $message);
                        $message = str_replace('{{login_url}}', $login_url, $message);

                        $this->load->helper('email');
                        send_mail($email, $subject, $message);

                    }

                    // Save logs
                    $log_data = [];
                    $log_data['type'] = 'admin_user_account_create';
                    $log_data['user_type'] = $this->session->userdata('user_type');
                    $log_data['from_user_id'] = $this->session->userdata('admin_id');
                    $log_data['data'] = $values;
                    $this->save_logs($log_data);
                    // Save logs

                    $this->ajax_json_response_true('Account created successfully. Check mail for login detail.');

                }

            }

        }

        $this->ajax_json_response_false('Something went wrong. Try again.');
    }

    public function add_new_admin()
    {
        $data = array('action_url' => current_url());
        $this->load->view('admin/pages/add_new_admin', $data);
    }

    public function update_admin()
    {
        $data = array('action_url' => current_url());
        $this->load->view('admin/pages/update_admin', $data);
    }

    /*public function admin_permission($admin_id)
    {
        // Admin user wise permission
        if (!$admin_id) {
            show_404();
        }

        $where = ['admin_id' => $admin_id];
        $admin_data = $this->M_function->get('*', $where, 'admin');
        
        $where = ['module_name NOT'=>array('Admin','Admin List','Roles & Permissions','Module Setting'),'operations != ' => '', 'status' => 1];
        $admin_module = $this->M_function->get_all('*', $where, 'admin_module');

        $this->data = [
            'title' => 'Admin Permissions',
            'admin_data' => $admin_data,
            'admin_module' => $admin_module,
        ];

        $this->load->view('admin/pages/user_permissions');
    }*/
}
