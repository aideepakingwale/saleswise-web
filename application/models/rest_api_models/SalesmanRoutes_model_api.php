<?php defined('BASEPATH') OR exit('No direct script access allowed');

class SalesmanRoutes_model_api extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getSalesmanRoutes ($salesman_id, $startLimit, $lastLimit, $fromDate, $toDate){

        //SELECT * FROM `lw_salesman_locations` WHERE salesman_id = 35 AND
        // route_date >= '2018-09-06 00:00:01' AND route_date <= '2018-09-06 11:59:59'

        $this->db->select("*");
            $this->db->where('salesman_id' , $salesman_id);

            if($fromDate !== "" && $toDate !== "" ){
                $fromDate = $fromDate. " 00:00:01";
                $toDate = $toDate. " 11:59:59";

                $this->db->where('route_date >=',  $fromDate);
                $this->db->where('route_date <=', $toDate );
            }

            $this->db->order_by("id", "desc");
            $this->db->limit($lastLimit,$startLimit);

        $q = $this->db->get('lw_salesman_locations');

        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;

    }
}