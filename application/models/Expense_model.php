<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function add($data){
        $q = $this->db->get_where('expense_categories',$data);
        if ($q->num_rows() > 0) {
            $_SESSION['error'] = "Expense category already exists";
            return false;
        }else{
            if($this->db->insert('expense_categories',$data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$expense_category,Utils_model::$add)){
                return true;
            }
        }
    }    
    public function getAllExpenses()
    {
        $q = $this->db->get_where('expense_categories',array('company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    } 

    public function getExpenseCategoryDetailsById($id)
    {
        $q = $this->db->get_where('lw_expense_categories',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function edit_category($data,$id){
        $this->db->where('id',$id);
        $rows=$this->db->update('expense_categories',$data);
         if($rows){
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],'expense_category','edit');
            return true;
        }else{
            return FALSE;
        }
    }

    public function delete($id){
        $q = $this->db->get_where('salesman_daily_expenses',array('expense_cat_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete category,because it assigned to daily expenses";//First delete child record from customer
            return false;
        }else
        {
         if($rows=$this->db->delete('expense_categories',array('id'=>$id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$expense_category,Utils_model::$delete)){
            $_SESSION['success']="Expense Category deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="Expense Category details not deleted.";
            return FALSE;
        }
        }       
        
    }
    public function getLatLngByID($id)
    {
        $this->db->select('id,lat,lng')
        ->from('salesman_daily_expenses')
        ->where('id',$id);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getImageById($id)
    {
        $q = $this->db->get_where('salesman_daily_expenses', array('id' => $id));
        if ($q->num_rows() > 0) {
            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo '</div>';
            echo '<img src="'.base_url().$q->row()->attchment.'" alt="img">';
            
        }
        
    }

    public function rejectExpense($id)
    {
        $q = $this->db->get_where('salesman_daily_expenses', array('id' => $id));
        if ($q->num_rows() > 0) {
            echo '<div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h5>Are you sure you want to reject selected expense ?</h5></div>';

            echo '<form role="form" data-toggle="validator" method="post" action="'.base_url().'expense/rejectExpense" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">';       
            echo '<input type="hidden" name="expense_id" id="expense_id" class="form-control" value="'.$id.'" >';
            echo '<div class="form-group" align="center" style="font_size:20px;">
                    </div>';
            echo '<div class="form-group"><textarea name="reason" id="reason" class="form-control editor" placeholder="Reason of reject selected expense" style="width:80%;margin-left:10%;"></textarea></div>';
            echo '<div class="form-group" align="center">
                <button type="submit" class="btn btn-default btn btn-primary" align="center"  data-dismiss="modal">Cancel</button>
                <button type="submit" name="submit" class="btn btn-default btn btn-primary" align="center" style="padding-left:22px;padding-right:22px;">Yes</button>                
                </div>';
            '</form>';
        }
       
    }

    public function allowExpense($id)
    {
        $q = $this->db->get_where('salesman_daily_expenses', array('id' => $id));
        if ($q->num_rows() > 0) {
            echo '<div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h5>Are you sure you want to allow selected expense ?</h5></div>';

            echo '<form role="form" data-toggle="validator" method="post" action="'.base_url().'expense/allowExpense" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">';
            echo '<input type="hidden" name="expense_id" id="expense_id" class="form-control" value="'.$id.'" >';
            echo '<div class="form-group" align="center" style="font_size:20px;">
                 </div>';
            echo '<div class="form-group" align="center">
                <button type="submit" class="btn btn-default btn btn-primary" align="center"  data-dismiss="modal">Cancel</button>
                 <button type="submit" name="submit" class="btn btn-default btn btn-primary" align="center" style="padding-left:22px;padding-right:22px;">Yes</button>                
                 </div>';
            '</form>';
        }
       
    }

    public function getSingleExpenseData($id)
    {
        $this->db->select("DATE_FORMAT(date, '%d/%m/%Y') as Sale_Date,CONCAT_WS(' ', fname, lname) as Salesman,{$this->db->dbprefix('expense_categories')}.name,amount,attchment,salesman_daily_expenses.status,reason")
        ->from('salesman_daily_expenses')
        ->join('users', "{$this->db->dbprefix('salesman_daily_expenses')}.salesman_id = {$this->db->dbprefix('users')}.id")
        ->join('expense_categories', "{$this->db->dbprefix('salesman_daily_expenses')}.expense_cat_id = {$this->db->dbprefix('expense_categories')}.id")
        ->where('salesman_daily_expenses.id',$id);

        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE; 
    }
    public function getTotalPendingExpenses($status)
    {//echo $status;die;
        if($status==='null')
        {
            $this->db->select("SUM(amount) AS PendingCount")
                ->from('salesman_daily_expenses')
                ->join('users','users.id=salesman_daily_expenses.salesman_id')
                ->where(array('salesman_daily_expenses.status' => NULL))                
                ->where('users.company_id',$_SESSION['company_id']);
        }
        else if($status==='0')
        {
            $this->db->select("SUM(amount) AS RejectedCount")
                ->from('salesman_daily_expenses')
                ->join('users','users.id=salesman_daily_expenses.salesman_id')
                ->where('salesman_daily_expenses.status',$status)
                ->where('users.company_id',$_SESSION['company_id']);
        }
        else
        {
            $this->db->select("SUM(amount) AS AllowedCount")
                ->from('salesman_daily_expenses')
                ->join('users','users.id=salesman_daily_expenses.salesman_id')
                ->where('salesman_daily_expenses.status',$status)
                ->where('users.company_id',$_SESSION['company_id']);
        }
        $q = $this->db->get()->row();
        return $q;

    }

    public function checkExpenseCategory($cat)
    {
        $q = $this->db->get_where('expense_categories',array('company_id'=>$_SESSION['company_id'],'name'=>$cat));
        if ($q->num_rows() > 0) {
           
           return FALSE;
        }
        else
        {
            $data=array(
            'code'=>$cat,
            'name'=>$cat,
            'company_id'=>$_SESSION['company_id'],

             );
           if($this->db->insert('expense_categories',$data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$expense_category,Utils_model::$add)){
                return true;
            }
        }
        
    } 

}