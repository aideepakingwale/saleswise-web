<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Daily_Expenses_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function addDailyExpensesDetails($data = array()){

        if ($this->db->insert('lw_salesman_daily_expenses', $data)) {
            $insert_id = $this->db->insert_id();
            $this->utils_model->addAuditInformation($data['salesman_id'],$data['company_id'], Utils_model::$add_expense, Utils_model::$add);
            return $insert_id;
        }else{
            return false;
        }
    }


    //get all expense categories
    public function getExpenseCategories($company_id)
    {
        $query = $this->db->get_where('lw_expense_categories',array('company_id' => $company_id));

        if ($query->num_rows() > 0) {
            foreach (($query->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }else{
            return false;
        }

    }

    //get all expense by salesman id
    public function getExpenseBySalesmanID($salesman_id, $startLimit, $lastLimit, $fromDate, $toDate)
    {
        //$query = $this->db->get_where('lw_salesman_daily_expenses',array('salesman_id' => $salesman_id));

        //SELECT * FROM lw_salesman_daily_expenses WHERE salesman_id = 35 AND date >= '2018-10-09 00:00:m
        // AND date <= '2018-10-10 11:59:59'

        $this->db->select("*, CONCAT( '". base_url() . "', lw_salesman_daily_expenses.attchment) AS attchment_path , lw_expense_categories.name AS name");
        $this->db->join('lw_expense_categories' , 'lw_expense_categories.id = lw_salesman_daily_expenses.expense_cat_id');
        $this->db->where('lw_salesman_daily_expenses.salesman_id' , $salesman_id);

        if($fromDate !== "" && $toDate !== "" ){
            $fromDate = $fromDate. " 00:00:01";
            $toDate = $toDate. " 11:59:59";

            //print_r($fromDate);die;

            $this->db->where('lw_salesman_daily_expenses.date >=',  $fromDate);
            $this->db->where('lw_salesman_daily_expenses.date <=', $toDate );
        }

        $this->db->order_by("lw_salesman_daily_expenses.id", "desc");
        $this->db->limit($lastLimit,$startLimit);

        $q = $this->db->get('lw_salesman_daily_expenses');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;

    }


    //SELECT SUM(amount) FROM `lw_salesman_daily_expenses` WHERE salesman_id = 35 AND status = 0
    //get rejected sum of amount // alloded   //pending
    public function getSumOfStatusExpense($salesman_id, $status){
        $amount = 0;

        if($status === 'null'){
            $sql = "SELECT SUM(amount) AS amt FROM lw_salesman_daily_expenses WHERE salesman_id = " . $salesman_id . " AND status is " .$status;
        }else{
            $sql = "SELECT SUM(amount) AS amt FROM lw_salesman_daily_expenses WHERE salesman_id = " . $salesman_id . " AND status = " .$status;
        }

        $result = $this->db->query($sql)->result();

        if($result[0]->amt != NULl){
            $amount = $result[0]->amt;
        }

        return $amount;
    }

}