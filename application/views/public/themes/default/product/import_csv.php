<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style type="text/css">
    #myImg {
  border-radius: 5px;
  cursor: pointer;
  transition: 0.3s;
}

#myImg:hover {opacity: 0.7;}

/* The Modal (background) */
.imgmodal {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  padding-top: 100px; /* Location of the box */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
}

/* Modal Content (image) */
.modal-content-img {
  margin: auto;
  display: block;
  width: 80%;
  max-width: 700px;
}

/* Caption of Modal Image */
#captionimg {
  margin: auto;
  display: block;
  width: 100%;
  max-width: 1000px;
  text-align: center;
  color: #ccc;
  padding: 1px 0;
  height: 150px;
}

/* Add Animation */
.modal-content-img, #captionimg {  
  -webkit-animation-name: zoom;
  -webkit-animation-duration: 0.6s;
  animation-name: zoom;
  animation-duration: 0.6s;
}

@-webkit-keyframes zoom {
  from {-webkit-transform:scale(0)} 
  to {-webkit-transform:scale(1)}
}

@keyframes zoom {
  from {transform:scale(0)} 
  to {transform:scale(1)}
}

/* The Close Button */
.closeimg {
  position: absolute;
  top: 15px;
  right: 35px;
  color: #f1f1f1;
  font-size: 40px;
  font-weight: bold;
  transition: 0.3s;
}

.closeimg:hover,
.closeimg:focus {
  color: #bbb;
  text-decoration: none;
  cursor: pointer;
}

/* 100% Image Width on Smaller Screens */
@media only screen and (max-width: 700px){
  .modal-content-img {
    width: 100%;
  }
}
</style>
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Import Products</li>


                </ul>
<main class="app-content">
   
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                 <?php if (isset($_SESSION['success'])) { ?>
                <div class="alert alert-success alert-dismissable" style="font-size:25px;">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $_SESSION['success']; ?>.
                </div>
                <?php unset($_SESSION['success']);
            } ?>
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $_SESSION['error']; ?>.
                </div>
                <?php unset($_SESSION['error']);
            } ?>

                <?php
                $attrib = array('class' => 'form-horizontal', 'data-toggle' => 'validator', 'role' => 'form');
                echo form_open_multipart("products/import_csv", $attrib)
                ?>
                
                <div class="row">
                    <div class="col-md-12">

                        <div class="well well-small">
                            

                            <span class="text-warning">The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span><br/>
                            <span>The correct column order is The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span>
                             <div>Please refer following image</div>
                              <div class="row">
                    <div class="col-md-12">
                        <img style="width:100%" id="myImg" src="<?php echo base_url(); ?>assets/images/csv1.png"/>
                    </div>
                </div>
                <span class="text-warning">columns marked with yellow  are compulsory</span>
                                           <br/><a href="<?php echo base_url(); ?>assets/csv/sample_products.csv" 
                                                                                                                                                                                     class="btn btn-primary pull-right"><i
                                        class="fa fa-download"></i> Download Sample File</a>
                            <span>The correct column order is <b>(' ITEM_CODE',' ITEM_NAME',' UOM', ' GST_TAX_PERC',' CP' ,' CURRENT_MRP', ' BARCODE',' CAT', ' SUBCAT',' GROUP',' BRAND',' MANUF',' HSN',' PER_UNIT_PRICE',' PER_DOZEN_PRICE',' PRODUCTS_IN_CASE',' PER_CASE_PRICE',' WEIGHT',' GOODS_NAME',' CESS','TAX_METHOD')</b> & you must follow this.</span><br/>
                            <span>Please make sure the csv file is UTF-8 encoded and not saved with byte order mark (BOM).</span><br/>

                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="csv_file">Upload File<span class="asterisk"> *</span><span style="color: red">( Please start barcode field with Capital 'B' . For E.g :- If your barcode is 12345678, then add it as B12345678. )</span></label>
                                <input type="file" data-browse-label="Browse" name="userfile" class="form-control file" data-show-upload="false" data-show-preview="false" id="csv_file" required="required"/>
                            </div>

                            <div class="form-group">
                                <?php echo form_submit('import', 'Import', 'class="btn btn-primary"'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>

</main>

<div id="myModal" class="imgmodal">
  <span class="closeimg">&times;</span>
  <img class="modal-content-img" id="img01">
  <div id="captionimg"></div>
</div>

<script type="text/javascript">

</script>