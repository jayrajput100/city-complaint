<?php
 class Front_mdl extends CI_Model
 {
	function __construct() 
	{
     	parent::__construct();
	}

	public function get_city_name($name)
    {
	   $this->db->where("name",$name);
	   $this->db->where("status",1);
	   $query=$this->db->get("city_master");
	   return $query -> result_array();
	}

	public function get_city_area_master($id)
    {
	   $this->db->where("city_master_id",$id);
	   $this->db->where("status",1);
	   $query=$this->db->get("city_area_master");
	   return $query -> result_array();
	}

	public function get_user_duplicate_email($email)
	{
		$this->db->where("email_id",$email);
        $query=$this->db->get("user_master");
        return $query -> result_array();
	}

	public function insert_user($data)
	{
		$this->db->trans_begin();  
        $this->db->insert('user_master', $data);    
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

}