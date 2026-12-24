<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ajax extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_table_row()
    {
        $post = $this->input->post();
        $id = trim($post['id']);
        $table = trim($post['table']);
        $data = $this->M_function->get('*', [$table . '_id' => $id], $table);
        echo json_encode($data);
    }

    public function ajax_delete_table_raw()
    {
        // HARD DELETE
        $post = $this->input->post();
        $id = trim($post['id']);
        $table = trim($post['table']);
        $this->M_function->delete([$table . '_id' => $id], $table);
        $this->ajax_json_response_true('Record successfully deleted.');

    }

    public function ajax_update_status()
    {

        $user_type = $this->session->userdata('user_type');
        $admin_id = $this->session->userdata('admin_id');

        $post = $this->input->post();
        $id = trim($post['id']);
        $table = trim($post['table']);
        $status = trim($post['status']);

        $this->M_function->update([$table . '_id' => $id], ['status' => $status], $table);

        // Save logs
        $log_data = [];
        $log_data['data'] = $post;
        $log_data['user_type'] = $user_type;
        $log_data['from_user_id'] = $admin_id;
        $log_data['type'] = $table . '_status_update';
        $this->save_logs($log_data);

        $this->ajax_json_response_true('Status successfully updated.');

    }

}
