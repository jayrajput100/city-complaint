<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Location extends MY_Controller
{
    public $table = 'country_master';
    public $state_table = 'state_master';
    public $city_table = 'city_master';
    public $city_area_table = 'city_area_master';
    
    public function __construct()
    {
        parent::__construct();
        $this->check_admin_session();
        $this->load->model('admin/Location_mdl');
    }

    /*Country start*/
    public function index()
    {
        // validate access right
        validate_permission($this->slug);

        $this->data = [
            'title' => 'Country Master',
            'modal_title' => 'Country',
            'active_' . $this->slug => true,
        ];

        $this->load->view('admin/pages/country_list');
    }

    /* Save country */
    public function save_country()
    {
        $country_master_id=$this->input->post('country_master_id');
        $country_name=trim(preg_replace('/\s+/', ' ',$this->input->post('country_name')));
        $country_description=trim(preg_replace('/\s+/', ' ',$this->input->post('country_description')));
        $country_status=$this->input->post('country_status_id');
        $country_duplicate_name=$this->Location_mdl->get_country_duplicate_name($country_master_id,$country_name);
        if(isset($country_master_id) && !empty($country_master_id))
        {
            if($country_name=="")
            {
                echo json_encode(1);
            }
            else if(!$country_duplicate_name=="")
            {
                echo json_encode(2);
            }
            else
            { 
                $country_data=array(
                    "name" =>$country_name,
                    "status"=>$country_status,
                    "description"=>$country_description,
                    "date_modified"       => Date('Y-m-d H:i:s'),
                    "ip_address"         => $this->input->ip_address(),
                    "updated_by"         =>$this->session->userdata('admin_id')
                );
                $this->Location_mdl->update_country($country_master_id,$country_data);
            }       
        }
        else
        {
            if($country_name=="")
            {
                echo json_encode(1);
            }
            else if(!$country_duplicate_name=="")
            {
                echo json_encode(2);
            }
            else
            { 
                $country_data=array(
                    "name" =>$country_name,
                    "status"=>$country_status,
                    "description"=>$country_description,
                    "date_created"       => Date('Y-m-d H:i:s'),
                    "ip_address"         => $this->input->ip_address(),
                    "created_by"         =>$this->session->userdata('admin_id')
                );
                $this->Location_mdl->insert_country($country_data);
            }
       }

    }
     
     /* Get All List Civic Service Master */
     public function ajax_get_all_country()
     {
         $data = array();
         $this->slug='country-list';
         $permission_country=validate_permission($this->slug);

         $select = 'country_master.country_master_id,country_master.name,country_master.status,
         country_master.description';

         // $colsArr=explode($select,',');
         $colsArr = [
             'country_master.country_master_id',
             'country_master.name',
             'country_master.description',
             'country_master.status'
         ];
 
         $_POST['select'] = $select;
         $_POST['table'] = 'country_master';
         $_POST['column_order'] = $colsArr;
         $_POST['column_search'] = $colsArr;
 
         $_POST['where'] = [
             // 'appointment.in_rural' => 0
         ];
 
         if (isset($_POST['status']) && $_POST['status']) {
             $_POST['where']['country_master.status'] = $_POST['status'];
         }
 
         //$response = $this->Civic_service_mdl->get_all_civic_service_record();
         $response = $this->M_function->get_all_datatable_record();
         if ($response) {
             foreach ($response as $row) {
                 if ($row['status'] == 1) {
                     // Active status
                     $row['status'] = '<label class="label label-success">Active</label>';
                     $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['country_master_id'] . '" data-status="2" data-table="' . $this->table . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                 } else if ($row['status'] == 2) {
                     // DeActive status
                     $row['status'] = '<label class="label label-danger">Deactive</label>';
                     $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['country_master_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                 } else {
                     // InActive status(Email Not verified)
                     $row['status'] = '<label class="label label-danger">Inactive</label>';
                     $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['country_master_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                 }
 
               
                 $btn_update = '<a href="javascript:void(0);" data-target="#mdl_country" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['country_master_id'] . '" data-table="' . $this->table . '"><i class="fa fa-edit"></i> Edit</a>';
 
                 $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['country_master_id'] . '" data-table="' . $this->table . '"><i class="fa fa-trash"></i> Delete</a>';
 
                 // Action Dropdown button
                 $btn_group = '<div class="btn-group">
                 <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                   Action
                 </button>
                 <div class="dropdown-menu">';
                 $btn_group .= $btn_active_inactive;
                 if(in_array('edit',$permission_country))
                 {  
                   $btn_group .= $btn_update;
                 }
                 if(in_array('delete',$permission_country))
                 {  
                  $btn_group .= $btn_delete;
                 }
                 $btn_group .= '</div></div>';
 
                
                 
                 // return data
                 $data[] = array(
                     $row['name'],
                     $row['description'],
                     $row['status'],
                     $btn_group
                 );
             }
 
         }
 
         $output = array(
             "draw" => $this->input->post('draw'),
             "recordsTotal" => $this->M_function->count_filtered(),
             "recordsFiltered" => $this->M_function->count_filtered(),
             "data" => $data,
         );
 
         echo json_encode($output);
     }
     /* End civic service master */

    /*Country End*/

    /* State start */
    public function state_list()
    {
        // validate access right
        validate_permission($this->slug);

        $this->data = [
            'title' => 'State Master',
            'modal_title' => 'State',
            'active_' . $this->slug => true,
        ];

        // $this->mprd($this->data);
        $data['country_data']=$this->Location_mdl->get_country_data();

        $this->load->view('admin/pages/state_list',$data);
    }

     /* Get state list */
     public function ajax_get_all_state()
     {
         //Code All List 
         $data = array();
         $this->slug='state-list';
         $permission_state=validate_permission($this->slug);

         $select = 'state_master.state_master_id,state_master.country_master_id,country_master.name,state_master.name as state_name,state_master.status,
         state_master.description';
 
         $colsArr = [
             'state_master.state_master_id',
             'state_master.name',
             'country_master.name',
             'state_master.description',
             'state_master.status'
         ];
 
         $_POST['select'] = $select;
         $_POST['table'] = 'state_master';
         $_POST['column_order'] = $colsArr;
         $_POST['column_search'] = $colsArr;
         
         $_POST['join'] = [
             [
                 'table' => 'country_master',
                 'column' => 'country_master_id',
                 'type' => 'inner',
                 'ref' => 'state_master.country_master_id',
             ],
         ];
 
         $_POST['where'] = [
             // 'appointment.in_rural' => 0
         ];
 
         if (isset($_POST['status']) && $_POST['status']) {
             $_POST['where']['state_master.status'] = $_POST['status'];
         }
 
         if (isset($_POST['country_master_id']) && $_POST['country_master_id'] != '') {
             $_POST['where']['state_master.country_master_id'] = $_POST['country_master_id'];
         }
 
         $response = $this->M_function->get_all_datatable_record();
         if ($response) {
             foreach ($response as $row) {
                 if ($row['status'] == 1) {
                     // Active status
                     $row['status'] = '<label class="label label-success">Active</label>';
                     $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['state_master_id'] . '" data-status="2" data-table="' . $this->state_table . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                 } else if ($row['status'] == 2) {
                     // DeActive status
                     $row['status'] = '<label class="label label-danger">Deactive</label>';
                     $btn_active_inactive = '<a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['state_master_id'] . '" data-status="1" data-table="' . $this->state_table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                 } else {
                     // InActive status(Email Not verified)
                     $row['status'] = '<label class="label label-danger">Inactive</label>';
                     $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['state_master_id'] . '" data-status="1" data-table="' . $this->state_table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                 }
 
                
                 $btn_update = '<a href="javascript:void(0);" data-target="#mdl_state" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['state_master_id'] . '" data-table="' . $this->state_table . '"><i class="fa fa-edit"></i> Edit</a>';
 
                 $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['state_master_id'] . '" data-table="' . $this->state_table . '"><i class="fa fa-trash"></i> Delete</a>';
 
                 // Action Dropdown button
                 $btn_group = '<div class="btn-group">
                 <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                   Action
                 </button>
                 <div class="dropdown-menu">';
                 $btn_group .= $btn_active_inactive;
                 if(in_array('edit',$permission_state))
                 {  
                   $btn_group .= $btn_update;
                 }
                 if(in_array('delete',$permission_state))
                 {  
                  $btn_group .= $btn_delete;
                 }
                 $btn_group .= '</div></div>';
                 
                 // return data
                 $data[] = array(
                     $row['state_name'],
                     $row['name'],
                     $row['description'],
                     $row['status'],
                     $btn_group
                 );
             }
 
         }
 
         $output = array(
             "draw" => $this->input->post('draw'),
             "recordsTotal" => $this->M_function->count_filtered(),
             "recordsFiltered" => $this->M_function->count_filtered(),
             "data" => $data,
         );
 
         echo json_encode($output);
     }

     /* Save state */
     public function save_state()
     {
         $state_master_id=$this->input->post('state_master_id');
         $state_name=trim(preg_replace('/\s+/', ' ',$this->input->post('state_name')));
         $country_master_id=$this->input->post('country_id');
         $state_description=trim(preg_replace('/\s+/', ' ',$this->input->post('state_description')));
         $state_status=$this->input->post('state_status_id');
         $state_duplicate_name=$this->Location_mdl->get_state_duplicate_name($state_master_id,$state_name);
         if(isset($state_master_id) && !empty($state_master_id))
         {
             if($state_name=="")
             {
                 echo json_encode(1);
             }
             else if(!$state_duplicate_name=="")
             {
                 echo json_encode(2);
             }
             else if($country_master_id=="")
             {
                echo json_encode(3);
             }
             else
             { 
                 $state_data=array(
                     "name" =>$state_name,
                     "country_master_id"=>$country_master_id,
                     "status"=>$state_status,
                     "description"=>$state_description,
                     "date_modified"       => Date('Y-m-d H:i:s'),
                     "ip_address"         => $this->input->ip_address(),
                     "updated_by"         =>$this->session->userdata('admin_id')
                 );
                 $this->Location_mdl->update_state($state_master_id,$state_data);
             }       
         }
         else
         {
             if($state_name=="")
             {
                 echo json_encode(1);
             }
             else if(!$state_duplicate_name=="")
             {
                 echo json_encode(2);
             }
             else if($country_master_id=="")
             {
                echo json_encode(3);
             }
             else
             { 
                 $state_data=array(
                     "name" => $state_name,
                     "country_master_id" => $country_master_id,
                     "status" => $state_status,
                     "description" => $state_description,
                     "date_created"       => Date('Y-m-d H:i:s'),
                     "ip_address"         => $this->input->ip_address(),
                     "created_by"         =>$this->session->userdata('admin_id')
                 );
                 $this->Location_mdl->insert_state($state_data);
             }
        }
     }

    /* State end */

    public function city_list()
    {
        // validate access right
        validate_permission($this->slug);

        $this->data = [
            'title' => 'City Master',
            'modal_title' => 'City',
            'active_' . $this->slug => true,
        ];
               
        $data['last_city_id']=$this->Location_mdl->get_last_city_id();
        $data['country_data']=$this->Location_mdl->get_country_data();
        $this->load->view('admin/pages/city_list',$data);
    }

    /*Get state data */
    public function get_state_data()
    {
        $country_master_id=$this->input->post('country_master_id');
        $data['state_data']=$this->Location_mdl->get_state_name($country_master_id);
        echo json_encode($data['state_data']);
    }
    /*End get state data */
    
    /* Save city */
    public function save_city()
    {
        $city_master_id=$this->input->post('city_master_id');
        $city_name=trim(preg_replace('/\s+/', ' ',$this->input->post('city_name')));
        $country_master_id=$this->input->post('country_mid');
        $state_master_id=$this->input->post('state_mid');
        $city_description=trim(preg_replace('/\s+/', ' ',$this->input->post('city_description')));
        $city_status=$this->input->post('city_status_id');
        $title=trim(preg_replace('/\s+/', ' ',$this->input->post('title')));
        $subtitle=trim(preg_replace('/\s+/', ' ',$this->input->post('subtitle')));
        
        $city_duplicate_name=$this->Location_mdl->get_city_duplicate_name($city_master_id,$city_name);

        $max_width = "500"; 
        $path = 'uploads/city';
        $valid_formats = array('jpg', 'jpeg', 'png', 'gif', 'bmp');
        $thumbnail_photo_hidden=$this->input->post('thumbnail_photo_hidden');
        $banner_photo_hidden=$this->input->post('banner_photo_hidden');
        
        if(isset($_FILES['thumbnail-pic']['name']))
        {
            $thumbnail_name = $_FILES['thumbnail-pic']['name'];
            $thumbnail_size = $_FILES['thumbnail-pic']['size'];
            if(strlen($thumbnail_name)) 
            {
                list($txt, $ext) = explode(".", $thumbnail_name);
                if(in_array($ext,$valid_formats)) 
                {  
                    if($thumbnail_size<=(1024*2048)) 
                    { 
                        $actual_thumbnail_image_name = 'thumbnail_city'.'_'.$_POST['last_city_id'].'.'.$ext;
                        $thumbnail_filepath = $path .'/'.$actual_thumbnail_image_name;
                        $thumbnail_tmp = $_FILES['thumbnail-pic']['tmp_name'];
                        if (file_exists($thumbnail_filepath)) 
                        {
                            unlink($thumbnail_filepath);
                        }
                        if(move_uploaded_file($thumbnail_tmp, $thumbnail_filepath)) 
                        {
                            $width = $this->getWidth($thumbnail_filepath);
                            $height = $this->getHeight($thumbnail_filepath);
                            //Scale the image if it is greater than the width set above
                            if ($width > $max_width)
                            {
                                $scale = $max_width/$width;
                                $uploaded = $this->resizeImage($thumbnail_filepath,$width,$height,$scale, $ext);
                            } 
                            else 
                            {
                                $scale = 1;
                                $uploaded = $this->resizeImage($thumbnail_filepath,$width,$height,$scale, $ext);
                            }         
                        }
                    }
                }
            }
        }
        
        if(isset($_FILES['banner-pic']['name']))
        {
            $banner_name = $_FILES['banner-pic']['name'];
            $banner_size = $_FILES['banner-pic']['size'];
            if(strlen($banner_name)) 
            {
                list($txt, $ext) = explode(".", $banner_name);
                if(in_array($ext,$valid_formats)) 
                {  
                    if($banner_size<=(1024*2048)) 
                    { 
                        $actual_banner_image_name = 'banner'.'_'.$_POST['last_city_id'].'.'.$ext;
                        $banner_filepath = $path .'/'.$actual_banner_image_name;
                        $banner_tmp = $_FILES['banner-pic']['tmp_name'];
                        if (file_exists($banner_filepath)) 
                        {
                            unlink($banner_filepath);
                        }
                        if(move_uploaded_file($banner_tmp, $banner_filepath)) 
                        {
                            $width = $this->getWidth($banner_filepath);
                            $height = $this->getHeight($banner_filepath);
                            //Scale the image if it is greater than the width set above
                            if ($width > $max_width)
                            {
                                $scale = $max_width/$width;
                                $uploaded = $this->resizeImage($banner_filepath,$width,$height,$scale, $ext);
                            } 
                            else 
                            {
                                $scale = 1;
                                $uploaded = $this->resizeImage($banner_filepath,$width,$height,$scale, $ext);
                            }         
                        }
                    }
                }
            }
        }
        //$city_data=array();
        if(isset($city_master_id) && !empty($city_master_id))
        {
            if($city_name=="")
            {
                echo json_encode(1);
            }
            else if($country_master_id=="")
            {
               echo json_encode(2);
            }
            else if($state_master_id=="")
            {
               echo json_encode(3);
            }
            else if($thumbnail_photo_hidden=="")
            {
               echo json_encode(4);
            }
            else if($banner_photo_hidden=="")
            {
               echo json_encode(5);
            }
            else if($title=="")
            {
                echo json_encode(6);
            }
            else if($subtitle=="")
            {
                echo json_encode(7);
            }
            else if(!$city_duplicate_name=="")
            {
                echo json_encode(8);
            }
            else
            { 
                $city_data["name"]=$city_name;
                $city_data["country_master_id"]=$country_master_id;
                $city_data["state_master_id"]=$state_master_id;
                $city_data["country_master_id"]=$country_master_id;
               
                if(isset($thumbnail_filepath))
                {
                    if(isset($banner_filepath))
                    {
                        $city_data["thumbnail_path"]=$thumbnail_filepath;
                        $city_data["banner"]=$banner_filepath;
                    }
                    else
                    {
                        if($banner_photo_hidden=='')
                        {
                            $city_data["thumbnail_path"]=$thumbnail_filepath;
                            $city_data["banner"]=Null;
                            
                        }
                        else
                        {
                            $city_data["thumbnail_path"]=$thumbnail_filepath;
                        }

                    }
                }
                else if(isset($banner_filepath))
                {
                    if(isset($thumbnail_filepath))
                    {
                        $city_data["thumbnail_path"]=$thumbnail_filepath;
                        $city_data["banner"]=$banner_filepath;
                    }
                    else
                    {
                        if($thumbnail_photo_hidden=='')
                        {
                            $city_data["thumbnail_path"]=Null;
                            $city_data["banner"]=$banner_filepath;
                        }
                        else
                        {
                            $city_data["banner"]=$banner_filepath;
                        }
                    }
                }
                else 
                {
                    if($thumbnail_photo_hidden=='')
                    {
                        if($banner_photo_hidden=='')
                        {
                            $city_data["thumbnail_path"]=Null;
                            $city_data["banner"]=Null;
                        }
                        else
                        {
                            $city_data["thumbnail_path"]=Null;
                        }
                    }
                    else if($banner_photo_hidden=='')
                    {
                        if($thumbnail_photo_hidden=='')
                        {
                            $city_data["thumbnail_path"]=Null;
                            $city_data["banner"]=Null; 
                        }
                        else
                        {
                            $city_data["banner"]=Null; 
                        }
                    }
                }
    
                $city_data["title"]=$title;
                $city_data["sub_title"]=$subtitle;
                $city_data["description"]=$city_description;
                $city_data["status"]=$city_status;
                $city_data["date_modified"]=Date('Y-m-d H:i:s');
                $city_data["updated_by"]=$this->session->userdata('admin_id');
                $city_data["ip_address"]=$this->input->ip_address();

                $this->Location_mdl->update_city($city_master_id,$city_data);
  
            }
        }
        else
        {
            if($city_name=="")
            {
                echo json_encode(1);
            }
            else if($country_master_id=="")
            {
               echo json_encode(2);
            }
            else if($state_master_id=="")
            {
               echo json_encode(3);
            }
            else if($thumbnail_photo_hidden=="")
            {
               echo json_encode(4);
            }
            else if($banner_photo_hidden=="")
            {
               echo json_encode(5);
            }
            else if($title=="")
            {
                echo json_encode(6);
            }
            else if($subtitle=="")
            {
                echo json_encode(7);
            }
            else if(!$city_duplicate_name=="")
            {
                echo json_encode(8);
            }
            else
            { 
                $city_data["name"]=$city_name;
                $city_data["country_master_id"]=$country_master_id;
                $city_data["state_master_id"]=$state_master_id;
                $city_data["country_master_id"]=$country_master_id;
               
                if(isset($thumbnail_filepath))
                {
                    if(isset($banner_filepath))
                    {
                        $city_data["thumbnail_path"]=$thumbnail_filepath;
                        $city_data["banner"]=$banner_filepath;
                    }
                    else
                    {
                        $city_data["thumbnail_path"]=$thumbnail_filepath;
                    }
                }
                if(isset($banner_filepath))
                {
                    if(isset($thumbnail_filepath))
                    {
                        $city_data["thumbnail_path"]=$thumbnail_filepath;
                        $city_data["banner"]=$banner_filepath;
                    }
                    else
                    {
                        $city_data["banner"]=$banner_filepath;
                    }
                }
    
                $city_data["title"]=$title;
                $city_data["sub_title"]=$subtitle;
                $city_data["description"]=$city_description;
                $city_data["status"]=$city_status;
                $city_data["date_created"]=Date('Y-m-d H:i:s');
                $city_data["created_by"]=$this->session->userdata('admin_id');
                $city_data["ip_address"]=$this->input->ip_address();

                $this->Location_mdl->insert_city($city_data);
  
            }
        }

    }


    /* Get city list */
    public function ajax_get_all_city()
    {
        //Code All List 
        $data = array();
        $this->slug='city-list';
        $permission_city=validate_permission($this->slug);

        $select = 'city_master.city_master_id,city_master.country_master_id,city_master.state_master_id,country_master.name as country_name,state_master.name as state_name,city_master.name as city_name,
        city_master.thumbnail_path,city_master.banner,city_master.status';

        $colsArr = [
            'city_master.city_master_id',
            'city_master.name',
            'country_master.name',
            'state_master.name',
            'city_master.thumbnail_path',
            'city_master.banner',
            'city_master.status'
        ];

        $_POST['select'] = $select;
        $_POST['table'] = 'city_master';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr;
        
        $_POST['join'] = [
            [
                'table' => 'country_master',
                'column' => 'country_master_id',
                'type' => 'inner',
                'ref' => 'city_master.country_master_id',
            ],
            [
                'table' => 'state_master',
                'column' => 'state_master_id',
                'type' => 'inner',
                'ref' => 'city_master.state_master_id',
            ]
        ];

        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['city_master.status'] = $_POST['status'];
        }

        if (isset($_POST['country_master_id']) && $_POST['country_master_id'] != '') {
            $_POST['where']['city_master.country_master_id'] = $_POST['country_master_id'];
        }

        if (isset($_POST['state_master_id']) && $_POST['state_master_id'] != '') {
            $_POST['where']['city_master.state_master_id'] = $_POST['state_master_id'];
        }

        $response = $this->M_function->get_all_datatable_record();
        if ($response) {
            foreach ($response as $row) {
                if ($row['status'] == 1) {
                    // Active status
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['city_master_id'] . '" data-status="2" data-table="' . $this->city_table . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                } else if ($row['status'] == 2) {
                    // DeActive status
                    $row['status'] = '<label class="label label-danger">Deactive</label>';
                    $btn_active_inactive = '<a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['city_master_id'] . '" data-status="1" data-table="' . $this->city_table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                } else {
                    // InActive status(Email Not verified)
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['city_master_id'] . '" data-status="1" data-table="' . $this->city_table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

               
                $btn_update = '<a href="javascript:void(0);" data-target="#mdl_city" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['city_master_id'] . '" data-table="' . $this->city_table . '"><i class="fa fa-edit"></i> Edit</a>';

                $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['city_master_id'] . '" data-table="' . $this->city_table . '"><i class="fa fa-trash"></i> Delete</a>';

                // Action Dropdown button
                $btn_group = '<div class="btn-group">
                <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Action
                </button>
                <div class="dropdown-menu">';
                $btn_group .= $btn_active_inactive;
                 if(in_array('edit',$permission_city))
                 {  
                   $btn_group .= $btn_update;
                 }
                 if(in_array('delete',$permission_city))
                 {  
                  $btn_group .= $btn_delete;
                 }
                $btn_group .= '</div></div>';

                if(!empty($row['thumbnail_path']))
                {
                   $thumbnail_image='<img src="'.$row['thumbnail_path'].'" name="thumbanail_path_list" id="thumbnail_path_list" class="img-panel-small">';
                }
                else
                {
                   $thumbnail_image='';
                }
                if(!empty($row['banner']))
                {
                   $banner='<img src="'.$row['banner'].'" name="banner_list" id="banner_list" class="img-panel-small">';
                }
                else
                {
                   $banner='';
                }
                
                // return data
                $data[] = array(
                    $row['city_name'],
                    $row['country_name'],
                    $row['state_name'],
                    $thumbnail_image,
                    $banner,
                    $row['status'],
                    $btn_group
                );
            }

        }

        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->M_function->count_filtered(),
            "recordsFiltered" => $this->M_function->count_filtered(),
            "data" => $data,
        );

        echo json_encode($output);
    }
    /* City end */

    public function city_area_list()
    {
    	validate_permission($this->slug);
       
       $this->data = ['title' => 'City Area List','modal_title' => 'City Area'];
       $data['last_id_city_area']=$this->Location_mdl->get_last_id_city_area();
       $data['city_data']=$this->Location_mdl->city_list();
       $this->load->view('admin/pages/city_area_list',$data);
    }
    
    public function save_city_area()
    {
        
        $city_area_id=$this->input->post('city_area_id');
        $area_name=trim(preg_replace('/\s+/', ' ',$this->input->post('area_name')));

        $duplicate_area_name=$this->Location_mdl->get_city_area_duplicate_name($city_area_id,$area_name);
        if(isset($city_area_id) && !empty($city_area_id))
        {
           if($area_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_area_name=="")
            {
                echo json_encode(2);
            }
            else if($this->input->post('city_id')=="")
            {
                echo json_encode(3);
            }
            else
            {
                $city_area_data=array(
                            "area_name" =>$area_name,
                            "status"=>$this->input->post('city_area_id_status_id'),
                            'city_master_id'=>$this->input->post('city_id'),
                            'description'=>$this->input->post('description'),
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                $this->Location_mdl->update_city_area($city_area_id,$city_area_data);   


            }    

        }
        else
        {
          if($area_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_area_name=="")
            {
                echo json_encode(2);
            }
            else if($this->input->post('city_id')=="")
            {
                echo json_encode(3);
            }
            else
            {
                $city_area_data=array(
                        "area_name" =>$area_name,
                        "status"=>$this->input->post('city_area_id_status_id'),
                        'city_master_id'=>$this->input->post('city_id'),
                        'description'=>$this->input->post('description'),
                        "date_created"       => Date('Y-m-d H:i:s'),
                        "ip_address"         => $this->input->ip_address(),
                        "created_by"         =>$this->session->userdata('admin_id')
                    ); 
                $this->Location_mdl->insert_city_area($city_area_data);    
            }
                
                
        }  


    }

    public function ajax_get_all_city_area()
    {
        $this->slug='city-area-list';
        $data = array();
        $permission_1=validate_permission($this->slug);
        
       
        $select = 'city_area_master.city_area_master_id,city_area_master.area_name,city_master.name,city_area_master.description,city_area_master.status';

        // $colsArr=explode($select,',');
        $colsArr = [
            'city_area_master.city_area_master_id',
            'city_area_master.area_name',
            'city_master.name',
            'city_area_master.description',
            'city_area_master.status'
        ];
        $_POST['select'] = $select;
        $_POST['table'] = 'city_area_master';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr; 
        
        $_POST['join'] = [
             [
                 'table' =>'city_master',
                 'column' =>'city_master_id',
                 'type' => 'inner',
                 'ref' => 'city_area_master.city_master_id',
             ],
         ];
          
        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['city_area_master.status'] = $_POST['status'];
        }
        if (isset($_POST['city_area_master_id']) && $_POST['city_area_master_id'] != '') {
            $_POST['where']['city_area_master.city_area_master_id'] = $_POST['city_area_master_id'];
        }
        $response = $this->M_function->get_all_datatable_record();
         if ($response) {
            foreach ($response as $row) {
                if ($row['status'] == 1) {
                    // Active status
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['city_area_master_id'] . '" data-status="2" data-table="' . $this->city_area_table . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                } else if ($row['status'] == 2) {
                    // DeActive status
                    $row['status'] = '<label class="label label-danger">Deactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['city_area_master_id'] . '" data-status="1" data-table="' . $this->city_area_table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                } 
                else {
                    // InActive status(Email Not verified)
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['city_area_master_id'] . '" data-status="1" data-table="' . $this->city_area_table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

               
                $btn_update = '<a href="javascript:void(0);" data-target="#mdl_city_area" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['city_area_master_id'] . '" data-table="' . $this->city_area_table . '"><i class="fa fa-edit"></i> Edit</a>';

                $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['city_area_master_id'] . '" data-table="' . $this->city_area_table . '"><i class="fa fa-trash"></i> Delete</a>';

                // Action Dropdown button
                $btn_group = '<div class="btn-group">
                <button type="button" class="btn btn-sm btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Action
                </button>
                <div class="dropdown-menu">';
                $btn_group .= $btn_active_inactive;

                
                if(in_array('edit',$permission_1))
                {  
                  $btn_group .= $btn_update;
                }
                if(in_array('delete',$permission_1))
                {  
                 $btn_group .= $btn_delete;
                }
                
                $btn_group .= '</div></div>';

                
                
                // return data
                $data[] = array(
                    $row['area_name'],
                    $row['name'],
                    $row['description'],
                    $row['status'],
                    $btn_group
                );
            }

        }
         $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->M_function->count_filtered(),
            "recordsFiltered" => $this->M_function->count_filtered(),
            "data" => $data,
        );

        echo json_encode($output);
    }

     /* Function  to resize image */
     public function resizeImage($image,$width,$height,$scale, $ext) 
     {
         $newImageWidth = ceil($width * $scale);
         $newImageHeight = ceil($height * $scale);
         $newImage = imagecreatetruecolor($newImageWidth,$newImageHeight);
         ini_set("memory_limit", "2048M");
         switch ($ext) 
         {
             case 'jpg':
             case 'jpeg':
             $source = @imagecreatefromjpeg($image);
             break;
             case 'gif':
             $source = imagecreatefromgif($image);
             break;
             case 'png':
             $source = imagecreatefrompng($image);
             break;
             default:
             $source = false;
             break;
         } 
     
         imagecopyresampled($newImage,$source,0,0,0,0,$newImageWidth,$newImageHeight,$width,$height);
         imagejpeg($newImage,$image,90);
         chmod($image, 0777);
         return $image;
     }
 
     /*  Function to get image height. */
     public function getHeight($image) 
     {
         $sizes = getimagesize($image);
         $height = $sizes[1];
         return $height;
     }
 
     /* Function to get image width */
     public function getWidth($image) 
     {
         $sizes = getimagesize($image);
         $width = $sizes[0];
         return $width;
     }
 
}
