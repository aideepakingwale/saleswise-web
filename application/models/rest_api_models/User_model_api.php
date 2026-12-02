<?php defined('BASEPATH') OR exit('No direct script access allowed');

class User_model_api extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function updateLoginStatusData($statusData, $user_id, $company_id){

        $this->db->select('*')
            ->from('users')
            ->where(array('id'=> $user_id));    //get user by id

        $query= $this->db->get();

        if($query->num_rows()>0){    //id use id present
            $this->db->where(array('id'=>$user_id));
            $this->db->update('users',$statusData);    //update login status and timestamp

            $this->utils_model->addAuditInformation($user_id, $company_id,
                Utils_model::$login,Utils_model::$logout);
            return true;
        }

        return false;
    }
    public function updateNotificationID($notification_id,$user_id)
    {
         $data = array('notification_id' =>$notification_id);
         $this->db->where(array('id'=>$user_id));
         $this->db->update('users',$data); 
    }

}