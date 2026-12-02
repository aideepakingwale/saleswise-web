<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Place_order_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/functions');
        $this->load->model('rest_api_models/product_model_api');
        $this->load->model('rest_api_models/place_order_model');
        $this->load->model('rest_api_models/bit_model_api');
        $this->load->library('form_validation');
        $this->load->model('rest_api_models/authenticateUser_model');

    }

    public function getProducts(){

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){
            $company_id = $this->input->post('company_id');
            //$jObj = $this->input->post('test_obj');

            $products = $this->product_model_api->getProducts($company_id);
            $categories = $this->product_model_api->getSubCategories($company_id);
            $data[] = "";
            $isProductFound = false;
            $isCategoryFound = false;
            if($products){
                $data['products'] = $products;
                $isProductFound = true;
            }

            if($categories){
                $data['categories'] = $categories;
                $isCategoryFound = true;
            }

            $response = array('success' => true,  'isProductFound' => $isProductFound, 'isCategoryFound' => $isCategoryFound,'data' => $data, 'message' => ("Successfully"));
            //print_r($data);die;
            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }
    }

    public function place_order($sid = NULL)
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            //get products json from request
            $product_id = $this->input->post('products');
            $json = json_decode($product_id);

            //validate form input
            $this->form_validation->set_rules('customer_id', $this->lang->line("customer"), 'trim|required');
            $this->form_validation->set_rules('biller', $this->lang->line("biller"), 'required');
            $this->form_validation->set_rules('callFrom', $this->lang->line("callFrom"), 'required');

            //1 for edit invoice
            //0 for create invoice

            if ($this->form_validation->run() == TRUE) {

                $date = date('Y-m-d H:i:s');
                //get customer id
                $customer_id = $this->input->post('customer_id');
                //get salesman id
                $biller_id = $this->input->post('biller');

                $sale_status = 'pending';
                $payment_status = 'pending';
                $payment_term = 0;

                $due_date = date('Y-m-d', strtotime('+' . $payment_term . ' days'));
                //get customer details
                $customer_details = $this->place_order_model->getCustomersByID($customer_id);
                $customer = $customer_details->business_name;
                //get company details
                //get company details by salesman id company_id
                $salesman_details = $this->place_order_model->getUsersByID($biller_id);   //get salesman Details
                $company_id = $salesman_details->company_id;
                $biller_details = $this->place_order_model->getCompanyByID($company_id);   // details
                $biller = $biller_details->company_name;    //get company name

                $customer_bitId = $customer_details->bit_id;
                $bitDetails = $this->bit_model_api->getBitsById($customer_bitId);

                $total_items=0;
                $total = 0;
                $product_tax = 0;
                $order_tax = 0;
                $product_discount = 0;
                $order_discount = 0;
                $percentage = '%';
                $digital = FALSE;
                $product=array();

                $totalIGSTAmt = 0;
                $totalCGSTAmt = 0;
                $totalSGSTAmt = 0;
                $totalCESSAmt = 0;
                foreach ($json as $p) {
                    $result = $this->place_order_model->getProductById($p->id, $p->qty);

                    //get product qty unit
                    //changes by piyush 20/06/18
                    $prod_qty_unit = $p->qty_unit;
                    $item_actual_quantity = $p->qty;
                    $items_unit_size = 1;
                    if($prod_qty_unit == 'unit'){
                        $real_unit_price = $result->unit_price;
                        $unit_price = $result->unit_price;

                        $item_unit_quantity = $p->qty;
                        $item_quantity = $p->qty;
                        $items_unit_size = 1;   //size is 1 for unit

                    }else if($prod_qty_unit == 'dozen'){
                        $real_unit_price = $result->dozen_price;
                        $unit_price = $result->dozen_price;

                        $item_unit_quantity = $p->qty * 12;
                        $item_quantity = $p->qty * 12;
                        $items_unit_size = 12;   //unit size is 12 for dozen

                    }else if($prod_qty_unit == 'case'){
                        $real_unit_price = $result->case_price;
                        $unit_price = $result->case_price;
                        $case_size = $result->case_size;
                        $item_unit_quantity = $p->qty * $case_size;
                        $item_quantity = $p->qty * $case_size;
                        $items_unit_size = $case_size;

                    }
                    //end of changes

                    $cgstrate = 0;
                    $sgstrate = 0;
                    $item_id = $result->id;
                    $item_type = $result->type;
                    $item_code = $result->code;
                    $item_name = $result->name;

                    $item_tax_rate = $result->gst_rate;
                    $gst_code = $result->gst_code;
                    $cessrate = $result->cess;
                    $tax_method=$result->tax_method;
                    $prod_mrp=$result->mrp;

                    $item_discount = isset($p->product_discount) ? $p->product_discount : NULL;
                    $item_unit = $result->unit;

                    $total_items +=$p->qty;
                    if (isset($item_code) && isset($real_unit_price) && isset($unit_price) && isset($item_quantity)) {
                        $product_details = $item_type != 'manual' ? $this->place_order_model->getProductByCode($item_code) : NULL;
                        // $unit_price = $real_unit_price;
                        $pr_discount = 0;
                        if ($item_type == 'digital') {
                            $digital = TRUE;
                        }

                        if (isset($item_discount)) {
                            $discount = $item_discount;
                            $dpos = strpos($discount, $percentage);
                            if ($dpos !== FALSE) {
                                $pds = explode("%", $discount);
                                $pr_discount = ((($unit_price) * (Float)($pds[0])) / 100);
                            } else {
                                $pr_discount = $discount;
                            }
                        }

                        $unit_price = $unit_price - $pr_discount;
                        $item_net_price = $unit_price;
                        $pr_item_discount = $pr_discount * $item_unit_quantity;
                        $product_discount += $pr_item_discount;
                        $pr_item_tax = 0;
                        $item_tax = 0;
                        $tax = 0;
                        if ($cessrate != '0.00') {

                            $item_tax_rate += $cessrate;
                        }
                        if (isset($item_tax_rate) && $item_tax_rate != 0) {


                            $ctax = $this->place_order_model->calculateTax($product_details, $item_tax_rate, $unit_price);
                            $item_tax = $ctax['amount'];
                            $tax = $ctax['tax'];

                            if (!empty($product_details) && $product_details->tax_method != 1) {
                                $item_net_price = $unit_price - $item_tax;
                            }
                            $pr_item_tax = ($item_tax * $item_unit_quantity);

                            if ($cessrate != '0.00') {

                                $tax -= $cessrate;
                            }
                            if ($tax != 0) {
                                $cgstrate = $tax / 2;
                                $sgstrate = $cgstrate;
                            } else {
                                $sgstrate = $cgstrate = 0;
                            }
                        }
                        $gst=$this->gst_calculate($unit_price,$item_unit_quantity, $cessrate, $tax, $tax_method);

                        $isSameState = false;

                        if ($customer_details->state == $biller_details->state_id) {
                            $isSameState = true;
                            $cgstamt = $gst['cgst_amt'];
                            $sgstamt = $gst['sgst_amt'];
                            $cessamt = $gst['cess_amt'];
                            $igstamt = 0.00;
                            $igstrate = 0;
                        } else {
                            $cgstamt = 0;
                            $sgstamt = 0;
                            $igstrate = $tax;
                            $igstamt = ($gst['cgst_amt'] * 2);
                            $cessamt = $gst['cess_amt'];
                        }

                        if ($tax_method == '0') {   //for inclusive tax
                            $product_tax += $pr_item_tax;
                            $subtotal = (($item_net_price * $item_unit_quantity) + $pr_item_tax);
                            $unit = $this->place_order_model->getUnitByID($item_unit);

                        }else{   //for exclusive tax amount
                            $product_tax += $pr_item_tax;
                            $subtotal = (($item_net_price * $item_unit_quantity) + $pr_item_tax + $cgstamt + $sgstamt + $igstamt + $cessamt);
                            $unit = $this->place_order_model->getUnitByID($item_unit);
                        }

                        $products[] = array(
                            'product_id' => $item_id,
                            'product_code' => $item_code,
                            'product_name' => $item_name,
                            'product_type' => $item_type,
                            // 'option_id'       => $item_option,
                            'net_unit_price' => $item_net_price,
                            'prod_mrp' => $prod_mrp,
                            'unit_price' => ($item_net_price + $item_tax),//$this->sma->formatDecimal($item_net_price + $item_tax),
                            'quantity' => $item_actual_quantity,     //actual quantity meand 1- case , 1-dozen
                            'product_unit_id' => $unit ? $unit->id : NULL,
                            'product_unit_code' => $unit ? $unit->code : NULL,
                            'unit_quantity' => $item_unit_quantity,
                            'items_unit' => $prod_qty_unit,
                            'items_unit_size' => $items_unit_size,
                            'item_tax' => $pr_item_tax,
                            'tax_rate_id' => $item_tax_rate,
                            'tax' => $tax,
                            'discount' => $item_discount,
                            'item_discount' => $pr_item_discount,
                            'subtotal' => $subtotal,//$this->sma->formatDecimal($subtotal),
                            // 'serial_no'       => $item_serial,
                            'real_unit_price' => $real_unit_price,
                            // 'comment'         => $item_comment,
                            'cgst_rate' => $cgstrate,
                            'cgst_amt' => $cgstamt,

                            'sgst_rate' => $sgstrate,
                            'sgst_amt' => $sgstamt,

                            'igst_rate' => $igstrate,
                            'igst_amt' => $igstamt,

                            'gst_code' => $gst_code,

                            'cess_rate' => $cessrate,
                            'cess_amt' => $cessamt,
                            'tax_method' => $tax_method,

                        );

                        //calculate total gst amounts and cess amount
                        $totalIGSTAmt +=$igstamt;
                        $totalCGSTAmt += $cgstamt;
                        $totalSGSTAmt += $sgstamt;
                        $totalCESSAmt += $cessamt;

                        $total += ($item_net_price * $item_unit_quantity);
                        $p_item = array('Product_name' => $item_name, 'Qty' => $item_actual_quantity, 'qty_unit' => $prod_qty_unit, 'gst_code' =>$gst_code, 'cgst_rate' => $cgstrate,
                            'sgst_rate' => $sgstrate,'igst_rate' => $igstrate,'cess_rate' => $cessrate,'cgst_amt' => $cgstamt, 'unit_size' => $items_unit_size,'tax_method' => $tax_method,
                            'sgst_amt' => $sgstamt,'igst_amt' => $igstamt,'cess_amt' => $cessamt,'price' => $unit_price,'mrp' => $prod_mrp,
                            'total' => ($unit_price*$item_quantity));


                        array_push($product,$p_item);
                    }
                }

                if ($this->input->post('discount')) {
                    $order_discount_id = $this->input->post('discount');
                    $opos = strpos($order_discount_id, $percentage);
                    if ($opos !== FALSE) {
                        $ods = explode("%", $order_discount_id);
                        $order_discount = ((($total + $product_tax) * (Float)($ods[0])) / 100);
                    } else {
                        $order_discount = $order_discount_id;
                    }
                } else {
                    $order_discount_id = NULL;
                }
                // $total_discount = $this->sma->formatDecimal($order_discount + $product_discount);
                $total_discount = ($order_discount + $product_discount);


                $order_tax_id = NULL;
                $total_tax = ($product_tax + $order_tax);
                $grand_total = ($total + $total_tax - $order_discount);
                $round_total = round($grand_total, 2);

                // $rounding = ($round_total - $grand_total);
                //get max invoice serial number
                $maxInvoiceSerialNumber = $this->place_order_model->getMaxInvoiceSerialNumber($company_id);
                $maxInvoiceSerialNumber = ++$maxInvoiceSerialNumber;   //add 1 to last count

                $invoicePrefix = $biller_details->invoice_prefix;
                $invoiceNumber = $invoicePrefix.$maxInvoiceSerialNumber;

                $data = array('date' => $date,
                    // 'reference_no'      => $reference,
                    'invoice_serial_no'    => $maxInvoiceSerialNumber,
                    'invoice_number'    => $invoiceNumber,
                    'customer_id' => $customer_id,
                    'customer' => $customer,
                    'biller_id' => $biller_id,
                    'biller' => $biller,
                    //'note'              => $note,
                    //'staff_note'        => $staff_note,
                    'total' => $total,
                    'product_discount' => $product_discount,
                    'order_discount' => $order_discount,
                    'total_discount' => $total_discount,
                    'product_tax' => $product_tax,
                    'order_tax_id' => $order_tax_id,
                    'order_tax' => $order_tax,
                    'total_tax' => $total_tax,
                    //'shipping'          => $this->sma->formatDecimal($shipping),
                    'grand_total' => $grand_total,
                    'total_items' => $total_items,
                    'sale_status' => $sale_status,
                    'payment_status' => $payment_status,
                    'payment_term' => $payment_term,
                    //'rounding' => $rounding,
                    'company_id' => $company_id,
                    //'suspend_note'      => $this->input->post('suspend_note'),
                    'pos' => 1,
                    'paid' => $this->input->post('amount-paid') ? $this->input->post('amount-paid') : 0,
                    //'created_by' => $this->session->userdata('user_id'),
                    'hash' => hash('sha256', microtime() . mt_rand()),
                    'cgst_total' => $totalCGSTAmt,
                    'sgst_total' => $totalSGSTAmt,
                    'igst_total' => $totalIGSTAmt,
                    'cess_total' => $totalCESSAmt,
                );

            }

            if ($this->form_validation->run() == TRUE && !empty($products) && !empty($data)) {

                //callFrom //get call from id
                $callFrom = $this->input->post('callFrom');

                //1 for edit invoice
                //0 for create invoice
                if($callFrom == 1){   //for edit invoice
                    $getSale_id = $this->input->post('sale_id');

                    if($this->place_order_model->updateSale($data, $products, $getSale_id, $bitDetails->distributor_email, $biller_details->email)){
                        $sale_details = $this->place_order_model->getSales($getSale_id);
                        $result = array('Customer' => $customer,'sale_details' => $sale_details, 'isSameState' => $isSameState, 'invoice_number' => $getSale_id, 'invoice_date' => $date, 'Product' => $product, 'subtotal' => $grand_total);
                        $response = array('success' => true, 'data' => $result, 'message' => ("Successfully created"));
                        //$invoice='{"Customer":"'.$customer.'","Product":"'.json_encode($product).'","subtotal":"'.$grand_total.'"}';
                        echo json_encode($response);
                    }else{
                        $response = array('success' => false, 'message' => ("Something went wrong"));
                        //$invoice='{"Customer":"'.$customer.'","Product":"'.json_encode($product).'","subtotal":"'.$grand_total.'"}';
                        echo json_encode($response);
                    }
                }else{    //for new invoice

                    if ($sale = $this->place_order_model->addSale($data, $products, $bitDetails->distributor_email, $biller_details->email)) {
                        $sale_details = $this->place_order_model->getSales($sale);
                        $result = array('Customer' => $customer, 'sale_details' => $sale_details, 'isSameState' => $isSameState, 'invoice_number' => $sale, 'invoice_date' => $date, 'Product' => $product, 'subtotal' => $grand_total);
                        $response = array('success' => true, 'data' => $result, 'message' => ("Successfully created"));
                        //$invoice='{"Customer":"'.$customer.'","Product":"'.json_encode($product).'","subtotal":"'.$grand_total.'"}';
                        echo json_encode($response);

                    }else{
                        $response = array('success' => false, 'message' => ("Something went wrong"));
                        echo json_encode($response);
                    }
                }


            } else {
                $response = array('success' => false, 'message' => ("Something went wrong"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

    public function taxAmountForInclusivePrice($selling_price, $taxRate){

        $taxAmount = 0;
        $taxR = 1 + ($taxRate / 100);
        $taxAmount = $selling_price - ($selling_price / $taxR);

        return $taxAmount;
    }

    public function taxAmountForExclusivePrice($selling_price, $taxRate){

        $taxAmount = 0;

        $taxAmount = $selling_price * ($taxRate/100);
        return $taxAmount;
    }





    public function gst_calculate($price,$qty,$cess_rate,$gst_rate,$tax_method){

        $cgst_rate=$gst_rate/2;
        $unit_cost = $price;
        //var pr_tax = item.tax_rate;
        $pr_tax = $gst_rate;
        $pr_tax_val = 0; $pr_tax_rate = 0;

        if($cess_rate!='0.00')
            $pr_tax = ($pr_tax + $cess_rate);


        if ($tax_method == '0') {
            $pr_tax_val = (($unit_cost * $pr_tax) / (100 +$pr_tax));
            $pr_tax_rate = ($pr_tax) + '%';
        } else {
            $pr_tax_val = (($unit_cost * $pr_tax)) / 100;
            $pr_tax_rate = ($pr_tax) + '%';
        }
        $item_qty=$qty;
        // $product_tax += $pr_tax_val * $item_qty;
        $product_tax=0;
        $prod_tax = $pr_tax_val * $item_qty;
        $product_tax += $prod_tax;

        //$item_cost = $tax_method == 0 ? ($unit_cost - $pr_tax_val) : ($unit_cost);
        // var gst_amt = item_tax_method == 0 ? formatDecimal(pr_tax_val / 2, 4) : formatDecimal(pr_tax_val / 2);
        //print_r("price ".$price);die;
        // change for cess on item
        if($cess_rate!='0.00')
        {
            $unit_tax = $prod_tax / $pr_tax;
            $cess_amt = ($cess_rate*$unit_tax); //alert('cess-'+cess_amt)
            $total_gst_val = ($prod_tax) - ($cess_amt);//alert('TotalGST-'+total_gst_val);
            $gst_amt = ($total_gst_val/(2*$item_qty));
           // print_r("gst_amt 1 ".$gst_amt);die;

        }
        else {
            $gst_amt = $tax_method == 0 ? ($pr_tax_val / 2)* $item_qty : ($pr_tax_val / 2)*$item_qty;
            $cess_amt = 0.00;
           // print_r("gst_amt 2 ".$gst_amt);die;

        }
        $data['cgst_rate']=$gst_rate/2;
        $data['sgst_rate']=$gst_rate/2;
        $data['cgst_amt']=$gst_amt;
        $data['sgst_amt']=$gst_amt;
        $data['cess_amt']=$cess_amt;
        return $data;
    }

}
?>