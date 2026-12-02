<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Delivery_person_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function add($data)
    {   

        $sql=$this->db->get_where('users',$data);
        if($sql->num_rows()>0){
            $_SESSION['error'] = 'Delivery Person already exists';
        }else 
        {
             $this->db->where('company_id', $_SESSION['company_id']);
            $count=$this->db->count_all_results('users');
           /* $this->db->select('no_of_users')
            ->from('plan')
            ->join('company','company.plan=plan.id')
            ->where('company.id',$data['company_id']);
            $row=$this->db->get();
            if($row->num_rows()>0){*/
            $company =$this->company_model->getCompanyDetailById($_SESSION['company_id']);
            if (($company['no_of_users'] > $count) || ($company['no_of_users'] == 0))
            {
                if($this->db->insert('users',$data))
                {
                    $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$user_management,Utils_model::$add);
                    return true;
                }
            }
            else
            {
                $_SESSION['error']="You can not add more users. To add more more users please contact with owner.";
                return FALSE;
            }
            /*}*/
        }
    }

    public function edit($data,$id)
    {
        $this->db->where('id',$id);
        $sql=$this->db->update('users',$data);
            if ($sql) {
                $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$user_management,Utils_model::$update);
                return true;
            } else {
                return false;
            }
    }

    public function getAllDeliveryPerson()
    {
        if($_SESSION['usertype']!='super admin')
        {
            $where = "(usertype = 'delivery person' AND company_id = '".$_SESSION['company_id']."') OR (as_delivery_person = '1' AND company_id = '".$_SESSION['company_id']."')";
            $this->db->select('*');
            $this->db->where($where);
            /*$this->db->or_where(array('as_delivery_person'=>'1','company_id'=>$_SESSION['company_id']));*/
            $sql=$this->db->get('users');
            /*$sql = "SELECT * FROM `lw_users` WHERE (`usertype` = 'delivery person' AND `company_id` = '".$_SESSION['company_id']."') OR (`as_delivery_person` = '1' AND `company_id` = '".$_SESSION['company_id']."')";*/
        }else
        {
            $this->db->select('*');
            $this->db->where(array('usertype'=>'delivery person'));
            $this->db->or_where('as_delivery_person','1');
            $sql=$this->db->get('users');
        }
        if($sql->num_rows()>0){
            foreach (($sql->result()) as $row){
                $data[] = $row;
            }
        return $data;
        }
        return false;
    }

    public function getDeliveryPersonById($id)
    {
        $sql=$this->db->get_where('users',array('id'=>$id));
        if($sql->num_rows()>0){

            return $sql->row();
        }
        return false;

    }
    public function delete($id){

        if($rows=$this->db->delete('users',array('id'=>$id))){
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$user_management,Utils_model::$delete);
            $_SESSION['success']="Delivery person deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="Delivery person not deleted.";
            return FALSE;
        }
    }
   
    public function getAllDeliveryPersonByCompany($company_id)
    {
        $this->db->select('*');
        $this->db->where('usertype','delivery person');
        $this->db->where('company_id',$company_id);
        $q=$this->db->get_where('users');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getInvoices()
    {
        $q = $this->db->get_where('sales', array('company_id' => $_SESSION['company_id'],'status' => '0'));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }    
    /*$this->db->select('sales.id,sales.invoice_number')
        ->from('sales')
        ->join('assigned_invoices_info','sales.id != assigned_invoices_info.invoice_id')
        ->where(array('company_id' => $_SESSION['company_id'],'status' => '0'));
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;*/
      function getInvoiceDataByDateAndDeliveryPerson($delivery_person_id,$date)
    {
        $this->db->select('assigned_invoices_info.id,assigned_invoices_info.date,delivery_person_id,invoice_id,sales.invoice_number')
        ->from('assigned_invoices_info')
        ->join('sales','sales.id=assigned_invoices_info.invoice_id')
        ->where(array('delivery_person_id' => $delivery_person_id,'assigned_invoices_info.date'=>$date));
         $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function addInvoices()
    {
        $date = date('Y-m-d',strtotime($_POST['date']));
        $delivery_person_id = $_POST['delivery_person'];
        $this->db->delete('assigned_invoices_info',array('date'=>$date,'delivery_person_id'=>$delivery_person_id));
        $i = sizeof($_POST['invoice1']);
        for ($r = 0; $r < $i; $r++) {
            $invoice_id = $_POST['invoice1'][$r];
            $delivery_person_id = $_POST['delivery_person'];
            $date = date('Y-m-d',strtotime($_POST['date']));              
            $data1 = array(
                'date'=> $date,
                'delivery_person_id' => $delivery_person_id,
                'invoice_id' => $invoice_id,
            );
            $this->db->insert('assigned_invoices_info',$data1);
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$assigned_invoices,Utils_model::$add);
            }
            return true;        
    }

     public function getAllAssignedinvoicesData()
    {
         $this->db->select('assigned_invoices_info.id,assigned_invoices_info.date,users.fname,users.lname,sales.invoice_number')
        ->from('assigned_invoices_info')
        ->join('users','users.id=assigned_invoices_info.delivery_person_id')
        ->join('sales','sales.id=assigned_invoices_info.invoice_id')
        ->where('sales.company_id',$_SESSION['company_id'])
        ->order_by('assigned_invoices_info.date','desc');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
     public function getAssignedInvoiceDetailsById($id)
    {
        $this->db->select('assigned_invoices_info.id,assigned_invoices_info.date,delivery_person_id,invoice_id,sales.invoice_number,sales.company_id')
        ->from('assigned_invoices_info')
        ->join('sales','sales.id=assigned_invoices_info.invoice_id')
        ->where('assigned_invoices_info.id', $id);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function edit_assigned_invoice($data,$id){
        $this->db->where('id',$id);
        $rows=$this->db->update('assigned_invoices_info',$data);
         if($rows){
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],'assigned invoice','edit');
            return true;
        }else{
            return FALSE;
        }
    }

    public function delete_assigned_invoice($id){
        if($rows=$this->db->delete('assigned_invoices_info',array('id'=>$id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$assigned_invoices,Utils_model::$delete)){
            $_SESSION['success']="Assigned invoice deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="Assigned invoice details not deleted.";
            return FALSE;
        }
        
    }

     function checkInvoiveAssignedOrNot($sale_id)
    {
        /*$this->db->select('assigned_invoices_info.id,assigned_invoices_info.date,delivery_person_id,invoice_id,sales.invoice_number')
        ->from('assigned_invoices_info')
        ->join('sales','sales.id=assigned_invoices_info.invoice_id')
        ->where(array('delivery_person_id' => $delivery_person_id,'assigned_invoices_info.date'=>$date));*/
         $q = $this->db->get_where('assigned_invoices_info',array('invoice_id' => $sale_id));
        if ($q->num_rows() > 0) {
            return true;
        }
        return FALSE;
    }
}