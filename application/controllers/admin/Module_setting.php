<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Module_setting extends MY_Controller
{

    // DB Table Name
    public $table = 'admin_module';
    public $admin_module_id = '';

    public function __construct()
    {
        parent::__construct();
        $this->check_admin_session();
    }

    public function index($parent_id = '')
    {

        // validate access right
        validate_permission($this->slug);

        $this->data = ['title' => 'Module Settings', 'parent_id' => $parent_id];
        $this->load->view('admin/pages/module_setting');
    }

    public function ajax_get_all_modules()
    {

        // Get Datable Record...
        $parent_id = $this->input->post('parent_id');

        $data = array();

        $select = 'admin_module.admin_module_id,
         admin_module.module_name,
         admin_module.icon,
         admin_module.operations,
         admin_module.slug,
         admin_module.ordering,
         admin_module.parent_id,
         admin_module.status';

        //  $colsArr = explode(',',$select);
        $colsArr = [
            'admin_module.module_name',
            'admin_module.icon',
            'admin_module.operations',
            'admin_module.slug',
            'admin_module.ordering',
            'admin_module.status',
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
        //          'ref' => 'admin_module.admin_usertype_id',
        //      ]
        //  ];

        if ($parent_id) {

            // Child Modules
            $_POST['where'] = [
                'admin_module.parent_id' => $parent_id,
            ];
        } else {

            // Parent Module
            $_POST['where'] = [
                'admin_module.parent_id' => null,
            ];
        }

        $_POST['order_by'] = [
            'admin_module.ordering' => 'ASC',
        ];

        // Filters
        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['admin_module.status'] = $_POST['status'];
        }

        // $this->mprd($_POST);

        // Get Query
        $response = $this->M_function->get_all_datatable_record();

        if ($response) {

            foreach ($response as $row) {

                if ($row['status'] == 1) {
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['admin_module_id'] . '" data-status="0" data-table="' . $this->table . '"><i class="fa fa-thumbs-down"></i> Inactive</a>';
                } else {
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['admin_module_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

                $btn_update = '<a href="#mdlAddNewModule" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['admin_module_id'] . '" data-table="' . $this->table . '"><i class="fa fa-edit"></i> Edit</a>';
                // $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['admin_module_id'] . '" data-table="admin_module"><i class="fa fa-trash"></i> Delete</a>';
                $btn_sub_module = '<a href="admin/module_setting/index/' . $row['admin_module_id'] . '" class="dropdown-item" data-id="' . $row['admin_module_id'] . '" data-table="' . $this->table . '"><i class="fa fa-file"></i> Sub Modules</a>';
                
                // Action Dropdown button
                $btn_group = '<div class="btn-group">
                <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Action
                </button><div class="dropdown-menu">';

                $btn_group .= $btn_active_inactive;
                $btn_group .= $btn_update;
                if(!$row['parent_id'])
                {
                 $btn_group .= $btn_sub_module;
                }
                // $btn_group .= $btn_delete;
                $btn_group .= '</div></div>';

                $data[] = array(
                    'DT_RowId' => 'row_' . $row['admin_module_id'],
                    $row['module_name'],
                    $row['icon'],
                    $row['operations'],
                    $row['slug'],
                    $row['ordering'],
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

    public function reorder_module_setting()
    {
        $parent_id = $this->input->post('parent_id');
        $admin_module_id = $this->input->post('admin_module_id');
        $i = 1;
        $row = $_POST['row'];
        foreach ($row as $admin_module_id) {
            $where = [
                'admin_module_id' => $admin_module_id,
            ];
            if ($parent_id) {
                $where['parent_id'] = $parent_id;
            }
            $this->M_function->update($where, ['ordering' => $i++], 'admin_module');

        }
        echo 'success';
    }

    public function ajaxSaveModuleSettings()
    {

        // Save Record
        $post = $this->input->post();
        // $this->mprd($_POST);

        $admin_module_id = $post['admin_module_id'];
        $parent_id = (isset($post['parent_id']) && $post['parent_id'] && $post['parent_id'] > 0) ? $post['parent_id'] : null;

        $module_name = $post['module_name'];
        $icon = $post['icon'];
        $operations = implode('|', $post['operations']);
        $slug = url_title(strtolower($module_name));

        $values = [
            'module_name' => $module_name,
            'icon' => $icon,
            'operations' => $operations,
            'slug' => $slug,
        ];

        if ($parent_id) {
            $values['parent_id'] = $parent_id;
        }
        // check existing record.
        $where = ['admin_module_id' => $admin_module_id];
        $data = $this->M_function->get('admin_module_id', $where, 'admin_module');

        if ($data) {

            // already add
            $this->M_function->update($where, $values, 'admin_module');
            $this->ajax_json_response_true('Record successfully saved.');
        } else {

            $where = ['slug' => $slug];
            $data = $this->M_function->get('admin_module_id', $where, 'admin_module');

            if ($data) {

                // Return false response;
                $this->ajax_json_response_false('Module already added.');
            } else {

                // add new record.
                $this->M_function->insert($values, 'admin_module');
                $this->ajax_json_response_true('Record successfully saved.');
            }

        }

    }

}
