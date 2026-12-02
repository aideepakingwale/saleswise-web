<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class DeliveryPerson_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('rest_api_models/deliveryPerson_model');
        $this->load->model('utils_model');
        $this->load->model('rest_api_models/payment_model_api');
        $this->load->library('form_validation');

    }

    //get assigned sales order by delivery person id
    public function getAssignedSaleOrdersByPerson()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $salesman_id = $this->input->post('salesman_id');

            //get all list from sales table
            $sales_list = $this->deliveryPerson_model->getAssignedSaleOrdersByPersonId($salesman_id);
            $paymentArray = array();

            $message = '';
            if($sales_list){


                foreach($sales_list as $row)
                {
                    $isPaymentFound = false;
                    $result = $this->payment_model_api->getSalePayments($row->id);

                    if($result){
                        $isPaymentFound = true;
                        $payment = array('status' => $isPaymentFound,
                            'paymentList' => $result
                        );

                    }else{
                        $payment = array('status' => $isPaymentFound,
                            'paymentList' => $result
                        );
                    }

                    array_push($paymentArray, $payment);
                }

                $data['sales_list'] = $sales_list;
                $data['payment_list'] = $paymentArray;

                $message = 'sales found';
                $response = array('success' => true, 'data' => $data, 'message' => $message);
            }else{
                $message = 'No sale found';
                $response = array('success' => false, 'message' => $message);
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


}