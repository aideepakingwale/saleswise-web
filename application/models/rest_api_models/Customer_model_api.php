<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model_api extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    //get all customers by company id
    public function getAllCustomers($company_id)
    {
        //get custoemrs by bit id
        $query = $this->db->get_where('customers',array('company_id' => $company_id));

        if ($query->num_rows() > 0) {
            foreach (($query->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }else{
            return false;
        }

    }

    //add new customer
    public function add_customer($data, $company_id, $salesman_id){

        //add new customer
        if($this->db->insert('customers',$data)){

            $lastId = $this->db->insert_id();
           // print_r($lastId);die;
            $this->utils_model->addAuditInformation($salesman_id, $company_id,
                Utils_model::$customer_management,Utils_model::$add);
            return $lastId;
        }else{
            return false;
        }
    }

    //is customer already exists
    public function getNoOfCustomerInCompany($company_id){
        //first get no of customers already company have wrt plan of company selected
        $this->db->where('company_id', $company_id);
        $count = $this->db->count_all_results('customers');    // get count of customer in company

        return $count;
    }

    //is customer already exists
    public function isCustomerExists($data){
        $q = $this->db->get_where('customers',$data);

        if ($q->num_rows() > 0) {   //Customer already exists
            return true;
        }else{
            return false;
        }

    }

        // get no of customers in plan from company id
    public function getnoOfCustomersInPlan($company_id){

        //get limit of customers in plan
        $this->db->select('no_of_customer')
            ->from('company')
            ->where('id', $company_id);
        $row = $this->db->get();

        if($row->num_rows()>0){
           return $row->row()->no_of_customer;
        }else {
            return false;
        }

    }

     public function updateLocation( $customer_id,$data){

       
            $this->db->where(array('id'=>$customer_id));
            $this->db->update('customers',$data);
            
            return true;

      
    }



    }