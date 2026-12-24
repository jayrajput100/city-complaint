<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Get_options extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAdminUserTypes()
    {
        $html = '';
        $data = $this->M_function->get_all('admin_usertype_id,user_type', ['status' => 1], 'admin_usertype');
        if ($data) {
            foreach ($data as $row) {
                $html .= "<option value='" . $row['admin_usertype_id'] . "'>" . $row['user_type'] . "</option>";
            }
        }
        $return = [
            'status' => true,
            'data' => $html,
        ];
        echo json_encode($return);
    }

}
