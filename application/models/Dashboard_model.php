<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function getChartData($company_id)
    {
       


        $month = date('m');
        $diff=0;

        if($month <= 4 )
        {
            $diff= 12-(4-$month);
        }
        else
        {
            $diff=$month-4;
        }

         for($i=0; $i<=$diff; $i++) {
     $search_array[] =date("M-Y", strtotime( date( 'Y-m-01' )." -$i months"));
   }
    $search_array = array_reverse($search_array); // If you want to reverse...
    //echo "string ".json_encode($search_array);

        $myQuery = "SELECT S.month,
        COALESCE(S.sales, 0) as sales,
        COALESCE(S.tax1, 0) as tax1
        FROM (  SELECT  date_format(date, '%b-%Y') Month,
                SUM(total) Sales,
                SUM(product_tax) tax1
                FROM " . $this->db->dbprefix('sales') . "
                WHERE date >= date_sub( now( ) , INTERVAL ".$diff." MONTH )
                AND company_id =".$company_id."
                GROUP BY date_format(date, '%Y-%m') order by date ) S
            ";
            //echo $myQuery;die();

        $q = $this->db->query($myQuery);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;

            }
            $rem= array();
            $fnd=FALSE;
            $i=0;
            $finalData=array();
            foreach ($search_array as $key1) {
                # code...
                $mdata=null;
                foreach ($data as $key) {
                      //  echo "mon ".$key->month;
                        if($key->month==$key1)
                        {
                            $mdata=$key;
                            $fnd=TRUE;
                            break;
                        }


                }
                if(!$fnd)
                {
                   // echo "<br/> NF ";
                    $rem[]=array('month' =>$key1 ,'sales'=>0,'tax1'=>0 );
                    $finalData[$i]=array('month' =>$key1 ,'sales'=>0,'tax1'=>0 );
                    $fnd=FALSE;
                }
                else
                {
                    // echo "<br/> F ";
                     $fnd=FALSE;
                     $finalData[$i]=$mdata;
                     $mdata=null;

                }
                    $i++;
            }
            foreach ($rem as $k) {
                # code...
                $data[]=$k;
            }


            //echo "data ".json_encode($data);
           // die();
            return $finalData;
        }
        return FALSE;
    }

     public function getChartDataDayWise($company_id)
    {
        
        $data = array();
         $m = date('n');
        $year = date('Y');
        $num = cal_days_in_month(CAL_GREGORIAN, $m, $year);
        for ($i = 1; $i <= $num; $i++) {
            if ($m >= 1 && $m <= 9) { // if i<=9 concate with Mysql.becuase on Mysql query fast in two digit like 01.
                $date = $year . "-" . '0' . $m;
            } else {
                $date = $year . "-" . $m;
            }
            $date = $date . '-' . $i;
           
          // echo " ".$date;

           $myQuery = "SELECT S.saledate,
        COALESCE(S.sales, 0) as sales
        FROM (  SELECT  date_format(date, '%d-%m-%Y') saledate,
                SUM(total) Sales
                FROM " . $this->db->dbprefix('sales') . "
                WHERE date >= '".$date." 00:00:00' and date <= '".$date." 23:59:59'  
                AND company_id =".$company_id."
                GROUP BY date_format(date, '%d-%m-%Y') order by date DESC) S
            ";
       // echo "q ".$myQuery;

        $q = $this->db->query($myQuery);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
           
        }
        else
        {
            //$arr = array('saledate' =>$date , 'sales'=>0);
            $arr = new stdClass();
            
            $darr=explode("-", $date);
            $date=$darr[2]."-".$darr[1]."-".$darr[0];
            $arr->sales=0;
            $arr->saledate=$date;
            $data[] =$arr;
           // echo " ".$date;
        }
        }
        
       // echo " ".json_encode($data);
        
         return $data;
    }
    public function getBestSellerForDash($start_date = NULL, $end_date = NULL)
    {
        if (!$start_date) {
            $start_date = date('Y-m-d', strtotime('first day of this month')) . ' 00:00:00';
        }
        if (!$end_date) {
            $end_date = date('Y-m-d', strtotime('last day of this month')) . ' 23:59:59';
        }

        $this->db
            ->select("product_name, product_code,item_code")
            ->select_sum('sale_items.quantity')
            ->from('sale_items')
            ->join('sales', 'sales.id = sale_items.sale_id', 'left')
            ->join('products', 'products.id = sale_items.product_id', 'left')
            ->where('sales.company_id',$_SESSION['company_id'])
           /* ->where('date >=', $start_date)
            ->where('date <', $end_date)*/
            ->group_by('product_name, product_code')
            ->order_by('sum(lw_sale_items.quantity)', 'desc')
            ->limit(25);//->limit(10);
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    }
    public function getLatestSales()
    {
        $this->db->where('company_id', $_SESSION['company_id']);
        $this->db->order_by('id', 'desc');
        $q = $this->db->get("sales", 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }
    public function getLatestCustomers()
    {
        $this->db->order_by('id', 'desc');
        $q = $this->db->get_where("customers",array('company_id' => $_SESSION['company_id']), 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }
    public function getLatestSuppliers()
    {
        $this->db->order_by('id', 'desc');
        $q = $this->db->get_where("users", array('company_id' => $_SESSION['company_id'],'usertype'=>'sales person'), 5);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
    }
    public function getTopProducts()
    {
        $this->db->select("products.id,products.name,item_code,code,mrp, COALESCE(sum(subtotal), 0) as total_amount, COALESCE(sum(lw_sale_items.unit_quantity), 0) as quantity", FALSE)
        ->from("products")
        ->join('sale_items', 'sale_items.product_id=products.id')
        ->where('products.company_id',$_SESSION['company_id'])
        ->group_by('products.id')
        ->order_by('sum(lw_sale_items.unit_quantity)', 'desc')
        ->limit(5);
            $q=$this->db->get();
            if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }
            return $data;
        }
        return FALSE;
    } 

    public function getAllCompanies()
    {
        $this->db->select('COUNT(id) as total_companies')
        ->from('company');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getAllSalesman()
    {
        $this->db->select('COUNT(id) as total_salesman')
        ->from('users')
        ->where('usertype','sales person');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

    public function getNoOfProductsOfCompany($company_id)
    {
        $this->db->select('COUNT(id) as total_products')
        ->from('products')
        ->where('company_id',$company_id);
        $sql=$this->db->get();
         if ($sql->num_rows() > 0) {
            foreach (($sql->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }

        return false;
    }

    public function getNoOfCustomersOfCompany($company_id)
    {
        $this->db->select('COUNT(id) as total_customers')
        ->from('customers')
        ->where('company_id',$company_id);
        $sql=$this->db->get();
         if ($sql->num_rows() > 0) {
            foreach (($sql->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }

        return false;
    }

    public function getNoOfUsersOfCompany($company_id)
    {
        $this->db->select('COUNT(id) as total_users')
        ->from('users')
        ->where('company_id',$company_id);
        $sql=$this->db->get();
         if ($sql->num_rows() > 0) {
            foreach (($sql->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }

        return false;
    }
    public function getNoOfInvoicesOfCompany($company_id)
    {
        $this->db->select('COUNT(id) as total_invoices')
        ->from('sales')
        ->where('company_id',$company_id);
        $sql=$this->db->get();
         if ($sql->num_rows() > 0) {
            foreach (($sql->result_array()) as $row) {
                $data = $row;
            }
            return $data;
        }

        return false;
    }

    public function getSalesCount()
    {
        $data=array('ytdsales' => 0,'mtdsales'=>0 );
        $this->db->select('sum(total) as ytdsales')
        ->from('sales')
        ->where('date >= ', date('Y-m-d H:i:s', strtotime('first day of january this year')))
        ->where('date <= ', date('Y-m-d H:i:s'));
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            
           $data['ytdsales']=$q->row()->ytdsales;
            
            

        }

        $this->db->select('sum(total) as mtdsales')
        ->from('sales')
        ->where('date >= ', date('Y-m-d H:i:s', strtotime('first day of this month')))
        ->where('date <= ', date('Y-m-d H:i:s'));
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
           
           if($q->row()->mtdsales)
           {
            $data['mtdsales']=$q->row()->mtdsales;
           } 
          }
        return $data;
    }

    public function getSalesCountByCompany()
    {
        $data=array('ytdsales' => 0,'mtdsales'=>0 );
        $this->db->select('sum(total) as ytdsales')
        ->from('sales')
        ->where('sales.company_id',$_SESSION['company_id'])
        ->where('date >= ', date('Y-m-d H:i:s', strtotime('first day of january this year')))
        ->where('date <= ', date('Y-m-d H:i:s'));
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            
           $data['ytdsales']=$q->row()->ytdsales;
            
            

        }

        $this->db->select('sum(total) as mtdsales')
        ->from('sales')
        ->where('sales.company_id',$_SESSION['company_id'])
        ->where('date >= ', date('Y-m-d H:i:s', strtotime('first day of this month')))
        ->where('date <= ', date('Y-m-d H:i:s'));
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
           
           if($q->row()->mtdsales)
           {
            $data['mtdsales']=$q->row()->mtdsales;
           } 
          }
        return $data;
    }
    

    public function getAllSalesmanOfCompany()
    {
        $this->db->select('COUNT(id) as total_salesman')
        ->from('users')
        ->where('company_id',$_SESSION['company_id'])
        ->where('usertype','sales person');
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data = $row;
            }
            return $data;
        }
        return FALSE;
    }

     public function getBitsCount()
    {
        $bits = array('total_bits' => 0);
        if($_SESSION['usertype']=='super admin')
        {
             $this->db->select('COUNT(*) as total_bits')
            ->from('lw_bit')
            ->where('company_id',$_SESSION['company_id']);
        }
        else
        {
           
            $this->db->select('COUNT(*) as total_bits')
            ->from('lw_bit');

        }
        
        $q = $this->db->get();
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data = $row;
            }
            $bits['total_bits']=$q->row()->total_bits;
            
        }
        return $bits;
    }

}