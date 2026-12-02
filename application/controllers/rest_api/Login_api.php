<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Login_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/functions');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('rest_api_models/user_model_api');
        $this->load->model('utils_model');

    }

    //get login details
    public function login_process(){

        $post_params = array('email' =>$this->input->post('email'),
            'password'=> md5($this->input->post('password'))/*,
            'usertype' => 'sales person'*/);

        $result = $this->functions->login_process($post_params);

        if($result){

            $company_details = $this->functions->getCompanyByID($result['company_id']);

            if($result['usertype'] === "sales person"){    //if sales person then check login status
                //check login status login_status
                if(1==1){    //not logged in
                    //update login status
                    
                       

                     //status array
                        $statusData = array(
                        'last_login'=> date('Y-m-d H:i:s'),
                        'login_status' => 1);    // 1 for logged in
                        $notification_id = $this->input->post('oneSignal_id');
                        if(!empty($notification_id))
                        {
                             //status array
                            $statusData['notification_id'] =$notification_id;    // 1 for logged in

                        }
                   
                    $this->user_model_api->updateLoginStatusData($statusData, $result['user_id'], $result['company_id']);
                    $response = array('success' => true, 'data' => $result, 'company_details' => $company_details, 'message' => ("Login Successfully"));

                }else{    //already logged in
                    $response = array('success' => false, 'message' => ("You are already logged into another device"));
                }
            }else{  
                 //id admin do not chek login status
                    $notification_id = $this->input->post('oneSignal_id');
                    if(!empty($notification_id))
                    {
                         $this->user_model_api->updateNotificationID($notification_id, $result['user_id']);
                    }
                $response = array('success' => true, 'data' => $result, 'company_details' => $company_details, 'message' => ("Login Successfully"));
            }

        }else{
            $response = array('success' => false, 'message' => ("Invalid Login Details"));
        }

        echo json_encode($response);

    }

    //store salesman route info 
    public function store_saleman_route(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $offlineRouteId = $this->input->post('offlineRouteId');
        $company_id = $this->input->post('company_id');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $post_params = array('salesman_id' =>$this->input->post('salesman_id'),
                //'route_date'=>  $date = date('Y-m-d H:i:s'),
                'route_date'=>  $this->input->post('route_date'),   //route_date
                'start_time'=>  $this->input->post('start_time'),
                'route_info' => $this->input->post('route_info'),
                'start_address' => $this->input->post('start_address'),
                'end_address' => $this->input->post('end_address'),
                'distance' => $this->input->post('distance'),
                );

            $result = $this->functions->add_salesman_route($post_params, $company_id);

            if($result){
                $response = array('success' => true, 'offlineRouteId' => $offlineRouteId , 'data' => $result, 'message' => ("Successfully stored"));
            }else{
                $response = array('success' => false, 'message' => ("Something went wrong"));
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


    //update login status
    public function updateLoginStatus(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $salesman_id = $this->input->post('salesman_id');
        $company_id = $this->input->post('company_id');

        //0 for not logged in
        //1 for lgged in

            //update login status
            //status array
        $statusData = array(
                'login_status' => 0);    // 0 for logged out


        if($this->user_model_api->updateLoginStatusData($statusData, $salesman_id, $company_id)){
            $response = array('success' => true,'message' => ("Log Out Successfully"));
        }else{
            $response = array('success' => false,'message' => ("Something went Wrong"));
        }

        echo json_encode($response);
    }


    //get login details
    public function forgot_pasword(){

        $post_params = array('email' =>$this->input->post('email'));

        $result = $this->functions->login_process($post_params);

        if($result)
        {
            $password = $this->generate_password();
            if($password)
            {
                if($this->db->update('lw_users',array('password'=>md5($password)),array('id'=>$result['user_id'])))
                {
                    $this->functions->forgot_password($result['email'],$password);

                    $response = array('success' => true, 'message' => ("Email sent Successfully"));
                }
            }
        }else{
            $response = array('success' => false, 'message' => ("Email is not resgistered with us."));
        }

        echo json_encode($response);

    }


    function generate_password( $length = 12, $special_chars = true, $extra_special_chars = false ) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        if ( $special_chars )
            $chars .= '!@#$%^&*()';
        if ( $extra_special_chars )
            $chars .= '-_ []{}<>~`+=,.;:/?|';

        $password = '';
        for ( $i = 0; $i < $length; $i++ ) {
            $password .= substr($chars, rand(0, strlen($chars) - 1), 1);
        }

        /**
         * Filters the randomly-generated password.
         *
         * @since 3.0.0
         *
         * @param string $password The generated password.
         */
        return $password;
    }


}
