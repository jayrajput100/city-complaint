<?php

defined('BASEPATH') or exit('No direct script access allowed');

class MY_Model extends CI_Model
{

    public $select = '';

    public $table = '';

    public $column_order = [];

    public $column_search = [];

    public $order = [];

    public $where = [];

    public $group_by = [];

    public function __construct()
    {
        parent::__construct();
        // $this->db->cache_off();
        date_default_timezone_set('UTC');
        $this->set_utc_timezone();
        $datetime = date("Y-m-d H:i:s");
    }

    public function filter_input_arr($arr)
    {

        if (!$arr) {

            return [];

        } else {

            foreach ($arr as $key => $val) {

                $arr[$key] = $val;

            }

        }

        return $arr;

    }

    public function set_utc_timezone()
    {
        // default UTC TIME
        $this->db->query("SET time_zone='+0:00'");
    }

    public function mpr($post)
    {
        echo '<pre>';
        print_r($post);
    }

    public function mprd($post)
    {
        echo '<pre>';
        print_r($post);
        die();
    }

    public function to_decimal($no)
    {
        return number_format($no, 2, '.', '');
    }

    public function exist($str, $value)
    {
        list($table, $column) = explode('.', $value, 2);
        $query = $this->db->query("SELECT COUNT(*) AS count FROM $table WHERE $column = $str'");
        $row = $query->row();
        return ($row->count > 0) ? false : true;
    }

    public function query($query)
    {
        return $this->db->query($query);
    }

    public function get($select = '', $where = [], $table = '')
    {

        if ($where) {

            foreach ($where as $key => $value) {

                if (is_array($value)) {

                    $this->db->where_in($key, $value);

                } else {

                    $this->db->where($key, $value);

                }

            }

        }

        $data = $this->db

            ->select(($select) ? $select : '*', false)

            ->get($table)

            ->row_array();

        return $data;

    }

    public function get_all($select = '', $where = [], $table = '', $order_by = [], $limit = '', $offset = '', $not_in = [])
    {

        if ($where) {

            foreach ($where as $key => $value) {

                if (is_array($value)) {

                    $this->db->where_in($key, $value);

                } else {

                    $this->db->where($key, $value);

                }

            }

        }

        if ($not_in) {

            foreach ($not_in as $key => $value) {

                if (is_array($value)) {

                    $this->db->where_not_in($key, $value);

                } else {

                    $this->db->where($key . ' != ', $value);

                }

            }

        }

        $like = $this->input->post('like');

        if ($like) {

            // option = 'before', 'after' and 'both'

            // WHERE title LIKE '%match%' AND page1 LIKE '%match%' AND page2 LIKE '%match%'

            $or_like = '';

            foreach ($like as $row) {

                $field = $row['field'];

                $match = $row['match'];

                $option = $row['option'];

                if ($or_like == '') {

                    $or_like .= " ( ";

                    $or_like .= " $field  LIKE '%" . $match . "%' ";

                } else {

                    $or_like .= " OR  $field  LIKE '%" . $match . "%' ";

                }

            }

            $or_like .= " ) ";

            $this->db->where($or_like);

        }

        if (isset($order_by) && $order_by) {

            foreach ($order_by as $field => $by) {

                $this->db->order_by($field, $by);

            }

        } else if (isset($_POST['order_by']) && $_POST['order_by']) {

            if (is_array($_POST['order_by'])) {

                foreach ($_POST['order_by'] as $field => $by) {

                    $this->db->order_by($field, $by);

                }

            } else {

                $this->db->order_by($_POST['order_by']);

            }

        }

        if (isset($_POST['join']) && $_POST['join']) {
            foreach ($_POST['join'] as $key => $row) {
                if (isset($row['table']) && isset($row['column'])) {
                    $join_table = trim($row['table']);
                    $join_column = trim($row['column']);
                    $ref = trim($row['ref']);
                    $type = (isset($row['type']) && $row['type']) ? trim($row['type']) : 'inner';
                    $this->db->join("$join_table $join_table", "$join_table.$join_column = $ref", "$type");
                }

            }

        }

        if (isset($_POST['group_by']) && $_POST['group_by']) {

            if (is_array($_POST['group_by'])) {

                foreach ($_POST['group_by'] as $by) {

                    $this->db->group_by($by);

                }

            } else {

                $this->db->group_by($_POST['group_by']);

            }

        }

        if ($limit != null && $limit != '') {
            $this->db->limit($limit);
        } else {

            // $limit = $this->input->post('limit');

            // if ($limit) {

            //     $this->db->limit($limit);

            // }

        }

        if ($offset != null && $offset != '') {

            $this->db->offset($offset);

        } else {

            // $offset = $this->input->post('offset');

            // if ($offset) {

            //     $this->db->offset($offset);

            // }

        }

        $data = $this->db

            ->select(($select) ? $select : '*')

            ->get("$table")

            ->result_array();

        return $data;

    }

    public function delete($where = [], $table = '')
    {
        $this->db->trans_begin();
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
            $this->db->trans_commit();
        }
        return $this->db->where($where)->delete($table);

    }

    public function insert($value = [], $table = '')
    {
        $this->db->trans_begin();
       
        $this->load->helper('security');

        if (is_array($table) || !$table) {

            return false;

        }

        if (!$value) {

            return false;

        }

        if (isset($value['csrftoken'])) {

            unset($value['csrftoken']);

        }

        $value = $this->security->xss_clean($value);

        $this->db->set($value);

        $this->db->insert($table);

        // echo $this->db->last_query();die;
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
            $this->db->trans_commit();
        }
        return $this->db->insert_id();

    }

    public function insert_batch_record($value, $table_name)
    {
        $this->db->trans_begin();
        $this->load->helper('security');

        if (is_array($table_name) || !$table_name) {

            return false;

        }

        if (isset($value['csrftoken'])) {

            unset($value['csrftoken']);

        }

        $values = $this->security->xss_clean($value);

        foreach ($values as $row) {

            $this->db->insert($table_name, $row);
        }
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
            $this->db->trans_commit();
        }
        return true;

    }

    public function update($where = [], $value = [], $table = '')
    {
        $this->db->trans_begin();
        $this->load->helper('security');
        if (isset($value['csrftoken'])) {
            unset($value['csrftoken']);
        }
        $value = $this->security->xss_clean($value);
        $this->db->where($where);
        $this->db->update($table, $value);
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
            $this->db->trans_commit();
        }
        return true;
    }

    public function check_value_exist($table, $where, $not_equal = [])
    {

        if ($not_equal) {

            foreach ($not_equal as $field => $val) {

                if ($val && is_array($val)) {

                    $this->db->where_not_in($field, $val);

                } else {

                    $this->db->where("$field != $val", null, false);

                }

            }

        }

        return $this->db->select('*')->where($where)->get($table)->row_array();

    }

    public function sort_by_datetime_desc($a, $b)
    {
        if ($a['created_datetime'] == $b['created_datetime']) {
            return 0;
        }
        return ($a['created_datetime'] > $b['created_datetime']) ? 1 : -1;
    }

    public function _get_query()
    {

        if (isset($_POST['select']) && $_POST['select']) {

            $this->db->select($_POST['select']);

        } else {

            if (isset($_POST['column_search']) && $_POST['column_search']) {

                $this->db->select(implode(',', $_POST['column_search']));

            }

        }

        if (isset($_POST['where']) && $_POST['where'] && $this->where) {

            $this->db->where($this->where);

        }

        $i = 0;

        if (isset($this->column_search) && $this->column_search) {

            foreach ($this->column_search as $emp) {

                if (

                    isset($_POST['search']['value']) &&

                    !empty($_POST['search']['value'])

                ) {

                    $_POST['search']['value'] = $_POST['search']['value'];

                } else {

                    $_POST['search']['value'] = '';

                }

                if ($_POST['search']['value']) {

                    if ($i === 0) {

                        $this->db->group_start();

                        $this->db->like($emp, $_POST['search']['value']);

                    } else {

                        $this->db->or_like($emp, $_POST['search']['value']);

                    }

                    if (count($this->column_search) - 1 == $i) {

                        $this->db->group_end();

                    }

                }

                $i++;

            }

        }

        if (isset($_POST['join']) && $_POST['join']) {

            foreach ($_POST['join'] as $row) {

                if (isset($row['table']) && isset($row['column'])) {

                    $table = $row['table'];

                    $column = $row['column'];

                    $ref = $row['ref'];

                    $type = (isset($row['type']) && $row['type']) ? $row['type'] : 'inner';

                    $this->db->join("$table $table", "$table.$column = $ref", $type);

                }

            }

        }

        if (isset($_POST['order']) && isset($_POST['order']['0']['dir'])) {

            // here order processing

            if ($this->column_order) {

                $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir'], false);

            }

        } else if (isset($this->order) && $this->order) {

            $order = $this->order;

            $this->db->order_by(key($order), $order[key($order)], false);

        }

        if (isset($_POST['group_by']) && $_POST['group_by']) {

            $this->db->group_by($_POST['group_by']);

        }

    }

    public function get_all_datatable_record()
    {

        $table = $this->input->post('table');

        $column_order = $this->input->post('column_order');

        $column_search = $this->input->post('column_search');

        $order = $this->input->post('order');

        $where = $this->input->post('where');

        $group_by = $this->input->post('group_by');

        $length = $this->input->post('length');

        $start = $this->input->post('start');

        $this->table = $table ? $table : [];

        $this->column_order = $column_order ? $column_order : [];

        $this->column_search = $column_search ? $column_search : [];

        $this->order = $order ? $order : [];

        $this->where = $where ? $where : [];

        $this->group_by = $group_by ? $group_by : [];

        $this->_get_query();

        if (isset($_POST['length']) && $_POST['length'] < 1) {

            $_POST['length'] = '10';

        } else {

            $_POST['length'] = $_POST['length'];

        }

        if (isset($_POST['start']) && $_POST['start'] > 1) {

            $_POST['start'] = $_POST['start'];

        }

        $this->db->limit($_POST['length'], $_POST['start']);

        $query = $this->db->get($this->table);

        $return = array();

        if ($query !== false && $query->num_rows() > 0) {

            $return = $query->result_array();

        }

        return $return;

    }

    public function count_filtered()
    {

        $this->_get_query();

        $query = $this->db->get($this->table);

        return $query->num_rows();

    }

    public function count_all()
    {
        $this->_get_query();
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    public function delete_ids_not_in($table, $field, $ids)
    {
        $field = trim($field);
        $ids = trim($ids);
        $table = trim($table);
        $this->db->where_not_in($field, $ids)->delete($table);
        return true;
    }

    public function get_email_template($service, $to_user_type = 'all')
    {

        if ($to_user_type != 'all') {
            $this->db->where('to_user_type', $to_user_type);
        }

        $data = $this->db

            ->select('subject,message')

            ->where('type', 'email')

            ->where('service', $service)

            ->where('status', 1)

            ->get('template')

            ->row_array();

        return $data;

    }

}
