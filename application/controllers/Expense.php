<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Expense extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('expense_model');
        $this->load->model('customer_model');
        $this->load->model('settings_model');
        $this->load->model('utils_model');
    }
     public function category(){
        if (!isset($_SESSION['usertype']))
        {
            redirect('login');
        }
        $data['template']='expense/index';
        $data['page']='Home';
        $data['title']='Home';
        $data['expenses']=$this->expense_model->getAllExpenses();

         if(!($_SESSION['usertype']=='super admin'))
         {
            $defaultCats = array('other','food','travel','xerox & stationeary' );

            foreach ($defaultCats as $key) {
                # code...
                $this->expense_model->checkExpenseCategory($key);
               
            }//die();
            /*other
food
travel
xerox & stationeary*/


         }
        $this->admin_layout($data);
    }
    public function add(){
        $this->form_validation->set_rules('code', 'Category code','required');
        $this->form_validation->set_rules('name', 'Category name','required');        
        if ($this->form_validation->run() == true) {
        $data=array(
            'code'=>$this->input->post('code'),
            'name'=>$this->input->post('name'),
            'company_id'=>$_SESSION['company_id'],

        );
        }
        if($this->form_validation->run() == true && $this->expense_model->add($data)){
            $_SESSION['success']="Expense category added successfully.";
            redirect('expense/category');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='expense/add';
        $data['page']='Home';
        $data['title']='Home';
        $this->admin_layout($data);
           
        }

    }
    public function edit($id=NULL){
        $this->form_validation->set_rules('code', 'Category code','required');
        $this->form_validation->set_rules('name', 'Category name','required');  
        if ($this->form_validation->run() == true) {
            $id=$this->input->post('id');
            $data=array(
            'code'=>$this->input->post('code'),
            'name'=>$this->input->post('name'),
            'company_id'=>$_SESSION['company_id'],

        );
            
        }

        if($this->form_validation->run() == true && $rows=$this->expense_model->edit_category($data,$id)){
            $_SESSION['success']="Category details updated.";
            redirect('expense/category');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data=$this->expense_model->getExpenseCategoryDetailsById($id);
            $company=$this->customer_model->getCompanyById($data['company_id']);
            if($_SESSION['usertype']=='customer admin'){
           if($data['company_id']==$_SESSION['company_id'])
            {
            $data['template']='expense/edit';
            $data['page']='Edit expense category';
            $data['title']='Edit expense category';
            $data['category']=$this->expense_model->getExpenseCategoryDetailsById($id); 
            $this->admin_layout($data);
            }else
            {
            $_SESSION['error']="You dont have permission";
            $data['template']='expense/index';
            $data['page']='Home';
            $data['title']='Home';
            $data['expenses']=$this->expense_model->getAllExpenses();
            $this->admin_layout($data);
            }
        }
        else
            {
            $_SESSION['error']="You cant edit category";
            $data['template']='expense/index';
            $data['page']='Home';
            $data['title']='Home';
            $data['expenses']=$this->expense_model->getAllExpenses();
            $this->admin_layout($data);
            }
        }
    }
     public function delete($id){
        if($_SESSION['usertype']=='customer admin'){
           $data=$this->expense_model->getExpenseCategoryDetailsById($id);
           if($data['company_id']==$_SESSION['company_id'])
           { 
                if($rows=$this->expense_model->delete($id)){
                redirect('expense/category');
                }else{
                redirect('expense/category');
                }
            }else{
            $_SESSION['error']="You dont have permission";
            redirect('expense/category');
            }
        }else
        {
            if($rows=$this->expense_model->delete($id)){
                redirect('expense/category');
                }else{
                redirect('expense/category');
                }
        }
    }

    public function list_expenses()
    {
        $data['template']='expense/list_expenses';
        $data['page']='List Expenses';
        $data['title']='List Expenses';
        $data['totalRejected']=$this->expense_model->getTotalPendingExpenses($status='0');
        $data['totalPending']=$this->expense_model->getTotalPendingExpenses('null');
        $data['totalAllowed']=$this->expense_model->getTotalPendingExpenses($status='1');
        $this->admin_layout($data);
    }

    public function getAllExpenses()
    {
       
         $this->load->library('datatables');
            $this->datatables
                ->select("{$this->db->dbprefix('salesman_daily_expenses')}.id,DATE_FORMAT(date, '%d/%m/%Y') as Sale_Date,CONCAT_WS(' ', fname, lname) as Salesman,{$this->db->dbprefix('expense_categories')}.name,amount,note, salesman_daily_expenses.status,reason")
                ->from('salesman_daily_expenses')
                ->join('users', "{$this->db->dbprefix('salesman_daily_expenses')}.salesman_id = {$this->db->dbprefix('users')}.id")
                ->join('expense_categories', "{$this->db->dbprefix('salesman_daily_expenses')}.expense_cat_id = {$this->db->dbprefix('expense_categories')}.id")
                ->where('salesman_daily_expenses.company_id',$_SESSION['company_id']);
                //$this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
    }

    public function show_map($id)
    {
        $data['latLng'] = $this->expense_model->getLatLngByID($id);
        $data['page_title'] = "Show Map";
        $data['modal_js'] = $this->settings_model->modal_js();
        $data['singleExpense'] = $this->expense_model->getSingleExpenseData($id);
        $this->load->view('public/themes/default/expense/show_map', $data);
    }
    public function getImage($id)
    {
        if($image=$this->expense_model->getImageById($id)){
           echo $image;
        }
    }

    public function reject($id)
    {
        if($status=$this->expense_model->rejectExpense($id)){
           echo $status;
        }
    }

    public function allow($id)
    {
        if($status=$this->expense_model->allowExpense($id)){
           echo $status;
        }
    }

    public function allowExpense(){
        $expense_id=$this->input->post('expense_id');
        $data=array('status'=>'1','reason'=>'');
        $this->db->where('id',$expense_id);
        $this->db->update('salesman_daily_expenses',$data);
        redirect("expense/list_expenses");
    }

    public function rejectExpense(){
        $expense_id=$this->input->post('expense_id');
        $reason=$this->input->post('reason');
        $this->db->set('status','0');
        $this->db->set('reason',$reason);
        $this->db->where('id',$expense_id);
        $this->db->update('salesman_daily_expenses');
        redirect("expense/list_expenses");
    }

    public function deallocate($id)
    {
        if($status=$this->expense_model->deallocate($id)){
           echo $status;
        }
    }

}