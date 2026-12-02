<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Messages_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAllUsers()
    {
        if($_SESSION['usertype']=='super admin')
        {
             $this->db->select('id as id, CONCAT_WS(" ", lw_users.fname, lw_users.lname) as text')
            ->where('usertype =', 'customer admin')
            //->or_where('usertype', 'sales person manager')
            ->where('status', 'active');
           // $q = $this->db->get_where("users",array('company_id'=>$_SESSION['company_id']));
           $q = $this->db->get("users");
            if ($q->num_rows() > 0) 
            {
                $option='';
                foreach (($q->result()) as $row) 
                {
                    $data[] = $row;
                }
                return $data;
            }
            return FALSE;


        }
        else
        {
            $this->db->select('id as id, CONCAT_WS(" ", lw_users.fname, lw_users.lname) as text')
            ->where('usertype !=', 'super admin')
            //->or_where('usertype', 'sales person manager')
            ->where('status', 'active');
        $q = $this->db->get_where("users",array('company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) 
        {
            $option='';
            foreach (($q->result()) as $row) 
            {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;

        }
        
    } 

    public function getIds($msg_to,$sender_id)
    {
        if($_SESSION['usertype']=='customer admin')
        {
             $this->db->select('id as id')
            ->from('users')
            ->where('status', 'active')
            ->where('company_id',$_SESSION['company_id']);

        }
        else if($_SESSION['usertype']=='super admin')
        {
              $this->db->select('id as id')
            ->from('users')
            ->where('status', 'active');
        }

       
       if($msg_to=='ALL SALESMAN')
        {
            $this->db->where('usertype', 'sales person');
        }
        else if($msg_to=='ALL')
        {
            $this->db->where('id !=', $_SESSION['user_id']);
            $this->db->where('usertype !=', 'super admin');
        } 
        else if($msg_to=='ALL ADMIN')
        {
            $this->db->where('usertype', 'customer admin');
        }  
        else if($msg_to=='MYSALESMAN')
        {
            $this->db->where('manager_id', $sender_id);
        }  
        else if($msg_to=='MYSALESMANAGER')
        {
            $q=$this->db->get_where('users',array('id'=>$sender_id));
            if($q->num_rows() > 0)
            {
                $this->db->where('id', $q->row()->manager_id);
            }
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

    public function addMessage($msg_master_data,$msg_to)
    {     
         
        $q = $this->db->get_where('msg_master',$msg_master_data);
        if ($q->num_rows() > 0) 
        {
            $this->session->set_flashdata('error', "You dont have permission");
            return false;
        }
        else
        {
           // echo " ".$msg_to;die();
            
            if($this->db->insert('msg_master',$msg_master_data))
            {
                $insert_id = $this->db->insert_id();
                if($msg_to=='INDIVIDUAL ADMIN' || $msg_to=='INDIVIDUAL SALESMAN')
                {
                   // echo "string";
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
                    foreach ($receivers as $receiver) {
                        # code...
                        $user=$this->getUserByID(trim($receiver));
                       
                        if($user && $user->notification_id)
                        {

                            $this->sendNotification($user->notification_id, $msg_master_data['msg_text'], "message", $insert_id);
                        }
                       
                    }
                   
                }
                else
                {

                    $ids=$this->getIds($msg_to,$msg_master_data['msg_sender_id']);
                    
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

                    foreach ($ids as $receiver) {
                        # code...
                        
                        $user=$this->getUserByID(trim($receiver->id));
                       
                        if($user && $user->notification_id)
                        {

                            $this->sendNotification($user->notification_id, $msg_master_data['msg_text'], "message", $insert_id);
                        }
                       
                    }
                   
                }
                }
                return $insert_id;      
            }
            else
            {
                return false;
            }
        }      
        
    } 

    public function getAllMessages()
    {
        $this->db->select('msg_master.id,msg_to,msg_subject,msg_sent_time,CONCAT_WS(" ", lw_users.fname, lw_users.lname) as sender,msg_master.attachment', FALSE);
        $this->db->from('msg_master');
        $this->db->order_by("msg_master.id", "desc");
        $this->db->join('users','users.id=msg_master.msg_sender_id');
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

    public function getMessageDetailsById($id)
    {
        $q = $this->db->get_where('msg_master', array('id' => $id));
        if ($q->num_rows()>0){
            return $q->row();
        }else{
            return false;
        }
    }

    public function delete($id)
    {
        if($this->db->delete('msg_transactions',array('msg_id'=>$id)))
        {
            if($this->db->delete('msg_master',array('id'=>$id)))
            {
                $this->session->set_flashdata('success', "Message deleted successfully");
                return true;
            }
            else
            {
                $this->session->set_flashdata('error', "Message not deleted");
                return false;
            }
        }
        else
        {
            $this->session->set_flashdata('error', "Message not deleted");
            return false;
        }
        
    }

    public function getMessageById($id)
    {
        $q = $this->db->get_where('msg_master', array('id' => $id));
        $receivers_info = $this->getMessageRcceiversInfoByMsgId($id);
        //print_r($receivers_info);die;
        if($q->row()->msg_to=='INDIVIDUAL')
        {
            $receivers=$this->getAllReceivers($q->row()->receiver_id);
        }
        if ($q->num_rows() > 0) {

            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo ' <h4 class="modal-title">Message</h4>';

            echo '</div>';
            echo '<div class="modal-body">';
            echo '<div class="row">';
            echo '<div class="col-md-6">';
            echo '<div class="form-group">
                        <label class="control-label" for="date">Message date :</label>';
            echo '<span> '. date('d-m-Y H:i:s',strtotime($q->row()->msg_sent_time)).'</span>';
            echo ' </div>';
            echo ' </div>';
            echo '<div class="col-md-6">';
            echo '<div class="form-group">
                        <label class="control-label" for="msg_to">Message To :</label>';
            echo '<span> '. $q->row()->msg_to.'</span>';
            echo ' </div>';
            echo ' </div>';                
            echo ' </div>';

            echo '<div class="row">';
            echo '<div class="col-md-6">';
            echo '<div class="form-group">
                        <label class="control-label" for="subject">Subject :</label>';
            echo '<span> '. $q->row()->msg_subject.'</span>';
            echo ' </div>';
            echo ' </div>';

           
            echo ' </div>';
           

            echo '<div class="row">';
            echo '<div class="col-md-12">';
            echo '<div class="form-group">
                        <label class="control-label" for="msg_text">Message :</label>';
            echo '<span> '. $q->row()->msg_text.'</span>';
            echo ' </div>';
            echo ' </div>';
            echo ' </div>';
             echo ' </div>';

            if(!empty($receivers_info))
                {;

            echo '<div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-stripped" id="sampleTable">
                            <thead>
                            <tr align="center">
                                <th>Receiver</th>
                                <th>User Type</th>
                                <th>Message Status</th>
                                <th>Received Date</th>
                                <th>Read Date</th>
                            </tr>
                        </thead>
                        <tbody>';
                        if($receivers_info){foreach ($receivers_info as $key){;
            echo '<tr>
                    <td>'.$key->receiver.'</td>
                    <td>'.$key->usertype.'</td>
                    <td>'.$key->msg_status.'</td>
                    <td>'.$key->received_date.'</td>
                    <td>'.$key->read_time.'</td>
                    </tr>';
                };
            echo '</tbody>
                        
                    </table>
                </div>
            </div>';
            };             

            echo '</div>';


            echo '<div class="modal-footer">';


            echo '<button type="submit" name="submit"  data-dismiss="modal" class="btn btn-default btn btn-primary" >Close</button>';
            echo '</div>';
            
        }}
        //  return FALSE;
    }

    public function getAllReceivers($receiver_id)
    {
        $ids= explode(',', $receiver_id);
        $this->db->select('CONCAT(lw_users.fname," ",lw_users.lname) as receiver');
        $this->db->from('users');
        $this->db->where_in('id',$ids);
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

    public function getMessageRcceiversInfoByMsgId($msg_id)
    {
        $this->db->select('msg_transactions.*,CONCAT(lw_users.fname," ",lw_users.lname) as receiver,usertype,email,mobile,status')
                ->from('msg_transactions')
                ->join('users','users.id=msg_transactions.receiver_id')
                ->where('msg_transactions.msg_id',$msg_id);
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            foreach($query->result() as $row)
            {
                $data[] = $row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getMessageTransDetailsById($msg_transaction_id)
    {
        $this->db->select('msg_master.*,msg_transactions.*')    
                ->from('msg_transactions')
                ->join('msg_master','msg_transactions.msg_id=msg_master.id')
                ->where('msg_transactions.id',$msg_transaction_id);
        $query = $this->db->get();
        if($query->num_rows() > 0)
        {
            return $query->row();
        }
        else
        {
            return false;
        }

    }

    public function delete_received_message($msg_transaction_id)
    {
        if($this->db->delete('msg_transactions',array('id'=>$msg_transaction_id)))
        {
            $this->session->set_flashdata('success', "Message deleted successfully");
            return true;            
        }
        else
        {
            $this->session->set_flashdata('error', "Message not deleted");
            return false;
        }
        
    }

    public function getReceivedMessageById($msg_transaction_id)
    {
        $data = $this->getMessageTransDetailsById($msg_transaction_id);
        if ($data) {

            echo '<div class="modal-header">';
            echo ' <h4 class="modal-title">Message</h4>';
            echo '<button type="button" class="close" onClick="window.location.reload();" data-dismiss="modal">&times;</button>';
            echo '</div>';
            echo '<div class="modal-body">';
            echo '<div class="row">';
            echo '<div class="col-md-6">';
            echo '<div class="form-group">
                        <label class="control-label" for="date">Message date :</label>';
            echo '<span> '. date('d-m-Y H:i:s',strtotime($data->msg_sent_time)).'</span>';
            echo ' </div>';
            echo ' </div>';                
            echo ' </div>';

            echo '<div class="form-group">
                        <label class="control-label" for="subject">Subject :</label>';
            echo '<span> '. $data->msg_subject.'</span>';
            echo ' </div>';

            echo '<div class="form-group">
                        <label class="control-label" for="msg_text">Message :</label>';
            echo '<span> '. $data->msg_text.'</span>';
            echo ' </div>';        
            echo '<div class="modal-footer">';
            echo '<button type="submit" name="submit" onClick="window.location.reload();"  data-dismiss="modal" class="btn btn-default btn btn-primary" >Close</button>';
            echo '</div>';
            if($data->msg_status=='RECEIVED')
            {
                $data=array(
                    'msg_status'=>'READ',
                    'read_time'=>date('Y-m-d H:i:s'),
                );
                $this->db->where('id',$msg_transaction_id);
                $rows=$this->db->update('msg_transactions',$data);       
            }
        }
    }

    public function getUserByID($id)
    {
        $q = $this->db->get_where("users", array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function sendNotification($notification_id, $message, $type, $message_id)
    {
     
   
        $content = array(
            "en" => 'LW SalesWise',
            "en" => $message
        );
//        $data->type = $type;
        
        /*if($type == 'Announcement')
        {
            $app_id = "a7b1ded0-8abb-4bb4-9563-d33ec6cd462a";
        }
        else if($type == 'Leads' || $type == 'MSEB Executive' || $type == 'MSEB Head')
        {
            $app_id = "e36e30d1-feb9-4c38-ba53-9fba9bca0cef";
        }*/
        $app_id = "08c203e1-ed39-4427-b13d-92dedb0751ca";
        $fields = array(
            'app_id' => $app_id,
            'type' => $type,
            'message_id' => $message_id,
            'data' =>  array('message_id' => $message_id,'type'=>$type),
            'contents' => $content,
            'include_player_ids' => array($notification_id)); 

            $fields = json_encode($fields);
            /*print("\nJSON sent:\n");
            print($fields);*/

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ZjNkMjNkNjUtZWE4OC00ODkwLWI3NzEtY2NlZDcyZmU0NWJi'));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

            $response = curl_exec($ch);
            curl_close($ch);
            return $response;
    }
}