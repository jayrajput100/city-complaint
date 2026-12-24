<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_role extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function validate_permission($slug)
    {

        $valid = true;
        $admin_module = $this->get('admin_module_id', ['slug' => $slug, 'status' => 1], 'admin_module');
        if ($admin_module) {

            $permission = json_decode($this->session->userdata('permission'), true);

            if ($permission) {

                if (array_key_exists($slug, $permission)) {
                    $valid = $permission[$slug]; // ['view','edit','add','delete'];
                } else {
                    $valid = false;
                }
            }

        } else {
            $valid = false;
        }

        return $valid;
    }

    public function get_admin_permissions($admin_id)
    {

        $query = $this->db
            ->select('admin_module.slug,permission.operation')
            ->where('permission.admin_id', $admin_id)
            ->where('permission.status', 1)
            ->where('admin_module.status', 1)
            ->join('admin_module admin_module', 'admin_module.admin_module_id = permission.admin_module_id')
            ->get('permission permission');

        $data = array();

        if ($query !== false && $query->num_rows() > 0) {

            foreach ($query->result_array() as $row) {
                $data[$row['slug']][] = $row['operation'];
            }
        }

        return $data;

    }

    public function get_role_permissions($admin_usertype_id)
    {

        $query = $this->db
            ->select('admin_module.slug,permission.operation')
            ->where('permission.admin_usertype_id', $admin_usertype_id)
            ->where('permission.status', 1)
            ->where('admin_module.status', 1)
            ->join('admin_module admin_module', 'admin_module.admin_module_id = permission.admin_module_id')
            ->get('permission permission');

        $data = array();

        if ($query !== false && $query->num_rows() > 0) {

            foreach ($query->result_array() as $row) {
                $data[$row['slug']][] = $row['operation'];
            }
        }

        return $data;

    }

    public function set_admin_permission()
    {

        $arr = [
            'admin_id' => 1,
            'admin_module_id' => 1,
            'operation' => 'view',
        ];

        $permission = $this->get('*', $arr, 'permission');

        if ($permission) {
            // update
            $this->M_function->update($arr, ['status' => 0], 'permission');
        } else {
            // insert
            $this->M_function->insert($arr, 'permission');
        }

        return true;

    }
}
