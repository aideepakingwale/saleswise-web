<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Profile_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/functions');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('utils_model');
    }


    public function getProfile()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $user_id = $this->input->post('saleman_id');

            $data['page_title']             =  ("Profile");

            $profile_data = $this->functions->getProfileData($user_id);

            // print_r($profile_data);die;

            //$profile_arr['customer_care'] 		    = array("key" => ("Customer Care"), "value" => '', "field_name" => "customer care");

            if($profile_data) {

                $profile_arr['id'] 		            = array("key" => ("Id"), "value" => $profile_data->user_id, "field_name" => "id");
                $profile_arr['company_id'] 		    = array("key" => ("Company Id"), "value" => $profile_data->user_company_id, "field_name" => "company id");
                $profile_arr['fname'] 		        = array("key" => ("First Name"), "value" => $profile_data->user_fname, "field_name" => "fname");
                $profile_arr['lname'] 		        = array("key" => ("Last Name"), "value" => $profile_data->user_lname, "field_name" => "lname");
                $profile_arr['usertype'] 		    = array("key" => ("User Type"), "value" => $profile_data->user_usertype, "field_name" => "usertype");
                $profile_arr['aadhar_no'] 		    = array("key" => ("Aadhar Number"), "value" => $profile_data->user_aadhar_no, "field_name" => "aadhar_no");
                $profile_arr['city'] 		        = array("key" => ("City"), "value" => $profile_data->user_city, "field_name" => "city");
                //$profile_arr['pincode'] 		    = array("key" => ("Pincode"), "value" => $profile_data->pincode, "field_name" => "pincode");
                $profile_arr['pan_no'] 		        = array("key" => ("Pan No"), "value" => $profile_data->user_pan_no, "field_name" => "pan_no");
                $profile_arr['username'] 		    = array("key" => ("Username"), "value" => $profile_data->user_username, "field_name" => "username");
                $profile_arr['company_name'] 		= array("key" => ("Company Name"), "value" => $profile_data->comp_company_name, "field_name" => "company_name");
                $profile_arr['address'] 		    = array("key" => ("Address"), "value" => $profile_data->user_address, "field_name" => "address");
                $profile_arr['email'] 		        = array("key" => ("Email"), "value" => $profile_data->user_email, "field_name" => "email");
                $profile_arr['dob'] 		        = array("key" => ("DOB"), "value" => $profile_data->user_dob, "field_name" => "dob");
                $profile_arr['mobile'] 		        = array("key" => ("Phone"), "value" => $profile_data->user_mobile, "field_name" => "mobile");


                $data['profile'] = $profile_arr;

                $extra_arr['profile_edit_title'] = ("Edit Profile");
                $extra_arr['send_data_btn'] = ("Submit");
                $extra_arr['cancel_data_btn'] = ("Cancel");


                $data['extra_text']                 = $extra_arr;


                $response = array('success' => true, 'data' => $data, 'message' => (""));

            }else {
                $response = array('success' => false, 'data' => '', 'message' => ("No data Found"));
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }


    public function updateProfile()
    {
        //lastname=person&pan_no=SD&dob=1993-10-11&company_id=4&mobile=9096230024&
        //email=piyushjangle10@gmail.com&salesman_id=12&firstname=sales&aadhar_no=123

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $user_id = $this->input->post('saleman_id');
            $company_id = $this->input->post('company_id');

            $post_params = array(
                'fname' => $this->input->post('fname'),
                'lname' => $this->input->post('lname'),
                'dob' => $this->input->post('dob'),
                'email' => $this->input->post('email'),
                'mobile' => $this->input->post('mobile'),
                'address' => $this->input->post('address'),
                'aadhar_no' => $this->input->post('aadhar_no'),
                'pan_no' => $this->input->post('pan_no'),
                'status'=>'active',

            );

            $if_updated = $this->functions->updateSalesmanProfile($post_params, $user_id, $company_id);
            //print_r($post_params);die;

            if($if_updated){
                $response = array('success' => true, 'data' => $if_updated, 'message' => ("Updated successfully"));
            }else {
                $response = array('success' => false, 'data' => '', 'message' => ("Unknown error occured"));
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }


    public function resetPassword()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $salesman_id = $this->input->post('salesman_id');
        $company_id = $this->input->post('company_id');


        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $old_pass		= ($this->input->post('old_pass')) 				? trim($this->input->post('old_pass')) : '';
            $new_pass		= ($this->input->post('new_pass')) 			    ? trim($this->input->post('new_pass')) : '';
            $new_pass_con	= ($this->input->post('new_pass_con')) 			? trim($this->input->post('new_pass_con')) : '';

            if( $old_pass == "" )
            {
                $response = array( 'success' => false, 'data' => '' , 'message' => ("Please enter current password") );
                echo json_encode($response);
            }
            if( $new_pass == "" )
            {
                $response = array( 'success' => false, 'data' => '' , 'message' => ("Please enter new password") );
                echo json_encode($response);
            }

            if( $new_pass != $new_pass_con )
            {
                $response = array( 'success' => false, 'data' => '' , 'message' => ("Password confirm password mismatched"));
                echo json_encode($response);
            }

            $post_params = array(
                'password' => md5($new_pass),
            );

            $getOldPsw = $this->functions->checkOldPass($salesman_id, md5($old_pass));

            if($getOldPsw){
                //update password
                $if_updated = $this->functions->updateSalesmanProfile($post_params, $salesman_id, $company_id);

                if($if_updated){

                    $profile_data = $this->functions->getProfileData($salesman_id);

                    $response = array( 'success' => true, 'data' => $profile_data , 'message' => ("Password successfully chnaged"));
                    echo json_encode($response);
                }else{
                    $response = array( 'success' => false, 'data' => '' , 'message' => ("Something went wrong"));
                    echo json_encode($response);
                }

            }else{

                $response = array( 'success' => false, 'data' => '' , 'message' => ("Invalid old password"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }



}

?>