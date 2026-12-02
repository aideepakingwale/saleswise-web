<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAllCustomers()
    {
        if($_SESSION['usertype']!='super admin')
        {
            $q = $this->db->get_where('customers',array('company_id'=>$_SESSION['company_id']));
        }else
        {
            $q = $this->db->get('customers');
        }
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getAllGroups()
    {
        if($_SESSION['usertype']!='super admin')
        {
            $q = $this->db->get_where('customer_groups',array('company_id'=>$_SESSION['company_id']));
        }else
        $q = $this->db->get('customer_groups');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function add_customer($data){
        $this->db->where('company_id', $_SESSION['company_id']);
        $count=$this->db->count_all_results('customers');
        /*$this->db->select('no_of_customer')
        ->from('plan')
        ->join('company','company.plan=plan.id')
        ->where('company.id',$data['company_id']);
        $row=$this->db->get();
        if($row->num_rows()>0){*/
        $company =$this->company_model->getCompanyDetailById($_SESSION['company_id']);
        if (($company['no_of_customer'] > $count) || ($company['no_of_customer'] == 0))
        {
            $q = $this->db->get_where('customers',$data);
             if ($q->num_rows() > 0) {
                $_SESSION['error'] = "Customer already exists";
                return false;
            }else
            {
                if($this->db->insert('customers',$data) && $aid = $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$customer_management,Utils_model::$add)){
                    return true;
                }
            }
            
        }
        else
        {
            $_SESSION['error']="You can not add more customers. To add more more customers please contact with owner.";
            return FALSE;
        }
    /*}*/
    }    

    public function edit_customer($data,$id){
        $this->db->where('id',$id);
        $rows=$this->db->update('customers',$data);
         if($rows){
            // $_SESSION['success']="Customer details updated.";
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$customer_management,Utils_model::$update);
            return true;
        }else{
             $_SESSION['error']="Customer details not updated.";
            return FALSE;
        }
    }

    public function delete($id){
       $q = $this->db->get_where('sales',array('customer_id'=>$id));
        if ($q->num_rows() > 0) {
            $_SESSION['error']="You cant delete customer,because it assigned to sale";//
            return false;
        }else
        {

        if($rows=$this->db->delete('customers',array('id'=>$id)) && $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$customer_management,Utils_model::$delete)){
            $_SESSION['success']="Customer deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="Customer not deleted.";
            return FALSE;
        }
    }
    }

    public function getcustomerById($id)
    {

        $customer_group = $this->db->get('lw_customer_groups')->result();
        $q = $this->db->get_where('lw_customers', array('id' => $id));

       // echo count($q);
        $states = $this->db->get('states')->result();

        if (count($q) > 0) {
            echo '<div class="modal-header">';
            echo ' <h4 class="modal-title">Edit Customer</h4>';
            echo '<button type="button" class="close" data-dismiss="modal">&times;</button>';

            echo '</div>';

            echo '<form role="form" data-toggle="validator" method="post" action="' . base_url() . 'customer/edit_customer">';
            echo '<div class="modal-body">';
            echo '<div class="row">
                        <div class="col-md-6">';
            echo ' <div class="form-group">
                        <label class="control-label" for="group_name">Customer Group</label>
                        <select class="form-control" id="group_name" name="group_name">';


            if(!empty($customer_group)) {
                foreach ($customer_group as $group) {
                    echo '<option value="' . $group->id . '"';
                    if ($group->id == $q->row()->customer_group_name) {
                        echo "selected";
                    }
                    echo '>' . $group->name . '</option>';

                }
            }


            echo '</select>';


            echo '</div>';

            echo '<input type="hidden" name="id" class="form-control" id="id" value="' . $id . '">';

            echo '<div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>
                        <input type="text" name="name" class="form-control" id="name" value="'.$q->row()->name.'" required>

                    </div>';

            echo '<div class="form-group">
                        <label class="control-label" for="gst_no">GSTIN Number </label>
                        <input type="text" name="gst_no" class="form-control" id="gst_no" value="'.$q->row()->vat_no.'" >

                    </div>';
           echo '<div class="form-group">
                        <label class="control-label" for="email">Email</label>
                        <input type="email" name="email" class="form-control" id="email" value="'.$q->row()->email.'">

                    </div>';
           echo '<div class="form-group">
                        <label class="control-label" for="mobile">Mobile <span class="asterisk">*</span></label>
                        <input type="number" name="mobile" class="form-control" id="mobile" value="'.$q->row()->phone.'" required>

                    </div>';

           echo '<div class="form-group">
                        <label class="control-label" for="address">Address <span class="asterisk">*</span></label>
                        <textarea type="text" name="address" class="form-control" id="address"  required >'.$q->row()->address.'</textarea>

                    </div>
                    </div>';

           echo '<div class="col-md-6">
                <div class="form-group">
                        <label class="control-label" for="pin">Postal Code </label>
                        <input type="number" name="pin" class="form-control" id="pin" value="'.$q->row()->postal_code.'" >

                    </div>';
          echo '<div class="form-group">
                        <label class="control-label" >Latitude</label>
                        <input type="text" name="lat" class="form-control" value="'.$q->row()->latitude.'"></div>';

              echo     '<div class="form-group">
                        <label class="control-label">Longitude</label>
                        <input type="text" name="long" class="form-control" value="'.$q->row()->longitude.'" >

                    </div>';
           echo '<div class="form-group">
                        <label class="control-label" for="city">City </label>
                        <input type="text" name="city" class="form-control" id="city" value="'.$q->row()->city.'" >

                    </div>';

           echo '<div class="form-group">
                        <label class="control-label" for="state">State</label>
                        <select name="state" class="form-control" id="state">';

            if(!empty($states)) {
                foreach ($states as $state) {
                    echo '<option value="' . $state->id . '"';
                    if ($state->id == $q->row()->state) {
                        echo "selected";
                    }
                    echo '>' . $state->statename . '</option>';

                }
            }
                     echo   '</select>
                    </div>';


            echo '</div></div></div>';


            echo '<div class="modal-footer">';


            echo '<button type="submit" name="update" class="btn btn-default btn btn-primary" >Update Customer</button>';
            echo '</div>';
            echo '</form>';

        }

    }

    public function getCustomerByName($name,$mobile)
    {

        $q = $this->db->get_where('lw_customers', array('name' => $name,'phone'=>$mobile,'company_id'=>$_SESSION['company_id']));

        if ($q->num_rows()>0){
            return true;
        }else{
            return false;
        }

    }

    public function addCustomers($data){
        if($this->db->insert_batch('customers',$data)){
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$customer_management,Utils_model::$import);
            $_SESSION['success']="Customer details added successfully.";
            return true;
        }else{
            $_SESSION['error']="Customer details not added.";
            return FALSE;
        }
    }

    public function getCustomersDetailsByID($id)
    {

        $customer_group = $this->db->get('lw_customer_groups')->result();
        $q = $this->db->get_where('lw_customers', array('id' => $id));

        if ($q->num_rows()>0){
            return $q->row();
        }else{
            return false;
        }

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
    public function getCustomerDetailsById($id)
    {
        $q = $this->db->get_where('lw_customers',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getAllAreas()
    {
        $q = $this->db->get_where('bit',array('company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getAllCompanies()
    {
        $q = $this->db->get_where('company',array('status'=>'active'));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getCompanyDetailById($id)
    {
        $q = $this->db->get_where('company',array('id' => $id,'status'=>'active'));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getAllCustomersByCompany($company_id)
    {
       $q = $this->db->get_where('customers',array('company_id'=>$company_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
     public function getCompanyById($id)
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
    public function getCustomerGroupByCode($code)
    {
        $q = $this->db->get_where("customer_groups", array('name'=>$code,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            $this->db->insert("customer_groups",array('name'=>$code,'company_id'=>$_SESSION['company_id']));
            $insert_id = $this->db->insert_id();
            return  $insert_id;
        }
    }
    public function getStateIdByCode($code)
    {
        $q = $this->db->get_where("states", array('statecode'=>$code), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->tinnumber;
        }
    }
    public function getBitIdByCode($code,$city,$distributer_email)
    {
        $q = $this->db->get_where("bit", array('city'=>$city,'bit'=>$code,'distributor_email'=>$distributer_email,'company_id'=>$_SESSION['company_id']), 1);
        if ($q->num_rows() > 0) {
            return $q->row()->id;
        }else{
            $this->db->insert("bit",array('city'=>$city,'bit'=>$code,'distributor_email'=>$distributer_email,'company_id'=>$_SESSION['company_id']));
            $insert_id = $this->db->insert_id();
            return  $insert_id;
        }
    }

     public function getAllDisplays()
    {
        $query="SELECT sd.id,sd.date,sd.salesman_id,sd.customer_id,sd.lat,sd.lng,sd.note,c.name,sd.attchment AS customer_name,CONCAT(u.fname,' ',u.lname) AS salesman
        FROM lw_salesman_store_displays sd INNER JOIN lw_customers c ON sd.customer_id=c.id 
        INNER JOIN lw_users u ON sd.salesman_id=u.id WHERE sd.company_id=".$_SESSION['company_id'];
        $q = $this->db->query($query);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    } 

    public function getLatLngByID($id)
    {
        $this->db->select('id,lat,lng')
        ->from('lw_salesman_store_displays')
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

     public function getStoreData($id)
    {
        $this->db->select("DATE_FORMAT(date, '%d/%m/%Y') as Sale_Date,CONCAT_WS(' ', fname, lname) as Salesman,{$this->db->dbprefix('customers')}.name,attchment,note,{$this->db->dbprefix('salesman_store_displays')}.company_id")
        ->from('salesman_store_displays')
        ->join('users', "{$this->db->dbprefix('salesman_store_displays')}.salesman_id = {$this->db->dbprefix('users')}.id")
        ->join('customers', "{$this->db->dbprefix('salesman_store_displays')}.customer_id = {$this->db->dbprefix('customers')}.id")
        ->where('salesman_store_displays.id',$id);

        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE; 
    }
     public function deleteStoreDisplay($id){
     

        if($rows=$this->db->delete('salesman_store_displays',array('id'=>$id)) && $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$delete_store_display,Utils_model::$delete)){
            $_SESSION['success']="Store display  deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="Store display not deleted.";
            return FALSE;
        }
    
    }


}