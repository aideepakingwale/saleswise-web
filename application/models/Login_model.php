<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model
{
    public  $demoMessage='
        <html>
            <head>
                <title>Welcome to LwSalesWise!</title>
            </head>
            <body>
        <h1>Thank you for your demo request.</h1>
        
        <p>We’ve received your request for a demo of SalesWise system. The team should be getting in touch with you shortly, typically within next 24 hours.</p>
        </body>
    </html>';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('marketing_model');
        $this->load->model('products_model');
    }

    public function getcompany($id)
    {
         $q= $this->db->get_where('company',array('id'=>$id));
         if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data= $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function login_process($data){

        $row= $this->db->get_where('lw_users',$data);
        if($row->num_rows()>0){
            if($row->row()->usertype =='customer admin')
            {
                $company=$this->getcompany($row->row()->company_id);
                if($company['status']=='active')
                {
                    $_SESSION['user_id']=$row->row()->id;
                    $_SESSION['user_name']=$row->row()->fname;
                    $_SESSION['company_id']=$row->row()->company_id;
                    $_SESSION['usertype']=$row->row()->usertype;
                    $_SESSION['email']=$row->row()->email;
                    $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$login,Utils_model::$sign_in);
                    //  $_SESSION['success']="Login Successfully";
                    return true;
                }else
                {
                    $_SESSION['error']="Company is not active";
                    return false;
                }
            }elseif($row->row()->usertype =='super admin')
            {
                $_SESSION['user_id']=$row->row()->id;
                $_SESSION['user_name']=$row->row()->fname;
                $_SESSION['company_id']=$row->row()->company_id;
                $_SESSION['usertype']=$row->row()->usertype;
                $_SESSION['email']=$row->row()->email;
                    //  $_SESSION['success']="Login Successfully";
                return true;
            }
            else
            {
                $_SESSION['error']="You dont have permission";
                return false;
            }
        }else{

            $_SESSION['error']="Username or Password Incorrect or user inactive";
            return false;

        }
    }

    

    public function add_company($data,$user){


        $query= $this->db->get_where('lw_company',$data);
        if($query->num_rows()>0){

            $_SESSION['error']="Company Name already exists.";
            return false;
        }else{
            $this->db->insert('lw_company',$data);
            $insert_id=$this->db->insert_id();
            $user['company_id']=$insert_id;
            if($insert_id){
                $this->db->insert('lw_users',$user);

                 $defaultCats = array('sample','leaflet','poster','dangler' );
            $unit = $this->products_model->getUnitByCodeForCompany('Pcs',$insert_id);
            foreach ($defaultCats as $key) {
                # code...
                $this->marketing_model->checkMarketingMaterialByCompany($key,$unit,$insert_id);
               
            } 
            }
            $_SESSION['success']="Company Register Successfully.";
            return true;
        }

    }
    public function forgot_password($to){

        $old_password_check=$this->db->query("select * from users where email='$to'")->row();
        if(count($old_password_check)>=1) {
            $subject = "Forgot Password For CCPT Sms";
            $from = 'logicowise@gmail.com';
            $body = 'Hi,' . $old_password_check->username;
            $body .= '<br/> <br/>Your Username is : ' . $old_password_check->username;
            $body .= '<br><br>Your Password is : ' . $old_password_check->password . '<br><br>';
            $headers = "From: " . strip_tags($from) . "\r\n";
            $headers .= "Reply-To: " . strip_tags($from) . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
            mail($to, $subject, $body, $headers);
            $_SESSION['success'] = 'Password Has been sent your email address';
            return true;
        }else{
            $_SESSION['error']='Incorrect Email Id.';
            return false;
        }
    }

    public function getAllStates(){
        $q = $this->db->get('states');

        if ($q->num_rows() > 0) {
            return $q->result();
        }
    }

    public function getStateById($id){
        $sql=$this->db->get_where('states',array('tinnumber'=>$id));
        if($sql->num_rows()>0){

            return $sql->row()->statename;
        }
        return false;

    }

    public function getAllPlans(){
        $q = $this->db->get_where('plan',array('status'=>'active'));

        if ($q->num_rows() > 0) {
            return $q->result();
        }
    }
      public function getuserdata($id)
    {
        $q = $this->db->get_where('users',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data= $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function send_email($data)
    {
        $this->load->library('email');
        $user=$this->getuserdata('1');
        $message1='
        <html>
            <head>
                <title>Welcome to LwSalesWise!</title>
            </head>
            <body>
        <h1>Thank you for joining LwSalesWise!</h1>
        <h2>Following are the credentials for the <a href="'.base_url().'" target="_blank">LwSalesWise</a></h2>
        <table cellspacing="0" style="border: 2px dashed #FB4314; width: 300px; height: 200px;">
            <tr>
                <th>Company Name:</th><td>'.$data['company_name'].'</td>
            </tr>
            <tr style="background-color: #e0e0e0;">
                <th>Email:</th><td>'.$data['email'].'</td>
            </tr>
            
            <tr>
                <th>Password:</th><td>'.$data['password'].'</td>
            </tr>
            </table>
        </body>
    </html>';
    if($data['email']!=''){
        $to = $data['email'];
        $from= $user->email;
        $subject = 'Company registration completed';
        $message = $message1;
        $headers = "From:".$user->fname.' '.$user->lname."<".$user->email.">"."\r\n" .
                    "MIME-Version: 1.0" . "\r\n" .
                 "Content-type:text/html;charset=UTF-8" . "\r\n";
        $this->email->to($to);
        $this->email->from($from);
        $this->email->subject($subject);
        $this->email->message($message);
        $this->email->send();
              //mail($to,$subject,$message,$headers);
    }
    return true;
    }

    public function checkOldPass($id,$old_password)
    {
        $this->db->where('email', $_SESSION['email']);
        $this->db->where('id', $id);
        $this->db->where('password', $old_password);
        $query = $this->db->get('users');
        if($query->num_rows() > 0)
            return 1;
        else
            return 0;
    }

    public function changePassword($id,$data)
    {
        $this->db->where('id', $id);
        $this->db->update('users', $data);
        $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$login,Utils_model::$change_password);
        return true;
    }

    public function ForgotPassword($email)
    {
        $this->db->select('email');
        $this->db->from('users'); 
        $this->db->where('email', $email); 
        $query=$this->db->get();
        return $query->row_array();
    }

     public function sendpassword($data)
    {
        $this->load->library('email');
        $email = $data['email'];
        $query1=$this->db->query("SELECT *  from lw_users where email = '".$email."' ");
        $row=$query1->result_array();
        if ($query1->num_rows()>0)
        {
            $passwordplain = "";
            $passwordplain  = $this->generate_password();
            
            $newpass['password'] = md5($passwordplain);
            $this->db->where('email', $email);
            $this->db->update('users', $newpass);
            
            $subject = "Forgot Password For Saleswise";
            $to =$email;
            $from = 'logicowise@gmail.com';
            $body = 'Hi,' . $row[0]['fname'].' '.$row[0]['lname'];
            $body .= '<br/> <br/>Your Email is : ' . $email;
            $body .= '<br><br>Your Password is : ' . $passwordplain . '<br><br>';
            $headers = "From: " . strip_tags($from) . "\r\n";
            $headers .= "Reply-To: " . strip_tags($from) . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
            
            if (!mail($to, $subject, $body, $headers)) {
                $_SESSION['error']='Failed to send password, please try again!';
            } else {
                    $_SESSION['success']='Password sent to your email..!';
            }
            redirect('login','refresh');        
        }
        else
        {  
            $_SESSION['error']='Email not found try again!';
            redirect('login');
        }
    }
        
    function generate_password( $length = 12, $special_chars = true, $extra_special_chars = false ) 
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        if ( $special_chars )
            $chars .= '!@#$%^&*()';
        if ( $extra_special_chars )
            $chars .= '-_ []{}<>~`+=,.;:/?|';
            $password = ''; 
        for ( $i = 0; $i < $length; $i++ ) 
        {
            $password .= substr($chars, rand(0, strlen($chars) - 1), 1);
            
        }
        return $password;
    }

     public function add_request_for_demo($data){

            $this->db->insert('lw_demo_requests',$data);
             $insert_id=$this->db->insert_id();
            $user['company_id']=$insert_id;
            if($insert_id){
                $this->db->insert('lw_users',$user);
            }
            $_SESSION['success']="Request for demo registered successfully.";
            return true;
    }

    public function getAllDemoRequests()
    {
       
            $this->db->select("*", FALSE)
            ->from("lw_demo_requests");
       
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

      public function send_demo_requst_email($data)
    {
        $this->load->library('email');
        $user=$this->getuserdata('1');
        $message1='
        <html>
            <head>
                <title>Welcome to LwSalesWise!</title>
            </head>
            <body>
        <h1>Thank you for your demo request.</h1>
        
        <p>We’ve received your request for a demo of SalesWise system. The team should be getting in touch with you shortly, typically within next 24 hours.</p>
        </body>
    </html>';
    if($data['email']!=''){
        $to = $data['email'];
        $from= $user->email;
        $subject = 'Demo request';
        $message = $message1;
        $headers = "From:".$user->fname.' '.$user->lname."<".$user->email.">"."\r\n" .
                    "MIME-Version: 1.0" . "\r\n" .
                 "Content-type:text/html;charset=UTF-8" . "\r\n";
        $this->email->to($to);
        $this->email->from($from);
        $this->email->subject($subject);
        $this->email->message($message);
        $this->email->send();
              //mail($to,$subject,$message,$headers);
    }
}


    public function sendsmsGET($mobileNumber,$otpMessage)
    {
        
        // Account details
        //return true;
        $username = 'restowise'; //  logicowise //afmsolar
        $password = 'Lwresto';//  naN4UO // 5cdea5
        // Message details
        $senderid = 'LWREST'; // LOGICO // AFMSLR
        $type = '1';
        $product = '1';
        $number = $mobileNumber;
        $message = $otpMessage;
        $template="lwdemo";



        // API credentials
        $credentials = 'username='. $username . '&password='. $password;
        // prepare data for GET request
        $data = '&sender='. $senderid .'&template='. $template. '&mobile='. $number .'&type='. $type. '&product='. $product .'&message='. urlencode($message);
        // make url to post using cURL
        $url = 'http://makemysms.in/api/sendsms.php?'. $credentials . $data;


        // Configure cURL options
        $options = array (CURLOPT_RETURNTRANSFER => true , // return web page
            CURLOPT_HEADER => false , // don't return headers
            CURLOPT_FOLLOWLOCATION => false , // follow redirects
            CURLOPT_ENCODING => "" , // handle compressed
            CURLOPT_USERAGENT => "test" , // who am i
            CURLOPT_AUTOREFERER => true , // set referer on redirect
            CURLOPT_CONNECTTIMEOUT => 120 , // timeout on connect
            CURLOPT_TIMEOUT => 120 , // timeout on response
            CURLOPT_MAXREDIRS => 10 ); // stop after 10 redirects

        // Send the GET request with cURL
        $ch = curl_init ( $url );
        curl_setopt_array ( $ch, $options );
        $content = curl_exec ( $ch );
        $err = curl_errno ( $ch );
        $errmsg = curl_error ( $ch );
        $header = curl_getinfo ( $ch );
        $httpCode = curl_getinfo ( $ch, CURLINFO_HTTP_CODE );
        curl_close ( $ch );

        // Receive response
        $header [ 'errno' ] = $err;
        $header [ 'errmsg' ] = $errmsg;
        $header [ 'content' ] = $content;

        $json = json_decode($content, true);


       // echo " ".json_encode($json);die();
        if($json['code'] == 201){
            return true;
        }else{
            return false;
        }        
    }


}