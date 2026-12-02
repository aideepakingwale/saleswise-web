<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Company extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('company_model');
        $this->load->model('login_model');
        $this->load->model('utils_model');
    }

    public function index(){
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='company/index';
        $data['page']='Home';
        $data['title']='Home';
        $data['company']=$this->company_model->getAllCompanies();
        $this->admin_layout($data);
    }
    public function add(){
        $this->form_validation->set_rules('cname', 'Company Name','trim|required');
        $this->form_validation->set_rules('gstnumber', 'GST Number','trim|required|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address' ,'trim|required');        
        $state_id=$this->input->post('state');
        $statename=$this->login_model->getStateById($state_id);
        if ($this->form_validation->run() == true) {
        $data=array(
            'company_name'=>$this->input->post('cname'),
            'gst_number'=>$this->input->post('gstnumber'),
            'email'=>$this->input->post('email'),
            'mobile'=>$this->input->post('mobile'),
            'address'=>$this->input->post('address'),
            'city'=>$this->input->post('city'),
            'state'=>$statename,
            'state_tin'=>$this->input->post('state'),
            'status'=>$this->input->post('status'),

        );
        }
        if($this->form_validation->run() == true && $this->company_model->add_company($data)){
            $_SESSION['success']="Company details added successfully.";
            redirect('company');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            if($_SESSION['usertype']=='super admin')
            {
            $data['template']='company/add';
            $data['page']='Add Company';
            $data['title']='Add Company';
            $data['states']=$this->login_model->getAllStates();
            $this->admin_layout($data);
        }
        else
        {
            $_SESSION['error']="You dont have permission";
            redirect('login');
        }
        }

    } 
    public function edit($id=NULL){
        $this->form_validation->set_rules('cname', 'Company Name','trim|required');

        if($this->input->post('gstnumber'))
        {
            $this->form_validation->set_rules('gstnumber', 'GST Number','trim|required|regex_match[/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/]');
        }
        
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('mobile','Mobile', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('address','Address' ,'trim|required');
        $this->form_validation->set_rules('customer','No of customers' ,'required');
        $this->form_validation->set_rules('users','No of users' ,'required');
        $this->form_validation->set_rules('products','No of products' ,'required');
        $this->form_validation->set_rules('area','No of areas' ,'required');
        $state_id=$this->input->post('state');
        $statename=$this->login_model->getStateById($state_id);

        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data=array(
            'company_name'=>$this->input->post('cname'),
            'gst_number'=>$this->input->post('gstnumber'),
            'fssai_number'=>$this->input->post('fssainumber'),
            'email'=>$this->input->post('email'),
            'mobile'=>$this->input->post('mobile'),
            'address'=>$this->input->post('address'),
            'city'=>$this->input->post('city'),
            'state'=>$statename,
            'state_id'=>$this->input->post('state'),
            'status'=>$this->input->post('status'),
            'plan'=>$this->input->post('plan'),
            'latitude'=>$this->input->post('latitude'),
            'longitude'=>$this->input->post('longitude'),
            'no_of_customer'=>$this->input->post('customer'),
            'no_of_users'=>$this->input->post('users'),
            'no_of_products'=>$this->input->post('products'),
            'no_of_areas'=>$this->input->post('area'),
        );
            
        }

        if($this->form_validation->run() == true && $rows=$this->company_model->edit_company($data,$id)){
            $_SESSION['success']="Company details updated successfully.";
            redirect('company');
        }else{
             $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
             if($_SESSION['usertype']=='super admin')
            {
            $data['template']='company/edit';
            $data['page']='Edit Company';
            $data['title']='Edit Company';
            $data['company']=$this->company_model->getCompanyDetailById($id);
            $data['states']=$this->login_model->getAllStates();
            $data['plans']=$this->login_model->getAllPlans();
            $this->admin_layout($data);
        }else
        {
            $_SESSION['error']="You dont have permission";
            redirect('login');
        }
        }
    }
    public function delete($id){
        if($_SESSION['usertype']=='super admin')
        {
            if($rows=$this->company_model->delete($id)){
                redirect('company');
            }else{
                $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
                redirect('company');
            }
        }else
        {
             $_SESSION['error']="You dont have permission";
            redirect('login');
        }
    }

    public function update_apk(){
        $this->form_validation->set_rules('apk_link', 'APK Link','trim|required');
        if ($this->form_validation->run() == true) {
        $data=array(
            'apk_link'=>$this->input->post('apk_link'),
            );
        }

        if($this->form_validation->run() == true && $this->company_model->update_apk($data)){
            $_SESSION['success']="Apk link updated successfully.";
            redirect('company/update_apk');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            if($_SESSION['usertype']=='super admin')
            {
            $data['link']=$this->company_model->getlink();
            $data['template']='company/update_apk';
            $data['page']='Update APK';
            $data['title']='Update APK';
            $this->admin_layout($data);
        }
        else
        {
            $_SESSION['error']="You dont have permission";
            redirect('login');
        }
        }

    }

}