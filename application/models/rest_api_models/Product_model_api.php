<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model_api extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getProducts($company_id)
    {
        $q = $this->db->get_where('products',array('company_id'=>$company_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getSubCategories($company_id) {
        //$this->db->select('id as id, name as text')
          //  ->where('parent_id', $parent_id)->order_by('name');
        $q = $this->db->get_where("categories",array('company_id'=>$company_id,'parent_id'=>0));
        if ($q->num_rows() > 0) {
            $option='';
            foreach (($q->result()) as $row) {
                $data[] = $row;
                //   $option .=  '<option value="'.$row->id.'">'.$row->text.'</option>';
            }
            return $data;
        }//else return  '<option>No category found</option>';
        return false;
    }

    public function getSYNCEDProductsList($company_id, $lastUpdatedDate)
    {

       // print_r($lastUpdatedDate);die;
        //get products
        if($lastUpdatedDate != ""){
            $query = " SELECT * FROM lw_products WHERE company_id = ". $company_id ." AND last_updated_date >= '".$lastUpdatedDate."'";

        }else {
            $query = "SELECT * FROM lw_products WHERE company_id = ". $company_id;
        }

        $result = $this->db->query($query);

        if ($result->num_rows() > 0) {
            foreach (($result->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }else{
            return false;
        }
    }

}
?>