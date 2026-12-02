<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Target_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    
    public function add_target($data)
    {
        $query = $this->db->get_where('saleaman_target',$data);
        if ($query->num_rows() > 0) 
        {
            $_SESSION['error'] = "Target already exists";
            return false;
        }else
        {
            if($this->db->insert('saleaman_target',$data))
            {
                return true;
            }
        }
    }

    public function getTargetByMonthYearAndId($salesman_id,$month_year,$city_id)
    {
        $query=$this->db->get_where('saleaman_target',array('salesman_id'=>$salesman_id,'month_year'=>$month_year,'city_id'=>$city_id));
        if ($query->num_rows() > 0) 
        {
            foreach (($query->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }else
        {
            return false;           
        }
    }    

    public function update_target($data,$id)
    {
        $this->db->where(array('id'=>$id));
        if($this->db->update('saleaman_target',$data))
        {
            return true;
        }
        else
        {
            return false;
        }
        
    }

    public function delete($id)
    {
       if($rows=$this->db->delete('saleaman_target',array('id'=>$id))){
            $_SESSION['success']="Target deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="Target not deleted.";
            return FALSE;
        }
    }

    public function getTargetDetailsById($id)
    {
        $query=$this->db->get_where('saleaman_target',array('id'=>$id),1);
        if($query->num_rows() > 0)
        {
            return $query->row();
        }
        else
        {
            return false;
        }

    }
    
}