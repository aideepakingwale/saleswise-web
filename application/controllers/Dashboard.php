<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('reports_model');
        $this->load->model('dashboard_model');
        $this->load->model('customer_model');
        $this->load->model('sales_model');
    }


    public function index(){
        

         $this->load->helper('number');
        if (!isset($_SESSION['usertype']))
            redirect('login');
        if($_SESSION['usertype']=='super admin')
        {
            $data['template']='mainDashboard.php';
            $data['page']='Home';
            $data['title']='Home';
            $data['company']=$this->dashboard_model->getAllCompanies();
            $data['salesman']=$this->dashboard_model->getAllSalesman();
            $data['companies']=$this->customer_model->getAllCompanies();
            $data['salescnt']=$this->dashboard_model->getSalesCount();
            $data['bitscnt']=$this->dashboard_model->getBitsCount();
            //echo date('Y-m-d H:i:s', strtotime('first day of january this year'));die();
            //echo " ".json_encode($data['salescnt']['mtdsales']);die();
            $this->admin_layout($data);
        }
        else
        {
        $data['template']='dashboard.php';
        $data['page']='Home';
        $data['title']='Home';
        $data['monthly_sales'] = $this->dashboard_model->getChartData($_SESSION['company_id']);
        $data['bs'] = $this->dashboard_model->getBestSellerForDash();
        $data['sales'] = $this->dashboard_model->getLatestSales();
        $data['chatData'] = $this->dashboard_model->getChartData($_SESSION['company_id']);
        $data['chatDataDaily'] = $this->dashboard_model->getChartDataDayWise($_SESSION['company_id']);
        $data['customers'] = $this->dashboard_model->getLatestCustomers();
        $data['suppliers'] = $this->dashboard_model->getLatestSuppliers();
        $data['products'] = $this->dashboard_model->getTopProducts();
         $data['salesman']=$this->dashboard_model->getAllSalesmanOfCompany();
        //echo '<pre>';print_r($data['sales'] );die;
        $lmsdate = date('Y-m-d', strtotime('first day of last month')) . ' 00:00:00';
        $lmedate = date('Y-m-d', strtotime('last day of last month')) . ' 23:59:59';
        $data['lmbs'] = $this->dashboard_model->getBestSellerForDash($lmsdate, $lmedate);
         $data['salescnt']=$this->dashboard_model->getSalesCountByCompany();
          $data['bitscnt']=$this->dashboard_model->getBitsCount();
         $data['salesmantarget']=$this->sales_model->getSalesmansTargetData(date('m-Y'));
          $fdate = date('Y-m-d', strtotime('first day of this month')) . ' 00:00:00';
        $edate = date('Y-m-d', strtotime('last day of this month')) . ' 23:59:59';
         $data['allbitsale']=$this->sales_model->getBitWiseSale($fdate,$edate);
         //  echo date('m-y');die();
         // echo json_encode($data['allbitsale']);die();
        $this->admin_layout($data);
    }
    }

    public function getCompanyPiChartData($company_id = NULL)
    {
        $company_id=$this->input->post('company_id');
        $data1['products']=$this->dashboard_model->getNoOfProductsOfCompany($company_id);
        $data1['customers']=$this->dashboard_model->getNoOfCustomersOfCompany($company_id);
        $data1['users']=$this->dashboard_model->getNoOfUsersOfCompany($company_id);
        $data1['invoices']=$this->dashboard_model->getNoOfInvoicesOfCompany($company_id);
        if ($data1) { 
            $data = json_encode($data1);
        } else {

            $data = json_encode(NULL);

        }
        echo $data;
    }




}