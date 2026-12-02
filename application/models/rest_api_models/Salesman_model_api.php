<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Salesman_model_api extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getSalesmansRecordsByCompany($company_id)
    {
        //SELECT * FROM lw_users WHERE company_id = 6 AND usertype = 'sales person'
        $sql = $this->db->get_where('lw_users', array('company_id' => $company_id, 'usertype' => 'sales person'));

        if ($sql->num_rows() > 0) {
            foreach (($sql->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }else{
            return false;
        }
    }

    public function getSalesmanLocation($salesman_id)
    {
        //SELECT * FROM lw_salesman_current_location WHERE salesman_id = 37
        $sql = $this->db->get_where('lw_salesman_current_location', array('salesman_id' => $salesman_id));

        if ($sql->num_rows() > 0) {
            /*foreach (($sql->result()) as $row) {
                $data[] = $row;
            }*/
            return $sql->row();
        }else{
            return false;
        }
    }

    public function addDisplayDetails($data ){

        if ($this->db->insert('lw_salesman_store_displays', $data)) {
            $insert_id = $this->db->insert_id();
            $this->utils_model->addAuditInformation($data['salesman_id'],$data['company_id'], Utils_model::$add_store_display, Utils_model::$add);
            return $insert_id;
        }else{
            return false;
        }
    }

        public function getDisplaysBySalesmanID($salesman_id, $startLimit, $lastLimit, $fromDate, $toDate)
    {
        //$query = $this->db->get_where('lw_salesman_daily_expenses',array('salesman_id' => $salesman_id));

        //SELECT * FROM lw_salesman_daily_expenses WHERE salesman_id = 35 AND date >= '2018-10-09 00:00:m
        // AND date <= '2018-10-10 11:59:59'

        $this->db->select("lw_salesman_store_displays.attchment,lw_salesman_store_displays.lat,lw_salesman_store_displays.lng,lw_salesman_store_displays.customer_id,lw_salesman_store_displays.id,note,DATE_FORMAT(date, '%d/%m/%Y %h:%i %p') as date, CONCAT( '".''. "', lw_salesman_store_displays.attchment) AS attchment_path , lw_customers.name AS customer_name");
        $this->db->join('lw_customers' , 'lw_customers.id = lw_salesman_store_displays.customer_id');
        $this->db->where('lw_salesman_store_displays.salesman_id' , $salesman_id);

        if($fromDate !== "" && $toDate !== "" ){
            $fromDate = $fromDate. " 00:00:01";
            $toDate = $toDate. " 11:59:59";

            //print_r($fromDate);die;

            $this->db->where('lw_salesman_store_displays.date >=',  $fromDate);
            $this->db->where('lw_salesman_store_displays.date <=', $toDate );
        }

        $this->db->order_by("lw_salesman_store_displays.id", "desc");
        $this->db->limit($lastLimit,$startLimit);

        $q = $this->db->get('lw_salesman_store_displays');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;

    }

}