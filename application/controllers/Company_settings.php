<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Company_settings extends MY_Controller
{
    function __construct()
    {
        parent:: __construct();
        $this->load->library('form_validation');
        $this->load->model('company_model');
    }

    public function company_settings(){
        $data['template']='company_settings/company_settings';
        $data['page']='Company Settings';
        $data['title']='Company Settings';
        $data['company']=$this->company_model->getCompanyDetailById($_SESSION['company_id']);
        $this->admin_layout($data);
    }

    public function updateInvoicePrefix(){
        //echo $this->input->post('email');
        $this->form_validation->set_rules('invoice_prefix','Invoice Prefix' ,'trim|required');
        $this->form_validation->set_rules('invoice_footer','Invoice Footer' ,'trim|required');
        $this->form_validation->set_rules('payment_footer','Payment Receipt Footer' ,'trim|required');

        if ($this->form_validation->run() == true) {
            $company_id = $_SESSION['company_id'];
            $data=array(
                'invoice_prefix'=>$this->input->post('invoice_prefix'),
                'invoice_footer'=>$this->input->post('invoice_footer'),
                'payment_footer'=>$this->input->post('payment_footer'),
            );
             $data['log_out_time']=$this->input->post('log_out_time');
            
            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = 'assets/company_logo';
                $config['allowed_types'] ='jpg|jpeg|png';
                $config['max_size'] = '1024';
                $config['overwrite'] = true;
                $config['encrypt_name'] = false;
                $tmp=$_FILES["userfile"]["tmp_name"];
                $extension = explode("/", $_FILES["userfile"]["type"]);
                $name='logo_'.$company_id.".".$extension[1];
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $uploadedImage = $this->upload->data();
                $this->resizeImage($uploadedImage['file_name']);
               
                $data['logo']=$uploadedImage['file_name'];

                $upload_data = $this->upload->data();
                $image_config["image_library"] = "gd2";
                $image_config["source_image"] = $upload_data["full_path"];
                $image_config['create_thumb'] = FALSE;
                $image_config['maintain_ratio'] = TRUE;
                $image_config['new_image'] = $upload_data["file_path"] . $name;
                $image_config['quality'] = "100%";
                $image_config['width'] = 48;
                $image_config['height'] = 32;
                /*$dim = (intval($upload_data["image_width"]) / intval($upload_data["image_height"])) - ($image_config['width'] / $image_config['height']);
                $image_config['master_dim'] = ($dim > 0)? "height" : "width";*/
                $this->load->library('image_lib');
                $this->image_lib->initialize($image_config);
 
                if(!$this->image_lib->resize()){ //Resize image
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }else{
                    $image_config['image_library'] = 'gd2';
                    $image_config['source_image'] = $upload_data["file_path"] . $name;
                    $image_config['new_image'] = $upload_data["file_path"] . $name;
                    $image_config['quality'] = "100%";
                    $image_config['maintain_ratio'] = FALSE;
                    $image_config['width'] = 48;
                    $image_config['height'] = 32;
                    /*$image_config['x_axis'] = '0';
                    $image_config['y_axis'] = '0';*/
                    $source_ratio = $upload_data['image_width'] / $upload_data['image_height'];
                    //calculate the ratio of the new image
                    $new_ratio = $image_config['width'] / $image_config['height'];
                    if($source_ratio!=$new_ratio)
                    {
            // if the new image' ratio is bigger than the source image's ratio or the new image is a square and the source image's height is bigger than it's width, we will take source's width as the width of the image
                        if($new_ratio > $source_ratio || (($new_ratio == 1) && ($source_ratio < 1)))
                        {
                            $image_config['width'] = $image_config['width'];
                            $image_config['height'] = round($image_config['width']/$new_ratio);
                // now we will tell the library to crop from a certain y axis coordinate so that the new image is taken from the vertical center of the source image
                            $size_config['y_axis'] = round(($image_config['height'] - $upload_data['image_width'])/2);
                            $size_config['x_axis'] = 0;
                        }
                        else
                        {
                            $image_config['width'] = round($image_config['height'] * $new_ratio);
                            $image_config['height'] = $image_config['height'];
                // coordinate so that the new image is taken from the horizontal center of the source image
                            $size_config['x_axis'] = round(($image_config['width'] - $upload_data['image_width'])/2);
                            $size_config['y_axis'] = 0;
                        }
                    }
 
                    $this->image_lib->clear();
                    $this->image_lib->initialize($image_config); 
 
                    if (!$this->image_lib->crop()){
                        $error = $this->upload->display_errors();
                            $this->session->set_flashdata('error', $error);
                            redirect($_SERVER["HTTP_REFERER"]);
                    }
                    $data['attachment'] = $name;
                }
            }
        }   
        if($this->form_validation->run() == true && $rows=$this->company_model->edit_company($data,$company_id)){
            $_SESSION['success']="Settings updated successfully";
            redirect('company_settings');
        }else{
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $_SESSION['error']=validation_errors();
            redirect('company_settings');
        }
    }

    public function resizeImage($filename)
    {
      $source_path = 'assets/company_logo/' . $filename;
      $target_path =  'assets/company_logo/logo/';
      $config_manip = array(
          'image_library' => 'gd2',
          'source_image' => $source_path,
          'new_image' => $target_path,
          'maintain_ratio' => TRUE,
          'width' => 150,
          'height' => 80
      );
      $this->load->library('image_lib', $config_manip);
      if (!$this->image_lib->resize()) {
          echo $this->image_lib->display_errors();
      }
      $this->image_lib->clear();
   }


}