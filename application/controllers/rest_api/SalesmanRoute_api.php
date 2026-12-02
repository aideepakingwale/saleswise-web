<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class SalesmanRoute_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/salesmanRoutes_model_api');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('utils_model');

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if(!$this->authenticateUser_model->authenticateUser($username, $password)){
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }

    public function getSalesmanRoutes()
    {
        //$company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $page = $this->input->post('page');
        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        $startLimit = ($page - 1)* 10;
        //$startLimit = $startLimit * 10;
        $lastLimit = $page * 10;

        if($this->authenticateUser_model->authenticateUser($username, $password)){    //'2018-09-06 00:00:01' AND route_date <= '2018-09-06 11:59:59'
            $routes = $this->salesmanRoutes_model_api->getSalesmanRoutes($salesman_id, $startLimit, $lastLimit, $fromDate, $toDate);   // details

            if($routes){
                $data['routes'] = $routes;
                $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
                echo json_encode($response);
            }else{
                $response = array('success' => false, 'message' => ("No Routes found"));
                echo json_encode($response);
            }
           // print_r($routes);die;

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }


}