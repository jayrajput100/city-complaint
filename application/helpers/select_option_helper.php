<?php

if (!function_exists('getAdminUserTypes')) {
    function getAdminUserTypes()
    {
        $CI = &get_instance();
        return $CI->M_function->get('admin_usertype_id,user_type', ['status' => 1], 'admin_usertype');
    }

}
