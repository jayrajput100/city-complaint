<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Roles_permissions extends MY_Controller
{

    public $table = 'admin_usertype';

    public function __construct()
    {
        parent::__construct();
        // $this->mprd($this->permission);
        $this->check_admin_session();
    }

    public function index()
    {

        // validate access right
        validate_permission($this->slug);

        $this->data = ['title' => 'Admin Roles & Permissions'];
        $this->load->view('admin/pages/roles_permissions');
    }

    public function ajax_get_all_datatables()
    {
        // Get All Admin Role
        // Get Datable Record...

        $data = array();

        $select = 'admin_usertype.admin_usertype_id,
        admin_usertype.user_type,admin_usertype.status';

        //  $colsArr = explode(',',$select);
        $colsArr = [
            'admin_usertype.user_type',
            'admin_usertype.status',
        ];

        // Prepare query
        $_POST['select'] = $select;
        $_POST['table'] = $this->table;
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr;

        //  $_POST['join'] = [
        //      [
        //          'table' => 'admin_usertype',
        //          'column' => 'admin_usertype_id',
        //          'type' => 'inner',
        //          'ref' => 'admin_usertype.admin_usertype_id',
        //      ]
        //  ];

        // $_POST['where'] = [
        //     'admin_usertype.status' => 1,
        // ];

        $_POST['order_by'] = [
            'admin_usertype.admin_usertype_id' => 'ASC',
        ];

        // Filters
        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['admin_usertype.status'] = $_POST['status'];
        }

        // $this->mprd($_POST);

        // Get Query
        $response = $this->M_function->get_all_datatable_record();

        if ($response) {

            foreach ($response as $row) {

                if ($row['status'] == 1) {
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['admin_usertype_id'] . '" data-status="0" data-table="' . $this->table . '"><i class="fa fa-thumbs-down"></i> Inactive</a>';
                } else {
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['admin_usertype_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

                $btn_update = '<a href="#mdlAddNewRole" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['admin_usertype_id'] . '" data-table="' . $this->table . '"><i class="fa fa-edit"></i> Edit</a>';
                // $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['admin_usertype_id'] . '" data-table="admin_usertype"><i class="fa fa-trash"></i> Delete</a>';

                $btn_permission = '<a href="role-wise-permissions/' . $row['admin_usertype_id'] . '" class="dropdown-item" data-id="' . $row['admin_usertype_id'] . '" data-table="' . $this->table . '"><i class="fa fa-lock"></i> Permissions</a>';

                // Action Dropdown button
                $btn_group = '<div class="btn-group">
                <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Action
                </button><div class="dropdown-menu">';

                $btn_group .= $btn_active_inactive;
                $btn_group .= $btn_update;
                // $btn_group .= $btn_delete;
                $btn_group .= $btn_permission;
                $btn_group .= '</div></div>';

                $data[] = array(
                    'DT_RowId' => 'row_' . $row['admin_usertype_id'],
                    $row['user_type'],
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

    public function ajavSaveRoles()
    {
        // Save Record
        $post = $this->input->post();
        $admin_usertype_id = $post['admin_usertype_id'];

        $user_type = $post['user_type'];
        $values = ['user_type' => $user_type];

        // check existing record.
        $where = ['admin_usertype_id' => $admin_usertype_id];
        $data = $this->M_function->get('admin_usertype_id', $where, 'admin_usertype');

        if ($data) {

            // already add
            $this->M_function->update($where, $values, 'admin_usertype');
            $this->ajax_json_response_true('Record successfully saved.');
        } else {

            $where = ['user_type' => $user_type];
            $data = $this->M_function->get('admin_usertype_id', $where, 'admin_usertype');

            if ($data) {

                // Return false response;
                $this->ajax_json_response_false('Record already added.');
            } else {

                // add new record.
                $this->M_function->insert($values, 'admin_usertype');
                $this->ajax_json_response_true('Record successfully saved.');
            }

        }

    }

    public function role_wise_permission($admin_usertype_id)
    {
        // User types wise permission
        if (!$admin_usertype_id) {
            show_404();
        }

        $where = ['admin_usertype_id' => $admin_usertype_id];
        $admin_usertype = $this->M_function->get('*', $where, 'admin_usertype');

        $where = ['module_name NOT'=>array('Admin','Admin List','Roles & Permissions','Module Setting'),'operations != ' => '', 'status' => 1];

        $admin_module = $this->M_function->get_all('*', $where, 'admin_module');

        $this->data = [
            'title' => 'Role Wise Permission',
            'admin_usertype_id' => $admin_usertype_id,
            'admin_module' => $admin_module,
            'admin_usertype' => $admin_usertype,
        ];

        $this->load->view('admin/pages/role_wise_permission');
    }

}
