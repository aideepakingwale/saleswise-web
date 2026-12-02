<?php if (!defined('BASEPATH'))  exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    function __construct(){
        parent::__construct();
        //$this->load->library('form_validation');
    }
  /*  public function users_layout($data){
        if(isset($_SESSION['DATABASE_NAME'])){
            redirect('http://localhost/yogita/ccpt-sms/');
        }else{
            $temp['data']=$data;
            $temp['page']=$data['page'];
            $temp['title']=$data['title'];
            $this->load->view('users/layout/layout',$temp);
        }
    }*/
    public function admin_layout($data){
        $temp['data']=$data;
        $temp['page']=$data['page'];
        $temp['title']=$data['title'];
        $this->load->view('public/themes/layout/layout',$temp);
        //$this->load->view(base_url('public/themes/layout'),$temp);
        /*if(isset($_SESSION['ADMIN_LOGIN_ID'])){

            $temp['data']=$data;
            $temp['page']=$data['page'];
            $temp['title']=$data['title'];
            $this->load->view('public/themes/layout',$temp);
        }else{
            redirect('login');

        }*/

    }

   public function sendNotification($notification_id, $message, $type, $message_id)
    {
     
        $content = array(
            "en" => 'LW SalesWise',
            "en" => $message
        );
        $data->type = $type;
        
        /*if($type == 'Announcement')
        {
            $app_id = "a7b1ded0-8abb-4bb4-9563-d33ec6cd462a";
        }
        else if($type == 'Leads' || $type == 'MSEB Executive' || $type == 'MSEB Head')
        {
            $app_id = "e36e30d1-feb9-4c38-ba53-9fba9bca0cef";
        }*/
        $app_id = "08c203e1-ed39-4427-b13d-92dedb0751ca";
        $fields = array(
            'app_id' => $app_id,
            'data' => $data,
            'contents' => $content,
            'include_player_ids' => array($notification_id)); 

            $fields = json_encode($fields);
            print("\nJSON sent:\n");
            print($fields);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json; charset=utf-8',
            'Authorization: Basic ZjNkMjNkNjUtZWE4OC00ODkwLWI3NzEtY2NlZDcyZmU0NWJi'));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

            $response = curl_exec($ch);
            curl_close($ch);
            return $response;
    }
}