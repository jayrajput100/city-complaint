<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Users extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->check_admin_session();
    }

    public function index()
    {

        // validate access right
        validate_permission($this->slug);

        $data = array('action_url' => current_url());
        $this->load->view('admin/pages/users', $data);
    }

    public function add_new_user()
    {
        $data = array('action_url' => current_url());
        $this->load->view('admin/pages/users', $data);
    }

}
