<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Products_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAllProducts()
    {
        if($_SESSION['usertype']!='super admin')
        {
            $q = $this->db->get_where('products',array('company_id'=>$_SESSION['company_id']));
        }
        else
        {
            $q = $this->db->get('products');
        }
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getItemCode(){
        $this->db->select('*')
            ->order_by('id','desc')
            ->limit(1);
        $q=$this->db->get('lw_products');
        // die($q->num_rows());
        if($q->num_rows() > 0){
            return $q->row()->item_code;
        }else{
            $data='0';
            return $data;
        }
    }

    public function addProduct($data,$items,$photos)
    {
        $this->db->where('company_id', $_SESSION['company_id']);
        $count=$this->db->count_all_results('products');
       /* $this->db->select('no_of_products')
        ->from('plan')
        ->join('company','company.plan=plan.id')
        ->where('company.id',$_SESSION['company_id']);
        $row=$this->db->get();
        if($row->num_rows()>0){*/
        $company =$this->company_model->getCompanyDetailById($_SESSION['company_id']);
        if (($company['no_of_products'] > $count) || ($company['no_of_products'] == 0))
        {
            if ($this->db->insert('products', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$products,Utils_model::$add)) {
            $product_id = $this->db->insert_id();
            //   print_r($data);
            if ($items) {
                foreach ($items as $item) {
                    $item['product_id'] = $product_id;
                    $this->db->insert('combo_items', $item);
                }
            }

           // $tax_rate = $this->site->getTaxRateByID($data['tax_rate']);


            if ($photos) {
                foreach ($photos as $photo) {
                    $this->db->insert('product_photos', array('product_id' => $product_id, 'photo' => $photo));
                }
            }

            }
            return true;
            
        }
        else
        {
            $this->session->set_flashdata('error', "You can not add more products. To add more more products please contact with owner.");
            return FALSE;
        }

        /*}*/
        

    }

    public function updateProduct($id, $data, $items,$photos)
    {
        if ($this->db->update('products', $data, array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$products,Utils_model::$update)) {

            if ($items) {
                $this->db->delete('combo_items', array('product_id' => $id));
                foreach ($items as $item) {
                    $item['product_id'] = $id;
                    $this->db->insert('combo_items', $item);
                }
            }

        //    $tax_rate = $this->site->getTaxRateByID($data['tax_rate']);




            if ($photos) {
                foreach ($photos as $photo) {
                    $this->db->insert('product_photos', array('product_id' => $id, 'photo' => $photo));
                }
            }



          //  $this->site->syncQuantity(NULL, NULL, NULL, $id);
            return true;
        } else {
            return false;
        }
    }

    public function getProductComboItems($pid)
    {
        $this->db->select($this->db->dbprefix('products') . '.id as id, ' . $this->db->dbprefix('products') . '.code as code, ' . $this->db->dbprefix('combo_items') . '.quantity as qty, ' . $this->db->dbprefix('products') . '.name as name, ' . $this->db->dbprefix('combo_items') . '.unit_price as price')->join('products', 'products.code=combo_items.item_code', 'left')->group_by('combo_items.id');
        $q = $this->db->get_where('combo_items', array('product_id' => $pid));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }

            return $data;
        }
        return FALSE;
    }

    public function getProductById($id){
        $q = $this->db->get_where('products',array('id'=>$id));
        if ($q->num_rows() > 0) {

            return $q->row();
        }
        return FALSE;
    }

    public function delete($id){
        $this->db->select('*');
        $this->db->from('sale_items');
        $this->db->join('sales','sales.id=sale_items.sale_id');
        $this->db->where('sales.company_id',$_SESSION['company_id']);
        $this->db->where('sale_items.product_id',$id);
             $q = $this->db->get();
        //$q = $this->db->get_where('sale_items',array('product_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete product,because it assigned to sale items";//First delete child record from customer
            return false;
        }else
        {
        if($this->db->delete('products',array('id'=>$id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$products,Utils_model::$delete)){
            $_SESSION['success']="Product deleted successfully.";
            return true;
        }else{
            return false;
        }
        }

    }

    public function getSubCategories($parent_id) {
        $this->db->select('id as id, name as text')
            ->where('parent_id', $parent_id)->order_by('name');
        $q = $this->db->get_where("categories",array('company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            $option='';
            foreach (($q->result()) as $row) {
                $data[] = $row;
             //   $option .=  '<option value="'.$row->id.'">'.$row->text.'</option>';
            }
            return $data;
        }//else return  '<option>No category found</option>';
        return FALSE;
    }

    public function getbrands($manufacturer_id) {
        $this->db->select('id as id, name')
            ->where('manufacturer_id', $manufacturer_id)->order_by('name');
        $q = $this->db->get_where("brands",array('company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getProductGroupList($category_id,$subcategory_id) {
        $array = array('category_id' => $category_id, 'subcategory_id' => $subcategory_id,'company_id'=>$_SESSION['company_id']);
        $this->db->select('id as id, group_name as text')
            ->where($array)->order_by('group_name');
        $q = $this->db->get("product_groups");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }else{
            return false;
        }

    }
    public function add_manufacturer($name){

        /*$sql=$this->db->get_where('manufacturer',array('name'=>$name,'company_id'=>$_SESSION['company_id']))->row();*/
        $q = $this->db->get_where('manufacturer', array('name'=>$name,'company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
        /*if($sql>0){*/
            return false;
        }else{
            if($this->db->insert('manufacturer',array('name'=>$name,'company_id'=>$_SESSION['company_id']))){
                $id=$this->db->insert_id();
                return $id;
            }
        }
    }
    public  function getUnitById($unit){
        if($_SESSION['usertype']!='super admin')
        $sql=$this->db->get_where('units',array('id'=>$unit,'company_id'=>$_SESSION['company_id']))->row();
        else
            $sql=$this->db->get_where('units',array('id'=>$unit))->row();
        if(count($sql) >0){
            return $sql->name;
        }else{
            return false;
        }
    }

    public function get_gst_autopopulate($term, $gsttype, $srcby)
    {
//echo $term.', '.$gsttype.', '.$srcby;die();

        $values = array();
        if ($gsttype == 'goods') {


            if ($srcby == 'hsn') {

                $q = $this->db->query('select plain_hsn_code as srccol from lw_gst_goods_rates where plain_hsn_code like \'%'.$term.'%\' ', $values);


            }
            else{
                $q = $this->db->query('select name_of_commodity as srccol from lw_gst_goods_rates where name_of_commodity like \'%'.$term.'%\' ', $values);

            }


        } else
        {


            if ($srcby == 'sac') {
                $q = $this->db->query('select sac_code as srccol from lw_gst_services_rates where sac_code like \'%'.$term.'%\' ', $values);

            }
            else{
                $q = $this->db->query('select description as srccol from lw_gst_services_rates where description like \'%'.$term.'%\' ', $values);

            }


        }
//        echo $this->db->last_query();die();

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row->srccol;
            }
            return json_encode($data);
        }else {
            $data[] = 'No record found';
            return json_encode($data);
        }

    }

    public function get_gst_Rate($term,  $srcby){
        $values = array();

        if ($srcby == 'hsn') {

            $q = $this->db->query('select gst_rate,plain_hsn_code,name_of_commodity from '.$this->db->dbprefix.'gst_goods_rates where plain_hsn_code like \'%'.$term.'%\' ', $values);


        }
        else if ($srcby == 'goodsname'){
            $q = $this->db->query('select gst_rate,plain_hsn_code,name_of_commodity from '.$this->db->dbprefix.'gst_goods_rates where name_of_commodity like \'%'.$term.'%\' ', $values);


        }
        elseif($srcby == 'sac'){
            $q = $this->db->query('SELECT gst_rate ,description as name_of_commodity,sac_code as plain_hsn_code FROM '.$this->db->dbprefix.'gst_services_rates WHERE sac_code LIKE \'%' . $term .'%\' ORDER BY id ASC', $values);

        }
        else{
            $q = $this->db->query('SELECT gst_rate ,description as name_of_commodity,sac_code as plain_hsn_code FROM '.$this->db->dbprefix.'gst_services_rates WHERE description LIKE \'%' . $term .'%\' ORDER BY id ASC', $values);

        }

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {

                $data['code'] = $row->plain_hsn_code;
                $data['name'] = $row->name_of_commodity;
                $data['rate'] = $row->gst_rate;
            }
            return json_encode($data);
        }
        $data['code']='No code found';
        $data['name']='No name found';
        $data['rate']='No rate found';
        return json_encode($data);
    }

    public function getProductNames($term, $limit = 5)
    {
        $this->db->select('' . $this->db->dbprefix('products') . '.id, code, ' . $this->db->dbprefix('products') . '.name as name, ' . $this->db->dbprefix('products') . '.price as price')
            ->where("type != 'combo' AND "
                . "(" . $this->db->dbprefix('products') . ".name LIKE '%" . $term . "%' OR code LIKE '%" . $term . "%' OR
                concat(" . $this->db->dbprefix('products') . ".name, ' (', code, ')') LIKE '%" . $term . "%')")
            ->group_by('products.id')->limit($limit);
        $q = $this->db->get('products');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return false;
    }
    public function getProductByCode($itemcode) //import csv testing
    {
        $q = $this->db->get_where('products', array('item_code' => $itemcode,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }else{ return FALSE;}

    }

    public function getCategoryByCode($code,$parent_id)
    {
        $q = $this->db->get_where('categories', array('name' => $code,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            $this->db->insert('categories',array('name' => strtoupper($code),'parent_id'=>$parent_id,'company_id'=>$_SESSION['company_id']));
            $insert_id = $this->db->insert_id();

            return  $insert_id;
        }
        // return FALSE;
    }


    public function getUnitByCode($code)
    {
        if(!empty($code))
        {
            $q = $this->db->get_where("units", array('code' => $code,'name'=>$code,'company_id'=>$_SESSION['company_id']), 1);

            if ($q->num_rows() > 0) {
                return $q->row()->id;
            }else{
                $this->db->insert("units",array('code' => strtoupper($code),'name'=>strtoupper($code),'company_id'=>$_SESSION['company_id']));
                $insert_id = $this->db->insert_id();
                // die($this->db->insert_id());
                return  $insert_id;
                // die($insert_id);
            }
        }
         return FALSE;
    }

    public function getUnitByCodeForCompany($code,$company)
    {
        if(!empty($code))
        {
            $q = $this->db->get_where("units", array('code' => $code,'name'=>$code,'company_id'=>$company), 1);

            if ($q->num_rows() > 0) {
                return $q->row()->id;
            }else{
                $this->db->insert("units",array('code' => strtoupper($code),'name'=>strtoupper($code),'company_id'=>$company));
                $insert_id = $this->db->insert_id();
                // die($this->db->insert_id());
                return  $insert_id;
                // die($insert_id);
            }
        }
         return FALSE;
    }
    public function getUnitsByBUID($base_unit)
    {
        $this->db->where('id', $base_unit)->or_where('base_unit', $base_unit)
            ->where('company_id',$_SESSION['company_id'])
            ->group_by('id')->order_by('id asc');
        $q = $this->db->get("units");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getManufacturerByName($name)
    {
        $q = $this->db->get_where('manufacturer', array('name' => $name,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            $this->db->insert('manufacturer', array('name' => strtoupper($name),'company_id'=>$_SESSION['company_id']));
            $insert_id = $this->db->insert_id();

            return  $insert_id;
        }
        // return FALSE;
    }

    public function getBrandByName($name,$manufacturer_id)
    {
        $q = $this->db->get_where('brands', array('name' => $name,'manufacturer_id'=>$manufacturer_id,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            $this->db->insert('brands', array('name' => strtoupper($name),'manufacturer_id'=>$manufacturer_id,'company_id'=>$_SESSION['company_id']));
            $insert_id = $this->db->insert_id();

            return  $insert_id;
        }
        // return FALSE;
    }

    public function getGroupByName($name,$cat,$subcat)
    {
        $q = $this->db->get_where('product_groups', array('group_name' => $name,'category_id'=>$cat,'subcategory_id'=>$subcat,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            $this->db->insert('product_groups', array('group_name' => strtoupper($name),'category_id'=>$cat,'subcategory_id'=>$subcat,'company_id'=>$_SESSION['company_id']));
            $insert_id = $this->db->insert_id();

            return  $insert_id;
        }
        // return FALSE;
    }

    public function add_products($products = array())
    {

        if (!empty($products)) {
            foreach ($products as $product) {
              $sql= $this->db->get_where('products',array('item_code'=>$product['item_code'],'code'=>$product['code']));
                if($sql->num_rows()>0){
                   $this->db->where('item_code',$product['item_code']);
                   $this->db->update('products',$product);
                }else {
                    $this->db->insert('products', $product);
                }

            }
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$products,Utils_model::$import);
            return true;
        }
        return false;
    }

    public function getProductDetail($id)
    {
        $this->db->select($this->db->dbprefix('products') . '.*, ' . $this->db->dbprefix('tax_rates') . '.name as tax_rate_name, '.$this->db->dbprefix('tax_rates') . '.code as tax_rate_code, c.code as category_code, sc.code as subcategory_code', FALSE)
            ->join('tax_rates', 'tax_rates.id=products.tax_rate', 'left')
            ->join('categories c', 'c.id=products.category_id', 'left')
            ->join('categories sc', 'sc.id=products.subcategory_id', 'left');
        $q = $this->db->get_where('products', array('products.id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    public function getBrandByID($id)
    {
        $q = $this->db->get_where('brands', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->name;
        }
        return FALSE;
    }

    public function getAllProductsByCompany($company_id)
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

    public function getCategoryByID($id)
    {
        $q = $this->db->get_where('categories', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->name;
        }
        return FALSE;
    }
    public function getProductGroupByID($id)
    {
        $q = $this->db->get_where('product_groups', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->group_name;
        }
        return FALSE;
    }
    public function getmanufacturerByID($id)
    {
        $q = $this->db->get_where('manufacturer', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->name;
        }
        return FALSE;
    }
    public function getUnitsByID($base_unit)
    {
        $this->db->where('id', $base_unit)->or_where('base_unit', $base_unit)
            ->where('company_id',$_SESSION['company_id'])
            ->group_by('id')->order_by('id asc');
        $q = $this->db->get("units");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data= $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCategoryByOnlyCode($code)
    {
        $q = $this->db->get_where('categories', array('code' => $code), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function addBrand($name,$manufacturer){
        $q = $this->db->get_where('brands', array('name'=>$name,'manufacturer_id'=>$manufacturer,'company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            return false;
        }else{
            if($this->db->insert('brands',array('name'=>$name,'manufacturer_id'=>$manufacturer,'company_id'=>$_SESSION['company_id']))){
                $id=$this->db->insert_id();
                return $id;
            }
        }
    }

     public function addCategory($name,$parent_id){
        $q = $this->db->get_where('categories', array('name'=>$name,'parent_id'=>$parent_id,'company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            return false;
        }else{
            if($this->db->insert('categories',array('name'=>$name,'parent_id'=>$parent_id,'company_id'=>$_SESSION['company_id']))){
                $id=$this->db->insert_id();
                return $id;
            }
        }
    }

}