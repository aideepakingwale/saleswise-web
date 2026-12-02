<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }


    public function getProfileData()
    {
        $id=$_SESSION['user_id'];
        $this->db->select('*')
            ->from('users')
            ->join('company', 'company.id = users.company_id','left')
            ->where(array('users.id'=>$id));
           $query= $this->db->get();
           if($query->num_rows()>0){
               return $query->row();
           }
           return false;
    }

    public function update($data,$user){


        $query= $this->db->get_where('company',array('id'=>$_SESSION['company_id']));
        if($query->num_rows()>0){
            $this->db->where(array('id'=>$_SESSION['company_id']));
            $sql=$this->db->update('company',$data);


            $qry= $this->db->get_where('users',array('id'=>$_SESSION['user_id']));
            if($qry->num_rows()>0){
                $this->db->where(array('id'=>$_SESSION['user_id']));
                $this->db->update('users',$user);
                $_SESSION['success']="Profile updated successfully";
                return true;
            }
            $_SESSION['error']="Profile not updated";
            return false;
        }

    }
}