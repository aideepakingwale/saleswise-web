<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Edi Product</li>
</ul>
<main class="app-content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">

                <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>products/edit_product" data-toggle="validator" enctype="multipart/form-data">
                    <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                        <div class="col-lg-5">
                            <input type="hidden" name="id" id="id" value="<?= (isset($_POST['id']) ? $_POST['id'] :($product ? $product->id : '')) ;?>" >
                            <div class="form-group">
                                <label for="exampleSelect1">Product Type <span class="asterisk">*</span></label>
                                <!-- <select class="form-control" name="type" id="type" required>
                                    <option value="standard" <?php if($product->type=='standard'){ echo 'selected';}?>>Standard</option>
                                    <option value="combo" <?php if($product->type=='combo'){ echo 'selected';}?>>Combo</option>
                                    <option value="digital" <?php if($product->type=='digital'){ echo 'selected';}?>>Digital</option>
                                    <option value="service" <?php if($product->type=='service'){ echo 'selected';}?>>Service</option>

                                </select> -->
                                <input type="text" class="form-control" id="type" name="type" value="<?= (isset($_POST['type']) ? $_POST['type'] :($product ? $product->type : 'standard')) ;?>"  readonly="readonly">
                            </div>
                            <div class="form-group ">
                                <label for="exampleInputPoduct">Product Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :($product ? $product->name : '')) ;?>" placeholder="Product Name" required>
                            </div>
                            <div class="form-group ">
                                <label for="exampleInputCode">Item Code</label>
                                <input type="number" class="form-control" value="<?= (isset($_POST['icode']) ? $_POST['icode'] :($product ? $product->item_code : '')) ;?>"  id="icode" name="icode" placeholder="Item Code">
                            </div>
                            <div class="form-group ">
                                <label for="exampleInputBarcode">Barcode / EAN Code </label>
                                <div class="input-group">
                                    <input type="text" name="code" value="<?= (isset($_POST['code']) ? $_POST['code'] :($product ? $product->code : '')) ;?>"  class="form-control" id="code"  data-bv-field="code">
                                    <span class="input-group-addon pointer" id="random_num" style="padding: 1px 15px;">
                                        <i class="fa fa-random" style="pading-left:5px;padding-top: 10px;" ></i>
                                    </span>
                                </div>
                            </div>
                            <div id="gstsearchbox" >
                                <div class="form-group" id='goodsbox' >
                                    <label for="exampleSelect1">Search By</label>
                                    <select class="form-control" name="search_by" id="search_by_goods">
                                        <option value="hsn" >HSN Code</option>
                                        <option value="goodsname">Goods Name</option>

                                    </select>
                                </div>
                                <div id='servicebox' style="display: none;" >
                                    <label for="search_by">Search By </label>



                                    <select name="search_by" id="search_by_ser" class="form-control">

                                        <option value="sac">SAC Code</option>
                                        <option value="servicedesc">Service Description</option>
                                    </select>
                                </div>

                                <div ><label for="search_txt">Search Value </label>

                                    <input type="text" name="search_txt" id="search_txt"  class="form-control tip" placeholder="Type 3 or more characters of HSN Code">



                                </div>
                            </div>
                            <div class="form-group">
                                <label>HSN Code</label>
                                <input type="text" class="form-control" id="gstcode" name="hsncode" value="<?= (isset($_POST['hsncode']) ? $_POST['hsncode'] :($product ? $product->gst_code : '')) ;?>">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputFile">Goods Name</label>
                                <input type="text" class="form-control" id="gstname" name="goodsname" value="<?= (isset($_POST['goodsname']) ? $_POST['goodsname'] :($product ? $product->gst_name : '')) ;?>">
                            </div>
                            <div class="form-group">
                                <label>MRP Price <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="mrp" value="<?= (isset($_POST['mrp']) ? $_POST['mrp'] :($product ? $product->mrp : '')) ;?>" name="mrp"  placeholder="MRP Price"  required>
                            </div>
                            <div class="form-group standard_combo">
                                <label for="exampleInputUPrice" >Per Unit Price<span class="asterisk">*</span></label>
                                <input  type="text" class="form-control" id="uprice" name="uprice" value="<?= (isset($_POST['uprice']) ? $_POST['uprice'] :($product ? $product->unit_price : '')) ;?>" placeholder="Product Unit Price" required>
                            </div>
                            <b><span id="prdprice"></span></b>
                                <div style="clear:both;height:5px;"></div>
                            <div class="form-group standard_combo">
                                <label for="exampleInputDPrice" >Per Dozen Price</label>
                                <input  type="text" class="form-control" id="dprice" name="dprice" value="<?= (isset($_POST['dprice']) ? $_POST['dprice'] :($product ? $product->dozen_price : '')) ;?>" placeholder="Product Unit Price">
                            </div>
                            <div class="col-lg-6">
                            <div class="form-group standard_combo">
                                <label for="exampleInputCSize" >Products In Case</label>
                                <input  type="number" class="form-control" id="csize" name="csize" value="<?= (isset($_POST['csize']) ? $_POST['csize'] :($product ? $product->case_size : '')) ;?>" placeholder="Products In Case">
                            </div>
                            </div>
                            <div class="col-lg-6">
                            <div class="form-group standard_combo">
                                <label for="exampleInputCPrice" >Per Case Price</label>
                                <input  type="text" class="form-control" id="cprice" name="cprice" value="<?= (isset($_POST['cprice']) ? $_POST['cprice'] :($product ? $product->case_price : '')) ;?>" placeholder="Product Unit Price">
                            </div>
                            </div>

                            <div class="form-group">
                                <label >Product Cost </label>
                                <input type="text" class="form-control" id="cost1" name="cost1" value="<?= (isset($_POST['cost1']) ? $_POST['cost1'] :($product ? $product->cost : '')) ;?>"  placeholder="Product Cost" >
                                <br><b><span id="prdcost"></span></b>
                            </div>
                            <div class="form-group">
                                <label>GST Rate(%) <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="gstrate" name="gstrate" value="<?= (isset($_POST['gstrate']) ? $_POST['gstrate'] :($product ? $product->gst_rate : '')) ;?>"  required>
                            </div>
                            <div class="form-group standard_combo">
                                <label for="exampleInputPassword1" >Weight (kg)</label>
                                <input  type="text" class="form-control" id="weight" name="weight" value="<?= (isset($_POST['weight']) ? $_POST['weight'] :($product ? $product->weight : '')) ;?>" placeholder="Weight">
                            </div>
                      <!--       <div class="form-group ">
                                <label for="exampleSelect1">Manufacturer <span class="asterisk">*</span><a class="btn btn-xs btn-primary " style="margin-left: 10px" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a></label>
                                <select class="form-control" id="manufacturer" name="manufacturer" required>
                                    <option value="">Select Manufacturer</option>
                                    <?php foreach ($manufacturer as $key){?>
                                        <option value=" <?php echo $key->id;?>" <?php if($key->id==$product->manufacturer){echo 'selected';}?>><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                                <span id="message"></span>
                            </div> -->
                            <div class="form-group">
                        <label for="exampleSelect1">Manufacturer <span class="asterisk">*</span><!-- <a class="btn btn-xs btn-primary " style="margin-left: 10px" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a> --></label>
                        <?php
                        $mf[''] = "";
                        if(!empty($manufacturer)) {
                            foreach ($manufacturer as $manufacturer) {
                                $mf[$manufacturer->id] = $manufacturer->name;
                            }
                        }
                        echo form_dropdown('manufacturer', $mf, (isset($_POST['manufacturer']) ? $_POST['manufacturer'] : ($product ? $product->manufacturer : '')), 'class="form-control select" id="manufacturer" required="required"  style="width:100%"')
                        ?>
                    </div>
                            <div class="form-group">
                                <label for="exampleSelect1">Brand</label>
                                <select class="form-control" id="brand" name="brand">
                                    <?php
                                    $brands=$this->db->get_where('brands',array('manufacturer_id'=>$product->manufacturer))->result();
                                    foreach ($brands as $key){?>
                                        <option value=" <?php echo $key->id;?>" <?php if($key->id==$product->brand){echo 'selected';}?>><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                            </div>
                          <!--   <div class="form-group">
                                <label for="category">Category <span class="asterisk">*</span></label>
                                <select class="form-control" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $key){?>
                                        <option value=" <?php echo $key->id;?>" <?php if($key->id==$product->category_id){echo 'selected';}?>><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                            </div> -->
                            <div class="form-group all">
                        <label for="category">Category <span class="asterisk">*</span></label>
                        <?php
                        $cat[''] = "";
                        if(!empty($categories)) {
                        foreach ($categories as $category) {
                            $cat[$category->id] = $category->name;
                        }
                    }
                        echo form_dropdown('category', $cat, (isset($_POST['category']) ? $_POST['category'] : ($product ? $product->category_id : '')), 'class="form-control select" id="category" placeholder="select category" required="required" style="width:100%"')
                        ?>
                    </div>
                            <div class="form-group">
                                <label for="subcategory">Sub Category</label>
                                <select class="form-control" id="subcategory" name="subcategory">
                                    <?php
                                    $brands=$this->db->get_where('categories',array('parent_id'=>$product->category_id))->result();
                                    foreach ($brands as $key){?>
                                        <option value=" <?php echo $key->id;?>" <?php if($key->id==$product->subcategory_id){echo 'selected';}?>><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleSelect1">Product Groups</label>
                                <select class="form-control" id="group" name="group">
                                    <?php
                                    $brands=$this->db->get_where('product_groups',array('category_id'=>$product->category_id))->result();
                                    foreach ($brands as $key){?>
                                        <option value=" <?php echo $key->id;?>" <?php if($key->id==$product->product_group_id){echo 'selected';}?>><?php echo $key->group_name;?></option>
                                    <?php }?>
                                </select>
                            </div>
                            <!-- <div class="form-group">
                                <label for="exampleSelect1">Product Unit <span class="asterisk">*</span></label>
                                <select class="form-control" id="unit" name="unit" required>
                                    <option value="">Select Unit</option>
                                    <?php foreach ($units as $key){?>
                                        <option value=" <?php echo $key->id;?>" <?php if($key->id==$product->unit){echo 'selected';}?> ><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                            </div> -->
                            
                            <!-- <div class="form-group">
                                <label for="exampleSelect1">Default Sale Unit</label>
                                <select class="form-control" id="sale_unit" name="sale_unit">
                                    <option value="">Please select unit first</option>
                                    <?php foreach ($units as $key){?>
                                        <option value=" <?php echo $key->id;?>" <?php if($key->id==$product->unit){echo 'selected';}?> ><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                            </div> -->
                              
                            <div class="tile-footer">
                                <button class="btn btn-primary" type="submit">Update Product</button>
                            </div>

                        </div>
                        <div class="col-lg-5 offset-lg-1">
                            <div class="form-group">
                                <label for="exampleSelect1">Product Unit <span class="asterisk">*</span></label>
                              <?php
                        $un[''] = "";
                        if(!empty($units)) {
                            foreach ($units as $units1) {
                                $un[$units1->id] = $units1->name;
                            }
                        }
                        echo form_dropdown('unit', $un, (isset($_POST['unit']) ? $_POST['unit'] : ($product ? $product->unit : '')), 'class="form-control select" id="unit" required="required"  style="width:100%"')
                        ?>
                    </div>
                            <div class="form-group">
                                <label for="exampleSelect1">Default Sale Unit</label>
                              <?php
                        $cf[''] = "";
                        if(!empty($units)) {
                            foreach ($units as $units1) {
                                $cf[$units1->id] = $units1->name;
                            }
                        }
                        echo form_dropdown('sale_unit', $cf, (isset($_POST['sale_unit']) ? $_POST['sale_unit'] : ($product ? $product->unit : '')), 'class="form-control select" id="sale_unit"   style="width:100%"')
                        ?>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputFile">Cess</label>
                            <input type="text" class="form-control" id="cess" name="cess"  value="<?= (isset($_POST['cess']) ? $_POST['cess'] :($product ? $product->cess : '')) ;?>" >
                    </div>
                    <div class="form-group">
                        <label>Tax Method</label>
                            <select class="form-control" id="tax_method" name="tax_method">
                                <option value="0" <?php if($product->tax_method==0){echo'selected';}?>>Inclusive</option>
                                <option value="1" <?php if($product->tax_method==1){echo'selected';}?>>Exclusive</option>

                            </select>
                    </div>
                            <!-- <div class="form-group">
                                 <label for="exampleSelect1">Default Purchase Unit</label>
                                 <select class="form-control" id="purchase_unit" name="purchase_unit">
                                     <option>1</option>
                                     <option>2</option>
                                     <option>3</option>
                                     <option>4</option>
                                     <option>5</option>
                                 </select>
                             </div>-->


                            <div style="clear: both;height:5px;"></div>
                            <!--for product mrp add-->

                            <!-- <div><label> Product MRP Price(Click  <button type="button" class="btn btn-primary btn-xs" id="addMrpPrice"><i class="fa fa-plus"></i></button> if more than one price)</label>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div  id="addmrp">
                                            <div class="col-xs-4">
                                                <div class="form-group">
                                                    <label>MRP Price 1 <span class="asterisk">*</span></label>
                                                    <input type="text" class="form-control" id="mrp" value="<?= (isset($_POST['mrp']) ? $_POST['mrp'] :($product ? $product->mrp : '')) ;?>" name="mrp"  placeholder="MRP Price"  required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- <div style="clear:both;height:5px;"></div>
                            <div><label>Product Sale Price</label>
                                <div class="row">
                                    <div class="col-xs-12">
                                        <div id="addprice">
                                            <div class="col-xs-4">
                                                <div class="form-group">
                                                    <label >Sale Price 1 <span class="asterisk">*</span></label>
                                                    <input type="text" class="form-control" value="<?=$product->price;?>" id="price" name="price"  placeholder="Sale Price" required>
                                                </div>
                                                <br><b><span id="prdprice" ></span></b>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br><span id="prdprice"></span>
                            <div style="clear:both;height:5px;"></div> -->

                            <!-- <div class="animated-checkbox">
                                <label >
                                    <input  type="checkbox"  name="promotion" id="promotion" value="1" <?php if($product->promotion=='1'){echo 'checked';}?>>
                                    <span class="label-text">Promotion</span>
                                </label>
                            </div>
                            <?php if($product->promotion=='1'){$promo='block';}else{$promo='none';}?>
                            <div id="promo" style="display:<?=$promo;?>;">
                                <div class="well well-sm">
                                    <div class="form-group">
                                        <?= lang("promo_mrp", "promo_mrp") ?>
                                        <label for="exampleInputFile">Promotion MRP </label>
                                        <select name="promo_mrp" id="promo_mrp" class="form-control tip">
                                           <?php if(!empty($product->mrp)){ ?>
                                           <option value="<?=$product->mrp;?>" <?php if($product->mrp==$product->promo_mrp){echo 'selected';}?>><?=$product->mrp;?></option> <?php }if(!empty($product->mrp2)){ ?>
                                            <option value="<?=$product->mrp2;?>" <?php if($product->mrp2==$product->promo_mrp){echo 'selected';}?>><?=$product->mrp2;?></option> <?php }if(!empty($product->mrp3)){ ?>
                                            <option value="<?=$product->mrp3;?>" <?php if($product->mrp3==$product->promo_mrp){echo 'selected';}?>><?=$product->mrp3;?></option><?php }?>

                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputFile">Promotion Price</label>

                                        <input type="text" class="form-control" id="promo_price" value="<?=$product->promo_price;?>" name="promo_price"  placeholder="Promotion Price" >
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputFile">Start Date</label>
                                        <input type="text" class="form-control" id="start_date" name="start_date" value="<?=date('d-m-Y',strtotime($product->start_date));?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputFile">End Date</label>
                                        <input type="text" class="form-control" id="end_date" name="end_date" value="<?=date('d-m-Y',strtotime($product->end_date));?>">
                                    </div>
                                </div>
                            </div> -->


                            <div class="form-group">
                                <label for="exampleInputFile">Product Image</label>
                                <input class="form-control" id="product_image" name="product_image" type="file" aria-describedby="fileHelp">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputFile">Product Gallery Images</label>
                                <input class="form-control" id="userfile" name="userfile[]" type="file" aria-describedby="fileHelp" multiple="true">
                            </div>
                            <!--  <div class="form-check">
                                  <label class="form-check-label">
                                      <input class="form-check-input" type="checkbox">Featured (Shop homepage listing)
                                  </label>
                              </div>-->
                            <!-- <div class="animated-checkbox">
                                <label >
                                    <input  type="checkbox"  name="custom_field" id="custom_field" value="1" checked="checked">                                    <span class="label-text">Custom Fields</span>
                                </label>
                            </div>


                            <div class="row" id="extras-con" style="display: block;">

                                <div class="col-xs-4">
                                    <div class="form-group all">
                                        <label for="exampleInputFile">Product Custom Field 1</label>
                                        <input class="form-control" id="cf1" name="cf1" type="text" value="<?=$product->cf1;?>">

                                    </div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="form-group all">
                                        <label for="exampleInputFile">Product Custom Field 2</label>
                                        <input class="form-control" id="cf2" name="cf2" type="text" value="<?=$product->cf2;?>">
                                    </div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="form-group all">
                                        <label for="exampleInputFile">Product Custom Field 3</label>
                                        <input class="form-control" id="cf1" name="cf1" type="text" value="<?=$product->cf3;?>">
                                    </div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="form-group all">
                                        <label for="exampleInputFile">Product Custom Field 4</label>
                                        <input class="form-control" id="cf1" name="cf1" type="text" value="<?=$product->cf4;?>">
                                    </div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="form-group all">
                                        <label for="exampleInputFile">Product Custom Field 5</label>
                                        <input class="form-control" id="cf1" name="cf1" type="text" value="<?=$product->cf5;?>">
                                    </div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="form-group all">
                                        <label for="exampleInputFile">Product Custom Field 6</label>
                                        <input class="form-control" id="cf1" name="cf1" type="text" value="<?=$product->cf6;?>">
                                    </div>
                                </div>

                            </div> -->

                            <div class="form-group">
                                <label for="exampleTextarea">
                                    Product Details</label>
                                <textarea name="details" id="details" class="form-control editor" ><?= (isset($_POST['details']) ? $_POST['details'] :($product ? $product->details : '')) ;?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleTextarea">Product Details For Invoice</label>
                                <textarea name="product_details" id="product_details" class="form-control editor" > <?= (isset($_POST['product_details']) ? $_POST['product_details'] :($product ? $product->product_details : '')) ;?></textarea>
                            </div>

                            <?php if($product->type=='combo'){$combo='block';}else{$combo='none';}?>
                            <div class="combo" style="display:<?=$combo?>;">

                                <div class="form-group">

                                    <label for="exampleInputFile">Add Item</label>
                                    <input type="text" class="form-control" id="add_item" name="add_item" data-placement="top" data-trigger="focus" data-bv-notEmpty-message="Please add items below" placeholder="Add item">
                                </div>

                                <!-- <div class="control-group table-group">
                                    <label class="table-label" for="combo">Combo Products</label>

                                    <div class="controls table-controls">
                                        <table id="prTable"
                                               class="table items table-striped table-bordered table-condensed table-hover">
                                            <thead>
                                            <tr>

                                                <th >Product code - name</th>
                                                <th >quantity</th>
                                                <th >unit_price</th>
                                                <th>
                                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody> -->

                                           <!--  <?php  // $this->load->model('products_model');
                                            $combo_items = $product->type == 'combo' ? $this->products_model->getProductComboItems($product->id) : NULL;
                                            //$sql= $this->db->get_where('combo_items',array('product_id'=>$product->id));

                                            //if($sql->num_rows()>0){
                                                //foreach ($sql->result() as $combo_item){
                                                 //   $sql1= $this->db->get_where('products',array('code'=>$combo_item->item_code));
                                                    ?> -->
                                                   <!-- <tr class="item_' + this.id + '">
                                                        <td ><input name="combo_item_name[]" type="hidden" value="' + this.name + '"><input name="combo_item_code[]" type="hidden" value="' + this.code + '"><?php//$combo_item>item_code.' - '.$sql1->row()->name;
                                                   ?></td>
                                                        <td ><input class="form-control text-center rquantity" name="combo_item_quantity[]" type="text" value="<?php//$combo_item->quantity;
                                                   ?>" data-id="' + row_no + '" data-item="' + this.id + '" id="quantity_' + row_no + '" onClick="this.select();"></td>
                                                        <td ><input class="form-control text-center rprice" name="combo_item_price[]" type="text" value="<?php//$combo_item->unit_price;?>" data-id="' + row_no + '" data-item="' + this.id + '" id="combo_item_price_' + row_no + '" onClick="this.select();"></td>
                                                        <td >
                                                            <i class="fa fa-times tip del" id="' + row_no + '" title="Remove" style="cursor:pointer;"></i>
                                                        </td>
                                                    </tr>-->
                                                <!-- <?php //}//}?> -->
                                           <!--  </tbody>

                                        </table>
                                    </div>
                                </div>

                            </div> -->

                            <?php if($product->type=='digital'){$digital='block';}else{$digital='none';}?>
                            <div class="digital" style="display:<?=$digital;?>;">
                                <div class="form-group digital">
                                    digital_file
                                    <input id="digital_file" type="file" data-browse-label="browse" name="digital_file"  class="form-control file">
                                </div>
                                <div class="form-group">
                                    <label>file_link</label>
                                    <input type="text" class="form-control" id="file_link" name="file_link" value="<?=$product->file;?>" >

                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                </form>

            </div>

        </div>
    </div>

</main>

<script type="text/javascript">
   /* var su = 2;
    $('#addMrpPrice').click(function () {

        if (su <= 3) {

            //   $('#supplier_1').select2('destroy');

            var html1 = '<div class="col-xs-4"><div class="form-group all"><label>MRP Price '+su+'</label><input type="text" name="mrp'+su+'" id="mrp'+su+'" class="form-control tip"  style="width:100%"></div></div>';

            $('#addmrp').append(html1);

            var html2 = '<div class="col-xs-4"><div class="form-group all"><label>Sale Price '+su+'</label><input type="text" name="price'+su+'" id="price'+su+'" class="form-control tip"  style="width:100%; "></div></div>';

            $('#addprice').append(html2);

            su++;
        } else {
            $('#mrp3').focus();
             bootbox.alert('<?= lang('max_reached') ?>');
            alert('max_reached');

            return false;
        }
    });*/

    //manufacturer on change load brands
    $(document).ready(function() {
        /* Populate data to state dropdown */
         $('select').select2({placeholder: "<?='Select';?>"});
        $('#manufacturer').on('change', function () {
            var manufacturer_id = $(this).val();
            console.log(manufacturer_id);
            if (manufacturer_id) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url();?>products/getbrands',
                    data: 'manufacturer_id=' + manufacturer_id,
                    dataType: "text",
                    success: function (data) {
                        $('#message').html('');
                        $('#brand').html('<option value="">Select Manufacturer</option>');

                        var JSONObject = JSON.parse(data);
                        if (JSONObject) {
                            for (var key in JSONObject) {
                                if (JSONObject.hasOwnProperty(key)) {
                                    var option = $('<option />');
                                    option.attr('value', JSONObject[key]["id"]).text(JSONObject[key]["name"]);
                                    $('#brand').append(option);
                                }
                            }
                        } else {
                            $('#brand').html('<option value="">No Brands</option>');
                        }
                    }
                });
            } else {
                $('#brand').html('<option value="">Select Manufacturer first</option>');

            }
        });



        // category on change load subcategory

        /* Populate data to state dropdown */
        $('#category').on('change', function () {
            var category_id = $(this).val();
            if (category_id) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url(); ?>products/getSubCategories',
                    data: 'category_id=' + category_id,
                    dataType: "text",
                    success: function (data) {

                        $('#subcategory').html('<option value="">Select Category</option>');

                        var JSONObject = JSON.parse(data);
                        if (JSONObject) {
                            for (var key in JSONObject) {
                                if (JSONObject.hasOwnProperty(key)) {
                                    var option = $('<option />');
                                    option.attr('value', JSONObject[key]["id"]).text(JSONObject[key]["text"]);
                                    $('#subcategory').append(option);
                                }
                            }
                        } else {
                            $('#subcategory').html('<option value="">No Subcategory</option>');
                        }
                    }
                });
            } else {
                $('#subcategory').html('<option value="">Select Category first</option>');

            }
        });


        // category on change load subcategory

        /* Populate data to state dropdown */
        $('#category').on('change', function () {
            var category_id = $(this).val();
            var subcategory_id=0;
            if (category_id) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url(); ?>products/getProductGroupList',
                    data: {category_id:category_id,subcategory_id:subcategory_id},
                    dataType: "text",
                    success: function (data) {

                        $('#group').html('<option value="">Select Category</option>');

                        var JSONObject = JSON.parse(data);
                        if (JSONObject) {
                            for (var key in JSONObject) {
                                if (JSONObject.hasOwnProperty(key)) {
                                    var option = $('<option />');
                                    option.attr('value', JSONObject[key]["id"]).text(JSONObject[key]["text"]);
                                    $('#group').append(option);
                                }
                            }
                        } else {
                            $('#group').html('<option value="">No Product Group</option>');
                        }
                    }
                });
            } else {
                $('#group').html('<option value="">Select Category first</option>');

            }
        });

        $('#subcategory').on('change', function () {
        var category_id =$('#category').val();
        var subcategory_id=$(this).val();
        if (category_id) {
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>products/getProductGroupList',
                data: {category_id:category_id,subcategory_id:subcategory_id},
                dataType: "text",
                success: function (data) {

                    $('#group').html('<option value="">Select Category</option>');

                    var JSONObject = JSON.parse(data);
                    if (JSONObject) {
                        for (var key in JSONObject) {
                            if (JSONObject.hasOwnProperty(key)) {
                                var option = $('<option />');
                                option.attr('value', JSONObject[key]["id"]).text(JSONObject[key]["text"]);
                                $('#group').append(option);
                            }
                        }
                    } else {
                        $('#group').html('<option value="">No Product Group</option>');
                    }
                }
            });
        } else {
            $('#group').html('<option value="">Select Category first</option>');

        }
    });



        // add manufacturer

        $('#add_manuf').click(function (e) {
            e.preventDefault();
            var add_manufacturer=$('#add_manufacturer').val();
            if(add_manufacturer==''){ $('#error').html('This field is required.');$('#error').css('color','red');return;}
            $.ajax({
                type: 'POST',
                async: false,
                url: '<?php echo base_url(); ?>products/add_manufacturer',
                data: {name: add_manufacturer},
                dataType: "text",
                success: function (data) {
                    if(data==1) {
                        $('#message').html('Manufacturer added successfully.');
                        $('#message').css('color','green');
                        $('#add_manufacturer').val('')
                        $('#myModal').modal('toggle');
                        return false;
                    }else{
                        $('#message').html('Manufacturer already exists or having error to add.');
                        $('#message').css('color','red');
                        $('#add_manufacturer').val('')
                        $('#myModal').modal('toggle');
                        return false;
                    }

                }
            });
        });

        // change default sale unit
        $('#unit').on('change',function () {
            var unit=$(this).val();
            //  $('#sale_unit').html('<option value="'+unit+'">'+unit+'</option>');
            $.ajax({
                type: 'POST',
                async: false,
                url: '<?php echo base_url(); ?>products/getUnitById',
                data: {unit: unit},
                dataType: "text",
                success: function (data) {
                    $('#sale_unit').html('<option value="'+data+'">'+data+'</option>');
                }
            });

        });

        // toggle for promotions
        $('#promotion').change(function(){
            // var idx = $(this).index()-1;
            $('#promo').slideToggle();
        });

        // toggle for custome fields
        $('#custom_field').change(function(){
            // var idx = $(this).index()-1;
            $('#extras-con').slideToggle();
        });


        // code generation
        $('#code').bind('keypress', function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
                return false;
            }
        });
        $("#code").parent('.form-group').addClass("has-error");
        $("#code").focus();



    });
    // load mrp prices in promotion mrp
    $("#mrp").on("change", function () {
        var append = '<option value="' + $('#mrp').val() + '">' + $('#mrp').val() + '</option>';
        $('#promo_mrp').append(append);
    })
    $("#mrp2").on("change", function () {
        var append = '<option value="' + $('#mrp2').val() + '">' + $('#mrp2').val() + '</option>';
        $('#promo_mrp').append(append);
    })
    $("#mrp3").on("change", function () {
        var append = '<option value="' + $('#mrp3').val() + '">' + $('#mrp3').val() + '</option>';
        $('#promo_mrp').append(append);
    })
    $('#random_num').click(function(){

        $(this).parent('.input-group').children('input').val(generateBarcodeNo(10));
    });
    function generateBarcodeNo(x) {
        if(!x) { x = 10; }

        chars = "1234567890";
        no = "";
        for (var i=0; i<x; i++) {
            var rnum = Math.floor(Math.random() * chars.length);
            no += chars.substring(rnum,rnum+1);
        }
        no = '28' + no;
        var oddsum = no[1]+no[3]+no[5]+no[7]+no[9];
        var evensum = no[0]+no[2]+no[4]+no[6]+no[8];
        var totalsum = (oddsum*3) + evensum;
        var lastdigit = totalsum % 10;
        var checksumval = 10 - lastdigit;

        no = no + checksumval;
        return no;
    } // code genaration close


    $(document).ready(function () {

        var items = {};
        $("#search_by_goods").change(function () {

            $('#search_txt').val('');
            $("#codespan").html('');
            $("#namespan").html('');
            /* $("#gstrate").val('');
             $("#gstcode").val('');
             $("#gstname").val('');*/
            var text = $("#search_by_goods").find("option:selected").text();
            text = 'Type 3 or more characters of '+text;
            $('#search_txt').attr('placeholder',text);
            $("#codespan").html('HSN Code');
            $("#namespan").html('Goods Name');
        });

        $("#search_by_ser").change(function () {

            $('#search_txt').val('');
            $("#codespan").html('');
            $("#namespan").html('');
            /* $("#gstrate").val('');
             $("#gstcode").val('');
             $("#gstname").val('');*/
            var text = $("#search_by_ser").find("option:selected").text();
            text = 'Type 3 or more characters of '+text;
            $('#search_txt').attr('placeholder',text);
            $("#codespan").html('SAC Code');
            $("#namespan").html('Service Description');
        });

        $("#search_txt").autocomplete({
            source: function (request, response) {
                var term = request.term;
                var gsttype = $("#type").val();
                if(gsttype !='service') {
                    gsttype = 'goods';
                    var srcby = $("#search_by_goods").val();
                }else
                    var srcby = $("#search_by_ser").val();
                var url = 'products/GST_results/'+ term +'/'+ gsttype +'/'+ srcby +'/';

                $.ajax({
                    url: "<?= base_url()?>"+url,
                    dataType: "json",
                    data: {},

                    success: function (data) {
                        response(data);
                    }
                });
            },
            minLength: 3,
        });
        $('#search_txt').change(function () {
            var srcstr = $('#search_txt').val();

            if(srcstr == 'No record found')
                return;


            var gsttype = $("#type").val();
            if(gsttype !='service'){

                var codetxt = 'HSN Code';
                var nametxt = 'Goods Name';
                var srcby = $("#search_by_goods").val();
            }
            else{

                var codetxt = 'SAC Code';
                var nametxt = 'Service Description';
                var srcby = $("#search_by_ser").val();
            }



            if (srcstr != '') {
                var srcby = srcby;
                var url = '<?= base_url()?>products/GST_rates/';
                var token = $('input[name=token]').val();


                $.post(url,{'searchby':srcby,'srcstr':srcstr,'token':token})
                    .done(function (data) {

                        var obj = jQuery.parseJSON(data);
                        $("#codespan").html(codetxt+' : ');
                        $("#namespan").html(nametxt+' : ');
                        $("#gstrate").val(obj.rate);
                        $("#gstcode").val(obj.code);
                        $("#gstname").val(obj.name);
                        $('#add_product').removeAttr('disabled');
                        $('#gstrate').parent().removeClass('has-error');
                        $('#gstrate').parent().addClass('has-success');

                        var cost = $("#cost1").val();

                        var tax_method = $("#tax_method").val();
                        if(cost!='' && tax_method =='0') {

                            var actcost =  calcActualAmt(cost,obj.rate);
                            $('#prdcost').html('Actual Cost : ₹'+actcost);
                            $('#prdcost').addClass('actualamt');

                        }
                        else {
                            $('#prdcost').html('');
                            $('#prdcost').removeClass('actualamt');
                        }
                        var price = $("#uprice").val();
                        if(price!='' && tax_method =='0') {
                            var actprice = calcActualAmt(price,obj.rate);
                            $('#prdprice').html('Actual Price : ₹'+actprice);
                            if(cost!=''){
                                var benf = actprice - actcost
                                $('#prdprice').append(' Benefit : ₹'+benf.toFixed(2));
                                $('#prdprice').addClass('actualamt');
                            }
                        }
                        else {
                            $('#prdprice').html('');
                            $('#prdprice').removeClass('actualamt');
                        }

                    });

            }
        });


        $("#gstrate").change(function() {
            var gstrate = $("#gstrate").val();
            var cost = $("#cost1").val();

            var tax_method = $("#tax_method").val();
            if(tax_method=='inclusive'){tax_method=0;}
            if(tax_method=='exclusive'){tax_method=1;}

            if(cost!='' && tax_method =='0' && gstrate!='') {

                var actcost =  calcActualAmt(cost,gstrate);
                $('#prdcost').html('Actual Cost : ₹'+actcost);

                $('#prdcost').addClass('actualamt');
            }
            else {
                $('#prdcost').html('');
                $('#prdcost').removeClass('actualamt');
            }

            var price = $("#uprice").val();
            if(price!='' && tax_method =='0' && gstrate!='') {
                var actprice = calcActualAmt(price,gstrate);
                $('#prdprice').html('Actual Price : ₹'+actprice);

                if(cost!=''){
                    var benf = actprice - actcost
                    $('#prdprice').append(' Benefit : ₹'+benf.toFixed(2));
                    $('#prdprice').addClass('actualamt');
                }
            }
            else {
                $('#prdprice').html('');
                $('#prdprice').removeClass('actualamt');
            }
            if(tax_method =='1') {
                $('#prdcost').html('');
                $('#prdprice').html('');
                $('#prdcost').removeClass('actualamt');
                $('#prdprice').removeClass('actualamt');
            }
        });

        //datepicker
        $(function () {
            $('#start_date').datepicker({
                viewMode: 'days',
                format: 'dd-mm-yyyy'
            });
        });
        $(function () {
            $('#end_date').datepicker({
                viewMode: 'days',
                format: 'dd-mm-yyyy'
            });
        });

        $("#add_item").autocomplete({
            source: '<?php echo base_url();?>products/suggestions',
            minLength: 1,
            autoFocus: false,
            delay: 250,
            response: function (event, ui) {
                if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                    //audio_error.play();
                    bootbox.alert('<?= lang('no_product_found') ?>', function () {
                        $('#add_item').focus();
                    });
                    $(this).val('');
                }
                else if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
                else if (ui.content.length == 1 && ui.content[0].id == 0) {
                    //audio_error.play();
                    bootbox.alert('<?= lang('no_product_found') ?>', function () {
                        $('#add_item').focus();
                    });
                    $(this).val('');

                }
            },
            select: function (event, ui) {
                event.preventDefault();
                if (ui.item.id !== 0) {
                    var row = add_product_item(ui.item);
                    if (row) {
                        $(this).val('');
                    }
                } else {
                    //audio_error.play();
                    bootbox.alert('<?= lang('no_product_found') ?>');
                }
            }
        });
//        $('#add_item').removeAttr('required');
  //      $('form[data-toggle="validator"]').bootstrapValidator('removeField', 'add_item');

        //on change product type
        $("#type").change(function () {

            var gsttype = $(this).val();
            if(gsttype != 'service') {

                // $('#search_by option [value=hsn]').attr('selected', true);
                $('#search_by_goods').val('hsn');
                $('#goodsbox').slideDown();
                $('#servicebox').slideUp();
                var text = $("#search_by_goods").find("option:selected").text();
                text = 'Type 3 or more characters of '+text;
                $('#search_txt').attr('placeholder',text);
                $("#codespan").html('HSN Code');
                $("#namespan").html('Goods Name');
            }
            else{
                // $('input:select[name=search_by][value=sac]').attr('selected', true);
                $('#search_by_ser').val('sac');
                $('#goodsbox').slideUp();
                //$('#servicebox').css('display', 'block');
                $('#servicebox').slideDown();
                var text = $("#search_by_ser").find("option:selected").text();
                text = 'Type 3 or more characters of '+text;
                $('#search_txt').attr('placeholder',text);
                $("#codespan").html('SAC Code');
                $("#namespan").html('Service Description');
            }

            $('#search_txt').val('')
            $("#gstrate").val('');
            $("#gstrate").val('');
            $("#gstcode").val('');
            $("#gstname").val('');

        })


        $('#type').change(function () {
            var t = $(this).val(); //alert(t);
            if (t !== 'standard') {
                $('.standard').slideUp();
                //   $('#cost1').attr('required', 'required');
                // $('#track_quantity').iCheck('uncheck');
                // $('form[data-toggle="validator"]').bootstrapValidator('addField', 'cost1');
            } else {
                $('.standard').slideDown();
                //   $('#track_quantity').iCheck('check');
                //  $('#cost1').removeAttr('required');
                //$('form[data-toggle="validator"]').bootstrapValidator('removeField', 'cost1');
            }
            if (t !== 'digital') {
                $('.digital').slideUp();
                $('#file_link').removeAttr('required');
                //  $('form[data-toggle="validator"]').bootstrapValidator('removeField', 'file_link');
            } else {
                $('.digital').slideDown();
                $('#file_link').attr('required', 'required');
                //$('form[data-toggle="validator"]').bootstrapValidator('addField', 'file_link');
            }
            if (t !== 'combo') {
                $('.combo').slideUp();
            } else {

                $('.combo').slideDown();
            }
            if (t == 'standard' || t == 'combo') {

                $('.standard_combo').slideDown();
            } else {
                $('.standard_combo').slideUp();
            }
        });

        /* var t = $('#type').val();
         if (t !== 'standard') {
         $('.standard').slideUp();
         // $('#cost1').attr('required', 'required');
         //  $('#track_quantity').iCheck('uncheck');
         //$('form[data-toggle="validator"]').bootstrapValidator('addField', 'cost1');
         } else {
         $('.standard').slideDown();
         //  $('#track_quantity').iCheck('check');
         //$('#cost1').removeAttr('required');
         //$('form[data-toggle="validator"]').bootstrapValidator('removeField', 'cost1');
         }
         if (t !== 'digital') {
         $('.digital').slideUp();
         //$('#file_link').removeAttr('required');
         //$('form[data-toggle="validator"]').bootstrapValidator('removeField', 'file_link');
         } else {
         $('.digital').slideDown();
         //$('#file_link').attr('required', 'required');
         //$('form[data-toggle="validator"]').bootstrapValidator('addField', 'file_link');
         }
         if (t !== 'combo') {
         $('.combo').slideUp();
         } else {
         $('.combo').slideDown();
         }
         if (t == 'standard' || t == 'combo') {
         $('.standard_combo').slideDown();
         } else {
         $('.standard_combo').slideUp();
         }
         */
        <?php
        if($this->input->post('type') == 'combo') {
            $c = sizeof($_POST['combo_item_code']);
            for ($r = 0; $r <= $c; $r++) {
                if(isset($_POST['combo_item_code'][$r]) && isset($_POST['combo_item_quantity'][$r]) && isset($_POST['combo_item_price'][$r])) {
                    $items[] = array('id' => $_POST['combo_item_id'][$r], 'name' => $_POST['combo_item_name'][$r], 'code' => $_POST['combo_item_code'][$r], 'qty' => $_POST['combo_item_quantity'][$r], 'price' => $_POST['combo_item_price'][$r]);
                }
            }
            echo '
            var ci = '.json_encode($items).';
            $.each(ci, function() { add_product_item(this); });
            ';
        }
        ?>


        <?php

        if(!empty($combo_items)) {
           // echo 'alert('.$combo_items.')';
            echo '
                var ci = '.json_encode($combo_items).';
                $.each(ci, function() { add_product_item(this); });
                ';
        }
        ?>

       function add_product_item(item) {
            if (item == null) {
                return false;
            }
            item_id = item.id;
            //alert(items[item_id]);
            if(items[item_id]) { //alert(item_id);
                items[item_id].qty = (parseFloat(items[item_id].qty) + 1).toFixed(2);
            } else {
                items[item_id] = item;
            }
            var pp = 0;
            $("#prTable tbody").empty();
            $.each(items, function () {
                var row_no = this.id;
                var newTr = $('<tr id="row_' + row_no + '" class="item_' + this.id + '" data-item-id="' + row_no + '"></tr>');
                tr_html = '<td><input name="combo_item_id[]" type="hidden" value="' + this.id + '"><input name="combo_item_name[]" type="hidden" value="' + this.name + '"><input name="combo_item_code[]" type="hidden" value="' + this.code + '"><span id="name_' + row_no + '">' + this.code + ' - ' + this.name + '</span></td>';
                tr_html += '<td><input class="form-control text-center rquantity" name="combo_item_quantity[]" type="text" value="' + this.qty + '" data-id="' + row_no + '" data-item="' + this.id + '" id="quantity_' + row_no + '" onClick="this.select();"></td>';
                tr_html += '<td><input class="form-control text-center rprice" name="combo_item_price[]" type="text" value="' + this.price + '" data-id="' + row_no + '" data-item="' + this.id + '" id="combo_item_price_' + row_no + '" onClick="this.select();"></td>';
                tr_html += '<td class="text-center"><i class="fa fa-times tip del" id="' + row_no + '" title="Remove" style="cursor:pointer;"></i></td>';
                newTr.html(tr_html);
                newTr.prependTo("#prTable");
                pp += (parseFloat(this.price)*parseFloat(this.qty));
            });
            $('.item_' + item_id).addClass('warning');
            $('#price').val(pp);
            return true;
        }

        $(document).on('click', '.del', function () {
            var id = $(this).attr('id');
            delete items[id];
            $(this).closest('#row_' + id).remove();
            calculate_price();
        });

        function calculate_price() {
            var rows = $('#prTable').children('tbody').children('tr');
            var pp = 0;
            $.each(rows, function () {
               // $('.add').click(function() {
                  //  var value = parseFloat($(this).find('.rprice').val())*parseFloat($(this).find('.rquantity').val())
                  //  $('#total').text( value.toFixed(2) );
                //});
              //  var value = parseFloat($(this).find('.rprice').val())*parseFloat($(this).find('.rquantity').val());
                //pp += value.toFixed(2);
               pp += formatDecimal(parseFloat($(this).find('.rprice').val())*parseFloat($(this).find('.rquantity').val()));
            });
            $('#price').val(pp);
            return true;
        }

        $(document).on('change', '.rquantity, .rprice', function () {
            calculate_price();
        });

        function calcActualAmt (amt,gstrate) {
            var actamt = amt / (1 + (gstrate / 100));
            return actamt.toFixed(2);
        }
    });

    $(document).ready(function () {




        /*   var t = "<?=$product->type?>";
         if (t !== 'standard') {
         $('.standard').slideUp();
         $('#cost1').attr('required', 'required');
         $('#track_quantity').iCheck('uncheck');
         $('form[data-toggle="validator"]').bootstrapValidator('addField', 'cost1');
         } else {
         $('.standard').slideDown();
         $('#track_quantity').iCheck('check');
         $('#cost1').removeAttr('required');
         $('form[data-toggle="validator"]').bootstrapValidator('removeField', 'cost1');
         }
         if (t !== 'digital') {
         $('.digital').slideUp();
         $('#file_link').removeAttr('required');
         $('form[data-toggle="validator"]').bootstrapValidator('removeField', 'file_link');
         } else {
         $('.digital').slideDown();
         $('#file_link').attr('required', 'required');
         $('form[data-toggle="validator"]').bootstrapValidator('addField', 'file_link');
         }
         if (t !== 'combo') {
         $('.combo').slideUp();
         //$('#add_item').removeAttr('required');
         //$('form[data-toggle="validator"]').bootstrapValidator('removeField', 'add_item');
         } else {
         $('.combo').slideDown();
         //$('#add_item').attr('required', 'required');
         //$('form[data-toggle="validator"]').bootstrapValidator('addField', 'add_item');
         }*/

    });
</script>




<!-- modal for add manufacturer-->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Manufacturer</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>

            </div>
            <form role="form"  method="post" id="manuf">
                <div class="modal-body">

                    <div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>
                        <input type="text" name="add_manufacturer" class="form-control" id="add_manufacturer" required>
                        <span id="error"></span>
                    </div>


                </div>
                <div class="modal-footer">

                    <button id="add_manuf"  class="btn btn-default btn btn-primary" >Add Manufacturer</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script type="text/javascript" src="<?php echo base_url(); ?>/assets/js/tinymce/jquery.tinymce.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>/assets/js/tinymce/tinymce.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>/assets/js/tinymce.min.js"></script>

<script type="text/javascript">
   
    tinymce.init({
        selector: "textarea.editor",
        plugins: ["image code advlist autolink lists link image charmap print preview anchor",
            "searchreplace visualblocks code fullscreen",
            "insertdatetime media table contextmenu paste"
        ],
        toolbar: 'undo redo | link image | code insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent',


        // enable title field in the Image dialog
        image_title: true,
        // enable automatic uploads of images represented by blob or data URIs
        automatic_uploads: true,
        // URL of our upload handler (for more details check: https://www.tinymce.com/docs/configure/file-image-upload/#images_upload_url)
        // images_upload_url: 'postAcceptor.php',
        // here we add custom filepicker only to Image dialog
        file_picker_types: 'image',
        // and here's our custom image picker
        file_picker_callback: function(cb, value, meta) {
            var input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');

            // Note: In modern browsers input[type="file"] is functional without
            // even adding it to the DOM, but that might not be the case in some older
            // or quirky browsers like IE, so you might want to add it to the DOM
            // just in case, and visually hide it. And do not forget do remove it
            // once you do not need it anymore.

            input.onchange = function() {
                var file = this.files[0];

                var reader = new FileReader();
                reader.onload = function () {
                    // Note: Now we need to register the blob in TinyMCEs image blob
                    // registry. In the next release this part hopefully won't be
                    // necessary, as we are looking to handle it internally.
                    var id = 'blobid' + (new Date()).getTime();
                    var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                    var base64 = reader.result.split(',')[1];
                    var blobInfo = blobCache.create(id, file, base64);
                    blobCache.add(blobInfo);

                    // call the callback and populate the Title field with the file name
                    cb(blobInfo.blobUri(), { title: file.name });
                };
                reader.readAsDataURL(file);
            };

            input.click();
        }
    });

</script>