<?php defined('BASEPATH') OR exit('No direct script access allowed');

class SalesmanCurrrentLocation_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function addSalesmanCurrentLocation($data, $salesman_id, $company_id){

        $this->db->select('*')
            ->from('salesman_current_location')
            ->where(array('salesman_id'=>$salesman_id));

        $query= $this->db->get();

        if($query->num_rows()>0){
            $this->db->where(array('salesman_id'=>$salesman_id));
            $this->db->update('salesman_current_location',$data);

            $this->utils_model->addAuditInformation($salesman_id, $company_id, Utils_model::$current_location ,Utils_model::$update);

            return true;

        }else{
            $this->db->insert('salesman_current_location', $data);
            $insert_id = $this->db->insert_id();
            return true;
        }

            return false;
    }

    public function updateSalesmanStatus($statusData, $salesman_id){

        $this->db->select('*')
            ->from('salesman_current_location')
            ->where(array('salesman_id'=>$salesman_id));

        $query= $this->db->get();

        if($query->num_rows()>0){
            $this->db->where(array('salesman_id'=>$salesman_id));
            $this->db->update('salesman_current_location',$statusData);
            return true;

        }else{
            $this->db->insert('salesman_current_location', $statusData);
            $insert_id = $this->db->insert_id();
            return true;
        }

        return false;
    }
}