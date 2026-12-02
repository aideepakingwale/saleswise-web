<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Salesman_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('rest_api_models/salesman_model_api');
        $this->load->model('utils_model');
    }

    public function getSalesmansData()
    {
        $company_id = $this->input->post('company_id');
        $admin_id = $this->input->post('admin_id');
        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $result = $this->salesman_model_api->getSalesmansRecordsByCompany($company_id);

            if($result){
                $data['salesmans'] = $result;
                $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
            }else{
                $response = array('success' => false, 'message' => ("Something went wrong"));
            }
            echo json_encode($response);

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


    public function getSalesmansCurrentLocation()
    {
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $admin_id = $this->input->post('admin_id');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $result = $this->salesman_model_api->getSalesmanLocation($salesman_id);

            if($result){
                $data['salesmans'] = $result;
                $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
            }else{
                $response = array('success' => false, 'message' => ("Salesman Not Logged in"));
            }
            echo json_encode($response);

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }




}