<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Place_order_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
       $this->load->library("Pdf");
        $this->load->model('settings_model');
        $this->load->model('sales_model');
        $this->load->model('products_model');
        $this->load->model('utils_model');
    }

    public function getProductById($id,$qty)
    {
        $sql=$this->db->get_where('lw_products',array('id'=>$id))->row();
        return $sql;
    }
   /* public function costing($items) {
        $citems = array();
        foreach ($items as $item) {
            $option = (isset($item['option_id']) && !empty($item['option_id']) && $item['option_id'] != 'null' && $item['option_id'] != 'false') ? $item['option_id'] : '';
            $pr = $this->getProductByID($item['product_id']);
            $item['option_id'] = $option;
            if ($pr && $pr->type == 'standard') {
                if (isset($citems['p' . $item['product_id'] . 'o' . $item['option_id']])) {
                    $citems['p' . $item['product_id'] . 'o' . $item['option_id']]['aquantity'] += $item['quantity'];
                } else {
                    $citems['p' . $item['product_id'] . 'o' . $item['option_id']] = $item;
                    $citems['p' . $item['product_id'] . 'o' . $item['option_id']]['aquantity'] = $item['quantity'];
                }
            } elseif ($pr && $pr->type == 'combo') {
                $wh = $this->Settings->overselling ? NULL : $item['warehouse_id'];
                $combo_items = $this->getProductComboItems($item['product_id'], $wh);
                foreach ($combo_items as $combo_item) {
                    if ($combo_item->type == 'standard') {
                        if (isset($citems['p' . $combo_item->id . 'o' . $item['option_id']])) {
                            $citems['p' . $combo_item->id . 'o' . $item['option_id']]['aquantity'] += ($combo_item->qty*$item['quantity']);
                        } else {
                            $cpr = $this->getProductByID($combo_item->id);
                            if ($cpr->tax_rate) {
                                $cpr_tax = $this->getTaxRateByID($cpr->tax_rate);
                                if ($cpr->tax_method) {
                                    $item_tax = $this->sma->formatDecimal((($combo_item->unit_price) * $cpr_tax->rate) / (100 + $cpr_tax->rate));
                                    $net_unit_price = $combo_item->unit_price - $item_tax;
                                    $unit_price = $combo_item->unit_price;
                                } else {
                                    $item_tax = $this->sma->formatDecimal((($combo_item->unit_price) * $cpr_tax->rate) / 100);
                                    $net_unit_price = $combo_item->unit_price;
                                    $unit_price = $combo_item->unit_price + $item_tax;
                                }
                            } else {
                                $net_unit_price = $combo_item->unit_price;
                                $unit_price = $combo_item->unit_price;
                            }
                            $cproduct = array('product_id' => $combo_item->id, 'product_name' => $cpr->name, 'product_type' => $combo_item->type, 'quantity' => ($combo_item->qty*$item['quantity']), 'net_unit_price' => $net_unit_price, 'unit_price' => $unit_price, 'warehouse_id' => $item['warehouse_id'], 'item_tax' => $item_tax, 'tax_rate_id' => $cpr->tax_rate, 'tax' => ($cpr_tax->type == 1 ? $cpr_tax->rate.'%' : $cpr_tax->rate), 'option_id' => NULL, 'product_unit_id' => $cpr->unit);
                            $citems['p' . $combo_item->id . 'o' . $item['option_id']] = $cproduct;
                            $citems['p' . $combo_item->id . 'o' . $item['option_id']]['aquantity'] = ($combo_item->qty*$item['quantity']);
                        }
                    }
                }
            }
        }
        // $this->sma->print_arrays($combo_items, $citems);
        $cost = array();
        foreach ($citems as $item) {
            $item['aquantity'] = $citems['p' . $item['product_id'] . 'o' . $item['option_id']]['aquantity'];
            $cost[] = $this->item_costing($item, TRUE);
        }
        return $cost;
    }*/
    public function getCompanyByID($id) {

        $q = $this->db->get_where('company', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getUsersByID($id) {

        $q = $this->db->get_where('users', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getCustomersByID($id) {

        $q = $this->db->get_where('customers', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addSale($data = array(), $items = array(), $distributorEmail, $companyEmailID)
    {

        if ($this->db->insert('sales', $data)) {
            $sale_id = $this->db->insert_id();

            foreach ($items as $item) {

                $item['sale_id'] = $sale_id;
                $this->db->insert('sale_items', $item);
                $sale_item_id = $this->db->insert_id();
            }
        }
        if($sale_id){
         /*   $this->send_email($distributorEmail, $companyEmailID, "Invoice Details" , $sale_id);*/
            $this->utils_model->addAuditInformation($data['biller_id'], $data['company_id'], Utils_model::$sale, Utils_model::$add);

            return $sale_id;
        }else{
            return false;
        }

    }
    public function getProductByCode($code)
    {
        $q = $this->db->get_where('products', array('code' => $code), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    public function getTaxRateByID($id)
    {

        $q = $this->db->get_where('tax_rates', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }

        return FALSE;
    }


    public function getUnitByID($id)
    {
        $q = $this->db->get_where("units", array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    function calculateTax($product_details, $item_tax_rate, $custom_value = NULL, $c_on = NULL)
    {
        $value = $custom_value ? $custom_value : (($c_on == 'cost') ? $product_details->cost : $product_details->price);

        $tax_amount = 0; $tax = 0;
        // if ($tax_details && $tax_details->type == 1 && $tax_details->rate != 0) {
        if ($item_tax_rate && $item_tax_rate != 0) {

            if ($product_details->tax_method == 1) {

                //$tax_amount = $this->sma->formatDecimal((($value) * $tax_details->rate) / 100, 4);
                $tax_amount = (($value) * $item_tax_rate) / 100;
                /*print_r($tax_amount);
                 die();*/
                // $tax = $tax_details->rate . "%";
                $tax = $item_tax_rate;

            } else {
                //$tax_amount = $this->sma->formatDecimal((($value) * $tax_details->rate) / (100 + $tax_details->rate), 4);
                $tax_amount = (($value) * $item_tax_rate) / (100 + $item_tax_rate);

                //$tax = $tax_details->rate . "%";
                $tax = $item_tax_rate;

            }
            //} elseif ($tax_details && $tax_details->type == 2) {
        }elseif ($product_details->tax_method == 0 ) {

            //$tax_amount = $this->sma->formatDecimal($tax_details->rate);
            $tax_amount = $this->sma->formatDecimal($item_tax_rate);
            // $tax = $tax_details->rate;
            $tax = $item_tax_rate;

        }
        return array('tax' => $tax, 'amount' => $tax_amount);

    }

    public function updateSale( $data, $items = array(),$sale_id, $distributorEmail, $companyEmailID)
    {
        if ($this->db->update('sales', $data, array('id' => $sale_id)) &&
            $this->db->delete('sale_items', array('sale_id' => $sale_id)))
        {
            foreach ($items as $item) {
                $item['sale_id'] = $sale_id;
                $this->db->insert('sale_items', $item);
                $sale_item_id = $this->db->insert_id();
            }

            /*$this->send_email($distributorEmail, $companyEmailID, "Invoice Details" , $sale_id);*/
            $this->utils_model->addAuditInformation($data['biller_id'], $data['company_id'], Utils_model::$sale, Utils_model::$update);


            return true;
        }
        return false;
    }

    public function send_email($to_email, $from_email, $subject, $invoiceId)
    {
        $this->load->library('email');

        if($to_email !='' && $from_email!=''){

            $message1='
        <html>
            <head>
                <title>Welcome to LwSalesWise!</title>
            </head>
            <body>
                <h1>Thank you for Using LwsalesWise!</h1>
                <h2>Please find attched pdf for order details </h2>
               
            </body>
        </html>';

            $invoiceNumber = $this->getSales($invoiceId);

            $this->email->to($to_email);
            $this->email->from($from_email);
            $this->email->subject($subject);
            $this->email->message($message1);
            //$filePath = $this->createpdf($invoiceId);
            $filePath = $this->utils_model->createPdfInApp($invoiceId, $invoiceNumber->invoice_number);
            $this->email->attach($filePath);
           // $this->email->AddAttachment($filePath, '', $encoding = 'base64', $type = 'application/pdf');
            $this->email->send();
            unlink($filePath);
        }
        return true;
    }

    //create df

    //get max serial number
    public function getMaxInvoiceSerialNumber($company_id){
        $maxNumber = 0;
        $sql = "SELECT MAX(invoice_serial_no) AS max_id FROM lw_sales WHERE company_id = ". $company_id;

        $result = $this->db->query($sql)->result();

        if($result[0]->max_id != NULl){
            $maxNumber = $result[0]->max_id;
        }

        return $maxNumber;
    }

    //get sales record by invoice id from sales table
    public function getSales($id){

        $sql = $this->db->query("SELECT sales.id, sales.invoice_number, sales.invoice_serial_no, sales.date, sales.customer_id, sales.customer, sales.biller_id, sales.biller AS companyName, sales.total, sales.product_discount, sales.order_discount, sales.total_discount, sales.product_tax, sales.order_tax, sales.total_tax, sales.grand_total, sales.sale_status, sales.payment_status, sales.total_items, sales.cgst_total, sales.igst_total, sales.sgst_total, sales.company_id, sales.status AS deliveredStatus,
                    CASE WHEN customers.state = company.state_id THEN 'true' WHEN customers.state <> company.state_id THEN 'false' END AS 'sameState' 
                    FROM lw_sales AS sales, lw_users AS users, lw_customers AS customers, lw_company AS company 
                    WHERE sales.id = ".$id." AND users.id = sales.biller_id AND sales.customer_id = customers.id AND sales.company_id = company.id");


        //$sql=$this->db->get();
        if($sql->num_rows()>0){

            return $sql->row();
        }return false;
    }



}