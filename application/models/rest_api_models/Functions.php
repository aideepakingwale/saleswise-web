<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Functions extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    //create login process with username and password
    public function login_process($data){

        $row= $this->db->get_where('lw_users',$data);

        if($row->num_rows()>0){

            $data = array('user_id' => $row->row()->id,
                'user_name'=> $row->row()->fname,
                'company_id'=> $row->row()->company_id,
                'mobile'=> $row->row()->mobile,
                'email'=> $row->row()->email,
                'password'=> $row->row()->password,
                'last_login'=> $row->row()->last_login,
                'login_status'=> $row->row()->login_status,
                'usertype'=> $row->row()->usertype,
                'as_delivery_person'=> $row->row()->as_delivery_person,
                );

            $this->utils_model->addAuditInformation($row->row()->id, $row->row()->company_id,
                Utils_model::$login,Utils_model::$sign_in);

            return $data;
        }else{
            return false;
        }
    }

    public function forgot_password($to, $password){

        $old_password_check=$this->db->query("select * from lw_users where email = '$to'")->row();
        if(count($old_password_check)>=1) {
            $subject = "Forgot Password For LWSalesWise";
            $from = 'logicowise@gmail.com';
            $body = 'Hi,' . $old_password_check->username;
            $body .= '<br/> <br/>Your Username is : ' . $old_password_check->email;
            $body .= '<br><br>Your Password is : ' . $password . '<br><br>';
            $headers = "From: " . strip_tags($from) . "\r\n";
            $headers .= "Reply-To: " . strip_tags($from) . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

            if(mail($to, $subject, $body, $headers)){
                $this->utils_model->addAuditInformation($old_password_check->id, $old_password_check->company_id,
                    Utils_model::$login,Utils_model::$forgot_password);
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    public function add_salesman_route($data, $company_id){

        $this->db->insert('lw_salesman_locations', $data);
        $insert_id = $this->db->insert_id();

        if($insert_id && $this->utils_model->addAuditInformation($data['salesman_id'],$company_id,Utils_model::$add_route ,Utils_model::$add)){
            return true;
        }else{
            return false;
        }
    }

    public function getProfileData($id)
    {

        $this->db->select(' users.id AS user_id, users.fname AS user_fname, users.lname AS user_lname, users.password, users.usertype AS user_usertype, users.aadhar_no AS user_aadhar_no,
                            users.city AS user_city, users.pan_no AS user_pan_no, users.username AS user_username, users.address AS user_address, users.dob AS user_dob, users.mobile AS user_mobile, 
                            users.email AS user_email, users.company_id AS user_company_id, company.company_name AS comp_company_name')
            ->from('users')
            ->join('company', 'company.id = users.company_id','left')
            ->where(array('users.id'=>$id));

        $query= $this->db->get();

        if($query->num_rows()>0){
            return $query->row();
        }
        return false;
    }

    public function updateSalesmanProfile($data, $id, $company_id){
        //print_r($id);die;

        $this->db->where('id',$id);
        $sql=$this->db->update('users',$data);



        if ($sql) {

            $this->utils_model->addAuditInformation($id,$company_id,Utils_model::$profile ,Utils_model::$update);

            /*$profile_data = $this->functions->getProfileData($id);
            if($profile_data) {

                $profile_arr['id'] = array("key" => ("Id"), "value" => $profile_data->id, "field_name" => "id");
                $profile_arr['company_id'] = array("key" => ("Company Id"), "value" => $profile_data->company_id, "field_name" => "company id");
                $profile_arr['fname'] = array("key" => ("First Name"), "value" => $profile_data->fname, "field_name" => "fname");
                $profile_arr['lname'] = array("key" => ("Last Name"), "value" => $profile_data->lname, "field_name" => "lname");
                $profile_arr['usertype'] = array("key" => ("User Type"), "value" => $profile_data->usertype, "field_name" => "usertype");
                $profile_arr['aadhar_no'] = array("key" => ("Aadhar Number"), "value" => $profile_data->aadhar_no, "field_name" => "aadhar_no");
                $profile_arr['city'] = array("key" => ("City"), "value" => $profile_data->city, "field_name" => "city");
                $profile_arr['pincode'] = array("key" => ("Pincode"), "value" => $profile_data->pincode, "field_name" => "pincode");
                $profile_arr['pan_no'] = array("key" => ("Pan No"), "value" => $profile_data->pan_no, "field_name" => "pan_no");
                $profile_arr['username'] = array("key" => ("Username"), "value" => $profile_data->username, "field_name" => "username");
                $profile_arr['company_name'] = array("key" => ("Company Name"), "value" => $profile_data->company_name, "field_name" => "company_name");
                $profile_arr['address'] = array("key" => ("Address"), "value" => $profile_data->address, "field_name" => "address");
                $profile_arr['email'] = array("key" => ("Email"), "value" => $profile_data->email, "field_name" => "email");
                $profile_arr['dob'] = array("key" => ("DOB"), "value" => $profile_data->dob, "field_name" => "dob");
                $profile_arr['mobile'] = array("key" => ("Phone"), "value" => $profile_data->mobile, "field_name" => "mobile");
            }*/

            return true;

        } else {
            return false;
        }
    }

    public function getCompanyByID($id) {

        $q = $this->db->get_where('company', array('id' => $id), 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return FALSE;
    }

    public function checkOldPass($id,$old_password)
    {
        $this->db->where('id', $id);
        $this->db->where('password', $old_password);
        $query = $this->db->get('users');
        if($query->num_rows() > 0)
            return 1;
        else
            return 0;
    }

}
