<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Home_api extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->model('rest_api_models/functions');
        $this->load->model('rest_api_models/authenticateUser_model');
        $this->load->model('utils_model');
    }


    public function home_menu(){

        $username = $this->input->get('email');
        $password = $this->input->get('password');
        $user_id = $this->input->get('user_id');

        if($this->authenticateUser_model->authenticateUser($username, $password)){

            $profile_data = $this->functions->getProfileData($user_id);
            //user_usertype
            if($profile_data->user_usertype === "sales person"){   //if user is sales person

                $data['page_title']                 =  ("Home Screen");

                //last id 17

                //salesman menu list old
             /*   $menus = array("Home",  //1
                    "Profile",   //2
                    "My Orders",  //3
                    "Record Activity",    //4
                    "My Routes",    //5
                    "My Expenses",    //13
                    "Advt/Sample Distribution",    //14
                    "Sync Offline Data",    //15
                    "Add Customer",    //17
                    "About LwSaleswise",     //6
                    "About Company",    //7
                    "Logout");     //8
                    */

                    //new salesman menus
                 $menus = array("Home",  //1
                    "Sync Offline Data",    //15
                    "Start / Stop Route",    //4
                    "Route History",    //5
                    "Add Customer",    //17
                    "My Orders",  //3
                    "My Expenses",    //13
                     "My Messages",    //32
                     "My Targets",    //33
                    "Profile",   //2
                    "Advt/Sample Distribution",    //14
                    "Store Display",    //21
                    "About LwSaleswise",     //6
                    "About Company",    //7
                    "Logout");     //8

                 //old menu ids
               // $menusIDs = array(1,2,3,4,5,13,14,15,17,6,7,8);

                 //new menu IDS
                $menusIDs = array(1,15,4,5,17,3,13,32,33,2,14,31,6,7,8);

                $response = array( 'success' => true, 'user_type' => $profile_data->user_usertype , 'page_title' => "Home Screen", 'menu' => $menus, '$menusIDs' => $menusIDs, 'message'  => ''  );
                echo json_encode($response);
            }else if($profile_data->user_usertype === "customer admin"){    //customer admin menu list

                //admin menu list
                $menus = array("Home",    //9
                    "My Orders",  //10
                    "My Salesmans",     //11
                    "My Customers",      //12
                     "My Messages",    //32
                   // "Track Salesman",
                   // "Salesman Routes",
                    "About LwSaleswise",    //6
                    "About Company",   //7
                    "Logout");      //8

                $menusIDs = array(9,10,11,12,32,6,7,8);

                $response = array( 'success' => true, 'user_type' => $profile_data->user_usertype , 'page_title' => "Home Screen", 'menu' => $menus, '$menusIDs' => $menusIDs, 'message'  => ''  );
                echo json_encode($response);

            }else if($profile_data->user_usertype === "delivery person"){    //delivery person menu list

                //admin menu list
                $menus = array(
                    "My Orders",  //16
                    // "Track Salesman",
                    // "Salesman Routes",
                    "About LwSaleswise",    //6
                    "About Company",   //7
                    "Logout");      //8

                $menusIDs = array(16,6,7,8);

                $response = array( 'success' => true, 'user_type' => $profile_data->user_usertype , 'page_title' => "Home Screen", 'menu' => $menus, '$menusIDs' => $menusIDs, 'message'  => ''  );
                echo json_encode($response);

            }

        }else{
            $response = array('success' => false, 'message' => ("You are not allowded to do that"));
            echo json_encode($response);
        }

    }
}
?>