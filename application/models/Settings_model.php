<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }


    public function getAllManufacturers()
    { 
        if (!isset($_SESSION['usertype']))
            redirect('login');
        if($_SESSION['usertype']!='super admin')
        {
            $q = $this->db->get_where('manufacturer',array('company_id'=>$_SESSION['company_id']));
        }
        else
        {
            $q = $this->db->get('manufacturer');
        }
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllBrands()
    {
        if($_SESSION['usertype']!='super admin')
        {
        $this->db->select('lw_brands.*,lw_manufacturer.name as mname')
            ->from('lw_brands')
            ->join('lw_manufacturer', 'lw_manufacturer.id=lw_brands.manufacturer_id', 'left')
            ->where('lw_brands.company_id',$_SESSION['company_id']);
        }else
        {
            $this->db->select('lw_brands.*,lw_manufacturer.name as mname')
            ->from('lw_brands')
            ->join('lw_manufacturer', 'lw_manufacturer.id=lw_brands.manufacturer_id', 'left');
        }
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCategories()
    {
        if($_SESSION['usertype']!='super admin')
        {
            $this->db->where('parent_id ', NULL)->or_where('parent_id', 0)->order_by('name');
            $this->db->where('company_id',$_SESSION['company_id']);
        }
        else
        {
            $this->db->where('parent_id ',NULL)->or_where('parent_id', 0)->order_by('name');
        }
        $q = $this->db->get("categories");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getAllCategories()
    {
        if($_SESSION['usertype']!='super admin')
        {
            $this->db->where('company_id',$_SESSION['company_id']);
            $q = $this->db->get("lw_categories");
        }
        else
        {
            $q = $this->db->get("lw_categories");
        }
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getParentCategories()
    {
        if($_SESSION['usertype']!='super admin')
        {
        $this->db->where('parent_id ', NULL)->or_where('parent_id', 0);
        $this->db->where('company_id',$_SESSION['company_id']);
    }else
    {
        $this->db->where('parent_id =', NULL)->or_where('parent_id', 0);
    }
        $q = $this->db->get("lw_categories");
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getAllUnits()
    {
        if($_SESSION['usertype']!='super admin')
        {
        $this->db->select("units.id as id, units.name, b.name as base_unit", FALSE)
            ->from("units")
            ->join("units b", 'b.id=units.base_unit', 'left')
            ->group_by('units.id')
        ->where(array('units.company_id'=>$_SESSION['company_id']));
        }else{
            $this->db->select("units.id as id, units.name, b.name as base_unit", FALSE)
            ->from("units")
            ->join("units b", 'b.id=units.base_unit', 'left')
            ->group_by('units.id');
        } 

        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getAllCustomerGroup()
    {
        if($_SESSION['usertype']!='super admin')
        {
            $q = $this->db->get_where('lw_customer_groups',array('company_id'=>$_SESSION['company_id']));
        }
        else
        {
            $q = $this->db->get('lw_customer_groups');
        }
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function addCustomerGroup($data)
    {
        $q=$this->db->get_where('customer_groups',$data);
        if($q->num_rows()>0){
            $_SESSION['error'] = "Customer group is already exists";
            return false;
        }else{


        if ($this->db->insert('lw_customer_groups', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$customer_group,Utils_model::$add)) {
            $_SESSION['success'] = "Customer group added successfully";
            return true;
        } else {
            $_SESSION['error'] = "Customer group not added";
            return false;
        }
        }
    }

    public function getCustomerGroupDataById($id)
    {
        $q = $this->db->get_where('lw_customer_groups', array('id' => $id));
        if ($q->num_rows() > 0) {

            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo ' <h4 class="modal-title">Edit Customer Group</h4>';

            echo '</div>';
            echo '<form role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_customer_group">';
            echo '<div class="modal-body">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '">';
            echo ' <input type="text" name="name" class="form-control" id="name" value="' . $q->row()->name . '" required>';
            echo ' </div>';
            echo '<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Customer Group</button>';
            echo '</div>';
            echo '</form>';
        }
        // return FALSE;
    }

    public function editCustomerGroup($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('lw_customer_groups', $data);
        if ($row) {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$customer_group,Utils_model::$update);
            $_SESSION['success'] = "Customer group updated successfully";
            return true;
        } else {
            $_SESSION['error'] = "Customer group not updated";
            return false;
        }
    }

    public function deleteCustomerGroup($id)
    {
        $q = $this->db->get_where('customers',array('customer_group_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete customer group,because it assigned to customer";//First delete child record from customer
            return false;
        }else
        {
            if ($this->db->delete('lw_customer_groups', array('id' => $id))) {
                $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$customer_group,Utils_model::$delete);
                $_SESSION['success'] = "Customer group deleted successfully";
                return true;
            } else {
                $_SESSION['error'] = "Customer group not deleted";
                return false;
            }
        }
    }

    public function getAllProductGroups()
    {
        if($_SESSION['usertype']!='super admin')
        {
        $this->db->select("product_groups.id as id,group_name, categories.name,p1.name as subcategory,", FALSE)
            ->from("product_groups")
            ->join("categories ", 'category_id=categories.id', 'left')
            ->join("categories p1", 'p1.id=subcategory_id', 'left')
            ->where('product_groups.company_id',$_SESSION['company_id']);

        }else
        {
            $this->db->select("product_groups.id as id,group_name, categories.name,p1.name as subcategory,", FALSE)
            ->from("product_groups")
            ->join("categories ", 'category_id=categories.id', 'left')
            ->join("categories p1", 'p1.id=subcategory_id', 'left');
        }
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function addManufacturer($data)
    {
        $q = $this->db->get_where('manufacturer',$data);
        if ($q->num_rows() > 0) {
            $_SESSION['error'] = "Manufacturer already exists";
            return false;}else{

            if ($this->db->insert('manufacturer', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$manufacturer,Utils_model::$add)) {
                $product_id = $this->db->insert_id();
                $_SESSION['success'] = "Manufacturer added successfully";
                return true;
            }else{
                $_SESSION['error'] = "Manufacturer not added";
                return false;
            }
        }



    }
    public function getManufacturer($id)
    {
        $q = $this->db->get_where('manufacturer', array('id' => $id));
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return false;
    }

    public function getManufacturerById($id)
    {
        $q = $this->db->get_where('manufacturer', array('id' => $id));
        if ($q->num_rows() > 0) {

            // return $row->row();
            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo ' <h4 class="modal-title">Edit Manufacturer</h4>';

            echo '</div>';
            echo ' <form role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_manufacturer">';
            echo '<div class="modal-body">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '" required>';
            echo ' <input type="text" name="name" class="form-control" id="name" value="' . $q->row()->name . '" required>';
            echo ' </div>';


            echo ' </div>';


            echo ' <div class="modal-footer">';


            echo ' <button type="submit" name="manufacturer" class="btn btn-default btn btn-primary" >Edit Manufacturer</button>';
            echo '</div>';
            echo '</form>';
        }
        // return FALSE;
    }

    public function editManufacturer($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('lw_manufacturer', $data);
        if ($row) {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$manufacturer,Utils_model::$update);
            $_SESSION['success'] = "Manufacturer Updated successfully";
            return true;
        } else {
            $_SESSION['error'] = "Manufacturer not Updated";
            return false;
        }


    }

    public function deleteManufacturer($id)
    {
        $q = $this->db->get_where('products',array('manufacturer'=>$id));
        
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete manufacturer,because it assigned to product";
            return false;
        }
        elseif($q->num_rows() ==0)
        {
            $q = $this->db->get_where('brands',array('manufacturer_id'=>$id));
            if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete manufacturer,because it assigned to brand";
            return false;
            }elseif ($this->db->delete('lw_manufacturer', array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$manufacturer,Utils_model::$delete)) {
            $_SESSION['success'] = "Manufacturer deleted successfully";
            return true;
            }else {
            $_SESSION['error'] = "Manufacturer not deleted";
            return false;
            }
        }
    }

    public function addBrand($data)
    {
        $q=$this->db->get_where('brands',$data);
        if($q->num_rows()>0){
            $_SESSION['error'] = "Brand already exists";
            return false;
        }else {
            if ($this->db->insert('brands', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$brand,Utils_model::$add)) {
                $id = $this->db->insert_id();
                $_SESSION['success'] = "Brand added successfully";
                return true;
            } else {
                $_SESSION['error'] = "Brand not added";
                return false;
            }
        }

    }
    public function getBrands($id)
    {
        $this->db->select('brands.*,manufacturer.name as mname')
            ->join('manufacturer','manufacturer.id=brands.manufacturer_id','left');
        $q = $this->db->get_where('brands', array('brands.id' => $id));
        // $manuf = $this->db->get_where('lw_manufacturer',array('id'=>$q->row()->manufacturer_id));
      //  $qry = $this->db->get('lw_manufacturer')->result();
        if ($q->num_rows() > 0) {
       return $q->row();
        }
        return false;
    }

    public function getBrandById($id)
    {
        $q = $this->db->get_where('lw_brands', array('id' => $id));
        // $manuf = $this->db->get_where('lw_manufacturer',array('id'=>$q->row()->manufacturer_id));
        $qry = $this->db->get_where('lw_manufacturer',array('company_id'=>$_SESSION['company_id']))->result();
        if ($q->num_rows() > 0) {

            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo ' <h4 class="modal-title">Edit Brand</h4>';

            echo '</div>';
            echo '<form role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_brand" enctype="multipart/form-data">';
            echo '<div class="modal-body">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '">';
            echo ' <input type="text" name="name" class="form-control" id="name" value="' . $q->row()->name . '" required>';
            echo ' </div>';

            /*echo '<div class="form-group">
                        <label class="control-label" for="name">Image </label>';
            echo '  <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >';
            echo $q->row()->image.' </div>';*/


            echo '<div class="form-group">
                        <label class="control-label" for="manufacturer">Manufacturer <span class="asterisk">*</span></label>
                            <select class="form-control" id="manufacturer" name="manufacturer" required>
                                <option value="">Select Manufacturer</option>';
            if (!empty($qry)) {
                foreach ($qry as $manufacturer) {
                    echo '<option value="' . $manufacturer->id . '"';
                    if ($manufacturer->id == $q->row()->manufacturer_id) {
                        echo "selected";
                    }
                    echo '>' . $manufacturer->name . '</option>';

                }
            }


            echo '</select>';

            echo '</div></div>';


            echo '<div class="modal-footer">';


            echo '<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Brand</button>';
            echo '</div>';
            echo '</form>';
        }
        //  return FALSE;
    }

    public function editBrand($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('lw_brands', $data);
        if ($row) {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$brand,Utils_model::$update);
            $_SESSION['success'] = "Brand Updated successfully";
            return true;
        } else {
            $_SESSION['error'] = "Brand not Updated";
            return false;
        }
    }

    public function deleteBrand($id)
    {
        $q = $this->db->get_where('products',array('brand'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete brand,because it assigned to product";
            return false;
        }
        else
        {
            if ($this->db->delete('lw_brands', array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$brand,Utils_model::$delete)) {
            $_SESSION['success'] = "Brand deleted successfully";
            return true;
            } else {
                $_SESSION['error'] = "Brand not deleted";
                return false;
            }
        }

    }

    public function addCategory($data)
    {
        $q=$this->db->get_where('categories',$data);
        if($q->num_rows()>0){
            $_SESSION['error']='Category already exists';
        }else {
            if ($this->db->insert('categories', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$category,Utils_model::$add)) {
                $id = $this->db->insert_id();
                $_SESSION['success'] = "Category added successfully";
                return true;
            } else {
                $_SESSION['error'] = "Category not added";
                return false;
            }
        }
    }


    public function getCategoryById($id)
    {
        if($_SESSION['usertype']!='super admin')
        {
            $q = $this->db->get_where('lw_categories', array('id' => $id));
            $this->db->where('parent_id', NULL)->or_where('parent_id', 0);
            $this->db->where('company_id',$_SESSION['company_id']);
        }else
        {
            $q = $this->db->get_where('lw_categories', array('id' => $id));
            $this->db->where('parent_id', NULL)->or_where('parent_id', 0);
        }
        $qry = $this->db->get("lw_categories")->result();
        //$qry = $this->db->get_where('lw_categories',array('parent_id'=>$q->row()->parent_id))->result();
        // $qry = $this->db->get('lw_categories');
        if ($q->num_rows() > 0) {


            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo ' <h4 class="modal-title">Edit Category</h4>';

            echo '</div>';
            echo '<form role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_category" enctype="multipart/form-data">';
            echo '<div class="modal-body">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '">';
            echo ' <input type="text" name="name" class="form-control" id="name" value="' . $q->row()->name . '" required>';
            echo ' </div>';
           /* echo ' <div class="form-group">
                        <label class="control-label" for="userfile">Image </label>
                        <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >'.$q->row()->image.'

                    </div>';*/

            echo '<div class="form-group">
                        <label class="control-label" for="manufacturer">Parent Category </label>
                            <select class="form-control" id="parent" name="parent" >
                                <option value="">Select Parent Category</option>';
            if (!empty($qry)) {
                foreach ($qry as $parent) {
                    echo '<option value="' . $parent->id . '"';
                    if ($parent->id == $q->row()->parent_id) {
                        echo "selected";
                    }
                    echo '>' . $parent->name . '</option>';

                }
            } else {

            }


            echo '</select>';

            echo '</div></div>';


            echo '<div class="modal-footer">';


            echo '<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Category</button>';
            echo '</div>';
            echo '</form>';
        }
        //   return FALSE;
    }


    public function editCategory($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('lw_categories', $data);
        if ($row) {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$category,Utils_model::$update);
            $_SESSION['success'] = "Category Updated successfully";
            return true;
        } else {
            $_SESSION['error'] = "Category not Updated";
            return false;
        }
    }

    public function deleteCategory($id)
    {
        $q = $this->db->get_where('products',array('category_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete category,because it assigned to product";
            return false;
        }
        else
        {
            $this->db->where('category_id', $id);
            $this->db->or_where('subcategory_id', $id);
            $query = $this->db->get('products');
            if ($query->num_rows() > 0) {
                $_SESSION['error']="You cant delete category,because it assigned to product groups";
                return false;
            }
            else
            {
                $sql = $this->db->get_where('lw_categories',array('parent_id'=>$id));
                if ($sql->num_rows() > 0) {
                     $_SESSION['error']="Delete first child category";
                    return false;
                }else
                {
                    if ($this->db->delete('lw_categories', array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$category,Utils_model::$delete)) {
                    $_SESSION['success'] = "Category deleted successfully";
                     return true;
                    } else {
                        $_SESSION['error'] = "Category not deleted";
                        return false;
                    }
                }
            }
        }

    }

    public function addUnit($data)
    {
        $q=$this->db->get_where('units',$data);
        if($q->num_rows()>0){
            $_SESSION['error'] = "Unit is already exists";
            return false;
        }else{


        if ($this->db->insert('lw_units', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$unit,Utils_model::$add)) {
            $id = $this->db->insert_id();
            $_SESSION['success'] = "Unit added successfully";
            return true;
        } else {
            $_SESSION['error'] = "Unit not added";
            return false;
        }
        }
    }

    public function getAllBaseUnits()
    {
        $q = $this->db->get_where("units", array('base_unit' => NULL,'company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getUnitById($id)
    {
        $q = $this->db->get_where('lw_units', array('id' => $id));
        $qry = $this->db->get_where("units", array('base_unit' => NULL,'company_id'=>$_SESSION['company_id']))->result();
        if ($q->num_rows() > 0) {

            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo ' <h4 class="modal-title">Edit Unit</h4>';

            echo '</div>';
            echo '<form id="update_ut" role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_unit">';
            echo '<div class="modal-body">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '">';
            echo ' <input type="text" name="name" class="form-control" id="name" value="' . $q->row()->name . '" required>';
            echo ' </div>';

            echo '<div class="form-group">
                        <label class="control-label" for="base_unit">Base Unit </label>
                            <select class="form-control" id="base_unit" name="base_unit">
                                <option value="">Select Base Unit</option>';
            if (!empty($qry)) {
                foreach ($qry as $base_unit) {
                    echo '<option value="' . $base_unit->id . '"';
                    if ($base_unit->id == $q->row()->base_unit) {
                        echo "selected";
                    }
                    echo '>' . $base_unit->name . '</option>';

                }
            }


            echo '</select>';

            echo '</div></div>';


            echo '<div class="modal-footer">';


            echo '<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Unit</button>';
            echo '</div>';
            echo '</form>';
        }
        // return FALSE;
    }

    public function editUnit($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('lw_units', $data);
        if ($row) {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$unit,Utils_model::$update);
            $_SESSION['success'] = "Unit Updated successfully";
            return true;
        } else {
            $_SESSION['error'] = "Unit not updated";
            return false;
        }
    }

    public function deleteUnit($id)
    {//echo $id;die;
        $q = $this->db->get_where('products',array('unit'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete unit,because it assigned to product";
            return false;
        }else
        {
        if ($this->db->delete('lw_units', array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$unit,Utils_model::$delete)) {
            $_SESSION['success'] = "Unit deleted successfully";
            return true;
        } else {
            $_SESSION['error'] = "Unit not deleted";
            return false;
        }
    }

    }

    public function addGroup($data)
    {
        $q=$this->db->get_where('product_groups',$data);
        if($q->num_rows()>0){
            $_SESSION['error'] = "Product Group already exists";
        }else {
            if ($this->db->insert('product_groups', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$product_group,Utils_model::$add)) {
                $id = $this->db->insert_id();
                $_SESSION['success'] = "Product Group added successfully";
                return true;
            } else {
                $_SESSION['error'] = "Product Group not added";
                return false;

            }
        }


    }


    public function getGroupById($id)
    {
        if($_SESSION['usertype']!='super admin')
        {
        $q = $this->db->get_where('lw_product_groups', array('id' => $id));
        $this->db->where('parent_id', NULL)->or_where('parent_id', 0)->order_by('name');
        $this->db->where('company_id',$_SESSION['company_id']);
    }else
    {
         $q = $this->db->get_where('lw_product_groups', array('id' => $id));
        $this->db->where('parent_id', NULL)->or_where('parent_id', 0)->order_by('name');
    }
        $qry = $this->db->get("lw_categories")->result();

        $this->db->select('id as id, name,parent_id')
            ->where('parent_id', $q->row()->category_id)->order_by('name');
        $sub = $this->db->get("lw_categories")->result();
       // if(count($sub)>0){$sub_id=$sub->id;$sub_name=$sub->name;}else{$sub_id='';$sub_name='';}
        if ($q->num_rows() > 0) {

            echo '<div class="modal-header">';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';
            echo ' <h4 class="modal-title">Edit Product Group</h4>';

            echo '</div>';
            echo '<form id="edit_grp" role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_product_group">';
            echo '<div class="modal-body">';
            echo '<div class="form-group">
                        <label class="control-label" for="base_unit">Category <span class="asterisk"> *</span></label>
                        <select class="form-control" id="category1" name="category1" required>
                            <option value="">Select Category</option>';
            if (!empty($qry)) {
                foreach ($qry as $categories) {
                    echo '<option value="' . $categories->id . '"';
                    if ($categories->id == $q->row()->category_id) {
                        echo "selected";
                    }
                    echo '>' . $categories->name . '</option>';

                }
            }


            echo '</select>';


            echo '</div>';

            echo '<div class="form-group">
    <label class="control-label" for="subcategory1">Sub Category </label>
    <select class="form-control" id="psc" name="subcategory1" >';
            if (!empty($sub)) {
                foreach ($sub as $subcategories) {
                    echo '<option value="' . $subcategories->id . '"';
                    if ($subcategories->id == $q->row()->subcategory_id) {
                        echo "selected";
                    }
                    echo '>' . $subcategories->name . '</option>';

                }
            }else{ echo '<option value="">No Subcategory</option>';
                }

            echo '</select>
                </div>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '">';
            echo '<div class="form-group">
                        <label class="control-label" for="group_name"> Group Name <span class="asterisk">*</span> </label>
           <input type="text" name="group_name" class="form-control" id="group_name" value="' . $q->row()->group_name . '" required>';
            echo ' </div>';


            echo '</div>';


            echo '<div class="modal-footer">';


            echo '<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Product Group</button>';
            echo '</div>';
            echo '</form>';

        }
        // return FALSE;
    }


    public function editGroup($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('lw_product_groups', $data);
        if ($row) {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$product_group,Utils_model::$update);
            $_SESSION['success'] = "Product Group Updated successfully";
            return true;
        } else {
            $_SESSION['error'] = "Product Group not Updated";
            return false;
        }
    }

    public function deleteGroup($id)
    {
        $q = $this->db->get_where('products',array('product_group_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete product group,because it assigned to product";
            return false;
        }
        else
        {
        if ($this->db->delete('lw_product_groups', array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$product_group,Utils_model::$delete)) {
            $_SESSION['success'] = "Product Group deleted successfully";
            return true;
        } else {
            $_SESSION['error'] = "Product Group not deleted";
            return false;
        }
    }

    }

    public function addManufacturers($data)
    {
        foreach ($data as $manuf) {
            $q = $this->db->get_where('manufacturer', $manuf);
            // echo $this->db->last_query();die();
            if ($q->num_rows() > 0) {

            } else {
                $this->db->insert('lw_manufacturer', $manuf);
            }
        }
        $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$manufacturer,Utils_model::$import);
        $_SESSION['success']='Manufacturer list added successfully.';
        return true;
    }

    public function addBrands($data)
    {
        foreach ($data as $brand) {
            $q = $this->db->get_where('brands', $brand);
            // echo $this->db->last_query();die();
            if ($q->num_rows() > 0) {

            } else {
                $this->db->insert('brands', $brand);
            }
        }
        $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$brand,Utils_model::$import);
        $_SESSION['success']='Brand list added successfully.';
        return true;

}

    public function getBrandByName($name,$manufacturer)
    {
        $q = $this->db->get_where('lw_brands', array('name' => $name,'manufacturer_id'=>$manufacturer,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }
    public function getManufacturerByName($manufacturer)
    {
        $q = $this->db->get_where('lw_manufacturer', array('name' => $manufacturer,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            if ($this->db->insert('lw_manufacturer', array('name' => $manufacturer,'company_id'=>$_SESSION['company_id']))) {
                return $this->db->insert_id();
            }
        }

    }

    public function addCategories($data)
    {
        foreach ($data as $cat) {
            $q = $this->db->get_where('categories', $cat);
            if ($q->num_rows() > 0) {
            } else {
                if ($this->db->insert('lw_categories', $cat)) {

                }
            }
        } 
        $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$category,Utils_model::$import);
        $_SESSION['success'] = "Category list added successfully";
        return true;
    }

    public function getCategoryByCode($code)
    {
        $q = $this->db->get_where('lw_categories', array('name' => $code,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }
        return FALSE;
    }

    public function addProductGroups($data)
    {
        foreach ($data as $group) {
            $q=$this->db->get_where('product_groups',$group);
            if($q->num_rows()>0){
                 $_SESSION['error'] = "Product group already exists";
                return false;
            }else {
                if ($this->db->insert('product_groups', $group)) {
                    return true;
                }
            }
        }
        $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$product_group,Utils_model::$import);
        $_SESSION['success'] = "Product Group list added successfully.";
        return true;
    }

    public function getCategoryNameByID($name)
    {
        $q = $this->db->get_where("lw_categories", array('name' => $name), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            if ($this->db->insert('lw_categories', array('name' => $name))) {
                return $this->db->insert_id();
            }
        }

    }

    public function getCategory($id)
    {

       $q = $this->db->get_where('categories', array('id' => $id));

        if ($q->num_rows() > 0) {
            return $q->row();

        }return false;
    }

    public function getUnit($id)
    {

       $qry = $this->db->get_where("units", array('id' => $id));
        if ($qry->num_rows() > 0) {
            return $qry->row();
        }
        return false;
    }

    public function getProductGroupById($id)
    {
        $q = $this->db->get_where('product_groups', array('id' => $id));

        if ($q->num_rows() > 0) {
            return $q->row();
        }
    }

    public function getAllOrders(){
        if($_SESSION['usertype']!='super admin')
        {
        $this->db->select('lw_sales.*,fname,lname')
            ->join('lw_users', 'lw_users.id=lw_sales.biller_id')
            ->where('lw_sales.company_id',$_SESSION['company_id'])
            ->order_by('id','desc');
        }
        else
        {
            $this->db->select('lw_sales.*,fname,lname')
            ->join('lw_users', 'lw_users.id=lw_sales.biller_id')
            ->order_by('id','desc');
        }
        $q = $this->db->get('lw_sales');

        if ($q->num_rows() > 0) {
            return $q->result();
        }
    }

    public function delete_order($id)
    {

        if ($this->db->delete('sales', array('id' => $id)) && $this->db->delete('sale_items', array('sale_id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],'placed_order_list','delete')) {
            $_SESSION['success'] = "Sale order deleted successfully";
            return true;
        } else {
            $_SESSION['error'] = "Sale order not deleted";
            return false;
        }

    }

    public function addPayment($data,$sale_data,$sale_id){
        if($row=$this->db->insert('payments',$data)){
            $sql=$this->db->get_where('sales',array('id'=>$sale_id))->row();

            $previous_paid=$sql->paid;
            $now_paying=$sale_data['paid'];
            $total_paid=($previous_paid+$now_paying);
            $this->db->where('id',$sale_id);
            $row=$this->db->update('sales',array('paid'=>$total_paid));
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$payment,Utils_model::$add);
            $_SESSION['success'] = "Payment details submitted successfully";
            return true;
        }else{
            $_SESSION['error'] = "Payment details not submitted";
            return true;
        }
    }

    public function getSaleId($id)
    {
        $q = $this->db->get_where('sales', array('id' => $id));
       // $q=$this->db->query("select pos_balance from lw_payments where sale_id='$id' order by id desc limit 0,1");
        // $manuf = $this->db->get_where('lw_manufacturer',array('id'=>$q->row()->manufacturer_id));
       // $qry = $this->db->get_where('lw_manufacturer',array('company_id'=>$_SESSION['company_id']))->result();
        if ($q->num_rows() > 0) {

           echo '<div class="modal-header">
                <h4 class="modal-title">Add Payment</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>

            </div>';
            echo '<form role="form" data-toggle="validator" method="post" action="'.base_url().'settings/add_payment" enctype="multipart/form-data">
                <div class="modal-body">
            Please fill in the information below. The field labels marked with * are required input fields.
                    <div class="form-group">';
                      echo  '<input type="hidden" name="sale_id" id="sale_id" class="form-control" value="'.$id.'" >';
                      echo  '<label class="control-label" for="name">date <span class="asterisk">*</span></label>';
                       echo '<input type="text" name="date" class="form-control" id="date" value="'. date("d-m-Y").'" required>';

                  echo  '</div>
                    <div class="form-group">
                        <label class="control-label" for="name">Amount <span class="asterisk">*</span></label>
                        <input type="text" name="amount" id="amount" class="form-control" value="'.($q->row()->grand_total-$q->row()->paid).'" >

                    </div>';
                   echo  '<div class="form-group">
                        <label class="control-label" for="name">Paying by <span class="asterisk">*</span></label>
                        <select class="form-control" id="paid_by" name="paid_by" required>
                            <option value="Cash">Cash</option>
                            <option value="Gift Card">Gift Card</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Other">Other</option>
                        </select>


                    </div>
                    <div class="form-group">
                        <label class="control-label" for="name">Attachment </label>
                       <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="note">Note </label>
                        <textarea type="text" name="note" id="note" class="form-control" ></textarea>

                    </div>
                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Payment</button>
                </div>
            </form>';


        }
        //  return FALSE;
    }

    public function getSalesItemById($id){
        $this->db->select('sale_items.*,products.case_size');
        $this->db->from('sale_items');
        $this->db->join('products','products.id=sale_items.product_id');
        $this->db->where('sale_id',$id);
        $sql=$this->db->get();
        //$sql=$this->db->get_where('sale_items',array('sale_id'=>$id));
        if($sql->num_rows()>0){
            foreach ($sql->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }return false;
    }

    public function getSales($id){
        $this->db->select("*,sales.id as sale_id,sales.status as delivery_status")
            ->from('sales')
            ->join('users','users.id=sales.biller_id')
            ->where('sales.id',$id);
            $sql=$this->db->get();
        if($sql->num_rows()>0){

            return $sql->row();
        }return false;
    }

    public function getBillerList(){
        $sql=$this->db->get_where('users',array('usertype'=>'sales person','company_id'=>$_SESSION['company_id']));
        if($sql->num_rows()>0){
            foreach ($sql->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }return false;
    }

    public function getCompanyByID($id) {

        $q = $this->db->get_where('company', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getCustomerGroupByID($id) {
        $q = $this->db->get_where('customer_groups', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

     public function getBitsByID($id) {
        $q = $this->db->get_where('bit', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getSalesdata($id){
        $this->db->select("a.*,b.*,c.item_code,b.cess_amt,d.name AS prod_unit", FALSE)
            ->from('sales a')
            ->join('sale_items b','b.sale_id=a.id')
            ->join('products c','c.id=b.product_id')
            ->join('units d','c.unit=d.id')
            ->where('a.id',$id);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCustomerdata($id){
         $this->db->select("customers.*, states.statename,bit.bit,bit.city")
            ->from("customers")
            ->join("states", "states.tinnumber=customers.state")
            ->join("bit", "bit.id=customers.bit_id",'left')
            ->where("customers.id",$id);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCompanydata($id){
        $q = $this->db->get_where('company',array('id'=>$id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getTaxdata($id){
        $this->db->select('SUM(subtotal) as item_tax,cgst_rate,sgst_rate,igst_rate,cess_rate,SUM(cgst_amt) as cgst_total,SUM(sgst_amt) as sgst_total,SUM(igst_amt) as igst_total,SUM(cess_amt) as cess_total,')
            ->from('sale_items')
            ->group_by('cgst_rate')
            ->where('sale_id',$id);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getStatus($id)
    {
        $q = $this->db->get_where('sales', array('id' => $id));
        if ($q->num_rows() > 0) {
            echo '<div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Order status of ';echo $q->row()->invoice_number;echo'</h4>
               
                </div>';
                  echo '<div class="modal-body">';
            echo '<form role="form" data-toggle="validator" method="post" action="'.base_url().'settings/changestatus" enctype="multipart/form-data">';
            echo  '<input type="hidden" name="sale_id" id="sale_id" class="form-control" value="'.$id.'" >';
          
            echo '<div class="row">';
            echo '<div class="col-md-6 col-md-offset-3">';
            echo '<div class="form-group"> <input type="radio" value="0" name="deliverystatus" class="radio-inline" ';if($q->row()->status==0) echo 'checked';echo '> Pending </div>';
            echo '<div class="form-group"> <input type="radio" value="2" name="deliverystatus" class="radio-inline" ';if($q->row()->status==2) echo 'checked';echo '> Confirmed </div>';
            echo '<div class="form-group"> <input type="radio" value="3" name="deliverystatus" class="radio-inline" ';if($q->row()->status==3) echo 'checked';echo '> Dispatched </div>';
            echo '<div class="form-group"> <input type="radio" value="1" name="deliverystatus" class="radio-inline" ';if($q->row()->status==1) echo 'checked';echo '> Delivered </div>';
            echo '<div class="form-group"> <input type="radio" value="4" name="deliverystatus" class="radio-inline" ';if($q->row()->status==4) echo 'checked';echo '> Cancel </div>';
            echo '</div></div><hr />';
            echo '<div class="row">
                    <div class="col-md-7 col-md-offset-3">
                        <div class="form-group">
                            <button type="submit" name="cancel" class="btn btn-default btn btn-primary" data-dismiss="modal">Cancel</button>
                        
                            <button type="submit" name="submit" class="btn btn-default btn btn-primary">Update</button>
                        </div>
                    </div>
                    </div>
                    </div>
                    </form>';


        }
        //  return FALSE;
    }

    public function addArea($data)
    {
        $q=$this->db->get_where('bit',$data);
        if($q->num_rows()>0){
            $_SESSION['error'] = "Area is already exists";
            return false;
        }else{
            $this->db->where('company_id', $_SESSION['company_id']);
            $count=$this->db->count_all_results('bit');
            /*$this->db->select('no_of_areas')
            ->from('plan')
            ->join('company','company.plan=plan.id')
            ->where('company.id',$data['company_id']);
            $row=$this->db->get();
            if($row->num_rows()>0){*/
            $company =$this->company_model->getCompanyDetailById($_SESSION['company_id']);
            if (($company['no_of_areas'] > $count) || ($company['no_of_areas'] == 0))
            {
                if ($this->db->insert('lw_bit', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$area,Utils_model::$add)) {
                $id = $this->db->insert_id();
                $_SESSION['success'] = "Area added successfully";
                return true;
                } 
            }
        else
        {
            $_SESSION['error']="You can not add more areas. To add more more areas please contact with owner.";
            return FALSE;
        }
        /*}
        else
        {
            $_SESSION['error']="Choose plan first";
            return FALSE;
        }*/
    }
    }       
        
    public function getAllAreas()
    {
        if($_SESSION['usertype']!='super admin')
        {
        $this->db->select("*", FALSE)
            ->from("lw_bit")
            ->where(array('lw_bit.company_id'=>$_SESSION['company_id']));
        }else
        {
             $this->db->select("*", FALSE)
            ->from("lw_bit");
        }
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAreaById($id)
    {
        $q = $this->db->get_where('lw_bit', array('id' => $id));
        if ($q->num_rows() > 0) {

            echo '<div class="modal-header">';
            echo ' <h4 class="modal-title">Edit Beat/Area</h4>';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';

            echo '</div>';
            echo '<form role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_area">';
            echo '<div class="modal-body">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">City <span class="asterisk">*</span></label>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '">';
            echo ' <input type="text" name="city" class="form-control" id="city" value="' . $q->row()->city . '" required>';
            echo ' </div>';

            echo '<div class="form-group">
                        <label class="control-label" for="base_unit">Bit/Area <span class="asterisk">*</span></label>';
            echo ' <input type="text" name="area" class="form-control" id="area" value="' . $q->row()->bit . '" required>';
            echo '</div>';


            echo '<div class="form-group">
                        <label class="control-label" for="name">Distributor Email <span class="asterisk">*</span></label>';
            echo ' <input type="email" name="distributor_email" class="form-control" id="distributor_email" value="' . $q->row()->distributor_email .'" required>';
            echo '</div>';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Day </label>';
            echo ' <input type="text" name="day" class="form-control" id="day" value="' . $q->row()->day .'">';
            echo '</div>';

            echo '</div>';
            echo '<div class="modal-footer">';
            echo '<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Beat/Area</button>';
            echo '</div>';
            echo '</form>';
            
        }
        // return FALSE;
    }
     public function editArea($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('lw_bit', $data);
        if ($row) {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$area,Utils_model::$update);
            $_SESSION['success'] = "Area Updated successfully";
            return true;
        } else {
            $_SESSION['error'] = "Area not updated";
            return false;
        }
    }

    public function deleteArea($id)
    {
        $q = $this->db->get_where('customers',array('bit_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete area,because it assigned to customers";
            return false;
        }elseif($q->num_rows() == 0){
            $this->db->like('bit', $id, 'both');
           $q = $this->db->get('salesman_bit');
           if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete area,because it assigned to sales person";
            return false;
            }elseif($this->db->delete('lw_bit', array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$area,Utils_model::$delete)) {
                $_SESSION['success'] = "Area deleted successfully";
                return true;
            } else {
                $_SESSION['error'] = "Area not deleted";
                return false;
            }
        }

    }

    public function updateSale( $data, $items = array(),$id)
    {
        if ($this->db->update('sales', $data, array('id' => $id)) && 
            $this->db->delete('sale_items', array('sale_id' => $id))) 
        {
            foreach ($items as $item) {
                $item['sale_id'] = $id;
                $this->db->insert('sale_items', $item);
                $sale_item_id = $this->db->insert_id();                
            }
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$placed_order_list,Utils_model::$update);
            return true;
        }
        return false;
    }
    public function getSaleItemByID($id){
        $sql=$this->db->get_where('sale_items',array('id'=>$id));
        if($sql->num_rows()>0){
            foreach ($sql->result() as $row) {
                $data = $row;
            }
            return $data;
        }return false;
    }

    public function getAllManufacturersByCompany($company_id)
    {
        
        $q = $this->db->get_where('manufacturer',array('company_id'=>$company_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllBrandsByCompany($company_id)
    {
        $this->db->select('lw_brands.*,lw_manufacturer.name as mname')
            ->from('lw_brands')
            ->join('lw_manufacturer', 'lw_manufacturer.id=lw_brands.manufacturer_id', 'left')
            ->where('lw_brands.company_id',$company_id);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllCategoriesByCompany($company_id)
    {
        $q = $this->db->get_where('lw_categories',array('company_id'=>$company_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllOrdersByCompany($company_id)
    {
        $this->db->select('lw_sales.*,fname,lname')
            ->join('lw_users', 'lw_users.id=lw_sales.biller_id')
            ->where('lw_sales.company_id',$company_id)
            ->order_by('id','desc');
            $q = $this->db->get('lw_sales');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllProductGroupsByCompany($company_id)
    {
       $this->db->select("product_groups.id as id,group_name, categories.name,p1.name as subcategory,", FALSE)
            ->from("product_groups")
            ->join("categories ", 'category_id=categories.id', 'left')
            ->join("categories p1", 'p1.id=subcategory_id', 'left')
            ->where('product_groups.company_id',$company_id);
            $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllUnitsByCompany($company_id)
    {
      $this->db->select("units.id as id, units.name, b.name as base_unit", FALSE)
            ->from("units")
            ->join("units b", 'b.id=units.base_unit', 'left')
            ->group_by('units.id')
        ->where(array('units.company_id'=>$company_id));
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllCustomerGroupByCompany($company_id)
    {
        $q = $this->db->get_where('lw_customer_groups',array('company_id'=>$company_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllAreasByCompany($company_id)
    {
        $this->db->select("*", FALSE)
            ->from("lw_bit")
            ->where(array('lw_bit.company_id'=>$company_id));
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getSaleDetailsById($id)
    {
        $q = $this->db->get_where('sales',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function modal_js() {
        /*return '<script type="text/javascript">' . file_get_contents($this->data['assets'] . 'js/modal.js') . '</script>';*/
        return '<script type="text/javascript">' . file_get_contents(base_url('assets/js/modal.js')) . '</script>';
    }

    public function getInvoiceByID($id)
    {
        $q = $this->db->get_where('sales', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    //also called in android rest api
    public function getReference($field, $sale_id) {
            switch ($field) {
                case 'pay':
                    $prefix = 'IPAY';
                    break;
                
                default:
                    $prefix = '';
            }

            $ref_no = (!empty($prefix)) ? $prefix . '/' : '';
            $ref_no .= $this->getTotalPaymentTermsCount($sale_id);

            return $ref_no;

    }

    //get no of payment terms against invoice
    public function getTotalPaymentTermsCount($sale_id) {
        $count = 1;
        $sql = "SELECT COUNT(id) AS totalTerms FROM `lw_payments` WHERE sale_id = ".$sale_id;

        $result = $this->db->query($sql)->result();

        if($result[0]->totalTerms != NULl){
            $count = $result[0]->totalTerms + 1;
        }

        //get invoice number from sale_id
        $invoice_details = $this->getSaleByID($sale_id);

        if($invoice_details){
            $count .=  '/';
            $count .= $invoice_details->invoice_number;
        }

        return $count;
    }


    public function getRandomReference($len = 12) {
        $result = '';
        for ($i = 0; $i < $len; $i++) {
            $result .= mt_rand(0, 9);
        }

        /*if ($this->getSaleByReference($result)) {
            $this->getRandomReference();
        }
*/
        return $result;
    }

    public function getSaleByReference($ref) {
        $this->db->like('reference_no', $ref, 'before');
        $q = $this->db->get('sales', 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getSaleByID($id) {
        $q = $this->db->get_where('sales', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getSalePayments($sale_id) {
        $q = $this->db->get_where('payments', array('sale_id' => $sale_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function syncSalePayments($id) {
        $sale = $this->getSaleByID($id);
        if ($payments = $this->getSalePayments($id)) {
            $paid = 0;
            $grand_total = $sale->grand_total;
            foreach ($payments as $payment) {
                $paid += $payment->amount;
            }

            $payment_status = $paid == 0 ? 'pending' : $sale->payment_status;
            if (number_format((float)$grand_total, 2, '.', '') == number_format((float)$paid, 2, '.', '')) {

                $payment_status = 'paid';
            } elseif ($paid != 0) {
                $payment_status = 'partial';
            }

            if ($this->db->update('sales', array('paid' => $paid, 'payment_status' => $payment_status), array('id' => $id))) {
                return true;
            }
        } else {
            if ($this->db->update('sales', array('paid' => 0, 'payment_status' => 'due'), array('id' => $id))) {
                return true;
            }
        }

        return FALSE;
    }

     public function addPayment11($data = array(), $customer_id = null)
    {
        if ($this->db->insert('payments', $data)) {
           // $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$payment,Utils_model::$add);
           /* if ($this->site->getReference('pay') == $data['reference_no']) {
                $this->site->updateReference('pay');
            }*/
            $this->syncSalePayments($data['sale_id']);
            if ($data['paid_by'] == 'gift_card') {
                $gc = $this->site->getGiftCardByNO($data['cc_no']);
                $this->db->update('gift_cards', array('balance' => ($gc->balance - $data['amount'])), array('card_no' => $data['cc_no']));
            } elseif ($customer_id && $data['paid_by'] == 'deposit') {
                $customer = $this->site->getCompanyByID($customer_id);
                $this->db->update('companies', array('deposit_amount' => ($customer->deposit_amount-$data['amount'])), array('id' => $customer_id));
            }
            return true;
        }
        return false;
    }

    public function getInvoicePayments($sale_id)
    {
        $this->db->order_by('id', 'asc');
        $q = $this->db->get_where('payments', array('sale_id' => $sale_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }
     public function getPaymentByID($id)
    {
        $q = $this->db->get_where('payments', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function deletePayment($id)
    {
        $opay = $this->getPaymentByID($id);
        if ($this->db->delete('payments', array('id' => $id))) {
            $this->syncSalePayments($opay->sale_id);
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$payment,Utils_model::$delete);
            return true;
        }
        return FALSE;
    }

    public function updatePayment($id, $data = array(), $customer_id = null)
    {
        $opay = $this->getPaymentByID($id);
        if ($this->db->update('payments', $data, array('id' => $id))) {
            $this->syncSalePayments($data['sale_id']);
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$payment,Utils_model::$update);
            return true;
        }
        return false;
    }

     public function getProductById($id,$qty)
    {
        $sql=$this->db->get_where('lw_products',array('id'=>$id))->row();
        return $sql;
    }

    public function getUnitDataByID($id)
    {
        $q = $this->db->get_where("units", array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getlink()
    {
        $q = $this->db->get('settings');
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getSalesProductById($id){
        $sql=$this->db->get_where('sale_items',array('sale_id'=>$id));
        if($sql->num_rows()>0){
            foreach ($sql->result_array() as $row) {
                $data = $row;
            }
            return $data;
        }return false;
    }

     public function getSalespersonIdByManagerId($manager_id)
    {
        $this->db->select('id')
                ->from('users')
                ->where('manager_id',$manager_id);
        $query=$this->db->get();
        if($query->num_rows()>0){
            foreach ($query->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }return false;
    }

    public function addCity($data)
    {
        $q = $this->db->get_where('cities',$data);
        if ($q->num_rows() > 0) 
        {
            $_SESSION['error'] = "City already exists";
            return false;
        }else
        {
            if ($this->db->insert('cities', $data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$city,Utils_model::$add)) 
            {
                $product_id = $this->db->insert_id();
                $_SESSION['success'] = "City added successfully";
                return true;
            }else
            {
                $_SESSION['error'] = "City not added";
                return false;
            }
        }
    }
    
    public function getAllCities()
    { 
        if (!isset($_SESSION['usertype']))
            redirect('login');
        if($_SESSION['usertype']!='super admin')
        {
            $q = $this->db->get_where('cities',array('company_id'=>$_SESSION['company_id']));
        }
        else
        {
            $q = $this->db->get('cities');
        }
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getCityById($id)
    {
        $q = $this->db->get_where('cities', array('id' => $id));
        if ($q->num_rows() > 0) {

            // return $row->row();
            echo '<div class="modal-header">';
            echo ' <h4 class="modal-title">Edit City</h4>';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';

            echo '</div>';
            echo ' <form role="form" data-toggle="validator" method="post" action="' . base_url() . 'settings/edit_city">';
            echo '<div class="modal-body">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>';
            echo ' <input type="hidden" name="id" class="form-control" id="id" value="' . $id . '" required>';
            echo ' <input type="text" name="city" class="form-control" id="city" value="' . $q->row()->city . '" required>';
            echo ' </div>';


            echo ' </div>';


            echo ' <div class="modal-footer">';


            echo ' <button type="submit" name="edit_city" class="btn btn-default btn btn-primary" >Edit City</button>';
            echo '</div>';
            echo '</form>';
        }
        // return FALSE;
    }

    public function editCity($data, $id)
    {
        $this->db->where('id', $id);
        $row = $this->db->update('cities', $data);
        if ($row) 
        {
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$city,Utils_model::$update);
            $_SESSION['success'] = "City Updated successfully";
            return true;
        } else 
        {
            $_SESSION['error'] = "City not Updated";
            return false;
        }
    }

    public function deleteCity($id)
    {
        $q = $this->db->get_where('saleaman_target',array('city_id'=>$id));
        
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete city,because it assigned to target";
            return false;
        }
        else
        {
            if ($this->db->delete('cities', array('id' => $id)) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$city,Utils_model::$delete)) 
            {
                $_SESSION['success'] = "City deleted successfully";
                return true;
            }else 
            {
                $_SESSION['error'] = "City not deleted";
                return false;
            }
        }
    }

    public function getAllCitiesByCompany($company_id)
    {
        
        $q = $this->db->get_where('cities',array('company_id'=>$company_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

     public function getSalesItemByIdMulti($id){
        $this->db->select('sale_items.product_name,sum(lw_sale_items.quantity) as quantity');
        $this->db->from('sale_items');
        $this->db->join('products','products.id=sale_items.product_id');
        $this->db->group_by('sale_items.product_id');
        $this->db->where_in('sale_id',$id);

        $sql=$this->db->get();
        //$sql=$this->db->get_where('sale_items',array('sale_id'=>$id));
        if($sql->num_rows()>0){
            foreach ($sql->result() as $row) {
                $data[] = $row;
            }
            return $data;
        }return false;
    }


}