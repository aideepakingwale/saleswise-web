<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class SalesmanCurrentLocation_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/salesmanCurrrentLocation_model');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('utils_model');
    }

    //store salesman route info
    public function updateSalesmanLocation(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $post_params = array('salesman_id' =>$this->input->post('salesman_id'),
                'latitude'=> $this->input->post('latitude'),
                'longitude' => $this->input->post('longitude'),
                'status' => $this->input->post('status'),);

            $saleman_id = $this->input->post('salesman_id');
            $company_id = $this->input->post('company_id');

            if($saleman_id != null){
                $result = $this->salesmanCurrrentLocation_model->addSalesmanCurrentLocation($post_params, $saleman_id, $company_id);
                if($result){
                    $response = array('success' => true, 'message' => ("Successfully stored"));
                }else{
                    $response = array('success' => false, 'message' => ("Something went wrong"));
                }
            }else{
                $response = array('success' => false, 'message' => ("Something went wrong"));
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

    //update current status
    //store salesman route info
    public function updateSalesmanStatus(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $saleman_id = $this->input->post('salesman_id');

            //$post_params = array('status'=> $this->input->post('status'));
            $post_params = array('salesman_id' =>$this->input->post('salesman_id'),
                //'latitude'=> $this->input->post('latitude'),
                //'longitude' => $this->input->post('longitude'),
                'status' => $this->input->post('status'),);

            if($saleman_id != null){
                $result = $this->salesmanCurrrentLocation_model->updateSalesmanStatus($post_params, $saleman_id);
                if($result){
                    $response = array('success' => true, 'message' => ("status updated Successfully"));
                }else{
                    $response = array('success' => false, 'message' => ("Something went wrong"));
                }
            }else{
                $response = array('success' => false, 'message' => ("Something went wrong"));
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


}