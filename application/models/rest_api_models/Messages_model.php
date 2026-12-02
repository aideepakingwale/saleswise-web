<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Messages_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAllReceivedMsgById($user_id, $startLimit, $lastLimit)
    {
        $this->db->select('msg_master.*,msg_transactions.id as transaction_id,msg_transactions.msg_id,msg_transactions.sender_id,msg_transactions.receiver_id,msg_transactions.msg_status,msg_transactions.received_date,msg_transactions.read_time,CONCAT(lw_users.fname," ",lw_users.lname) as sender');
        $this->db->from('msg_transactions');
        $this->db->join('msg_master','msg_master.id=msg_transactions.msg_id');
        $this->db->join('users','users.id=msg_transactions.sender_id');
        $this->db->where('msg_transactions.receiver_id',$user_id);
        $this->db->order_by("msg_master.id", "desc");
        $this->db->limit($lastLimit,$startLimit);
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            foreach ($query->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getIds($msg_to,$company_id,$sender_id)
    {
        if($msg_to=='MYSALESMANAGER')
        {
            $q=$this->db->get_where('users',array('id'=>$sender_id));
            if($q->num_rows() > 0)
            {
                $manager_id = $q->row()->manager_id;
            }
        }

        $this->db->select('id as id')
            ->from('users')
            ->where('status', 'active')
            ->where('company_id',$company_id);
        if($msg_to=='ALLSALESMANAGER')
        {
            $this->db->where('usertype', 'sales person manager');
        }
        else if($msg_to=='ALLSALESMAN')
        {
            $this->db->where('usertype', 'sales person');
        }
        else if($msg_to=='ALL')
        {
            $this->db->where('usertype', 'sales person');
            $this->db->or_where('usertype', 'sales person manager');
        }    
        else if($msg_to=='ADMIN')
        {
            $this->db->where('usertype', 'customer admin');
        } 
        else if($msg_to=='MYSALESMAN')
        {
            $this->db->where('manager_id', $sender_id);
        } 
        else if($msg_to=='MYSALESMANAGER')
        {
            $this->db->where('id', $manager_id);            
        }  
        $q = $this->db->get();
        if ($q->num_rows() > 0) 
        {
            foreach (($q->result()) as $row) 
            {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function addMessage($msg_master_data,$msg_to,$company_id)
    {     
         
        $q = $this->db->get_where('msg_master',$msg_master_data);
        if ($q->num_rows() > 0) 
        {
            $_SESSION['error'] = "Message already exists";
            return false;
        }
        else
        {
            if($this->db->insert('msg_master',$msg_master_data))
            {
                $insert_id = $this->db->insert_id();
                if($msg_to=='INDIVIDUAL')
                {
                    $ids = $msg_master_data['receiver_id'];
                    $receivers = explode(',', $ids);
                    for($i=0;$i<sizeof($receivers);$i++)
                    {
                        $msg_transaction_data =array(
                            'msg_id'=>$insert_id,
                            'sender_id'=>$msg_master_data['msg_sender_id'],
                            'receiver_id'=>$receivers[$i],
                            'msg_status'=>'RECEIVED',
                            'received_date'=>date('Y-m-d H:i:s'),
                        ); 
                        $this->db->insert('msg_transactions',$msg_transaction_data);
                    }
                }
                else
                {
                    $ids=$this->getIds($msg_to,$company_id,$msg_master_data['msg_sender_id']);
                    if($ids)
                    {
                        foreach ($ids as $receiver) 
                        {   
                            $msg_transaction_data =array(
                            'msg_id'=>$insert_id,
                            'sender_id'=>$msg_master_data['msg_sender_id'],
                            'receiver_id'=>$receiver->id,
                            'msg_status'=>'RECEIVED',
                            'received_date'=>date('Y-m-d H:i:s'),
                        ); 
                        $this->db->insert('msg_transactions',$msg_transaction_data);           
                        }
                    }
                    else
                    {
                        $this->db->delete('msg_master',array('id'=>$insert_id));
                    }
                }
                return true;      
            }
            else
            {
                return false;
            }
        }      
        
    } 

    public function getAllSentMsgById($user_id, $startLimit, $lastLimit)
    {
        $this->db->select('msg_master.*');
        $this->db->from('msg_master');
        $this->db->where('msg_master.msg_sender_id',$user_id);
        $this->db->order_by("msg_master.id", "desc");
        $this->db->limit($lastLimit,$startLimit);
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            foreach ($query->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getAllSalespersonsAndSalesmanagersByCompanyId($company_id)
    {
        $this->db->select('id,CONCAT(lw_users.fname," ",lw_users.lname) as name');
        $this->db->from('users');
        $this->db->where('users.company_id',$company_id);
        $this->db->where('users.status','active');
        $this->db->where('users.usertype !=','super admin');
        //$this->db->or_where('users.usertype','sales person manager');
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            foreach($query->result() as $row)
            {
                $data[]=$row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

    public function UpdateStatus($msg_transaction_id,$msg_status)
    {
        $data=array(
            'msg_status'=>$msg_status,
            'read_time'=>date('Y-m-d H:i:s'),
        );
        $this->db->where('id',$msg_transaction_id);
        $rows=$this->db->update('msg_transactions',$data);
        if($rows)
        {
            return true;
        }
        else
        {
            return false;
        }
    }

    public function getReceivedMessageByID($user_id, $message_id)
    {
        $this->db->select('msg_master.*,msg_transactions.id as transaction_id,msg_transactions.msg_id,msg_transactions.sender_id,msg_transactions.receiver_id,msg_transactions.msg_status,msg_transactions.received_date,msg_transactions.read_time,CONCAT(lw_users.fname," ",lw_users.lname) as sender');
        $this->db->from('msg_transactions');
        $this->db->join('msg_master','msg_master.id=msg_transactions.msg_id');
        $this->db->join('users','users.id=msg_transactions.sender_id');
        $this->db->where('msg_transactions.receiver_id',$user_id);
        $this->db->where('msg_transactions.msg_id',$message_id);
        
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            foreach ($query->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getSentMessageByID($user_id, $message_id)
    {
        $this->db->select('msg_master.*,msg_transactions.id as transaction_id,msg_transactions.msg_id,msg_transactions.sender_id,msg_transactions.receiver_id,msg_transactions.msg_status,msg_transactions.received_date,msg_transactions.read_time,CONCAT(lw_users.fname," ",lw_users.lname) as sender');
        $this->db->from('msg_transactions');
        $this->db->join('msg_master','msg_master.id=msg_transactions.msg_id');
        $this->db->join('users','users.id=msg_transactions.sender_id');
        $this->db->where('msg_transactions.receiver_id',$user_id);
        $this->db->where('msg_transactions.msg_id',$message_id);
        
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            foreach ($query->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

}