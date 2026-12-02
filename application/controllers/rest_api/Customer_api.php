<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Customer_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/functions');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('rest_api_models/customer_model_api');
        $this->load->model('rest_api_models/salesman_model_api');
        $this->load->model('utils_model');
        $this->load->library('form_validation');

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        if(!$this->authenticateUser_model->authenticateUser($username, $password)){
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }

    //get customers by bit id
    public function getCustomers()
    {
        $company_id = $this->input->post('company_id');

        $salesman_todays_bit_id = $this->input->post('salesman_todays_bit_id');     //get salesman bit id

        //get custoemrs by bit id
        $query = $this->db->get_where('customers',array('company_id' => $company_id , 'bit_id' =>$salesman_todays_bit_id));

        if ($query->num_rows() > 0) {
            foreach (($query->result()) as $row) {
                $data[] = $row;
            }
            $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
        }else{
            $response = array('success' => false, 'data' => '', 'message' => ("No Customers Found"));
        }

        echo json_encode($response);

    }

    //get customers by company id
    public function getCustomersByCompanyId()
    {
        $company_id = $this->input->post('company_id');

        $result = $this->customer_model_api->getAllCustomers($company_id);

        if($result){
            $data['customers'] = $result;
            $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
        }else{
            $response = array('success' => false, 'message' => ("No Customers Found"));
        }

        echo json_encode($response);

    }

    public function addCustomer(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){



            $this->form_validation->set_rules('person_name', 'Name','trim|required');
            $this->form_validation->set_rules('business', 'Business','trim|required');
            $this->form_validation->set_rules('gst_no', 'GST_NO','trim|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');
            $this->form_validation->set_rules('fssai_no', 'FSSAI_NO','trim|min_length[14]|max_length[14]');
            $this->form_validation->set_rules('cust_email', 'Email', 'valid_email|is_unique[lw_customers.email]');
            $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
            $this->form_validation->set_rules('address','Address' ,'trim|required');

            $salesman_id = $this->input->post('salesman_id');
            $company_id = $this->input->post('company_id');
            $cust_offline_id = $this->input->post('cust_offline_id');

            //$group_name=$this->settings_model->getCustomerGroupByID($this->input->post('group_name'));

            if ($this->form_validation->run() == true) {

                $data = array(
                    //'customer_group_id' => $this->input->post('group_name'),
                    //'customer_group_name' => $group_name ? $group_name->name : '',
                    'name' => $this->input->post('person_name'),
                    'vat_no' => $this->input->post('gst_no'),
                    'fssai_no' => $this->input->post('fssai_no'),
                    'email' => $this->input->post('cust_email'),
                    'phone' => $this->input->post('mobile'),
                    'address' => $this->input->post('address'),
                    'postal_code' => $this->input->post('pin'),
                    'city' => $this->input->post('city'),
                    'state' => $this->input->post('state'),
                    'company_id'=> $company_id,
                    'latitude'=> $this->input->post('latitude'),
                    'longitude'=> $this->input->post('longitude'),
                    'business_name' => $this->input->post('business'),
                    'bit_id' => $this->input->post('area'),
                    'last_updated_date' => date('Y-m-d H:i:s'),
                    'updated_by' => $salesman_id,
                );


                //check for customers liit wrt plan of company selected
                $customersInPlan = $this->customer_model_api->getnoOfCustomersInPlan($company_id);
                $countOfCustInCompany = $this->customer_model_api->getNoOfCustomerInCompany($company_id);

                $response = array('success' => false, 'message' => ("Something went wrong"));

                if ($customersInPlan > $countOfCustInCompany || $countOfCustInCompany==0) {   //if customers in plan are greater than companies customers

                    //check for customer exists or not
                    if(!$this->customer_model_api->isCustomerExists($data)){  //if not exists then

                        $rows=$this->customer_model_api->add_customer($data, $company_id, $salesman_id);
                        if($rows){
                            $response = array('success' => true, 'cust_offline_id' => $cust_offline_id, 'data' => $rows, 'message' => ("Customer details added successfully."));
                        }else{
                            $response = array('success' => false, 'message' => ("Something went wrong"));
                        }

                    }else{  // if exists
                        $response = array('success' => false, 'message' => ("Customer already exists"));
                    }

                }else{   // limit exceeded in plan
                    $response = array('success' => false, 'message' => ("You can not add more customers. To add more more customers 
                                      please upgrade your plan."));
                }

            }else{
                $response = array('success' => false, 'message' => (validation_errors()));
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
        }

        echo json_encode($response);


    }


    //add multiple customers in json arrays
    public function addCustomerJSONArray(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            //get products json from request
            $customerArray = $this->input->post('custArray');
            $custJSONArray = json_decode($customerArray);

            $salesman_id = $this->input->post('salesman_id');
            $company_id = $this->input->post('company_id');


            $insertedustomers = array();

            foreach ($custJSONArray as $newCust) {

                $data = array(
                    //'customer_group_id' => $this->input->post('group_name'),
                    //'customer_group_name' => $group_name ? $group_name->name : '',
                    'name' => $newCust->person_name,
                    'vat_no' => $newCust->gst_no,
                    'fssai_no' => $newCust->fssai_no,
                    'email' => $newCust->cust_email,
                    'phone' => $newCust->mobile,
                    'address' => $newCust->address,
                    'postal_code' => $newCust->pin,
                    'city' => $newCust->city,
                    'state' => $newCust->state,
                    'company_id'=> $company_id,
                    'latitude'=> $newCust->latitude,
                    'longitude'=> $newCust->longitude,
                    'business_name' => $newCust->business,
                    'bit_id' => $newCust->area,
                    'last_updated_date' => date('Y-m-d H:i:s'),
                    'updated_by' => $salesman_id,
                );

                $cust_offline_id = $newCust->cust_offline_id;

                //check for customers liit wrt plan of company selected
                $customersInPlan = $this->customer_model_api->getnoOfCustomersInPlan($company_id);
                $countOfCustInCompany = $this->customer_model_api->getNoOfCustomerInCompany($company_id);

                //create array
                $status = false;
                $message = "";
                $custServerId = 0;


                if ($customersInPlan > $countOfCustInCompany || $customersInPlan==0) {   //if customers in plan are greater than companies customers

                    //check for customer exists or not
                    if(!$this->customer_model_api->isCustomerExists($data)){  //if not exists then

                        $rows=$this->customer_model_api->add_customer($data, $company_id, $salesman_id);
                        if($rows){
                            $status = true;
                            $message =  "Customer details added successfully.";
                            $custServerId = $rows;
                        }else{
                            $status = false;
                            $message =  "Something went wrong";

                        }

                    }else{  // if exists
                        $status = false;
                        $message =  "Customer already exists";
                    }

                }else{   // limit exceeded in plan
                    $status = false;
                    $message =  "You can not add more customers. To add more more customers 
                                      please upgrade your plan.";

                }

                $response = array('status' => $status,
                                   'custServerId' => $custServerId,
                                   'cust_offline_id' => $cust_offline_id ,
                                    'message'=>$message    );

                //push one cuystome to main array
                array_push($insertedustomers, $response);
            }

            $result = array('insertedustomers' => $insertedustomers);
            $response = array('success' => true, 'data' => $result, 'message' => ("Successfully updated"));
            //$invoice='{"Customer":"'.$customer.'","Product":"'.json_encode($product).'","subtotal":"'.$grand_total.'"}';
            echo json_encode($response);

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);

        }



    }

    public function addStoreDisplayDetails()
    {
        date_default_timezone_set('Asia/Kolkata');
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');


        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $lat = $this->input->post('lat');
        $lng = $this->input->post('lng');
        $note = $this->input->post('note');
        $is_file_attached = $this->input->post('is_file_attached');
        $customer = $this->input->post('customer');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $act_file_path = "";

            if($is_file_attached == '1'){

                $file_path = "assets/store_displays/".$salesman_id."/";

                if (!is_dir($file_path)) {
                    mkdir($file_path, 0777, TRUE);
                }

               

            }

                $data = array(
                    'date'    => date('Y-m-d H:i:s'),
                    'salesman_id'       => $salesman_id,
                    'customer_id'    => $customer,
                    'lat'    => $lat,
                    'lng'    => $lng,
                    'note'    => $note,
                    'company_id'    => $company_id,
                );

                $result = $this->salesman_model_api->addDisplayDetails($data);

                if($result){

                    if($is_file_attached == '1'){
                     $act_file_path = $file_path . "exp".$result.".png";

                     move_uploaded_file($_FILES['file']['tmp_name'], $act_file_path);
                     $imgData = array('attchment'    => $act_file_path);
                     $this->db->where('id',$result);
                     $this->db->update('lw_salesman_store_displays',$imgData);
                        }
                    $response = array('success' => true, 'data' => $result, 'message' => ("Successfully"));
                }else{
                    $response = array('success' => false, 'message' => ("Something went wrong"));
                }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
        }

        echo json_encode($response);

    }


     //get expense by salsman id
    public function getAllDisplaysBySalesman()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');

        $page = $this->input->post('page');
        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        $startLimit = ($page - 1)* 10;
        //$startLimit = $startLimit * 10;
        $lastLimit = $page * 10;



        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $exp_list = $this->salesman_model_api->getDisplaysBySalesmanID($salesman_id, $startLimit, $lastLimit, $fromDate, $toDate);

            if($exp_list){
                $data['display_list'] = $exp_list;

                

                $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
                echo json_encode($response);
            }else{
                $response = array('success' => false, 'message' => ("No Expenses found"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


     //store salesman route info
    public function updateLocation(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $post_params = array(
                'latitude'=> $this->input->post('lat'),
                'longitude' => $this->input->post('lng'));

            $customer_id = $this->input->post('id');
            


            if($customer_id != null){
                $result = $this->customer_model_api->updateLocation($customer_id,$post_params);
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
}