<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
class Target extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('customer_model');
        $this->load->model('sales_model');
        $this->load->model('target_model');
        $this->load->model('settings_model');
        if (!isset($_SESSION['usertype']) || $_SESSION['usertype']!='customer admin')
            redirect('login');
    }


    public function viewtarget()
    {
        $data['template']='target/index';
        $data['page']='Home';
        $data['title']='Home';
        $data['salesman']=$this->sales_model->getAllSalesPerson();
        $data['cities']=$this->settings_model->getAllCities();
        $this->admin_layout($data);
    }
    
    public function setTarget(){
        $this->form_validation->set_rules('salesman', 'Salesman','trim|required');
        $this->form_validation->set_rules('month_year', 'Month & Year','trim|required');
        $this->form_validation->set_rules('kg_target', 'Target In Kg','trim|required');
        $this->form_validation->set_rules('target_amount', 'Target Amount','trim|required');
        $this->form_validation->set_rules('city', 'City','trim|required');
        if ($this->form_validation->run() == true) {
            $data=array(
                'salesman_id'=>$this->input->post('salesman'),
                'month_year'=>$this->input->post('month_year'),
                'set_target_kg'=>$this->input->post('kg_target'),
                'set_target_amount'=>$this->input->post('target_amount'),
                'company_id'=>$_SESSION['company_id'],
                'city_id'=>$this->input->post('city'),
            );           
        }

        if($this->form_validation->run() == true && $rows=$this->target_model->add_target($data)){
            $_SESSION['success']="Target details added successfully.";
            redirect('target/setTarget');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='target/settarget';
        $data['page']='settarget';
        $data['title']='SetTarget';
        $data['salesman']=$this->sales_model->getAllSalesPerson();
        $data['cities']=$this->settings_model->getAllCities();
        $this->admin_layout($data);
        }
    }

    public function updatetarget($id=NULL)
    {
        if (!isset($_SESSION['usertype']) || ($_SESSION['usertype']!='customer admin'))
            redirect('login');
        $this->form_validation->set_rules('kg_target', 'Target in kg','trim|required');
        $this->form_validation->set_rules('target_amount', 'Target amount','trim|required');
        $id=$this->input->post('id')?$this->input->post('id'):$id;
        if ($this->form_validation->run() == true) 
        {
            $data=array(
                'set_target_kg'=>$this->input->post('kg_target'),
                'set_target_amount'=>$this->input->post('target_amount'),
                'achieved_target_kg'=>$this->input->post('achieved_target_kg') ? $this->input->post('achieved_target_kg') : '0.00',
                'achieved_target_amount'=>$this->input->post('achieved_target_amount') ? $this->input->post('achieved_target_amount') : '0.00',
            );
            
        }
        
        if($this->form_validation->run() == true && $rows=$this->target_model->update_target($data,$id)){
            $_SESSION['success']="Target details updated.";
            redirect('target/viewtarget');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $targetdata=$this->target_model->getTargetDetailsById($id);
            //$company=$this->customer_model->getCompanyById($data->company_id);
            if($_SESSION['usertype']=='customer admin')
            {
                if($targetdata->company_id==$_SESSION['company_id'])
                {
                    $data['template']='target/updatetarget';
                    $data['page']='Update Target';
                    $data['title']='Update Target';
                    $data['salesman']=$this->sales_model->getAllSalesPerson();
                    $data['cities']=$this->settings_model->getAllCities();
                    $data['target']=$this->target_model->getTargetDetailsById($id);
                    $this->admin_layout($data);
                }
                else
                {
                    $_SESSION['error']="You dont have permission";
                    $data['template']='target/index';
                    $data['page']='Home';
                    $data['title']='Home';
                    $data['salesman']=$this->sales_model->getAllSalesPerson();
                    $data['cities']=$this->settings_model->getAllCities();
                    $this->admin_layout($data);
                }
            }
            
        }
        
    }

    public function edit($id=NULL){
        if (!isset($_SESSION['usertype']))
            redirect('login');
       $this->form_validation->set_rules('name', 'Name','trim|required');
        $this->form_validation->set_rules('business', 'Business','trim|required');
        /*$this->form_validation->set_rules('gst_no', 'GST_NO','trim|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');*/
        $this->form_validation->set_rules('fssai_no', 'FSSAI_NO','trim|min_length[14]|max_length[14]');
        $this->form_validation->set_rules('email', 'Email', 'valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address' ,'trim|required');
        $group_name=$this->settings_model->getCustomerGroupByID($this->input->post('group_name'));
        $id=$this->input->post('id')?$this->input->post('id'):$id;
        if ($this->form_validation->run() == true) {
            $data = array(
                //'customer_group_id' => $this->input->post('group_name'),
                'customer_group_name' => $group_name->name,
                'name' => $this->input->post('name'),
                //'vat_no' => $this->input->post('gst_no'),
                'fssai_no' => $this->input->post('fssai_no'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('mobile'),
                'address' => $this->input->post('address'),
                'postal_code' => $this->input->post('pin'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'latitude'=>$this->input->post('latitude'),
                'longitude'=>$this->input->post('longitude'),
                'business_name' => $this->input->post('business'),
                'bit_id' => $this->input->post('area'),
                'last_updated_date'=>date('Y-m-d H:i:s'),
                'updated_by'=>$_SESSION['user_id'],
            );
            //print_r($data);die();
        }

        if($this->form_validation->run() == true && $rows=$this->customer_model->edit_customer($data,$id)){
            $_SESSION['success']="Customer details updated.";
            redirect('customer');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data=$this->customer_model->getCustomerDetailsById($id);
            $company=$this->customer_model->getCompanyById($data['company_id']);
            if($_SESSION['usertype']=='customer admin'){
           if($data['company_id']==$_SESSION['company_id'])
            {
            $data['template']='customer/edit';
            $data['page']='Edit Customer';
            $data['title']='Edit Customer';
            $data['customer']=$this->customer_model->getCustomerDetailsById($id);
            $data['customer_group']=$this->customer_model->getAllGroups();
            $data['states']=$this->customer_model->getAllState();
            $data['area']=$this->customer_model->getAllAreas(); 
            $this->admin_layout($data);
            }else
            {
            $_SESSION['error']="You dont have permission";
            $data['template']='customer/index';
            $data['page']='Home';
            $data['title']='Home';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['customer']=$this->customer_model->getAllCustomers();
            $data['customer_group']=$this->customer_model->getAllGroups();
            $data['states']=$this->customer_model->getAllState();
            $this->admin_layout($data);
            }
        }
        else
            {
            $_SESSION['error']="You cant edit customer";
            $data['template']='customer/index';
            $data['page']='Home';
            $data['title']='Home';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['customer']=$this->customer_model->getAllCustomers();
            $data['customer_group']=$this->customer_model->getAllGroups();
            $data['states']=$this->customer_model->getAllState();
            $this->admin_layout($data);
            }
        }
    }

    public function delete($id)
    {
        if($_SESSION['usertype']=='customer admin')
        {
           $data=$this->target_model->getTargetDetailsById($id);
           if($data->company_id==$_SESSION['company_id'])
           { 
                if($rows=$this->target_model->delete($id)){
                redirect('target/viewtarget');
                }else{
                redirect('target/viewtarget');
                }
            }else{
            $_SESSION['error']="You dont have permission";
            redirect('target/viewtarget');
            }
        }
    }

    public function getTargetByMonthYearAndId()
    {
        $salesman_id=$this->input->post('salesman_id');
        $month_year=$this->input->post('month_year');
        $city_id=$this->input->post('city_id');
        if ($rows = $this->target_model->getTargetByMonthYearAndId($salesman_id,$month_year,$city_id)) 
        {
            $data = json_encode($rows);
        } else {
            $data = json_encode(NULL);
        }
        echo $data;
    }

    public function getSalesmanTarget($pdf = NULL, $xls = NULL)
    {
        $salesman_id = $this->input->get('salesman') ? $this->input->get('salesman') : NULL;
        $start_month_year = $this->input->get('start_month_year') ? $this->input->get('start_month_year') :date('m-Y');
        $end_month_year = $this->input->get('end_month_year') ? $this->input->get('end_month_year') :date('m-Y');
        $city = $this->input->get('city') ? $this->input->get('city') : NULL;
        if ($pdf || $xls) 
        {
            $this->db
            ->select("saleaman_target.id,CONCAT_WS(' ',lw_users.fname,lw_users.lname) as salesman,cities.city,month_year,set_target_kg,achieved_target_kg,(set_target_kg-achieved_target_kg) as remTargetKg,set_target_amount,achieved_target_amount,(set_target_amount-achieved_target_amount) as remTargetAmt", FALSE)
                ->from('saleaman_target')
                ->join('users','users.id=saleaman_target.salesman_id')
                ->join('cities','cities.id=saleaman_target.city_id','left')
                ->where('saleaman_target.company_id',$_SESSION['company_id']);
                if($salesman_id)
                {
                    $this->db->where('salesman_id',$salesman_id);
                }
                if($start_month_year && $end_month_year)
                {
                    $this->db->where('month_year >=',$start_month_year);
                    $this->db->where('month_year <=',$end_month_year);
                }
                if($city)
                {
                    $this->db->where('city_id',$city);
                }

                $q = $this->db->get();
                if ($q->num_rows() > 0) 
                {
                    foreach (($q->result()) as $row) 
                    {
                        $data[] = $row;
                    }
                } 
                else 
                {
                    $data = NULL;
                }

                if (!empty($data)) {

                $excel = new Spreadsheet();
                $excel->setActiveSheetIndex(0);
                $excel->getActiveSheet()->setTitle('Target Report');
                $excel->getActiveSheet()->SetCellValue('A1', 'Salesman');
                $excel->getActiveSheet()->SetCellValue('B1', 'City');
                $excel->getActiveSheet()->SetCellValue('C1', 'Month Year');
                $excel->getActiveSheet()->SetCellValue('D1', 'Target(Kg)');
                $excel->getActiveSheet()->SetCellValue('E1', 'Achieved Target(Kg)');
                $excel->getActiveSheet()->SetCellValue('F1', 'Remaining Target(Kg)');
                $excel->getActiveSheet()->SetCellValue('G1', 'Target(Amt)');
                $excel->getActiveSheet()->SetCellValue('H1', 'Achieved Target(Amt)');
                $excel->getActiveSheet()->SetCellValue('I1', 'Remaining Target(Amt)');

                $row = 2;
                $tarKg = 0; $achTarKg = 0; $remTarKg = 0; $tarAmt = 0; $achTarAmt =0; $remTarAmt =0;
                foreach ($data as $data_row) {
                    $excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->salesman);
                    $excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->city);
                    $excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->month_year);
                    $excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->set_target_kg);
                    $excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->achieved_target_kg);
                    $excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->remTargetKg);
                    $excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->set_target_amount);
                    $excel->getActiveSheet()->SetCellValue('H' . $row, $data_row->achieved_target_amount);
                    $excel->getActiveSheet()->SetCellValue('I' . $row, $data_row->remTargetAmt);
                    $tarKg += $data_row->set_target_kg;
                    $achTarKg += $data_row->achieved_target_kg;
                    $remTarKg += $data_row->remTargetKg;
                    $tarAmt += $data_row->set_target_amount;
                    $achTarAmt += $data_row->achieved_target_amount;
                    $remTarAmt += $data_row->remTargetAmt;
                    $row++;
                }
               
                $excel->getActiveSheet()->SetCellValue('D' . $row, number_format((float)$tarKg, 2, '.', ''));
                $excel->getActiveSheet()->SetCellValue('E' . $row, number_format((float)$achTarKg, 2, '.', ''));
                $excel->getActiveSheet()->SetCellValue('F' . $row, number_format((float)$remTarKg, 2, '.', ''));
                $excel->getActiveSheet()->SetCellValue('G' . $row, number_format((float)$tarAmt, 2, '.', ''));
                $excel->getActiveSheet()->SetCellValue('H' . $row, number_format((float)$achTarAmt, 2, '.', ''));
                $excel->getActiveSheet()->SetCellValue('I' . $row, number_format((float)$remTarAmt, 2, '.', ''));

                $excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                $excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
                
                $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $filename = 'target_report_'.$start_month_year.'_to_'.$end_month_year;
                 $writer = new Xlsx($excel);
              
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

            }
            $this->session->set_flashdata('error', 'Nothing found');
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else 
        {
            $this->load->library('datatables');
            $this->datatables
                ->select("saleaman_target.id,CONCAT_WS(' ',lw_users.fname,lw_users.lname) as salesman,cities.city,month_year,set_target_kg,achieved_target_kg,(set_target_kg-achieved_target_kg),set_target_amount,achieved_target_amount,(set_target_amount-achieved_target_amount)", FALSE)
                ->from('saleaman_target')
                ->join('users','users.id=saleaman_target.salesman_id')
                ->join('cities','cities.id=saleaman_target.city_id','left')
                ->where('saleaman_target.company_id',$_SESSION['company_id'])
                ->add_column("Actions", "<div class='text-center'><a class='btn btn-xs btn-primary' href='".base_url()."target/updatetarget/$1' title='Edit'><i class='fa fa-edit'></i></a>
                    &nbsp;<a class='btn btn-danger' href='".base_url()."target/delete/$1' title='Delete' onclick='return confirm(\"Are you sure  to Delete?\")' style='padding:1px 6px;'><i class='fa fa-close' ></i></a></div>", "saleaman_target.id");
                if($salesman_id)
                {
                    $this->datatables->where('salesman_id',$salesman_id);
                }
                if($start_month_year && $end_month_year)
                {
                    $this->datatables->where('month_year >=',$start_month_year);
                    $this->datatables->where('month_year <=',$end_month_year);
                }
                if($city)
                {
                    $this->datatables->where('city_id',$city);
                }
            $this->datatables->unset_column('saleaman_target.id');
            echo $this->datatables->generate();
        }
        
    }

}