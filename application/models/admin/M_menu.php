<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_menu extends MY_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    function get_menu(){

      $query=$this->db->select('*')
             ->where('status',1)->where('parent_id',null)
             ->order_by('ordering','ASC')
             ->get('admin_module');

        $data = array();

        if($query !== FALSE && $query->num_rows() > 0){

            foreach ($query->result_array() as $key=> $row) {

                $data[$key] = $row;

                $sub_module_query=$this->db
                    ->select('*')
                    ->where('status',1)
                    ->where('parent_id',$row['admin_module_id'])
                    ->order_by('ordering','ASC')
                    ->get('admin_module');

                    $data[$key]['sub_module'] = [];
                    if($sub_module_query !== FALSE && $sub_module_query->num_rows() > 0){
                        $data[$key]['sub_module'] = $sub_module_query->result_array();
                    }
            }
        }

        return $data;

    }

}