<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bit_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/bit_model_api');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('utils_model');

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if(!$this->authenticateUser_model->authenticateUser($username, $password)){
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }

    public function getBits()
    {
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');

        $result = $this->bit_model_api->getSalesmanBits($company_id, $salesman_id);

        if($result){
            $response = array('success' => true, 'data' => $result, 'message' => ("Successfully"));
        }else{
            $response = array('success' => false, 'message' => ("Something went wrong"));
        }
        echo json_encode($response);
    }


}