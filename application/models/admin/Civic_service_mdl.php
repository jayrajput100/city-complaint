<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Civic_service_mdl extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    //Start civic service master
    public function get_civic_service_duplicate_name($id='',$name)
    {
      if(!empty($id))
      {
        $this->db->where("civic_services_master_id!=", $id);
        $this->db->where("name",$name);
        $query=$this->db->get("civic_services_master");
        return $query -> result_array();
      } 
      else 
      {
        $this->db->where("name",$name);
        $query=$this->db->get("civic_services_master");
        return $query -> result_array();
      }
    }

    //Add civic service master
    public function insert_civic_service($data)
    {
        $this->db->trans_begin();
        $this->db->insert('civic_services_master', $data);    
        $insert_id = $this->db->insert_id();
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
          $this->db->trans_commit();
        }
        return $insert_id;
    }
    
    //Update civic service master
    public function update_civic_service($id,$data)
    {
        $this->db->trans_begin();
        $this->db->where('civic_services_master_id', $id);
        $this->db->update('civic_services_master', $data);   
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
          $this->db->trans_commit();
        } 
    } 
        
    //Get last id
    public function get_last_id_civic_service($id='')
    {
       if(!empty($id))
       {
         $this->db->where("civic_services_master_id",$id);
         $query=$this->db->get("civic_services_master");
         $result=$query->result_array();
         return $result[0];
       } 
       else 
       {
         $sql = "select max(civic_services_master_id) as id  from civic_services_master";
         $query=$this->db->query($sql);
         $result=$query->result_array();
         return isset($result[0]['id'])?$result[0]['id']:'0';
       }
           
    }
    //End civic service master

    //Start civic service sub master 
     //Start civic service master
     public function get_civic_service_duplicate_sub_name($id='',$name)
     {
       if(!empty($id))
       {
         $this->db->where("civic_services_submaster_id!=", $id);
         $this->db->where("name",$name);
         $query=$this->db->get("civic_services_submaster");
         return $query -> result_array();
       } 
       else 
       {
         $this->db->where("name",$name);
         $query=$this->db->get("civic_services_submaster");
         return $query -> result_array();
       }
     }

    public function get_civic_service_name_data()
    {
      $this->db->where("status",1);
      $this->db->order_by("civic_services_master_id", "DESC");
      $query=$this->db->get("civic_services_master");
      $result=$query->result_array();
      return $result;
    }

    public function insert_civic_service_sub($data)
    {
        $this->db->trans_begin();  
        $this->db->insert('civic_services_submaster', $data);    
        $insert_id = $this->db->insert_id();
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
          $this->db->trans_commit();
        }
        return $insert_id;
    }
    
    //update civic service sub master
    public function update_civic_service_sub($id,$data)
    {
        $this->db->trans_begin();
        $this->db->where('civic_services_submaster_id', $id);
        $this->db->update('civic_services_submaster', $data);
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
          $this->db->trans_commit();
        }    
    } 
        
    //get last sub id
    public function get_last_id_civic_service_sub($id='')
    {
       if(!empty($id))
       {
         $this->db->where("civic_services_submaster_id",$id);
         $query=$this->db->get("civic_services_submaster");
         $result=$query->result_array();
         return $result[0];
       } 
       else 
       {
         $sql = "select max(civic_services_submaster_id) as id  from civic_services_submaster";
         $query=$this->db->query($sql);
         $result=$query->result_array();
         return isset($result[0]['id'])?$result[0]['id']:'0';
       }
           
    }
    //End civic service sub master
    // start Civic Service Department MAster
    public function get_last_id_civic_service_department($id='')
    {
       if(!empty($id))
       {
         $this->db->where("civic_services_department_master_id",$id);
         $query=$this->db->get("civic_services_department_master");
         $result=$query->result_array();
         return $result[0];
       } 
       else 
       {
         $sql = "select max(civic_services_department_master_id) as id  from civic_services_department_master";
         $query=$this->db->query($sql);
         $result=$query->result_array();
         return isset($result[0]['civic_services_department_master_id'])?$result[0]['civic_services_department_master_id']:'0';
       }
           
    }
    public function get_civic_service_duplicate_department_name($id,$name)
    {
       if(!empty($id))
       {
         $this->db->where("civic_services_department_master_id!=", $id);
         $this->db->where("name",$name);
         $query=$this->db->get("civic_services_department_master");
         return $query -> result_array();
       } 
       else 
       {
         $this->db->where("name",$name);
         $query=$this->db->get("civic_services_department_master");
         return $query ->result_array();
       }

    }
    public function insert_civic_service_department($data)
    {
        $this->db->trans_begin();
        $this->db->insert('civic_services_department_master', $data);
        $insert_id = $this->db->insert_id();
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
          $this->db->trans_commit();
        }
        return $insert_id;
    }
    public function update_civic_service_department($id,$data)
    {
        $this->db->trans_begin();
        $this->db->where('civic_services_department_master_id',$id) ->update('civic_services_department_master',$data);
        if ($this->db->trans_status() === FALSE)
        {
           $this->db->trans_rollback();
        }
        else
        {
           $this->db->trans_commit();
        }

    }
    // civic service city Mapping 
    public function get_last_id_city_mapping($id='')
    {
      if(!empty($id))
       {
         $this->db->where("civic_services_city_mapping_id ",$id);
         $query=$this->db->get("civic_services_city_mapping");
         $result=$query->result_array();
         return $result[0];
       } 
       else 
       {
         $sql = "select max(civic_services_city_mapping_id) as id  from civic_services_city_mapping";
         $query=$this->db->query($sql);
         $result=$query->result_array();
         return isset($result[0]['id'])?$result[0]['id']:'0';
       }
    }
     public function city_list()
     {
          $this->db->where("status",1);
          $query=$this->db->get("city_master");
          return $query -> result_array();
     }
     public function civic_sub_list()
     {
          $this->db->where("status",1);
          $query=$this->db->get("civic_services_submaster");
          return $query -> result_array();
     }
     public function insert_civic_service_city_mapping($data)
     {
        $this->db->trans_begin();
        $this->db->insert('civic_services_city_mapping', $data);
        $insert_id = $this->db->insert_id();
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
          $this->db->trans_commit();
        }
        return $insert_id;
     }
     public function update_civic_service_city_mapping($id,$data)
     {
        $this->db->trans_begin();
        $this->db->where('civic_services_city_mapping_id',$id) ->update('civic_services_city_mapping',$data);
        if ($this->db->trans_status() === FALSE)
        {
           $this->db->trans_rollback();
        }
        else
        {
           $this->db->trans_commit();
        }
     }
     public function check_already_exist_service($city_id,$civic_sub_id,$city_mapping_id)
     {
        if(!empty($city_mapping_id))
       {

         $sql = "select count(civic_services_city_mapping_id) as id  from civic_services_city_mapping where city_id='$city_id' and civic_sub_id='$civic_sub_id' and civic_services_city_mapping_id!='$city_mapping_id'";
         $query=$this->db->query($sql);
         $result=$query->result_array();
         return isset($result[0]['id'])?$result[0]['id']:'0';
       }
       else
       {
         $sql = "select count(civic_services_city_mapping_id) as id  from civic_services_city_mapping where city_id='$city_id' and civic_sub_id='$civic_sub_id'";
         $query=$this->db->query($sql);
         $result=$query->result_array();
         return isset($result[0]['id'])?$result[0]['id']:'0';
       } 
     }



}
?>    