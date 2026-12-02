<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Marketing_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_unit()
    {
        $q = $this->db->get_where('units',array('company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function addProductDetails($data){
        $q = $this->db->get_where('free_sample_products',$data);
        if ($q->num_rows() > 0) {
            $_SESSION['error'] = "Sample product already exists";
            return false;
        }else
        {
            if($this->db->insert('free_sample_products',$data) && $aid =$this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$free_sample_products,Utils_model::$add)){
                return true;
            }
        }
    }    
    public function getAllMaterial()
    {
        $this->db->select('free_sample_products.id,free_sample_products.name,units.name as unit_name,category,description,image')
        ->from('lw_free_sample_products')
        ->join('units','units.id=free_sample_products.unit_id')
        ->where('free_sample_products.company_id',$_SESSION['company_id']);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    } 

    public function getProductDetailsById($id)
    {
        $q = $this->db->get_where('free_sample_products',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function editProductDetail($data,$id){
        $this->db->where('id',$id);
        $rows=$this->db->update('free_sample_products',$data);
         if($rows){
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$free_sample_products,Utils_model::$update);
            return true;
        }else{
            return FALSE;
        }
    }

    public function delete($id){
       $q = $this->db->get_where('stock',array('product_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete product,because it assigned to stock";//
            return false;
        }else
        {
            $q = $this->db->get_where('stock_distribution',array('material_id'=>$id));
            if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete product,because it assigned to distribution";//
            return false;
            }
            elseif($rows=$this->db->delete('free_sample_products',array('id'=>$id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$free_sample_products,Utils_model::$delete)){
                $_SESSION['success']="Product deleted successfully.";
                return true;
            }else{
                $_SESSION['error']="Product not deleted.";
                return FALSE;
            }
        }
    }
    public function getSampleProduct()
    {
        $q = $this->db->get_where('free_sample_products', array('company_id' => $_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function addStock()
    {
        $date = date('Y-m-d',strtotime($_POST['date']));
        $salesman_id = $_POST['salesman'];
        $this->db->delete('stock',array('date'=>$date,'salesman_id'=>$salesman_id));
        $i = sizeof($_POST['product1']);
        for ($r = 0; $r < $i; $r++) {
            $product_id = $_POST['product1'][$r];
            $quantity = $_POST['quantity'][$r];
            $product_name = $_POST['product_name'][$r];
            $date = date('Y-m-d',strtotime($_POST['date']));
            $salesman_id = $_POST['salesman'];                
            $data1 = array(
                'date'=> $date,
                'salesman_id' => $salesman_id,
                'product_id' => $product_id,
                'product_name' => $product_name,
                'quantity' => $quantity,
                'company_id' => $_SESSION['company_id'],
            );
            $this->db->insert('stock',$data1);
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$distribution_stock,Utils_model::$add);            
            }
            return true;        
    }

    public function getAllStockData()
    {
         $this->db->select('stock.id,stock.date,users.fname,users.lname,stock.product_name,stock.quantity')
        ->from('stock')
        ->join('users','users.id=stock.salesman_id')
        ->where('stock.company_id',$_SESSION['company_id'])
        ->order_by('stock.date','desc');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    } 

     public function getStockDetailsById($id)
    {
        $q = $this->db->get_where('stock',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    function getStockDataByDateAndSalesman($salesman_id,$date)
    {
        $q = $this->db->get_where('stock',array('salesman_id' => $salesman_id,'date'=>$date));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

     public function edit_stock($data,$id){
        $this->db->where('id',$id);
        $rows=$this->db->update('stock',$data);
         if($rows){
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$distribution_stock,Utils_model::$update);;
            return true;
        }else{
            return FALSE;
        }
    }

    public function delete_stock($id){
        if($rows=$this->db->delete('stock',array('id'=>$id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$distribution_stock,Utils_model::$delete)){
            $_SESSION['success']="Stock deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="Stock details not deleted.";
            return FALSE;
        }
        
    }

    public function getAllDistributionInformation()
    {
        $this->db->select('stock_distribution.id,stock_distribution.date,users.fname,users.lname,free_sample_products.name,stock_distribution.quantity,customers.business_name')
        ->from('stock_distribution')
        ->join('users','users.id=stock_distribution.salesman_id')
        ->join('customers','customers.id=stock_distribution.customer_id')
        ->join('free_sample_products','free_sample_products.id=stock_distribution.material_id')
        ->where('users.company_id',$_SESSION['company_id']);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    

    public function checkMarketingMaterial($name,$unit)
    {
        
        $q = $this->db->get_where('free_sample_products',array('company_id'=>$_SESSION['company_id'],'name'=>$name,'category'=>'Marketing','unit_id'=>$unit));
        if ($q->num_rows() > 0) {
           
           return FALSE;
        }
        else
        {
            $data=array(
            'category'=>'Marketing',
            'name'=>$name,
            'company_id'=>$_SESSION['company_id'],
            'unit_id'=>$unit

             );
           if($this->db->insert('free_sample_products',$data) && $aid =$this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$free_sample_products,Utils_model::$add)){
                return true;
            }
        }
        
    }

    public function checkMarketingMaterialByCompany($name,$unit,$company)
    {
        
        $q = $this->db->get_where('free_sample_products',array('company_id'=>$company,'name'=>$name,'category'=>'Marketing','unit_id'=>$unit));
        if ($q->num_rows() > 0) {
           
           return FALSE;
        }
        else
        {
            $data=array(
            'category'=>'Marketing',
            'name'=>$name,
            'company_id'=>$company,
            'unit_id'=>$unit

             );
           if($this->db->insert('free_sample_products',$data) && $aid =$this->utils_model->addAuditInformation($_SESSION['user_id'],$company,Utils_model::$free_sample_products,Utils_model::$add)){
                return true;
            }
        }
        
    }  
    


    
}