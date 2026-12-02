<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Daily_Expenses_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/daily_Expenses_model');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('utils_model');

    }

    public function addDailyExpenses()
    {
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');


        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $lat = $this->input->post('lat');
        $lng = $this->input->post('lng');
        $amount = $this->input->post('amount');
        $note = $this->input->post('note');
        $is_file_attached = $this->input->post('is_file_attached');
        $category = $this->input->post('category');

        /*echo " username ".$username;
        echo " password ".$password;*/
        //echo " filename ".json_encode($_FILES['file']['tmp_name']);

      //  die();
        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $act_file_path = "";

            if($is_file_attached == '1'){

                $file_path = "assets/expense_attach/".$salesman_id."/";

                if (!is_dir($file_path)) {
                    mkdir($file_path, 0777, TRUE);
                }

               

            }

                $data = array(
                    'salesman_id'       => $salesman_id,
                    'lat'    => $lat,
                    'lng'    => $lng,
                    'date'    => date('Y-m-d H:i:s'),
                    'amount'    => $amount,
                    'note'    => $note,
                    'company_id'    => $company_id,
                    'expense_cat_id'    => $category/*,
                    'attchment'    => $act_file_path,*/
                    //'status'    => '0',
                );

                $result = $this->daily_Expenses_model->addDailyExpensesDetails($data);

                if($result){

                    if($is_file_attached == '1'){
                     $act_file_path = $file_path . "exp".$result.".png";

                     move_uploaded_file($_FILES['file']['tmp_name'], $act_file_path);
                     $imgData = array('attchment'    => $act_file_path);
                     $this->db->where('id',$result);
                     $this->db->update('lw_salesman_daily_expenses',$imgData);
                        }
                    $response = array('success' => true, 'data' => $result, 'message' => ("Successfully"));
                }else{
                    $response = array('success' => false, 'message' => ("Something went wrong"));
                }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
        }

        echo json_encode($response);

    }


    //get expense categories
    public function getAllExpenseCategories()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $cats_list = $this->daily_Expenses_model->getExpenseCategories($company_id);

            $message = '';
            $isCategoryFound = false;
            if($cats_list){
                $data['categories'] = $cats_list;
                $isCategoryFound = true;
                $message = 'Categories found';
                $response = array('success' => true, 'data' => $data, 'isCategoryFound' => $isCategoryFound, 'message' => $message);
            }else{
                $message = 'No Categories found';
                $response = array('success' => false, 'message' => $message);
            }

            echo json_encode($response);
        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }


    //get expense by salsman id
    public function getAllExpenseBySalesman()
    {

        $username = $this->input->post('email');
        $password = $this->input->post('password');
        $company_id = $this->input->post('company_id');
        $salesman_id = $this->input->post('salesman_id');

        $page = $this->input->post('page');
        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        $startLimit = ($page - 1)* 10;
        //$startLimit = $startLimit * 10;
        $lastLimit = $page * 10;



        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $exp_list = $this->daily_Expenses_model->getExpenseBySalesmanID($salesman_id, $startLimit, $lastLimit, $fromDate, $toDate);

            if($exp_list){
                $data['exp_list'] = $exp_list;

                //get pending amount
                $data['pending_amt'] = $this->daily_Expenses_model->getSumOfStatusExpense($salesman_id, 'null', $fromDate, $toDate);
                //get rejected amount
                $data['rejected_amt'] = $this->daily_Expenses_model->getSumOfStatusExpense($salesman_id, 0, $fromDate, $toDate);
                //get alloded amount
                $data['allowded_amt'] = $this->daily_Expenses_model->getSumOfStatusExpense($salesman_id, 1, $fromDate, $toDate);

                $response = array('success' => true, 'data' => $data, 'message' => ("Successfully"));
                echo json_encode($response);
            }else{
                $response = array('success' => false, 'message' => ("No Expenses found"));
                echo json_encode($response);
            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }

}