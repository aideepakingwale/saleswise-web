<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Payment_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/payment_model_api');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('settings_model');
        $this->load->model('utils_model');

    }

    public function addPayment()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $sale_id = $this->input->post('sale_id');
        $admin_id = $this->input->post('admin_id');
        $company_id = $this->input->post('company_id');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $date = date('Y-m-d H:i:s');

            $payment = array(
                'date' => $date,
                'sale_id' => $this->input->post('sale_id'),
                'reference_no' => $this->input->post('reference_no') ? $this->input->post('reference_no') : $this->settings_model->getReference('pay', $sale_id),
                'amount' => $this->input->post('amount-paid'),
                'paid_by' => $this->input->post('paid_by'),
                'cheque_no' => $this->input->post('cheque_no'),
                'cc_no' => $this->input->post('paid_by') == 'gift_card' ? $this->input->post('gift_card_no') : $this->input->post('pcc_no'),
                'cc_holder' => $this->input->post('pcc_holder'),
                'cc_month' => $this->input->post('pcc_month'),
                'cc_year' => $this->input->post('pcc_year'),
                'cc_type' => $this->input->post('pcc_type'),
                'note' => $this->input->post('note'),
                'created_by' => $admin_id,
                'type' => 'received',
                'company_id' => $company_id,
            );

            if($this->settings_model->addPayment11($payment)){
                $response = array('success' => true, 'message' => ("Payment Added Successfully"));
            }else{
                $response = array('success' => false, 'message' => ("Something went wrong"));
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }

    public function getPaymentsAgainstInvoice()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $admin_id = $this->input->post('admin_id');
        $sale_id = $this->input->post('sale_id');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $result = $this->payment_model_api->getSalePayments($sale_id);

            if($result){
                $data['payments'] = $result;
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


    public function addMultiplePayment()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');


        if($this->authenticateUser_model->authenticateUser($username, $password)){


            //get products json from request
            $paymentsArray = $this->input->post('paymentsArray');
            $paymentJSONArray = json_decode($paymentsArray);

            $salesman_id = $this->input->post('salesman_id');
            $company_id = $this->input->post('company_id');

            $insertedPayments = array();


            foreach ($paymentJSONArray as $payment) {

                $payment1 = array(
                    'date' => $payment->date,
                    'sale_id' => $payment->sale_id,
                    'reference_no' => $payment->reference_no ? $payment->reference_no : $this->settings_model->getReference('pay', $payment->sale_id),
                    'amount' => $payment->amount_paid,
                    'paid_by' => $payment->paid_by,
                    'cheque_no' => $payment->cheque_no,
                    'cc_no' => $payment->paid_by == 'gift_card' ? $payment->gift_card_no : $payment->pcc_no,
                    'cc_holder' => $payment->pcc_holder,
                    'cc_month' => $payment->pcc_month,
                    'cc_year' => $payment->pcc_year,
                    'cc_type' => $payment->pcc_type,
                    'note' => $payment->note,
                    'created_by' => $payment->admin_id,
                    'type' => 'received',
                    'company_id' => $payment->company_id,
                );

                //create array

                $status = false;
                $message = "";
                $serverSaleId = 0;
                $offlinePaymentId = 0;

                if($this->settings_model->addPayment11($payment1)){

                    $status = true;
                    $message =  "Payments details added successfully.";
                    $serverSaleId = $payment->sale_id;
                    $offlinePaymentId = $payment->offlinePaymentPKID;
                }else{
                    $status = false;
                    $message =  "Something went wrong";
                }

                $response = array('status' => $status,
                    'serverSaleId' => $serverSaleId,
                    'offlinePaymentId' => $offlinePaymentId,
                    'message'=>$message    );

                //push one cuystome to main array
                array_push($insertedPayments, $response);

            }

            $result = array('insertedPayments' => $insertedPayments);
            $response = array('success' => true, 'data' => $result, 'message' => ("Successfully updated"));

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }



}