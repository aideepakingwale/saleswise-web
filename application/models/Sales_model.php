<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function add($data,$str){
        $sql=$this->db->get_where('users',$data);
        if($sql->num_rows()>0){
            $_SESSION['error'] = 'Sales Person already exists';
        }else {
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
                if($this->db->insert('users',$data)){
                    $insert_id = $this->db->insert_id();
                    if(!empty($str))
                    $this->db->insert('lw_salesman_bit',array('salesperson_id'=>$insert_id,'bit'=>$str));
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

    public function edit($data,$id,$str){
        $sql=$this->db->get_where('lw_salesman_bit',array('salesperson_id'=>$id));
        if($sql->num_rows()>0){
            $this->db->delete('lw_salesman_bit',array('salesperson_id'=>$id));
            $this->db->insert('lw_salesman_bit',array('salesperson_id'=>$id,'bit'=>$str));
        }else {
        $this->db->insert('lw_salesman_bit',array('salesperson_id'=>$id,'bit'=>$str));
        }
        $this->db->where('id',$id);
        $sql=$this->db->update('users',$data);
            if ($sql) {
                $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$user_management,Utils_model::$update);
                //$_SESSION['success'] = "Sales Person details updated";
                return true;
            } else {
                //$_SESSION['error'] = 'Sales Person details not updated';
                return false;
            }
    }

    public function getAllSalesPerson(){
        if($_SESSION['usertype']!='super admin')
        {
            $sql=$this->db->get_where('users',array('usertype'=>'sales person','company_id'=>$_SESSION['company_id']));
        }else
        {
            $sql=$this->db->get_where('users',array('usertype'=>'sales person'));
        }
        if($sql->num_rows()>0){
            foreach (($sql->result()) as $row){

                    $data[] = $row;

            }
        return $data;
        }
        return false;

    }

    public function getAllUsers(){
        if($_SESSION['usertype']!='super admin')
        {
           $usertype=array('sales person','customer admin');
            $this->db->select('*');
            $this->db->where_in('usertype',$usertype);
            $this->db->where('company_id',$_SESSION['company_id']);
            $sql=$this->db->get('users');
        }else
        {
             $usertype=array('sales person','customer admin');
            $this->db->select('*');
            $this->db->where_in('usertype',$usertype);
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

    public function getSalesPersonById($id){
        $sql=$this->db->get_where('users',array('id'=>$id));
        if($sql->num_rows()>0){

            return $sql->row();
        }
        return false;

    }
    public function delete($id){

        if($rows=$this->db->delete('users',array('id'=>$id))){
            $this->utils_model->addAuditInformation($_SESSION['user_id'],$_SESSION['company_id'],Utils_model::$user_management,Utils_model::$delete);
            $_SESSION['success']="User deleted successfully.";
            return true;
        }else{
            $_SESSION['error']="User not deleted.";
            return FALSE;
        }
    }

    public function addSalesPerson($data){


            if ($this->db->insert_batch('users', $data)) {
                $_SESSION['success'] = 'Sales Person added Successfully';
                return true;
            } else {
                $_SESSION['error'] = 'Sales Person not added';
                return false;
            }
        }

        public function getSalesPersonByName($aadhar_no,$pan_no,$mobile){
            $q = $this->db->get_where('users', array('aadhar_no' => $aadhar_no,'pan_no'=>$pan_no,'mobile'=>$mobile));

            if ($q->num_rows()>0){
                return true;
            }else{
                return false;
            }

        }

    public function getProductNames($term,$limit = 5)
    {

        $this->db->select('products.*, categories.id as category_id, categories.name as category_name', FALSE     )
            ->join('categories', 'categories.id=products.category_id', 'left')
            ->group_by('products.id');
           $this->db->where("products.name LIKE '%" . $term . "%' OR products.code LIKE '%" . $term . "%' OR  concat({$this->db->dbprefix('products')}.name, ' (', {$this->db->dbprefix('products')}.code, ')') LIKE '%" . $term . "%' and products.company_id='".$_SESSION['company_id']."'");

        $this->db->limit($limit);
        $q = $this->db->get('products');
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }

    public function getUnitsByBUID($base_unit)
    {
        $this->db->where('id', $base_unit)->or_where('base_unit', $base_unit)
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

    public function getTaxRateByID($id) {
        $q = $this->db->get_where('tax_rates', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function getProductComboItems($pid, $warehouse_id = NULL)
    {
        $this->db->select('products.id as id, combo_items.item_code as code, combo_items.quantity as qty, products.name as name,products.type as type')
            ->join('products', 'products.code=combo_items.item_code', 'left')
           // ->join('warehouses_products', 'warehouses_products.product_id=products.id', 'left')
            ->group_by('combo_items.id');

        $q = $this->db->get_where('combo_items', array('combo_items.product_id' => $pid));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }

            return $data;
        }
        return FALSE;
    }
    
    public function getLatLongByID($salesman_id) 
    {
       $sql=$this->db->get_where('lw_salesman_current_location',array('salesman_id'=>$salesman_id));
         if ($sql->num_rows() > 0) {
            foreach (($sql->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }

        return false;
    }
    public function getBitById($id)
    {
        $sql=$this->db->get_where('lw_salesman_bit',array('salesperson_id'=>$id));
        if($sql->num_rows()>0){
        foreach (($sql->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return false;

    }
    public function getXmldata($id) {
        $this->db->select('route_date,start_time,route_info,start_address,end_address,users.fname,users.lname,company.company_name,distance')
        ->from('lw_salesman_locations')
        ->join('users','users.id=lw_salesman_locations.salesman_id')
        ->join('company','users.company_id=company.id')
        ->where('lw_salesman_locations.id',$id);
        $sql=$this->db->get();
         if ($sql->num_rows() > 0) {
            foreach (($sql->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }

        return false;
    }

    public function getDates($salesman_id) {
        $this->db->select('id,route_date')
            ->from('lw_salesman_locations')
            ->where('salesman_id',$salesman_id)
            ->order_by('route_date','desc');
            $sql=$this->db->get();
       
         if ($sql->num_rows() > 0) {
            foreach (($sql->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }

        return false;
    }

    public function getXmldatabetweendate($salesman_id,$from_date,$to_date) {
        $this->db->select('id,route_date,start_time,start_address,end_address')
            ->from('lw_salesman_locations')
            ->where('salesman_id',$salesman_id)
            ->where('route_date >=',$from_date)
            ->where('route_date <=',$to_date);
       $sql=$this->db->get();
         if ($sql->num_rows() > 0) {
            foreach (($sql->result_array()) as $row) {
                $data[] = $row;
            }
            return $data;
        }

        return false;
    }

    public function getPlanData($plan_id) {
       $sql=$this->db->get_where('plan',array('id'=>$plan_id));
         if ($sql->num_rows() > 0) {
            foreach (($sql->result()) as $row) {
                $data= $row;
            }
            return $data;
        }

        return false;
    }
    public function getAllUsersByCompany($company_id)
    {
         $usertype=array('sales person','customer admin');
            $this->db->select('*');
            $this->db->where_in('usertype',$usertype);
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
    public function getAllSalesPersonByCompany($company_id)
    {
        $q=$this->db->get_where('users',array('usertype'=>'sales person','company_id'=>$company_id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getcompanynamebyid($id)
    {
        $q = $this->db->get_where('company',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data= $row->company_name;
            }
            return $data;
        }
        return FALSE;
    }
    public function getuserdata($id)
    {
        $q = $this->db->get_where('users',array('id' => $id));
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data= $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function send_email($data)
    {
        $this->load->library('email');
        $company=$this->getcompanynamebyid($data['company_id']);
        $user=$this->getuserdata($_SESSION['user_id']);
        $message1='
        <html>
            <head>
                <title>Welcome to LwSalesWise!</title>
            </head>
            <body>
        <h1>Thank you for joining LwSalesWise!</h1>
        <h2>Following are the credentials for the LwSalesWise</h2>
        <table cellspacing="0" style="border: 2px dashed #FB4314; width: 300px; height: 200px;">
            <tr>
                <th>Company Name:</th><td>'.$company.'</td>
            </tr>
            <tr style="background-color: #e0e0e0;">
                <th>Email:</th><td>'.$data['email'].'</td>
            </tr>
            
            <tr>
                <th>pass:</th><td>'.$data['password'].'</td>
            </tr>
            </table>
        </body>
    </html>';
    if($data['email']!=''){
        $to = $data['email'];
        $from= $user->email;
        $subject = 'User details';
        $message = $message1;
        $headers = "From:".$user->fname.' '.$user->lname."<".$user->email.">"."\r\n" .
                    "MIME-Version: 1.0" . "\r\n" .
                 "Content-type:text/html;charset=UTF-8" . "\r\n";
        $this->email->to($to);
        $this->email->from($from);
        $this->email->subject($subject);
        $this->email->message($message);
        $this->email->send();
              //mail($to,$subject,$message,$headers);
    }
    return true;
}

    public function get($id=NULL)
    {
        $sql=$this->db->get_where('salesman_locations',array('id'=>$id));
        if ($sql->num_rows() > 0) {
            foreach (($sql->result()) as $row) {
                $data= $row;
            }
            return $data;
        }

        return false;
    }

    public function logout($salesman_id)
    {
         $data=array('login_status'=>'0');
        $this->db->where('id',$salesman_id);
        $this->db->update('lw_users',$data);
        return true;
    }

    public function updateStatus($salesman_id)
    {  
        $data=array('status' =>'0');
        $this->db->where('salesman_id',$salesman_id);
        $this->db->update('lw_salesman_current_location',$data);
        return true;
    }

    public function addBeat($city,$area,$dist_email,$day){
        $q = $this->db->get_where('bit', array('city'=>$city,'bit'=>$area,'distributor_email'=>$dist_email,'day'=>$day,'company_id'=>$_SESSION['company_id']));
        if ($q->num_rows() > 0) {
            return false;
        }else{
            if($this->db->insert('bit',array('city'=>$city,'bit'=>$area,'distributor_email'=>$dist_email,'day'=>$day,'company_id'=>$_SESSION['company_id']))){
                $id=$this->db->insert_id();
                return $id;
            }
        }
    }

    public function getSalesmansTargetData($month_year)
    {
        $this->db->select('saleaman_target.*,users.fname,users.lname');
        $this->db->from('saleaman_target');
       // $this->db->join('cities','cities.id=saleaman_target.city_id');
        $this->db->join('users','users.id=saleaman_target.salesman_id','left');
        //$this->db->where('salesman_id',$salesman_id);
        $this->db->where('users.usertype','sales person');
        $this->db->where('month_year',$month_year);
        $this->db->where('saleaman_target.company_id',$_SESSION['company_id']);
       
        $query=$this->db->get();
        if($query->num_rows() > 0)
        {
            foreach($query->result_array() as $row)
            {
                $data[]=$row;
            }
            return $data;
        }
        else
        {
            return false;
        }
    }

    


    public function getBitWiseSale($start_date,$end_date)
    {
        $this->db->select('bit.*');
        $this->db->from('bit');
        $allData = array();
      
        $query=$this->db->get();
        if($query->num_rows() > 0)
        {
            foreach($query->result_array() as $row)
            {
                $data[]=$row;

            }

            foreach ($data as $key) {
                # code...
                $this->db->select('sum(total) as total');
                $this->db->from('sales');
                $this->db->join('customers','customers.id=sales.customer_id');
                $this->db->join('bit','customers.bit_id=bit.id');
                $this->db->where('sales.date >= ',$start_date);
                $this->db->where('sales.date <= ',$end_date);
                $this->db->where('customers.bit_id',$key['id']);
                $query=$this->db->get();
                $allData[$key['bit']] = 0;
                if($query->num_rows() > 0)
                {
                     $total=$query->row()->total;
                     $allData[$key['bit']] =empty($total)?0:$total;
                }    
                
            }
            return $allData;
        }
        else
        {
            return false;
        }
    }
}