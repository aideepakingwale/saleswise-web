<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Login extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('login_model');
        $this->load->library('form_validation');
        $this->load->library('curl'); 
        $this->load->library('session');
        $this->load->model('company_model');
        $this->load->model('utils_model');
        $this->load->model('customer_model');
        
        //$this->db2 = $this->load->database('second', TRUE);
        //echo json_encode($this->customer_model->getAllDisplays());die();
    }

    public function index(){
      
        //$this->login_model->sendsmsGET('+917774035111',$this->login_model->demoMessage);
        //echo lang('home');die();
       $data['link']=$this->settings_model->getlink();
       $this->load->view('public/themes/default/login',$data);
    }

    /*public function registration(){
        $data['state']=$this->login_model->getAllStates();
        $this->load->view('public/themes/default/company_registration',$data);
    }*/

    public function add_company(){
        $this->form_validation->set_rules('cname', 'Company Name','trim|required');
        if($this->input->post('gstnumber')){
            $this->form_validation->set_rules('gstnumber', 'GST Number','trim|required|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');
        }
        
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address' ,'trim|required');
        $this->form_validation->set_rules('fname', 'First Name','trim|required');
        $this->form_validation->set_rules('lname', 'Last Name','trim|required');
      /*  $this->form_validation->set_rules('g-recaptcha-response', 'Captcha', 'required');*/
        $state_id=$this->input->post('state_id');
        $statename=$this->login_model->getStateById($state_id);
        if ($this->form_validation->run() == true) {
        $data=array(
            'company_name'=>$this->input->post('cname'),
            'gst_number'=>$this->input->post('gstnumber'),
            'fssai_number'=>$this->input->post('fssainumber'),
            'email'=>$this->input->post('email'),
            'mobile'=>$this->input->post('mobile'),
            'address'=>$this->input->post('address'),
            'city'=>$this->input->post('city'),
            'state'=>$statename,
            'state_id'=>$this->input->post('state_id'),
            'status'=>'inactive',
            //'plan'=>$this->input->post('plan'),
            'latitude'=>$this->input->post('latitude'),
            'longitude'=>$this->input->post('longitude'),

        );
        $user=array(
            /*'username'=>$this->input->post('username'),*/
            'password'=>md5($this->input->post('password')),
            'fname'=>$this->input->post('fname'),
            'lname'=>$this->input->post('lname'),
            'email'=>$this->input->post('email'),
            'mobile'=>$this->input->post('mobile'),
            'address'=>$this->input->post('address'),
            'city'=>$this->input->post('city'),
            'state'=>$this->input->post('state_id'),
            'status'=>'active',
            'usertype'=>'customer admin'

        );
        $mail=array(
                'company_name'=>$this->input->post('cname'),
                'email' => $this->input->post('email'),
                'password'=>$this->input->post('password'),
            );
        }
       // $recaptcha = trim($this->input->post('g-recaptcha-response'));
        $userIp= $this->input->ip_address();
      //  $secret='6LeX6WgUAAAAAAYQMR4FHyehfDgZ-W5IXcI3eZc6'; //Local
        //$secret='6LcIc2oUAAAAAJU1RvJPfsuFwIbI3RTvVjzZfJeP'; // Server
       /* $captchadata = array(
            'secret' => "$secret",
            'response' => "$recaptcha",
            'remoteip' =>"$userIp"
        );*/

        /*$verify = curl_init();
        curl_setopt($verify, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
        curl_setopt($verify, CURLOPT_POST, true);
        curl_setopt($verify, CURLOPT_POSTFIELDS, http_build_query($captchadata));
        curl_setopt($verify, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($verify, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($verify);*/
        //echo $response;die;
        //$status= json_decode($response, true);
        if(1==2){
            $this->session->set_flashdata('flashSuccess', 'Sorry Google Recaptcha Unsuccessful!!');
            $data['state']=$this->login_model->getAllStates();
            //$data['plans']=$this->login_model->getAllPlans();
            $this->load->view('public/themes/default/company_registration',$data);
        }else{
            if($this->form_validation->run() == true && $this->login_model->add_company($data,$user) && $rows=$this->login_model->send_email($mail)){
            $_SESSION['success']="Company And user details added successfully.";
            redirect('login');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['state']=$this->login_model->getAllStates();
            //$data['plans']=$this->login_model->getAllPlans();
            $this->load->view('public/themes/default/company_registration',$data);
        }
            
        }   
        /*if($this->form_validation->run() == true && $this->login_model->add_company($data,$user) && $rows=$this->login_model->send_email($mail)){
            $_SESSION['success']="Customer details added successfully.";
            redirect('login');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['state']=$this->login_model->getAllStates();
            $data['plans']=$this->login_model->getAllPlans();
        $this->load->view('public/themes/default/company_registration',$data);
        }*/

    }

    public function login_process(){

        $data=array('email' =>$this->input->post('email'),'password'=> md5($this->input->post('password')));
        //print_r($data);die($this->input->post('username'));
        if($this->login_model->login_process($data)){

            redirect('dashboard');

        }else{
            redirect('login');
        }


    }

    public function logout(){
        $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$login,Utils_model::$logout);
        session_destroy();
        redirect('login');
    }

    public function api_test(){
      //  $this->load->library('rest');
       $data=array('email'=>$this->input->post('email'),'password'=>$this->input->post('password'));
       // print_r($data);die();
        echo json_encode($data);
    }
    public function changePassword($id)
    {
        $this->form_validation->set_rules('old_pass', 'Old password', 'required');
        $this->form_validation->set_rules('new_pass', 'New password', 'required');
        $this->form_validation->set_rules('conf_pass', 'Confirm password', 'required|matches[new_pass]');
        $oldPassword=md5($this->input->post('old_pass'));
        if ($this->form_validation->run() == true) {
           $data=array(
                'password'=>md5($this->input->post('new_pass'))
            );
           if($this->login_model->checkOldPass($id,$oldPassword))
           {
                if($this->login_model->changePassword($id,$data)){
                    session_destroy();
                    redirect('login');
                }
           }
           else
           {
                $this->session->set_flashdata('msg_error', 'Old password does not matches');
                $data['template']='changePassword';
                $data['page']='Change Password';
                $data['title']='Change Password';
                $data['company']=$this->company_model->getCompanyDetailById($_SESSION['company_id']);
                $data['states']=$this->login_model->getAllStates();
                $this->admin_layout($data);
           }
        }
        else
        {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            if($_SESSION['user_id']===$id)
            {
                $data['template']='changePassword';
                $data['page']='Change Password';
                $data['title']='Change Password';
                $data['company']=$this->company_model->getCompanyDetailById($_SESSION['company_id']);
                $data['states']=$this->login_model->getAllStates();
                $this->admin_layout($data);
            }
            else
            {
                $_SESSION['error']="You dont have permission.";
                redirect('login');
            }
        }
    }

    public function forgot_password()
    {
        $this->form_validation->set_rules('for_email', 'Email', 'required');
        if ($this->form_validation->run() == true) {
            $email=$this->input->post('for_email');
        $findemail = $this->login_model->ForgotPassword($email);  
         if($findemail){
            $this->login_model->sendpassword($findemail);        
            }else{
                $_SESSION['error']='Email not found!';
                redirect('login');
            }
        }else
        {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->load->view('public/themes/default/forgot_password');
        }
    }

    public function editCompanyProfile($company_id=NULL)
    {
        $this->form_validation->set_rules('cname', 'Company Name','trim|required');
        $this->form_validation->set_rules('gstnumber', 'GST Number','trim|required|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address' ,'trim|required');        
        $state_id=$this->input->post('state');
        $statename=$this->login_model->getStateById($state_id);
        $company_id=$this->input->post('id') ? $this->input->post('id') : $company_id;
        if ($this->form_validation->run() == true) {
            $data=array(
                'company_name'=>$this->input->post('cname'),
                'gst_number'=>$this->input->post('gstnumber'),
                'fssai_number'=>$this->input->post('fssainumber'),
                'email'=>$this->input->post('email'),
                'mobile'=>$this->input->post('mobile'),
                'address'=>$this->input->post('address'),
                'city'=>$this->input->post('city'),
                'state'=>$statename,
                'state_id'=>$this->input->post('state'),
                'latitude'=>$this->input->post('latitude'),
                'longitude'=>$this->input->post('longitude'),
            );
        }

        if($this->form_validation->run() == true && $rows=$this->company_model->edit_company($data,$company_id))
        {
            $this->session->set_flashdata('msg_success', 'Company details updated successfully.');            
            $data['template']='changePassword';
            $data['page']='Change Password';
            $data['title']='Change Password';
            $data['company']=$this->company_model->getCompanyDetailById($company_id);
            $data['states']=$this->login_model->getAllStates();
            $this->admin_layout($data);
        }
        else
        {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            if($_SESSION['company_id']===$company_id)
            {
                $data['template']='changePassword';
                $data['page']='Change Password';
                $data['title']='Change Password';
                $data['company']=$this->company_model->getCompanyDetailById($company_id);
                $data['states']=$this->login_model->getAllStates();
                $this->admin_layout($data);
            }
            else
            {
                $_SESSION['error']="You dont have permission.";
                redirect('login');
            }
        }    
    }


     public function request_demo(){
        $this->form_validation->set_rules('cname', 'Company Name','trim|required');

        if($this->input->post('email'))
        {
            $this->form_validation->set_rules('email', 'Email', 'valid_email');    
        }
        
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('name', 'Name','trim|required');

        $this->form_validation->set_rules('city', 'City','trim|required');
      /*  $this->form_validation->set_rules('g-recaptcha-response', 'Captcha', 'required');*/
        
        if ($this->form_validation->run() == true) {
        $data=array(
            'cname'=>$this->input->post('cname'),
            'name'=>$this->input->post('name'),
            'email'=>$this->input->post('email'),
            'mobile'=>$this->input->post('mobile'),
            'city'=>$this->input->post('city'),
            'created_date'=>date('Y-m-d H:i:s')

        );

         $leaddata=array(
            'lead_name'=>$data['cname']?$data['cname']:' ',
            'organization'=>$data['cname']?$data['cname']:' ',
            'company_name'=>$data['cname']?$data['cname']:' ',
            'address'=>' ',
            'city'=>$data['city']?$data['city']:' ',
            'contact_name'=>$data['name']?$data['name']:' ',
            'title'=>$data['cname']?$data['cname']:' ',
            'email'=>$data['email']?$data['email']:' ',
            'mobile'=>$data['mobile']?$data['mobile']:' ',
            'phone'=>$data['mobile']?$data['mobile']:' ',
            'facebook'=>' ',
            'notes'=>' ',
            'skype'=>' ',
            'twitter'=>' ',
            'lead_source_id'=>6

        );

            //$this->db2->insert('tbl_leads',$leaddata);
         
       
    

         
       
      if($this->login_model->add_request_for_demo($data)){
            $_SESSION['success']="Request for demo registered successfully.";

            if(!empty($data['email']))
            {
                 $mail=array(
                  'company_name'=>$this->input->post('cname'),
                  'email' => $this->input->post('email')
                 );
                 $this->login_model->send_demo_requst_email($mail);     
            }

            if(!empty($data['mobile']))
            {
                $this->login_model->sendsmsGET($data["mobile"],$this->login_model->demoMessage);
             }
             $this->sendToERP($leaddata);   
            redirect('request_demo_form');
        }else{
            $this->data['error'] = "Some error occured";
           
            $this->load->view('public/themes/default/request_demo');
        }
    }
        else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
           
            $this->load->view('public/themes/default/request_demo');
        }
        

    }

     public function request_demo_form(){
         /* $this->login_model->sendsmsGET("+917058597062",$this->login_model->demoMessage);
            echo " ".$this->login_model->demoMessage;die();*/
        $this->load->view('public/themes/default/request_demo');
     }

     public function demos()
     {
         # code...
        $data["demos"]=$this->login_model->getAllDemoRequests();

         $data['template'] = 'demo/demo_requests';
        $data['page'] = 'Demo requests';
        $data['title'] = 'Demo requests';
         $this->admin_layout($data);
        //$this->load->view('public/themes/default/demo/demo_requests',$data);
     }

     public function sendToERP($data)
     {
        // API URL
        //local
        //$url = 'http://localhost/lwerp/rest_api/lead_api/save_lead_ext';
        //prod
        $url = 'http://restowise.com/lwerp/rest_api/lead_api/save_lead_ext';

        // Create a new cURL resource
        $ch = curl_init($url);

       
        $payload = json_encode($data);

        // Attach encoded JSON string to the POST fields
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

        // Set the content type to application/json
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

        // Return response instead of outputting
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Execute the POST request
        $result = curl_exec($ch);
        $arr= json_decode($result);

        // Close cURL resource
        curl_close($ch);

        return  $arr;
     }
}