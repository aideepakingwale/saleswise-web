<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Profile extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('profile_model');
    }


    public function index()
    {

        $data['template'] = 'profile';
        $data['page'] = 'Profile';
        $data['title'] = 'Profile';

       // $data['customer'] = $this->customer_model->getAllCustomers();
        $data['profile'] = $this->profile_model->getProfileData();
        $this->admin_layout($data);
    }

    public function update(){

        $data=array(
            'company_name'=>$this->input->post('cname'),
            'email'=>$this->input->post('email'),
            'mobile'=>$this->input->post('mobile'),
            'address'=>$this->input->post('address'),
            'city'=>$this->input->post('city'),
            'state'=>$this->input->post('state'),
            'status'=>'active'

        );

        $user=array(
           'fname'=>$this->input->post('fname'),
            'lname'=>$this->input->post('lname'),
            'email'=>$this->input->post('email'),
            'mobile'=>$this->input->post('mobile'),
            'address'=>$this->input->post('address'),
            'city'=>$this->input->post('city'),
            'state'=>$this->input->post('state'),
            'status'=>'active'
        );

        if ($this->profile_model->update($data,$user)){
            redirect('profile');
        }else{
            redirect('profile');
        }
    }
}