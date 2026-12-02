<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAllSalesListBySalesmanID($salesman_id,$start_date=NULL,$end_date=NULL,$invoice_number,$customer_id)
    {
        $this->db->select("*")
            ->where('biller_id' , $salesman_id)
            ->order_by("id", "desc")
            ->limit(10);
            if($start_date && $end_date)
            {
                $this->db->where($this->db->dbprefix('sales') . ".date >=", $start_date);
                $this->db->where($this->db->dbprefix('sales') . ".date <=", $end_date);
            }
            if($invoice_number)
            {
                $this->db->where($this->db->dbprefix('sales') . ".invoice_number =", $invoice_number);
            }
            if($customer_id)
            {
                $this->db->where($this->db->dbprefix('sales') . ".customer_id =", $customer_id);
            }
        //$q = $this->db->get_where('sales',array('biller_id' => $salesman_id));
        $q = $this->db->get('sales');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
    }

    //get sales record by invoice id from sales table
    public function getSales($id){
        //$sql=$this->db->get_where('sales',array('id'=>$id));

        //SELECT sales.id, sales.date, sales.customer_id, sales.customer, sales.biller_id, sales.biller AS companyName,
        // sales.total, sales.product_discount, sales.order_discount, sales.total_discount, sales.product_tax, sales.order_tax, sales.total_tax, sales.grand_total, sales.sale_status, sales.payment_status, sales.total_items, sales.cgst_total, sales.igst_total, sales.sgst_total, sales.company_id, sales.status AS deliveredStatus FROM lw_sales AS sales, lw_users AS users, lw_customers AS customers
        // WHERE sales.id = 24 AND users.id = sales.biller_id AND sales.customer_id = customers.id

        /*$this->db->select("*, sales.status AS sales_status, users.status AS user_status, customers.state AS cust_state, ")
            ->from('sales')
            ->join('users','users.id=sales.biller_id')
            ->join('customers','customers.id=sales.customer_id')
            ->where('sales.id',$id);*/
        $sql = $this->db->query("SELECT sales.id, sales.invoice_number, sales.date, sales.customer_id, sales.customer, sales.biller_id, sales.biller AS companyName, sales.total, sales.product_discount, sales.order_discount, sales.total_discount, sales.product_tax, sales.order_tax, sales.total_tax, sales.grand_total, sales.sale_status, sales.payment_status, sales.total_items, sales.cgst_total, sales.igst_total, sales.sgst_total, sales.company_id, sales.status AS deliveredStatus,
                    CASE WHEN customers.state = company.state_id THEN 'true' WHEN customers.state <> company.state_id THEN 'false' END AS 'sameState' 
                    FROM lw_sales AS sales, lw_users AS users, lw_customers AS customers, lw_company AS company 
                    WHERE sales.id = ".$id." AND users.id = sales.biller_id AND sales.customer_id = customers.id AND sales.company_id = company.id");


        //$sql=$this->db->get();
        if($sql->num_rows()>0){

            return $sql->row();
        }return false;
    }

    //get product sales items from sales_item tableby invoice id
    public function getSalesItemById($id){
        $sql=$this->db->get_where('sale_items',array('sale_id'=>$id));
        if($sql->num_rows()>0){
            foreach ($sql->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
    }

    //get all list of invoices by cmpany
    public function getAllSalesListByCompanyID($company_id)
    {
        $this->db->select("*")
            ->where('company_id' , $company_id)
            ->order_by("id", "desc")
            ->limit(10);
        //$q = $this->db->get_where('sales',array('biller_id' => $salesman_id));
        $q = $this->db->get('sales');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }

            return $data;
        }
        return false;
    }

    public function updateDeliveryStatus($sale_id, $saleStatus)
    {
        $this->db->set('status',$saleStatus);
        $this->db->where('id',$sale_id);
        $sql = $this->db->update('lw_sales');

        if($sql){
            return true;
        }else{
            return false;
        }

    }

    //get all list of invoices by cmpany
    public function getAllSalesListByCustomerID($customer_id,  $fromDate, $toDate)
    {
        $this->db->select("*");
            $this->db->where('customer_id' , $customer_id);

             if($fromDate !== "" && $toDate !== "" ){
                 $fromDate = $fromDate. " 00:00:01";
                 $toDate = $toDate. " 11:59:59";

                 $this->db->where('date >=',  $fromDate);
                 $this->db->where('date <=', $toDate );
             }

            $this->db->order_by("id", "desc");

           // ->limit(10);
        //$q = $this->db->get_where('sales',array('biller_id' => $salesman_id));
        $q = $this->db->get('sales');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }

            return $data;
        }
        return false;
    }

    public function getChartData($company_id)
    {
        $myQuery = "SELECT S.month,
        COALESCE(S.sales, 0) as sales,
        COALESCE(S.tax1, 0) as tax1
        FROM (  SELECT  date_format(date, '%Y-%m') Month,
                SUM(total) Sales,
                SUM(product_tax) tax1
                FROM " . $this->db->dbprefix('sales') . "
                WHERE date >= date_sub( now( ) , INTERVAL 12 MONTH )
                AND company_id =".$company_id."
                GROUP BY date_format(date, '%Y-%m')) S
            ORDER BY S.Month";


        $q = $this->db->query($myQuery);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getSalesmansTargetData($salesman_id,$start_month_year,$end_month_year)
    {
        $this->db->select('saleaman_target.*,cities.city');
        $this->db->from('saleaman_target');
        $this->db->join('cities','cities.id=saleaman_target.city_id');
        $this->db->join('users','users.id=saleaman_target.salesman_id','right');
        $this->db->where('salesman_id',$salesman_id);
        $this->db->where('users.usertype','sales person');
        $this->db->where('month_year >=',$start_month_year);
        $this->db->where('month_year <=',$end_month_year);
        $query=$this->db->get();
        if($query->num_rows() > 0)
        {
            foreach($query->result_array() as $row)
            {
                $data[]=$row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getSalesmanTargetByMonthYearAndId($salesman_id,$start_month_year,$end_month_year)
    {
        $this->db->select('saleaman_target.*,cities.city');
        $this->db->from('saleaman_target');
        $this->db->join('cities','cities.id=saleaman_target.city_id');
        $this->db->where('salesman_id',$salesman_id);
        $this->db->where('month_year >=',$start_month_year);
        $this->db->where('month_year <=',$end_month_year);
        $query=$this->db->get();
        if($query->num_rows() > 0)
        {
            foreach($query->result_array() as $row)
            {
                $data[]=$row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

}