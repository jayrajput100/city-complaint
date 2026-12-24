<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Location_mdl extends MY_Model
{
  public function __construct()
  {
    parent::__construct();
  }

  /* Country Master Start */
  public function get_country_duplicate_name($id='',$name)
  {
    if(!empty($id))
    {
      $this->db->where("country_master_id!=", $id);
      $this->db->where("name",$name);
      $query=$this->db->get("country_master");
      return $query -> result_array();
    } 
    else 
    {
      $this->db->where("name",$name);
      $query=$this->db->get("country_master");
      return $query -> result_array();
    }
  }

  //insert country
  public function insert_country($data)
  {
    $this->db->trans_begin();
    $this->db->insert('country_master', $data);    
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

  //Update country
  public function update_country($id,$data)
  {
    $this->db->trans_begin();
    $this->db->where('country_master_id', $id);
    $this->db->update('country_master', $data);  
    if ($this->db->trans_status() === FALSE)
    {
      $this->db->trans_rollback();
    }
    else
    {
      $this->db->trans_commit();
    }  
  } 
      
  /* Country Master End */

  /* State Master Start */
  //Get duplicate state name
  public function get_state_duplicate_name($id='',$name)
  {
    if(!empty($id))
    {
      $this->db->where("state_master_id!=", $id);
      $this->db->where("name",$name);
      $query=$this->db->get("state_master");
      return $query -> result_array();
    } 
    else 
    {
      $this->db->where("name",$name);
      $query=$this->db->get("state_master");
      return $query -> result_array();
    }
  }
  
  //Get country data
  public function get_country_data()
  {
    $this->db->where("status",1);
    $this->db->order_by("country_master_id", "DESC");
    $query=$this->db->get("country_master");
    $result=$query->result_array();
    return $result;
  }



  //insert country
  public function insert_state($data)
  {
      $this->db->trans_begin();
      $this->db->insert('state_master', $data);    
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

  //Update state
  public function update_state($id,$data)
  {
    $this->db->trans_begin();
    $this->db->where('state_master_id', $id);
    $this->db->update('state_master', $data);  
    if ($this->db->trans_status() === FALSE)
    {
        $this->db->trans_rollback();
    }
    else
    {
        $this->db->trans_commit();
    }  
  } 
  /* State Master End */

  /* City Master Start*/
  //Get last id
  public function get_last_city_id($id='')
  {
    if(!empty($id))
    {
      $this->db->where("city_master_id",$id);
      $query=$this->db->get("city_master");
      $result=$query->result_array();
      return $result[0];
    } 
    else 
    {
      $sql = "select max(city_master_id) as id from city_master";
      $query=$this->db->query($sql);
      $result=$query->result_array();
      return isset($result[0]['id'])?$result[0]['id']:'0';
    }
  }

  //Get duplicate city name
  public function get_city_duplicate_name($id='',$name)
  {
    if(!empty($id))
    {
      $this->db->where("city_master_id!=", $id);
      $this->db->where("name",$name);
      $query=$this->db->get("city_master");
      return $query -> result_array();
    } 
    else 
    {
      $this->db->where("name",$name);
      $query=$this->db->get("city_master");
      return $query -> result_array();
    }
  }
  
  //Get state name
  public function get_state_name($id)
  {
      $this->db->where("status",1);
      $this->db->where("country_master_id", $id);
      $query=$this->db->get("state_master");
      return $query -> result_array();
  }

    //insert city
    public function insert_city($data)
    {
        $this->db->trans_begin();
        $this->db->insert('city_master', $data);    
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

    //Update state
    public function update_city($id,$data)
    {
      $this->db->trans_begin();
      $this->db->where('city_master_id', $id);
      $this->db->update('city_master', $data);  
      if ($this->db->trans_status() === FALSE)
      {
          $this->db->trans_rollback();
      }
      else
      {
          $this->db->trans_commit();
      }  
    } 
  
  /* City Master End*/

  /*City area master start */
    //last city area
    public function get_last_id_city_area()
    {
      if(!empty($id))
       {
         $this->db->where("city_area_master_id",$id);
         $query=$this->db->get("city_area_master");
         $result=$query->result_array();
         return $result[0];
       } 
       else 
       {
         $sql = "select max(city_area_master_id) as id  from city_area_master";
         $query=$this->db->query($sql);
         $result=$query->result_array();
         return isset($result[0]['id'])?$result[0]['id']:'0';
       }

    }
    
    //city list
    public function city_list()
    {
    	  $this->db->where("status",1);
	      $query=$this->db->get("city_master");
	      return $query -> result_array();
    }

    //City area duplicate name
    public function get_city_area_duplicate_name($id='',$name)
    {
      if(!empty($id))
      {
        $this->db->where("city_area_master_id!=", $id);
        $this->db->where("area_name",$name);
        $query=$this->db->get("city_area_master");
        return $query -> result_array();
      } 
      else 
      {
        $this->db->where("area_name",$name);
        $query=$this->db->get("city_area_master");
        return $query -> result_array();
      }
    }

    //Add city area master
    public function insert_city_area($data)
    {
        $this->db->trans_begin();
        $this->db->insert('city_area_master', $data);    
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
    
    //Update city area master
    public function update_city_area($id,$data)
    {
        $this->db->trans_begin();
        $this->db->where('city_area_master_id', $id);
        $this->db->update('city_area_master', $data);   
        if ($this->db->trans_status() === FALSE)
        {
            $this->db->trans_rollback();
        }
        else
        {
          $this->db->trans_commit();
        } 
    }
  /*City area master end */

}
?>