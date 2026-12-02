<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Plan extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('plan_model');
        $this->load->model('login_model');
    }


    public function index(){
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='plan/index';
        $data['page']='Home';
        $data['title']='Home';
        $data['plans']=$this->plan_model->getAllPlans();
        $this->admin_layout($data);
    }
    public function add(){
        $this->form_validation->set_rules('name', 'Plan Name','trim|required');
        $this->form_validation->set_rules('customer', 'No Of Customer','required');
        $this->form_validation->set_rules('users', 'No Of Users','required');
        $this->form_validation->set_rules('products', 'No Of Products','required');
        $this->form_validation->set_rules('area', 'No Of Areas','required');
        $this->form_validation->set_rules('cost','Cost' ,'trim|required');        
        if ($this->form_validation->run() == true) {
        $data=array(
            'name'=>$this->input->post('name'),
            'no_of_customer'=>$this->input->post('customer'),
            'no_of_users'=>$this->input->post('users'),
            'no_of_products'=>$this->input->post('products'),
            'no_of_areas'=>$this->input->post('area'),
            'cost'=>$this->input->post('cost'),
            'status'=>$this->input->post('status'),

        );
        }
        if($this->form_validation->run() == true && $this->plan_model->add_plan($data)){
            $_SESSION['success']="Plan added successfully.";
            redirect('plan');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            if($_SESSION['usertype']=='super admin')
            {
            $data['template']='plan/add';
            $data['page']='Add Plan';
            $data['title']='Add Plan';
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
        $this->form_validation->set_rules('name', 'Plan Name','trim|required');
        $this->form_validation->set_rules('customer', 'No Of Customer','required');
        $this->form_validation->set_rules('users', 'No Of Users','required');
        $this->form_validation->set_rules('products', 'No Of Products','required');
        $this->form_validation->set_rules('area', 'No Of Areas','required');
        $this->form_validation->set_rules('cost','Cost' ,'trim|required'); 
        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data=array(
            'name'=>$this->input->post('name'),
            'no_of_customer'=>$this->input->post('customer'),
            'no_of_users'=>$this->input->post('users'),
            'no_of_products'=>$this->input->post('products'),
            'no_of_areas'=>$this->input->post('area'),
            'cost'=>$this->input->post('cost'),
            'status'=>$this->input->post('status'),

        );
            
        }

        if($this->form_validation->run() == true && $rows=$this->plan_model->edit_plan($data,$id)){
            $_SESSION['success']="Plan details updated successfully.";
            redirect('plan');
        }else{
             $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
             if($_SESSION['usertype']=='super admin')
            {
            $data['template']='plan/edit';
            $data['page']='Edit Plan';
            $data['title']='Edit Plan';
            $data['plan']=$this->plan_model->getPlanDetailById($id);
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
            if($rows=$this->plan_model->delete($id)){
                redirect('plan');
            }else{
                $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
                redirect('plan');
            }
        }else
        {
             $_SESSION['error']="You dont have permission";
            redirect('login');
        }
    }

}