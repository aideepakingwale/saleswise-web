<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class Reports extends MY_Controller
{
 
    function __construct()
    {
        parent:: __construct();

        $this->load->library('form_validation');
        $this->load->model('company_model');
        $this->load->model('reports_model');
        $this->load->model('settings_model');
        $this->load->model('customer_model');
        $this->load->model('login_model');
    }

    public function best_sellers($warehouse_id = NULL)
    {
        $company_id=$_SESSION['company_id'];
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        $y1 = date('Y', strtotime('-1 month'));
        $m1 = date('m', strtotime('-1 month'));
        $m1sdate = $y1.'-'.$m1.'-01 00:00:00';
        $m1edate = $y1.'-'.$m1.'-'. days_in_month($m1, $y1) . ' 23:59:59';
        $data['m1'] = date('M Y', strtotime($y1.'-'.$m1));
        $data['m1bs'] = $this->reports_model->getBestSeller($m1sdate, $m1edate, $company_id);
        $y2 = date('Y', strtotime('-2 months'));
        $m2 = date('m', strtotime('-2 months'));
        $m2sdate = $y2.'-'.$m2.'-01 00:00:00';
        $m2edate = $y2.'-'.$m2.'-'. days_in_month($m2, $y2) . ' 23:59:59';
        $data['m2'] = date('M Y', strtotime($y2.'-'.$m2));
        $data['m2bs'] = $this->reports_model->getBestSeller($m2sdate, $m2edate, $company_id);
        $y3 = date('Y', strtotime('-3 months'));
        $m3 = date('m', strtotime('-3 months'));
        $m3sdate = $y3.'-'.$m3.'-01 23:59:59';
        $data['m3'] = date('M Y', strtotime($y3.'-'.$m3)).' - '.$data['m1'];
        $data['m3bs'] = $this->reports_model->getBestSeller($m3sdate, $m1edate, $company_id);
        $y4 = date('Y', strtotime('-12 months'));
        $m4 = date('m', strtotime('-12 months'));
        $m4sdate = $y4.'-'.$m4.'-01 23:59:59';
        $data['m4'] = date('M Y', strtotime($y4.'-'.$m4)).' - '.$data['m1'];
        $data['m4bs'] = $this->reports_model->getBestSeller($m4sdate, $m1edate, $company_id);
        $data['template']='reports/best_sellers';
        $data['page']='Best Sellers';
        $data['title']='Best Sellers';
        $this->admin_layout($data);

    }

    public function customersold()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        $data['template']='reports/customers';
        $data['page']='Top Buying Customers';
        $data['title']='Top Buying Customers';
        $data['customers']=$this->reports_model->getTopBuyingCustomers();
        $this->admin_layout($data);
    }

    public function customers()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        $data['template']='reports/customers';
        $data['page']='Top Buying Customers';
        $data['title']='Top Buying Customers';
        $data['customers']=$this->reports_model->getTopBuyingCustomers();
        $this->admin_layout($data);
    }

    public function getCustomerReport($pdf = NULL, $xls = NULL)
    {
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))) : NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : NULL;
        if ($pdf || $xls) {
        $this->db
                ->select("business_name,customers.name, phone, email,CONCAT(" . $this->db->dbprefix('bit') . ".bit, ' (', " . $this->db->dbprefix('bit') . ".city, ')') as bit, count(" . $this->db->dbprefix('sales') . ".id) as total, COALESCE(sum(grand_total), 0) as total_amount, COALESCE(sum(paid), 0) as paid, ( COALESCE(sum(grand_total), 0) - COALESCE(sum(paid), 0)) as balance", FALSE)
                ->from("customers")
                ->join('sales', 'sales.customer_id=customers.id')
                ->join('bit', 'bit.id=customers.bit_id')
                ->where('customers.company_id',$_SESSION['company_id'])
                ->group_by('customers.id');
            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {
               // $this->load->library('excel');
                 $excel = new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Customer Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Company');
                $excel->getActiveSheet()->SetCellValue('B1', 'Contact Person');
                $excel->getActiveSheet()->SetCellValue('C1', 'Mobile No');
                $excel->getActiveSheet()->SetCellValue('D1', 'Email');
                $excel->getActiveSheet()->SetCellValue('E1', 'Beat/Area');
                $excel->getActiveSheet()->SetCellValue('F1', 'Total Orders');
                $excel->getActiveSheet()->SetCellValue('G1', 'Grand Total');
                $excel->getActiveSheet()->SetCellValue('H1', 'Paid');
                $excel->getActiveSheet()->SetCellValue('I1', 'Balance');
                
                $row = 2;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->business_name);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->name);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->phone.' ');
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->email);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->bit.' ');
                    $excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->total.' ');
                    $excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->total_amount.' ');
                    $excel->getActiveSheet()->SetCellValue('H' . $row, $data_row->paid.' ');
                    $excel->getActiveSheet()->SetCellValue('I' . $row, $data_row->balance.' ');
                    $row++;
                }
               

                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
                
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'customer_report';
               $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error', 'Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

    } else {
        $this->load->library('datatables');
            $this->datatables
        ->select("business_name,customers.name,phone, email,CONCAT(" . $this->db->dbprefix('bit') . ".bit, ' (', " . $this->db->dbprefix('bit') . ".city, ')') as bit, count(" . $this->db->dbprefix('sales') . ".id) as total, COALESCE(sum(grand_total), 0) as total_amount, COALESCE(sum(paid), 0) as paid, ( COALESCE(sum(grand_total), 0) - COALESCE(sum(paid), 0)) as balance", FALSE)
        ->from("customers")
        ->join('sales', 'sales.customer_id=customers.id')
        ->join('bit', 'bit.id=customers.bit_id')
        ->where('customers.company_id',$_SESSION['company_id'])
        ->group_by('customers.id');
        if ($start_date && $end_date) 
        {
            $this->db->where($this->db->dbprefix('sales') . ".date >=", $start_date);
            $this->db->where($this->db->dbprefix('sales') . ".date <=", $end_date);
        }
        echo $this->datatables->generate();

        }    

    }

    public function salesman()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        $data['template']='reports/salesman';
        $data['page']='Top Salesman';
        $data['title']='Top Salesman';
        $data['area']=$this->reports_model->getArea();
        $data['salespersons'] = $this->reports_model->getSalespersons();
        $this->admin_layout($data);
    }

    public function getSalesmanByArea($pdf = NULL, $xls = NULL)
    {
        $area = $this->input->get('area') ? $this->input->get('area') : NULL;
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))) : NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : NULL;
        $biller = $this->input->get('biller') ? $this->input->get('biller') : NULL;
        if ($pdf || $xls) {
        $this->db
            ->select("users.fname,users.lname, mobile, email, count(" . $this->db->dbprefix('sales') . ".id) as total, COALESCE(sum(grand_total), 0) as total_amount", FALSE)
            ->from("users")
            ->join('sales', 'sales.biller_id=users.id')
            ->where('users.company_id',$_SESSION['company_id'])
            ->group_by('users.id');
        if($area)
        {
            $this->datatables->join("customers","customers.id=sales.customer_id");
            $this->datatables->where('customers.bit_id',$area);
        }
        if ($start_date && $end_date) 
        {
            $this->db->where($this->db->dbprefix('sales') . ".date >=", $start_date);
            $this->db->where($this->db->dbprefix('sales') . ".date <=", $end_date);
        }
        if($biller)
        {
            $this->datatables->where('sales.biller_id',$biller);
        }
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
        } else {
            $data = NULL;
        }

        if (!empty($data)) {
            //$this->load->library('excel');
            $excel=new Spreadsheet();
            $excel->setActiveSheetIndex(0);
            $excel->getActiveSheet()->setTitle('Salesman Report');
            $excel->getActiveSheet()->SetCellValue('A1', 'First Name');
            $excel->getActiveSheet()->SetCellValue('B1', 'Last Name');
            $excel->getActiveSheet()->SetCellValue('C1', 'Mobile');
            $excel->getActiveSheet()->SetCellValue('D1', 'Email');
            $excel->getActiveSheet()->SetCellValue('E1', 'Total');
            $excel->getActiveSheet()->SetCellValue('F1', 'Total Amt');
                
            $row = 2;
            foreach ($data as $data_row) {
                $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->fname);
                $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->lname);
                $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->mobile);
                $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->email);
                $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->total);
                $excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->total_amount);
                $row++;
            }
               

            $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
            $excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
            $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
            $excel->getActiveSheet()->getColumnDimension('D')->setWidth(35);
            $excel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
            $excel->getActiveSheet()->getColumnDimension('F')->setWidth(10);
                
            $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


            $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'salesman_report';
               $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

        }
        $this->session->set_flashdata('error', 'Nothing found');
        redirect($_SERVER["HTTP_REFERER"]);

    } else {
        $this->load->library('datatables');
            $this->datatables
        ->select("users.fname,users.lname, mobile, users.email, count(" . $this->db->dbprefix('sales') . ".id) as total, COALESCE(sum(grand_total), 0) as total_amount", FALSE)
        ->from("users")
        ->join('sales', 'sales.biller_id=users.id')
        ->where('users.company_id',$_SESSION['company_id'])
        ->group_by('users.id');
        if($area)
        {
            $this->datatables->join("customers","customers.id=sales.customer_id");
            $this->datatables->where('customers.bit_id',$area);
        }
        if ($start_date && $end_date) 
        {
            $this->db->where($this->db->dbprefix('sales') . ".date >=", $start_date);
            $this->db->where($this->db->dbprefix('sales') . ".date <=", $end_date);
        }
        if($biller)
        {
            $this->datatables->where('sales.biller_id',$biller);
        }
        echo $this->datatables->generate();
    }

    }
    public function overview_chart()
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        $data['template']='reports/index';
        $data['page']='Overview Chart';
        $data['title']='Overview Chart';
        $data['monthly_sales'] = $this->reports_model->getChartData($_SESSION['company_id']);
        $this->admin_layout($data);
    }
    
    public function users()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        $data['template']='reports/users';
        $data['page']='Users';
        $data['title']='Users';
        $data['users']=$this->reports_model->getUsers();
        $this->admin_layout($data);
    }
    public function sales()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $data['customers'] = $this->reports_model->getCustomers();
        $data['salespersons'] = $this->reports_model->getSalespersons();
        $data['products'] = $this->reports_model->getProducts();
        $data['template']='reports/sales';
        $data['page']='Sales';
        $data['title']='Sales';
        $this->admin_layout($data);
    }

    function getSalesReport($pdf = NULL, $xls = NULL)
    {
        $product = $this->input->get('product') ? $this->input->get('product') : NULL;
        $customer = $this->input->get('customer') ? $this->input->get('customer') : NULL;
        $biller = $this->input->get('biller') ? $this->input->get('biller') : NULL;
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))): NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : NULL;
        if ($pdf || $xls) {

            $this->db
                ->select("date, invoice_number, users.fname, customer, GROUP_CONCAT(CONCAT(" . $this->db->dbprefix('sale_items') . ".product_name, ' (', " . $this->db->dbprefix('sale_items') . ".quantity, ')') SEPARATOR '\n') as iname, grand_total, paid, payment_status", FALSE)
                ->from('sales')
                ->join('sale_items', 'sale_items.sale_id=sales.id', 'left')
                ->join('users','users.id=sales.biller_id')
                ->group_by('sales.id')
                ->order_by('sales.date desc')
                ->where('sales.company_id',$_SESSION['company_id']);

            if ($product) {
                $this->db->where('sale_items.product_id', $product);
            }
            if ($biller) {
                $this->db->where('sales.biller_id', $biller);
            }
            if ($customer) {
                $this->db->where('sales.customer_id', $customer);
            }
            if ($start_date) {
                $this->db->where($this->db->dbprefix('sales').'.date BETWEEN "' . $start_date . '" and "' . $end_date . '"');
            }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {

                $excel=new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Sales Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Date');
                $excel->getActiveSheet()->SetCellValue('B1', 'Invoice No');
                $excel->getActiveSheet()->SetCellValue('C1', 'Salesperson');
                $excel->getActiveSheet()->SetCellValue('D1', 'Customer');
                $excel->getActiveSheet()->SetCellValue('E1', 'Product (Qty)');
                $excel->getActiveSheet()->SetCellValue('F1', 'Grand Total');
                $excel->getActiveSheet()->SetCellValue('G1', 'Paid');
                $excel->getActiveSheet()->SetCellValue('H1', 'Balance');
                $excel->getActiveSheet()->SetCellValue('I1', 'Payment Status');

                $row = 2;
                $total = 0;
                $paid = 0;
                $balance = 0;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, date('d-m-Y',strtotime($data_row->date)));
                        
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->invoice_number);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->fname);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->customer);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->iname);
                    $excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->grand_total);
                    $excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->paid);
                    $excel->getActiveSheet()->SetCellValue('H' . $row, ($data_row->grand_total - $data_row->paid).'');
                    $excel->getActiveSheet()->SetCellValue('I' . $row, $data_row->payment_status);
                    $total += $data_row->grand_total;
                    $paid += $data_row->paid;
                    $balance += ($data_row->grand_total - $data_row->paid);
                    $row++;
                }
                $excel->getActiveSheet()->getStyle("F" . $row . ":H" . $row)->getBorders()
                    ->getTop()->setBorderStyle(Border::BORDER_MEDIUM);
                $excel->getActiveSheet()->SetCellValue('F' . $row, $total.'');
                $excel->getActiveSheet()->SetCellValue('G' . $row, $paid.'');
                $excel->getActiveSheet()->SetCellValue('H' . $row, $balance.'');

                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
                $excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $excel->getActiveSheet()->getStyle('E2:E' . $row)->getAlignment()->setWrapText(true);
                $filename = 'sales_report';
                $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error','Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        } else {

            $si = "( SELECT sale_id, product_id, serial_no, GROUP_CONCAT(CONCAT({$this->db->dbprefix('sale_items')}.product_name, '__', {$this->db->dbprefix('sale_items')}.quantity) SEPARATOR '___') as item_nane from {$this->db->dbprefix('sale_items')} ";
            if ($product) {
                $si .= " WHERE {$this->db->dbprefix('sale_items')}.product_id = {$product} ";
            }
            $si .= " GROUP BY {$this->db->dbprefix('sale_items')}.sale_id ) FSI";
            $this->load->library('datatables');
            $this->datatables
                ->select("DATE_FORMAT(date, '%Y-%m-%d %T') as date, invoice_number, users.fname, customer, FSI.item_nane as iname, grand_total, paid, (grand_total-paid) as balance, payment_status, {$this->db->dbprefix('sales')}.id as id", FALSE)
                ->from('sales')
                ->join($si, 'FSI.sale_id=sales.id', 'left')
                ->join('users','users.id=sales.biller_id')
                ->where('sales.company_id',$_SESSION['company_id']);
            if ($product) {
                $this->datatables->where('FSI.product_id', $product, FALSE);
            }
           
            if ($biller) {
                $this->datatables->where('sales.biller_id', $biller);
            }
            if ($customer) {
                $this->datatables->where('sales.customer_id', $customer);
            }
            if ($start_date) {
                $this->datatables->where($this->db->dbprefix('sales').'.date BETWEEN "' . $start_date . '" and "' . $end_date . '"');
            }

            echo $this->datatables->generate();
        }

        

    }

     function staff_report($user_id = NULL, $year = NULL, $month = NULL, $pdf = NULL, $cal = 0)
    {
        if (!$user_id) {
            $this->session->set_flashdata('error', "No user selected");
            redirect('reports/users');
        }
        $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
        $this->data['sales'] = $this->reports_model->getStaffSales($user_id);
        $data['customers'] = $this->reports_model->getCustomers();
        $data['salespersons'] = $this->reports_model->getSalespersons();
        //$this->data['billers'] = $this->site->getAllCompanies('biller');

        if (!$year) {
            $year = date('Y');
        }
        if (!$month || $month == '#monthly-con') {
            $month = date('m');
        }
        $config = array(
            'show_next_prev' => TRUE,
            'next_prev_url' => base_url('reports/staff_report/'.$user_id),
            'month_type' => 'long',
            'day_type' => 'long'
        );

        $config['template'] = '{table_open}<div class="table-responsive"><table border="0" cellpadding="0" cellspacing="0" class="table table-bordered dfTable reports-table">{/table_open}
        {heading_row_start}<tr>{/heading_row_start}
        {heading_previous_cell}<th class="text-center"><a href="{previous_url}">&lt;&lt;</a></th>{/heading_previous_cell}
        {heading_title_cell}<th class="text-center" colspan="{colspan}" id="month_year">{heading}</th>{/heading_title_cell}
        {heading_next_cell}<th class="text-center"><a href="{next_url}">&gt;&gt;</a></th>{/heading_next_cell}
        {heading_row_end}</tr>{/heading_row_end}
        {week_row_start}<tr>{/week_row_start}
        {week_day_cell}<td class="cl_wday">{week_day}</td>{/week_day_cell}
        {week_row_end}</tr>{/week_row_end}
        {cal_row_start}<tr class="days">{/cal_row_start}
        {cal_cell_start}<td class="day">{/cal_cell_start}
        {cal_cell_content}
        <div class="day_num">{day}</div>
        <div class="content">{content}</div>
        {/cal_cell_content}
        {cal_cell_content_today}
        <div class="day_num highlight">{day}</div>
        <div class="content">{content}</div>
        {/cal_cell_content_today}
        {cal_cell_no_content}<div class="day_num">{day}</div>{/cal_cell_no_content}
        {cal_cell_no_content_today}<div class="day_num highlight">{day}</div>{/cal_cell_no_content_today}
        {cal_cell_blank}&nbsp;{/cal_cell_blank}
        {cal_cell_end}</td>{/cal_cell_end}
        {cal_row_end}</tr>{/cal_row_end}
        {table_close}</table></div>{/table_close}';

        $this->load->library('calendar', $config);
        $sales =  $user_id ? $this->reports_model->getStaffDailySales($user_id, $year, $month) : $this->reports_model->getDailySales($year, $month);
        if (!empty($sales)) {
            foreach ($sales as $sale) {
                $daily_sale[$sale->date] = "<table class='table table-bordered table-hover table-striped table-condensed data' style='margin:0;'><tr><td>Product Tax</td><td>" . $sale->tax1 . "</td></tr><tr><td>Total</td><td>" . $sale->total . "</td></tr></table>";
            }
        } else {
            $daily_sale = array();
        }
        $data['calender'] = $this->calendar->generate($year, $month, $daily_sale);
        if ($this->input->get('pdf')) {

        }
        $data['year'] = $year;
        $data['month'] = $month;
        $data['msales'] = $this->reports_model->getStaffMonthlySales($user_id, $year);
        $data['user_id'] = $user_id;
        $data['template']='reports/staff_report';
        $data['page']='Staff Report';
        $data['title']='Staff Report';
        $this->admin_layout($data);
    }

    function daily_sales($company_id = NULL, $year = NULL, $month = NULL, $pdf = NULL, $user_id = NULL)
    {
        $company_id = $_SESSION['company_id'];
        
        if (!$year) {
            $year = date('Y');
        }
        if (!$month) {
            $month = date('m');
        }
        /*if (!$this->Owner && !$this->Admin && !$this->session->userdata('view_right')) {
            $user_id = $this->session->userdata('user_id');
        }*/
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $config = array(
            'show_next_prev' => TRUE,
            'next_prev_url' => base_url('reports/daily_sales/'.($company_id ? $company_id : 0)),
            'month_type' => 'long',
            'day_type' => 'long'
        );

        $config['template'] = '{table_open}<div class="table-responsive"><table border="0" cellpadding="0" cellspacing="0" class="table table-bordered dfTable">{/table_open}
        {heading_row_start}<tr>{/heading_row_start}
        {heading_previous_cell}<th><a href="{previous_url}">&lt;&lt;</a></th>{/heading_previous_cell}
        {heading_title_cell}<th colspan="{colspan}" id="month_year" style="text-align:center;">{heading}</th>{/heading_title_cell}
        {heading_next_cell}<th><a href="{next_url}">&gt;&gt;</a></th>{/heading_next_cell}
        {heading_row_end}</tr>{/heading_row_end}
        {week_row_start}<tr>{/week_row_start}
        {week_day_cell}<td class="cl_wday">{week_day}</td>{/week_day_cell}
        {week_row_end}</tr>{/week_row_end}
        {cal_row_start}<tr class="days">{/cal_row_start}
        {cal_cell_start}<td class="day">{/cal_cell_start}
        {cal_cell_content}
        <div class="day_num">{day}</div>
        <div class="content">{content}</div>
        {/cal_cell_content}
        {cal_cell_content_today}
        <div class="day_num highlight">{day}</div>
        <div class="content">{content}</div>
        {/cal_cell_content_today}
        {cal_cell_no_content}<div class="day_num">{day}</div>{/cal_cell_no_content}
        {cal_cell_no_content_today}<div class="day_num highlight">{day}</div>{/cal_cell_no_content_today}
        {cal_cell_blank}&nbsp;{/cal_cell_blank}
        {cal_cell_end}</td>{/cal_cell_end}
        {cal_row_end}</tr>{/cal_row_end}
        {table_close}</table></div>{/table_close}';

        $this->load->library('calendar', $config);
        $sales = $user_id ? $this->reports_model->getStaffDailySales($user_id, $year, $month, $company_id) : $this->reports_model->getDailySales($year, $month, $company_id);

        if (!empty($sales)) {
            foreach ($sales as $sale) {
                $daily_sale[$sale->date] = "<table class='table table-bordered table-hover table-striped table-condensed data' style='margin:0;'><tr><td>Product Tax</td><td>" .number_format((float)$sale->tax1, 2, '.', '') . "</td></tr><tr><td>Total</td><td>" .number_format((float)$sale->total, 2, '.', '') . "</td></tr></table>";
            }
        } else {
            $daily_sale = array();
        }

        $data['calender'] = $this->calendar->generate($year, $month, $daily_sale);
        $data['year'] = $year;
        $data['month'] = $month;
        $data['template']='reports/daily';
        $data['page']='Daily Sales Report';
        $data['title']='Daily Sales Report';
        $this->admin_layout($data);

    }

    function monthly_sales($company_id = NULL, $year = NULL, $pdf = NULL, $user_id = NULL)
    {
        $company_id = $_SESSION['company_id'];
        if (!$year) {
            $year = date('Y');
        }
        $this->load->language('calendar');
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $data['year'] = $year;
        $data['sales'] = $user_id ? $this->reports_model->getStaffMonthlySales($user_id, $year, $company_id) : $this->reports_model->getMonthlySales($year, $company_id);
        $data['template']='reports/monthly';
        $data['page']='Monthly Sales Report';
        $data['title']='Monthly Sales Report';
        $this->admin_layout($data);

    }

    function gst()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        if ($this->input->post('start_date')) {
            $dt = "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
        } else {
            $dt = "Till " . $this->input->post('end_date');
        }
        $data['template']='reports/gst';
        $data['page']='GST Report';
        $data['title']='GST Report';
        $data['customers']=$this->reports_model->getCustomers();
        $this->admin_layout($data);
    }

    function getGSTReport($pdf = NULL, $xls = NULL)
    {
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))) : date('Y-m-d 00:00');
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : date('Y-m-d 23:59');
        $customer = $this->input->get('customer') ? $this->input->get('customer') : NULL;
        if ($pdf || $xls) {

            $this->db
                ->select("{$this->db->dbprefix('sales')}.id,DATE_FORMAT(date, '%d/%m/%Y') as Sale_Date,sales.customer as customer,sale_items.product_name,sale_items.tax_rate_id as GST_Rate,sale_items.gst_code as GSTCode,sale_items.quantity as Unit_Qty,sale_items.real_unit_price as Rate,sale_items.subtotal as Value,sale_items.cgst_rate,sale_items.sgst_rate, sale_items.igst_rate,sale_items.cgst_amt,sale_items.sgst_amt,sale_items.igst_amt,sale_items.cess_amt,sale_items.cess_rate")
                ->from('sales')
                ->join('sale_items', "{$this->db->dbprefix('sale_items')}.sale_id = {$this->db->dbprefix('sales')}.id",'inner')
                ->where('sales.date >=',$start_date)
                ->where('sales.date <=',$end_date)
                ->where('sales.company_id',$_SESSION['company_id']);
                if($customer)
                {
                    $this->db->where('sales.customer_id',$customer);
                }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {
                $excel=new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('GST Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Sale Date');
                $excel->getActiveSheet()->SetCellValue('B1', 'Customer');
                $excel->getActiveSheet()->SetCellValue('C1', 'Product Name');
                $excel->getActiveSheet()->SetCellValue('D1', 'GST Rate');
                $excel->getActiveSheet()->SetCellValue('E1', 'HSN Code');
                $excel->getActiveSheet()->SetCellValue('F1', 'Unit Qty');
                $excel->getActiveSheet()->SetCellValue('G1', 'Rate');
                $excel->getActiveSheet()->SetCellValue('H1', 'Value');
                $excel->getActiveSheet()->SetCellValue('I1', 'CGST Rate');
                $excel->getActiveSheet()->SetCellValue('J1', 'SGST Rate');
                $excel->getActiveSheet()->SetCellValue('K1', 'IGST Rate');
                $excel->getActiveSheet()->SetCellValue('L1', 'CGST Amt');
                $excel->getActiveSheet()->SetCellValue('M1', 'SGST Amt');
                $excel->getActiveSheet()->SetCellValue('N1', 'IGST Amt');
                $excel->getActiveSheet()->SetCellValue('O1', 'CESS Amt');
                $excel->getActiveSheet()->SetCellValue('P1', 'CESS Rate');
                

                $row = 2;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->Sale_Date);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->customer);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->product_name);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->GST_Rate);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->GSTCode);
                    $excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->Unit_Qty );
                    $excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->Rate);
                    $excel->getActiveSheet()->SetCellValue('H' . $row, $data_row->Value);
                    $excel->getActiveSheet()->SetCellValue('I' . $row, $data_row->cgst_rate);
                    $excel->getActiveSheet()->SetCellValue('J' . $row, $data_row->sgst_rate);
                    $excel->getActiveSheet()->SetCellValue('K' . $row, $data_row->igst_rate);
                    $excel->getActiveSheet()->SetCellValue('L' . $row, $data_row->cgst_amt );
                    $excel->getActiveSheet()->SetCellValue('M' . $row, $data_row->sgst_amt);
                    $excel->getActiveSheet()->SetCellValue('N' . $row, $data_row->igst_amt);
                    $excel->getActiveSheet()->SetCellValue('O' . $row, $data_row->cess_amt);
                    $excel->getActiveSheet()->SetCellValue('P' . $row, $data_row->cess_rate);
                    $row++;
                }
               

                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'gst_report'.$start_date . 'To' . $end_date;
              $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
            }
            $this->session->set_flashdata('error','Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        } else {

            $this->load->library('datatables');
            $this->datatables
                ->select("{$this->db->dbprefix('sales')}.id,DATE_FORMAT(date, '%d/%m/%Y') as Sale_Date,sales.customer as customer,sale_items.product_name,sale_items.tax_rate_id as GST_Rate,sale_items.gst_code as GSTCode,sale_items.quantity as Unit_Qty,sale_items.real_unit_price as Rate,sale_items.subtotal as Value,sale_items.cgst_rate,sale_items.sgst_rate, sale_items.igst_rate,sale_items.cgst_amt,sale_items.sgst_amt,sale_items.igst_amt,sale_items.cess_amt,sale_items.cess_rate")
                ->from('sales')
                ->join('sale_items', "{$this->db->dbprefix('sale_items')}.sale_id = {$this->db->dbprefix('sales')}.id",'inner')
                ->where('sales.date >=',$start_date)
                ->where('sales.date <=',$end_date)
                ->where('sales.company_id',$_SESSION['company_id']);
                if($customer)
                {
                    $this->datatables->where('sales.customer_id',$customer);
                }


            $this->datatables->unset_column("{$this->db->dbprefix('sales')}.id");
            echo $this->datatables->generate();

        }

    }

    function products()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        $data['categories'] = $this->reports_model->getAllCategories();
        $data['brands'] = $this->reports_model->getAllBrands();
        $data['products'] = $this->reports_model->getAllProducts();
        if ($this->input->post('start_date')) {
            $dt = "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
        } else {
            $dt = "Till " . $this->input->post('end_date');
        }
        $data['template']='reports/products';
        $data['page']='Products Report';
        $data['title']='Products Report';
        $this->admin_layout($data);
    }

    function getProductsReport($pdf = NULL, $xls = NULL)
    {
        $product = $this->input->get('product') ? $this->input->get('product') : NULL;
        $category = $this->input->get('category') ? $this->input->get('category') : NULL;
        $brand = $this->input->get('brand') ? $this->input->get('brand') : NULL;
        $subcategory = $this->input->get('subcategory') ? $this->input->get('subcategory') : NULL;
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))) : NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : NULL;

        if ($pdf || $xls) {

            $this->db
                ->select("products.item_code,sale_items.product_name,sale_items.unit_price,SUM(lw_sale_items.unit_quantity) as sold", FALSE)
                ->from('sale_items')
                ->join('products','products.id=sale_items.product_id')
                ->join('sales','sales.id=sale_items.sale_id')
                ->group_by('sale_items.product_id, sale_items.items_unit')
                ->where('products.company_id',$_SESSION['company_id']);

            if ($product) {
                $this->db->where($this->db->dbprefix('sale_items') . ".product_id", $product);
            }
            
            if ($category) {
                $this->db->where($this->db->dbprefix('products') . ".category_id", $category);
            }
            if ($subcategory) {
                $this->db->where($this->db->dbprefix('products') . ".subcategory_id", $subcategory);
            }
            if ($brand) {
                $this->db->where($this->db->dbprefix('products') . ".brand", $brand);
            }
            if ($start_date && $end_date) {
                $this->db->where($this->db->dbprefix('sales') . ".date >=", $start_date);
                $this->db->where($this->db->dbprefix('sales') . ".date <=", $end_date);
            }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {
                 $excel = new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Products Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Product Code');
                $excel->getActiveSheet()->SetCellValue('B1', 'Product Name');
                $excel->getActiveSheet()->SetCellValue('C1', 'Unit Price');
                $excel->getActiveSheet()->SetCellValue('D1', 'Total Quantity');
                //$excel->getActiveSheet()->SetCellValue('E1', 'Unit');
                //$excel->getActiveSheet()->SetCellValue('F1', 'Grand Total');
                
                $totalPrice = 0; $totalQty = 0;$gtotal = 0;
                $row = 2;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->item_code);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->product_name);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->unit_price);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->sold);
                   // $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->items_unit);
                    //$excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->total);
                    $totalPrice += $data_row->unit_price;
                    $totalQty += $data_row->sold;
                    //$gtotal += $data_row->total; 
                    $row++;
                }
               
                $excel->getActiveSheet()->SetCellValue('C' . $row, $totalPrice);
                $excel->getActiveSheet()->SetCellValue('D' . $row, $totalQty);
                //$excel->getActiveSheet()->SetCellValue('F' . $row, $gtotal);

                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                //$excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                //$excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
                
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'products_report';
               $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error', 'Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        } else {

            $this->load->library('datatables');
            $this->datatables
                ->select("products.item_code,sale_items.product_name,sale_items.unit_price,SUM(lw_sale_items.unit_quantity) as sold", FALSE)
                ->from('sale_items')
                ->join('products','products.id=sale_items.product_id')
                ->join('sales','sales.id=sale_items.sale_id')
                ->group_by('sale_items.product_id, sale_items.items_unit')
                ->where('products.company_id',$_SESSION['company_id']);
                

            if ($product) {
                $this->datatables->where($this->db->dbprefix('sale_items') . ".product_id", $product);
            }
            
            if ($category) {
                $this->datatables->where($this->db->dbprefix('products') . ".category_id", $category);
            }
            if ($subcategory) {
                $this->datatables->where($this->db->dbprefix('products') . ".subcategory_id", $subcategory);
            }
            if ($brand) {
                $this->datatables->where($this->db->dbprefix('products') . ".brand", $brand);
            }
            if ($start_date && $end_date) {
                $this->datatables->where($this->db->dbprefix('sales') . ".date >=", $start_date);
                $this->datatables->where($this->db->dbprefix('sales') . ".date <=", $end_date);
            }

            echo $this->datatables->generate();

        }

    }

    function customerReportXls()
    {
        $this->db
                ->select("business_name,customers.name, phone, email, count(" . $this->db->dbprefix('sales') . ".id) as total, COALESCE(sum(grand_total), 0) as total_amount, COALESCE(sum(paid), 0) as paid, ( COALESCE(sum(grand_total), 0) - COALESCE(sum(paid), 0)) as balance", FALSE)
                ->from("customers")
                ->join('sales', 'sales.customer_id=customers.id')
                ->where('customers.company_id',$_SESSION['company_id'])
                ->group_by('customers.id');
            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {
                $this->load->library('excel');
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle('Customer Report');
                $this->excel->getActiveSheet()->SetCellValue('A1', 'Company');
                $this->excel->getActiveSheet()->SetCellValue('B1', 'Contact Person');
                $this->excel->getActiveSheet()->SetCellValue('C1', 'Mobile No');
                $this->excel->getActiveSheet()->SetCellValue('D1', 'Email');
                $this->excel->getActiveSheet()->SetCellValue('E1', 'Total Orders');
                $this->excel->getActiveSheet()->SetCellValue('F1', 'Grand Total');
                $this->excel->getActiveSheet()->SetCellValue('G1', 'Paid');
                $this->excel->getActiveSheet()->SetCellValue('H1', 'Balance');
                
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->business_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->name);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->phone);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->email);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->total);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->total_amount);
                    $this->excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->paid);
                    $this->excel->getActiveSheet()->SetCellValue('H' . $row, $data_row->balance);
                    $row++;
                }
               

                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
                
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'customer_report';
                $this->load->helper('excel');
                return create_excel($this->excel, $filename);

            }
            $this->session->set_flashdata('error', 'Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        }
    function staffReportXls()
    {
        $this->db->select("users.id as id, fname, lname,mobile, email, usertype, status")
            ->from("users")
            ->group_by('users.id')
            ->where('company_id', $_SESSION['company_id']);
            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {
                //$this->load->library('excel');
                $excel=new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Customer Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Name');
                $excel->getActiveSheet()->SetCellValue('B1', 'Surname');
                $excel->getActiveSheet()->SetCellValue('C1', 'mobile');
                $excel->getActiveSheet()->SetCellValue('D1', 'Email');
                $excel->getActiveSheet()->SetCellValue('E1', 'Type');
                $excel->getActiveSheet()->SetCellValue('F1', 'Status');              
                $row = 2;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->fname);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->lname);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->mobile);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->email);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->usertype);
                    $excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->status);
                    $row++;
                }
               
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(35);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('F')->setWidth(10);
                
               
                 $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'staff_report';
                $this->load->helper('newexcel');
               

              
               $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error', 'Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        }

    function payments()
    {
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $data['users'] = $this->reports_model->getStaff();
        $data['billers'] = $this->reports_model->getSalespersons();
        $data['customers'] = $this->reports_model->getCustomers();
        $data['template']='reports/payments';
        $data['page']='Payments Report';
        $data['title']='Payments Report';
        $this->admin_layout($data);
    }

    function getPaymentsReport($pdf = NULL, $xls = NULL)
    {
        $user = $this->input->get('user') ? $this->input->get('user') : NULL;
        $customer = $this->input->get('customer') ? $this->input->get('customer') : NULL;
        $biller = $this->input->get('biller') ? $this->input->get('biller') : NULL;
        $payment_ref = $this->input->get('payment_ref') ? $this->input->get('payment_ref') : NULL;
        $paid_by = $this->input->get('paid_by') ? $this->input->get('paid_by') : NULL;
        $card = $this->input->get('card') ? $this->input->get('card') : NULL;
        $cheque = $this->input->get('cheque') ? $this->input->get('cheque') : NULL;
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))) : NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('start_date'))) : NULL;
        if ($pdf || $xls) {

            $this->db
                ->select("" . $this->db->dbprefix('payments') . ".date, " . $this->db->dbprefix('payments') . ".reference_no as payment_ref, paid_by, amount, type")
                ->from('payments')
                ->join('sales', 'payments.sale_id=sales.id', 'left')
                ->group_by('payments.id')
                ->order_by('payments.date desc')
                ->where('payments.company_id',$_SESSION['company_id']);

            if ($user) {
                $this->db->where('payments.created_by', $user);
            }
            if ($card) {
                $this->db->like('payments.cc_no', $card, 'both');
            }
            if ($cheque) {
                $this->db->where('payments.cheque_no', $cheque);
            }
            if ($customer) {
                $this->db->where('sales.customer_id', $customer);
            }
            if ($biller) {
                $this->db->where('sales.biller_id', $biller);
            }
            if ($payment_ref) {
                $this->db->like('payments.reference_no', $payment_ref, 'both');
            }
            if ($paid_by) {
                $this->db->where('payments.paid_by', $paid_by);
            }
            if ($start_date) {
                $this->db->where($this->db->dbprefix('payments').'.date BETWEEN "' . $start_date . '" and "' . $end_date . '"');
            }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {

                 $excel = new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Payments Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Date');
                $excel->getActiveSheet()->SetCellValue('B1', 'Payment Reference');
                $excel->getActiveSheet()->SetCellValue('C1', 'Paid By');
                $excel->getActiveSheet()->SetCellValue('D1', 'Amount');
                $excel->getActiveSheet()->SetCellValue('E1', 'Type');

                $row = 2;
                $total = 0;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->date);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->payment_ref);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, ($data_row->paid_by));
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->amount);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->type);
                    if ($data_row->type == 'returned' || $data_row->type == 'sent') {
                        $total -= $data_row->amount;
                    } else {
                        $total += $data_row->amount;
                    }
                    $row++;
                }
               
                $excel->getActiveSheet()->SetCellValue('D' . $row, $total);

                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'payments_report';
               $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error', 'Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        } else {
            $this->load->library('datatables');
            $this->datatables
                ->select("DATE_FORMAT({$this->db->dbprefix('payments')}.date, '%Y-%m-%d %T') as date, " . $this->db->dbprefix('payments') . ".reference_no as payment_ref, paid_by, amount, type, {$this->db->dbprefix('payments')}.id as id")
                ->from('payments')
                ->join('sales', 'payments.sale_id=sales.id', 'left')
                ->group_by('payments.id')
                ->where('payments.company_id',$_SESSION['company_id']);

            if ($user) {
                $this->datatables->where('lw_payments.created_by', $user);
            }
            if ($card) {
                $this->datatables->like('lw_payments.cc_no', $card, 'both');
            }
            if ($cheque) {
                $this->datatables->where('lw_payments.cheque_no', $cheque);
            }
            if ($customer) {
                $this->datatables->where('lw_sales.customer_id', $customer);
            }
            if ($biller) {
                $this->datatables->where('lw_sales.biller_id', $biller);
            }
            if ($customer) {
                $this->datatables->where('lw_sales.customer_id', $customer);
            }
            if ($payment_ref) {
                $this->datatables->like('lw_payments.reference_no', $payment_ref, 'both');
            }
            if ($paid_by) {
                $this->datatables->where('lw_payments.paid_by', $paid_by);
            }
            if ($start_date) {
               /* $this->datatables->where($this->db->dbprefix('payments').'.date BETWEEN "' . $start_date . '" and "' . $end_date . '"');*/
               $this->datatables->where('lw_payments.date >=', $start_date);
               $this->datatables->where('lw_payments.date <=', $end_date);
            }

            echo $this->datatables->generate();

        }

    }

     public function payment_note($id)
    {
        $payment = $this->settings_model->getPaymentByID($id);
        $inv = $this->settings_model->getInvoiceByID($payment->sale_id);
        if($inv)
        {
        $data['biller'] = $this->settings_model->getCompanyByID($inv->company_id);
        $data['customer'] = $this->customer_model->getCustomerDetailsById($inv->customer_id);
        $data['state'] = $this->login_model->getStateByID($data['customer']['state']);
        }
        $data['inv'] = $inv;
        $data['payment'] = $payment;
        $data['page_title'] = "Payment Note";
        $data['modal_js'] = $this->settings_model->modal_js();
        $this->load->view('public/themes/default/settings/payment_note', $data);
    }

    function gstr1()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        if ($this->input->post('start_date')) {
            $dt = "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
        } else {
            $dt = "Till " . $this->input->post('end_date');
        }
        $data['template']='reports/gstr1';
        $data['page']='GSTR1 Report';
        $data['title']='GSTR1 Report';
        $data['customers']=$this->reports_model->getCustomers();
        $this->admin_layout($data);
    }

    function getGSTR1Report($pdf = NULL, $xls = NULL)
    {
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))) : date('Y-m-d 00:00');
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : date('Y-m-d 23:59');
        $customer = $this->input->get('customer') ? $this->input->get('customer') : NULL;
        if ($pdf || $xls) {

            $this->db
                ->select("{$this->db->dbprefix('sales')}.id,DATE_FORMAT(date, '%d/%m/%Y') as Sale_Date,sales.customer as customer,customers.vat_no,states.statename,invoice_number,cgst_total,sgst_total,igst_total,cess_total,grand_total")
                ->from('sales')
                ->join('customers','customers.id=sales.customer_id')
                ->join('states','customers.state=states.tinnumber')
                ->where('sales.date >=',$start_date)
                ->where('sales.date <=',$end_date)
                ->where('sales.company_id',$_SESSION['company_id']);
                if($customer)
                {
                    $this->db->where('sales.customer_id',$customer);
                }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {
                 $excel = new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('GSTR 1 Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Sale Date');
                $excel->getActiveSheet()->SetCellValue('B1', 'Customer');
                $excel->getActiveSheet()->SetCellValue('C1', 'GST NO');
                $excel->getActiveSheet()->SetCellValue('D1', 'State');
                $excel->getActiveSheet()->SetCellValue('E1', 'Invoice No');
                /*$excel->getActiveSheet()->SetCellValue('F1', 'Taxable Amt');*/
                $excel->getActiveSheet()->SetCellValue('F1', 'CGST Total');
                $excel->getActiveSheet()->SetCellValue('G1', 'SGST Total');
                $excel->getActiveSheet()->SetCellValue('H1', 'IGST Total');
                $excel->getActiveSheet()->SetCellValue('I1', 'CESS Total');
                $excel->getActiveSheet()->SetCellValue('J1', 'Taxable Amt');    

                $row = 2;
                $taxableTotal=0;$cgstTotal=0;$sgstTotal=0;$igstTotal=0;$cessTotal=0;$Total=0;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->Sale_Date);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->customer);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->vat_no);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->statename);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->invoice_number);
                    /*$excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->Taxable);*/
                    $excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->cgst_total );
                    $excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->sgst_total);
                    $excel->getActiveSheet()->SetCellValue('H' . $row, $data_row->igst_total);
                    $excel->getActiveSheet()->SetCellValue('I' . $row, $data_row->cess_total);
                    $excel->getActiveSheet()->SetCellValue('J' . $row, $data_row->grand_total);  

                    /*$taxableTotal+=$data_row->Taxable;*/
                    $cgstTotal+=$data_row->cgst_total;
                    $sgstTotal+=$data_row->sgst_total;
                    $igstTotal+=$data_row->igst_total;
                    $cessTotal+=$data_row->cess_total;
                    $Total+=$data_row->grand_total;
                    $row++;
                }
               
               /* $excel->getActiveSheet()->SetCellValue('F' . $row, $taxableTotal);*/
                $excel->getActiveSheet()->SetCellValue('F' . $row, $cgstTotal);
                $excel->getActiveSheet()->SetCellValue('G' . $row, $sgstTotal);
                $excel->getActiveSheet()->SetCellValue('H' . $row, $igstTotal);
                $excel->getActiveSheet()->SetCellValue('I' . $row, $cessTotal);
                $excel->getActiveSheet()->SetCellValue('J' . $row, $Total);

                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'gstr1_report'.$start_date . 'To' . $end_date;
                $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error','Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        } else {

            $this->load->library('datatables');
            $this->datatables
                ->select("{$this->db->dbprefix('sales')}.id,DATE_FORMAT(date, '%d/%m/%Y') as Sale_Date,sales.customer as customer,customers.vat_no,states.statename,invoice_number,cgst_total,sgst_total,igst_total,cess_total,grand_total")
                ->from('sales')
                ->join('customers','customers.id=sales.customer_id')
                ->join('states','customers.state=states.tinnumber')
                ->where('sales.date >=',$start_date)
                ->where('sales.date <=',$end_date)
                ->where('sales.company_id',$_SESSION['company_id']);
                if($customer)
                {
                    $this->datatables->where('sales.customer_id',$customer);
                }


            $this->datatables->unset_column("{$this->db->dbprefix('sales')}.id");
            echo $this->datatables->generate();

        }

    }

    function distribution()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        if ($this->input->post('start_date')) {
            $dt = "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
        } else {
            $dt = "Till " . $this->input->post('end_date');
        }
        $data['template']='reports/distribuation';
        $data['page']='Distribuation Report';
        $data['title']='Distribuation Report';
        $data['products'] = $this->reports_model->getSampleProducts();
        $data['salespersons'] = $this->reports_model->getSalespersons();
        $this->admin_layout($data);
    }
    
    function getDistribuationReport($pdf = NULL, $xls = NULL)
    {       
        $product = $this->input->get('product') ? $this->input->get('product') : NULL;
        $salesman = $this->input->get('salesman') ? $this->input->get('salesman') : NULL;
        if ($pdf || $xls) {
            $this->db
               ->select('CONCAT_WS(" ", lw_users.fname, lw_users.lname) as salesman,lw_free_sample_products.name,SUM(inqty) as INPUTQTY, SUM(outqty) as OUTQTY,SUM(qty) AS BALANCE,lw_stock_dist_view.company_id')
               ->from('lw_stock_dist_view ')
               ->join('lw_users','lw_users.id=salesman_id')
               ->join('lw_free_sample_products','lw_free_sample_products.id=pid')
               ->where('lw_stock_dist_view.company_id',$_SESSION['company_id'])
               ->group_by('salesman_id')
               ->group_by('pid');
                if($salesman)
                {
                    $this->db->where('salesman_id',$salesman);
                }
                if($product)
                {
                    $this->db->where('pid',$product);
                }
            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }
            
            if (!empty($data)) {
                $excel = new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Distribution Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Salesman');
                $excel->getActiveSheet()->SetCellValue('B1', 'Product Name');
                $excel->getActiveSheet()->SetCellValue('C1', 'Given Qty');
                $excel->getActiveSheet()->SetCellValue('D1', 'Distributed Qty');
                $excel->getActiveSheet()->SetCellValue('E1', 'Remaining Qty');

                $row = 2;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->salesman);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->name);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->INPUTQTY);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->OUTQTY);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->BALANCE);
                    $row++;
                }
                
                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'distribution_report';
                $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error','Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        } else {
            $this->load->library('datatables');
            $this->datatables
                ->select('CONCAT_WS(" ", lw_users.fname, lw_users.lname) as salesman,lw_free_sample_products.name,SUM(inqty) as INPUTQTY, SUM(outqty) as OUTQTY,SUM(qty) AS BALANCE,lw_stock_dist_view.company_id')
               ->from('lw_stock_dist_view ')
               ->join('lw_users','lw_users.id=salesman_id')
               ->join('lw_free_sample_products','lw_free_sample_products.id=pid')
               ->where('lw_stock_dist_view.company_id',$_SESSION['company_id'])
               ->group_by('salesman_id')
               ->group_by('pid');              
                if($salesman)
                {
                    $this->datatables->where('salesman_id',$salesman);
                }
                if($product)
                {
                    $this->datatables->where('pid',$product);
                }
                
            $this->datatables->unset_column("{$this->db->dbprefix('lw_stock_dist_view')}.company_id");
            echo $this->datatables->generate();

        }

    }

    function expense()
    {
        $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        if ($this->input->post('start_date')) {
            $dt = "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
        } else {
            $dt = "Till " . $this->input->post('end_date');
        }
        $data['template']='reports/expense';
        $data['page']='Expense Report';
        $data['title']='Expense Report';
        $data['salesmans']=$this->reports_model->getSalespersons();
        $data['expenses']=$this->reports_model->getAllExpenses();
        $this->admin_layout($data);
    }
    
    function getExpenseReport($pdf = NULL, $xls = NULL)
    {
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))) : NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : NULL;
        $salesman = $this->input->get('salesman') ? $this->input->get('salesman') : NULL;
        $expenses = $this->input->get('expenses') ? $this->input->get('expenses') : NULL;
        
        if ($pdf || $xls) {

            $this->db
               ->select("{$this->db->dbprefix('salesman_daily_expenses')}.id,DATE_FORMAT(date, '%d/%m/%Y') as Expense_Date,CONCAT_WS(' ', fname, lname) as Salesman,expense_categories.name,
                    amount,salesman_daily_expenses.status")
                ->from('salesman_daily_expenses')
                ->join('users', "{$this->db->dbprefix('salesman_daily_expenses')}.salesman_id = {$this->db->dbprefix('users')}.id")
                ->join('expense_categories', "{$this->db->dbprefix('salesman_daily_expenses')}.expense_cat_id = {$this->db->dbprefix('expense_categories')}.id")
                ->where('salesman_daily_expenses.company_id',$_SESSION['company_id']);
                if($start_date && $end_date)
                {
                    $this->db->where('salesman_daily_expenses.date >=',$start_date);
                    $this->db->where('salesman_daily_expenses.date <=',$end_date);
                }
                if($salesman)
                {
                    $this->db->where('salesman_daily_expenses.salesman_id',$salesman);
                }
                if($expenses)
                {
                    $this->db->where('salesman_daily_expenses.expense_cat_id',$expenses);
                }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }
            $total=0;
            if (!empty($data)) {
                 $excel = new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Expense Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Date');
                $excel->getActiveSheet()->SetCellValue('B1', 'Salesman');
                $excel->getActiveSheet()->SetCellValue('C1', 'Expense');
                $excel->getActiveSheet()->SetCellValue('D1', 'Amount');
                $excel->getActiveSheet()->SetCellValue('E1', 'Status');

                $row = 2;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->Expense_Date);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->Salesman);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->name);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->amount);
                    if($data_row->status==0)
                        $excel->getActiveSheet()->SetCellValue('E' . $row, 'Rejected');
                    else
                        $excel->getActiveSheet()->SetCellValue('E' . $row, 'Allow');
                    $total += $data_row->amount;
                    $row++;
                }              
                $excel->getActiveSheet()->SetCellValue('D' . $row, $total);
                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'expense_report';
                 $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error','Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);

        } else {
            $this->load->library('datatables');
            $this->datatables
                ->select("{$this->db->dbprefix('salesman_daily_expenses')}.id,DATE_FORMAT(date, '%d/%m/%Y') as Expense_Date,CONCAT_WS(' ', fname, lname) as Salesman,expense_categories.name,
                    amount,salesman_daily_expenses.status")
                ->from('salesman_daily_expenses')
                ->join('users', "{$this->db->dbprefix('salesman_daily_expenses')}.salesman_id = {$this->db->dbprefix('users')}.id")
                ->join('expense_categories', "{$this->db->dbprefix('salesman_daily_expenses')}.expense_cat_id = {$this->db->dbprefix('expense_categories')}.id")
                ->where('salesman_daily_expenses.company_id',$_SESSION['company_id']);
                if($start_date && $end_date)
                {
                    $this->datatables->where('salesman_daily_expenses.date >=',$start_date);
                    $this->datatables->where('salesman_daily_expenses.date <=',$end_date);
                }
                if($salesman)
                {
                    $this->datatables->where('salesman_daily_expenses.salesman_id',$salesman);
                }
                if($expenses)
                {
                    $this->datatables->where('salesman_daily_expenses.expense_cat_id',$expenses);
                }
            $this->datatables->unset_column("{$this->db->dbprefix('salesman_daily_expenses')}.id");
            echo $this->datatables->generate();

        }

    }

}