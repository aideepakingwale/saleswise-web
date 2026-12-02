<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Company_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/functions');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('utils_model');

    }

    public function getCompanyDetails()
    {
        $company_id = $this->input->post('company_id');

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $company_details = $this->functions->getCompanyByID($company_id);   // details

            if($company_details){
                $company_arr['id'] 		            = array("key" => ("Id"), "value" => $company_details->id, "field_name" => "id");
                $company_arr['company_name'] 		= array("key" => ("Company Name"), "value" => $company_details->company_name, "field_name" => "company_name");
                $company_arr['gst_number'] 		    = array("key" => ("GST Number"), "value" => $company_details->gst_number, "field_name" => "gst_number");
                $company_arr['fssai_number'] 		= array("key" => ("FSSAI Number"), "value" => $company_details->fssai_number, "field_name" => "fssai_number");
                $company_arr['email'] 		        = array("key" => ("Email"), "value" => $company_details->email, "field_name" => "email");
                $company_arr['mobile'] 		        = array("key" => ("Contact Number"), "value" => $company_details->mobile, "field_name" => "mobile");
                $company_arr['address'] 		    = array("key" => ("Address"), "value" => $company_details->address, "field_name" => "address");
                $company_arr['city'] 		        = array("key" => ("City"), "value" => $company_details->city, "field_name" => "city");
                $company_arr['state'] 		        = array("key" => ("State"), "value" => $company_details->state, "field_name" => "state");

                $data['company_details'] = $company_arr;

                // print_r($company_details);die;
                $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
                echo json_encode($response);
            }else{
                $response = array('success' => false, 'message' => ("Something went wrong"));
                echo json_encode($response);
            }
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


}