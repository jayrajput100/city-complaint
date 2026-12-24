<?php

if (!function_exists('get_session_permission')) 
{
    function get_session_permission()
    {
        $CI = &get_instance();
        return json_decode($CI->session->userdata('permission'), true);
    }
}

if (!function_exists('validate_permission')) 
{
    function validate_permission($slug = '')
    {
        $CI = &get_instance();
        $CI->load->model('M_role');
        $access = $CI->M_role->validate_permission($slug);
        // $CI->mprd($access);
        if ($access) {
            if (array_search('view', $access) < 0) {
                show_404();
            } else {
                return $access;
            }

        } else {
            show_404();
        }
    }

}
