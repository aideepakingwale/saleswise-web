<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Messages extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('messages_model');
        $this->load->model('company_model');
        if (!isset($_SESSION['usertype']))
            redirect('login');
    }

        /*public function index()
        {
            if (!isset($_SESSION['usertype']))
            {
                redirect('login');
            }
            $data['template']='messages/index';
            $data['page']='Home';
            $data['title']='Home';
            $success='';
            $error='';
            $success=$this->session->flashdata('success');
            $error=$this->session->flashdata('error');
            if($success)
            {
                $data['success']=$success;
            }
            else
            {
                $data['success']="";
            }

            if($error)
            {
                $data['error']=$error;
            }
            else
            {
                $data['error']="";
            }
            $this->admin_layout($data);
        }*/

    public function sentmessages()
    {
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='messages/sentmessages';
        $data['page']='Sent Messages';
        $data['title']='Sent Messages';
        $success='';
        $error='';
        $success=$this->session->flashdata('success');
        $error=$this->session->flashdata('error');
        if($success)
        {
            $data['success']=$success;
        }
        else
        {
            $data['success']="";
        }

        if($error)
        {
            $data['error']=$error;
        }
        else
        {
            $data['error']="";
        }
        $this->admin_layout($data);
    }

    public function getAllSentMessages($pdf = NULL, $xls = NULL)
    {
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00:00',strtotime($this->input->get('start_date'))) : date('Y-m-d 00:00:00');
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59:59',strtotime($this->input->get('end_date'))) : date('Y-m-d 23:59:59');
        $this->load->library('datatables');
        if($_SESSION['usertype']=='customer admin')
        {
            $this->datatables
            ->select('msg_master.id,msg_to,msg_subject,msg_sent_time,CONCAT_WS(" ", lw_users.fname, lw_users.lname) as sender,msg_master.attachment', FALSE)
            ->from('msg_master')
            ->join('users','users.id=msg_master.msg_sender_id')
            ->where('msg_master.company_id',$_SESSION['company_id']);
        }
        else if($_SESSION['usertype']=='sales person manager')
        {
            $this->datatables
            ->select('msg_master.id,msg_to,msg_subject,msg_sent_time,msg_master.msg_sender_id,msg_master.attachment', FALSE)
            ->from('msg_master')
            ->where('msg_master.msg_sender_id',$_SESSION['user_id'])
            ->where('msg_master.company_id',$_SESSION['company_id']);
            
        }
         else if($_SESSION['usertype']=='super admin')
        {       //echo " ".$_SESSION['user_id'];die();
            $this->datatables
            ->select('msg_master.id,msg_to,msg_subject,msg_sent_time,msg_master.msg_sender_id,msg_master.attachment', FALSE)
            ->from('msg_master')
            ->where('msg_master.msg_sender_id',$_SESSION['user_id']);/*
            ->where('msg_master.company_id',$_SESSION['company_id']);*/
            
        }
        if ($start_date && $end_date) 
        {
            $this->db->where($this->db->dbprefix('msg_master') . ".msg_sent_time >=", $start_date);
            $this->db->where($this->db->dbprefix('msg_master') . ".msg_sent_time <=", $end_date);
        }
        $this->datatables->add_column('Actions', "&nbsp;
            <a class='btn btn-xs btn-primary' style='font-size: 14px;' id='modalLink' href='#'  data-id='$1' data-target='#modalView' data-toggle='modal' title='View'><i class='fa fa-eye'></i></a>
            &nbsp;<a class='btn btn-danger' style='padding:2px 8px;'  onclick='return confirm('Are you sure  to Delete?')' href='delete/$1' title='Delete'><i class='fa fa-close'></i></a>", 'msg_master.id');
        //$this->datatables->unset_column("{$this->db->dbprefix('msg_master')}.msg_sender_id");
        echo $this->datatables->generate();
    }

    public function receivemessages()
    {
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='messages/index';
        $data['page']='Received Messages';
        $data['title']='Received Messages';
        $success='';
        $error='';
        $success=$this->session->flashdata('success');
        $error=$this->session->flashdata('error');
        if($success)
        {
            $data['success']=$success;
        }
        else
        {
            $data['success']="";
        }

        if($error)
        {
            $data['error']=$error;
        }
        else
        {
            $data['error']="";
        }
        $this->admin_layout($data);
    }

    public function getAllReceivedMessages($pdf = NULL, $xls = NULL)
    {
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00:00',strtotime($this->input->get('start_date'))) : date('Y-m-d 00:00:00');
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59:59',strtotime($this->input->get('end_date'))) : date('Y-m-d 23:59:59');
        $this->load->library('datatables');
        if($_SESSION['usertype']=='customer admin' || $_SESSION['usertype']=='sales person manager')
        {

            $this->datatables
            ->select('msg_transactions.id,CONCAT_WS(" ", lw_users.fname, lw_users.lname) as sender,msg_subject,received_date,msg_status,attachment,msg_id', FALSE)
            ->from('msg_transactions')
            ->join('msg_master','msg_transactions.msg_id=msg_master.id')
            ->join('users','users.id=msg_master.msg_sender_id')
            ->where('msg_transactions.receiver_id',$_SESSION['user_id']);
          /*  ->where('msg_master.company_id',$_SESSION['company_id'])*/
            /*->or_where('msg_master.msg_to','ALL ADMIN');*/
        }
       else if($_SESSION['usertype']=='super admin')
        {
            $this->datatables
            ->select('msg_transactions.id,CONCAT_WS(" ", lw_users.fname, lw_users.lname) as sender,msg_subject,received_date,msg_status,attachment,msg_id', FALSE)
            ->from('msg_transactions')
            ->join('msg_master','msg_transactions.msg_id=msg_master.id')
            ->join('users','users.id=msg_master.msg_sender_id')
            ->where('msg_transactions.receiver_id',$_SESSION['user_id'])
           ;
        }
        
        if ($start_date && $end_date) 
        {
            $this->db->where($this->db->dbprefix('msg_transactions') . ".received_date >=", $start_date);
            $this->db->where($this->db->dbprefix('msg_transactions') . ".received_date <=", $end_date);
        }
        if($_SESSION['usertype']=='super admin')
        {
             $this->datatables->add_column('Actions', "&nbsp;
            <a class='btn btn-xs btn-primary' style='font-size: 14px;' id='modalLink' href='#'  data-id='$1' data-target='#modalView' data-toggle='modal' title='View'><i class='fa fa-eye'></i></a>
            &nbsp;<a class='btn btn-danger' style='padding:2px 8px;'  onclick='return confirm('Are you sure  to Delete?')' href='delete_received_message/$1' title='Delete'><i class='fa fa-close'></i></a>", 'msg_transactions.id,msg_id');
        }    
        else
        {
             $this->datatables->add_column('Actions', "&nbsp;
            <a class='btn btn-xs btn-primary' style='font-size: 14px;' id='modalLink' href='#'  data-id='$1' data-target='#modalView' data-toggle='modal' title='View'><i class='fa fa-eye'></i></a>", 'msg_transactions.id,msg_id');
        }
       
        $this->datatables->unset_column("{$this->db->dbprefix('msg_transactions')}.msg_id");
        echo $this->datatables->generate();
    }

    public function add($id = NULL)
    {
        $this->form_validation->set_rules('msg_to', 'Send to','required');
        $this->form_validation->set_rules('msg_subject', 'Subjet','required');
        $this->form_validation->set_rules('msg_text', 'Message','required');
        if($this->input->post('msg_to')=='INDIVIDUAL')
        {
            $this->form_validation->set_rules('receivers[]', 'Receivers','required');
        }
       
        if ($this->form_validation->run() == true) 
        {
            $msg_to_org = $this->input->post('msg_to');
            $msg_to = $this->input->post('msg_to');
             if($msg_to=='INDIVIDUAL')
            {
                if($_SESSION['usertype']=='customer admin')
                    {
                        $msg_to='INDIVIDUAL SALESMAN';
                    }
                    else
                    {
                        $msg_to='INDIVIDUAL ADMIN';
                    }
             }
             else
             {
                    if($_SESSION['usertype']=='customer admin')
                    {
                        $msg_to='ALL SALESMAN';
                    }
                    else
                    {
                        $msg_to='ALL ADMIN';
                    }

             }       

            $current_user = $this->session->userdata('user_id');
            $msg_master_data = array(
                'msg_subject' => $this->input->post('msg_subject'),
                'msg_text' => $this->input->post('msg_text'),
                'msg_to' => $msg_to,
                'msg_sender_id'=>$_SESSION['user_id'],
                'msg_sent_time'=>date('Y-m-d H:i:s'),
                'company_id'=>$_SESSION['company_id'],
            );               
            if($msg_to_org=='INDIVIDUAL')
            {
                $receiver_id = implode(",",$this->input->post('receivers'));
                $msg_master_data['receiver_id']=$receiver_id;

            }
            
            
                          
        }      

        if ($this->form_validation->run() == true) 
        {
            $this->db->trans_strict(FALSE);
            $this->db->trans_begin();
            $insert_id=$this->messages_model->addMessage($msg_master_data,$msg_to);
            if($insert_id)
            {
                 if ($_FILES['userfile']['size'] > 0) 
                {
                if (!is_dir('files/attachment')) 
                {
                    mkdir('./files/attachment', 0777, TRUE);
                }

                $this->load->library('upload');
                $config['upload_path'] = 'files/attachment';
                $config['allowed_types'] = 'jpg|jpeg|png|text|csv|pdf';
                $config['max_size'] = 1024;
                $config['overwrite'] = TRUE;
                $config['encrypt_name'] = false;
                $ext = pathinfo($_FILES["userfile"]["name"], PATHINFO_EXTENSION);
                $config['file_name']        = $insert_id.'.'.$ext;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $this->db->trans_rollback();
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("messages/sentmessages");
                }

                $name = $this->upload->file_name;  
                $msg_master_data = array();
                $msg_master_data['attachment']=$name;
                $this->db->where('id',$insert_id);
                $rows=$this->db->update('msg_master',$msg_master_data);      

                if ($this->db->trans_status() === FALSE)
                    {
                        $this->db->trans_rollback();
                         $this->session->set_flashdata('error', "Some error occured..");
                         redirect('messages/sentmessages');
                    }
                    
               } 
                $this->db->trans_commit();
                 $this->session->set_flashdata('success', "Message added successfully");
                 redirect('messages/sentmessages');
            }
            else 
            {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='messages/add';
            $data['page']='Add Message';
            $data['title']='Add Message';
            $this->admin_layout($data);
            }

           
        } 
        else 
        {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='messages/add';
            $data['page']='Add Message';
            $data['title']='Add Message';
            $this->admin_layout($data);
        }
    }

    function getAllUsers()
    {
        if ($rows = $this->messages_model->getAllUsers()) 
        {
            $data = json_encode($rows);
        } else {
            $data = json_encode(NULL);
        }
        echo $data;

    }

    public function delete($id)
    {
        if($_SESSION['usertype']=='customer admin')
        {
           $data=$this->messages_model->getMessageDetailsById($id);
           if($data->company_id==$_SESSION['company_id'])
           { 
                if($rows=$this->messages_model->delete($id)){
                    if(!empty($data->attachment))
                    {
                        unlink('files/attachment/' . $data->attachment);
                    }
                    redirect('messages/sentmessages');
                }else{
                redirect('messages/sentmessages');
                }
            }else{
                $this->session->set_flashdata('error', "You dont have permission");
                redirect('messages/sentmessages');
            }
        }else
        {
            if($rows=$this->messages_model->delete($id)){
                redirect('messages/sentmessages');
                }else{
                redirect('messages/sentmessages');
                }
        }
    }
    
    function download($file)
    {
        if (file_exists('./files/attachment/'.$file)) {
            $this->load->helper('download');
            force_download('./files/attachment/'.$file, NULL);
            exit();
        }
        $this->session->set_flashdata('error', 'System unable to find the file, it might be deleted or moved.');
        redirect($_SERVER["HTTP_REFERER"]);
    }

    public function getMessageById($id){
        if($message=$this->messages_model->getMessageById($id)){
            echo $message;
        }
    }

    public function getReceivedMessageById($msg_transaction_id)
    {
        if(
            $message=$this->messages_model->getReceivedMessageById($msg_transaction_id)){
            echo $message;
        }
    }
    

    public function forwardMessage($id = NULL)
    {
        $this->form_validation->set_rules('msg_to', 'Send to','required');
        $this->form_validation->set_rules('msg_subject', 'Subjet','required');
        $this->form_validation->set_rules('msg_text', 'Message','required');
        if($this->input->post('msg_to')=='INDIVIDUAL')
        {
            $this->form_validation->set_rules('receivers[]', 'Receivers','required');
        }
       
        if ($this->form_validation->run() == true) 
        {
            $msg_to = $this->input->post('msg_to');
            $current_user = $this->session->userdata('user_id');
            $msg_master_data = array(
                'msg_subject' => $this->input->post('msg_subject'),
                'msg_text' => $this->input->post('msg_text'),
                'msg_to' => $msg_to,
                'msg_sender_id'=>$_SESSION['user_id'],
                'msg_sent_time'=>date('Y-m-d H:i:s'),
                'company_id'=>$_SESSION['company_id'],
            );               
            if($msg_to=='INDIVIDUAL')
            {
                $receiver_id = implode(",",$this->input->post('receivers'));
                $msg_master_data['receiver_id']=$receiver_id;
            }
            
            if ($_FILES['userfile']['size'] > 0) 
            {
                if (!is_dir('files/attachment')) 
                {
                    mkdir('./files/attachment', 0777, TRUE);
                }

                $this->load->library('upload');
                $config['upload_path'] = 'files/attachment';
                $config['allowed_types'] = 'jpg|jpeg|png|text|csv|pdf';
                $config['max_size'] = 1024;
                $config['overwrite'] = TRUE;
                $config['encrypt_name'] = false;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("messages/sentmessages");
                }

                $name = $this->upload->file_name;  
                $msg_master_data['attachment']=$name;
            } 
            else
            {
                $message = $this->messages_model->getMessageDetailsById($_POST['old_msg_id']);
                $msg_master_data['attachment']=$message->attachment;
            }
                          
        }      

        if ($this->form_validation->run() == true && $this->messages_model->addMessage($msg_master_data,$msg_to)) 
        {
            $this->session->set_flashdata('success', "Message forwarded successfully.");
            redirect('messages/sentmessages');
        } 
        else 
        {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='messages/forwardmessage';
            $data['page']='Forward Message';
            $data['title']='Forward Message';
            $data['msg_detail']=$this->messages_model->getMessageDetailsById($id);
            $data['receivers']=$this->messages_model->getAllUsers();
            $this->admin_layout($data);
        }
    }

    public function delete_received_message($msg_transaction_id)
    {
        if($_SESSION['usertype']=='customer admin' || $_SESSION['usertype']=='sales person manager')
        {
           $data=$this->messages_model->getMessageTransDetailsById($msg_transaction_id);
           if($data->company_id==$_SESSION['company_id'])
           { 
                if($rows=$this->messages_model->delete_received_message($msg_transaction_id)){
                    redirect('messages/receivemessages');
                }else{
                redirect('messages/receivemessages');
                }
            }else{
                $this->session->set_flashdata('error', "You dont have permission");
                redirect('messages/receivemessages');
            }
        }
        else
        {
            $this->session->set_flashdata('error', "You dont have permission");
            redirect('login');
        }
    }

}