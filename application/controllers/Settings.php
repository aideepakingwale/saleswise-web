<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
class Settings extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->library("Pdf");
        //$this->load->library("TCPDF");
        $this->load->model('settings_model');
        $this->load->model('sales_model');
        $this->load->model('products_model');
        $this->load->model('customer_model');
        $this->load->model('utils_model');
        $this->load->model('login_model');
        $this->load->model('company_model');
    }

    public function orderlistold()
{
    $data['template'] = 'settings/orderlist';
    $data['page'] = 'Order List';
    $data['title'] = 'Order List';
    $data['companies']=$this->customer_model->getAllCompanies();
    $data['orderlist'] = $this->settings_model->getAllOrders();
    $this->admin_layout($data);
}

    public function orderlist()
    {
        
        $this->form_validation->set_rules('form_action', "form action", 'required');
       
        if($this->input->post('form_action') == 'export_del_excel') {
                  
                          

                    $row = 2;$i=0;

                  //   $items = $this->settings_model->getSalesItemByIdMulti($_POST['val']);
                       $this->getDeliveryList();
                      
                      /*  for($i=0;$i<sizeof($items);$i++)
                       {   
                       // echo "".$items[$i]->product_name;
                            if($i==0)
                            {
                            
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $items[$i]->product_name);
                        $this->excel->getActiveSheet()->setCellValueExplicit('B' . $row,$items[$i]->quantity,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                       
                            }
                            else
                            {
                                
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $items[$i]->product_name);
                        $this->excel->getActiveSheet()->setCellValueExplicit('B' . $row,$items[$i]->quantity,PHPExcel_Cell_DataType::TYPE_NUMERIC);
                      
                            }
                            $row++;
                            
                       }

              
                     //  die();
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                   
                    

                    $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $filename = 'order_1' . date('Y_m_d_H_i_s');
                    $this->load->helper('excel');

                    return create_excel($this->excel, $filename);*/

                
         
                }

                 elseif($this->input->post('form_action') == 'export_sale_excel') {

                        $this->getAllSaleList();
                 }

        if ($this->form_validation->run() == true && $_POST['submit']=='submit') {

            if (!empty($_POST['val'])) {
                    if ($this->input->post('form_action') == 'delete') {
                        foreach ($_POST['val'] as $id) {
                            $this->settings_model->delete_order($id);
                        }
                        $this->session->set_flashdata('message', "Order deleted successfully");
                        $data['template'] = 'settings/orderlist';
                        $data['page'] = 'Order List';
                        $data['title'] = 'Order List';
                        $data['companies']=$this->customer_model->getAllCompanies();
                        $data['customers']=$this->customer_model->getAllCustomers();
                        $data['salesperson']=$this->sales_model->getAllSalesPerson();
                        $data['beats']=$this->settings_model->getAllAreas();
                        $this->admin_layout($data);
                    }
                    else if ($this->input->post('form_action') == 'export_excel') {
                    $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Order');
                    $excel->getActiveSheet()->SetCellValue('A1', 'Date');
                    $excel->getActiveSheet()->SetCellValue('B1', 'Invoice Number');
                    $excel->getActiveSheet()->SetCellValue('C1', 'Customer Name');
                    $excel->getActiveSheet()->SetCellValue('D1', 'Product Name');
                    $excel->getActiveSheet()->SetCellValue('E1', 'Quantity');
                    $excel->getActiveSheet()->SetCellValue('F1', 'Unit');
                    $excel->getActiveSheet()->SetCellValue('G1', 'Rate');
                    $excel->getActiveSheet()->SetCellValue('H1', 'Subtotal');               

                    $row = 2;$i=0;
                    
                    foreach ($_POST['val'] as $id) {
                       $order = $this->settings_model->getSales($id);
                       $items = $this->settings_model->getSalesItemById($id);
                       if($items && $order)
                       for($i=0;$i<count($items);$i++)
                       {    //echo " ".json_encode($order );
                            if($i==0)
                            {
                               
                                $excel->getActiveSheet()->SetCellValue('A' . $row, date("d-m-Y", strtotime($order->date)));
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $order->invoice_number);
                        $excel->getActiveSheet()->SetCellValue('C' . $row, $order->customer);
                        $excel->getActiveSheet()->SetCellValue('D' . $row, $items[$i]->product_name);
                        $excel->getActiveSheet()->SetCellValue('E' . $row, $items[$i]->quantity);
                        $excel->getActiveSheet()->SetCellValue('F' . $row, $items[$i]->items_unit);
                        $excel->getActiveSheet()->SetCellValue('G' . $row, $items[$i]->net_unit_price);
                        $excel->getActiveSheet()->SetCellValue('H' . $row, $items[$i]->subtotal);
                        
                            }
                            else
                            {
                                
                        $excel->getActiveSheet()->SetCellValue('D' . $row, $items[$i]->product_name);
                        $excel->getActiveSheet()->SetCellValue('E' . $row, $items[$i]->quantity);
                        $excel->getActiveSheet()->SetCellValue('F' . $row, $items[$i]->items_unit);
                        $excel->getActiveSheet()->SetCellValue('G' . $row, $items[$i]->net_unit_price);
                        $excel->getActiveSheet()->SetCellValue('H' . $row, $items[$i]->subtotal);
                            }
                            $row++;
                       }                                          
                        
                        //die();
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                     $excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                    $excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
                    $excel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
                    

                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'order_' . date('Y_m_d_H_i_s');
                    $writer = new Xlsx($excel);
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
             }

               
            } 
            else {
                $this->session->set_flashdata('error', "No record selected");
                $data['template'] = 'settings/orderlist';
                $data['page'] = 'Order List';
                $data['title'] = 'Order List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['customers']=$this->customer_model->getAllCustomers();
                $data['salesperson']=$this->sales_model->getAllSalesPerson();
                $data['beats']=$this->settings_model->getAllAreas();
                $this->admin_layout($data);
            }
        } else {
            $data['template'] = 'settings/orderlist';
            $data['page'] = 'Order List';
            $data['title'] = 'Order List';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['customers']=$this->customer_model->getAllCustomers();
            $data['salesperson']=$this->sales_model->getAllSalesPerson();
            $data['beats']=$this->settings_model->getAllAreas();
            $this->admin_layout($data);
        }
    }
    public function getOrderlist($pdf = NULL, $xls = NULL)
    {
        $company_id = $this->input->get('company') ? $this->input->get('company') : NULL;
        $customer = $this->input->get('customer') ? $this->input->get('customer') : NULL;
        $salesperson = $this->input->get('salesperson') ? $this->input->get('salesperson') : NULL;
        $beat = $this->input->get('beat') ? $this->input->get('beat') : NULL;
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00:00',strtotime($this->input->get('start_date'))) : NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59:59',strtotime($this->input->get('end_date'))) : NULL;
        if ($pdf || $xls) 
        {
            $this->db
                ->select("sales.id,sales.invoice_number,sales.customer,products.name,sale_items.quantity,items_unit,net_unit_price,subtotal", FALSE)
                ->from('sales')
                ->join('sale_items','sales.id=sale_items.sale_id')
                ->join('products','products.id=sale_items.product_id')


                ;

            if ($customer) {
            $this->datatables->where($this->db->dbprefix('sales') . ".customer_id", $customer);
        }
        if ($salesperson) {
            $this->datatables->where($this->db->dbprefix('sales') . ".biller_id", $salesperson);
        }
        if ($beat) {
            $this->datatables->where($this->db->dbprefix('bit') . ".id", $beat);
        }
           
        if ($start_date && $end_date) {
            $this->datatables->where($this->db->dbprefix('sales') . ".date >=", $start_date);
            $this->datatables->where($this->db->dbprefix('sales') . ".date <=", $end_date);
        }
                $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }
            echo '<pre>';print_r($data);die;

                
        }else
        {

        if($_SESSION['usertype']!='super admin')
        {
            $this->load->library('datatables');
            $this->datatables
            ->select("sales.id,DATE_FORMAT(date, '%d-%m-%Y %T') as date,invoice_number,customer,CONCAT(lw_users.fname,' ',lw_users.lname),sales.status,grand_total,paid,(grand_total-paid),payment_status,CONCAT({$this->db->dbprefix('bit')}.bit,'(',{$this->db->dbprefix('bit')}.city,')'),sales.latitude,sales.longitude", FALSE)
            ->from('sales')
            ->join('users','users.id=sales.biller_id','left')
            ->join('customers','customers.id=sales.customer_id','left')
            ->join('bit','bit.id=customers.bit_id','left')
            
            ->where('sales.company_id=',$_SESSION['company_id']);
        }
        else
        {
            $this->load->library('datatables');
            $this->datatables
            ->select("sales.id,DATE_FORMAT(date, '%d-%m-%Y %T') as date,invoice_number,customer,CONCAT(lw_users.fname,' ',lw_users.lname),sales.status,grand_total,paid,(grand_total-paid),payment_status,CONCAT({$this->db->dbprefix('bit')}.bit,'(',{$this->db->dbprefix('bit')}.city,')'),sales.latitude,sales.longitude", FALSE)
            ->from('sales')
            ->join('users','users.id=sales.biller_id','left')
            ->join('customers','customers.id=sales.customer_id','left')
            ->join('bit','bit.id=customers.bit_id','left');
             
        }
       
         if ($company_id) {
            $this->datatables->where($this->db->dbprefix('sales') . ".company_id", $company_id);
        }
        if ($customer) {
            $this->datatables->where($this->db->dbprefix('sales') . ".customer_id", $customer);
        }
        if ($salesperson) {
            $this->datatables->where($this->db->dbprefix('sales') . ".biller_id", $salesperson);
        }
        if ($beat) {
            $this->datatables->where($this->db->dbprefix('bit') . ".id", $beat);
        }
           
        if ($start_date && $end_date) {
            $this->datatables->where($this->db->dbprefix('sales') . ".date >=", $start_date);
            $this->datatables->where($this->db->dbprefix('sales') . ".date <=", $end_date);
        }
        
            echo $this->datatables->generate();
        }

    }


    public function editsale($id)
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data=$this->settings_model->getSaleDetailsById($id);
        $company=$this->customer_model->getCompanyById($data['company_id']);
        if($_SESSION['usertype']=='customer admin'){
            if($data['company_id']==$_SESSION['company_id'])
            {
        $data['template'] = 'settings/edit_sales';
        $data['page'] = 'Order List';
        $data['title'] = 'Order List';

        $data['salelist'] = $this->settings_model->getSalesItemById($id);
        $data['sales'] = $this->settings_model->getSales($id);
        if($data['sales']->delivery_status)
        {
            $_SESSION['error'] = "Order delivered.You can't edit it";
            redirect("settings/orderlist");
        }
        $data['biller'] = $this->settings_model->getBillerList();
        $this->admin_layout($data);
        }else
            {
            $_SESSION['error']="You dont have permission";
            redirect("settings/orderlist");
        }
    }else
    {
        $_SESSION['error']="You cant edit sale";
        redirect("settings/orderlist");
    }
}
    public function manufacturers()
    {
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template'] = 'settings/manufacturers';
        $data['page'] = 'Manufacturers List';
        $data['title'] = 'Manufacturers List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['manufacturers'] = $this->settings_model->getAllManufacturers();
        $this->admin_layout($data);
    }
    function getManu()
    {
        $this->load->library('datatables');
        
            $this->datatables
                ->select('*')
                ->from('manufacturer')
                ->where('company_id ', $_SESSION['company_id']);
             //   ->group_by("products.id");
        $this->datatables->add_column('Actions', "<a  data-dismiss='modal' id='modify' href='#' onclick ='window.location.href=\"".site_url('panel/products/edit/$1')."\"' data-toggle='modal' data-num='$1'><button class='btn btn-primary btn-xs'><i class='fa fa-pencil'></i></button></a><a class='po btn-sm btn-mini btn-danger' href='#' data-num='$1' data-content=\"<p>".lang('r_u_sure')."</p><a  class='btn btn-danger' href='".site_url('panel/products/delete/$1')."'>".lang('i_m_sure')."</a> <button class='btn po-close'>".lang('no')." </button>\" rel='popover'><i class='fa fa-trash-o'></i></a>", 'productid,name');
      //  $this->datatables->add_column("Actions", $action, "productid,name");
        echo $this->datatables->generate();
    }
    public function brands()
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data['template'] = 'settings/brands';
        $data['page'] = 'Brands List';
        $data['title'] = 'Brands List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['brands'] = $this->settings_model->getAllBrands();
        $data['manufacturers'] = $this->settings_model->getAllManufacturers();
        $this->admin_layout($data);
    }

    public function categories()
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data['template'] = 'settings/categories';
        $data['page'] = 'Categories List';
        $data['title'] = 'Categories List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['categories'] = $this->settings_model->getAllCategories();
        $data['category'] = $this->settings_model->getParentCategories();
        $this->admin_layout($data);
    }

    public function units()
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data['template'] = 'settings/units';
        $data['page'] = 'Units List';
        $data['title'] = 'Units List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['units'] = $this->settings_model->getAllUnits();
        $data['base_units'] = $this->settings_model->getAllBaseUnits();
        $this->admin_layout($data);
    }

    public function customer_group()
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data['template'] = 'settings/customer_group';
        $data['page'] = 'Customer Group';
        $data['title'] = 'Customer Group';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['groups'] = $this->settings_model->getAllCustomerGroup();
        //$data['base_units'] = $this->settings_model->getAllBaseUnits();
        $this->admin_layout($data);
    }

    public function product_group($id=null)
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data['template'] = 'settings/product_groups';
        $data['page'] = 'Product Groups List';
        $data['title'] = 'Product Groups List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['product_groups'] = $this->settings_model->getAllProductGroups();
        $data['categories'] = $this->settings_model->getCategories();
        $data['product'] = $id ? $this->products_model->getProductByID($id) : NULL;
        $this->admin_layout($data);
    }

    public function add_manufacturer()
    {
       $this->form_validation->set_rules('name', "Name", 'trim|required');
        if ($this->form_validation->run() == true) {
            $data = array('name' => $this->input->post('name'),'company_id'=>$_SESSION['company_id']);
        }
        if ( $this->form_validation->run() == true && $cid = $this->settings_model->addManufacturer($data)) {

           // $this->session->set_flashdata('message', $this->lang->line("manufacturer_added"));
            redirect("settings/manufacturers");

        }else {
            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $data['template'] = 'settings/manufacturers';
        $data['page'] = 'Manufacturers List';
        $data['title'] = 'Manufacturers List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['manufacturers'] = $this->settings_model->getAllManufacturers();
        $this->admin_layout($data);
        }
    }

    public function getManufacturerById($id){
        if($manuf=$this->settings_model->getManufacturerById($id)){
           echo $manuf;
        }
    }


    public function edit_manufacturer()
    {


        $this->form_validation->set_rules('name', "name", 'trim|required');
        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data = array('name' => $this->input->post('name'));
        }
        if ( $this->form_validation->run() == true && $cid = $this->settings_model->editManufacturer($data,$id)) {
            redirect("settings/manufacturers");

        }else {
            redirect("settings/manufacturers");

        }
    }

    public function delete_manufacturer($id){

        if($this->settings_model->deleteManufacturer($id)){
            redirect('manufacturers');
        }else{
            redirect('manufacturers');
        }
    }

    public function add_brand()
    {


        $this->form_validation->set_rules('name', 'Brand Name', 'trim|required');
        $this->form_validation->set_rules('manufacturer','manufacturer' , 'required');
//die($this->form_validation->run());
        if ($this->form_validation->run() == true) {
            $data = array(
                'name' => $this->input->post('name'),
                'manufacturer_id' => $this->input->post('manufacturer'),
                'company_id'=>$_SESSION['company_id']
            );

            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/brand/';
                $config['allowed_types'] ='gif|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
               // $config['max_width'] = ;
                //$config['max_height'] =;
                $config['overwrite'] = FALSE;
               // $config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
                $this->load->library('image_lib');
                $config['image_library'] = 'gd2';
                $config['source_image'] = $this->upload_path . $photo;
                $config['new_image'] = $this->thumbs_path . $photo;
                $config['maintain_ratio'] = TRUE;
             //   $config['width'] = $this->Settings->twidth;
               // $config['height'] = $this->Settings->theight;
                $this->image_lib->clear();
                $this->image_lib->initialize($config);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
                $this->image_lib->clear();
            }
        }elseif ($this->input->post('add_brand')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/brands");
        }

        if ($this->form_validation->run() == true && $this->settings_model->addBrand($data)) {
            $this->session->set_flashdata('message', "Brand added");
            redirect("settings/brands");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $data['template'] = 'settings/brands';
        $data['page'] = 'Brands List';
        $data['title'] = 'Brands List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['brands'] = $this->settings_model->getAllBrands();
        $data['manufacturers'] = $this->settings_model->getAllManufacturers();
        $this->admin_layout($data);

        }

    }

    public function getBrandById($id){
        if($brand=$this->settings_model->getBrandById($id)){
            echo $brand;
        }
    }

    public function edit_brand()
    {


        $this->form_validation->set_rules('name', 'Brand name', 'trim|required');
        $this->form_validation->set_rules('manufacturer', 'Manufacturer', 'required');

        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data = array(
                'name' => $this->input->post('name'),
                'manufacturer_id' => $this->input->post('manufacturer'),
            );

            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/brand/';
                $config['allowed_types'] ='gif|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                // $config['max_width'] = ;
                //$config['max_height'] =;
                $config['overwrite'] = FALSE;
                //$config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
                $this->load->library('image_lib');
                $config['image_library'] = 'gd2';
                $config['source_image'] = $this->upload_path . $photo;
                $config['new_image'] = $this->thumbs_path . $photo;
                $config['maintain_ratio'] = TRUE;
                //   $config['width'] = $this->Settings->twidth;
                // $config['height'] = $this->Settings->theight;
                $this->image_lib->clear();
                $this->image_lib->initialize($config);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
                $this->image_lib->clear();
            }
        }elseif ($this->input->post('edit_brand')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/brands");
        }
//die($data);
        if ($this->form_validation->run() == true && $this->settings_model->editBrand($data,$id)) {
            $this->session->set_flashdata('message', "Brand edited");
            redirect("settings/brands");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            redirect("settings/brands",$this->data);
            //  $this->data['modal_js'] = $this->site->modal_js();
            //$this->data['manufacturer'] = $this->site->getAllManufacturers();
            //$this->load->view($this->theme . 'settings/add_brand', $this->data);

        }

    }

    public function delete_brand($id){

        if($this->settings_model->deleteBrand($id)){
            redirect('brands');
        }else{
            redirect('brands');
        }
    }

    public function add_category()
    {
        $this->form_validation->set_rules('name', 'Category name', 'trim|required');

        if ($this->form_validation->run() == true) {
            $data = array(
                'name' => $this->input->post('name'),
                'parent_id' => $this->input->post('parent'),
                'company_id'=>$_SESSION['company_id']
            );

            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/categories/';
                $config['allowed_types'] ='gif|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                // $config['max_width'] = ;
                //$config['max_height'] =;
                $config['overwrite'] = FALSE;
                //$config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
                $this->load->library('image_lib');
                $config['image_library'] = 'gd2';
                $config['source_image'] = $this->upload_path . $photo;
                $config['new_image'] = $this->thumbs_path . $photo;
                $config['maintain_ratio'] = TRUE;
                //   $config['width'] = $this->Settings->twidth;
                // $config['height'] = $this->Settings->theight;
                $this->image_lib->clear();
                $this->image_lib->initialize($config);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
                $this->image_lib->clear();
            }
        }elseif ($this->input->post('add_brand')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/categories");
        }

        if ($this->form_validation->run() == true && $this->settings_model->addCategory($data)) {
            $this->session->set_flashdata('message', 'Brand added');
            redirect("settings/categories");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $data['template'] = 'settings/categories';
        $data['page'] = 'Categories List';
        $data['title'] = 'Categories List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['categories'] = $this->settings_model->getAllCategories();
        $data['category'] = $this->settings_model->getParentCategories();
        $this->admin_layout($data);
        }

    }

    public function getCategoryById($id){
        if($brand=$this->settings_model->getCategoryById($id)){
            echo $brand;
        }
    }

    public function edit_category()
    {


        $this->form_validation->set_rules('name', 'category name', 'trim|required');

        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data = array(
                'name' => $this->input->post('name'),
                'parent_id' => $this->input->post('parent'),
            );

            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/categories/';
                $config['allowed_types'] ='gif|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                // $config['max_width'] = ;
                //$config['max_height'] =;
                $config['overwrite'] = FALSE;
                //$config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
                $this->load->library('image_lib');
                $config['image_library'] = 'gd2';
                $config['source_image'] = $this->upload_path . $photo;
                $config['new_image'] = $this->thumbs_path . $photo;
                $config['maintain_ratio'] = TRUE;
                //   $config['width'] = $this->Settings->twidth;
                // $config['height'] = $this->Settings->theight;
                $this->image_lib->clear();
                $this->image_lib->initialize($config);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
                $this->image_lib->clear();
            }
        }elseif ($this->input->post('add_brand')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/categories");
        }

        if ($this->form_validation->run() == true && $this->settings_model->editCategory($data,$id)) {
            $this->session->set_flashdata('message', 'Category updated');
            redirect("settings/categories");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            redirect("settings/categories");
            //  $this->data['modal_js'] = $this->site->modal_js();
            //$this->data['manufacturer'] = $this->site->getAllManufacturers();
            //$this->load->view($this->theme . 'settings/add_brand', $this->data);

        }

    }
    public function delete_category($id){

        if($this->settings_model->deleteCategory($id)){
            redirect('categories');
        }else{
            redirect('categories');
        }
    }

    public function add_unit()
    {


        $this->form_validation->set_rules('name', 'Unit name', 'trim|required');

        if ($this->form_validation->run() == true) {
            $data = array(
                'name' => $this->input->post('name'),
                'code' => $this->input->post('name'),
                'base_unit' => $this->input->post('base_unit') ? $this->input->post('base_unit') : NULL,
                 'company_id'=>$_SESSION['company_id']
            );


        }elseif ($this->input->post('add_unit')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/units");
        }
;
        if ($this->form_validation->run() == true && $this->settings_model->addUnit($data)) {
            $this->session->set_flashdata('message', 'Unit added');
            redirect("settings/units");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $data['template'] = 'settings/units';
        $data['page'] = 'Units List';
        $data['title'] = 'Units List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['units'] = $this->settings_model->getAllUnits();
        $data['base_units'] = $this->settings_model->getAllBaseUnits();
        $this->admin_layout($data);

        }

    }
    public function getUnitById($id){
        if($brand=$this->settings_model->getUnitById($id)){
            echo $brand;
        }
    }

    public function edit_unit()
    {


        $this->form_validation->set_rules('name', 'Unit name', 'trim|required');

        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data = array(
                'name' => $this->input->post('name'),
                'code' => $this->input->post('name'),
                'base_unit' => $this->input->post('base_unit') ? $this->input->post('base_unit') : NULL,
            );


        }elseif ($this->input->post('edit_unit')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/units");
        }
        ;
        if ($this->form_validation->run() == true && $this->settings_model->editUnit($data,$id)) {
            $this->session->set_flashdata('message', 'unit updated');
            redirect("settings/units");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            redirect("settings/units");
            //  $this->data['modal_js'] = $this->site->modal_js();
            //$this->data['manufacturer'] = $this->site->getAllManufacturers();
            //$this->load->view($this->theme . 'settings/add_brand', $this->data);

        }

    }

    public function delete_unit($id){

        if($this->settings_model->deleteUnit($id)){
            redirect('units');
        }else{
            redirect('units');
        }
    }

    public function add_customer_group()
    {

        /*$this->form_validation->set_rules('name', 'name', 'trim|required|alpha_numeric_spaces');
*/
        $this->form_validation->set_rules('name', 'Name','trim|required');

        if ($this->form_validation->run() == true) {
            $data = array(
                'name' => $this->input->post('name'),
                'company_id'=>$_SESSION['company_id'],
            );


        }
        if ($this->form_validation->run() == true && $this->settings_model->addCustomerGroup($data)) {
            $this->session->set_flashdata('message', "Customer Group Added");
            redirect("settings/customer_group");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $data['template'] = 'settings/customer_group';
        $data['page'] = 'Customer Group';
        $data['title'] = 'Customer Group';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['groups'] = $this->settings_model->getAllCustomerGroup();
        //$data['base_units'] = $this->settings_model->getAllBaseUnits();
        $this->admin_layout($data);

        }

    }
    public function getCustomerGroupById($id){
        if($group=$this->settings_model->getCustomerGroupDataById($id)){
            echo $group;
        }
    }

    public function edit_customer_group()
    {
        $this->form_validation->set_rules('name', 'Name', 'trim|required');

        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data = array(
                'name' => $this->input->post('name'),
            );
        }

        if ($this->form_validation->run() == true && $this->settings_model->editCustomerGroup($data,$id)) {
            $this->session->set_flashdata('message', 'Customer group updated');
            redirect("settings/customer_group");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            redirect("settings/customer_group");

        }

    }

    public function delete_customer_group($id){

        if($this->settings_model->deleteCustomerGroup($id)){
            redirect('settings/customer_group');
        }else{
            redirect('settings/customer_group');
        }
    }

    function add_product_group($id=NULL)
    {
       // $this->sma->checkPermissions();
        //$this->load->helper('security');
        $this->form_validation->set_rules('category', 'Category', 'required|is_natural_no_zero');
        $this->form_validation->set_rules('group_name','Group name','required');
        if ($this->form_validation->run() == true) {
            $data = array(
                'category_id' => $this->input->post('category'),
                'subcategory_id' => $this->input->post('subcategory') ? $this->input->post('subcategory') : 0,
                'group_name' => $this->input->post('group_name'),
                'company_id'=>$_SESSION['company_id']
            );
        }
        if ($this->form_validation->run() == true && $this->settings_model->addGroup($data)) {
            $this->session->set_flashdata('message', "product_group_added");
            redirect('settings/product_group');
        } else {
          $data['template'] = 'settings/product_groups';
        $data['page'] = 'Product Groups List';
        $data['title'] = 'Product Groups List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['product_groups'] = $this->settings_model->getAllProductGroups();
        $data['categories'] = $this->settings_model->getCategories();
        $data['product'] = $id ? $this->products_model->getProductByID($id) : NULL;
        $this->admin_layout($data);
           // $this->load->view($this->theme . 'settings/add_product_groups', $this->data);
        }

    }

    public function getGroupById($id){
        if($brand=$this->settings_model->getGroupById($id)){
            echo $brand;
        }
    }

    function edit_product_group($id=NULL)
    {

        // $this->sma->checkPermissions();
        $this->load->helper('security');
        $this->form_validation->set_rules('category1', 'Category', 'required');
        $this->form_validation->set_rules('group_name','Group name','required');
        if ($this->form_validation->run() == true) {
            $id= $this->input->post('id');
            $data = array(
                'category_id' => $this->input->post('category1'),
                'subcategory_id' => $this->input->post('subcategory1') ? $this->input->post('subcategory1') : 0,
                'group_name' => $this->input->post('group_name'),
            );
        }
        if ($this->form_validation->run() == true && $this->settings_model->editGroup($data,$id)) {
            $this->session->set_flashdata('message', "product_group_added");
            redirect('settings/product_group');
        } else {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));

            redirect('settings/product_group');
            // $this->load->view($this->theme . 'settings/add_product_groups', $this->data);
        }

    }

    public function delete_product_groups($id){

        if($this->settings_model->deleteGroup($id)){
            redirect('product_group');
        }else{
            redirect('product_group');
        }
    }

    function import_manufacturer()
    {

        $this->load->helper('security');
        $this->form_validation->set_rules('userfile', 'upload_file', 'xss_clean');

        if ($this->form_validation->run() == true) {

            if (isset($_FILES["userfile"])) {

                $this->load->library('upload');
                $config['upload_path'] = 'files/';
                $config['allowed_types'] = 'csv';
                $config['max_size'] = 1024;
                $config['overwrite'] = TRUE;
                $this->upload->initialize($config);
              //  die();
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("settings/manufacturers");
                }

                $csv = $this->upload->file_name;

                $arrResult = array();
                $handle = fopen('files/' . $csv, "r");
                if ($handle) {
                    while (($row = fgetcsv($handle, 5000, ",")) !== FALSE) {
                        $arrResult[] = $row;
                    }
                    fclose($handle);
                }
                $titles = array_shift($arrResult);
                $keys = array( 'name');
                $final = array();
                foreach ($arrResult as $key => $value) {
                    $final[] = array_combine($keys, $value);
                }

                foreach ($final as $csv_ct) {
                    //if ( ! $this->settings_model->manufacturer_model(trim($csv_ct['code']))) {
                    $data[] = array(
                        // 'code' => trim($csv_ct['code']),
                        'name' => trim($csv_ct['name']),
                        'company_id'=>$_SESSION['company_id']
                    );
                    //}
                }
            }

            // $this->sma->print_arrays($data);
        }

        if ($this->form_validation->run() == true && $this->settings_model->addManufacturers($data)) {
            unlink('files/' . $csv);
            $this->session->set_flashdata('message', 'Manufacturer_Added');
            redirect('settings/manufacturers');
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['userfile'] = array('name' => 'userfile',
                'id' => 'userfile',
                'type' => 'text',
                'value' => $this->form_validation->set_value('userfile')
            );
            //$this->data['modal_js'] = $this->site->modal_js();
           // $this->load->view($this->theme.'settings/import_manufacturer', $this->data);

        }
    }
    function import_brands()
    {

        $this->load->helper('security');
        $this->form_validation->set_rules('userfile', 'upload_file', 'xss_clean');

        if ($this->form_validation->run() == true) {

            if (isset($_FILES["userfile"])) {

                $this->load->library('upload');
                $config['upload_path'] = 'files/';
                $config['allowed_types'] = 'csv';
                $config['max_size'] = 1024;
                $config['overwrite'] = TRUE;
                $this->upload->initialize($config);

                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("settings/brands");
                }

                $csv = $this->upload->file_name;

                $arrResult = array();
                $handle = fopen('files/' . $csv, "r");
                if ($handle) {
                    while (($row = fgetcsv($handle, 5000, ",")) !== FALSE) {
                        $arrResult[] = $row;
                    }
                    fclose($handle);
                }
                $titles = array_shift($arrResult);
                $keys = array('name','manufacturer');
                $final = array();
                foreach ($arrResult as $key => $value) {
                    $final[] = array_combine($keys, $value);
                }

                foreach ($final as $csv_ct) {
                    if ($mid=$this->settings_model->getManufacturerByName(trim($csv_ct['manufacturer']))) {

                        if (!$this->settings_model->getBrandByName(trim($csv_ct['name']), trim($csv_ct['manufacturer']))) {
                            $data[] = array(
                                //'code' => trim($csv_ct['code']),
                                'name' => trim($csv_ct['name']),
                                'manufacturer_id' => $mid,
                                'image' => trim($csv_ct['image']),
                                'company_id'=>$_SESSION['company_id']
                            );
                        }
                    }
                }
            }

            // $this->sma->print_arrays($data);
        }

        if ($this->form_validation->run() == true && !empty($data) && $this->settings_model->addBrands($data)) {
            unlink('files/' . $csv);
            $this->session->set_flashdata('message', "Brands added");
            redirect('settings/brands');
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['userfile'] = array('name' => 'userfile',
                'id' => 'userfile',
                'type' => 'text',
                'value' => $this->form_validation->set_value('userfile')
            );
         //   $this->data['modal_js'] = $this->site->modal_js();
           // $this->load->view($this->theme.'settings/import_brands', $this->data);

        }
    }

    function import_categories()
    {

        $this->load->helper('security');
        $this->form_validation->set_rules('userfile', "upload file", 'xss_clean');

        if ($this->form_validation->run() == true) {

            if (isset($_FILES["userfile"])) {

                $this->load->library('upload');
                $config['upload_path'] = 'files/';
                $config['allowed_types'] = 'csv';
                $config['max_size'] = 1024;
                $config['overwrite'] = TRUE;
                $this->upload->initialize($config);

                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("settings/categories");
                }

                $csv = $this->upload->file_name;

                $arrResult = array();
                $handle = fopen('files/' . $csv, "r");
                if ($handle) {
                    while (($row = fgetcsv($handle, 5000, ",")) !== FALSE) {
                        $arrResult[] = $row;
                    }
                    fclose($handle);
                }
                $titles = array_shift($arrResult);
                $keys = array( 'name', 'pcode');
                $final = array();
                foreach ($arrResult as $key => $value) {
                    $final[] = array_combine($keys, $value);
                }

                foreach ($final as $csv_ct) {
                    // if ( ! $this->settings_model->getCategoryByCode(trim($csv_ct['code']))) {
                    $pcat = NULL;
                    $pcode = trim($csv_ct['pcode']);
                    if (!empty($pcode)) {

                        if ($pcategory = $this->settings_model->getCategoryByCode(trim($csv_ct['pcode']))) {

                            $data[] = array(
                                // 'code' => trim($csv_ct['code']),
                                'name' => trim($csv_ct['name']),
                                'image' => trim($csv_ct['image']),
                                'parent_id' => $pcategory,
                                'company_id'=>$_SESSION['company_id']
                            );

                        }
                    } else {
                        $data[] = array(
                            // 'code' => trim($csv_ct['code']),
                            'name' => trim($csv_ct['name']),
                            'image' => trim($csv_ct['image']),
                            'parent_id' => NULL,
                            'company_id'=>$_SESSION['company_id']
                        );
                    }
                    //  }
                }
            }

            // $this->sma->print_arrays($data);
        }
       // print_r($data);die();
        if ($this->form_validation->run() == true && $this->settings_model->addCategories($data)) {
            unlink('files/' . $csv);
            $this->session->set_flashdata('message', "Categories added");
           redirect('settings/categories');
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['userfile'] = array('name' => 'userfile',
                'id' => 'userfile',
                'type' => 'text',
                'value' => $this->form_validation->set_value('userfile')
            );
          //  $this->data['modal_js'] = $this->site->modal_js();
            //$this->load->view($this->theme.'settings/import_categories', $this->data);

        }
    }

    function import_product_group()
    {
        $this->load->helper('security');
        $this->form_validation->set_rules('userfile', "Upload File", 'xss_clean');

        if ($this->form_validation->run() == true) {

            if (isset($_FILES["userfile"])) {

                $this->load->library('upload');
                $config['upload_path'] = 'files/';
                $config['allowed_types'] = 'csv';
                $config['max_size'] = 1024;
                $config['overwrite'] = TRUE;
                $this->upload->initialize($config);

                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("settings/product_group");
                }

                $csv = $this->upload->file_name;

                $arrResult = array();
                $handle = fopen('files/' . $csv, "r");

                if ($handle) {
                    fgetcsv($handle);
                    while (($row = fgetcsv($handle, 5000, ",")) !== FALSE) {
                        $fieldCount = count($row);
                        $item1=$this->settings_model->getCategoryNameByID($row[1]);
                        $item2=$this->settings_model->getCategoryNameByID($row[2]);
                        $item3=$row[0];
                        $arrResult[] =array($item3,$item1,$item2);
                    }
                    fclose($handle);
                }
                foreach ($arrResult as $value) {
                    $arr[]=$value;
                }

                $titles = array_shift($arrResult);
                $keys = array('group_name','category_id', 'subcategory_id');
                $final = array();
                foreach ($arr as $key => $value) {
                    $final[] = array_combine($keys, $value);
                }
                foreach ($final as $csv_ct) {
                    $data[] = array(
                        'category_id' => trim($csv_ct['category_id']),
                        'subcategory_id' => trim($csv_ct['subcategory_id']),
                        'group_name' => trim($csv_ct['group_name']),
                        'company_id'=>$_SESSION['company_id']
                    );

                }
            }
        }

        if ($this->form_validation->run() == true && !empty($data) && $this->settings_model->addProductGroups($data)) {
            $this->session->set_flashdata('message', "Product group added ");
            redirect('settings/product_group');

        } else {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['userfile'] = array('name' => 'userfile',
                'id' => 'userfile',
                'type' => 'text',
                'value' => $this->form_validation->set_value('userfile')
            );
         //   $this->data['modal_js'] = $this->site->modal_js();
          //  $this->load->view($this->theme.'settings/import_product_group', $this->data);

        }
    }

    function brand_actions()
    {

        $this->form_validation->set_rules('form_action', "form action", 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->deleteBrand($id);
                    }
                    $this->session->set_flashdata('message', "Brand deleted successfully");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                     $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Brands');
                    $excel->getActiveSheet()->SetCellValue('A1', 'Name');
                    $excel->getActiveSheet()->SetCellValue('B1', 'Manufacturer');
                    // $this->excel->getActiveSheet()->SetCellValue('C1', lang('image'));

                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $brand = $this->settings_model->getBrands($id);
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $brand->name);
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $brand->mname);
                        //  $this->excel->getActiveSheet()->SetCellValue('C' . $row, $brand->image);
                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'brands_' . date('Y_m_d_H_i_s');
                     $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }elseif($this->input->post('form_action') == 'getdata') {
                $data['companies']=$this->customer_model->getAllCompanies();
                $company_id=$this->input->post('company');
                $data['template'] = 'settings/brands';
                $data['page'] = 'Brands List';
                $data['title'] = 'Brands List';
                $data['brands'] = $this->settings_model->getAllBrandsByCompany($company_id);
                $data['manufacturers'] = $this->settings_model->getAllManufacturers();
                  $this->admin_layout($data);
                }else {
                $this->session->set_flashdata('error',"No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function manufacturer_actions()
    {
        $this->form_validation->set_rules('form_action', "form_action", 'required');

        if ($this->form_validation->run() == true) {
            if (!empty($_POST['val'])) {
                
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->deleteManufacturer($id);
                    }
                    $this->session->set_flashdata('message', "Manufacturer deleted");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                    $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Manufacturer');
                    $excel->getActiveSheet()->SetCellValue('A1','Name');



                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $customer = $this->settings_model->getManufacturer($id);
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $customer->name);

                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'Manufacturers_' . date('Y_m_d_H_i_s');
                    $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }elseif($this->input->post('form_action') == 'getdata') {
                  $company_id=$this->input->post('company');
                  $data['template'] = 'settings/manufacturers';
                    $data['page'] = 'Manufacturers List';
                    $data['title'] = 'Manufacturers List';
                    $data['companies']=$this->customer_model->getAllCompanies();
                    $data['manufacturers'] = $this->settings_model->getAllManufacturersByCompany($company_id);
                  $this->admin_layout($data);
                }
             else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function category_actions()
    {

        $this->form_validation->set_rules('form_action', "form action", 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->deleteCategory($id);
                    }
                    $this->session->set_flashdata('message', "Category deleted successfully");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                     $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Category');
                    $excel->getActiveSheet()->SetCellValue('A1','Category Name');
                    $excel->getActiveSheet()->SetCellValue('B1', 'Parent Category Name');


                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $category = $this->settings_model->getCategory($id);
                        if( $category->parent_id==NULL || $category->parent_id==0){
                            $parent='';
                        }else {
                            $q = $this->db->get_where('categories', array('id' => $category->parent_id))->row();
                            $parent=$q->name;
                        }
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $category->name);
                        $excel->getActiveSheet()->SetCellValue('B' . $row,$parent);

                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'Categories_' . date('Y_m_d_H_i_s');
                    $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }elseif($this->input->post('form_action') == 'getdata') {
                   $company_id=$this->input->post('company');
                    $data['template'] = 'settings/categories';
                    $data['page'] = 'Categories List';
                    $data['title'] = 'Categories List';
                    $data['companies']=$this->customer_model->getAllCompanies();
                    $data['category'] = $this->settings_model->getParentCategories();
                    $data['categories'] = $this->settings_model->getAllCategoriesByCompany($company_id);
                  $this->admin_layout($data);
                }else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function unit_actions()
    {

        $this->form_validation->set_rules('form_action', "form action", 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->deleteUnit($id);
                    }
                    $this->session->set_flashdata('message', "Unit deleted successfully");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                     $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Units');
                    $excel->getActiveSheet()->SetCellValue('A1','Unit Name');
                    $excel->getActiveSheet()->SetCellValue('B1', 'Base Unit');



                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $unit = $this->settings_model->getUnit($id);
                        if($unit->base_unit ==NULL){
                            $base_unit='';
                        }else {
                            $qry = $this->db->get_where("units", array('id' => $unit->base_unit))->row();
                            $base_unit=$qry->name;
                        }
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $unit->name);
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $base_unit);

                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'Units_' . date('Y_m_d_H_i_s');
                   $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }elseif($this->input->post('form_action') == 'getdata') {
                   $company_id=$this->input->post('company');
                   $data['template'] = 'settings/units';
                    $data['page'] = 'Units List';
                    $data['title'] = 'Units List';
                    $data['companies']=$this->customer_model->getAllCompanies();
                    $data['units'] = $this->settings_model->getAllUnitsByCompany($company_id);
                    $data['base_units'] = $this->settings_model->getAllBaseUnits();
                  $this->admin_layout($data);
                } else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function productgroup_actions()
    {

        $this->form_validation->set_rules('form_action', "form action", 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->deleteGroup($id);
                    }
                    $this->session->set_flashdata('message', "Product group deleted successfully");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                    $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Product Groups');
                    $excel->getActiveSheet()->SetCellValue('A1','Group Name');
                    $excel->getActiveSheet()->SetCellValue('B1', 'Category');
                    $excel->getActiveSheet()->SetCellValue('C1', 'Subcategory');



                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $customer = $this->settings_model->getProductGroupById($id);

                        $category = $this->db->get_where("categories",array('id'=>$customer->category_id))->row();
                        $subcategory = $this->db->get_where("categories",array('id'=>$customer->subcategory_id))->row();


                        $excel->getActiveSheet()->SetCellValue('A' . $row, $customer->group_name);
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $category->name);
                        $excel->getActiveSheet()->SetCellValue('C' . $row, $subcategory?$subcategory->name:'');

                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'Products_Groups_' . date('Y_m_d_H_i_s');
                    $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }elseif($this->input->post('form_action') == 'getdata') {
                   $company_id=$this->input->post('company');
                   $data['template'] = 'settings/product_groups';
                    $data['page'] = 'Product Groups List';
                    $data['title'] = 'Product Groups List';
                    $data['categories'] = $this->settings_model->getCategories();
                    /*$data['product'] = $id ? $this->products_model->getProductByID($id) : NULL;*/
                    $data['companies']=$this->customer_model->getAllCompanies();
                   $data['product_groups'] = $this->settings_model->getAllProductGroupsByCompany($company_id);
                  $this->admin_layout($data);
                } else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }


    function order_actions()
    {

        $this->form_validation->set_rules('form_action', "form action", 'required');

        if ($this->form_validation->run() == true) {
            if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->delete_order($id);
                    }
                    $this->session->set_flashdata('message', "Order deleted successfully");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

            if (!empty($_POST['val'])) {
                    if ($this->input->post('form_action') == 'export_excel') {
                    $this->load->library('excel');
                    $this->excel->setActiveSheetIndex(0);
                    $this->excel->getActiveSheet()->setTitle('Order');
                    $this->excel->getActiveSheet()->SetCellValue('A1', 'Date');
                    $this->excel->getActiveSheet()->SetCellValue('B1', 'Invoice Number');
                    $this->excel->getActiveSheet()->SetCellValue('C1', 'Customer Name');
                    $this->excel->getActiveSheet()->SetCellValue('D1', 'Product Name');
                    $this->excel->getActiveSheet()->SetCellValue('E1', 'Quantity');
                    $this->excel->getActiveSheet()->SetCellValue('F1', 'Unit');
                    $this->excel->getActiveSheet()->SetCellValue('G1', 'Rate');
                    $this->excel->getActiveSheet()->SetCellValue('H1', 'Subtotal');               

                    $row = 2;$i=0;
                    foreach ($_POST['val'] as $id) {
                       $order = $this->settings_model->getSales($id);
                       $items = $this->settings_model->getSalesItemById($id);
                       for($i=0;$i<sizeof($items);$i++)
                       {   
                            if($i==0)
                            {
                                $this->excel->getActiveSheet()->SetCellValue('A' . $row, date("d-m-Y", strtotime($order->date)));
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $order->invoice_number);
                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $order->customer);
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $items[$i]->product_name);
                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $items[$i]->quantity);
                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, $items[$i]->items_unit);
                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, $items[$i]->net_unit_price);
                        $this->excel->getActiveSheet()->SetCellValue('H' . $row, $items[$i]->subtotal);
                            }
                            else
                            {
                                
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $items[$i]->product_name);
                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $items[$i]->quantity);
                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, $items[$i]->items_unit);
                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, $items[$i]->net_unit_price);
                        $this->excel->getActiveSheet()->SetCellValue('H' . $row, $items[$i]->subtotal);
                            }
                            $row++;
                       }
                                            
                        
                        
                    }

                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                     $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
                    $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
                    

                    $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $filename = 'order_' . date('Y_m_d_H_i_s');
                    $this->load->helper('excel');
                    return create_excel($this->excel, $filename);

                
                    /*if ($this->input->post('form_action') == 'export_excel') {
                    $this->load->library('excel');
                    $this->excel->setActiveSheetIndex(0);
                    $this->excel->getActiveSheet()->setTitle('Order');
                    $this->excel->getActiveSheet()->SetCellValue('A1', 'Date');
                    $this->excel->getActiveSheet()->SetCellValue('B1', 'Invoice Number');
                    $this->excel->getActiveSheet()->SetCellValue('C1', 'Customer Name');
                    $this->excel->getActiveSheet()->SetCellValue('D1', 'Sales Person');
                    $this->excel->getActiveSheet()->SetCellValue('E1', 'Sales Status');
                    $this->excel->getActiveSheet()->SetCellValue('F1', 'Grand Total');
                    $this->excel->getActiveSheet()->SetCellValue('G1', 'Paid');
                    $this->excel->getActiveSheet()->SetCellValue('H1', 'Balance');
                    $this->excel->getActiveSheet()->SetCellValue('I1', 'Payment Status');
                    

                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                       $order = $this->settings_model->getSales($id);
                       $items = $this->settings_model->getSalesItemById($id);
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, date("d-m-Y", strtotime($order->date)));
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $order->invoice_number);
                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $order->customer);
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $order->fname);
                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $order->sale_status);
                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, round($order->grand_total,2));
                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, $order->paid);
                        $this->excel->getActiveSheet()->SetCellValue('H' . $row, round($order->grand_total-$order->paid,2));
                        $this->excel->getActiveSheet()->SetCellValue('I' . $row, $order->payment_status);
                       
                        $row++;
                    }

                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                     $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                    $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(10);
                    

                    $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $filename = 'order_' . date('Y_m_d_H_i_s');
                    $this->load->helper('excel');
                    return create_excel($this->excel, $filename);
    */
                }
            } elseif($this->input->post('form_action') == 'getdata') {
                $company_id=$this->input->post('company');
                $data['template'] = 'settings/orderlist';
                $data['page'] = 'Order List';
                $data['title'] = 'Order List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['orderlist'] = $this->settings_model->getAllOrdersByCompany($company_id);
                $this->admin_layout($data);  
                }
            else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function customergroup_actions()
    {
        $this->form_validation->set_rules('form_action', "form_action", 'required');

        if ($this->form_validation->run() == true) {
            if (!empty($_POST['val'])) {
                
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->deleteCustomerGroup($id);
                    }
                    $this->session->set_flashdata('message', "customer group deleted");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                   $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Customer Group');
                    $excel->getActiveSheet()->SetCellValue('A1','Name');



                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $customer = $this->settings_model->getCustomerGroupByID($id);
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $customer->name);

                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'CustomerGroup_' . date('Y_m_d_H_i_s');
                    $writer = new Xlsx($excel);
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }elseif($this->input->post('form_action') == 'getdata') {
                  $company_id=$this->input->post('company');
                    $data['template'] = 'settings/customer_group';
                    $data['page'] = 'Customer Group';
                    $data['title'] = 'Customer Group';
                    $data['companies']=$this->customer_model->getAllCompanies();
                    $data['groups'] = $this->settings_model->getAllCustomerGroupByCompany($company_id);
                  $this->admin_layout($data);
                }
             else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function area_actions()
    {

        $this->form_validation->set_rules('form_action', "form action", 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->settings_model->deleteArea($id);
                    }
                    $this->session->set_flashdata('message', "Bit/Area deleted");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                     $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Area');
                    $excel->getActiveSheet()->SetCellValue('A1','City');
                    $excel->getActiveSheet()->SetCellValue('B1','Area/Beat');
                    $excel->getActiveSheet()->SetCellValue('C1','Distributor Email');

                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $area = $this->settings_model->getBitsByID($id);
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $area->city);
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $area->bit);
                        $excel->getActiveSheet()->SetCellValue('C' . $row, $area->distributor_email);
                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
                    $excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'Area_' . date('Y_m_d_H_i_s');
                    $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
                
            }elseif($this->input->post('form_action') == 'getdata') {
                   $company_id=$this->input->post('company');
                   $data['template'] = 'settings/area';
                    $data['page'] = 'Bit/Area List';
                    $data['title'] = 'Bit/Area List';
                    $data['companies']=$this->customer_model->getAllCompanies();
                    $data['area'] = $this->settings_model->getAllAreasByCompany($company_id);
                  $this->admin_layout($data);
                } else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    public function getSaleId($id){
        if($sale=$this->settings_model->getSaleId($id)){
            echo $sale;
        }
    }

    public function add_payment11($id)
    {
        $this->load->helper('security');
        $sale = $this->settings_model->getInvoiceByID($id);
        if ($sale->payment_status == 'paid' && $sale->grand_total == $sale->paid) {
            echo "false";
        }
        else
        {
        $this->form_validation->set_rules('amount-paid', "amount", 'required');
        $this->form_validation->set_rules('paid_by', "paid_by", 'required');
       /* $this->form_validation->set_rules('userfile', "attachment", 'xss_clean');*/
        if ($this->form_validation->run() == true) {
            $customer_id = null;
            $date = date('Y-m-d H:i:s');
            
            $payment = array(
                'date' => $date,
                'sale_id' => $this->input->post('sale_id'),
                'reference_no' => $this->input->post('reference_no') ? $this->input->post('reference_no') : $this->settings_model->getReference('pay', $this->input->post('sale_id')),
                'amount' => $this->input->post('amount-paid'),
                'paid_by' => $this->input->post('paid_by'),
                'cheque_no' => $this->input->post('cheque_no'),
                'cc_no' => $this->input->post('paid_by') == 'gift_card' ? $this->input->post('gift_card_no') : $this->input->post('pcc_no'),
                'cc_holder' => $this->input->post('pcc_holder'),
                'cc_month' => $this->input->post('pcc_month'),
                'cc_year' => $this->input->post('pcc_year'),
                'cc_type' => $this->input->post('pcc_type'),
                'note' => $this->input->post('note'),
                'created_by' => $_SESSION['user_id'],
                'type' => 'received',
                'company_id' => $_SESSION['company_id'],
            );

            //echo $_FILES['userfile']['size'];die;
            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/payment';
                $config['allowed_types'] ='pdf|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $payment['attachment'] = $photo;
            }

        } elseif ($this->input->post('add_payment')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }

        if ($this->form_validation->run() == true && $this->settings_model->addPayment11($payment, $customer_id)) {
            $_SESSION['success'] = 'Payment added successfully';
            redirect($_SERVER["HTTP_REFERER"]);
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            if ($sale->sale_status == 'returned' && $sale->paid == $sale->grand_total) {
                    $_SESSION['error'] = 'Payment was returned';
                //$this->session->set_flashdata('warning', 'payment_was_returned');
            }
            $data['inv'] = $sale;
            $data['payment_ref'] = ''; //$this->site->getReference('pay');
           // $data['modal_js'] = $this->settings_model->modal_js();

            $this->load->view('public/themes/default/settings/payment', $data);
        }
    }
    }


    public function getStatus($id){ 
        if($sale=$this->settings_model->getStatus($id)){
            echo $sale;
        }
    }
    public function changestatus(){
        $sale_id=$this->input->post('sale_id');
        $status=$this->input->post('deliverystatus');
        $this->db->set('status',$status);
        $this->db->where('id',$sale_id);
        $this->db->update('lw_sales');
        $_SESSION['success']='Delivery status updated successfully';
        redirect("settings/orderlist");
    }

 
    public function add_payment(){
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required');
        $this->form_validation->set_rules('paid_by','Paid By', 'required');
//die($this->form_validation->run());
        if ($this->form_validation->run() == true) {
            $sale_id=$this->input->post('sale_id');
            $data = array(
                'date' => date('Y-m-d',strtotime($this->input->post('date'))),
                'amount' => $this->input->post('amount'),
                'paid_by' => $this->input->post('paid_by'),
                'note' => $this->input->post('note'),
                'company_id'=>$_SESSION['company_id'],
                'sale_id'=>$sale_id

            );
            $sales_data=array('paid'=>$this->input->post('amount'));
            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/payment/';
                $config['allowed_types'] ='pdf|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                // $config['max_width'] = ;
                //$config['max_height'] =;
                $config['overwrite'] = FALSE;
                // $config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['attachement'] = $photo;
                $this->load->library('image_lib');
               // $config['image_library'] = 'gd2';
                $config['source_image'] = $this->upload_path . $photo;
                //$config['new_image'] = $this->thumbs_path . $photo;
                $config['maintain_ratio'] = TRUE;
                //   $config['width'] = $this->Settings->twidth;
                // $config['height'] = $this->Settings->theight;
               $this->image_lib->clear();
               $this->image_lib->initialize($config);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
                $this->image_lib->clear();
            }
        }elseif ($this->input->post('add_payment')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/orderlist");
        }
//print_r($data);die();
        if ($this->form_validation->run() == true && $this->settings_model->addPayment($data,$sales_data,$sale_id)) {
            $this->session->set_flashdata('message', "Payment added successfully");
            redirect("settings/orderlist");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            redirect("settings/orderlist");
            //  $this->data['modal_js'] = $this->site->modal_js();
            //$this->data['manufacturer'] = $this->site->getAllManufacturers();
            //$this->load->view($this->theme . 'settings/add_brand', $this->data);

        }

    }


    public function delete_order($id){

        if($this->settings_model->delete_order($id)){
            redirect('settings/orderlist');
        }else{
            redirect('settings/orderlist');
        }
    }


    public function suggestions()
    {
        $this->output->enable_profiler(TRUE);
        $term = $this->input->get('term', true);
       // $warehouse_id = $this->input->get('warehouse_id', true);
        $customer_id = $this->input->get('customer_id', true);
        $price = 0;
        $weight = 0 ;
        $flg = 0;


       /* if (strlen($term) < 1 || !$term) {
            die("<script type='text/javascript'>setTimeout(function(){ window.top.location.href = '" . admin_url('welcome') . "'; }, 10);</script>");
        }*/

        if (strlen($term) == 17 && is_numeric($term)) {
            $flg = 1;

            $weight = substr($term,7,5)/1000;
            $price = substr($term,12,5)/10;

            $term = substr($term,0,7);



            //$array = str_split('9700070011836628', 7);

        }//loose product



        //$analyzed = $this->sma->analyze_term($term);
       // $sr = $analyzed['term'];
        //$option_id = $analyzed['option_id'];

      // $customer = $this->settings_model->getCompanyByID($customer_id);

      //  $customer_group = $this->settings_model->getCustomerGroupByID($customer->customer_group_id);
       $rows = $this->sales_model->getProductNames($term);

        if ($rows) {
            $c = str_replace(".", "", microtime(true));
            $r = 0;


            foreach ($rows as $row) {

                unset($row->cost, $row->details, $row->product_details, $row->image, $row->barcode_symbology, $row->cf1, $row->cf2, $row->cf3, $row->cf4, $row->cf5, $row->cf6, $row->supplier1price, $row->supplier2price, $row->cfsupplier3price, $row->supplier4price, $row->supplier5price, $row->supplier1, $row->supplier2, $row->supplier3, $row->supplier4, $row->supplier5, $row->supplier1_part_no, $row->supplier2_part_no, $row->supplier3_part_no, $row->supplier4_part_no, $row->supplier5_part_no);
                $option = false;
                $row->quantity = 0;
                $row->item_tax_method = $row->tax_method;
                if($flg==1)
                    $row->qty = $weight;

                else
                    $row->qty = 1;
                $row->discount = '0';
                $row->serial = '';
              //  $options = $this->sales_model->getProductOptions($row->id);
               /* if ($options) {
                    $opt = $option_id && $r == 0 ? $this->sales_model->getProductOptionByID($option_id) : $options[0];
                    if (!$option_id || $r > 0) {
                        $option_id = $opt->id;
                    }
                } else {
                    $opt = json_decode('{}');
                    $opt->price = 0;
                    $option_id = 0;//FALSE;
                }*/
                $opt = json_decode('{}');
                $opt->price = 0;
                $option_id = 0;//FALSE;

                $row->option = $option_id;
               /* $pis = $this->site->getPurchasedItems($row->id, $row->option);
                if ($pis) {
                    foreach ($pis as $pi) {
                        $row->quantity += $pi->quantity_balance;
                    }
                }*/
              /* if ($options) {
                    $option_quantity = 0;
                    foreach ($options as $option) {
                        $pis = $this->site->getPurchasedItems($row->id, $row->option);
                        if ($pis) {
                            foreach ($pis as $pi) {
                                $option_quantity += $pi->quantity_balance;
                            }
                        }
                        if ($option->quantity > $option_quantity) {
                            $option->quantity = $option_quantity;
                        }
                    }
                }*/
                if ($row->promotion) {
                    $row->price = $row->promo_price;
                }/* elseif ($customer->price_group_id) {
                    if ($pr_group_price = $this->site->getProductGroupPrice($row->id, $customer->price_group_id)) {
                        $row->price = $pr_group_price->price;
                    }
                }*/
                //  die($customer_group->percent);
                $row->price = $row->price;
                $row->real_unit_price = $row->price;
                //$row->base_quantity = 1;

                $row->base_unit = $row->unit;
                $row->base_unit_price = $row->price;
                $row->unit = $row->sale_unit ? $row->sale_unit : $row->unit;
                $row->comment = '';
                $row->mrp = $row->mrp;
                $combo_items = false;
                if ($row->type == 'combo') {
                    $combo_items = $this->sales_model->getProductComboItems($row->id);
                }
                //$units = $this->sales_model->getUnitsByBUID($row->base_unit);
              //  $tax_rate = $this->sales_model->getTaxRateByID($row->tax_rate);

                //  $pr[] = array('id' => ($c + $r), 'item_id' => $row->id, 'label' => $row->name . " (" . $row->code . ")", 'category' => $row->category_id,
                //    'row' => $row, 'combo_items' => $combo_items, 'tax_rate' => $tax_rate, 'units' => $units, 'options' => $options);

                if($row->price2 !='') {$row->price2;} else {$row->price2='';}
                if($row->price3 !=''){ $row->price3;} else {$row->price3='';}

                //if($row->price4 !='0.0000') $row->price4; else $row->price4='';
                //if($row->price5 !='0.0000') $row->price5; else $row->price5='';
                $pr[] = array('id' => ($c + $r), 'item_id' => $row->id, 'label' => $row->name . " (" . $row->code . ")", 'category' => $row->category_id, 'price' =>number_format((float)$row->price, 4, '.', ''),'price2' => $row->price2,'price3' =>$row->price3, 'row' => $row, 'combo_items' => $combo_items /* , 'tax_rate' => $tax_rate, 'units' => $units*/);


                $r++;
            }
           echo json_encode($pr);
        } else {
            echo json_encode(array(array('id' => 0, 'label' => 'No match found', 'value' => $term)));
        }
    }

    public function createpdf($id,$invoice_number)
    {
        $company_id=$this->utils_model->getCompanyIdBySaleId($id);
        if($_SESSION['usertype']==='customer admin' && $company_id===$_SESSION['company_id'])
        {
            $this->utils_model->createPdfInDesktop($id,$invoice_number);
        }
        else if($_SESSION['usertype']==='super admin')
        {
            $this->utils_model->createPdfInDesktop($id,$invoice_number);
        }
        $_SESSION['error']='You dont have permission';
        redirect('settings/orderlist');

    }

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

    public function area()
    {
        $data['template'] = 'settings/area';
        $data['page'] = 'Bit/Area List';
        $data['title'] = 'Bit/Area List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['area'] = $this->settings_model->getAllAreas();
        //$data['base_units'] = $this->settings_model->getAllBaseUnits();
        $this->admin_layout($data);
    }
    public function add_area()
    {
        $this->form_validation->set_rules('city', 'City', 'trim|required|alpha_numeric_spaces');
        $this->form_validation->set_rules('area', 'Area', 'trim|required|alpha_numeric_spaces');
        $this->form_validation->set_rules('distributor_email', 'distributor email', 'trim|required|valid_email');

        if ($this->form_validation->run() == true) {
            $data = array(
                'city' => $this->input->post('city'),
                'bit' => $this->input->post('area'),
                'distributor_email' => $this->input->post('distributor_email'),
                'company_id'=>$_SESSION['company_id'],
                'day'=>$this->input->post('day'),
            );
        }elseif ($this->input->post('add_area')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/area");
        }

        if ($this->form_validation->run() == true && $this->settings_model->addArea($data)) {
            $this->session->set_flashdata('message', "Area addes successfully");
            redirect("settings/area");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $data['template'] = 'settings/area';
            $data['page'] = 'Bit/Area List';
            $data['title'] = 'Bit/Area List';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['area'] = $this->settings_model->getAllAreas();
        //$data['base_units'] = $this->settings_model->getAllBaseUnits();
        $this->admin_layout($data);

        }

    }
    public function getAreaById($id){
        if($area=$this->settings_model->getareaById($id)){
            echo $area;
        }
    }
    public function edit_area()
    {
        $this->form_validation->set_rules('city', 'City', 'trim|required|alpha_numeric_spaces');
        $this->form_validation->set_rules('area', 'Area', 'trim|required|alpha_numeric_spaces');
        $this->form_validation->set_rules('distributor_email', 'distributor email', 'trim|required|valid_email');

        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data = array(
                'city' => $this->input->post('city'),
                'bit' => $this->input->post('area'),
                'distributor_email' => $this->input->post('distributor_email'),
                'day'=>$this->input->post('day'),
            );


        }elseif ($this->input->post('edit_area')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect("settings/area");
        }
        if ($this->form_validation->run() == true && $this->settings_model->editArea($data,$id)) {
            $this->session->set_flashdata('message', "Area updated successfully");
            redirect("settings/Area");
        } else {

            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            redirect("settings/area");
            //  $this->data['modal_js'] = $this->site->modal_js();
            //$this->data['manufacturer'] = $this->site->getAllManufacturers();
            //$this->load->view($this->theme . 'settings/add_brand', $this->data);

        }

    }
    public function delete_area($id){

        if($this->settings_model->deleteArea($id)){
            redirect('area');
        }else{
            redirect('area');
        }
    }

    public function edit_sale($id = null)
    {
        $i = sizeof($_POST['product_id']);
        $grand_total=0;
        $total=0;
        $product_tax=0;
        $total_items=0;
        $totalIGSTAmt = 0;
        $totalCGSTAmt = 0;
        $totalSGSTAmt = 0;
        $totalCESSAmt = 0;
        $order_tax=0;
         for ($r = 0; $r < $i; $r++) {
            $result=$this->products_model->getProductById($_POST['product_id'][$r]);
            $item_id = $_POST['product_id'][$r];
            $item_code = $result->code;
            $item_name = $result->name;
            $item_type = $result->type;
            $item_unit = $result->unit;
            $item_tax_rate = $result->gst_rate;
            $gst_code = $result->gst_code;
            $cessrate = $result->cess; 
            $tax_method=$result->tax_method;
            $prod_mrp=$result->mrp;
            $item_net_price=$_POST['net_unit_price'][$r];
            $unit_price=$_POST['net_unit_price'][$r];
            $item_actual_quantity=$_POST['quantity'][$r];
            $total_items+=$item_actual_quantity;
            $pr_item_tax=0;
            $tax=$_POST['tax'][$r];
            //$item_unit_quantity=0;
            $item_discount = $_POST['item_discount'][$r] ? $_POST['item_discount'][$r] : NULL;
                $pr_item_discount = 0;
                $subtotal=$_POST['subtotal'][$r];
                /*$grand_total+=$subtotal;*/
                $cgstamt = $_POST['cgst_amt'][$r];
                $sgstamt = $_POST['sgst_amt'][$r];
                $igstamt = $_POST['igst_amt'][$r];
                $cgstrate = $_POST['cgst_rate'][$r];
                $sgstrate = $_POST['sgst_rate'][$r];
                $igstrate = $_POST['igst_rate'][$r];
                $cessrate=$_POST['cess_rate'][$r];
                $cessamt=$_POST['cess_amt'][$r];
                $totalIGSTAmt +=$igstamt;
                $totalCGSTAmt += $cgstamt;
                $totalSGSTAmt += $sgstamt;
                $totalCESSAmt += $cessamt;
                $unit = $this->settings_model->getUnitDataByID($item_unit);
                $prod_qty_unit=$_POST['items_unit'][$r];
                $items_unit_size = 1;
                $items_unit_size=0;
                if($prod_qty_unit == 'unit'){
                    $real_unit_price = $unit_price;
                    $unit_price = $unit_price;
                    $item_quantity = $item_actual_quantity;;//
                    $items_unit_size = 1;   //size is 1 for unit

                }else if($prod_qty_unit == 'dozen'){
                    $real_unit_price = $unit_price;
                    $unit_price = $unit_price * 12;
                    $item_quantity = $item_actual_quantity * 12;//
                    $items_unit_size = 12;   //unit size is 12 for dozen

                }else if($prod_qty_unit == 'case'){
                    $real_unit_price = $unit_price;
                    $unit_price =$unit_price * $result->case_size;
                    $case_size = $result->case_size;
                    $item_quantity = $item_actual_quantity * $case_size;//
                    $items_unit_size = $case_size;    //can be differnt product wise

                }
                $total_amt = $unit_price * $item_actual_quantity;
                $pr_item_tax = $unit_price * $item_tax_rate/100;
                if ($tax_method == '0') {   //for inclusive tax
                    $product_tax += $pr_item_tax;
                    $subtotal = $total_amt;
                }else{   //for exclusive tax amount
                    $product_tax += $pr_item_tax;
                    $total_amt = $total_amt + $sgstamt + $cgstamt + $igstamt + $cessamt;
                    $subtotal = $total_amt;
                }
                $total += $subtotal;
                $grand_total=($total-$item_discount);
                $products[] = array(
                    'product_id' => $item_id,
                    'product_code' => $item_code,
                    'product_name' => $item_name,
                    'product_type' => $item_type,
                    // 'option_id'       => $item_option,
                    'net_unit_price' => $item_net_price,
                    'prod_mrp' => $prod_mrp,
                    'unit_price' => $unit_price,//$this->sma->formatDecimal($item_net_price + $item_tax),
                    'quantity' => $item_actual_quantity,     //actual quantity meand 1- case , 1-dozen
                    'product_unit_id' => $unit ? $unit->id : NULL,
                    'product_unit_code' => $unit ? $unit->code : NULL,
                    'unit_quantity' => $item_quantity,
                    'items_unit' => $prod_qty_unit,
                    'items_unit_size' => $items_unit_size,
                    'item_tax' => $pr_item_tax,
                    'tax_rate_id' => $item_tax_rate,
                    'tax' => $pr_item_tax,
                    'discount' => $item_discount,
                    'item_discount' => $pr_item_discount,
                    'subtotal' => $subtotal,//$this->sma->formatDecimal($subtotal),
                    
                    'real_unit_price' => $real_unit_price,
                    'cgst_rate' => $cgstrate,
                    'cgst_amt' => $cgstamt,

                    'sgst_rate' => $sgstrate,
                    'sgst_amt'  => $sgstamt,

                    'igst_rate' => $igstrate,
                    'igst_amt' => $igstamt,

                    'gst_code' => $gst_code,

                    'cess_rate' => $cessrate,
                    'cess_amt' => $cessamt,
                    'tax_method' => $tax_method

                );
    
            }
            //echo '<pre>';print_r($products);
            $total_tax = ($product_tax + $order_tax);
            $data = array(
                'total' => $total,
                'product_tax' => $product_tax,
                'total_tax' => $total_tax,
                'grand_total' => $grand_total,
                'total_items' => $total_items,
                'cgst_total' => $totalCGSTAmt,
                'sgst_total' => $totalSGSTAmt,
                'igst_total' => $totalIGSTAmt,
                'cess_total' => $totalCESSAmt,
                
            );
            //echo '<pre>';print_r($data);die;
            $rows=$this->settings_model->updateSale($data,$products,$id);
            if($rows)
            {
                redirect("settings/orderlist");
            }else
            {
                $this->editsale($id);
            }
                        
            
        
    }
    public function delete_saleitem($id,$sale_id)
    {
        $sales=$this->settings_model->getSales($sale_id);
        $sale_item=$this->settings_model->getSaleItemByID($id);
        $price=($sale_item->net_unit_price*$sale_item->quantity)+($sale_item->cgst_amt+$sale_item->sgst_amt+$sale_item->igst_amt+$sale_item->cess_amt);
        $total=$sales->grand_total-$price;
        $product_tax=$sales->product_tax-$sale_item->item_tax;
        $total_tax=$sales->total_tax-$sale_item->item_tax;
        $total_items=$sales->total_items-$sale_item->quantity;
        $grand_total=$sales->grand_total-$price;
        $cgst_total=$sales->cgst_total-$sale_item->cgst_amt;
        $sgst_total=$sales->sgst_total-$sale_item->sgst_amt;
        $igst_total=$sales->igst_total-$sale_item->igst_amt;
        $cess_total=$sales->cess_total-$sale_item->cess_amt;
        $data = array(
                'total' => $total,
                'product_tax' => $product_tax,
                'total_tax' => $total_tax,
                'grand_total' => $grand_total,
                'total_items' => $total_items,
                'cgst_total' => $cgst_total,
                'sgst_total' => $sgst_total,
                'igst_total' => $igst_total,
                'cess_total' => $cess_total,
                
            );
        if ($this->db->update('sales', $data, array('id' => $sale_id)) && 
            $this->db->delete('sale_items', array('id' => $id))) 
        {
            redirect("settings/orderlist");
        }
        else
        {
            $this->editsale($sale_id);
        }       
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
    public function payments($id)
    {
        $this->load->helper('security');
        $data['payments'] = $this->settings_model->getInvoicePayments($id);
        $data['inv'] = $this->settings_model->getInvoiceByID($id);
        $data['modal_js'] = $this->settings_model->modal_js();
        $this->load->view('public/themes/default/settings/view_payments', $data);
        
    }

    public function delete_payment($id = null)
    {

        if ($this->settings_model->deletePayment($id)) {
            $this->session->set_flashdata('message', "Payment Deleted");
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    public function edit_payment($id)
    {
        $this->load->helper('security');
        $payment = $this->settings_model->getPaymentByID($id);
        $this->form_validation->set_rules('reference_no', "reference_no", 'required');
         $this->form_validation->set_rules('amount-paid', "amount", 'required');
        $this->form_validation->set_rules('paid_by', "paid_by", 'required');
        $this->form_validation->set_rules('userfile', "attachment", 'xss_clean');
        if ($this->form_validation->run() == true) {
            $customer_id = null;
            $date = $payment->date;
            $payment = array(
                'date' => $date,
                'sale_id' => $this->input->post('sale_id'),
                'reference_no' => $this->input->post('reference_no'),
                'amount' => $this->input->post('amount-paid'),
                'paid_by' => $this->input->post('paid_by'),
                'cheque_no' => $this->input->post('cheque_no'),
                'cc_no' => $this->input->post('pcc_no'),
                'cc_holder' => $this->input->post('pcc_holder'),
                'cc_month' => $this->input->post('pcc_month'),
                'cc_year' => $this->input->post('pcc_year'),
                'cc_type' => $this->input->post('pcc_type'),
                'note' => $this->input->post('note'),
                'created_by' => $this->session->userdata('user_id'),
                'company_id'=>$_SESSION['company_id'],
            );

             if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/payment/';
                $config['allowed_types'] ='pdf|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $payment['attachment'] = $photo;
            }
            //$this->sma->print_arrays($payment);

        } elseif ($this->input->post('edit_payment')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }

        if ($this->form_validation->run() == true && $this->settings_model->updatePayment($id, $payment, $customer_id)) {
            $_SESSION['success']='Payment updated successfully';
            redirect("settings/orderlist");
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['payment'] = $payment;
            $data['modal_js'] = $this->settings_model->modal_js();
            $this->load->view('public/themes/default/settings/edit_payment', $data);
        }
    }

    public function payment_note($id)
    {
        $payment = $this->settings_model->getPaymentByID($id);
        $inv = $this->settings_model->getInvoiceByID($payment->sale_id);
        $data['biller'] = $this->settings_model->getCompanyByID($inv->company_id);
        $data['customer'] = $this->customer_model->getCustomerDetailsById($inv->customer_id);
        $data['state'] = $this->login_model->getStateByID($data['customer']['state']);
        $data['inv'] = $inv;
        $data['payment'] = $payment;
        $data['page_title'] = "Payment Note";
        $data['modal_js'] = $this->settings_model->modal_js();
        $this->load->view('public/themes/default/settings/payment_note', $data);
    }

    public function getGSTData()
    {
        $customer_id=$this->input->post('customer_id');
        $salesman_id=$this->input->post('salesman_id');
        $product_id=$this->input->post('product_id');
        $prod_qty_unit=$this->input->post('unit');
        $discount=$this->input->post('discount');
        $item_actual_quantity=$this->input->post('qty');
        $price=$this->input->post('price');
        $customer_details = $this->customer_model->getCustomerDetailsById($customer_id);
        $salesman_details = $this->sales_model->getuserdata($salesman_id);
        $company_id = $salesman_details->company_id;
        $biller_details = $this->customer_model->getCompanyById($company_id);

        $isSameState = false;
        if ($customer_details['state'] == $biller_details['state_id']) {
            $isSameState = true;
        }
        $result = $this->settings_model->getProductById($product_id,$item_actual_quantity);

        $items_unit_size = 1;
        if($prod_qty_unit == 'unit'){
            $real_unit_price = $price;
            $unit_price = $price;

            $item_quantity = $item_actual_quantity;
            $items_unit_size = 1;   //size is 1 for unit

        }else if($prod_qty_unit == 'dozen'){
            $real_unit_price = $price;
            $unit_price = $price;

            $item_quantity = $item_actual_quantity * 12;
            $items_unit_size = 12;   //unit size is 12 for dozen

        }else if($prod_qty_unit == 'case'){
            $real_unit_price =$price;
            $unit_price = $price;
            $case_size = $result->case_size;

            $item_quantity = $item_actual_quantity * $case_size;
            $items_unit_size = $case_size;

        }
        $total_items=0;
        $product_tax = 0;
        $totalIGSTAmt = 0;
        $totalCGSTAmt = 0;
        $totalSGSTAmt = 0;
        $totalCESSAmt = 0;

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

        $item_discount = $discount ? $discount : NULL;
        $item_unit = $result->unit;

        $total_items +=$item_actual_quantity;

        $gst=$this->gst_calculate($tax_method, $item_actual_quantity , $unit_price, $item_tax_rate, $cessrate, $isSameState );
            $cgstrate = $gst['cgst_rate'];
            $sgstrate = $gst['sgst_rate'];
            $igstrate = $gst['igst_rate'];
            $cessrate = $gst['cess_rate'];

            $igst_amt = $gst['igst_amt'];
            $cgst_amt = $gst['cgst_amt'];
            $sgst_amt = $gst['sgst_amt'];
            $cess_amt = $gst['cess_amt'];

            $total_amt = $unit_price * $item_actual_quantity;
            $pr_item_tax = $unit_price * $item_tax_rate/100;

            $unit = $this->products_model->getUnitByID($item_unit);

            if ($tax_method == '0') { //for inclisive tax amount
                $product_tax += $pr_item_tax;
                $subtotal = $total_amt;
            }else{   //for exclusive tax amount
                $product_tax += $pr_item_tax;
                $total_amt = $total_amt + $sgst_amt + $cgst_amt + $igst_amt + $cess_amt;
                $subtotal = $total_amt;
            }
            $data['igst_amt'] = $gst['igst_amt'];
            $data['cgst_amt'] = $gst['cgst_amt'];
            $data['sgst_amt'] = $gst['sgst_amt'];
            $data['cess_amt'] = $gst['cess_amt'];
            $data['subtotal'] = $subtotal;
            $gstdata = json_encode($data);
            echo  $gstdata;
    }

    public function taxAmountForInclusivePrice($selling_price, $taxRate){
        $taxAmount = 0;

        if($taxRate !=0 ){
           $taxR = 1 + ($taxRate / 100);
           $taxAmount = $selling_price - ($selling_price / $taxR);
       }else{

        }

        return $taxAmount;
    }

    public function taxAmountForExclusivePrice($selling_price, $taxRate){

        $taxAmount = 0;
        if($taxRate !=0 ) {
            $taxAmount = $selling_price * ($taxRate / 100);
        }
        return $taxAmount;
    }

    public function gst_calculate($tax_method, $item_actual_quantity, $unit_price, $gst_rate, $cess_rate, $isSameState ){

        $cgstrate = 0;
        $sgstrate = 0;
        $igstrate = 0;

        $cgst_amt = 0;
        $sgst_amt = 0;
        $igst_amt = 0;
        $cess_amt = 0;

        $taxAmount = 0;

        if ($tax_method == '0') {   //for inclusive tax
            $taxAmount = $this->taxAmountForInclusivePrice($unit_price, $gst_rate);
        }else{
            $taxAmount = $this->taxAmountForExclusivePrice($unit_price, $gst_rate);
        }

        if($gst_rate != 0){
            $igstrate = $gst_rate;
            $cgstrate = $gst_rate/2;
            $sgstrate = $gst_rate/2;
        }

        if($isSameState){
            $igst_amt = 0;
            $cgst_amt =( $taxAmount/2) * $item_actual_quantity;
            $sgst_amt =( $taxAmount/2)  * $item_actual_quantity;
        }else{
            $igst_amt = $taxAmount * $item_actual_quantity;;
            $cgst_amt = 0;
            $sgst_amt = 0;
        }

        if($cess_rate != 0){
            $cess_amt = $unit_price * ($cess_rate / 100);
        }

        $data['cgst_rate'] = $cgstrate;
        $data['sgst_rate'] = $sgstrate;
        $data['igst_rate'] = $igstrate;
        $data['cess_rate'] = $cess_rate;

        $data['igst_amt'] = $igst_amt;
        $data['cgst_amt'] = $cgst_amt;
        $data['sgst_amt'] = $sgst_amt;
        $data['cess_amt'] = $cess_amt;
        return $data;
    }

    public function view_link()
   {
        $data['link']=$this->settings_model->getlink();
        $data['template']='settings/view_link';
        $data['page']='View APK Link';
        $data['title']='View APK Link';
        $this->admin_layout($data);       

    }

    public function getorderlocation(){
    $sale_id=$this->input->post('sale_id'); 
        if($rows = $this->settings_model->getSaleDetailsById($sale_id)){
            $data1 =array('latitude' => $rows['latitude'],
                'longitude' => $rows['longitude']);
            $data = json_encode($data1);
        } else {
            $data = json_encode(NULL);
        }
        echo $data;
    }
//Added for city functions

    public function city()
    {
        if (!isset($_SESSION['usertype']) || $_SESSION['usertype']=='sales person manager')
            redirect('login');
        $data['template'] = 'settings/city';
        $data['page'] = 'City/Area List';
        $data['title'] = 'City/Area List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['cities'] = $this->settings_model->getAllCities();
        $this->admin_layout($data);
    }

    public function add_city()
    {
       $this->form_validation->set_rules('city', "City", 'trim|required');
        if ($this->form_validation->run() == true) {
            $data = array('city' => $this->input->post('city'),'company_id'=>$_SESSION['company_id']);
        }
        if ( $this->form_validation->run() == true && $cid = $this->settings_model->addCity($data)) 
        {
            redirect("settings/city");

        }else {
            $this->data['error'] = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $data['template'] = 'settings/city';
        $data['page'] = 'City/Area List';
        $data['title'] = 'City/Area List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['cities'] = $this->settings_model->getAllCities();
        $this->admin_layout($data);
        }
    }

     public function getCityById($id)
     {
        if($city=$this->settings_model->getCityById($id))
        {
           echo $city;
        }
    }

    public function edit_city()
    {
        $this->form_validation->set_rules('city', "City", 'trim|required');
        if ($this->form_validation->run() == true) 
        {
            $id=$this->input->post('id');
            $data = array('city' => $this->input->post('city'));
        }
        if ( $this->form_validation->run() == true && $cid = $this->settings_model->editCity($data,$id)) {
            redirect("settings/city");
        }else {
            redirect("settings/city");
        }
    }

    public function delete_city($id)
    {
        if($this->settings_model->deleteCity($id))
        {
            redirect('settings/city');
        }else{
            redirect('settings/city');
        }
    }

    function city_actions()
    {
        $this->form_validation->set_rules('form_action', "form_action", 'required');
        if ($this->form_validation->run() == true) 
        {
            if (!empty($_POST['val'])) 
            {                
                if ($this->input->post('form_action') == 'delete') 
                {
                    foreach ($_POST['val'] as $id) 
                    {
                        $this->settings_model->deleteCity($id);
                    }
                    $this->session->set_flashdata('message', "City deleted");
                    redirect($_SERVER["HTTP_REFERER"]);
                }                
            }else if($this->input->post('form_action') == 'getdata') 
            {
                $company_id=$this->input->post('company');
                $data['template'] = 'settings/city';
                $data['page'] = 'City List';
                $data['title'] = 'City List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['cities'] = $this->settings_model->getAllCitiesByCompany($company_id);
                $this->admin_layout($data);
            }
            else 
            {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } 
        else 
        {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
            }


 public function getDeliveryList()
    {
        $company_id = $_SESSION['company_id'];
        $customer = $this->input->post('customer') ? $this->input->post('customer') : NULL;
        $salesperson = $this->input->post('salesperson') ? $this->input->post('salesperson') : NULL;
        $beat = $this->input->post('beat') ? $this->input->post('beat') : NULL;
        $start_date = $this->input->post('start_date') ? date('Y-m-d 00:00:00',strtotime($this->input->post('start_date'))) : NULL;
        $end_date = $this->input->post('end_date') ? date('Y-m-d 23:59:59',strtotime($this->input->post('end_date'))) : NULL;
      
            $this->db
                ->select("sales.id", FALSE)
                ->from('sales')
                ->join('sale_items','sales.id=sale_items.sale_id')
                ->join('products','products.id=sale_items.product_id')
                 ->where('sales.company_id=',$_SESSION['company_id']);    

                ;

            if ($customer) {
            $this->db->where($this->db->dbprefix('sales') . ".customer_id", $customer);
        }
        if ($salesperson) {
            $this->sb->where($this->db->dbprefix('sales') . ".biller_id", $salesperson);
        }
        if ($beat) {
            $this->db->where($this->db->dbprefix('bit') . ".id", $beat);
        }
           
        if ($start_date && $end_date) {
            $this->db->where($this->db->dbprefix('sales') . ".date >=", $start_date);
            $this->db->where($this->db->dbprefix('sales') . ".date <=", $end_date);
          
        }
                $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row->id;
                }
            } else {
                $data = NULL;
            }
         // echo "data ".json_encode($data);die();

                 $this->utils_model->createdDeliveryPdfOutput($data);
        


    }


public function getAllSaleList()
    {
        $company_id = $_SESSION['company_id'];
        $customer = $this->input->post('customer') ? $this->input->post('customer') : NULL;
        $salesperson = $this->input->post('salesperson') ? $this->input->post('salesperson') : NULL;
        $beat = $this->input->post('beat') ? $this->input->post('beat') : NULL;
        $start_date = $this->input->post('start_date') ? date('Y-m-d 00:00:00',strtotime($this->input->post('start_date'))) : NULL;
        $end_date = $this->input->post('end_date') ? date('Y-m-d 23:59:59',strtotime($this->input->post('end_date'))) : NULL;
      
            $this->db
                ->select("sales.id", FALSE)
                ->from('sales')
                ->join('sale_items','sales.id=sale_items.sale_id')
                ->join('products','products.id=sale_items.product_id')
                 ->where('sales.company_id=',$_SESSION['company_id']);    

                ;

            if ($customer) {
            $this->db->where($this->db->dbprefix('sales') . ".customer_id", $customer);
        }
        if ($salesperson) {
            $this->sb->where($this->db->dbprefix('sales') . ".biller_id", $salesperson);
        }
        if ($beat) {
            $this->db->where($this->db->dbprefix('bit') . ".id", $beat);
        }
           
        if ($start_date && $end_date) {
            $this->db->where($this->db->dbprefix('sales') . ".date >=", $start_date);
            $this->db->where($this->db->dbprefix('sales') . ".date <=", $end_date);
          
        }
                $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row->id;
                }
            } else {
                $data = NULL;
            }
         // echo "data ".json_encode($data);die();

                 $this->utils_model->createdPdfOutputAll($data);
        


    }

}