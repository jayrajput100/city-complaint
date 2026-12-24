<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Civic_service extends MY_Controller
{

    public $table = 'civic_services_master';
    public $subtable = 'civic_services_submaster';
    public $departmenttable='civic_services_department_master';
    public $mappingtable='civic_services_city_mapping';
    public function __construct()
    {
        parent::__construct();
        $this->check_admin_session();
        $this->load->model('admin/Civic_service_mdl');
    }
    
    /* Start civic service master */
    public function index()
    {
        //validate access right
       validate_permission($this->slug);
       
       $this->data = ['title' => 'Civic Service List','modal_title' => 'Civic Service'];
       $data['last_id_civic_service']=$this->Civic_service_mdl->get_last_id_civic_service();
       $this->load->view('admin/pages/civic_service_list',$data);
    }
    
    /* Save civic service master */
    public function save_civic_service()
    {
        $civic_id=$this->input->post('civic_id');
        $civic_service_name=trim(preg_replace('/\s+/', ' ',$this->input->post('civic_service_name')));
        
        $duplicate_name=$this->Civic_service_mdl->get_civic_service_duplicate_name($civic_id,$civic_service_name);
              
        $max_width = "500"; 
        $path = 'uploads/civic_service';
        $valid_formats = array('jpg', 'jpeg', 'png', 'gif', 'bmp');
        $thumbnail_photo_hidden=$this->input->post('thumbnail_photo_hidden');
        $full_photo_hidden=$this->input->post('full_photo_hidden');
      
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
                        $actual_thumbnail_image_name = 'thumbnail_civic_service'.'_'.$_POST['id'].'.'.$ext;
                        $thumbnail_filePath = $path .'/'.$actual_thumbnail_image_name;
                        $thumbnail_tmp = $_FILES['thumbnail-pic']['tmp_name'];
                        if (file_exists($thumbnail_filePath)) 
                        {
                            unlink($thumbnail_filePath);
                        }
                        if(move_uploaded_file($thumbnail_tmp, $thumbnail_filePath)) 
                        {
                            $width = $this->getWidth($thumbnail_filePath);
                            $height = $this->getHeight($thumbnail_filePath);
                            //Scale the image if it is greater than the width set above
                            if ($width > $max_width)
                            {
                                $scale = $max_width/$width;
                                $uploaded = $this->resizeImage($thumbnail_filePath,$width,$height,$scale, $ext);
                            } 
                            else 
                            {
                                $scale = 1;
                                $uploaded = $this->resizeImage($thumbnail_filePath,$width,$height,$scale, $ext);
                            }         
                        }
                    }
                }
            }
        }
        
        if(isset($_FILES['full-path-pic']['name']))
        {
            $full_path_name = $_FILES['full-path-pic']['name'];
            $full_path_size = $_FILES['full-path-pic']['size'];
            if(strlen($full_path_name)) 
            {
                list($txt, $ext) = explode(".", $full_path_name);
                if(in_array($ext,$valid_formats)) 
                {  
                    if($full_path_size<=(1024*2048)) 
                    { 
                        $actual_full_path_image_name = 'full_civic_service'.'_'.$_POST['id'].'.'.$ext;
                        $full_path_filePath = $path .'/'.$actual_full_path_image_name;
                        $full_path_tmp = $_FILES['full-path-pic']['tmp_name'];
                        if (file_exists($full_path_filePath)) 
                        {
                            unlink($full_path_filePath);
                        }
                        if(move_uploaded_file($full_path_tmp, $full_path_filePath)) 
                        {
                            $width = $this->getWidth($full_path_filePath);
                            $height = $this->getHeight($full_path_filePath);
                            //Scale the image if it is greater than the width set above
                            if ($width > $max_width)
                            {
                                $scale = $max_width/$width;
                                $uploaded = $this->resizeImage($full_path_filePath,$width,$height,$scale, $ext);
                            } 
                            else 
                            {
                                $scale = 1;
                                $uploaded = $this->resizeImage($full_path_filePath,$width,$height,$scale, $ext);
                            }         
                        }
                    }
                }
            }
        }

        if(isset($civic_id) && !empty($civic_id))
        {
            if($civic_service_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_name=="")
            {
                echo json_encode(2);
            }
            else
            { 
                if(isset($thumbnail_filePath))
                {
                    if(isset($full_path_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_name,
                            "status"=>$this->input->post('status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else 
                    {
                        if($full_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_name,
                                "status"=>$this->input->post('status_id'),
                                "thumbnail_path"     => $thumbnail_filePath,
                                "full_photo_path"    => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                        else
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_name,
                                "status"=>$this->input->post('status_id'),
                                "thumbnail_path"     => $thumbnail_filePath,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                        
                    }
                }
                else if(isset($full_path_filePath))
                {
                    if(isset($thumbnail_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_name,
                            "status"=>$this->input->post('status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else
                    {
                        if($thumbnail_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_name,
                                "status"=>$this->input->post('status_id'),
                                "thumbnail_path"     => Null,
                                "full_photo_path"    => $full_path_filePath,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            ); 
                        } 
                        else
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_name,
                                "status"=>$this->input->post('status_id'),
                                "full_photo_path"    => $full_path_filePath,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                    }
                }
                else 
                {
                    if($thumbnail_photo_hidden=='')
                    {
                        if($full_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_name,
                                "status"=>$this->input->post('status_id'),
                                "thumbnail_path"     => Null,
                                "full_photo_path"     => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                        else
                        {
                            $civic_service_data=array(
                                "name"   => $civic_service_name,
                                "status" => $this->input->post('status_id'),
                                "thumbnail_path"     => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         => $this->session->userdata('admin_id')
                            );
                        }
                    }
                    else if($full_photo_hidden=='')
                    {
                        if($thumbnail_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name"   => $civic_service_name,
                                "status" => $this->input->post('status_id'),
                                "thumbnail_path"     => Null,
                                "full_photo_path"    => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         => $this->session->userdata('admin_id')
                            ); 
                        }
                        else
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_name,
                                "status"=>$this->input->post('status_id'),
                                "full_photo_path"     => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            ); 
                        }
                    }
                    else
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_name,
                            "status"=>$this->input->post('status_id'),
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                }
               
                $this->Civic_service_mdl->update_civic_service($civic_id,$civic_service_data);
            }
        }
        else
        {
             
            if($civic_service_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_name=="")
            {
                echo json_encode(2);
            }
            else
            { 
                
                if(isset($thumbnail_filePath))
                {
                    if(isset($full_path_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_name,
                            "status"=>$this->input->post('status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else 
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_name,
                            "status"=>$this->input->post('status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                }
                else if(isset($full_path_filePath))
                {
                    if(isset($thumbnail_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_name,
                            "status"=>$this->input->post('status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_name,
                            "status"=>$this->input->post('status_id'),
                            "full_photo_path"    => $full_path_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                }
                else 
                {
                    $civic_service_data=array(
                        "name" =>$civic_service_name,
                        "status"=>$this->input->post('status_id'),
                        "date_created"       => Date('Y-m-d H:i:s'),
                        "ip_address"         => $this->input->ip_address(),
                        "created_by"         =>$this->session->userdata('admin_id')
                    ); 
                }
                $this->Civic_service_mdl->insert_civic_service($civic_service_data);
            }
        }
       
    }
    
    /* Get All List Civic Service Master */
    public function ajax_get_all_civic_service()
    {
        //Code All List 
        $data = array();
        $this->slug='civic-service-list';
        $permission_1=validate_permission($this->slug);

        $select = 'civic_services_master.civic_services_master_id,civic_services_master.name,civic_services_master.status,
        civic_services_master.thumbnail_path,civic_services_master.full_photo_path';

        // $colsArr=explode($select,',');
        $colsArr = [
            'civic_services_master.civic_services_master_id',
            'civic_services_master.name',
            'civic_services_master.thumbnail_path',
            'civic_services_master.full_photo_path',
            'civic_services_master.status'
        ];

        $_POST['select'] = $select;
        $_POST['table'] = 'civic_services_master';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr;

        $_POST['where'] = [
            // 'appointment.in_rural' => 0
        ];

        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['civic_services_master.status'] = $_POST['status'];
        }

        //$response = $this->Civic_service_mdl->get_all_civic_service_record();
        $response = $this->M_function->get_all_datatable_record();
        if ($response) {
            foreach ($response as $row) {
                if ($row['status'] == 1) {
                    // Active status
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['civic_services_master_id'] . '" data-status="2" data-table="' . $this->table . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                } else if ($row['status'] == 2) {
                    // DeActive status
                    $row['status'] = '<label class="label label-danger">Deactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_master_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                } else {
                    // InActive status(Email Not verified)
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_master_id'] . '" data-status="1" data-table="' . $this->table . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

               
                $btn_update = '<a href="javascript:void(0);" data-target="#mdl_civic_service" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['civic_services_master_id'] . '" data-table="' . $this->table . '"><i class="fa fa-edit"></i> Edit</a>';

                $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['civic_services_master_id'] . '" data-table="' . $this->table . '"><i class="fa fa-trash"></i> Delete</a>';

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

                if(!empty($row['thumbnail_path']))
                {
                   $thumbnail_image='<img src="'.$row['thumbnail_path'].'" name="thumbanail_path_list" id="thumbnail_path_list" class="img-panel-small">';
                }
                else
                {
                   $thumbnail_image='';
                }
                if(!empty($row['full_photo_path']))
                {
                   $full_photo_path='<img src="'.$row['full_photo_path'].'" name="full_photo_path_list" id="full_photo_path_list" class="img-panel-small">';
                }
                else
                {
                   $full_photo_path='';
                }
                
                // return data
                $data[] = array(
                    $row['name'],
                    $thumbnail_image,
                    $full_photo_path,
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
    
    /* Start civic service sub master */
    public function civic_service_sub_master()
    {
       //validate access right
       validate_permission($this->slug);
       
       $this->data = ['title' => 'Civic Service Sub List','modal_title' => 'Civic Service sub'];
       $data['last_id_civic_service_sub']=$this->Civic_service_mdl->get_last_id_civic_service_sub();
       $data['civic_service_name_data']=$this->Civic_service_mdl->get_civic_service_name_data();
       $this->load->view('admin/pages/civic_service_sub_list',$data);
    }

    /* Get All List Civic Service Sub Master */
    public function ajax_get_all_civic_service_sub()
    {
        //Code All List 
        $data = array();
        $this->slug='civic-service-sub-list';
        $data = array();
        $permission_1=validate_permission($this->slug);

        $select = 'civic_services_submaster.civic_services_submaster_id,civic_services_submaster.civic_services_master_id,civic_services_master.name,civic_services_submaster.name as sub_name,civic_services_submaster.status,
        civic_services_submaster.thumbnail_path,civic_services_submaster.full_photo_path';

        // $colsArr=explode($select,',');
        $colsArr = [
            'civic_services_submaster.civic_services_submaster_id',
            'civic_services_submaster.name',
            'civic_services_master.name',
            'civic_services_submaster.thumbnail_path',
            'civic_services_submaster.full_photo_path',
            'civic_services_submaster.status'
        ];

        $_POST['select'] = $select;
        $_POST['table'] = 'civic_services_submaster';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr;
        
        $_POST['join'] = [
            [
                'table' => 'civic_services_master',
                'column' => 'civic_services_master_id',
                'type' => 'inner',
                'ref' => 'civic_services_submaster.civic_services_master_id',
            ],
        ];

        $_POST['where'] = [
            // 'appointment.in_rural' => 0
        ];

        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['civic_services_submaster.status'] = $_POST['status'];
        }

        if (isset($_POST['civic_services_master_id']) && $_POST['civic_services_master_id'] != '') {
            $_POST['where']['civic_services_submaster.civic_services_master_id'] = $_POST['civic_services_master_id'];
        }

        $response = $this->M_function->get_all_datatable_record();
        if ($response) {
            foreach ($response as $row) {
                if ($row['status'] == 1) {
                    // Active status
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['civic_services_submaster_id'] . '" data-status="2" data-table="' . $this->subtable . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                } else if ($row['status'] == 2) {
                    // DeActive status
                    $row['status'] = '<label class="label label-danger">Deactive</label>';
                    $btn_active_inactive = '<a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_submaster_id'] . '" data-status="1" data-table="' . $this->subtable . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                } else {
                    // InActive status(Email Not verified)
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_submaster_id'] . '" data-status="1" data-table="' . $this->subtable . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

               
                $btn_update = '<a href="javascript:void(0);" data-target="#mdl_civic_service_sub" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['civic_services_submaster_id'] . '" data-table="' . $this->subtable . '"><i class="fa fa-edit"></i> Edit</a>';

                $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['civic_services_submaster_id'] . '" data-table="' . $this->subtable . '"><i class="fa fa-trash"></i> Delete</a>';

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
                  //$btn_group .= print_r($permission_1);
                }
                if(in_array('delete',$permission_1))
                {  
                 $btn_group .= $btn_delete;
                 //$btn_group .= 'Yes';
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
                if(!empty($row['full_photo_path']))
                {
                   $full_photo_path='<img src="'.$row['full_photo_path'].'" name="full_photo_path_list" id="full_photo_path_list" class="img-panel-small">';
                }
                else
                {
                   $full_photo_path='';
                }
                
                // return data
                $data[] = array(
                    $row['sub_name'],
                    $row['name'],
                    $thumbnail_image,
                    $full_photo_path,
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
    /* Save civic service master */
    public function save_civic_service_sub()
    {
        $sub_civic_id=$this->input->post('sub_civic_id');
        $civic_service_sub_name=trim(preg_replace('/\s+/', ' ',$this->input->post('civic_service_sub_name')));
        $civic_services_master_id=trim($this->input->post('civic_services_master_id'));
        $duplicate_sub_name=$this->Civic_service_mdl->get_civic_service_duplicate_sub_name($sub_civic_id,$civic_service_sub_name);

        $max_width = "500"; 
        $path = 'uploads/civic_service';
        $valid_formats = array('jpg', 'jpeg', 'png', 'gif', 'bmp');
        $thumbnail_photo_hidden=$this->input->post('sub_thumbnail_photo_hidden');
        $full_photo_hidden=$this->input->post('sub_full_photo_hidden');
      
        if(isset($_FILES['sub-thumbnail-pic']['name']))
        {
            $thumbnail_name = $_FILES['sub-thumbnail-pic']['name'];
            $thumbnail_size = $_FILES['sub-thumbnail-pic']['size'];
            if(strlen($thumbnail_name)) 
            {
                list($txt, $ext) = explode(".", $thumbnail_name);
                if(in_array($ext,$valid_formats)) 
                {  
                    if($thumbnail_size<=(1024*2048)) 
                    { 
                        $actual_thumbnail_image_name = 'sub_thumbnail_civic_service'.'_'.$_POST['sub_id'].'.'.$ext;
                        $thumbnail_filePath = $path .'/'.$actual_thumbnail_image_name;
                        $thumbnail_tmp = $_FILES['sub-thumbnail-pic']['tmp_name'];
                        if (file_exists($thumbnail_filePath)) 
                        {
                            unlink($thumbnail_filePath);
                        }
                        if(move_uploaded_file($thumbnail_tmp, $thumbnail_filePath)) 
                        {
                            $width = $this->getWidth($thumbnail_filePath);
                            $height = $this->getHeight($thumbnail_filePath);
                            //Scale the image if it is greater than the width set above
                            if ($width > $max_width)
                            {
                                $scale = $max_width/$width;
                                $uploaded = $this->resizeImage($thumbnail_filePath,$width,$height,$scale, $ext);
                            } 
                            else 
                            {
                                $scale = 1;
                                $uploaded = $this->resizeImage($thumbnail_filePath,$width,$height,$scale, $ext);
                            }         
                        }
                    }
                }
            }
        }
        
        if(isset($_FILES['sub-full-path-pic']['name']))
        {
            $full_path_name = $_FILES['sub-full-path-pic']['name'];
            $full_path_size = $_FILES['sub-full-path-pic']['size'];
            if(strlen($full_path_name)) 
            {
                list($txt, $ext) = explode(".", $full_path_name);
                if(in_array($ext,$valid_formats)) 
                {  
                    if($full_path_size<=(1024*2048)) 
                    { 
                        $actual_full_path_image_name = 'sub_full_civic_service'.'_'.$_POST['sub_id'].'.'.$ext;
                        $full_path_filePath = $path .'/'.$actual_full_path_image_name;
                        $full_path_tmp = $_FILES['sub-full-path-pic']['tmp_name'];
                        if (file_exists($full_path_filePath)) 
                        {
                            unlink($full_path_filePath);
                        }
                        if(move_uploaded_file($full_path_tmp, $full_path_filePath)) 
                        {
                            $width = $this->getWidth($full_path_filePath);
                            $height = $this->getHeight($full_path_filePath);
                            //Scale the image if it is greater than the width set above
                            if ($width > $max_width)
                            {
                                $scale = $max_width/$width;
                                $uploaded = $this->resizeImage($full_path_filePath,$width,$height,$scale, $ext);
                            } 
                            else 
                            {
                                $scale = 1;
                                $uploaded = $this->resizeImage($full_path_filePath,$width,$height,$scale, $ext);
                            }         
                        }
                    }
                }
            }
        }

        if(isset($sub_civic_id) && !empty($sub_civic_id))
        {
            if($civic_service_sub_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_sub_name=="")
            {
                echo json_encode(2);
            }
            else if($civic_services_master_id=="")
            {
                echo json_encode(3);
            }
            else
            { 
                if(isset($thumbnail_filePath))
                {
                    if(isset($full_path_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_sub_name,
                            "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                            "status"=>$this->input->post('sub_status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else 
                    {
                        if($full_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "thumbnail_path"     => $thumbnail_filePath,
                                "full_photo_path"    => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                        else
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "thumbnail_path"     => $thumbnail_filePath,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                        
                    }
                }
                else if(isset($full_path_filePath))
                {
                    if(isset($thumbnail_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_sub_name,
                            "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                            "status"=>$this->input->post('sub_status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else
                    {
                        if($thumbnail_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "thumbnail_path"     => Null,
                                "full_photo_path"    => $full_path_filePath,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            ); 
                        } 
                        else
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "full_photo_path"    => $full_path_filePath,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                    }
                }
                else 
                {
                    if($thumbnail_photo_hidden=='')
                    {
                        if($full_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "thumbnail_path"     => Null,
                                "full_photo_path"     => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                        else
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "thumbnail_path"     => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            );
                        }
                    }
                    else if($full_photo_hidden=='')
                    {
                        if($thumbnail_photo_hidden=='')
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "thumbnail_path"     => Null,
                                "full_photo_path"     => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            ); 
                        }
                        else
                        {
                            $civic_service_data=array(
                                "name" =>$civic_service_sub_name,
                                "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                                "status"=>$this->input->post('sub_status_id'),
                                "full_photo_path"     => Null,
                                "date_modified"      => Date('Y-m-d H:i:s'),
                                "ip_address"         => $this->input->ip_address(),
                                "updated_by"         =>$this->session->userdata('admin_id')
                            ); 
                        }
                    }
                    else
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_sub_name,
                            "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                            "status"=>$this->input->post('sub_status_id'),
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                }
               
                $this->Civic_service_mdl->update_civic_service_sub($sub_civic_id,$civic_service_data);
            }
        }
        else
        {
            if($civic_service_sub_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_sub_name=="")
            {
                echo json_encode(2);
            }
            else if($civic_services_master_id=="")
            {
                echo json_encode(3);
            }
            else
            { 
                if(isset($thumbnail_filePath))
                {
                    if(isset($full_path_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_sub_name,
                            "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                            "status"=>$this->input->post('sub_status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else 
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_sub_name,
                            "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                            "status"=>$this->input->post('sub_status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                }
                else if(isset($full_path_filePath))
                {
                    if(isset($thumbnail_filePath))
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_sub_name,
                            "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                            "status"=>$this->input->post('sub_status_id'),
                            "thumbnail_path"     => $thumbnail_filePath,
                            "full_photo_path"    => $full_path_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                    else
                    {
                        $civic_service_data=array(
                            "name" =>$civic_service_sub_name,
                            "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                            "status"=>$this->input->post('sub_status_id'),
                            "full_photo_path"    => $full_path_filePath,
                            "date_created"       => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "created_by"         =>$this->session->userdata('admin_id')
                        );
                    }
                }
                else 
                {
                    $civic_service_data=array(
                        "name" =>$civic_service_sub_name,
                        "civic_services_master_id"=>$this->input->post('civic_services_master_id'),
                        "status"=>$this->input->post('sub_status_id'),
                        "date_created"       => Date('Y-m-d H:i:s'),
                        "ip_address"         => $this->input->ip_address(),
                        "created_by"         =>$this->session->userdata('admin_id')
                    ); 
                }
                $this->Civic_service_mdl->insert_civic_service_sub($civic_service_data);
            }
        }
       
    }
    /* End civic service sub master */

    public function civic_service_department_master()
    {
       validate_permission($this->slug);
       
       $this->data = ['title' => 'Civic Service Department List','modal_title' => 'Civic Service Department'];
       $data['last_id_civic_service_sub']=$this->Civic_service_mdl->get_last_id_civic_service_sub();
       $this->load->view('admin/pages/civic_service_department_list',$data);
    }
    public function save_civic_service_department()
    {
        $department_civic_id=$this->input->post('department_civic_id');
        $civic_service_department_name=trim(preg_replace('/\s+/', ' ',$this->input->post('civic_service_department_name')));
        $duplicate_department_name=$this->Civic_service_mdl->get_civic_service_duplicate_department_name($department_civic_id,$civic_service_department_name);
        if(isset($department_civic_id) && !empty($department_civic_id))
        {
           if($civic_service_department_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_department_name=="")
            {
                echo json_encode(2);
            }
            else
            {
                $civic_service_department_data=array(
                            "name" =>$civic_service_department_name,
                            "status"=>$this->input->post('department_civic_id_status_id'),
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                $this->Civic_service_mdl->update_civic_service_department($department_civic_id,$civic_service_department_data);   


            }    

        }
        else
        {
          if($civic_service_department_name=="")
            {
                echo json_encode(1);
            }
            else if(!$duplicate_department_name=="")
            {
                echo json_encode(2);
            }
            else
            {
                $civic_service_department_data=array(
                        "name" =>$civic_service_department_name,
                        "status"=>$this->input->post('department_civic_id_status_id'),
                        "date_created"       => Date('Y-m-d H:i:s'),
                        "ip_address"         => $this->input->ip_address(),
                        "created_by"         =>$this->session->userdata('admin_id')
                    ); 
                $this->Civic_service_mdl->insert_civic_service_department($civic_service_department_data);    
            }
                
                
        } 
    }
    public function ajax_get_all_civic_service_department()
    { 
        $this->slug='civic-service-department-list';
        $data = array();
        $permission_1=validate_permission($this->slug);
        
       
        $select = 'civic_services_department_master.civic_services_department_master_id,civic_services_department_master.name,civic_services_department_master.status';

        // $colsArr=explode($select,',');
        $colsArr = [
            'civic_services_department_master.civic_services_department_master_id',
            'civic_services_department_master.name',
            'civic_services_department_master.status'
        ];
        $_POST['select'] = $select;
        $_POST['table'] = 'civic_services_department_master';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr; 
        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['civic_services_department_master.status'] = $_POST['status'];
        }
        if (isset($_POST['civic_services_department_master_id']) && $_POST['civic_services_department_master_id'] != '') {
            $_POST['where']['civic_services_department_master.civic_services_department_master_id'] = $_POST['civic_services_department_master_id'];
        }
        $response = $this->M_function->get_all_datatable_record();
         if ($response) {
            foreach ($response as $row) {
                if ($row['status'] == 1) {
                    // Active status
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['civic_services_department_master_id'] . '" data-status="2" data-table="' . $this->departmenttable . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                } else if ($row['status'] == 2) {
                    // DeActive status
                    $row['status'] = '<label class="label label-danger">Deactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_department_master_id'] . '" data-status="1" data-table="' . $this->departmenttable . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                } 
                else {
                    // InActive status(Email Not verified)
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_department_master_id'] . '" data-status="1" data-table="' . $this->departmenttable . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

               
                $btn_update = '<a href="javascript:void(0);" data-target="#mdl_civic_service_department" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['civic_services_department_master_id'] . '" data-table="' . $this->departmenttable . '"><i class="fa fa-edit"></i> Edit</a>';

                $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['civic_services_department_master_id'] . '" data-table="' . $this->departmenttable . '"><i class="fa fa-trash"></i> Delete</a>';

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
                  //$btn_group .= print_r($permission_1);
                }
                if(in_array('delete',$permission_1))
                {  
                 $btn_group .= $btn_delete;
                 //$btn_group .= 'Yes';
                }
                
                $btn_group .= '</div></div>';

                
                
                // return data
                $data[] = array(
                    $row['name'],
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

     // Civic Service City Mapping
     public function civic_service_city_mapping()
     {
        validate_permission($this->slug);
       
       $this->data = ['title' => 'Civic Service City Mapping List','modal_title' => 'Civic Service City Mapping'];
       $data['last_id_city_mapping']=$this->Civic_service_mdl->get_last_id_city_mapping();
       $data['city_data']=$this->Civic_service_mdl->city_list();
       $data['civic_sub_data']=$this->Civic_service_mdl->civic_sub_list();
       $this->load->view('admin/pages/civic_service_city_mapping_list',$data);
     }
     public function save_civic_service_city_mapping()
     {

        $city_mapping_id=$this->input->post('city_mapping_id');
        $city_id=$this->input->post('city_id');
        $civic_sub_id=$this->input->post('civic_sub_id');
        $check_already_exist_service=$this->Civic_service_mdl->check_already_exist_service($city_id,$civic_sub_id,$city_mapping_id);
        
        if(isset($city_mapping_id) && !empty($city_mapping_id))
        {
          
            if($city_id=="")
            {
                echo json_encode(1);
            }
            else if($civic_sub_id=="")
            {
                echo json_encode(2);
            }
            elseif ($check_already_exist_service >=1) 
            {
                echo json_encode(3); 
            }    
            else
            {
                $civic_service_city_mapping_data=array(
                            "city_id" =>$city_id,
                            'civic_sub_id'=>$this->input->post('civic_sub_id'),
                            "status"=>$this->input->post('city_mapping_status_id'),
                            "date_modified"      => Date('Y-m-d H:i:s'),
                            "ip_address"         => $this->input->ip_address(),
                            "updated_by"         =>$this->session->userdata('admin_id')
                        );
                $this->Civic_service_mdl->update_civic_service_city_mapping($city_mapping_id,$civic_service_city_mapping_data);   


            }    

        }
        else
        {
          if($city_id=="")
            {
                echo json_encode(1);
            }
            else if($civic_sub_id=="")
            {
                echo json_encode(2);
            }
            elseif ($check_already_exist_service >=1) 
            {
                echo json_encode(3); 
            }
            else
            {
                $civic_service_city_mapping_data=array(
                        "city_id" =>$city_id,
                        'civic_sub_id'=>$this->input->post('civic_sub_id'),
                        "status"=>$this->input->post('city_mapping_status_id'),
                        "date_created"       => Date('Y-m-d H:i:s'),
                        "ip_address"         => $this->input->ip_address(),
                        "created_by"         =>$this->session->userdata('admin_id')
                    ); 
                $this->Civic_service_mdl->insert_civic_service_city_mapping($civic_service_city_mapping_data);    
            }
                
                
        } 
     }
     public function ajax_get_all_civic_service_city_mapping()
     {
        $this->slug='civic-service-city-mapping';
        $data = array();
        $permission_1=validate_permission($this->slug);
        
       
        $select = 'civic_services_city_mapping.civic_services_city_mapping_id,city_master.name,civic_services_submaster.name as civic_name,civic_services_city_mapping.status';

        // $colsArr=explode($select,',');
        $colsArr = [
            'civic_services_city_mapping.civic_services_city_mapping_id',
            'city_master.name',
            'civic_services_submaster.name',
            'civic_services_city_mapping.status'
        ];
        $_POST['select'] = $select;
        $_POST['table'] = 'civic_services_city_mapping';
        $_POST['column_order'] = $colsArr;
        $_POST['column_search'] = $colsArr; 
        
        $_POST['join'] = [
             [
                 'table' =>'city_master',
                 'column' =>'city_master_id',
                 'type' => 'inner',
                 'ref' => 'civic_services_city_mapping.city_id',
             ],
              [
                 'table' =>'civic_services_submaster',
                 'column' =>'civic_services_submaster_id',
                 'type' => 'inner',
                 'ref' => 'civic_services_city_mapping.civic_sub_id',
             ],
         ];
          


        if (isset($_POST['status']) && $_POST['status']) {
            $_POST['where']['civic_services_city_mapping.status'] = $_POST['status'];
        }
        if (isset($_POST['civic_services_city_mapping_id']) && $_POST['civic_services_city_mapping_id'] != '') {
            $_POST['where']['civic_services_city_mapping.civic_services_city_mapping_id'] = $_POST['civic_services_city_mapping_id'];
        }
        $response = $this->M_function->get_all_datatable_record();
         if ($response) {
            foreach ($response as $row) {
                if ($row['status'] == 1) {
                    // Active status
                    $row['status'] = '<label class="label label-success">Active</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);"  class="dropdown-item btn_update_status" data-id="' . $row['civic_services_city_mapping_id'] . '" data-status="2" data-table="' . $this->mappingtable . '"><i class="fa fa-thumbs-down"></i> Deactive</a>';
                } else if ($row['status'] == 2) {
                    // DeActive status
                    $row['status'] = '<label class="label label-danger">Deactive</label>';
                    $btn_active_inactive = ' <a  href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_city_mapping_id'] . '" data-status="1" data-table="' . $this->mappingtable . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                } 
                else {
                    // InActive status(Email Not verified)
                    $row['status'] = '<label class="label label-danger">Inactive</label>';
                    $btn_active_inactive = ' <a href="javascript:void(0);" class="dropdown-item btn_update_status" data-id="' . $row['civic_services_city_mapping_id'] . '" data-status="1" data-table="' . $this->mappingtable . '"><i class="fa fa-thumbs-up"></i> Active</a>';
                }

               
                $btn_update = '<a href="javascript:void(0);" data-target="#mdl_civic_service_city_mapping" data-toggle="modal" class="dropdown-item btn_update" data-id="' . $row['civic_services_city_mapping_id'] . '" data-table="' . $this->mappingtable . '"><i class="fa fa-edit"></i> Edit</a>';

                $btn_delete = '<a href="javascript:void(0);" class="dropdown-item btn_delete" data-id="' . $row['civic_services_city_mapping_id'] . '" data-table="' . $this->mappingtable . '"><i class="fa fa-trash"></i> Delete</a>';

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
                  //$btn_group .= print_r($permission_1);
                }
                if(in_array('delete',$permission_1))
                {  
                 $btn_group .= $btn_delete;
                 //$btn_group .= 'Yes';
                }
                
                $btn_group .= '</div></div>';

                
                
                // return data
                $data[] = array(
                    $row['name'],
                    $row['civic_name'],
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
 
}