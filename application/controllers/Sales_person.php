<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
class Sales_person extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('sales_model');
        $this->load->model('login_model');
        $this->load->model('settings_model');
        $this->load->model('products_model');
        $this->load->model('customer_model');
        $this->load->model('utils_model');
        $this->load->model('company_model');
    }


    public function index(){

        $data['template']='sales/index';
        $data['page']='Sales Person List';
        $data['title']='Sales Person List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['sales']=$this->sales_model->getAllUsers();
        $this->admin_layout($data);
    }

    public function import(){

        $data['template']='sales/import_csv';
        $data['page']='Import List';
        $data['title']='Import List';
        $this->admin_layout($data);
    }
    public function add(){
        $this->form_validation->set_rules('fname','First Name' ,'trim|required');
        $this->form_validation->set_rules('lname','Last Name' ,'trim|required');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address', 'trim|required');
        $this->form_validation->set_rules('aadhar_no','Aadhar No', 'trim|numeric|min_length[12]');
        $this->form_validation->set_rules('pan_no','Pan No' ,'trim|regex_match[/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/]');
        $this->form_validation->set_rules('email', 'Email', 'required|is_unique[lw_users.email]');
        
        if ($this->form_validation->run() == true) {
            $str=$this->input->post('area') ? implode(",",$this->input->post('area')) : NULL;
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
                'password' =>md5($this->input->post('password')),
                'usertype' =>$this->input->post('usertype'),
                'status'=>'active',
                'as_delivery_person'=> $this->input->post('as_delivery_person') ? $this->input->post('as_delivery_person') : '0',
                'company_id'=>$_SESSION['company_id'],
            );
            $mail=array(
                'company_id'=>$_SESSION['company_id'],
                'email' => $this->input->post('email'),
                'password'=>$this->input->post('password'),
            );
        }
      //  print_r($data);die();
        if($this->form_validation->run() == true && $rows=$this->sales_model->add($data,$str) && $rows=$this->sales_model->send_email($mail)){
            $_SESSION['success'] = 'User added Successfully';
            redirect('sales');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='sales/add';
        $data['page']='Add Sales Person';
        $data['title']='Add Sales Person';
        $data['states']=$this->login_model->getAllStates();
        $data['area'] = $this->settings_model->getAllAreas(); 
        $this->admin_layout($data);
        }
    }

    public function edit($id=NULL){
        if (!isset($_SESSION['usertype']))
            redirect('login');
        //echo $this->input->post('email');
       $this->form_validation->set_rules('fname','First Name' ,'trim|required');
        $this->form_validation->set_rules('lname','Last Name' ,'trim|required');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address', 'trim|required');
        $this->form_validation->set_rules('aadhar_no','Aadhar No', 'trim|numeric|min_length[12]');
        $this->form_validation->set_rules('pan_no','Pan No' ,'trim|regex_match[/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/]');
        if($this->input->post('change_password'))
        {
            $this->form_validation->set_rules('password','Password', 'trim|required');
            $this->form_validation->set_rules('cfmpassword','Confirm Password', 'trim|required');
        }
        $id=$this->input->post('id')?$this->input->post('id'):$id;
        $as_delivery_person = $this->input->post('usertype')=='customer admin' ? '0' : $this->input->post('as_delivery_person');
        if ($this->form_validation->run() == true) {
            $str=$this->input->post('usertype')=='sales person' ? implode(",",$this->input->post('area')) :'';
            $data = array(
                'fname' => $this->input->post('fname'),
                'lname' => $this->input->post('lname'),
                //'dob' => date('Y-m-d',strtotime($this->input->post('dob'))),
                /*'email' => $this->input->post('email'),*/
                'mobile' => $this->input->post('mobile'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'aadhar_no' => $this->input->post('aadhar_no'),
                'pan_no' => $this->input->post('pan_no'),
                'usertype' =>$this->input->post('usertype'),
                'as_delivery_person'=> $as_delivery_person=='1' ? '1' : '0',
                'status'=>'active',
            );
            if($this->input->post('change_password'))
            {
                $data['password'] = md5($this->input->post('password'));
            }
        }
    
        if($this->form_validation->run() == true && $rows=$this->sales_model->edit($data,$id,$str)){
            $_SESSION['success'] = "User details updated";
            redirect('sales');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data1=$this->sales_model->getSalesPersonById($id);
            $company=$this->customer_model->getCompanyById($data1->company_id);
            if($_SESSION['usertype']=='customer admin'){
            if($data1->company_id==$_SESSION['company_id'])
            {
            $data['template']='sales/edit';
            $data['page']='Edit Sales Person';
            $data['title']='Edit Sales Person';
            $data['sales']=$this->sales_model->getSalesPersonById($id);
            $data['bits']=$this->sales_model->getBitById($id);
            $data['states']=$this->login_model->getAllStates();
            $data['area'] = $this->settings_model->getAllAreas();
            $this->admin_layout($data);
            }else
            {
            $_SESSION['error']="You dont have permission";
            $data['template']='sales/index';
            $data['page']='Sales Person List';
            $data['title']='Sales Person List';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['sales']=$this->sales_model->getAllSalesPerson();
            $this->admin_layout($data);
            }
        }else
            {
            $_SESSION['error']="You cant edit";
            $data['template']='sales/index';
            $data['page']='Sales Person List';
            $data['title']='Sales Person List';
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['sales']=$this->sales_model->getAllSalesPerson();
            $this->admin_layout($data);
            }
        }
    }

    public function delete($id){
        if($_SESSION['usertype']=='customer admin'){
        $data1=$this->sales_model->getSalesPersonById($id);
        if($data1->company_id==$_SESSION['company_id'])
        {
            if($rows=$this->sales_model->delete($id)){
                redirect('sales');
            }else{
            redirect('sales');
            }
        }else
        {
            $_SESSION['error']="You dont have permission";
            redirect('sales');
        }
    }else
    {
        if($rows=$this->sales_model->delete($id)){
                redirect('sales');
            }else{
            redirect('sales');
            }
    }
    }

    function import_csv()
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
                $titles = array_shift($arrResult);
                $keys = array('fname','lname','mobile', 'email','address','city','state','aadhar_no','pan_no');
                $final = array();
                foreach ($arrResult as $key => $value) {
                    $final[] = array_combine($keys, $value);
                }

                foreach ($final as $csv_ct) {

                    if (!$this->sales_model->getSalesPersonByName(trim($csv_ct['aadhar_no']),trim($csv_ct['pan_no']), trim($csv_ct['mobile']))) {
                        $data[] = array(
                            'fname' => trim($csv_ct['fname']),
                            'lname' => trim($csv_ct['lname']),
                            'mobile' => trim($csv_ct['mobile']),
                            'email' => trim($csv_ct['email']),
                            'address' => trim($csv_ct['address']),
                            'city' => trim($csv_ct['city']),
                            'state' => trim($csv_ct['state']),
                            'aadhar_no' =>trim($csv_ct['aadhar_no']),
                            'pan_no' =>trim($csv_ct['pan_no']),
                            'usertype'=>'sales person',
                            'username'=>trim($csv_ct['fname']).'@123',
                            'password'=>md5(123456),
                            'company_id'=>$_SESSION['company_id'],

                        );


                    }else{
                        $_SESSION['error']='Sales Peson Name already exist.';
                        redirect('sales');
                    }

                }
            }


        }

        if ($this->form_validation->run() == true && !empty($data) && $this->sales_model->addSalesPerson($data)) {
            $this->session->set_flashdata('message', "Sales_Person_added");
            redirect('sales');
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['userfile'] = array('name' => 'userfile',
                'id' => 'userfile',
                'type' => 'text',
                'value' => $this->form_validation->set_value('userfile')
            );
            
        }
    }

    function sales_person_actions()
    {

        $this->form_validation->set_rules('form_action', lang("form_action"), 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->sales_model->delete($id);
                    }
                    $this->session->set_flashdata('message', "sales_person_deleted");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {

                     $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Sales Person List');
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
                        $sales = $this->sales_model->getSalesPersonByID($id);
                        $state = $this->login_model->getStateById($sales->state);
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $sales->fname.' '. $sales->lname);
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $sales->email);
                       // $excel->getActiveSheet()->SetCellValue('C' . $row, $sales->mobile);
                        $excel->getActiveSheet()->setCellValueExplicit( 'C' . $row, $sales->mobile,\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        $excel->getActiveSheet()->SetCellValue('D' . $row, $sales->address);
                        $excel->getActiveSheet()->SetCellValue('E' . $row, $sales->city);
                        $excel->getActiveSheet()->SetCellValue('F' . $row, $state);
                        $excel->getActiveSheet()->setCellValueExplicit( 'G' . $row, $sales->aadhar_no,\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        //$excel->getActiveSheet()->SetCellValue('G' . $row, $sales->aadhar_no);
                        $excel->getActiveSheet()->SetCellValue('H' . $row, $sales->pan_no);
                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'Sales_Person_' . date('Y_m_d_H_i_s');
                   $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);
                }
            }
            elseif($this->input->post('form_action') == 'getdata') {
                $company_id=$this->input->post('company');
                $data['template']='sales/index';
                $data['page']='Sales Person List';
                $data['title']='Sales Person List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['sales'] = $this->sales_model->getAllUsersByCompany($company_id);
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

    public function currentlocation(){
        $data['template']='sales/currentlocation';
        $data['page']='Current Location';
        $data['title']='Current Location';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['salesmen']=$this->sales_model->getAllSalesPerson();
        $this->admin_layout($data);
    }

    public function tracksaleperson(){
        $data['template']='sales/tracksaleperson';
        $data['page']='Track Sales Person';
        $data['title']='Track Sales Person';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['salesmen']=$this->sales_model->getAllSalesPerson();
        $this->admin_layout($data);
    }

    function getLatLong($salesman_id = NULL)
    {
        $salesman_id=$this->input->post('salesman_id');
        if ($rows = $this->sales_model->getLatLongByID($salesman_id)) {             
            $today = date('Y-m-d H:i:s');
            $now = strtotime(date('Y-m-d H:i:s',strtotime($today. ' +750 minutes'))); 
            $your_date = strtotime(date('Y-m-d H:i:s',strtotime($rows['date']. ' +750 minutes')));
            $datediff = $now - $your_date;
            if($datediff  > (60 * 60 * 24))
            {
                $this->sales_model->updateStatus($salesman_id);
                $new_row = $this->sales_model->getLatLongByID($salesman_id);
            }
            else
            {
                $new_row = $rows;
            }

            $data = json_encode($new_row);
        } else {

            $data = json_encode(NULL);

        }
        echo $data;

    }
     function getXmldata($id = NULL)
    {
        $this->load->helper('xml');
        if ($rows = $this->sales_model->getXmldata($id)) {
            $data1['ob']= simplexml_load_string($rows['route_info']);
            $data1['start_address']=$rows['start_address'];
            $data1['end_address']=$rows['end_address'];
            $data1['fname']=$rows['fname'];
            $data1['lname']=$rows['lname'];
            $data1['start_time']=$rows['start_time'];
            $data1['route_date']=$rows['route_date'];
            $data1['company_name']=$rows['company_name'];
            $data1['distance']=$rows['distance'];
            $data = json_encode($data1);
        } else {

            $data = json_encode(NULL);

        }
        return $data;

    }

    function getDates($salesman_id = NULL)
    {

        $salesman_id=$this->input->post('salesman_id');
        if ($rows = $this->sales_model->getDates($salesman_id)) {
            $data = json_encode($rows);
        } else {

            $data = json_encode(NULL);

        }
        echo $data;

    }
    function getXmldatabetweendate($salesman_id,$from_date,$to_date)
    {
        $from_date=date('Y-m-d',strtotime($from_date)).' 00:00:00';
        $to_date=date('Y-m-d',strtotime($to_date)).' 23:59:59';
        $this->load->library('datatables');
            $this->datatables
            ->select("id,start_time,route_date,start_address,end_address,CONCAT_WS(' ', distance, 'Km')", FALSE)
            ->from('lw_salesman_locations')
            ->where('salesman_id',$salesman_id)
            ->where('route_date >=',$from_date)
            ->where('route_date <=',$to_date);
            $this->datatables->unset_column('id');
            $this->datatables->add_column('actions', "<button class='btn btn-primary btn-default' type='submit' onclick='window.open(\" sales_person/displayMap/$1\",\"#myModalEdit\",\"location=1,status=1,scrollbars=1,  width=1400,height=900\")'>Show</button>", 'id');
            echo $this->datatables->generate();
    }    
        
    function getPlanData($plan = NULL)
    {

        $plan_id=$this->input->post('plan');
        if ($rows = $this->sales_model->getPlanData($plan_id)) {
            $data = json_encode($rows);
        } else {

            $data = json_encode(NULL);

        }
        echo $data;

    }
    function getSalespersonById($company_id = NULL)
    {
        $company_id=$this->input->post('company_id');
        if ($rows = $this->sales_model->getAllSalesPersonByCompany($company_id)) {
            $data = json_encode($rows);
        } else {
            $data = json_encode(NULL);
        }
        echo $data;

    }
    function checkemailid()
    {
        $email=$this->input->post('user_email');
        $sql=$this->db->get_where('users',array('email'=>$email));
        if($sql->num_rows()>0){
            echo "Email Already Exist";
        }else
        echo "OK";
        exit;
    }

    function getRouteInfo($id = NULL)
    {
        $id=$this->input->post('id');
        $data=$this->sales_model->get($id);
        echo '<pre>';print_r($data);die;
    }

    function displayMap($id=NULL)
    {
        $data['page']='Sales Person List';
        $data['title']='Sales Person List';
        $temp =$this->getXmldata($id);
        $data['xml_data']= $temp;
        $this->load->view('public/themes/default/sales/popupview',$data);
    }

    public function logout()
    {
        $salesman_id=$this->input->post('id');
        $data=$this->sales_model->logout($salesman_id);
        redirect('sales_person/edit/'.$salesman_id);
    }

    function add_beat(){ 
        $city=$this->input->post('city');
        $area=$this->input->post('area');
        $dist_email=$this->input->post('dist_email');
        $day=$this->input->post('day');
        $rows=$this->sales_model->addBeat($city,$area,$dist_email,$day);
        if($rows){
            echo $rows;
        }else {
            echo 0;
        }
    }
}