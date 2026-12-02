<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Products_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/product_model_api');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->library('form_validation');
        $this->load->model('utils_model');
    }

    public function getProductsSyncedsData()
    {
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $lastUpdatedDate = $this->input->post('last_updated_date');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $isProductsFound = false;
            $isCategoryFound = false;

            //get products data
            $products = $this->product_model_api->getSYNCEDProductsList($company_id, $lastUpdatedDate);

            $categories = $this->product_model_api->getSubCategories($company_id);

            if($products){
                $data['products'] = $products;
                $isProductsFound = true;
            }else{
                $isProductsFound = false;
            }


            if($categories){
                $data['categories'] = $categories;
                $isCategoryFound = true;
            }

            $response = array('success' => true, 'isProductsFound' => $isProductsFound, 'isCategoryFound' => $isCategoryFound , 'data' => $data, 'message' => (""));

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
        }

        echo json_encode($response);

    }

}