<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Front extends CI_Controller {
  public function __construct()
  {
      parent::__construct();
      $this->load->model('front/Front_mdl');
  }
  
  //index page
	public function index()
	{
        $current_location=file_get_contents('http://api.ipinfodb.com/v3/ip-city/?key=1143841a3a61e0249ced0ba8d3e83a777358a948b4c536bd1ffb582437ac036c');
        //$current_location=file_get_contents('http://api.ipinfodb.com/v3/ip-city/?ip=123.201.7.114&key=1143841a3a61e0249ced0ba8d3e83a777358a948b4c536bd1ffb582437ac036c');
        
        $data['location']=explode(';',$current_location);
        $city_name=$data['location'][6];  
        $data['city_data']=$this->Front_mdl->get_city_name($city_name);

        if(!empty($data['city_data'][0]))
        {
          if($data['city_data'][0]['status']==1)
          {   
            $city_master_id=$data['city_data'][0]['city_master_id'];
            $data['city_area_master']=$this->Front_mdl->get_city_area_master($city_master_id);
            $this->load->view('front/pages/index',$data);
          }
          else
          {
             $this->load->view('front/pages/index');
          }
        }
        else
        {
           $this->load->view('front/pages/index');
        }
  }
  
  //Save user
  public function save_user()
	{
    $first_name=trim(preg_replace('/\s+/', ' ',$this->input->post('user_first_name')));
    $last_name=trim(preg_replace('/\s+/', ' ',$this->input->post('user_last_name')));
    $mobile_number=trim(preg_replace('/\s+/', ' ',$this->input->post('user_mobile_number')));
    $email=trim(preg_replace('/\s+/', ' ',$this->input->post('user_email')));
    $password=trim(preg_replace('/\s+/', ' ',$this->input->post('user_password')));
    $confirm_password=trim(preg_replace('/\s+/', ' ',$this->input->post('confirm_password')));
    $duplicate_email=$this->Front_mdl->get_user_duplicate_email($email);
    
    if(empty($mobile_number) || !is_numeric($mobile_number))
    {
       echo json_decode(1);
    }
    else if(!$duplicate_email=="")
    {
        echo json_encode(2);
    }
    else
    {
        if($password==$confirm_password)
        {
           $user_data['user_fname']=$first_name;
           $user_data['user_lname']=$last_name;
           $user_data['email_id']=$email;
           $user_data['mobile_number']=$mobile_number;
           $user_data['password']=sha1($password); 
           $user_data['status']=1;
           $user_data['is_mobile_access']=1;
           $user_data['is_verified_email']=1;
           $user_data['is_approved']=1;
           $user_data["date_created"]=Date('Y-m-d H:i:s');
           $user_data["ip_address"]=$this->input->ip_address();
           //$user_data["created_by"]=$this->session->userdata('admin_id'); 
           $this->Front_mdl->insert_user($user_data);
           
       }
    }
  }
  
  //Login user
  public function login_user()
  {
    $email=trim(preg_replace('/\s+/', ' ',$this->input->post('email')));
    $password=trim(preg_replace('/\s+/', ' ',$this->input->post('password')));
    $login_data['email_id'] = $email;
    $login_data['password'] = sha1($password);
    $user_data = $this->M_function->get('*', $login_data, 'user_master');
    if($user_data=="")
    {
       echo json_decode(1);
    }
    else
    {
      if($user_data['status']==1)
      {

          $user_session = array(
            'user_master_id' => $user_data['user_master_id'],
            'user_fname' => $user_data['user_fname'],
            'user_lname' => $user_data['user_lname'],
          );

          $this->session->set_userdata($user_session);
      }
      else
      {
         echo json_decode(2);
      }
    }
  }

  public function logout_user()
  { 
      
  } 
}
