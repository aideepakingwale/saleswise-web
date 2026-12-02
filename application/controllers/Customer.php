<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Customer extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('customer_model');
        $this->load->model('settings_model');
        $this->load->model('login_model');
        $this->load->model('utils_model');
        $this->load->model('company_model');
    }


    public function index(){

        $data['template']='customer/index';
        $data['page']='Home';
        $data['title']='Home';
        $data['companies']=$this->customer_model->getAllCompanies();
       $data['customer']=$this->customer_model->getAllCustomers();
       $data['customer_group']=$this->customer_model->getAllGroups();
        $data['states']=$this->customer_model->getAllState();
        $this->admin_layout($data);
    }
    
    public function add(){
        $this->form_validation->set_rules('name', 'Name','trim|required');
        $this->form_validation->set_rules('business', 'Business','trim|required');
        $this->form_validation->set_rules('gst_no', 'GST_NO','trim|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');
        $this->form_validation->set_rules('fssai_no', 'FSSAI_NO','trim|min_length[14]|max_length[14]');
        $this->form_validation->set_rules('email', 'Email', 'valid_email');
        $this->form_validation->set_rules('mobile','Mobile', 'required');
        $this->form_validation->set_rules('address','Address' ,'trim|required');
        $group_name=$this->settings_model->getCustomerGroupByID($this->input->post('group_name'));
        if ($this->form_validation->run() == true) {
            $data = array(
                'customer_group_id' => $this->input->post('group_name'),
                'customer_group_name' => $group_name ? $group_name->name : '',
                'name' => $this->input->post('name'),
                'vat_no' => $this->input->post('gst_no'),
                'fssai_no' => $this->input->post('fssai_no'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('mobile'),
                'address' => $this->input->post('address'),
                'postal_code' => $this->input->post('pin'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'company_id'=>$_SESSION['company_id'],
                'latitude'=>$this->input->post('latitude'),
                'longitude'=>$this->input->post('longitude'),
                'business_name' => $this->input->post('business'),
                'bit_id' => $this->input->post('area'),
                'last_updated_date'=>date('Y-m-d H:i:s'),
                'updated_by'=>$_SESSION['user_id'],
            );
        }
        if($this->form_validation->run() == true && $rows=$this->customer_model->add_customer($data)){
            $_SESSION['success']="Customer details added successfully.";
            redirect('customer');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='customer/add';
        $data['page']='Home';
        $data['title']='Home';
        $data['customer']=$this->customer_model->getAllCustomers();
        $data['customer_group']=$this->customer_model->getAllGroups();
        $data['states']=$this->customer_model->getAllState();
        $data['area']=$this->customer_model->getAllAreas();
        $this->admin_layout($data);
        }
    }

    public function edit($id=NULL){
        if (!isset($_SESSION['usertype']))
            redirect('login');
       $this->form_validation->set_rules('name', 'Name','trim|required');
        $this->form_validation->set_rules('business', 'Business','trim|required');
        $this->form_validation->set_rules('gst_no', 'GST_NO','trim|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');
        $this->form_validation->set_rules('fssai_no', 'FSSAI_NO','trim|min_length[14]|max_length[14]');
        $this->form_validation->set_rules('email', 'Email', 'valid_email');
        $this->form_validation->set_rules('mobile','Mobile', 'required');
        $this->form_validation->set_rules('address','Address' ,'trim|required');
        $group_name=$this->settings_model->getCustomerGroupByID($this->input->post('group_name'));
        $id=$this->input->post('id')?$this->input->post('id'):$id;
        if ($this->form_validation->run() == true) {
            $data = array(
                'customer_group_id' => $this->input->post('group_name'),
                'customer_group_name' => $group_name->name,
                'name' => $this->input->post('name'),
                'vat_no' => $this->input->post('gst_no'),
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

    public function delete($id){
        if($_SESSION['usertype']=='customer admin'){
           $data=$this->customer_model->getCustomerDetailsById($id);
           if($data['company_id']==$_SESSION['company_id'])
           { 
                if($rows=$this->customer_model->delete($id)){
                redirect('customer');
                }else{
                redirect('customer');
                }
            }else{
            $_SESSION['error']="You dont have permission";
            redirect('sales');
            }
        }else
        {
            if($rows=$this->customer_model->delete($id)){
                redirect('customer');
                }else{
                redirect('customer');
                }
        }
    }

    public function getcustomerById($id){
        if($rows=$this->customer_model->getcustomerById($id)){

            echo $rows;
        }
    }

    function import_customer()
    {

        $this->load->helper('security');
        $this->form_validation->set_rules('userfile', lang("upload_file"), 'xss_clean');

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
                    redirect("customer/index");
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
                //echo '<pre>';print_r($arrResult);die;
                $this->db->where('company_id', $_SESSION['company_id']);
                $count=$this->db->count_all_results('customers');
                /*$this->db->select('no_of_customer')
                ->from('plan')
                ->join('company','company.plan=plan.id')
                ->where('company.id',$_SESSION['company_id']);
                $row=$this->db->get();
                if($row->num_rows()>0){*/
                $company =$this->company_model->getCompanyDetailById($_SESSION['company_id']);
                if (($company['no_of_customer'] >= ($count+(sizeof($arrResult)-1))) || ($company['no_of_customer'] == 0))
                {

                $titles = array_shift($arrResult);
                $keys = array('business_name','name','gst_no','email', 'phone','address','area','city','pin','state','latitude','longitude','distributer_email');
                if(sizeof($titles)===sizeof($keys))
                {
                $final = array();
                foreach ($arrResult as $key => $value) {
                    $final[] = array_combine($keys, $value);
                }

                foreach ($final as $csv_ct) {
                    /*if (!$this->customer_model->getCustomerByName(trim($csv_ct['name']), trim($csv_ct['phone']))) {*/
                        //$customer_group = $this->customer_model->getCustomerGroupByCode(trim($csv_ct['customer_group']));
                        $bit_id = $this->customer_model->getBitIdByCode(trim($csv_ct['area']),trim($csv_ct['city']),trim($csv_ct['distributer_email']));
                        $state_id = $this->customer_model->getStateIdByCode(trim($csv_ct['state']));
                            $data[] = array(
                                'business_name' => trim($csv_ct['business_name']),
                                'name' => trim($csv_ct['name']),
                                'vat_no' => trim($csv_ct['gst_no']),
                                'email' => trim($csv_ct['email']),
                                'phone' => trim($csv_ct['phone']),
                                'address' => trim($csv_ct['address']),
                                'bit_id' => $bit_id,
                                'city' => trim($csv_ct['city']),
                                'state' => $state_id,
                                'postal_code' =>trim($csv_ct['pin']),
                                'latitude' => trim($csv_ct['latitude']),
                                'longitude'=>trim($csv_ct['longitude']),
                                'company_id'=>$_SESSION['company_id'],
                                'last_updated_date'=>date('Y-m-d H:i:s'),
                                'updated_by'=>$_SESSION['user_id'],
                            );
                         }
                    }else
                    {
                        $_SESSION['error']='Please import valide csv';
                        unlink('files/' . $csv);
                        redirect('customer/index');
                    }
                }else
                {
                    $_SESSION['error']='You can not add more customers. To add more more customers please contact with owner';
                    unlink('files/' . $csv);
                    redirect('customer/index');
                }
            /*}else
                {
                    $_SESSION['error']='Add plan first';
                            redirect('customer/index');
                }*/
            }

            
        }

        if ($this->form_validation->run() == true && !empty($data) && $return_data = $this->customer_model->addCustomers($data)) {
            unlink('files/' . $csv);
            if(($return_data['not_inserted']+$return_data['inserted'])!=$return_data['not_inserted'] && $return_data['not_inserted']>0)
            {
                $_SESSION['success'] = "Out of ".($return_data['inserted']+$return_data['not_inserted'])."customers ".$return_data['inserted']." customers added.And ".$return_data['not_inserted']." customers have not been added because they already exist";
            }else
            {
                $_SESSION['success'] = "Customers added successfully";
            }
            redirect('customer/index');
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['userfile'] = array('name' => 'userfile',
                'id' => 'userfile',
                'type' => 'text',
                'value' => $this->form_validation->set_value('userfile')
            );
            $_SESSION['success'] = "Customers added successfully";
            redirect('customer/index');

        }
    }

    function customer_actions()
    {

        $this->form_validation->set_rules('form_action', "form action", 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->customer_model->delete($id);
                    }
                    $this->session->set_flashdata('message', "Customer deleted");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                    $this->load->library('excel');
                    $this->excel->setActiveSheetIndex(0);
                    $this->excel->getActiveSheet()->setTitle('Customer');
                    $this->excel->getActiveSheet()->SetCellValue('A1','Name');
                    $this->excel->getActiveSheet()->SetCellValue('B1', 'Email');
                    $this->excel->getActiveSheet()->SetCellValue('C1', 'Mobile');
                    $this->excel->getActiveSheet()->SetCellValue('D1', 'Customer Group');
                    $this->excel->getActiveSheet()->SetCellValue('E1', 'GSTIN No');
                    $this->excel->getActiveSheet()->SetCellValue('F1', 'Address');
                    $this->excel->getActiveSheet()->SetCellValue('G1', 'City');
                    $this->excel->getActiveSheet()->SetCellValue('H1', 'State');


                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $customer = $this->customer_model->getCustomersDetailsByID($id);
                        $state = $this->login_model->getStateByID($customer->state);
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $customer->name);
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $customer->email);
                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $customer->phone);
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $customer->customer_group_name);
                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $customer->vat_no);
                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, $customer->address);
                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, $customer->city);
                        $this->excel->getActiveSheet()->SetCellValue('H' . $row, $state);
                        $row++;
                    }

                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
                    $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
                    $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
                    $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
                    $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $filename = 'Customers_' . date('Y_m_d_H_i_s');
                    $this->load->helper('excel');
                    return create_excel($this->excel, $filename);
                }
            }elseif($this->input->post('form_action') == 'getdata') {
                $company_id=$this->input->post('company');
                $data['template']='customer/index';
                $data['page']='Home';
                $data['title']='Home';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['customer_group']=$this->customer_model->getAllGroups();
                $data['states']=$this->customer_model->getAllState();
                $data['customer'] = $this->customer_model->getAllCustomersByCompany($company_id);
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

}