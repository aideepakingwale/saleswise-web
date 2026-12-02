<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Adv_Material_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    //get materials and qty of salesman
    public function getAllMaterials($salesman_id)
    {
        //get products by salesman id
        $query = "SELECT stock.id AS st_id, stock.salesman_id, stock.product_id, material.name, material.category, SUM(stock.quantity) AS qty 
                    FROM lw_stock AS stock, lw_free_sample_products AS material WHERE material.id = stock.product_id AND salesman_id = ". $salesman_id ."
                    GROUP BY product_id";

        $result = $this->db->query($query);

        if ($result->num_rows() > 0) {
            foreach (($result->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }else{
            return false;
        }

    }

    public function addDiastributionMaterial( $items = array(), $salesman_id, $company_id)
    {
        foreach ($items as $item) {
            $this->db->insert('lw_stock_distribution', $item);
        }

        $this->utils_model->addAuditInformation($salesman_id, $company_id, Utils_model::$distribution_stock, Utils_model::$distribute);

        return true;

    }


}