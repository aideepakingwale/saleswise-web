<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Sales_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/sales_model');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('reports_model');
        $this->load->model('settings_model');
        $this->load->model('utils_model');
        $this->load->library('form_validation');
    }

    public function getAllSalesRecordsBySalesmanID()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $salesman_id = $this->input->post('salesman_id');
            $start_date = $this->input->post('start_date') ? date('Y-m-d 00:00:00',strtotime($this->input->post('start_date'))) : NULL;
            $end_date = $this->input->post('end_date') ? date('Y-m-d 23:59:59',strtotime($this->input->post('end_date'))) : NULL;
            $invoice_number = $this->input->post('invoice_number') ? $this->input->post('invoice_number') : NULL;
            $customer_id = $this->input->post('customer_id') ? $this->input->post('customer_id') : NULL;
            
            //get all list from sales table
            $sales_list = $this->sales_model->getAllSalesListBySalesmanID($salesman_id,$start_date,$end_date,$invoice_number,$customer_id);
            $message = '';
            if($sales_list){
                $data['sales_list'] = $sales_list;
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

    //get sales list with sales_items list to edit invoice
    public function getInvoiceDetailsByInvoiceId(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $invoice_id = $this->input->post('invoice_id');
            $salesman_id = $this->input->post('salesman_id');

            //$post_params = array('invoice_id'=> $invoice_id);
            $invoiceDetails = $this->sales_model->getSales($invoice_id);
            $invoiceItemsDetails = $this->sales_model->getSalesItemById($invoice_id);

            if($invoiceDetails && $invoiceItemsDetails){
                $data['invoiceDetails'] = $invoiceDetails;
                $data['invoiceItemsDetails'] = $invoiceItemsDetails;
                $message = 'sales found';
                $response = array('success' => true, 'data' => $data, 'message' => $message);
            }else{
                $response = array('success' => false, 'message' => "Something went wrong");
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

    //get all invoices by company id
    public function getAllSalesRecordsByCompanyID()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $company_id = $this->input->post('company_id');

            //get all list from sales table
            $sales_list = $this->sales_model->getAllSalesListByCompanyID($company_id);
            $message = '';
            if($sales_list){
                $data['sales_list'] = $sales_list;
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

    //update invoice delivery status
    public function UpdateInvoiceDeliveryStatus()
    {
        $invoice_id = $this->input->post('invoice_id');
        $user_id = $this->input->post('user_id');
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $sale_status = $this->input->post('sale_status');

        //authenticate user
        if($this->authenticateUser_model->authenticateUser($username, $password)){

            //update sales deliivery status 1- delivered : 0- pending 2-confirm, 3-ready to dispatch, 4-cancel
            $result = $this->sales_model->updateDeliveryStatus($invoice_id, $sale_status);
            if($result){
                $response = array('success' => true, 'message' => ("Status Updated Successfully"));
            }else{
                $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
        }
        echo json_encode($response);

    }

    //get all invoice of cutomers
    public function getAllSalesRecordsByCustomerID()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $admin_id = $this->input->post('admin_id');

        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $customer_id = $this->input->post('customer_id');

            //get all list from sales table
            $sales_list = $this->sales_model->getAllSalesListByCustomerID($customer_id,  $fromDate, $toDate);
            $message = '';
            if($sales_list){
                $data['sales_list'] = $sales_list;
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


    //get dashboard data in android
    public function getTotalSaleAndSaleTaxAmount()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $admin_id = $this->input->post('admin_id');
        $company_id = $this->input->post('company_id');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            //$sales_data = $this->sales_model->getChartData($company_id);
            $sales_data = $this->reports_model->getChartData($company_id);

            $message = '';
            if($sales_data){
                $data['sale_data'] = $sales_data;
                $message = 'sales data found';
                $response = array('success' => true, 'data' => $data, 'message' => $message);
            }else{
                $message = 'No sale data found';
                $response = array('success' => false, 'message' => $message);
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }



    //update invoice delivery status
    public function UpdateMultipleInvoiceDeliveryStatus()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');

        //authenticate user
        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $invoiceStatusArray = $this->input->post('invoiceStatusArray');
            $invoiceStatusJSONArray = json_decode($invoiceStatusArray);


            $resultArray = array();

            foreach ($invoiceStatusJSONArray as $invoiceStatus) {

                print_r($invoiceStatus);
            }
            die;

            foreach ($invoiceStatusJSONArray as $invoiceStatus) {

                print_r($invoiceStatus);die;

                //create array
                $status = false;
                $message = "";
                $invoice_id = 0;
                $delivery_status = 0;
                $returnResult = 0;


                //update sales deliivery status 1- delivered : 0- pending 2-confirm, 3-ready to dispatch, 4-cancel
                $resultRow = $this->sales_model->updateDeliveryStatus($invoiceStatus->invoice_id, $invoiceStatus->sale_status);

                if($resultRow){
                    $status = true;
                    $message =  "Status successfully updated";
                    $invoice_id = $invoiceStatus->invoice_id;
                    $delivery_status = $invoiceStatus->sale_status;
                    $returnResult = $resultRow;
                }

                $response = array('status' => $status,
                    'message' => $message ,
                    'invoice_id' => $invoice_id ,
                    'delivery_status' => $delivery_status ,
                    'returnResult' => $returnResult ,
                    );

                //push one cuystome to main array
                array_push($resultArray, $response);

            }

            $result = array('resultArray' => $resultArray);
            $response = array('success' => true, 'data' => $result, 'message' => ("Successfully updated"));


        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
        }
        echo json_encode($response);

    }

    public function generatrCSVBySaleId()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $sale_id = $this->input->post('sale_id');
            if($sale_id)
            {
                $id = explode(",",$sale_id);
                $filename = "sales.csv";
                header("Content-Description: File Transfer");
                header("Content-Disposition: attachment; filename=$filename");
                header("Content-Type: application/csv; ");
                $file = fopen('php://output', 'w');
                $header = array("Date","Invoice Number","Customer Name","Product Name","Quantity","Unit","Rate","Subtotal");
                fputcsv($file, $header);
                for($i=0;$i<sizeof($id);$i++)
                {   
                    $order = $this->settings_model->getSales($id[$i]);
                    $items = $this->settings_model->getSalesItemById($id[$i]);
                    for($j=0;$j<sizeof($items);$j++)
                    {   
                        if($j==0)
                        {
                            $data[]=array(
                                'date'=> date("d-m-Y",strtotime($order->date)),
                                'invoice_no'=>$order->invoice_number,
                                'invoice_no'=>$order->invoice_number,
                                'customer'=>$order->customer,
                                'product'=>$items[$j]->product_name,
                                'quantity'=>$items[$j]->quantity,
                                'unit'=>$items[$j]->items_unit,
                                'net_unit_price'=>$items[$j]->net_unit_price,
                                'subtotal'=>$items[$j]->subtotal,
                            );
                        }
                        else
                        {
                            $data[]=array(
                                'date'=>'',
                                'invoice_no'=>'',
                                'invoice_no'=>'',
                                'customer'=>'',
                                'product'=>$items[$j]->product_name,
                                'quantity'=>$items[$j]->quantity,
                                'unit'=>$items[$j]->items_unit,
                                'net_unit_price'=>$items[$j]->net_unit_price,
                                'subtotal'=>$items[$j]->subtotal,
                            );
                        }
                    }                
                }
                foreach ($data as $key=>$line)
                {
                    fputcsv($file,$line);
                }
                
                    fclose($file);
                    exit;
            }
            else
            {
                $response = array('error' => true,  'message' => ("Sale id required"));
            }
            
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

        public function getSalesmanTargetByMonthYearAndId()
    {
        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $this->form_validation->set_rules('salesman_id', 'Salesman Id','trim|required');
        $this->form_validation->set_rules('start_month_year', 'Start Month Year','trim|required');
        $this->form_validation->set_rules('end_month_year', 'End Month Year','trim|required');
        if ($this->form_validation->run() == true) 
        {

            if($this->authenticateUser_model->authenticateUser($username, $password))
            {
                $salesman_id = $this->input->post('salesman_id');
                $start_month_year = $this->input->post('start_month_year');
                $end_month_year = $this->input->post('end_month_year');
                $result=$this->sales_model->getSalesmanTargetByMonthYearAndId($salesman_id,$start_month_year,$end_month_year);
                if($result)
                {
                    $response = array('error' => false, 'data'=>$result);
                    echo json_encode($response);
                }
                else
                {
                    $response = array('error' => true, 'message' => ("Record not found"));
                    echo json_encode($response);
                }
            
            }else{
                $response = array('error' => true, 'message' => ("You are not allowded to do that"));
                echo json_encode($response);
            }
        }
        else
        {
            $response = array('error' => true, 'message' => ("Required parameters is missing!"));
            echo json_encode($response);
        }

    }



    

}