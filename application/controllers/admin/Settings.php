<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends MY_Controller
{

    // DB Table Name
    public $table = 'setting';

    public function __construct()
    {
        parent::__construct();
        $this->check_admin_session();
    }

    public function index()
    {
        // validate access right
        validate_permission($this->slug);

        $this->data = ['title' => 'Settings'];
        $this->load->view('admin/pages/smtp_setting');
    }

    public function general_settings()
    {
        $this->data = ['title' => ' General Settings'];
        $this->load->view('admin/pages/general_settings');
    }

    public function smtp_settings()
    {
        $this->data = ['title' => 'SMTP Settings'];
        $this->load->view('admin/pages/settings');
    }

    public function ajax_get_all_smtp_settings()
    {
        $this->slug='smtp-settings';
        $permission_smtp=validate_permission($this->slug);

        $data = array();

        $select = 'setting.setting_id,
        setting.setting_key,
        setting.setting_value';

        // $colsArr=explode($select,',');
        $colsArr = [
            'setting.setting_key',
            'setting.setting_value',
        ];

        $_POST['select'] = $select;
        $_POST['table'] = 'setting';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr;

        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['setting.status'] = $_POST['status'];
        }

        $response = $this->M_function->get_all_datatable_record();

        if ($response) {

            foreach ($response as $row) {

                $btn_update = '<a href="javascript:void(0);" data-target="#mdlSetting" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['setting_id'] . '" data-table="' . $this->table . '"><i class="fa fa-edit"></i> Edit</a>';

                // Action Dropdown button
                $btn_group = '<div class="btn-group">
                <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Action
                </button>';

                if(in_array('edit',$permission_smtp))
                { 
                 $btn_group .= '<div class="dropdown-menu">';
                 $btn_group .= $btn_update;
                 $btn_group .= '</div>';
                }
                
                $btn_group .= '</div>';

                // return data
                $row['setting_key'] = str_replace('_', ' ', $row['setting_key']);

                $data[] = array(
                    $row['setting_key'],
                    $row['setting_value'],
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

    public function update()
    {
        // Update Settings
        $setting_id = $this->input->post('setting_id');
        $setting_key = $this->input->post('setting_key');
        $setting_value = $this->input->post('setting_value');

        $where = [
            'setting_id !=' => $setting_id,
            'setting_key' => $setting_key,
        ];

        if ($this->M_function->get('setting_id', $where, 'setting')) {
            echo json_encode(['status' => false, 'response_message' => 'Record already added.']);
            die;
        } else {

            $values = [
                'setting_key' => $setting_key,
                'setting_value' => $setting_value,
            ];

            if ($setting_id) {
                $this->M_function->update(['setting_id' => $setting_id], $values, 'setting');
            } else {

                if ($this->M_function->insert($values, 'setting')) {

                    // Save logs
                    $log_data = [];
                    $log_data['type'] = 'setting_update';
                    $log_data['user_type'] = $this->session->userdata('user_type');
                    $log_data['from_user_id'] = $this->session->userdata('admin_id');
                    $log_data['data'] = $values;
                    $this->save_logs($log_data);
                    // Save logs

                }

            }

            $this->ajax_json_response_true('Record successfully saved');

        }

        $this->ajax_json_response_false('Something went wrong. Try again.');

    }

}
