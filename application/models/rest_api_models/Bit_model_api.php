<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Bit_model_api extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getSalesmanBits($company_id, $salesman_id)
    {
        $sql = $this->db->get_where('lw_salesman_bit', array('salesperson_id' => $salesman_id))->row();
        $str = explode(",", $sql->bit);     //chceck for bits are null or not

        foreach ($str as &$value) {
            $bits_array[] = $this->getBitsById($value);
        }
        return $bits_array;
    }

    public function getBitsById ($bit_id){
        $sql = $this->db->get_where('lw_bit', array('id' => $bit_id))->row();
        return $sql;
    }
}