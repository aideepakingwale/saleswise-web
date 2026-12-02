<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Frontend extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('company_model');
        $this->load->model('login_model');
    }


    public function index(){

        $data['template']='frontend/index';
        $data['page']='Home';
        $data['title']='Home';

	    $this->load->view('frontend/index',$data);
    }

}