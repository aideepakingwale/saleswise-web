<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;

class Products extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('products_model');
        $this->load->model('settings_model');
        $this->load->model('customer_model');
        $this->load->model('utils_model');
        $this->load->model('company_model');
        $this->digital_upload_path = 'files/';
        $this->upload_path = 'assets/uploads/';
        $this->thumbs_path = 'assets/uploads/thumbs/';
        $this->image_types = 'gif|jpg|jpeg|png|tif';
        $this->digital_file_types = 'zip|psd|ai|rar|pdf|doc|docx|xls|xlsx|ppt|pptx|gif|jpg|jpeg|png|tif|txt';
        $this->allowed_file_size = '1024';
    }
    
    public function modal_view($id = NULL)
    {
        $data['template']='product/modal_view';
        $data['page']='Product List';
        $data['title']='Product List';
        $data['product']=$this->products_model->getProductById($id);
        $this->admin_layout($data);
    }

    public function index(){
        $data['template']='product/index';
        $data['page']='Product List';
        $data['title']='Product List';
        $data['companies']=$this->customer_model->getAllCompanies();
        $data['products']=$this->products_model->getAllProducts();
        $this->admin_layout($data);
    }
    public function import(){
        $data['template']='product/import_csv';
        $data['page']='Import Product';
        $data['title']='Import Product';

      //  $data['products']=$this->products_model->getAllProducts();
        $this->admin_layout($data);
    }

    public function add()
    {
        $this->load->helper('security');

        $this->form_validation->set_rules('category', "Category", 'required');
        $this->form_validation->set_rules('manufacturer',"Manufacturer", 'required');
        if ($this->input->post('type') == 'standard') {
            //$this->form_validation->set_rules('cost1', "Product Cost", 'required');
            $this->form_validation->set_rules('unit', "Product unit", 'required');
        }
        $this->form_validation->set_rules('weight', "Weight", 'numeric');
          $this->form_validation->set_rules('product_image', "Product Image", 'xss_clean');
        $this->form_validation->set_rules('digital_file', "Digital File", 'xss_clean');
         $this->form_validation->set_rules('userfile', "Product Gallery Images", 'xss_clean');

         if($this->input->post('icode'))
            $item_code=$this->input->post('icode');
         
        else{
        $itemcode = $this->products_model->getItemCode();
        if ($itemcode <= 0) {
            $item_code = 100001;
        } elseif ($itemcode > 0) {
            $item_code = $itemcode + 1;
        }
        }
       // die($_FILES['digital_file']['name']);
        if ($this->form_validation->run() == true){
        $data = array(
            'code' => $this->input->post('code'),
            //'barcode_symbology' => $this->input->post('barcode_symbology'),
            'name' => $this->input->post('name'),
            'type' => $this->input->post('type'),
            'brand' => $this->input->post('brand'),
            'category_id' => $this->input->post('category'),
            'subcategory_id' => $this->input->post('subcategory') ? $this->input->post('subcategory') : 0,

            'product_group_id' => $this->input->post('group') ? $this->input->post('group') : 0,

            'cost' => $this->input->post('cost1'),
            /*'price' => $this->input->post('price'),
            'price2' => $this->input->post('price2'),
            'price3' => $this->input->post('price3'),*/
            'unit' => $this->input->post('unit'),
            'sale_unit' => $this->input->post('sale_unit'),
            'tax_rate' => $this->input->post('tax_rate'),
            'tax_method' => $this->input->post('tax_method'),
            'details' => $this->input->post('details'),
            'product_details' => $this->input->post('product_details'),

            /*'cf1' => $this->input->post('cf1'),
            'cf2' => $this->input->post('cf2'),
            'cf3' => $this->input->post('cf3'),
            'cf4' => $this->input->post('cf4'),
            'cf5' => $this->input->post('cf5'),
            'cf6' => $this->input->post('cf6'),
            'promotion' => $this->input->post('promotion'),
            'promo_price' => $this->input->post('promo_price'),
            'start_date' => $this->input->post('start_date'),
            'end_date' => $this->input->post('end_date'),*/

            'file' => $this->input->post('file_link'),
            // 'slug' => $this->input->post('slug'),
            'weight' => $this->input->post('weight'),
            'mrp' => $this->input->post('mrp'),
            'mrp2' => $this->input->post('mrp2'),
            'mrp3' => $this->input->post('mrp3'),
            //'featured' => $this->input->post('featured'),
            'gst_rate' => $this->input->post('gstrate'),
            'gst_code' => $this->input->post('hsncode'),
            'gst_name' => $this->input->post('goodsname'),
            'cess' => $this->input->post('cess'),
            'manufacturer' => $this->input->post('manufacturer'),
            'product_group_id' => $this->input->post('group') ? $this->input->post('group') : 0,
            'promo_mrp' => $this->input->post('promo_mrp'),
            'item_code' => $item_code,
            'company_id' => $_SESSION['company_id'],
            'unit_price' => $this->input->post('uprice'),
            'dozen_price' => $this->input->post('dprice'),
            'case_size' => $this->input->post('csize'),
            'case_price' => $this->input->post('cprice'),
            'last_updated_date'=>date('Y-m-d H:i:s'),
            'updated_by'=>$_SESSION['user_id'],

        );

            $price=$this->input->post('price');
            $cess_rate=$this->input->post('cess');
            if($cess_rate == null){
                $cess_rate = 0;
            }
            $gst_rate=$this->input->post('gstrate');
            $cgst_rate=$gst_rate/2;
            $tax_method= $this->input->post('tax_method');


            $unit_cost = $price;
            //var pr_tax = item.tax_rate;
            $pr_tax = $gst_rate;
            $pr_tax_val = 0; $pr_tax_rate = 0;

            if($cess_rate!='0.00')
                $pr_tax = ($pr_tax + $cess_rate);


            if ($tax_method == '0') {
                $pr_tax_val = (($unit_cost * $pr_tax) / (100 +$pr_tax));
                $pr_tax_rate = ($pr_tax) + '%';
            } else {
                $pr_tax_val = (($unit_cost * $pr_tax)) / 100;
                $pr_tax_rate = ($pr_tax) + '%';
            }
            $product_tax=0;
            $item_qty=1;
            $product_tax += $pr_tax_val * $item_qty;

            $prod_tax = $pr_tax_val * $item_qty;
            $product_tax += $prod_tax;

            $item_cost = $tax_method == 0 ? ($unit_cost - $pr_tax_val) : ($unit_cost);
            // var gst_amt = item_tax_method == 0 ? formatDecimal(pr_tax_val / 2, 4) : formatDecimal(pr_tax_val / 2);
            $gst_amt = 0;
            // change for cess on item
            if($cess_rate!='0.00')
            {
                $unit_tax = $prod_tax / $pr_tax;
                $cess_amt = ($cess_rate*$unit_tax); //alert('cess-'+cess_amt)
                $total_gst_val = ($prod_tax) - ($cess_amt);//alert('TotalGST-'+total_gst_val);
                $gst_amt = ($total_gst_val/(2*$item_qty));
                echo "cess rate : ".$cess_rate;
            }
            else {
                $gst_amt = $tax_method == 0 ? ($pr_tax_val / 2) : ($pr_tax_val / 2);
                $cess_amt = 0.00;
            }
            //echo "other".$gst_amt;
            $data['cgst_rate']=$cgst_rate;
            $data['sgst_rate']=$cgst_rate;
            $data['cgst_amt']=$gst_amt;
            $data['sgst_amt']=$gst_amt;
            $data['cess_amt']=$cess_amt;
//print_r($data);die();
            $this->load->library('upload');
          if ($this->input->post('type') == 'service') {
              //$data['track_quantity'] = 0;
          } elseif ($this->input->post('type') == 'combo') {
              $total_price = 0;
              $c = sizeof($_POST['combo_item_code']) - 1;
              for ($r = 0; $r <= $c; $r++) {
                  if (isset($_POST['combo_item_code'][$r]) && isset($_POST['combo_item_quantity'][$r]) && isset($_POST['combo_item_price'][$r])) {
                      $items[] = array(
                          'item_code' => $_POST['combo_item_code'][$r],
                          'quantity' => $_POST['combo_item_quantity'][$r],
                          'unit_price' => $_POST['combo_item_price'][$r],
                      );
                  }
                  $total_price += $_POST['combo_item_price'][$r] * $_POST['combo_item_quantity'][$r];
              }
              if ($total_price != $this->input->post('price')) {
                  $this->form_validation->set_rules('combo_price', 'combo_price', 'required');
                  $this->form_validation->set_message('required', lang('pprice_not_match_ciprice'));
              }
            //  $data['track_quantity'] = 0;
          }elseif ($this->input->post('type') == 'digital') {

              if ($_FILES['digital_file']['size'] > 0) {
                  //die($_FILES['digital_file']['size']);
                  $config['upload_path'] = $this->digital_upload_path;
                  $config['allowed_types'] = $this->digital_file_types;
                  $config['max_size'] = $this->allowed_file_size;
                  $config['overwrite'] = FALSE;
                  $config['encrypt_name'] = TRUE;
                  $config['max_filename'] = 25;
                  $this->upload->initialize($config);
                  if (!$this->upload->do_upload('digital_file')) {
                      $error = $this->upload->display_errors();
                      $this->session->set_flashdata('error', $error);
                      redirect("products/add");
                  }
                  $file = $this->upload->file_name;
                  $data['file'] = $file;
              } else {
                  if (!$this->input->post('file_link')) {
                      $this->form_validation->set_rules('digital_file', lang("digital_file"), 'required');
                  }
              }
              $config = NULL;
            //  $data['track_quantity'] = 0;
          }
          if (!isset($items)) {
              $items = NULL;
          }
            if ($_FILES['product_image']['size'] > 0) {

                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->image_types;
                $config['max_size'] = $this->allowed_file_size;
                //$config['max_width'] = $this->Settings->iwidth;
                //$config['max_height'] = $this->Settings->iheight;
                $config['overwrite'] = FALSE;
                $config['max_filename'] = 25;
                $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload('product_image')) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("products/add");
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
                $this->load->library('image_lib');
                $config['image_library'] = 'gd2';
                $config['source_image'] = $this->upload_path . $photo;
                $config['new_image'] = $this->thumbs_path . $photo;
                $config['maintain_ratio'] = TRUE;
                //$config['width'] = $this->Settings->twidth;
                //$config['height'] = $this->Settings->theight;
                $this->image_lib->clear();
                $this->image_lib->initialize($config);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
              /*  if ($this->Settings->watermark) {
                    $this->image_lib->clear();
                    $wm['source_image'] = $this->upload_path . $photo;
                    $wm['wm_text'] = 'Copyright ' . date('Y') . ' - ' . $this->Settings->site_name;
                    $wm['wm_type'] = 'text';
                    $wm['wm_font_path'] = 'system/fonts/texb.ttf';
                    $wm['quality'] = '100';
                    $wm['wm_font_size'] = '16';
                    $wm['wm_font_color'] = '999999';
                    $wm['wm_shadow_color'] = 'CCCCCC';
                    $wm['wm_vrt_alignment'] = 'top';
                    $wm['wm_hor_alignment'] = 'left';
                    $wm['wm_padding'] = '10';
                    $this->image_lib->initialize($wm);
                    $this->image_lib->watermark();
                }*/
                $this->image_lib->clear();
                $config = NULL;
            }

            if ($_FILES['userfile']['name'][0] != "") {

                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->image_types;
                $config['max_size'] = $this->allowed_file_size;
                //$config['max_width'] = $this->Settings->iwidth;
                //$config['max_height'] = $this->Settings->iheight;
                $config['overwrite'] = FALSE;
                $config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $files = $_FILES;
                $cpt = count($_FILES['userfile']['name']);
                for ($i = 0; $i < $cpt; $i++) {

                    $_FILES['userfile']['name'] = $files['userfile']['name'][$i];
                    $_FILES['userfile']['type'] = $files['userfile']['type'][$i];
                    $_FILES['userfile']['tmp_name'] = $files['userfile']['tmp_name'][$i];
                    $_FILES['userfile']['error'] = $files['userfile']['error'][$i];
                    $_FILES['userfile']['size'] = $files['userfile']['size'][$i];

                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload('userfile')) {
                        $error = $this->upload->display_errors();
                        $this->session->set_flashdata('error', $error);
                       redirect("products/add");
                    } //else {

                        $pho = $this->upload->file_name;

                        $photos[] = $pho;

                        $this->load->library('image_lib');
                        $config['image_library'] = 'gd2';
                        $config['source_image'] = $this->upload_path . $pho;
                        $config['new_image'] = $this->thumbs_path . $pho;
                        $config['maintain_ratio'] = TRUE;
                      //  $config['width'] = $this->Settings->twidth;
                       // $config['height'] = $this->Settings->theight;

                        $this->image_lib->initialize($config);

                        if (!$this->image_lib->resize()) {
                            echo $this->image_lib->display_errors();
                        }

                        /* if ($this->Settings->watermark) {
                            $this->image_lib->clear();
                            $wm['source_image'] = $this->upload_path . $pho;
                            $wm['wm_text'] = 'Copyright ' . date('Y') . ' - ' . $this->Settings->site_name;
                            $wm['wm_type'] = 'text';
                            $wm['wm_font_path'] = 'system/fonts/texb.ttf';
                            $wm['quality'] = '100';
                            $wm['wm_font_size'] = '16';
                            $wm['wm_font_color'] = '999999';
                            $wm['wm_shadow_color'] = 'CCCCCC';
                            $wm['wm_vrt_alignment'] = 'top';
                            $wm['wm_hor_alignment'] = 'left';
                            $wm['wm_padding'] = '10';
                            $this->image_lib->initialize($wm);
                            $this->image_lib->watermark();
                        }*/

                        $this->image_lib->clear();
                   // }
                }
                $config = NULL;
            } else {
                $photos = NULL;
            }

        //   }
    }
//print_r($data);die();

        if ($this->form_validation->run() == true && $this->products_model->addProduct($data,$items,$photos)) {
       // if ($this->products_model->addProduct($data)) {
            $this->session->set_flashdata('message', "Product Added Successfully");
            redirect('productList');
        } else {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data['template']='product/add';
            $data['page']='Add Product';
            $data['title']='Add Product';
        $data['manufacturer']=$this->settings_model->getAllManufacturers();
        $data['categories']=$this->settings_model->getCategories();
        $data['units']=$this->settings_model->getAllUnits();
        $this->admin_layout($data);
        }
    }


    public function edit_product($id=NULL)
    {
        if (!isset($_SESSION['usertype']))
            redirect('login');
        $this->load->helper('security');

        $this->form_validation->set_rules('category', "Category", 'required');
        $this->form_validation->set_rules('manufacturer',"Manufacturer", 'required');
        if ($this->input->post('type') == 'standard') {
          //  $this->form_validation->set_rules('cost1', "Product cost", 'required');
            $this->form_validation->set_rules('unit', "Product unit", 'required');
        }
        // if ($this->input->post('barcode_symbology') == 'ean13') {
        //    $this->form_validation->set_rules('code', lang("product_code"), 'min_length[13]|max_length[13]');
        // }

        // $this->form_validation->set_rules('slug', lang("slug"), 'is_unique[products.slug]|alpha_dash');
         $this->form_validation->set_rules('weight', "Weight", 'numeric');
          $this->form_validation->set_rules('product_image', "Product Image", 'xss_clean');
        $this->form_validation->set_rules('digital_file', "Digital File", 'xss_clean');
         $this->form_validation->set_rules('userfile', "Product Gallery Images", 'xss_clean');
        //  if ($this->form_validation->run() == true) {
        //  $tax_rate = $this->input->post('tax_rate') ? $this->site->getTaxRateByID($this->input->post('tax_rate')) : NULL;

        
        $item_code = $this->input->post('icode');
        if ($item_code <= 0) {
            $item_code = 100001;
        } 
        $id=$this->input->post('id')?$this->input->post('id'):$id;
        // die($_FILES['digital_file']['name']);
        if ($this->form_validation->run() == true){
            $data = array(
                'code' => $this->input->post('code'),
                //'barcode_symbology' => $this->input->post('barcode_symbology'),
                'name' => $this->input->post('name'),
                'type' => $this->input->post('type'),
                'brand' => $this->input->post('brand'),
                'category_id' => $this->input->post('category'),
                'subcategory_id' => $this->input->post('subcategory') ? $this->input->post('subcategory') : 0,

                'product_group_id' => $this->input->post('group') ? $this->input->post('group') : 0,

                'cost' => $this->input->post('cost1'),
                /*'price' => $this->input->post('price'),
                'price2' => $this->input->post('price2'),
                'price3' => $this->input->post('price3'),*/
                'unit' => $this->input->post('unit'),
                'sale_unit' => $this->input->post('sale_unit'),
                'tax_rate' => $this->input->post('tax_rate'),
                'tax_method' => $this->input->post('tax_method'),
                'details' => $this->input->post('details'),
                'product_details' => $this->input->post('product_details'),

                /*'cf1' => $this->input->post('cf1'),
                'cf2' => $this->input->post('cf2'),
                'cf3' => $this->input->post('cf3'),
                'cf4' => $this->input->post('cf4'),
                'cf5' => $this->input->post('cf5'),
                'cf6' => $this->input->post('cf6'),
                'promotion' => $this->input->post('promotion'),
                'promo_price' => $this->input->post('promo_price'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => $this->input->post('end_date'),*/

                'file' => $this->input->post('file_link'),
                // 'slug' => $this->input->post('slug'),
                'weight' => $this->input->post('weight'),
                'mrp' => $this->input->post('mrp'),
                'mrp2' => $this->input->post('mrp2'),
                'mrp3' => $this->input->post('mrp3'),
                //'featured' => $this->input->post('featured'),
                'gst_rate' => $this->input->post('gstrate'),
                'gst_code' => $this->input->post('hsncode'),
                'gst_name' => $this->input->post('goodsname'),
                'cess' => $this->input->post('cess'),
                'manufacturer' => $this->input->post('manufacturer'),
                'product_group_id' => $this->input->post('group') ? $this->input->post('group') : 0,
                'promo_mrp' => $this->input->post('promo_mrp'),
                'item_code' => $item_code,
                'company_id' => $_SESSION['company_id'],
                'unit_price' => $this->input->post('uprice'),
                'dozen_price' => $this->input->post('dprice'),
                'case_size' => $this->input->post('csize'),
                'case_price' => $this->input->post('cprice'),
                'last_updated_date'=>date('Y-m-d H:i:s'),
                'updated_by'=>$_SESSION['user_id'],

            );
            $price=$this->input->post('price');
            $cess_rate=$this->input->post('cess');
            $gst_rate=$this->input->post('gstrate');
            $cgst_rate=$gst_rate/2;
           $tax_method= $this->input->post('tax_method');


            $unit_cost = $price;
            //var pr_tax = item.tax_rate;
            $pr_tax = $gst_rate;
            $pr_tax_val = 0; $pr_tax_rate = 0;

            if($cess_rate!='0.00')
                $pr_tax = ($pr_tax + $cess_rate);


            if ($tax_method == '0') {
                $pr_tax_val = (($unit_cost * $pr_tax) / (100 +$pr_tax));
                $pr_tax_rate = ($pr_tax) + '%';
            } else {
                $pr_tax_val = (($unit_cost * $pr_tax)) / 100;
                $pr_tax_rate = ($pr_tax) + '%';
            }
            $item_qty=1;
           // $product_tax += $pr_tax_val * $item_qty;
            $product_tax=0;
            $prod_tax = $pr_tax_val * $item_qty;
            $product_tax += $prod_tax;

            $item_cost = $tax_method == 0 ? ($unit_cost - $pr_tax_val) : ($unit_cost);
           // var gst_amt = item_tax_method == 0 ? formatDecimal(pr_tax_val / 2, 4) : formatDecimal(pr_tax_val / 2);

            // change for cess on item
            if($cess_rate!='0.00')
            {
                $unit_tax = $prod_tax / $pr_tax;
                $cess_amt = ($cess_rate*$unit_tax); //alert('cess-'+cess_amt)
                $total_gst_val = ($prod_tax) - ($cess_amt);//alert('TotalGST-'+total_gst_val);
                $gst_amt = ($total_gst_val/(2*$item_qty));
            }
            else {
                $gst_amt = $tax_method == 0 ? ($pr_tax_val / 2) : ($pr_tax_val / 2);
                $cess_amt = 0.00;
            }
            $data['cgst_rate']=$gst_rate/2;
            $data['sgst_rate']=$gst_rate/2;
            $data['cgst_amt']=$gst_amt;
            $data['sgst_amt']=$gst_amt;
            $data['cess_amt']=$cess_amt;
         //   echo $gst_amt.' , '.$cess_amt.' , '.$total_gst_val.'<br>';die();


            /*        if (supstate == shopState) {
                        var sgst_amt = gst_amt * item_qty;
                        var cgst_amt = gst_amt * item_qty;
                        var cgst_per = item_gstrate / 2;
                        var sgst_per = item_gstrate / 2;
                        var igst_amt = 0, igst_per = 0;
                    }
                    else {
                        var igst_amt = gst_amt * item_qty * 2;
                        var igst_per = item_gstrate;
                        sgst_amt = 0.00;
                        cgst_amt = 0.00;
                        var cgst_per = 0;
                        var sgst_per = 0;
                    }

        */
//print_r($data);die();
            $this->load->library('upload');
            if ($this->input->post('type') == 'service') {
                //$data['track_quantity'] = 0;
            } elseif ($this->input->post('type') == 'combo') {
                $total_price = 0;
                $c = sizeof($_POST['combo_item_code']) - 1;
                for ($r = 0; $r <= $c; $r++) {
                    if (isset($_POST['combo_item_code'][$r]) && isset($_POST['combo_item_quantity'][$r]) && isset($_POST['combo_item_price'][$r])) {
                        $items[] = array(
                            'item_code' => $_POST['combo_item_code'][$r],
                            'quantity' => $_POST['combo_item_quantity'][$r],
                            'unit_price' => $_POST['combo_item_price'][$r],
                        );
                    }
                    $total_price += $_POST['combo_item_price'][$r] * $_POST['combo_item_quantity'][$r];
                }
                if ($total_price != $this->input->post('price')) {
                    $this->form_validation->set_rules('combo_price', 'combo_price', 'required');
                    $this->form_validation->set_message('required', lang('pprice_not_match_ciprice'));
                }
                //  $data['track_quantity'] = 0;
            }elseif ($this->input->post('type') == 'digital') {

                if ($_FILES['digital_file']['size'] > 0) {
                    //die($_FILES['digital_file']['size']);
                    $config['upload_path'] = $this->digital_upload_path;
                    $config['allowed_types'] = $this->digital_file_types;
                    $config['max_size'] = $this->allowed_file_size;
                    $config['overwrite'] = FALSE;
                   // $config['encrypt_name'] = TRUE;
                    $config['max_filename'] = 25;
                    $this->upload->initialize($config);
                    if (!$this->upload->do_upload('digital_file')) {
                        $error = $this->upload->display_errors();
                        $this->session->set_flashdata('error', $error);
                        redirect("products/add");
                    }
                    $file = $this->upload->file_name;
                    $data['file'] = $file;
                } else {
                    if (!$this->input->post('file_link')) {
                        $this->form_validation->set_rules('digital_file', lang("digital_file"), 'required');
                    }
                }
                $config = NULL;
                //  $data['track_quantity'] = 0;
            }
            if (!isset($items)) {
                $items = NULL;
            }
            if ($_FILES['product_image']['size'] > 0) {

                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->image_types;
                $config['max_size'] = $this->allowed_file_size;
                //$config['max_width'] = $this->Settings->iwidth;
                //$config['max_height'] = $this->Settings->iheight;
                $config['overwrite'] = FALSE;
                $config['max_filename'] = 25;
               // $config['encrypt_name'] = TRUE;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload('product_image')) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("products/add");
                }
                $photo = $this->upload->file_name;
                $data['image'] = $photo;
                $this->load->library('image_lib');
                $config['image_library'] = 'gd2';
                $config['source_image'] = $this->upload_path . $photo;
                $config['new_image'] = $this->thumbs_path . $photo;
                $config['maintain_ratio'] = TRUE;
                //$config['width'] = $this->Settings->twidth;
                //$config['height'] = $this->Settings->theight;
                $this->image_lib->clear();
                $this->image_lib->initialize($config);
                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
                /*  if ($this->Settings->watermark) {
                      $this->image_lib->clear();
                      $wm['source_image'] = $this->upload_path . $photo;
                      $wm['wm_text'] = 'Copyright ' . date('Y') . ' - ' . $this->Settings->site_name;
                      $wm['wm_type'] = 'text';
                      $wm['wm_font_path'] = 'system/fonts/texb.ttf';
                      $wm['quality'] = '100';
                      $wm['wm_font_size'] = '16';
                      $wm['wm_font_color'] = '999999';
                      $wm['wm_shadow_color'] = 'CCCCCC';
                      $wm['wm_vrt_alignment'] = 'top';
                      $wm['wm_hor_alignment'] = 'left';
                      $wm['wm_padding'] = '10';
                      $this->image_lib->initialize($wm);
                      $this->image_lib->watermark();
                  }*/
                $this->image_lib->clear();
                $config = NULL;
            }

            if ($_FILES['userfile']['name'][0] != "") {

                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->image_types;
                $config['max_size'] = $this->allowed_file_size;
                //$config['max_width'] = $this->Settings->iwidth;
                //$config['max_height'] = $this->Settings->iheight;
                $config['overwrite'] = FALSE;
               // $config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $files = $_FILES;
                $cpt = count($_FILES['userfile']['name']);
                for ($i = 0; $i < $cpt; $i++) {

                    $_FILES['userfile']['name'] = $files['userfile']['name'][$i];
                    $_FILES['userfile']['type'] = $files['userfile']['type'][$i];
                    $_FILES['userfile']['tmp_name'] = $files['userfile']['tmp_name'][$i];
                    $_FILES['userfile']['error'] = $files['userfile']['error'][$i];
                    $_FILES['userfile']['size'] = $files['userfile']['size'][$i];

                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload('userfile')) {
                        $error = $this->upload->display_errors();
                        $this->session->set_flashdata('error', $error);
                        redirect("products/add");
                    } //else {

                    $pho = $this->upload->file_name;

                    $photos[] = $pho;

                    $this->load->library('image_lib');
                    $config['image_library'] = 'gd2';
                    $config['source_image'] = $this->upload_path . $pho;
                    $config['new_image'] = $this->thumbs_path . $pho;
                    $config['maintain_ratio'] = TRUE;
                    //  $config['width'] = $this->Settings->twidth;
                    // $config['height'] = $this->Settings->theight;

                    $this->image_lib->initialize($config);

                    if (!$this->image_lib->resize()) {
                        echo $this->image_lib->display_errors();
                    }

                    /* if ($this->Settings->watermark) {
                        $this->image_lib->clear();
                        $wm['source_image'] = $this->upload_path . $pho;
                        $wm['wm_text'] = 'Copyright ' . date('Y') . ' - ' . $this->Settings->site_name;
                        $wm['wm_type'] = 'text';
                        $wm['wm_font_path'] = 'system/fonts/texb.ttf';
                        $wm['quality'] = '100';
                        $wm['wm_font_size'] = '16';
                        $wm['wm_font_color'] = '999999';
                        $wm['wm_shadow_color'] = 'CCCCCC';
                        $wm['wm_vrt_alignment'] = 'top';
                        $wm['wm_hor_alignment'] = 'left';
                        $wm['wm_padding'] = '10';
                        $this->image_lib->initialize($wm);
                        $this->image_lib->watermark();
                    }*/

                    $this->image_lib->clear();
                    // }
                }
                $config = NULL;
            } else {
                $photos = NULL;
            }

            //   }
        }
//print_r($data);die();

        if ($this->form_validation->run() == true && $this->products_model->updateProduct($id,$data,$items,$photos)) {
            $_SESSION['success']="Product details updated successfully.";
            redirect('productList');
        } else {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $data1=$this->products_model->getProductById($id);
            $company=$this->customer_model->getCompanyById($data1->company_id);
            if($_SESSION['usertype']=='customer admin'){
            if($data1->company_id==$_SESSION['company_id'])
            {
                $data['template']='product/edit';
                $data['page']='Edit Product';
                $data['title']='Edit Product';
                $data['manufacturer']=$this->settings_model->getAllManufacturers();
                $data['categories']=$this->settings_model->getCategories();
                $data['units']=$this->settings_model->getAllUnits();
                $data['product']=$this->products_model->getProductById($id);
                $this->admin_layout($data);
            
            }else
            {
                $_SESSION['error']="You dont have permission";
                $data['template']='product/index';
                $data['page']='Product List';
                $data['title']='Product List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['products']=$this->products_model->getAllProducts();
                $this->admin_layout($data);
            }
        }else
        {
            $_SESSION['error']="You cant edit product";
                $data['template']='product/index';
                $data['page']='Product List';
                $data['title']='Product List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['products']=$this->products_model->getAllProducts();
                $this->admin_layout($data);
        }
        }
        
    }


    public function delete($id){
        if($_SESSION['usertype']=='customer admin'){
            $data1=$this->products_model->getProductById($id);
            if($data1->company_id==$_SESSION['company_id'])
            {
                if($this->products_model->delete($id)){
                    redirect('productList');
                }else{
                redirect('productList');
                }
            }else{
                $_SESSION['error']="You dont have permission";
                redirect('sales');
            }
        }else
        {
            if($this->products_model->delete($id)){
                    redirect('productList');
                }else{
                redirect('productList');
                }
        }
    }

    function getSubCategories($category_id = NULL)
    {
        $category_id=$this->input->post('category_id');
        if ($rows = $this->products_model->getSubCategories($category_id)) {
            $data = json_encode($rows);
        } else {
            $data = json_encode(NULL);

        }
        echo $data;

    }
    function getbrands()
    {
        $manufacturer_id=$this->input->post('manufacturer_id');
        if ($rows = $this->products_model->getbrands($manufacturer_id)) {
            $data = json_encode($rows);
        } else {

            $data = json_encode(NULL);

        }
        echo $data;

    }

    function getProductGroupList()
    {
        $category_id=$this->input->post('category_id');
        $subcategory_id=$this->input->post('subcategory_id');
        if ($rows = $this->products_model->getProductGroupList($category_id,$subcategory_id)) {
            $data = json_encode($rows);
        } else {
            $data = json_encode(NULL);

        }
        echo $data;
    }

    function add_manufacturer(){
        $name=$this->input->post('name');
        $rows=$this->products_model->add_manufacturer($name);
        if($rows){
            echo $rows;
        }else {
            echo 0;
        }
    }

    function add_brand(){
        $name=$this->input->post('name');
        $manufacturer=$this->input->post('manufacturer');
        $rows=$this->products_model->addBrand($name,$manufacturer);
        if($rows){
            echo $rows;
        }else {
            echo 0;
        }
    }

    function add_category(){
        $name=$this->input->post('name');
        $parent_cat=$this->input->post('parent_cat');
        $rows=$this->products_model->addCategory($name,$parent_cat);
        if($rows){
            echo $rows;
        }else {
            echo 0;
        }
    }


    public function getUnitById(){
        $unit=$this->input->post('unit');
        if($rows=$this->products_model->getUnitById($unit)){
            echo $rows;
        }else{
            echo null;
        }
    }




    function GST_results($search='',$type='',$srcby='')
    {


        if ( $search!='' ) {

            echo $this->products_model->get_gst_autopopulate($search, $type, $srcby);

        }


    }

    function GST_rates()
    {
        $search = $this->input->post('srcstr');
        $srcby = $this->input->post('searchby');

        if ( $search!='' ) {

            echo $this->products_model->get_gst_Rate($search,  $srcby);

        }


    }


    function import_csv()
    {
        $this->load->helper('security');
        $this->form_validation->set_rules('userfile', "upload_file", 'xss_clean');
        if ($this->form_validation->run() == true)
         {
            if (isset($_FILES["userfile"])) 
            {
                $this->load->library('upload');
                $config['upload_path'] = 'files/';
                $config['allowed_types'] = 'csv';
                $config['max_size'] = 1024;
                $config['overwrite'] = TRUE;
                $config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) 
                {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect("products/import_csv");
                }
                $csv = $this->upload->file_name;
                $arrResult = array();
                $handle = fopen('files/' . $csv, "r");
                if ($handle) 
                {
                    while (($row = fgetcsv($handle, 5000, ",")) !== FALSE) {
                        $arrResult[] = $row;
                    }
                    fclose($handle);
                }              
                $this->db->where('company_id', $_SESSION['company_id']);
                $count=$this->db->count_all_results('products');
               
                $company =$this->company_model->getCompanyDetailById($_SESSION['company_id']);
                if (($company['no_of_products'] > ($count+(sizeof($arrResult)-1))) || ($company['no_of_products'] == 0))
                {
                    $titles = array_shift($arrResult);
                    $keys = array('ITEM_CODE','ITEM_NAME','UOM', 'GST_TAX_PERC','CP' ,'CURRENT_MRP', 'BARCODE','CAT', 'SUBCAT','GROUP','BRAND','MANUF','HSN','PER_UNIT_PRICE','PER_DOZEN_PRICE','PRODUCTS_IN_CASE','PER_CASE_PRICE','WEIGHT','GOODS_NAME','CESS','TAX_METHOD');
                    if(sizeof($titles)===sizeof($keys))
                    {
                           
                        $final = array();
                        foreach ($arrResult as $key => $value) 
                        {
                            $final[] = array_combine($keys, $value);
                        }
                        $rw = 2;
                        $items = array();
                        
                        foreach ($final as $csv_pr) 
                        {   
                            /*if (!$this->products_model->getProductByCode(trim($csv_pr['ITEM_CODE']))) 
                            {*/
                              //  if($csv_pr['BARCODE'][0]=='B')
                               // {
                                 if(trim($csv_pr['BARCODE'])!='')
                                 {
                                    if($csv_pr['BARCODE'][0]!='B')
                                    {
                                        $_SESSION['error']='Barcode field is not in proper format';
                                        unlink('files/' . $csv);
                                        redirect('products/import');

                                    }

                                 }
                                 
                               
                                $item_code = $this->products_model->getCategoryByOnlyCode(trim($csv_pr['CAT']));
                                $prsubcat = '';$group = '';$sale_unit ='';$base_unit='';
                                $cgst_rate=0;$gst_amt=0;$cess_amt=0;
                                

                                if (trim($csv_pr['BARCODE']) == '') 
                                {
                                    $csv_pr['BARCODE'] = '';
                                }
                                if (trim($csv_pr['CAT']) == '#N/A') 
                                {
                                    $csv_pr['CAT'] = '';
                                    $catd = '';
                                } else 
                                {
                                    trim($csv_pr['CAT']);
                                    $parent_id = '0';
                                    $catd = $this->products_model->getCategoryByCode(trim($csv_pr['CAT']), $parent_id);
                                }


                                $unit = $this->products_model->getUnitByCode(trim($csv_pr['UOM']));

                                $base_unit = $unit ? $unit : NULL;

                                $sale_unit = $base_unit;
                                //$purcahse_unit = $base_unit;

                                if ($base_unit) 
                                {
                                    $units = $this->products_model->getUnitsByBUID($base_unit);
                                    foreach ($units as $u) 
                                    {
                                        if ($u->code == trim($csv_pr['UOM'])) 
                                        {
                                            $sale_unit = $u->id;
                                        }
                                    }
                                } else 
                                {
                                    $_SESSION['error']='Please check unit.Unit is empty';
                                    redirect("products/import_csv");
                                }


                                if (trim($csv_pr['SUBCAT']) == '#N/A') 
                                {
                                    $csv_pr['SUBCAT'] = '';
                                    $prsubcat = '';
                                } else 
                                {
                                    if(!empty($csv_pr['SUBCAT']))
                                    {
                                        trim($csv_pr['SUBCAT']);
                                        $prsubcat = $this->products_model->getCategoryByCode(trim($csv_pr['SUBCAT']), ($catd ? $catd : 0));
                                    }
                                }


                                if (trim($csv_pr['MANUF']) == '#N/A') 
                                {
                                    $csv_pr['MANUF'] = '';
                                    $manufacturer = '';
                                } else 
                                {
                                    trim($csv_pr['MANUF']);
                                    $manufacturer = $this->products_model->getManufacturerByName(trim($csv_pr['MANUF']));
                                }
                                if (trim($csv_pr['BRAND']) == '#N/A') 
                                {
                                    $csv_pr['BRAND'] = '';
                                    $brand = '';
                                } else 
                                {
                                    if(!empty($csv_pr['BRAND']))
                                    {
                                        trim($csv_pr['BRAND']);
                                        $brand = $this->products_model->getBrandByName(trim($csv_pr['BRAND']), $manufacturer);
                                    }
                                }

                                if (trim($csv_pr['GROUP']) == '#N/A') 
                                {
                                    $csv_pr['GROUP'] = '';
                                    $group = '';
                                } else 
                                {
                                    if(!empty($csv_pr['GROUP']))
                                    {
                                        trim($csv_pr['GROUP']);
                                        $group = $this->products_model->getGroupByName(trim($csv_pr['GROUP']), ($catd ? $catd : 0), ($prsubcat ? $prsubcat : 0));
                                    }
                                }
                                if(trim($csv_pr['TAX_METHOD'])=='Inclusive')
                                    $tax_method='0';
                                else
                                    $tax_method='1';
                                $price=0;
                                $cess_rate=trim($csv_pr['CESS']);
                                if($cess_rate == null){
                                    $cess_rate = 0;
                                }
                                $gst_rate=trim($csv_pr['GST_TAX_PERC']);
                                $cgst_rate=$gst_rate/2;
                                $tax_method= $tax_method;
                                $unit_cost = $price;
                                //var pr_tax = item.tax_rate;
                                $pr_tax = $gst_rate;
                                $pr_tax_val = 0; $pr_tax_rate = 0;

                                if($cess_rate!='0.00')
                                    $pr_tax = ($pr_tax + $cess_rate);


                                if ($tax_method == '0') 
                                {
                                    $pr_tax_val = (($unit_cost * $pr_tax) / (100 +$pr_tax));
                                    $pr_tax_rate = ($pr_tax) + '%';
                                } else 
                                {
                                    $pr_tax_val = (($unit_cost * $pr_tax)) / 100;
                                    $pr_tax_rate = ($pr_tax) + '%';
                                }
                                $product_tax=0;
                                $item_qty=1;
                                $product_tax += $pr_tax_val * $item_qty;

                                $prod_tax = $pr_tax_val * $item_qty;
                                $product_tax += $prod_tax;

                                $item_cost = $tax_method == 0 ? ($unit_cost - $pr_tax_val) : ($unit_cost);
                                // var gst_amt = item_tax_method == 0 ? formatDecimal(pr_tax_val / 2, 4) : formatDecimal(pr_tax_val / 2);
                                $gst_amt = 0;
                                // change for cess on item
                                if($cess_rate!='0.00')
                                {
                                    $unit_tax = $prod_tax / $pr_tax;
                                    $cess_amt = ($cess_rate*$unit_tax); //alert('cess-'+cess_amt)
                                    $total_gst_val = ($prod_tax) - ($cess_amt);//alert('TotalGST-'+total_gst_val);
                                    $gst_amt = ($total_gst_val/(2*$item_qty));
                                    echo "cess rate : ".$cess_rate;
                                }
                                else 
                                {
                                    $gst_amt = $tax_method == 0 ? ($pr_tax_val / 2) : ($pr_tax_val / 2);
                                    $cess_amt = 0.00;
                                }
                                
                                //print_r(ini_set('precision',20))
                               /* $conveted_barcode = ''.((integer)$csv_pr['BARCODE']);
                                print_r((float)$csv_pr['BARCODE']);die;*/

                        $items[] = array(
                            'type'=>'standard',
                            'item_code' => trim($csv_pr['ITEM_CODE']),
                            'name' => strtoupper(trim($csv_pr['ITEM_NAME'])),
                            'unit' => $unit,
                            'sale_unit'=>$sale_unit,
                            'gst_rate' => trim($csv_pr['GST_TAX_PERC']),
                            'mrp' => trim($csv_pr['CURRENT_MRP']),
                            
                            'code' => ltrim($csv_pr['BARCODE'],'B'),
                            'category_id' => $catd,
                            'subcategory_id' => $prsubcat ? $prsubcat : 0,
                            'product_group_id' => ($group ? $group : 0),
                            'brand' => ($brand ? $brand : 0),
                            'manufacturer' => ($manufacturer ? $manufacturer : 0),
                            'gst_code' => trim($csv_pr['HSN']),
                            'cost' => trim($csv_pr['CP']),
                            'unit_price' => trim($csv_pr['PER_UNIT_PRICE']),
                            'dozen_price' => trim($csv_pr['PER_DOZEN_PRICE']),
                            'case_size' => trim($csv_pr['PRODUCTS_IN_CASE']),
                            'case_price ' => trim($csv_pr['PER_CASE_PRICE']),
                            'weight' => trim($csv_pr['WEIGHT']),
                            'gst_name' => strtoupper(trim($csv_pr['GOODS_NAME'])),
                            'cess' => trim($csv_pr['CESS']),
                            'company_id' => $_SESSION['company_id'],
                            'last_updated_date'=>date('Y-m-d H:i:s'),
                            'updated_by'=>$_SESSION['user_id'],
                            'tax_method'=>$tax_method,
                            'cgst_rate'=>$cgst_rate,
                            'sgst_rate'=>$cgst_rate,
                            'cgst_amt'=>$gst_amt,
                            'sgst_amt'=>$gst_amt,
                            'cess_amt'=>$cess_amt,

                        );

                        

                       
                        $rw++;
                    }
                  /*  else
                    {
                        $_SESSION['error']='Barcode field is not in proper format';
                        unlink('files/' . $csv);
                        redirect('products/import');
                    }
                       */ 
                    /*}else
                    {
                        $_SESSION['error']='check product code,code already exist';
                            redirect('products/import');
                    }*/
                    }
                }else
                {
                    $_SESSION['error']='Please import valide csv';
                    unlink('files/' . $csv);
                    redirect('products/import');
                }
                 
               
                }else
                {
                    $_SESSION['error']='You can not add more products. To add more more products please contact with owner.';
                    unlink('files/' . $csv);
                            redirect('products');
                }
            
            }
        
        
        if ($this->form_validation->run() == true && $prs = $this->products_model->add_products($items)) {
            $_SESSION['success'] ='Product added successfully';
            unlink('files/' . $csv);
            redirect('products/import');
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));

            $this->data['userfile'] = array('name' => 'userfile',
                'id' => 'userfile',
                'type' => 'text',
                'value' => $this->form_validation->set_value('userfile')
            );
            redirect('products/import');

        }
    }

    function product_actions()
    {

        $this->form_validation->set_rules('form_action', lang("form_action"), 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        $this->products_model->delete($id);
                    }
                    $this->session->set_flashdata('message', "Product deleted successfully");
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel') {
                     $excel = new Spreadsheet();
                    $excel->setActiveSheetIndex(0);
                    $excel->getActiveSheet()->setTitle('Products');
                    $excel->getActiveSheet()->SetCellValue('A1', 'Name');
                    $excel->getActiveSheet()->SetCellValue('B1', 'Code');
                    $excel->getActiveSheet()->SetCellValue('C1', 'Unit');
                    $excel->getActiveSheet()->SetCellValue('D1', 'Cost');
                    $excel->getActiveSheet()->SetCellValue('E1', 'Category');
                    $excel->getActiveSheet()->SetCellValue('F1', 'Subcategory');
                    $excel->getActiveSheet()->SetCellValue('G1', 'Brand');
                    $excel->getActiveSheet()->SetCellValue('H1', 'Weight');
                    $excel->getActiveSheet()->SetCellValue('I1', 'MRP');
                    $excel->getActiveSheet()->SetCellValue('J1', 'Tax rate');
                    $excel->getActiveSheet()->SetCellValue('K1', 'Tax method');
                    $excel->getActiveSheet()->SetCellValue('L1', 'Goods Name');
                    $excel->getActiveSheet()->SetCellValue('M1', 'Cess');
                    $excel->getActiveSheet()->SetCellValue('N1', 'Product Group');
                    $excel->getActiveSheet()->SetCellValue('O1', 'Manufacturer');
                    $excel->getActiveSheet()->SetCellValue('P1', 'Barcode');
                    $excel->getActiveSheet()->SetCellValue('Q1', 'Per Unit Price');
                    $excel->getActiveSheet()->SetCellValue('R1', 'Per Dozen Price');
                    $excel->getActiveSheet()->SetCellValue('S1', 'Products In Case');
                    $excel->getActiveSheet()->SetCellValue('T1', 'Per Case Price');
                    $excel->getActiveSheet()->SetCellValue('U1', 'Sale Unit');
                    $excel->getActiveSheet()->SetCellValue('V1', 'Hsn');
                
                    $row = 2;
                    foreach ($_POST['val'] as $id) {
                        $product = $this->products_model->getProductDetail($id);
                        $brand = $this->products_model->getBrandByID($product->brand);
                        $category=$this->products_model->getCategoryByID($product->category_id);
                        $subcategory=$this->products_model->getCategoryByID($product->subcategory_id);
                        $product_group=$this->products_model->getProductGroupByID($product->product_group_id);
                        $manufacturer =$this->products_model->getmanufacturerByID($product->manufacturer);
                        $base_unit = $sale_unit = $purchase_unit = '';
                        if ($units = $this->products_model->getUnitsByID($product->unit)) {
                                if ($units->id == $product->unit) {
                                    $base_unit = $units->name;
                                }
                                if ($units->id == $product->sale_unit) {
                                    $sale_unit = $units->name;
                                }
                        }
                        $excel->getActiveSheet()->SetCellValue('A' . $row, $product->name);
                        $excel->getActiveSheet()->SetCellValue('B' . $row, $product->item_code);
                        $excel->getActiveSheet()->SetCellValue('C' . $row, $base_unit);
                        $excel->getActiveSheet()->SetCellValue('D' . $row, $product->cost);
                        $excel->getActiveSheet()->SetCellValue('E' . $row, $category ? $category : '');
                        $excel->getActiveSheet()->SetCellValue('F' . $row, $subcategory ? $subcategory :'');
                        $excel->getActiveSheet()->SetCellValue('G' . $row, ($brand ? $brand : ''));
                        $excel->getActiveSheet()->SetCellValue('H' . $row, $product->weight);
                        $excel->getActiveSheet()->SetCellValue('I' . $row, $product->mrp);
                        $excel->getActiveSheet()->SetCellValue('J' . $row, $product->gst_rate);
                        $excel->getActiveSheet()->SetCellValue('K' . $row, $product->tax_method ? 'exclusive' : 'inclusive');
                        $excel->getActiveSheet()->SetCellValue('L' . $row, $product->gst_name);
                        $excel->getActiveSheet()->SetCellValue('M' . $row, $product->cess); 
                        $excel->getActiveSheet()->SetCellValue('N' . $row, $product_group ? $product_group : '');
                        $excel->getActiveSheet()->SetCellValue('O' . $row, $manufacturer ? $manufacturer :'');
                       // $excel->getActiveSheet()->SetCellValue('P' . $row, ''.$product->code.'');
                        $excel->getActiveSheet()->setCellValueExplicit('P' . $row,$product->code,\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
);
                        $excel->getActiveSheet()->SetCellValue('Q' . $row, $product->unit_price);
                        $excel->getActiveSheet()->SetCellValue('R' . $row, $product->dozen_price);
                        $excel->getActiveSheet()->SetCellValue('S' . $row, $product->case_size);
                        $excel->getActiveSheet()->SetCellValue('T' . $row, $product->case_price);
                        $excel->getActiveSheet()->SetCellValue('U' . $row, $sale_unit);
                        $excel->getActiveSheet()->SetCellValue('V' . $row, $product->gst_code);


                        //$this->excel->getActiveSheet()->SetCellValue('C' . $row, $product->barcode_symbology);
                       
                        
                        
                        
                        //$this->excel->getActiveSheet()->SetCellValue('H' . $row, $purchase_unit);
                      //  if ($this->Owner || $this->Admin || $this->session->userdata('show_cost')) {
                        
                       // if ($this->Owner || $this->Admin || $this->session->userdata('show_price')) {
                           /* if ( $this->session->userdata('show_price')) {
                            $this->excel->getActiveSheet()->SetCellValue('H' . $row, $product->price);
                        }*/
                        //$this->excel->getActiveSheet()->SetCellValue('K' . $row, $product->alert_quantity);
                        
                       /* $this->excel->getActiveSheet()->SetCellValue('K' . $row, $product->image);*/
                        
                        //$this->excel->getActiveSheet()->SetCellValue('P' . $row, $product_variants);
                        
                        $row++;
                    }

                    $excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    $excel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
                    $excel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
                    $excel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
                    
                    
                    $excel->getDefaultStyle()->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $filename = 'products_' . date('Y_m_d_H_i_s');
                     $writer = new Xlsx($excel);
               //$writer->save($filename);//create_nexcel
               $this->load->helper('newexcel');
              return create_nexcel($filename,$writer);

                }
            }elseif($this->input->post('form_action') == 'getdata') {
                $company_id=$this->input->post('company');
                $data['template']='product/index';
                $data['page']='Product List';
                $data['title']='Product List';
                $data['companies']=$this->customer_model->getAllCompanies();
                $data['products'] = $this->products_model->getAllProductsByCompany($company_id);
                $this->admin_layout($data);
            } else {
                $this->session->set_flashdata('error', 'Please select one of the product to export');
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function suggestions()
    {
        header('Content-Type: application/json');
        $term = $this->input->get('term', TRUE);
        if (strlen($term) < 1 || !$term) {
            die("<script type='text/javascript'>setTimeout(function(){ window.top.location.href = '" . base_url('welcome') . "'; }, 10);</script>");
        }

        $rows = $this->products_model->getProductNames($term);
        if ($rows) {
            foreach ($rows as $row) {
                $pr[] = array('id' => $row->id, 'label' => $row->name . " (" . $row->code . ")", 'code' => $row->code, 'name' => $row->name, 'price' => $row->price, 'qty' => 1);
            }
            die(json_encode($pr));
            exit;
        } else {
           die(json_encode(array(array('id' => 0, 'label' => lang('no_match_found'), 'value' => $term))));
           exit;
        }
    }
}