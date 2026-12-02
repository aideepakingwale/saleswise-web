<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Plan_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }
    public function getAllPlans()
    {
        $q = $this->db->get('plan');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

   

    public function add_plan($data){
        $q = $this->db->get_where('plan',$data);
         if ($q->num_rows() > 0) {
            $_SESSION['error'] = "Plan already exists";
            return false;
        }else{
            if($this->db->insert('plan',$data)){
                return true;
            }
        }
    }
    public function edit_plan($data,$id){
        $this->db->where('id',$id);
        $rows=$this->db->update('plan',$data);
         if($rows){
            return true;
        }else{
            return FALSE;
        }
    }

    public function delete($id){
        
            if($rows=$this->db->delete('Plan',array('id'=>$id))){
                $_SESSION['success']="Plan details deleted successfully.";
                return true;
            }else{
                $_SESSION['error']="Plan details not deleted.";
                return FALSE;
            }
       
    }
     public function getPlanDetailById($id)
    {
        $q = $this->db->get_where('plan',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

}