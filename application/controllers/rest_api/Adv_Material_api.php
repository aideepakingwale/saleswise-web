<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Adv_Material_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/adv_Material_model');
        $this->load->model('rest_api_models/customer_model_api');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->library('form_validation');
        $this->load->model('utils_model');


    }

    public function getMaterialsData()
    {
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');
        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $iscustomersFound = false;
            $isMaterialsFound = false;

            //get customers data
            $customers = $this->customer_model_api->getAllCustomers($company_id);

            if($customers){
                $data['customers'] = $customers;
                $iscustomersFound = true;
            }else{
                $iscustomersFound = false;
            }

            $materials = $this->adv_Material_model->getAllMaterials($salesman_id);

            if($materials){
                $data['materials'] = $materials;
                $isMaterialsFound = true;
            }else{
                $isMaterialsFound = false;
            }



            $response = array('success' => true, 'iscustomersFound' => $iscustomersFound, 'isMaterialsFound' => $isMaterialsFound , 'data' => $data, 'message' => (""));

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
        }

        echo json_encode($response);

    }


    public function addDistributionMaterials()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)) {

            $company_id = $this->input->post('company_id');
            $salesman_id = $this->input->post('salesman_id');

            //get products json from request
            $product_id = $this->input->post('materials');
            $json = json_decode($product_id);

            //print_r($json);die;

            //validate form input
            $this->form_validation->set_rules('customer_id', $this->lang->line("customer"), 'trim|required');
            $this->form_validation->set_rules('salesman_id', $this->lang->line("salesman_id"), 'required');


            if ($this->form_validation->run() == TRUE) {

                if ($this->adv_Material_model->addDiastributionMaterial($json, $salesman_id, $company_id)) {
                    $response = array('success' => true, 'message' => ("Successfully stored"));
                    echo json_encode($response);
                }

            } else {
                $response = array('success' => false, 'message' => ("You are not allowded to do that"));
                echo json_encode($response);
            }
        }

    }


}