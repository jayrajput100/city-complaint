<?php

if (!function_exists('getAdminUserTypes')) {

    function getAdminUserTypes()
    {
        $CI = &get_instance();
        return $CI->M_function->get('admin_usertype_id,user_type', ['status' => 1], 'admin_usertype');
    }

    function send_mail($to, $subject, $msg, $attechment = '')
    {
        // SMTP GMAIL
        $ci = &get_instance();
        $ci->load->library('email');
        $config = array();
        $tmp_arr = array();
        $tmp = array('SMTP_USER', 'SMTP_PASS', 'SMTP_HOST', 'SMTP_PORT');

        $query = $ci->db->where_in('setting_key', $tmp)->get('setting');

        if ($query !== false && $query->num_rows() > 0) {

            foreach ($query->result_array() as $row) {
                $tmp_arr[$row['setting_key']] = trim($row['setting_value']);
            }

            $config['smtp_user'] = $tmp_arr['SMTP_USER'];
            $config['smtp_pass'] = $tmp_arr['SMTP_PASS'];
            $config['smtp_host'] = $tmp_arr['SMTP_HOST'];
            $config['smtp_port'] = $tmp_arr['SMTP_PORT'];
            $config['charset'] = "iso-8859-1";
            $config['mailtype'] = "html";
            $config['newline'] = "\r\n";

            $ci->email->clear();

            $ci->email->initialize($config);

            $ci->email->set_newline("\r\n");

            $ci->email->from($config['smtp_user'], SITE_TITLE);

            $ci->email->to($to);

            $ci->email->reply_to($config['smtp_user'], SITE_TITLE);

            $ci->email->subject($subject);

            $ci->email->message($msg);

            if ($attechment) {
                $ci->email->attach($attechment);
            }

            try {
                $ci->email->send();
                return true;
            } catch (Exception $e) {
                $subject = 'MHC - Sending Mail failed';
                $msg = $e->getMessage();
                log_message('error', $ci->uri->uri_string() . ' => Error ==> Sending Mail failed ===> ' . $msg);
                send_mail(DEV_EMAIL_ID, $subject, $msg);
            }
        }

        return false;
    }

}
