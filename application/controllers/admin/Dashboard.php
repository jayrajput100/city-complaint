<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        // $this->mprd(json_decode($this->session->userdata['permission'], true));
        $this->check_admin_session();
    }

    public function index()
    {
        // Dashboard

        // validate access right
        validate_permission($this->slug);
        $this->data = ['slug' => $this->slug];
        $this->load->view('admin/pages/dashboard');
    }

}
