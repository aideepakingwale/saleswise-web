<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Utils_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('settings_model');

    }

    public static $add_expense = "add_expense";
    public static $distribution_stock = "distribution_stock";
    public static $expense_category = "expense_category";
    public static $add_route = "add_route";
    public static $profile = "profile";
    public static $sale = "sale";
    public static $current_location = "current_location";
    public static $company_management = "company_management";
    public static $customer_management = "customer_management";
    public static $user_management = "user_management";
    public static $assigned_invoices = "assigned_invoices";
    public static $free_sample_products = "free_sample_products";
    public static $products = "products";
    public static $customer_group = "customer_group";
    public static $manufacturer = "manufacturer";
    public static $brand = "brand";
    public static $category = "category";
    public static $unit = "unit";
    public static $product_group = "product_group";
    public static $payment = "payment";
    public static $area = "area";
    public static $placed_order_list = "placed_order_list";
    public static $login = "login";

    public static $add = "add";
    public static $update = "update";
    public static $delete = "delete";
    public static $distribute = "distribute";
    public static $import = "import";
    public static $sign_in = "sign_in";
    public static $logout = "logout";
    public static $change_password = "change_password";
    public static $forgot_password = "forgot_password";
    public static $city = "city";
    public static $add_store_display = "add_store_display";
    public static $delete_store_display = "delete_store_display";


    public function convertNum($number) {

        $no = (int)$number;
        $point = round($number - $no, 2) * 100;
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = array();
        $words = array('0' => '', '1' => 'one', '2' => 'two',
            '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
            '7' => 'seven', '8' => 'eight', '9' => 'nine',
            '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
            '13' => 'thirteen', '14' => 'fourteen',
            '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
            '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
            '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
            '60' => 'sixty', '70' => 'seventy',
            '80' => 'eighty', '90' => 'ninety');
        $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
        while ($i < $digits_1) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str [] = ($number < 21) ? $words[$number] .
                    " " . $digits[$counter] . $plural . " " . $hundred
                    :
                    $words[floor($number / 10) * 10]
                    . " " . $words[$number % 10] . " "
                    . $digits[$counter] . $plural . " " . $hundred;
            } else $str[] = null;
        }
        $str = array_reverse($str);
        $result = implode('', $str);
        $points = ($point) ?
            "Points " . $words[$point / 10] . " " .
            $words[$point = $point % 10] : '';
        return $result . " " . $points . " ";
    }


    public function createdPdfOutput($id)
    {
        $data= $this->settings_model->getSalesdata($id);
        $barcode=$this->save_barcode($data[0]->invoice_number);
        $customer= $this->settings_model->getCustomerdata($data[0]->customer_id);
        //echo '<pre>';print_r($customer);die;
        $company= $this->settings_model->getCompanydata($data[0]->company_id);
        //echo '<pre>';print_r($company);die;
        $tax= $this->settings_model->getTaxdata($id);
        $salesperson=$this->sales_model->getSalesPersonById($data[0]->biller_id);
        $igstflag = false;
        //echo $igstflag;die;
        if($company['state_id']!=$customer['state']){$igstflag = true;}

        $output = '';
        $output .= '
                <table width="100%" cellpadding="3" cellspacing="2">';
                if(!empty($company['logo'])){
                    $output .= '<tr><td width="50%">';
                    if(file_exists(FCPATH.'assets/company_logo/logo/'.$company['logo'])){
                        $output .= '
                    <img src="'.base_url('assets/company_logo/logo/'.$company['logo'].'').'" >';}$output .= '</td></tr>';
                }
                $output .= '
                     <tr style="color:#000;font-size:12px;" cellspacing="3">
                                <td width="50%" >
                                <span style="font-weight:bold;">'.$company['company_name'].'</span><br/>&nbsp;
                               '.$company['address'].','.$company['city'].'<br />&nbsp;&nbsp;State :'.$company['state'].' (Code:'.$company['state_id'].')<br />&nbsp;&nbsp;Mobile :'.$company['mobile'].'<br>&nbsp;&nbsp;Email :'.$company['email'].'
                                </td>
                                <td width="25%" style="font-size:12px;" >
                                    <span style="font-weight:bold;">TAX INVOICE</span> <br/>&nbsp;
                                    INVOICE NO :'.$data[0]->invoice_number.'<br/>&nbsp;&nbsp;INVOICE DATE :'.date('d/m/Y',strtotime($data[0]->date)).'<br/>&nbsp;&nbsp;<span style="font-weight:bold;">GSTIN:'.$company['gst_number'].'  </span><br/>&nbsp;&nbsp;<span style="font-weight:bold;">FSSAI NO :'.$company['fssai_number'].' </span>
                                </td>
                                <td width="25%">'.$barcode.'</td>                                
                            </tr><tr><td width="100%">---------------------------------------------------------------------------------------------------------------------------------------------</td></tr><tr style="color:#000;">
                                <td width="50%" style="font-size:12px;">
                                Details of Receiver (Billed to)<br/>&nbsp;
                                 <span style="font-weight:bold;">'.$customer['business_name'].'</span><br/>&nbsp;
                                   '.$customer['address'].','.$customer['city'].'<br />&nbsp;&nbsp;State :'.$customer['statename'].' (Code:'.$customer['state'].')<br />&nbsp;&nbsp;Mobile :'.$customer['phone'].'
                                </td>
                                <td width="50%" style="font-size:12px;" colspan="6">
                                    Details of Consignee (Shipped to)<br/>&nbsp;
                                 <span >Contact Person :'.$customer['name'].'  (Cust ID:'.$customer['id'].')</span><br/>&nbsp;&nbsp;<span >Beat/Area :'.$customer['bit'].'  ('.$customer['city'].')</span><br><span style="font-weight:bold;">
                                    GSTIN :'.$customer['vat_no'].'</span><br/>&nbsp;&nbsp;<span style="font-weight:bold;">FSSAI NO :'.$customer['fssai_no'].' </span>
                                </td>
                                
                            </tr><tr><td colspan="7"><hr /></td></tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" >
                            
                            <th width="3%;" rowspan="2" align="left">Sr</th>
                            <th width="7%;" rowspan="2" align="left">Code</th>
                            <th width="10%;" rowspan="2" align="left">Description</th>
                            <th width="8%;"  rowspan="2">HSN</th>
                            <th width="6%;" rowspan="2">MRP</th>
                            
                            <th width="4%;" rowspan="2">Qty.</th>
                            <th width="7%;" rowspan="2">Unit</th>
                            <th width="6%;" rowspan="2">Rate</th>
                            
                            ';
        if(!$igstflag){
            $output.='
                            <th width="12.5%;" colspan="2">CGST </th>
                            <th width="12.5%;" colspan="2">SGST </th>';
        }else{
            $output.='<th width="12.5%;" colspan="2">IGST </th>';
        }
        $output.='<th width="12.5%;" colspan="2">CESS </th>
        <th width="8%;" rowspan="2" align="left">Total Amt</th>
                        </tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;">';
        if(!$igstflag){
            $output.='
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
        }else{
            $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
        }
        $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        </tr>';

        $count=0;$cgst_total=0;$sgst_total=0;$cess_total=0;
        for($i=0,$p=0;$i<count($data);$i++)
        {
            if($count==12)
            {
                $count=0;
                $output .=       '<tr><td colspan="15" align="right">Continued on next page.....</td></tr><br pagebreak="true" />';
                 if(!empty($company['logo'])){
                    $output .= '<tr><td width="50%">';
                    if(file_exists(FCPATH.'assets/company_logo/logo/'.$company['logo'])){
                        $output .= '
                    <img src="'.base_url('assets/company_logo/logo/'.$company['logo'].'').'" >';}$output .= '</td></tr>';
                }
                $output .= '
                      <tr style="color:#000;font-size:12px;" cellspacing="3">
                                <td width="50%" >
                                <span style="font-weight:bold;">'.$company['company_name'].'</span><br/>&nbsp;
                               '.$company['address'].','.$company['city'].'<br />&nbsp;&nbsp;State :'.$company['state'].'<br />&nbsp;&nbsp;Mobile :'.$company['mobile'].'<br>&nbsp;&nbsp;Email :'.$company['email'].'
                                </td>
                                <td width="25%" style="font-size:12px;" colspan="6">
                                    <span style="font-weight:bold;">TAX INVOICE</span> <br/>&nbsp;
                                    INVOICE NO :'.$data[0]->invoice_number.'<br/>&nbsp;&nbsp;INVOICE DATE :'.date('d/m/Y',strtotime($data[0]->date)).'<br/>&nbsp;&nbsp;<span style="font-weight:bold;">GSTIN:'.$company['gst_number'].'  </span><br/>&nbsp;&nbsp;<span style="font-weight:bold;">FSSAI NO :'.$company['fssai_number'].' </span>
                                </td>
                                <td width="25%" style="font-size:12px;" >
                                    '.$barcode.'
                                </td>
                                
                            </tr><tr><td width="100%">---------------------------------------------------------------------------------------------------------------------------------------------</td></tr><tr style="color:#000;padding-top:10px;">
                                <td width="50%" style="font-size:12px;">
                                Details of Receiver (Billed to)<br/>&nbsp;
                                 <span style="font-weight:bold;">'.$customer['business_name'].'</span><br/>&nbsp;
                                   '.$customer['address'].','.$customer['city'].'<br />&nbsp;&nbsp;State :'.$customer['statename'].'<br />&nbsp;&nbsp;Mobile :'.$customer['phone'].'
                                </td>
                                <td width="50%" style="font-size:12px;" colspan="6">
                                    Details of Consignee (Shipped to)<br/>&nbsp;
                                 <span >Contact Person :'.$customer['name'].'  (Cust ID:'.$customer['id'].')</span><br/>&nbsp;&nbsp;<span >Beat/Area :'.$customer['bit'].'  ('.$customer['city'].')</span><br/><span style="font-weight:bold;">
                                    GSTIN :'.$customer['vat_no'].'</span><br/>&nbsp;&nbsp;<span style="font-weight:bold;">FSSAI NO :'.$customer['fssai_no'].' </span>
                                </td>
                                
                            </tr><tr><td colspan="7"><hr /></td></tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;">
                            
                            <th width="3%;" rowspan="2" align="left">Sr</th>
                            <th width="7%;" rowspan="2" align="left">Code</th>
                            <th width="10%;" rowspan="2" align="left">Description</th>
                            <th width="8%;"  rowspan="2">HSN</th>
                            <th width="6%;" rowspan="2">MRP</th>
                            
                            <th width="4%;" rowspan="2">Qty.</th>
                            <th width="7%;" rowspan="2">Unit</th>
                            <th width="6%;" rowspan="2">Rate</th>
                            
                            ';
                if(!$igstflag){
                    $output.='
                            <th width="12.5%;" colspan="2">CGST </th>
                            <th width="12.5%;" colspan="2">SGST </th>';
                }else{
                    $output.='<th width="12.5%;" colspan="2">IGST </th>';
                }
                $output.='<th width="12.5%;" colspan="2">CESS </th>
                <th width="8%;" rowspan="2" align="left">Total Amt</th>
                        </tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;">';
                if(!$igstflag){
                    $output.='
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
                }else{
                    $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
                }
                $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        </tr>';
            }

            ++$count;
            $output .='<tr style="font-size:10px;border: 1px solid #000;">
                              <td align="right" >
                                '.++$p.'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->item_code.'
                              </td>
                              <td align="left" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->product_name.'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->gst_code.'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format($data[$i]->prod_mrp, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.(int)$data[$i]->quantity.'
                              </td>
                              <td align="left" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->items_unit.' ('.(int)$data[$i]->items_unit_size.' ' .$data[$i]->prod_unit.') 
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->net_unit_price, 2, '.', '').'
                              </td>';
            if(!$igstflag){
                $output .='<td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cgst_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cgst_amt, 2, '.', '').'
                              </td>
                               <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->sgst_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->sgst_amt, 2, '.', '').'
                              </td>';}else{
                $output .= '<td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->igst_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->igst_amt, 2, '.', '').'
                              </td>';
            }
            $output .='<td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cess_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cess_amt, 2, '.', '').'
                              </td>
                              <td align="center" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->subtotal, 2, '.', '').'
                              </td>

                            </tr>';
        }
        if($company['logo'] && $count > 12/2)
        {
            $output .=       '<tr><td colspan="15" align="right">Continued on next page.....</td></tr><br pagebreak="true" />';   
        }
        $output .='<tr align="left" style=" color:#000;font-size:10px;">
        ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
                            <h5>Tax Summary </h5>
                            <th width="7%;" style="text-align:right;">Taxable </th>';
        if(!$igstflag){
            $output .='<th width="10%;" style="text-align:right;">CGST%</th>
                            <th width="10%;" style="text-align:right;">CGST Amt</th>
                            <th width="10%;" style="text-align:right;">SGST%</th>
                            <th width="10%;" style="text-align:right;">SGST Amt</th>';
        }else{
            $output .='<th width="10%;" style="text-align:right;">IGST%</th>
                            <th width="10%;" style="text-align:right;">IGST Amt</th>';
        }
        $output .='<th width="10%;" style="text-align:right;">CESS%</th>
                            <th width="10%;" style="text-align:right;">CESS Amt</th>
                            </tr>';

        foreach ($tax as $_date) {

            $output .='<tr style="font-size:10px;border: 1px solid black;">
                    
                              <td align="right">
                                '.number_format((float)$_date->item_tax, 2, '.', '').'
                              </td>';
            if(!$igstflag){
                $output .='<td align="right">
                                '.$_date->cgst_rate.'
                              </td>
                              <td align="right">
                                '.$_date->cgst_total.'
                              </td>
                              <td align="right">
                                '.$_date->sgst_rate.'
                              </td>
                              <td align="right">
                                '.$_date->sgst_total.'
                              </td>';
            }else{
                $output .='<td align="right">
                                '.$_date->igst_rate.'
                              </td>
                              <td align="right">
                                '.$_date->igst_total.'
                              </td>';
            }
            $output .='<td align="right">
                                '.$_date->cess_rate.'
                              </td>
                              <td align="right">
                                '.$_date->cess_total.'
                              </td>
                              
                            </tr>';
            $cgst_total+=$_date->cgst_total;
            $sgst_total+=$_date->sgst_total;
            $cess_total+=$_date->cess_total;
        }
        $output .='
                            <tr><td></td></tr><hr /><tr style="font-size:12px; ">
                            <td width="70%">
                            <span style="font-weight:bold;">Total Value (In Words) Rs. : '.strtoupper($this->utils_model->convertNum(round($data[0]->grand_total))).' ONLY</span><br/>&nbsp;&nbsp;Declaration:Certified that the Particulars given above are true and correct and the amount indicated <br/>&nbsp;&nbsp;<span style="font-weight:bold;">For '.$company['company_name'].'.</span> <br/>&nbsp;&nbsp;Name : <br/>&nbsp;&nbsp;Designation:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-weight:bold;">Receivers Stamp & Sign.</span>
                            </td>
                            <td width="30%">   
                            TOTAL AMT:'.number_format((float)$data[0]->grand_total, 2, '.', '').'<br/>&nbsp;&nbsp;CGST AMT:'.round($cgst_total,2).'<br/>&nbsp;&nbsp;SGST AMT :'.round($sgst_total,2).'<br/>&nbsp;&nbsp;CESS AMT:'.round($cess_total,2).'<br/>&nbsp;&nbsp;<span style="font-weight:bold;">NET AMOUNT :'.round($data[0]->grand_total,2).'     </span>
                            </td>
                            </tr>';
                             $output .='<tr><td>Genetared By : '.$salesperson->fname.' '.$salesperson->lname.'</td></tr>';
                            $output .='<tr><td>'.$company['invoice_footer'].'</td></tr>';
                           

        $output .='</table>';

        return $output;

        /*$pdf->writeHTML($output, true, false, true, false, '');

        $filePath = realpath(APPPATH).'/Invoice_'.$data[0]->invoice_number.'.pdf';

        return $filePath;*/

    }

    public function createPdfInDesktop($invoiceId,$invoice_number){

        $output = $this->utils_model->createdPdfOutput($invoiceId);
        $pdf = $this->getPDFObj($output);

            //Close and output PDF document
        $pdf->Output($invoice_number.'.pdf', 'I');

    }


    public function createPdfInApp($invoiceId, $invoiceNumber){


        $output = $this->createdPdfOutput($invoiceId);

        $filePath = $this->returnFilePath($output, $invoiceId, $invoiceNumber);

        return $filePath;
    }

    public function returnFilePath($output, $invoiceId, $invoiceNumber)
    {

        $pdf = $this->getPDFObj($output);

        $filePath = realpath(APPPATH).'/'.''.$invoiceNumber.'.pdf';
        $pdf->Output($filePath, 'F');
        return $filePath;
    }

    public function save_barcode($text = null, $bcs = 'code128', $height = 56, $stext = 1, $get_be = false)
    {

        $drawText = ($stext != 1) ? false : true;
        $this->load->library('zend');
        $this->zend->load('Zend/Barcode');
        $barcodeOptions = array('text' => $text, 'barHeight' => $height, 'drawText' => $drawText, 'factor' => ($get_be ? 2 : 1));
        $rendererOptions = array('imageType' => 'jpg', 'horizontalPosition' => 'center', 'verticalPosition' => 'middle');
        $imageResource = Zend_Barcode::draw($bcs, 'image', $barcodeOptions, $rendererOptions);
        ob_start();
        imagepng($imageResource);
        $imagedata = ob_get_contents();
        ob_end_clean();
        if ($get_be) {
            return 'data:image/png;base64,'.base64_encode($imagedata);
        }
        return '<img src="data:image/png;base64,'.base64_encode($imagedata).'" alt="{$text}" class="bcimg" />';

    }

    public function getPDFObj($output)
    {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Logicowise Systems Pvt Ltd.');
        $pdf->SetTitle('Invoice');
        $pdf->SetSubject('Invoice');

        // set header and footer fonts
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }

        // ---------------------------------------------------------
        //$pdf->SetAutoPageBreak(true, 150);
        // set font
        $pdf->SetFont('helvetica', '', 12, '', true);
        $pdf->SetMargins('1', '2','2', true);
        // add a page
        $pdf->AddPage();
        $params = $pdf->serializeTCPDFtagParameters(array('CODE 39', 'C39', '', '', 80, 30, 0.4, array('position'=>'S', 'border'=>true, 'padding'=>4, 'fgcolor'=>array(0,0,0), 'bgcolor'=>array(255,255,255), 'text'=>true, 'font'=>'helvetica', 'fontsize'=>8, 'stretchtext'=>4), 'N'));

        $pdf->writeHTML($output, true, false, true, false, '');

        return $pdf;
    }

    public function addAuditInformation($user_id,$company_id,$function,$action)
    {
        $auditData=array(
            'user_id'=> $user_id,
            'company_id'=> $company_id,
            'date'=> date('Y-m-d H:i:s'),
            'function'=> $function,
            'action' => $action,
        );
        if($this->db->insert('audit_table',$auditData))
            return true;
        else
            return false;        
    }

    public function getCompanyIdBySaleId($id)
    {
        $this->db->select('company_id');
        $this->db->from('sales');
        $this->db->where('sales.id',$id);
        return $this->db->get()->row()->company_id;
    }



        public function createdDeliveryPdfOutput($id)
    {
        if(!empty($id))
        {

        $items = $this->settings_model->getSalesItemByIdMulti($id);
        }
        else
        {
            $items=array();
        }
        $company_id = $this->input->post('company') ? $this->input->post('company') : NULL;
        $customer = $this->input->post('customer') ? $this->input->post('customer') : NULL;
        $salesperson = $this->input->post('salesperson') ? $this->input->post('salesperson') : NULL;
        $beat = $this->input->post('beat') ? $this->input->post('beat') : NULL;
        $start_date = $this->input->post('start_date') ? date('Y-m-d 00:00:00',strtotime($this->input->post('start_date'))) : NULL;
        $end_date = $this->input->post('end_date') ? date('Y-m-d 23:59:59',strtotime($this->input->post('end_date'))) : NULL;


        $customer= $this->settings_model->getCustomerdata($customer);
        
        $salesperson=$this->sales_model->getSalesPersonById($salesperson);
        $date="";
        if($start_date!='')
        {
            $date=" From ". date("d-m-Y", strtotime($start_date));
            if($end_date!='')
            {
                $date.=' TO '.date("d-m-Y", strtotime($end_date));
            }
        }

        $output = '';
        $output .= '
                <table width="100%" cellpadding="3" cellspacing="2">';

                 $output .=       '<tr><td colspan="3" align="center" style="font-weight:bold;font-size:20px">Products List</td></tr><br />';
                $output .= '<tr align="center" style="background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" ><td  colspan="3" rowspan="1" align="left">Customer:-'.(($customer)?($customer['name']):'').'</td></tr>';       
               
                $output .= '<tr align="center" style="background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" ><td  colspan="3" rowspan="1" align="left">Sales Person:-'.(($salesperson)?($salesperson->fname.' '.$salesperson->lname):'').'</td></tr>';     

                 $output .= '<tr align="center" style="background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" ><td  colspan="3" rowspan="1" align="left">Sales Person:-'.(($salesperson)?($salesperson->fname.' '.$salesperson->lname):'').'</td></tr>';          

                 $output .= '<tr align="center" style="background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" ><td  colspan="3" rowspan="1" align="left">Dates:-'.(($date)?($date):'').'</td></tr>';            
                
                $output .= '
                     
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" ><th width="10%;" rowspan="1" align="left">Sr</th><th width="45%;" rowspan="1" align="left">Name</th><th width="45%;" align="right" rowspan="1">Qty.</th></tr>
                            ';
       
       
      
        $output.='';

        $count=0;
       // echo " ".json_encode($items);die();
        if(count($items)>0)
        {
        for($i=0,$p=0;$i<count($items);$i++)
        {
// echo " 11".json_encode($items[$i]->product_name);die();
            if($count==12)
            {
                $count=0;
                $output .=       '<tr><td colspan="3" align="right">Continued on next page.....</td></tr><br pagebreak="true" />';
                 
              
                $output.='</tr>';
            }

            ++$count;
            $output .='<tr style="font-size:10px;border: 1px solid #000;"><td align="right" >
                                '.++$p.'</td><td align="left" style=" border-left: 1px dashed #918f8f;">
                                '.$items[$i]->product_name.'</td><td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.$items[$i]->quantity.'
                              </td></tr>';
           
           
        }
      
        }
        else
        {
             $output .=       '<tr><td colspan="3" align="center">No records found......</td></tr><br />';
        }
                           
        $output .= '<tr align="center" style="background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" ><td  colspan="3" rowspan="1" align="left"></td></tr>'; 
        $output .='</table>';
       // echo " ".$output;die();
        $pdf = $this->getPDFObj($output);

            //Close and output PDF document
        $pdf->Output('prodlist.pdf', 'D');

        

    }


     public function createdPdfOutputAll($ids)
    {  
 $output = '';
     foreach ($ids as $id) {
        # code...
    
        $data= $this->settings_model->getSalesdata($id);
        $barcode=$this->save_barcode($data[0]->invoice_number);
        $customer= $this->settings_model->getCustomerdata($data[0]->customer_id);
        //echo '<pre>';print_r($customer);die;
        $company= $this->settings_model->getCompanydata($data[0]->company_id);
        //echo '<pre>';print_r($company);die;
        $tax= $this->settings_model->getTaxdata($id);
        $salesperson=$this->sales_model->getSalesPersonById($data[0]->biller_id);
        $igstflag = false;
         $output1="";
        //echo $igstflag;die;
        if($company['state_id']!=$customer['state']){$igstflag = true;}

       
        $output .= '
                <table width="100%" cellpadding="3" cellspacing="2">';
                if(!empty($company['logo'])){
                    $output .= '<tr><td width="50%">';
                    if(file_exists(FCPATH.'assets/company_logo/logo/'.$company['logo'])){
                        $output .= '
                    <img src="'.base_url('assets/company_logo/logo/'.$company['logo'].'').'" >';}$output .= '</td></tr>';
                }
                $output .= '
                     <tr style="color:#000;font-size:12px;" cellspacing="3">
                                
                                <td colspan="2" width="25%" style="font-size:12px;" >
                                    <span style="font-weight:bold;">TAX INVOICE</span> <br/>&nbsp;
                                    INVOICE NO :'.$data[0]->invoice_number.'<br/>&nbsp;&nbsp;INVOICE DATE :'.date('d/m/Y',strtotime($data[0]->date)).'
                                </td>
                                                             
                            </tr><tr><td width="100%">---------------------------------------------------------------------------------------------------------------------------------------------</td></tr><tr style="color:#000;">
                                <td colspan="2" width="50%" style="font-size:12px;">
                                Details of Receiver (Billed to)<br/>&nbsp;
                                 <span style="font-weight:bold;">'.$customer['business_name'].'</span><br/>&nbsp;
                                   '.$customer['address'].','.$customer['city'].'<br />&nbsp;&nbsp;State :'.$customer['statename'].' (Code:'.$customer['state'].')<br />&nbsp;&nbsp;Mobile :'.$customer['phone'].'
                                </td>
                                <td width="50%" style="font-size:12px;" colspan="6">
                                    Details of Consignee (Shipped to)<br/>&nbsp;
                                 <span >Contact Person :'.$customer['name'].'  (Cust ID:'.$customer['id'].')</span><br/>&nbsp;&nbsp;<span >Beat/Area :'.$customer['bit'].'  ('.$customer['city'].')</span><br><span style="font-weight:bold;">
                                    GSTIN :'.$customer['vat_no'].'</span><br/>&nbsp;&nbsp;<span style="font-weight:bold;">FSSAI NO :'.$customer['fssai_no'].' </span>
                                </td>
                                
                            </tr><tr><td colspan="7"><hr /></td></tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;" >
                            
                            <th width="3%;" rowspan="2" align="left">Sr</th>
                            <th width="7%;" rowspan="2" align="left">Code</th>
                            <th width="10%;" rowspan="2" align="left">Description</th>
                            <th width="8%;"  rowspan="2">HSN</th>
                            <th width="6%;" rowspan="2">MRP</th>
                            
                            <th width="4%;" rowspan="2">Qty.</th>
                            <th width="7%;" rowspan="2">Unit</th>
                            <th width="6%;" rowspan="2">Rate</th>
                            
                            ';
        if(!$igstflag){
            $output.='
                            <th width="12.5%;" colspan="2">CGST </th>
                            <th width="12.5%;" colspan="2">SGST </th>';
        }else{
            $output.='<th width="12.5%;" colspan="2">IGST </th>';
        }
        $output.='<th width="12.5%;" colspan="2">CESS </th>
        <th width="8%;" rowspan="2" align="left">Total Amt</th>
                        </tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;">';
        if(!$igstflag){
            $output.='
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
        }else{
            $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
        }
        $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        </tr>';

        $count=0;$cgst_total=0;$sgst_total=0;$cess_total=0;
        for($i=0,$p=0;$i<count($data);$i++)
        {
            if($count==12)
            {
                $count=0;
                $output .=       '<tr><td colspan="15" align="right">Continued on next page.....</td></tr><br pagebreak="true" />';
                 if(!empty($company['logo'])){
                    $output .= '<tr><td width="50%">';
                    if(file_exists(FCPATH.'assets/company_logo/logo/'.$company['logo'])){
                        $output .= '
                    <img src="'.base_url('assets/company_logo/logo/'.$company['logo'].'').'" >';}$output .= '</td></tr>';
                }
                $output .= '
                      <tr style="color:#000;font-size:12px;" cellspacing="3">
                                <td width="50%" >
                                <span style="font-weight:bold;">'.$company['company_name'].'</span><br/>&nbsp;
                               '.$company['address'].','.$company['city'].'<br />&nbsp;&nbsp;State :'.$company['state'].'<br />&nbsp;&nbsp;Mobile :'.$company['mobile'].'<br>&nbsp;&nbsp;Email :'.$company['email'].'
                                </td>
                                <td width="25%" style="font-size:12px;" colspan="6">
                                    <span style="font-weight:bold;">TAX INVOICE</span> <br/>&nbsp;
                                    INVOICE NO :'.$data[0]->invoice_number.'<br/>&nbsp;&nbsp;INVOICE DATE :'.date('d/m/Y',strtotime($data[0]->date)).'<br/>&nbsp;&nbsp;<span style="font-weight:bold;">GSTIN:'.$company['gst_number'].'  </span><br/>&nbsp;&nbsp;<span style="font-weight:bold;">FSSAI NO :'.$company['fssai_number'].' </span>
                                </td>
                                <td width="25%" style="font-size:12px;" >
                                    '.$barcode.'
                                </td>
                                
                            </tr><tr><td width="100%">---------------------------------------------------------------------------------------------------------------------------------------------</td></tr><tr style="color:#000;padding-top:10px;">
                                <td width="50%" style="font-size:12px;">
                                Details of Receiver (Billed to)<br/>&nbsp;
                                 <span style="font-weight:bold;">'.$customer['business_name'].'</span><br/>&nbsp;
                                   '.$customer['address'].','.$customer['city'].'<br />&nbsp;&nbsp;State :'.$customer['statename'].'<br />&nbsp;&nbsp;Mobile :'.$customer['phone'].'
                                </td>
                                <td width="50%" style="font-size:12px;" colspan="6">
                                    Details of Consignee (Shipped to)<br/>&nbsp;
                                 <span >Contact Person :'.$customer['name'].'  (Cust ID:'.$customer['id'].')</span><br/>&nbsp;&nbsp;<span >Beat/Area :'.$customer['bit'].'  ('.$customer['city'].')</span><br/><span style="font-weight:bold;">
                                    GSTIN :'.$customer['vat_no'].'</span><br/>&nbsp;&nbsp;<span style="font-weight:bold;">FSSAI NO :'.$customer['fssai_no'].' </span>
                                </td>
                                
                            </tr><tr><td colspan="7"><hr /></td></tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;">
                            
                            <th width="3%;" rowspan="2" align="left">Sr</th>
                            <th width="7%;" rowspan="2" align="left">Code</th>
                            <th width="10%;" rowspan="2" align="left">Description</th>
                            <th width="8%;"  rowspan="2">HSN</th>
                            <th width="6%;" rowspan="2">MRP</th>
                            
                            <th width="4%;" rowspan="2">Qty.</th>
                            <th width="7%;" rowspan="2">Unit</th>
                            <th width="6%;" rowspan="2">Rate</th>
                            
                            ';
                if(!$igstflag){
                    $output.='
                            <th width="12.5%;" colspan="2">CGST </th>
                            <th width="12.5%;" colspan="2">SGST </th>';
                }else{
                    $output.='<th width="12.5%;" colspan="2">IGST </th>';
                }
                $output.='<th width="12.5%;" colspan="2">CESS </th>
                <th width="8%;" rowspan="2" align="left">Total Amt</th>
                        </tr>
                        <tr align="center" style=" background-color:#DEDEDE;color:#000;font-size:10px;font-weight:900;">';
                if(!$igstflag){
                    $output.='
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        <th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
                }else{
                    $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>';
                }
                $output.='<th width="4.5%;">%</th>
                        <th width="8%;">amt</th>
                        </tr>';
            }

            ++$count;
            $output .='<tr style="font-size:10px;border: 1px solid #000;">
                              <td align="right" >
                                '.++$p.'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->item_code.'
                              </td>
                              <td align="left" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->product_name.'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->gst_code.'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format($data[$i]->prod_mrp, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.(int)$data[$i]->quantity.'
                              </td>
                              <td align="left" style=" border-left: 1px dashed #918f8f;">
                                '.$data[$i]->items_unit.' ('.(int)$data[$i]->items_unit_size.' ' .$data[$i]->prod_unit.') 
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->net_unit_price, 2, '.', '').'
                              </td>';
            if(!$igstflag){
                $output .='<td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cgst_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cgst_amt, 2, '.', '').'
                              </td>
                               <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->sgst_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->sgst_amt, 2, '.', '').'
                              </td>';}else{
                $output .= '<td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->igst_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->igst_amt, 2, '.', '').'
                              </td>';
            }
            $output .='<td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cess_rate, 2, '.', '').'
                              </td>
                              <td align="right" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->cess_amt, 2, '.', '').'
                              </td>
                              <td align="center" style=" border-left: 1px dashed #918f8f;">
                                '.number_format((float)$data[$i]->subtotal, 2, '.', '').'
                              </td>

                            </tr>';
        }
        if($company['logo'] && $count > 12/2)
        {
            $output .=       '<tr><td colspan="15" align="right">Continued on next page.....</td></tr><br pagebreak="true" />';   
        }
        $output .='<tr align="left" style=" color:#000;font-size:10px;">
        ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
                            <h5>Tax Summary </h5>
                            <th width="7%;" style="text-align:right;">Taxable </th>';
        if(!$igstflag){
            $output .='<th width="10%;" style="text-align:right;">CGST%</th>
                            <th width="10%;" style="text-align:right;">CGST Amt</th>
                            <th width="10%;" style="text-align:right;">SGST%</th>
                            <th width="10%;" style="text-align:right;">SGST Amt</th>';
        }else{
            $output .='<th width="10%;" style="text-align:right;">IGST%</th>
                            <th width="10%;" style="text-align:right;">IGST Amt</th>';
        }
        $output .='<th width="10%;" style="text-align:right;">CESS%</th>
                            <th width="10%;" style="text-align:right;">CESS Amt</th>
                            </tr>';

        foreach ($tax as $_date) {

            $output .='<tr style="font-size:10px;border: 1px solid black;">
                    
                              <td align="right">
                                '.number_format((float)$_date->item_tax, 2, '.', '').'
                              </td>';
            if(!$igstflag){
                $output .='<td align="right">
                                '.$_date->cgst_rate.'
                              </td>
                              <td align="right">
                                '.$_date->cgst_total.'
                              </td>
                              <td align="right">
                                '.$_date->sgst_rate.'
                              </td>
                              <td align="right">
                                '.$_date->sgst_total.'
                              </td>';
            }else{
                $output .='<td align="right">
                                '.$_date->igst_rate.'
                              </td>
                              <td align="right">
                                '.$_date->igst_total.'
                              </td>';
            }
            $output .='<td align="right">
                                '.$_date->cess_rate.'
                              </td>
                              <td align="right">
                                '.$_date->cess_total.'
                              </td>
                              
                            </tr>';
            $cgst_total+=$_date->cgst_total;
            $sgst_total+=$_date->sgst_total;
            $cess_total+=$_date->cess_total;
        }
        $output .='
                            <tr><td></td></tr><hr /><tr style="font-size:12px; ">
                            <td width="70%">
                            <span style="font-weight:bold;">Total Value (In Words) Rs. : '.strtoupper($this->utils_model->convertNum(round($data[0]->grand_total))).' ONLY</span><br/>&nbsp;&nbsp;Declaration:Certified that the Particulars given above are true and correct and the amount indicated <br/>&nbsp;&nbsp;<span style="font-weight:bold;">For '.$company['company_name'].'.</span> <br/>&nbsp;&nbsp;Name : <br/>&nbsp;&nbsp;Designation:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="font-weight:bold;">Receivers Stamp & Sign.</span>
                            </td>
                            <td width="30%">   
                            TOTAL AMT:'.number_format((float)$data[0]->grand_total, 2, '.', '').'<br/>&nbsp;&nbsp;CGST AMT:'.round($cgst_total,2).'<br/>&nbsp;&nbsp;SGST AMT :'.round($sgst_total,2).'<br/>&nbsp;&nbsp;CESS AMT:'.round($cess_total,2).'<br/>&nbsp;&nbsp;<span style="font-weight:bold;">NET AMOUNT :'.round($data[0]->grand_total,2).'     </span>
                            </td>
                            </tr>';
                             $output .='<tr><td>Genetared By : '.$salesperson->fname.' '.$salesperson->lname.'</td></tr>';
                            $output .='<tr><td>'.$company['invoice_footer'].'</td></tr>';
                           

        $output .='</table>';

         }

       $pdf = $this->getPDFObj($output);

            //Close and output PDF document
        $pdf->Output('salelist.pdf', 'D');

        /*$pdf->writeHTML($output, true, false, true, false, '');

        $filePath = realpath(APPPATH).'/Invoice_'.$data[0]->invoice_number.'.pdf';

        return $filePath;*/

    }

}