<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
class Delivery_person extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('delivery_person_model');
        $this->load->model('login_model');
        $this->load->model('customer_model');
        $this->load->model('utils_model');
        $this->load->model('reports_model');
        $this->load->model('company_model');
    }
    public function listDeliveryPerson(){
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data['template']='delivery_person/index';
        $data['page']='Delivery Person List';
        $data['title']='Delivery Person List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['person']=$this->delivery_person_model->getAllDeliveryPerson();
        $this->admin_layout($data);
    }
    public function add(){
        $this->form_validation->set_rules('fname','First Name' ,'trim|required');
        $this->form_validation->set_rules('lname','Last Name' ,'trim|required');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address', 'trim|required');
        $this->form_validation->set_rules('aadhar_no','Aadhar No', 'trim|numeric|min_length[12]|max_length[12]');
        $this->form_validation->set_rules('pan_no','Pan No' ,'trim|regex_match[/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/]');
        $this->form_validation->set_rules('email', 'Email', 'is_unique[lw_users.email]');
        
        if ($this->form_validation->run() == true) {
            $data = array(
                'fname' => $this->input->post('fname'),
                'lname' => $this->input->post('lname'),
                //'dob' => date('Y-m-d',strtotime($this->input->post('dob'))),
                'email' => $this->input->post('email'),
                'mobile' => $this->input->post('mobile'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'aadhar_no' => $this->input->post('aadhar_no'),
                'pan_no' => $this->input->post('pan_no'),
                'usertype'=>'delivery person',
                'password' =>md5(123456),
                'status'=>'active',
                'company_id'=>$_SESSION['company_id'],
            );
        }
      //  print_r($data);die();
        if($this->form_validation->run() == true && $rows=$this->delivery_person_model->add($data)){
            $_SESSION['success'] = 'Delivery person added Successfully';
            redirect('delivery_person/listDeliveryPerson');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='delivery_person/add';
        $data['page']='Add Delivery Person';
        $data['title']='Add Delivery Person';
        $data['states']=$this->login_model->getAllStates(); 
        $this->admin_layout($data);
        }
    }

    public function edit($id=NULL){
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $this->form_validation->set_rules('fname','First Name' ,'trim|required');
        $this->form_validation->set_rules('lname','Last Name' ,'trim|required');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address', 'trim|required');
        $this->form_validation->set_rules('aadhar_no','Aadhar No', 'trim|numeric|min_length[12]|max_length[12]');
        $this->form_validation->set_rules('pan_no','Pan No' ,'trim|regex_match[/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/]');
        $id=$this->input->post('id')?$this->input->post('id'):$id;
        if ($this->form_validation->run() == true) {
            $data = array(
                'fname' => $this->input->post('fname'),
                'lname' => $this->input->post('lname'),
                //'dob' => date('Y-m-d',strtotime($this->input->post('dob'))),
                'mobile' => $this->input->post('mobile'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'aadhar_no' => $this->input->post('aadhar_no'),
                'pan_no' => $this->input->post('pan_no'),
                'status'=>'active',
                'usertype'=>'delivery person',
            );
        }
        if($this->form_validation->run() == true && $rows=$this->delivery_person_model->edit($data,$id)){
            $_SESSION['success'] = "Delivery person details updated";
            redirect('delivery_person/listDeliveryPerson');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data1=$this->delivery_person_model->getDeliveryPersonById($id);
            $company=$this->customer_model->getCompanyById($data1->company_id);
            if($_SESSION['usertype']=='customer admin'){
            if($data1->company_id==$_SESSION['company_id'])
            {
            $data['template']='delivery_person/edit';
            $data['page']='Edit Delivery Person';
            $data['title']='Edit Delivery Person';
            $data['person']=$this->delivery_person_model->getDeliveryPersonById($id);
            $data['states']=$this->login_model->getAllStates();
            $this->admin_layout($data);
            }else
            {
            $_SESSION['error']="You dont have permission";
            $data['template']='delivery_person/index';
            $data['page']='Delivery Person List';
            $data['title']='Delivery Person List';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['person']=$this->delivery_person_model->getAllDeliveryPerson();
            $this->admin_layout($data);
            }
        }else
            {
            $_SESSION['error']="You cant edit";
            $data['template']='delivery_person/index';
            $data['page']='Delivery Person List';
            $data['title']='Delivery Person List';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['person']=$this->delivery_person_model->getAllDeliveryPerson();
            $this->admin_layout($data);
            }
        }
    }

    public function delete($id){
        if($_SESSION['usertype']=='customer admin'){
        $data1=$this->delivery_person_model->getDeliveryPersonById($id);
        if($data1->company_id==$_SESSION['company_id'])
        {
            if($rows=$this->delivery_person_model->delete($id)){
                redirect('delivery_person/listDeliveryPerson');
            }else{
            redirect('delivery_person/listDeliveryPerson');
            }
        }else
        {
            $_SESSION['error']="You dont have permission";
            redirect('delivery_person/listDeliveryPerson');
        }
    }else
    {
        if($rows=$this->delivery_person_model->delete($id)){
                redirect('delivery_person/listDeliveryPerson');
            }else{
            redirect('delivery_person/listDeliveryPerson');
            }
    }
    }

    function delivery_person_actions()
    {

        $this->form_validation->set_rules('form_action', lang("form_action"), 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->delivery_person_model->delete($id);
                    }
                    $this->session->set_flashdata('message', "Delivery person deleted");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                     $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Delivery Person List');
                    $excel->getActiveSheet()->SetCellValue('A1','Name');
                    $excel->getActiveSheet()->SetCellValue('B1', 'Email');
                    $excel->getActiveSheet()->SetCellValue('C1', 'Mobile');
                    $excel->getActiveSheet()->SetCellValue('D1', 'Address');
                    $excel->getActiveSheet()->SetCellValue('E1', 'City');
                    $excel->getActiveSheet()->SetCellValue('F1', 'State');
                    $excel->getActiveSheet()->SetCellValue('G1', 'Aadhar No');
                    $excel->getActiveSheet()->SetCellValue('H1', 'Pan No');


                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $person = $this->delivery_person_model->getDeliveryPersonByID($id);
                        $state = $this->login_model->getStateById($person->state);
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $person->fname.' '. $person->lname);
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $person->email);

                        $excel->getActiveSheet()->SetCellValue('C' . $row, $person->mobile);
                        $excel->getActiveSheet()->SetCellValue('D' . $row, $person->address);
                        $excel->getActiveSheet()->SetCellValue('E' . $row, $person->city);
                        $excel->getActiveSheet()->SetCellValue('F' . $row, $state);
                        //$excel->getActiveSheet()->SetCellValue('G' . $row, $person->aadhar_no);
                        $excel->getActiveSheet()->setCellValueExplicit('G' . $row,$person->aadhar_no,
                         \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                      );
                        $excel->getActiveSheet()->SetCellValue('H' . $row, $person->pan_no);
                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
                    $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                    $excel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
                    $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                    $excel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
                    $excel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
                    $excel->getActiveSheet()->getColumnDimension('H')->setWidth(25);

                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'Delivery_Person_' . date('Y_m_d_H_i_s');
                     $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }
            elseif($this->input->post('form_action') == 'getdata') {
                $company_id=$this->input->post('company');
                $data['template']='delivery_person/index';
                $data['page']='Delivery Person List';
                $data['title']='Delivery Person List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['person'] = $this->delivery_person_model->getAllDeliveryPersonByCompany($company_id);
                $this->admin_layout($data);
            }else {
                $this->session->set_flashdata('error', "no_record_selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    } 

    public function assignedInvoices(){
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $data['template']='delivery_person/assigne_invoices';
        $data['page']='Assigned Invoices List';
        $data['title']='Assigned Invoices List';
        $data['invoices_data']=$this->delivery_person_model->getAllAssignedinvoicesData();
        $this->admin_layout($data);
    }

    public function addInvoicesTO()
    {
        $data['template']='delivery_person/addInvoices';
        $data['page']='Add Invoices';
        $data['title']='Add Invoices';
        $data['customers'] = $this->reports_model->getCustomers();
        $data['deliveryPerson']=$this->delivery_person_model->getAllDeliveryPerson();
        $this->admin_layout($data);           
    }

    public function addInvoicesToDeliveryPerson()
    {
        $this->form_validation->set_rules('delivery_person', 'Delivery person name','required');      
        if($this->form_validation->run() == true && $this->delivery_person_model->addInvoices()){
            $_SESSION['success']="Invoices added successfully.";
            redirect('delivery_person/assignedInvoices');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='delivery_person/addInvoices';
        $data['page']='Add Invoices';
        $data['title']='Add Invoices';
        $data['invoices']=$this->delivery_person_model->getInvoices();
        $data['deliveryPerson']=$this->delivery_person_model->getAllDeliveryPerson();
        $this->admin_layout($data);           
        }
    }
   
    function getInvoiceDataByDateAndDeliveryPerson()
    {
        $delivery_person_id=$this->input->post('delivery_person_id');
        $date=date('Y-m-d',strtotime($this->input->post('date')));
        if ($rows = $this->delivery_person_model->getInvoiceDataByDateAndDeliveryPerson($delivery_person_id,$date)) {
            $data = json_encode($rows);
        } else {
            $data = json_encode('false');

        }
        echo $data;
    }

    public function delete_assigned_invoice($id){
        if($_SESSION['usertype']=='customer admin'){
           $data=$this->delivery_person_model->getAssignedInvoiceDetailsById($id);
           if($data['company_id']==$_SESSION['company_id'])
           { 
                if($rows=$this->delivery_person_model->delete_assigned_invoice($id)){
                redirect('delivery_person/assignedInvoices');
                }else{
                redirect('delivery_person/assignedInvoices');
                }
            }else{
            $_SESSION['error']="You dont have permission";
            redirect('delivery_person/assignedInvoices');
            }
        }else
        {
            if($rows=$this->delivery_person_model->delete_assigned_invoice($id)){
                redirect('delivery_person/assignedInvoices');
                }else{
                redirect('delivery_person/assignedInvoices');
                }
        }
    }

    function gatSalesData()
    {       
        $customer = $this->input->get('customer') ? $this->input->get('customer') : NULL;
        $start_date = $this->input->get('start_date') ? date('Y-m-d 00:00',strtotime($this->input->get('start_date'))): NULL;
        $end_date = $this->input->get('end_date') ? date('Y-m-d 23:59',strtotime($this->input->get('end_date'))) : NULL;
            $this->load->library('datatables');
            $this->datatables
                ->select("{$this->db->dbprefix('sales')}.id,DATE_FORMAT({$this->db->dbprefix('sales')}.date, '%Y-%m-%d %T') as date,invoice_number,customer,grand_total ")
                ->from('sales')
                ->where('id NOT IN(SELECT invoice_id FROM lw_assigned_invoices_info)')
                ->where(array('sales.company_id'=>$_SESSION['company_id'],'sales.status'=>'0'));

            if ($customer) {
                $this->datatables->where('lw_sales.customer_id', $customer);
            }
            if ($start_date) {
                $this->db->where($this->db->dbprefix('sales').'.date BETWEEN "' . $start_date . '" and "' . $end_date . '"');
            }
            echo $this->datatables->generate();

        

    }

    function add_invoices_actions()
    {
       
        $this->form_validation->set_rules('form_action', "Form action", 'required');
        $this->form_validation->set_rules('delivery_person', "Delivery person", 'required');
        if ($this->form_validation->run() == true) {
            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'getdata') {
                $delivery_person_id=$this->input->post('delivery_person');
                $i = sizeof($_POST['val']);
                 for ($r = 0; $r < $i; $r++) {
                    $invoice_id = $_POST['val'][$r];
                    $delivery_person_id = $_POST['delivery_person'];
                    $date=date('Y-m-d H:i:s');
                    $data1 = array(
                'date'=> $date,
                'delivery_person_id' => $delivery_person_id,
                'invoice_id' => $invoice_id,
            );
            $this->db->insert('assigned_invoices_info',$data1);
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$assigned_invoices,Utils_model::$add);
                 }
                    $_SESSION['success']='Invoice assigned to delivery person successfully';
                    redirect('delivery_person/assignedInvoices');
                }

                
          }else {
                $this->session->set_flashdata('error', "No record selected");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        }else {
            $_SESSION['error']='The Delivery person field is required.';
            redirect('delivery_person/addInvoicesTO');
        }
    } 
}