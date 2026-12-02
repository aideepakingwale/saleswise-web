<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends MY_Controller
{

    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('user_model');
    }


    public function index($sid = NULL)
    {
       $product_id = $this->input->post('products');
        $json = json_decode($product_id);

        //validate form input
        $this->form_validation->set_rules('customer_id', $this->lang->line("customer"), 'trim|required');
        $this->form_validation->set_rules('biller', $this->lang->line("biller"), 'required');

        if ($this->form_validation->run() == TRUE) {

            $date = date('Y-m-d H:i:s');
            $customer_id = $this->input->post('customer_id');
            $biller_id = $this->input->post('biller');

            //$total_weight = $this->input->post('total_weights');
            //$total_mrp = $this->input->post('total_mrp');
            $sale_status = 'pending';
            $payment_status = 'pending';
            $payment_term = 0;
            $due_date = date('Y-m-d', strtotime('+' . $payment_term . ' days'));
            //  $shipping = $this->input->post('shipping') ? $this->input->post('shipping') : 0;
            $customer_details = $this->user_model->getCompanyByID($customer_id);
            $customer = $customer_details->company != '' ? $customer_details->company : $customer_details->name;
            $biller_details = $this->user_model->getCompanyByID($biller_id);
            $biller = $biller_details->company != '' ? $biller_details->company : $biller_details->name;
            // $note = $this->sma->clear_tags($this->input->post('pos_note'));
            // $staff_note = $this->sma->clear_tags($this->input->post('staff_note'));
            // $reference = $this->site->getReference('pos');
            $total_items=0;
            $total = 0;
            $product_tax = 0;
            $order_tax = 0;
            $product_discount = 0;
            $order_discount = 0;
            $percentage = '%';
            $digital = FALSE;
            $product=array();

            //  $i = isset($_POST['product_code']) ? sizeof($_POST['product_code']) : 0;

            foreach ($json as $p) {
                $result = $this->user_model->getInvoice($p->id, $p->qty);
                    $cgstamt = 0;
                    $sgstamt = 0;
                    $igstamt = 0;
                    $cgstrate = 0;
                    $sgstrate = 0;
                    $igstrate = 0;
                    $item_id = $result->id;//$_POST['product_id'][$r];
                    $item_type = $result->type;// $_POST['product_type'][$r];
                    $item_code = $result->code;//$_POST['product_code'][$r];
                    $item_name = $result->name;//$_POST['product_name'][$r];
                    //$item_comment = $_POST['product_comment'][$r];
                    // $item_option = isset($_POST['product_option'][$r]) && $_POST['product_option'][$r] != 'false' ? $_POST['product_option'][$r] : NULL;
                    $real_unit_price = $result->price;//$this->sma->formatDecimal($_POST['real_unit_price'][$r]);
                    $unit_price = $result->price;// $this->sma->formatDecimal($_POST['unit_price'][$r]);
                    $item_unit_quantity = $p->qty;//$_POST['quantity'][$r];
                    //  $item_serial = isset($_POST['serial'][$r]) ? $_POST['serial'][$r] : '';
                    // $item_tax_rate = isset($_POST['product_tax'][$r]) ? $_POST['product_tax'][$r] : NULL;
                    $item_tax_rate = $result->gst_rate;// $_POST['gst_rate'][$r];
                    $gst_code = $result->gst_code;//$_POST['gst_code'][$r];
                    $cessrate = $result->cess; //$_POST['cess_rate'][$r];
                    $tax_method=$result->tax_method;

                    $item_discount = isset($p->product_discount) ? $p->product_discount : NULL;
                    $item_unit = $result->unit;// unit id //$_POST['product_unit'][$r];
                    $item_quantity = $p->qty;//$_POST['product_base_quantity'][$r];
                $total_items +=$p->qty;
                    if (isset($item_code) && isset($real_unit_price) && isset($unit_price) && isset($item_quantity)) {
                        $product_details = $item_type != 'manual' ? $this->user_model->getProductByCode($item_code) : NULL;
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
                                // $pr_discount = $this->sma->formatDecimal(((($this->sma->formatDecimal($unit_price)) * (Float)($pds[0])) / 100), 4);
                                $pr_discount = ((($unit_price) * (Float)($pds[0])) / 100);
                            } else {
                                $pr_discount = $discount;
                            }
                        }

                        // $unit_price = $this->sma->formatDecimal($unit_price - $pr_discount);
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


                            $ctax = $this->user_model->calculateTax($product_details, $item_tax_rate, $unit_price);
                            $item_tax = $ctax['amount'];
                            $tax = $ctax['tax'];

                            if (!empty($product_details) && $product_details->tax_method != 1) {
                                $item_net_price = $unit_price - $item_tax;
                            }
                            // $pr_item_tax = $this->sma->formatDecimal(($item_tax * $item_unit_quantity), 4);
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
                       $gst=$this->gst_calculate($unit_price,$cessrate,$tax,$tax_method);

                        if ($customer_details->state == $biller_details->state) {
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
                        $product_tax += $pr_item_tax;
                        $subtotal = (($item_net_price * $item_unit_quantity) + $pr_item_tax);
                        $unit = $this->user_model->getUnitByID($item_unit);


                        $products[] = array(
                            'product_id' => $item_id,
                            'product_code' => $item_code,
                            'product_name' => $item_name,
                            'product_type' => $item_type,
                            // 'option_id'       => $item_option,
                            'net_unit_price' => $item_net_price,
                            'unit_price' => ($item_net_price + $item_tax),//$this->sma->formatDecimal($item_net_price + $item_tax),
                            'quantity' => $item_quantity,
                            'product_unit_id' => $unit ? $unit->id : NULL,
                            'product_unit_code' => $unit ? $unit->code : NULL,
                            'unit_quantity' => $item_unit_quantity,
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
                            'sgst_rate' => $sgstrate,
                            'igst_rate' => $igstrate,
                            'gst_code' => $gst_code,
                            'cgst_amt' => $cgstamt,
                            'igst_amt' => $igstamt,
                            'sgst_amt' => $sgstamt,
                            'cess_rate' => $cessrate,
                            'cess_amt' => $cessamt

                        );

                        //  $total += $this->sma->formatDecimal(($item_net_price * $item_unit_quantity), 4);
                        $total += ($item_net_price * $item_unit_quantity);
                        $p_item='{"Product name":"'.$item_name.'","Qty":"'.$item_quantity.'","cgst_rate":"'.$cgstrate.'","sgst_rate":"'.$sgstrate.'","igst_rate":"'.$igstrate.'","cess_rate":"'.$cessrate.'","cgst_amt":"'.$cgstamt.'","sgst_amt":"'.$sgstamt.'","igst_amt":"'.$igstamt.'","cess_amt":"'.$cessamt.'","price":"'.$unit_price.'","total":"'.($unit_price*$item_quantity).'"}';
                        array_push($product,$p_item);
                    }
                }



                if ($this->input->post('discount')) {
                    $order_discount_id = $this->input->post('discount');
                    $opos = strpos($order_discount_id, $percentage);
                    if ($opos !== FALSE) {
                        $ods = explode("%", $order_discount_id);
                        //$order_discount = $this->sma->formatDecimal(((($total + $product_tax) * (Float)($ods[0])) / 100), 4);
                        $order_discount = ((($total + $product_tax) * (Float)($ods[0])) / 100);
                    } else {
                        // $order_discount = $this->sma->formatDecimal($order_discount_id);
                        $order_discount = $order_discount_id;
                    }
                } else {
                    $order_discount_id = NULL;
                }
                // $total_discount = $this->sma->formatDecimal($order_discount + $product_discount);
                $total_discount = ($order_discount + $product_discount);

                /* if ($this->Settings->tax2) {
                     $order_tax_id = $this->input->post('order_tax');
                     if ($order_tax_details = $this->user_model->getTaxRateByID($order_tax_id)) {
                         if ($order_tax_details->type == 2) {
                            // $order_tax = $this->sma->formatDecimal($order_tax_details->rate);
                             $order_tax = $order_tax_details->rate;
                         }
                         if ($order_tax_details->type == 1) {
                             //$order_tax = $this->sma->formatDecimal(((($total + $product_tax - $order_discount) * $order_tax_details->rate) / 100), 4);
                             $order_tax = ((($total + $product_tax - $order_discount) * $order_tax_details->rate) / 100);
                         }
                     }
                 } else {
                     $order_tax_id = NULL;
                 }*/

                $order_tax_id = NULL;
                // $total_tax = $this->sma->formatDecimal(($product_tax + $order_tax), 4);
                $total_tax = ($product_tax + $order_tax);
                // $grand_total = $this->sma->formatDecimal(($total + $total_tax + $this->sma->formatDecimal($shipping) - $order_discount), 4);
                $grand_total = ($total + $total_tax - $order_discount);
                $rounding = 0;
                // if ($this->pos_settings->rounding)
                //{
                // $round_total = $this->sma->roundNumber($grand_total, $this->pos_settings->rounding);
                $round_total = round($grand_total, 2);

                // $rounding = $this->sma->formatDecimal($round_total - $grand_total);
                $rounding = ($round_total - $grand_total);
                //   }

                $data = array('date' => $date,
                    // 'reference_no'      => $reference,
                    'customer_id' => $customer_id,
                    'customer' => $customer,
                    'biller_id' => $biller_id,
                    'biller' => $biller,
                   //'note'              => $note,
                    //'staff_note'        => $staff_note,
                    'total' => $total,
                    'product_discount' => $product_discount,
                    'order_discount_id' => $order_discount_id,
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
                    'rounding' => $rounding,
                    //'suspend_note'      => $this->input->post('suspend_note'),
                    'pos' => 1,
                    'paid' => $this->input->post('amount-paid') ? $this->input->post('amount-paid') : 0,
                    'created_by' => $this->session->userdata('user_id'),
                    'hash' => hash('sha256', microtime() . mt_rand()),
                    /*RS For weight and mrp saving cal*/
                    // 'total_weight' => $total_weight,
                    // 'total_mrp' => $total_mrp,


                );



            }

            if ($this->form_validation->run() == TRUE && !empty($products) && !empty($data)) {
                //if ($sale = $this->user_model->addSale($data, $products, $payment, $did)) {
                    if ($sale = $this->user_model->addSale($data, $products)) {


                        $invoice='{"Customer":"'.$customer.'","Product":"'.json_encode($product).'","subtotal":"'.$grand_total.'"}';
                      echo $invoice;

                    }

            } else {
               // $this->data['old_sale'] = NULL;
                //$this->data['oid'] = NULL;
                /*  if ($duplicate_sale) {
                      if ($old_sale = $this->pos_model->getInvoiceByID($duplicate_sale)) {
                          $inv_items = $this->pos_model->getSaleItems($duplicate_sale);
                          $this->data['oid'] = $duplicate_sale;
                          $this->data['old_sale'] = $old_sale;
                          $this->data['message'] = lang('old_sale_loaded');
                          $this->data['customer'] = $this->pos_model->getCompanyByID($old_sale->customer_id);
                      } else {
                          $this->session->set_flashdata('error', lang("bill_x_found"));
                          admin_redirect("pos");
                      }
                  }*/
                /*   $this->data['suspend_sale'] = NULL;
                   if ($sid) {
                       if ($suspended_sale = $this->pos_model->getOpenBillByID($sid)) {
                           $inv_items = $this->pos_model->getSuspendedSaleItems($sid);
                           $this->data['sid'] = $sid;
                           $this->data['suspend_sale'] = $suspended_sale;
                           $this->data['message'] = lang('suspended_sale_loaded');
                           $this->data['customer'] = $this->pos_model->getCompanyByID($suspended_sale->customer_id);
                           $this->data['reference_note'] = $suspended_sale->suspend_note;
                       } else {
                           $this->session->set_flashdata('error', lang("bill_x_found"));
                           admin_redirect("pos");
                       }
                   }*/

                //   if (($sid ) && $inv_items) {
                /*   if ($sid ) {
                       krsort($inv_items);
                       $c = rand(100000, 9999999);
                       foreach ($inv_items as $item) {
                         //  $row = $this->site->getProductByID($item->product_id);
                           if (!$row) {
                               $row = json_decode('{}');
                               $row->tax_method = 0;
                               $row->quantity = 0;
                           } else {
                               $category = $this->site->getCategoryByID($row->category_id);
                               $row->category_name = $category->name;
                               unset($row->cost, $row->details, $row->product_details, $row->image, $row->barcode_symbology, $row->cf1, $row->cf2, $row->cf3, $row->cf4, $row->cf5, $row->cf6, $row->supplier1price, $row->supplier2price, $row->cfsupplier3price, $row->supplier4price, $row->supplier5price, $row->supplier1, $row->supplier2, $row->supplier3, $row->supplier4, $row->supplier5, $row->supplier1_part_no, $row->supplier2_part_no, $row->supplier3_part_no, $row->supplier4_part_no, $row->supplier5_part_no);
                           }
                           $pis = $this->site->getPurchasedItems($item->product_id, $item->warehouse_id, $item->option_id);
                           if ($pis) {
                               foreach ($pis as $pi) {
                                   $row->quantity += $pi->quantity_balance;
                               }
                           }
                           $row->id = $item->product_id;
                           $row->code = $item->product_code;
                           $row->name = $item->product_name;
                           $row->type = $item->product_type;
                           $row->quantity += $item->quantity;
                           $row->discount = $item->discount ? $item->discount : '0';
                           $row->price = $this->sma->formatDecimal($item->net_unit_price + $this->sma->formatDecimal($item->item_discount / $item->quantity));
                           $row->unit_price = $row->tax_method ? $item->unit_price + $this->sma->formatDecimal($item->item_discount / $item->quantity) + $this->sma->formatDecimal($item->item_tax / $item->quantity) : $item->unit_price + ($item->item_discount / $item->quantity);
                           $row->real_unit_price = $item->real_unit_price;
                           $row->base_quantity = $item->quantity;
                           $row->base_unit = isset($row->unit) ? $row->unit : $item->product_unit_id;
                           $row->base_unit_price = $row->price ? $row->price : $item->unit_price;
                           $row->unit = $item->product_unit_id;
                           $row->qty = $item->unit_quantity;
                           $row->tax_rate = $item->tax_rate_id;
                           $row->serial = $item->serial_no;
                           $row->option = $item->option_id;
                           //rs for gst
                           //$row->gstname = $item->gst_name;
                           $row->gstcode = $item->gst_code;
                           $options = $this->pos_model->getProductOptions($row->id, $item->warehouse_id);

                           if ($options) {
                               $option_quantity = 0;
                               foreach ($options as $option) {
                                   $pis = $this->site->getPurchasedItems($row->id, $item->warehouse_id, $item->option_id);
                                   if ($pis) {
                                       foreach ($pis as $pi) {
                                           $option_quantity += $pi->quantity_balance;
                                       }
                                   }
                                   if ($option->quantity > $option_quantity) {
                                       $option->quantity = $option_quantity;
                                   }
                               }
                           }

                           $row->comment = isset($item->comment) ? $item->comment : '';
                           $row->ordered = 1;
                           $combo_items = false;
                           if ($row->type == 'combo') {
                               $combo_items = $this->pos_model->getProductComboItems($row->id, $item->warehouse_id);
                           }
                           $units = $this->site->getUnitsByBUID($row->base_unit);
                           $tax_rate = $this->site->getTaxRateByID($row->tax_rate);
                           $ri = $this->Settings->item_addition ? $row->id : $c;

                           $pr[$ri] = array('id' => $c, 'item_id' => $row->id, 'label' => $row->name . " (" . $row->code . ")",
                               'row' => $row, 'combo_items' => $combo_items, 'tax_rate' => $tax_rate, 'units' => $units, 'options' => $options);
                           $c++;
                       }

                       $this->data['items'] = json_encode($pr);

                   } else {
                       $this->data['customer'] = $this->pos_model->getCompanyByID($this->pos_settings->default_customer);
                       $this->data['reference_note'] = NULL;
                   }*/



                // $this->data['biller'] = $this->site->getCompanyByID($this->pos_settings->default_biller);
                /* $this->data['billers'] = $this->site->getAllCompanies('biller');
                 $this->data['warehouses'] = $this->site->getAllWarehouses();
                 $this->data['tax_rates'] = $this->site->getAllTaxRates();
                 $this->data['user'] = $this->site->getUser();
                 $this->data["tcp"] = $this->pos_model->products_count($this->pos_settings->default_category);
                 $this->data['products'] = $this->ajaxproducts($this->pos_settings->default_category);
                 $this->data['categories'] = $this->site->getAllCategories();
                 $this->data['brands'] = $this->site->getAllBrands();
                 $this->data['subcategories'] = $this->site->getSubCategories($this->pos_settings->default_category);
                 $this->data['printer'] = $this->pos_model->getPrinterByID($this->pos_settings->printer);
                 $order_printers = json_decode($this->pos_settings->order_printers); */
                /*  $printers = array();
                  if (!empty($order_printers)) {
                      foreach ($order_printers as $printer_id) {
                          $printers[] = $this->pos_model->getPrinterByID($printer_id);
                      }
                  }*/
                //   $this->data['order_printers'] = $printers;
                //  $this->data['pos_settings'] = $this->pos_settings;

                /* if ($this->pos_settings->after_sale_page && $saleid = $this->input->get('print', true)) {
                     if ($inv = $this->pos_model->getInvoiceByID($saleid)) {
                         $this->load->helper('pos');
                         if (!$this->session->userdata('view_right')) {
                             $this->sma->view_rights($inv->created_by, true);
                         }
                         $this->data['rows'] = $this->pos_model->getAllInvoiceItems($inv->id);
                         $this->data['biller'] = $this->pos_model->getCompanyByID($inv->biller_id);
                         $this->data['customer'] = $this->pos_model->getCompanyByID($inv->customer_id);
                         $this->data['payments'] = $this->pos_model->getInvoicePayments($inv->id);
                         $this->data['return_sale'] = $inv->return_id ? $this->pos_model->getInvoiceByID($inv->return_id) : NULL;
                         $this->data['return_rows'] = $inv->return_id ? $this->pos_model->getAllInvoiceItems($inv->return_id) : NULL;
                         $this->data['return_payments'] = $this->data['return_sale'] ? $this->pos_model->getInvoicePayments($this->data['return_sale']->id) : NULL;
                         $this->data['inv'] = $inv;
                         $this->data['print'] = $inv->id;
                         $this->data['created_by'] = $this->site->getUser($inv->created_by);
                     }
                 }


           }*/
        }

    }

    public function gst_calculate($price,$cess_rate,$gst_rate,$tax_method){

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
        $item_qty=1;
        // $product_tax += $pr_tax_val * $item_qty;
        $product_tax=0;
        $prod_tax = $pr_tax_val * $item_qty;
        $product_tax += $prod_tax;

        $item_cost = $tax_method == 0 ? ($unit_cost - $pr_tax_val) : ($unit_cost);
        // var gst_amt = item_tax_method == 0 ? formatDecimal(pr_tax_val / 2, 4) : formatDecimal(pr_tax_val / 2);

        // change for cess on item
        if($cess_rate!='0.00')
        {
            $unit_tax = $prod_tax / $pr_tax;
            $cess_amt = ($cess_rate*$unit_tax); //alert('cess-'+cess_amt)
            $total_gst_val = ($prod_tax) - ($cess_amt);//alert('TotalGST-'+total_gst_val);
            $gst_amt = ($total_gst_val/(2*$item_qty));
        }
        else {
            $gst_amt = $tax_method == 0 ? ($pr_tax_val / 2) : ($pr_tax_val / 2);
            $cess_amt = 0.00;
        }
        $data['cgst_rate']=$gst_rate/2;
        $data['sgst_rate']=$gst_rate/2;
        $data['cgst_amt']=$gst_amt;
        $data['sgst_amt']=$gst_amt;
        $data['cess_amt']=$cess_amt;
        return $data;
    }

    function download($file)
    {
        if (file_exists('./assets/payment/'.$file)) {
            $this->load->helper('download');
            force_download('./assets/payment/'.$file, NULL);
            exit();
        }
        $this->session->set_flashdata('error', "File not exist");
        redirect($_SERVER["HTTP_REFERER"]);
    }
}

