<?php defined('BASEPATH') OR exit('No direct script access allowed');

class DeliveryPerson_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getAssignedSaleOrdersByPersonId($salesman_id)
    {

        //SELECT assign_orders.id AS assign_id, assign_orders.date AS asign_date, assign_orders.delivery_person_id AS assign_person_id,
        // assign_orders.invoice_id AS assign_invoice_id, sale.id AS invoice_id, sale.date AS invoice_date, sale.invoice_serial_no,
        // sale.invoice_number, sale.reference_no, sale.customer_id, sale.customer, sale.biller_id, sale.biller, sale.note, sale.staff_note,
        // sale.total, sale.product_discount, sale.total_discount, sale.order_discount, sale.product_tax, sale.order_tax_id, sale.order_tax,
        // sale.total_tax, sale.shipping, sale.grand_total, sale.sale_status, sale.payment_status, sale.payment_term, sale.total_items,
        // sale.pos, sale.paid, sale.surcharge, sale.weight, sale.hash, sale.total_weight, sale.cgst_total, sale.sgst_total, sale.igst_total,
        // sale.cess_total, sale.company_id, sale.status FROM lw_assigned_invoices_info AS assign_orders, lw_sales AS sale
        // WHERE assign_orders.invoice_id = sale.id AND assign_orders.delivery_person_id = 35

        $query = "SELECT assign_orders.id AS assign_id, assign_orders.date AS asign_date, assign_orders.delivery_person_id AS assign_person_id,
                    assign_orders.invoice_id AS assign_invoice_id, sale.id, sale.date, sale.invoice_serial_no, 
                    sale.invoice_number, sale.reference_no, sale.customer_id, sale.customer, sale.biller_id, sale.biller, sale.note,
                     sale.staff_note, sale.total, sale.product_discount, sale.total_discount, sale.order_discount, sale.product_tax, 
                     sale.order_tax_id, sale.order_tax, sale.total_tax, sale.shipping, sale.grand_total, sale.sale_status, sale.payment_status,
                      sale.payment_term, sale.total_items, sale.pos, sale.paid, sale.surcharge, sale.weight, sale.hash, sale.total_weight,
                       sale.cgst_total, sale.sgst_total, sale.igst_total, sale.cess_total, sale.company_id, sale.status
                        FROM lw_assigned_invoices_info AS assign_orders, lw_sales AS sale
                         WHERE assign_orders.invoice_id = sale.id AND assign_orders.delivery_person_id = " . $salesman_id;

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

}