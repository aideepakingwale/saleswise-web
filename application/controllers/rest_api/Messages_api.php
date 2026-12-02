<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Messages_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/functions');
        $this->load->model('rest_api_models/messages_model');
        $this->load->library('form_validation');
        $this->load->model('rest_api_models/authenticateUser_model');

    }

    public function getReceivedMessagesById()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $page = $this->input->post('page');
        $startLimit = ($page - 1)* 10;
        //$startLimit = $startLimit * 10;
        $lastLimit = $page * 10;
        if($this->authenticateUser_model->authenticateUser($username, $password))
        {
            //validate form input
            $this->form_validation->set_rules('user_id', $this->lang->line("User"), 'trim|required');

            if ($this->form_validation->run() == TRUE) 
            {
                $user_id = $this->input->post('user_id');
                $messages = $this->messages_model->getAllReceivedMsgById($user_id,$startLimit, $lastLimit);
                if($messages)
                {
                    $response = array('success' => true, 'data' => $messages, 'message' => ("Messages found"));
                    echo json_encode($response);
                }
                else
                {
                    $response = array('success' => false, 'message' => ("Messages not found"));
                    echo json_encode($response);
                }
            }
            else 
            {
                $response = array('success' => false, 'message' => ("User field required"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

    public function sendMessage()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        
        if($this->authenticateUser_model->authenticateUser($username, $password))
        {
            //validate form input
            $this->form_validation->set_rules('msg_to', $this->lang->line("Message_receiver"), 'trim|required');
            $this->form_validation->set_rules('msg_subject', $this->lang->line("Message_subject"), 'required');
            $this->form_validation->set_rules('msg_text', $this->lang->line("Message"), 'required');

            $company_id=$this->input->post('company_id');
            $sender_id=$this->input->post('user_id');
            $is_file_attached = $this->input->post('is_file_attached');
            if ($this->form_validation->run() == TRUE) 
            {
                $msg_to = $this->input->post('msg_to');
                $msg_master_data = array(
                    'msg_subject' => $this->input->post('msg_subject'),
                    'msg_text' => $this->input->post('msg_text'),
                    'msg_to' => $msg_to,
                    'msg_sender_id'=>$sender_id,
                    'msg_sent_time'=>date('Y-m-d H:i:s'),
                    'company_id'=>$company_id,
                );

                if($msg_to=='INDIVIDUAL')
                {
                    $receiver_id = $this->input->post('receivers');
                    $msg_master_data['receiver_id']=$receiver_id;
                }

                $act_file_path = "";
                $name="";
                if($is_file_attached == '1')
                {
                    $file_path = "files/attachment/";
                    if (!is_dir($file_path)) 
                    {
                        mkdir($file_path, 0777, TRUE);
                    }
                    
                    $act_file_path = $file_path . basename( $_FILES['file']['name']);
                    $name = basename( $_FILES['file']['name']);
                    move_uploaded_file($_FILES['file']['tmp_name'], $act_file_path);
                }
                $msg_master_data['attachment']=$name;

                if($this->messages_model->addMessage($msg_master_data,$msg_to,$company_id))
                {
                    $response = array('success' => true, 'message' => ("Message sent successfully"));
                    echo json_encode($response);
                }
                else
                {
                    $response = array('success' => false, 'message' => ("Messages not sent"));
                    echo json_encode($response);
                }
            }
            else 
            {
                $response = array('success' => false, 'message' => ("Required field missing"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

   
    public function getSentMessagesById()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $page = $this->input->post('page');
        $startLimit = ($page - 1)* 10;
        //$startLimit = $startLimit * 10;
        $lastLimit = $page * 10;
        if($this->authenticateUser_model->authenticateUser($username, $password))
        {
            //validate form input
            $this->form_validation->set_rules('user_id', $this->lang->line("User"), 'trim|required');

            if ($this->form_validation->run() == TRUE) 
            {
                $user_id = $this->input->post('user_id');
                $messages = $this->messages_model->getAllSentMsgById($user_id,$startLimit, $lastLimit);
                if($messages)
                {
                    $response = array('success' => true, 'data' => $messages, 'message' => ("Messages found"));
                    echo json_encode($response);
                }
                else
                {
                    $response = array('success' => false, 'message' => ("Messages not found"));
                    echo json_encode($response);
                }
            }
            else 
            {
                $response = array('success' => false, 'message' => ("User field required"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


    public function getAllSalespersonsAndSalesmanagersByCompanyId()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        
        if($this->authenticateUser_model->authenticateUser($username, $password))
        {
            //validate form input
            $this->form_validation->set_rules('company_id', $this->lang->line("Company"), 'trim|required');

            if ($this->form_validation->run() == TRUE) 
            {
                $company_id = $this->input->post('company_id');
                $users = $this->messages_model->getAllSalespersonsAndSalesmanagersByCompanyId($company_id);
                if($users)
                {
                    $response = array('success' => true, 'data' => $users, 'message' => ("Users found"));
                    echo json_encode($response);
                }
                else
                {
                    $response = array('success' => false, 'message' => ("Users not found"));
                    echo json_encode($response);
                }
            }
            else 
            {
                $response = array('success' => false, 'message' => ("Company field required"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }

    public function updateStatus()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        
        if($this->authenticateUser_model->authenticateUser($username, $password))
        {
            //validate form input
            $this->form_validation->set_rules('msg_transaction_id', $this->lang->line("Message transaction id"), 'trim|required');
            $this->form_validation->set_rules('msg_status', $this->lang->line("Message status"), 'trim|required');
            if ($this->form_validation->run() == TRUE) 
            {
                $msg_transaction_id = $this->input->post('msg_transaction_id');
                $msg_status = $this->input->post('msg_status');
                $result = $this->messages_model->UpdateStatus($msg_transaction_id,$msg_status);
                if($result)
                {
                    $response = array('success' => true, 'message' => ("Message status updated successfully"));
                    echo json_encode($response);
                }
                else
                {
                    $response = array('success' => false, 'message' => ("Message status not updated,please try after sometime"));
                    echo json_encode($response);
                }
            }
            else 
            {
                $response = array('success' => false, 'message' => ("Required parameters missing"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }


     public function getMessagesById()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $user_id = $this->input->post('user_id');
        $message_id = $this->input->post('message_id');
        
        if($this->authenticateUser_model->authenticateUser($username, $password))
        {
            //validate form input
            $this->form_validation->set_rules('user_id', $this->lang->line("User"), 'trim|required');
            $this->form_validation->set_rules('message_id', $this->lang->line("Message ID"), 'trim|required');

            if ($this->form_validation->run() == TRUE) 
            {
                $user_id = $this->input->post('user_id');
                $messages = $this->messages_model->getReceivedMessageByID($user_id,$message_id);
                if($messages)
                {
                    $response = array('success' => true, 'data' => $messages, 'message' => ("Messages found"));
                    echo json_encode($response);
                }
                else
                {
                    $response = array('success' => false, 'message' => ("Messages not found"));
                    echo json_encode($response);
                }
            }
            else 
            {
                $response = array('success' => false, 'message' => ("User field required"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


     public function getSentMessagesDetailsById()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
         $user_id = $this->input->post('user_id');
        $message_id = $this->input->post('message_id');
        
        //$startLimit = $startLimit * 10;
        $lastLimit = $page * 10;
        if($this->authenticateUser_model->authenticateUser($username, $password))
        {
            //validate form input
            $this->form_validation->set_rules('user_id', $this->lang->line("User"), 'trim|required');

            if ($this->form_validation->run() == TRUE) 
            {
                $user_id = $this->input->post('user_id');
                $messages = $this->messages_model->getSentMessageByID($user_id,$message_id);
                if($messages)
                {
                    $response = array('success' => true, 'data' => $messages, 'message' => ("Messages found"));
                    echo json_encode($response);
                }
                else
                {
                    $response = array('success' => false, 'message' => ("Messages not found"));
                    echo json_encode($response);
                }
            }
            else 
            {
                $response = array('success' => false, 'message' => ("User field required"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

    

}
?>