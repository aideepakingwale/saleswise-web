<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Company_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAllState()
    {
        $q = $this->db->get('states');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getStateById($id){
        $sql=$this->db->get_where('states',array('tinnumber'=>$id));
        if($sql->num_rows()>0){

            return $sql->row()->statename;
        }
        return false;

    }
    public function getAllCompanies()
    {
        $q = $this->db->get('company');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    } 

    public function add_company($data){
        if($this->db->insert('company',$data)){
            return true;
        }
    }

    public function edit_company($data,$id){
        $this->db->where('id',$id);
        $rows=$this->db->update('company',$data);
         if($rows){
            return true;
        }else{
            return FALSE;
        }
    }
    public function deleteCompanyData($tablename,$company_id)
    {
        if($this->db->delete($tablename,array('company_id'=>$company_id)))
        {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$company_management,Utils_model::$delete);
            return true;
        }
        else
            return false;
    }

    public function delete($id){
            if($rows=$this->db->delete('company',array('id'=>$id))){
                $this->deleteCompanyData('bit',$id);
                $this->deleteCompanyData('brands',$id);
                $this->deleteCompanyData('categories',$id);
                $this->deleteCompanyData('customers',$id);
                $this->deleteCompanyData('customer_groups',$id);
                $this->deleteCompanyData('manufacturer',$id);
                $this->deleteCompanyData('payments',$id);
                $this->deleteCompanyData('products',$id);
                $this->deleteCompanyData('product_groups',$id);
                $this->deleteCompanyData('sales',$id);
                $this->deleteCompanyData('units',$id);
                $this->deleteCompanyData('users',$id);
                $this->deleteCompanyData('expense_categories',$id);
                $this->deleteCompanyData('free_sample_products',$id);
                $_SESSION['success']="Company details deleted successfully.";
                return true;
            }else{
                $_SESSION['error']="Company details not deleted.";
                return FALSE;
            }
        
    }
     public function getCompanyDetailById($id)
    {
        $q = $this->db->get_where('company',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function update_apk($data)
    {
        $q = $this->db->get('settings');
        if ($q->num_rows() > 0) {
            if ($this->db->update('settings', $data)) {
                return true;
            }
        }
        else
        {
            $this->db->insert('settings',$data);
            return true;
        }        
    }

    public function getlink()
    {
        $q = $this->db->get('settings');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
   
}