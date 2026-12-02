<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Marketing extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('marketing_model');
        $this->load->model('customer_model');
        $this->load->model('reports_model');
        $this->load->model('utils_model');
        $this->load->model('products_model');
    }


    public function getlist(){
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='marketing/index';
        $data['page']='Home';
        $data['title']='Home';
         $unit = $this->products_model->getUnitByCode('Pcs');
      //   echo $unit;die();
        if(!($_SESSION['usertype']=='super admin'))
         {
            $defaultCats = array('sample','leaflet','poster','dangler' );

            foreach ($defaultCats as $key) {
                # code...
                $this->marketing_model->checkMarketingMaterial($key,$unit);
               
            }  
            }      

        $data['products']=$this->marketing_model->getAllMaterial();


        $this->admin_layout($data);
    }
    public function addProductDetails(){
        $this->form_validation->set_rules('name', 'Product name','required');        
        if ($this->form_validation->run() == true) {
        $data=array(
            'name'=>$this->input->post('name'),
            'unit_id'=>$this->input->post('unit'),
            'category'=>$this->input->post('category'),
            'description'=>$this->input->post('details'),
            'company_id'=>$_SESSION['company_id'],

        );
        if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/sample_products';
                $config['allowed_types'] ='pdf|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                $config['overwrite'] = false;
                $config['encrypt_name'] = false;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
            }
        }
        if($this->form_validation->run() == true && $this->marketing_model->addProductDetails($data)){
            $_SESSION['success']="Product added successfully.";
            redirect('marketing/getlist');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='marketing/add';
        $data['page']='Home';
        $data['title']='Home';
        $data['unit']=$this->marketing_model->get_unit();
        $this->admin_layout($data);
           
        }

    }
    public function edit($id=NULL){
         $this->form_validation->set_rules('name', 'Product name','required');  
        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data=array(
            'name'=>$this->input->post('name'),
            'unit_id'=>$this->input->post('unit'),
            'category'=>$this->input->post('category'),
            'description'=>$this->input->post('details'),
            'company_id'=>$_SESSION['company_id'],

            );
            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/sample_products';
                $config['allowed_types'] ='pdf|jpg|jpeg|png|tif';
                $config['max_size'] = '1024';
                $config['overwrite'] = false;
                $config['encrypt_name'] = false;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
            }
        }
        if($this->form_validation->run() == true && $rows=$this->marketing_model->editProductDetail($data,$id)){
            $_SESSION['success']="Product details updated.";
            redirect('Marketing/getlist');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data=$this->marketing_model->getProductDetailsById($id);
            $company=$this->customer_model->getCompanyById($data['company_id']);
            if($_SESSION['usertype']=='customer admin'){
           if($data['company_id']==$_SESSION['company_id'])
            {
            $data['template']='marketing/edit';
            $data['page']='Edit Product';
            $data['title']='Edit Product';
            $data['unit']=$this->marketing_model->get_unit();
            $data['product']=$this->marketing_model->getProductDetailsById($id); 
            $this->admin_layout($data);
            }else
            {
            $_SESSION['error']="You dont have permission";
            $data['template']='marketing/index';
            $data['page']='Home';
            $data['title']='Home';
            $data['products']=$this->marketing_model->getAllMaterial();
            $this->admin_layout($data);
            }
        }
        else
            {
            $_SESSION['error']="You cant edit product";
            $data['template']='marketing/index';
            $data['page']='Home';
            $data['title']='Home';
            $data['products']=$this->marketing_model->getAllMaterial();
            $this->admin_layout($data);
            }
        }
    }

    public function delete($id){
        if($_SESSION['usertype']=='customer admin'){
           $data=$this->marketing_model->getProductDetailsById($id);
           if($data['company_id']==$_SESSION['company_id'])
           { 
                if($rows=$this->marketing_model->delete($id)){
                redirect('marketing/getlist');
                }else{
                redirect('marketing/getlist');
                }
            }else{
            $_SESSION['error']="You dont have permission";
            redirect('marketing/getlist');
            }
        }else
        {
            if($rows=$this->marketing_model->delete($id)){
                redirect('marketing/getlist');
                }else{
                redirect('marketing/getlist');
                }
        }
    }

    public function addStock(){
        $this->form_validation->set_rules('salesman', 'Salesman name','required');      
        if($this->form_validation->run() == true && $this->marketing_model->addStock()){
            $_SESSION['success']="Stock added successfully.";
            redirect('marketing/list_stock');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='marketing/addStock';
        $data['page']='Add Stock';
        $data['title']='Add Stock';
        $data['products']=$this->marketing_model->getSampleProduct();
        $data['salesman']=$this->reports_model->getSalespersons();
        $this->admin_layout($data);
           
        }

    }

    public function list_stock(){
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='marketing/list_stock';
        $data['page']='Home';
        $data['title']='Home';
        $data['stock_data']=$this->marketing_model->getAllStockData();
        $this->admin_layout($data);
    }

    public function edit_stock($id=NULL){
        $this->form_validation->set_rules('product', 'Product name','required');
        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
             $product_data=$this->marketing_model->getProductDetailsById($this->input->post('product'));
            $data=array(
            'date'=>date('Y-m-d',strtotime($this->input->post('date'))),
            'salesman_id'=>$this->input->post('salesman'),
            'product_id'=>$this->input->post('product'),
            'product_name'=>$product_data['name'],
            'quantity'=>$this->input->post('quantity'),
            'company_id'=>$_SESSION['company_id'],

            );
            //echo '<pre>';print_r($data);die;
        }
        if($this->form_validation->run() == true && $rows=$this->marketing_model->edit_stock($data,$id)){
            $_SESSION['success']="Product stock details updated.";
            redirect('Marketing/list_stock');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data=$this->marketing_model->getStockDetailsById($id);
            $company=$this->customer_model->getCompanyById($data['company_id']);
            if($_SESSION['usertype']=='customer admin'){
           if($data['company_id']==$_SESSION['company_id'])
            {
            $data['template']='marketing/edit_stock';
            $data['page']='Edit Stock';
            $data['title']='Edit Stock';
            $data['products']=$this->marketing_model->getSampleProduct();
            $data['salesman']=$this->reports_model->getSalespersons();
            $data['stock']=$this->marketing_model->getStockDetailsById($id);
            $this->admin_layout($data);
            }else
            {
            $_SESSION['error']="You dont have permission";
            $data['template']='marketing/list_stock';
            $data['page']='Home';
            $data['title']='Home';
            $data['stock_data']=$this->marketing_model->getAllStockData();
            $this->admin_layout($data);
            }
        }
        else
            {
            $_SESSION['error']="You cant edit product";
            $data['template']='marketing/list_stock';
            $data['page']='Home';
            $data['title']='Home';
            $data['stock_data']=$this->marketing_model->getAllStockData();
            $this->admin_layout($data);
            }
        }
    }

    public function delete_stock($id){
        if($_SESSION['usertype']=='customer admin'){
           $data=$this->marketing_model->getStockDetailsById($id);
           if($data['company_id']==$_SESSION['company_id'])
           { 
                if($rows=$this->marketing_model->delete_stock($id)){
                redirect('marketing/list_stock');
                }else{
                redirect('marketing/list_stock');
                }
            }else{
            $_SESSION['error']="You dont have permission";
            redirect('marketing/list_stock');
            }
        }else
        {
            if($rows=$this->marketing_model->delete_stock($id)){
                redirect('marketing/list_stock');
                }else{
                redirect('marketing/list_stock');
                }
        }
    }

    function getStockDataByDateAndSalesman()
    {
        $salesman_id=$this->input->post('salesman_id');
        $date=date('Y-m-d',strtotime($this->input->post('date')));
        if ($rows = $this->marketing_model->getStockDataByDateAndSalesman($salesman_id,$date)) {
            $data = json_encode($rows);
        } else {
            $data = json_encode('false');

        }
        echo $data;
    }

    public function distribution_info(){
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='marketing/distribution_info';
        $data['page']='Distribution Information';
        $data['title']='Distribution Information';
        $data['distribution']=$this->marketing_model->getAllDistributionInformation();
        $this->admin_layout($data);
    }

}