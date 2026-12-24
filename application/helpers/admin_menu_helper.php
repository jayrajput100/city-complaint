<?php

if (!function_exists('get_menu')) {
    function get_menu()
    {
        $CI = &get_instance();
        $CI->load->model('admin/M_menu', 'M_menu');
        return $CI->M_menu->get_menu();
    }

}
