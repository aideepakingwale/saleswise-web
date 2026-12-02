<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add Product</li>
</ul>
<main class="app-content">

<main class="app-content">
    


    <div class="row">
        <div class="col-md-12">
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $_SESSION['error']; ?>.
                </div>
                <?php unset($_SESSION['error']);
            } ?>
           <div class="panel panel-default">

                    <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>products/add" data-toggle="validator" enctype="multipart/form-data">
                        <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                            <div class="col-lg-6">

                            <div class="form-group">
                                <label for="type">Product Type <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="type" name="type" value="<?= (isset($_POST['type']) ? $_POST['type'] :  'standard') ;?>" readonly="readonly">
                                <!-- <select class="form-control" name="type" id="type" required>
                                    <option value="standard">Standard</option>
                                    

                                </select> -->
                            </div>
                            <div class="form-group ">
                                <label for="exampleInputPoduct">Product Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :  '') ;?>" placeholder="Product Name" required>
                            </div>
                            <div class="form-group ">
                                <label for="exampleInputCode">Item Code</label>
                                <input type="number" class="form-control" id="icode" name="icode" value="<?= (isset($_POST['icode']) ? $_POST['icode'] :  '') ;?>" placeholder="Item Code">
                            </div>
                            <div class="form-group ">
                                <label for="exampleInputBarcode">Barcode / EAN Code </label>
                                <div class="input-group">
                                    <input type="text" name="code" value="" class="form-control" id="code" value="<?= (isset($_POST['name']) ? $_POST['name'] :  '') ;?>"  data-bv-field="code">
                                    <span class="input-group-addon pointer" id="random_num" style="padding: 1px 15px;">
                                        <i class="fa fa-random" style="pading-left:5px;padding-top: 10px;" ></i>
                                    </span>
                                </div>
                            </div>
                            <div id="gstsearchbox" >
                                 <div class="form-group" id='goodsbox' >
                                     <label for="exampleSelect1">Search By</label>
                                     <select class="form-control" name="search_by" id="search_by_goods">
                                         <option value="hsn">HSN Code</option>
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
                                     <input type="text" class="form-control" id="gstcode" name="hsncode">
                                 </div>
                                 <div class="form-group">
                                     <label for="exampleInputFile">Goods Name</label>
                                     <input type="text" class="form-control" id="gstname"  value="<?= (isset($_POST['goodsname']) ? $_POST['goodsname'] :  '') ;?>" name="goodsname">
                                 </div>
                                 <div class="form-group">
                                <label>MRP Price<span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="mrp" name="mrp" placeholder="MRP Price"  value="<?= (isset($_POST['mrp']) ? $_POST['mrp'] :  '') ;?>" required>
                                </div>
                            
                            <div class="form-group standard_combo">
                                <label for="exampleInputUPrice" >Per Unit Price<span class="asterisk">*</span></label>
                                <input  type="text" class="form-control" id="uprice" name="uprice" value="<?= (isset($_POST['uprice']) ? $_POST['uprice'] :  '') ;?>" placeholder="Product Unit Price" required>
                            </div>
                            <b><span id="prdprice"></span></b>
                                <div style="clear:both;height:5px;"></div>
                            <div class="form-group standard_combo">
                                <label for="exampleInputDprice" >Per Dozen Price</label>
                                <input  type="text" class="form-control" id="dprice" name="dprice" value="<?= (isset($_POST['dprice']) ? $_POST['dprice'] :  '') ;?>" placeholder="Product Unit Price">
                            </div>
                            <div class="col-lg-6">
                            <div class="form-group standard_combo">
                                <label for="exampleInputCsize" >Products In Case</label>
                                <input  type="number" class="form-control" id="csize" name="csize"  value="<?= (isset($_POST['csize']) ? $_POST['csize'] :  '') ;?>" placeholder="Products In Case">
                            </div>
                            </div>
                            <div class="col-lg-6">
                            <div class="form-group standard_combo">
                                <label for="exampleInputCPrice" >Per Case Price</label>
                                <input  type="text" class="form-control" id="cprice" name="cprice"  value="<?= (isset($_POST['cprice']) ? $_POST['cprice'] :  '') ;?>" placeholder="Product Unit Price">
                            </div>
                            </div>
                            <div class="form-group">
                                <label >Product Cost</label>
                                <input type="text" class="form-control" id="cost1" name="cost1"  value="<?= (isset($_POST['cost1']) ? $_POST['cost1'] :  '') ;?>" placeholder="Product Cost" >
                                <br><b><span id="prdcost"></span></b>
                            </div>
                            <div class="form-group">
                                     <label>GST Rate(%) <span class="asterisk">*</span></label>
                                     <input type="text" class="form-control" id="gstrate" name="gstrate"  value="<?= (isset($_POST['gstrate']) ? $_POST['gstrate'] :  '') ;?>" required>
                                 </div>
                            <div class="form-group standard_combo">
                                <label for="exampleInputPassword1" >Weight (kg)</label>
                                <input  type="text" class="form-control" id="weight" name="weight" value="<?= (isset($_POST['weight']) ? $_POST['weight'] :  '') ;?>" placeholder="Weight">
                            </div>
                            <div class="form-group ">
                                <label for="exampleSelect1">Manufacturer <span class="asterisk">*</span><a class="btn btn-xs btn-primary " style="margin-left: 10px" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a></label>
                                <select class="form-control" id="manufacturer" name="manufacturer" required>
                                    <option value="">Select Manufacturer</option>
                                    <?php foreach ($manufacturer as $key){?>
                                    <option value=" <?php echo $key->id;?>"><?php echo $key->name;?></option>
                                   <?php }?>
                                </select>
                                <span id="message"></span>
                            </div>
                            <div class="form-group">
                                <label for="exampleSelect1">Brand<a class="btn btn-xs btn-primary " style="margin-left: 10px" href="" data-toggle="modal" data-target="#myModalBrand"><i class="fa fa-plus-circle"></i></a></label>
                                <select class="form-control" id="brand" name="brand">

                                </select>
                                <span id="brandmessage"></span>
                            </div>
                            <div class="form-group">
                                <label for="category">Category <span class="asterisk">*</span><a class="btn btn-xs btn-primary " style="margin-left: 10px" href="" data-toggle="modal" data-target="#myModalCategory"><i class="fa fa-plus-circle"></i></a></label>
                                <select class="form-control" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $key){?>
                                        <option value=" <?php echo $key->id;?>"><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                                <span id="categorymessage"></span>
                            </div>
                            <div class="form-group">
                                <label for="subcategory">Sub Category</label>
                                <select class="form-control" id="subcategory" name="subcategory">

                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleSelect1">Product Groups</label>
                                <select class="form-control" id="group" name="group">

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
                                                    <input type="text" class="form-control" id="mrp" name="mrp" placeholder="MRP Price"  value="<?= (isset($_POST['mrp']) ? $_POST['mrp'] :  '') ;?>" required>
                                                 </div>
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </div> -->
                                <div style="clear:both;height:5px;"></div>
                                <!-- <div><label>Product Sale Price</label>
                                <div class="row">
                                    <div class="col-xs-12">
                                    <div id="addprice">
                                        <div class="col-xs-4">
                                            <div class="form-group">
                                                <label >Sale Price 1 <span class="asterisk">*</span></label>
                                                <input type="text" class="form-control" id="price" name="price"  placeholder="Sale Price" required>
                                            </div>
                                            <br><b><span id="prdprice" ></span></b>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div> -->
                                <!-- <br><span id="prdprice"></span>
                                <div style="clear:both;height:5px;"></div> -->

                                <!-- <div class="animated-checkbox">
                                    <label >
                                         <input  type="checkbox"  name="promotion" id="promotion" value="1">
                                        <span class="label-text">Promotion</span>
                                    </label>
                                </div> -->

                                <!-- <div id="promo" style="display:none;">
                                    <div class="well well-sm">
                                        <div class="form-group">
                                            <?= lang("promo_mrp", "promo_mrp") ?>
                                            <label for="exampleInputFile">Promotion MRP </label>
                                            <select name="promo_mrp" id="promo_mrp" class="form-control tip">
                                                <option value="">Select MRP</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                           <label for="exampleInputFile">Promotion Price</label>

                                            <input type="text" class="form-control" id="promo_price" name="promo_price"  value="<?= (isset($_POST['name']) ? $_POST['name'] :  '') ;?>"  placeholder="Promotion Price" >
                                        </div>
                                        <div class="form-group">
                                           <label for="exampleInputFile">Start Date</label>
                                           <input type="text" class="form-control" id="start_date"  value="<?= (isset($_POST['start_date']) ? $_POST['start_date'] :  '') ;?>" name="start_date" >
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputFile">End Date</label>
                                            <input type="text" class="form-control" id="end_date"  value="<?= (isset($_POST['end_date']) ? $_POST['end_date'] :  '') ;?>" name="end_date" >
                                        </div>
                                    </div>
                                </div> -->


                      <!--  <div class="form-check">
                            <label class="form-check-label">
                                <input class="form-check-input" type="checkbox">Featured (Shop homepage listing)
                            </label>
                        </div>-->
                                <!-- <div class="animated-checkbox">
                                    <label >
                                        <input  type="checkbox"  name="custom_field" id="custom_field" value="1">
                                        <span class="label-text">Custom Fields</span>
                                    </label>
                                </div> -->


                                <!-- <div class="row" id="extras-con" style="display: none;">

                                    <div class="col-xs-4">
                                        <div class="form-group all">
                                            <label for="exampleInputFile">Product Custom Field 1</label>
                                            <input class="form-control" id="cf1" name="cf1" type="text">

                                        </div>
                                    </div>

                                    <div class="col-xs-4">
                                        <div class="form-group all">
                                            <label for="exampleInputFile">Product Custom Field 2</label>
                                            <input class="form-control" id="cf2" name="cf2" type="text">
                                        </div>
                                    </div>

                                    <div class="col-xs-4">
                                        <div class="form-group all">
                                            <label for="exampleInputFile">Product Custom Field 3</label>
                                            <input class="form-control" id="cf1" name="cf1" type="text">
                                        </div>
                                    </div>

                                    <div class="col-xs-4">
                                        <div class="form-group all">
                                            <label for="exampleInputFile">Product Custom Field 4</label>
                                            <input class="form-control" id="cf1" name="cf1" type="text">
                                        </div>
                                    </div>

                                    <div class="col-xs-4">
                                        <div class="form-group all">
                                            <label for="exampleInputFile">Product Custom Field 5</label>
                                            <input class="form-control" id="cf1" name="cf1" type="text">
                                        </div>
                                    </div>

                                    <div class="col-xs-4">
                                        <div class="form-group all">
                                            <label for="exampleInputFile">Product Custom Field 6</label>
                                            <input class="form-control" id="cf1" name="cf1" type="text">
                                        </div>
                                    </div>

                                </div> -->

                            <div class="tile-footer">
                                <button class="btn btn-primary" type="submit">Add Product</button>
                            </div>

                    </div>
                             <div class="col-lg-6">
                                <div class="form-group">
                                <label for="exampleSelect1">Product Unit <span class="asterisk">*</span></label>
                                <select class="form-control" id="unit" name="unit" required>
                                    <option value="">Select Unit</option>
                                    <?php foreach ($units as $key){?>
                                        <option value=" <?php echo $key->id;?>"><?php echo $key->name;?></option>
                                    <?php }?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleSelect1">Default Sale Unit</label>
                                <select class="form-control" id="sale_unit" name="sale_unit">
                                    <option value="">Please select unit first</option>

                                </select>
                            </div>                                 
                                 <div class="form-group">
                                     <label for="exampleInputFile">Cess</label>
                                     <input type="text" class="form-control"  value="<?= (isset($_POST['cess']) ? $_POST['cess'] :  '') ;?>" id="cess" name="cess">
                                 </div>
                                 <div class="form-group">
                                     <label>Tax Method</label>
                                     <select class="form-control" id="tax_method" name="tax_method">
                                         <option value="0">Inclusive</option>
                                         <option value="1">Exclusive</option>

                                     </select>
                                 </div>
                                 <div class="form-group">
                            <label for="exampleInputFile">Product Image</label>
                            <input class="form-control" id="product_image" name="product_image" type="file" aria-describedby="fileHelp">
                        </div>

                        <div class="form-group">
                            <label for="exampleInputFile">Product Gallery Images</label>
                            <input class="form-control" id="userfile" name="userfile[]" type="file" aria-describedby="fileHelp" multiple="true">
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea">
                                Product Details</label>
                            <textarea name="details" id="details" class="form-control editor" > </textarea>
                        </div>
                        <div class="form-group">
                            <label for="exampleTextarea">Product Details For Invoice</label>
                            <textarea name="product_details" id="product_details" class="form-control editor" > </textarea>
                        </div>
                            



                                 <div class="combo" style="display:none;">

                                     <div class="form-group">

                                             <label for="exampleInputFile">Add Item</label>
                                             <input type="text" class="form-control" id="add_item" name="add_item" data-placement="top" data-trigger="focus" data-bv-notEmpty-message="Please add items below" placeholder="Add item">
                                         </div>

                                     <div class="control-group table-group">
                                         <label class="table-label" for="combo">Combo Products</label>

                                         <div class="controls table-controls">
                                             <table id="prTable"
                                                    class="table items table-striped table-bordered table-condensed table-hover">
                                                 <thead>
                                                 <tr>
                                                     <th >Product code - name</th>
                                                     <th>quantity</th>
                                                     <th >unit_price</th>
                                                     <th >
                                                         <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                     </th>
                                                 </tr>
                                                 </thead>
                                                 <tbody></tbody>
                                             </table>
                                         </div>
                                     </div>

                                 </div>


                                 <div class="digital" style="display:none;">
                                     <div class="form-group digital">
                                         digital_file
                                         <input id="digital_file" type="file" data-browse-label="browse" name="digital_file"  class="form-control file">
                                     </div>
                                     <div class="form-group">
                                        <label>file_link</label>
                                         <input type="text" class="form-control" id="file_link" name="file_link" value="" >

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
    /*var su = 2;
    $('#addMrpPrice').click(function () {

        if (su <= 3) {

              $('#supplier_1').select2('destroy');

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
         $('select').select2({placeholder: "<?='Select';?>"});
        /* Populate data to state dropdown */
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
        var subcategory_id= 0;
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
                if(data!=0) {
                    $('#message').html('Manufacturer added successfully.');
                    $('#message').css('color','green');
                    $('#add_manufacturer').val('')
                    $('#myModal').modal('toggle');
                    var html='<option value="'+data+'">'+add_manufacturer+'</option>';
                    $('#manufacturer').append(html);
                    $('#manufacturer_brand').append(html);                    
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

        // add brand

        $('#add_brand').click(function (e) {
            e.preventDefault();          

            var add_brand=$('#brand_name').val();
            if(add_brand=='')
            { $('#error_brand_name').html('This field is required.');$('#error_brand_name').css('color','red');
                $('#error_brand_name').show();
            }else
            {
                $('#error_brand_name').html('');
                $('#error_brand_name').hide();
            }
            var add_mfg =$('#manufacturer_brand').val();

            if(add_mfg=='')
            { 
                $('#error_manufacturer_brand').show();
                $('#error_manufacturer_brand').html('This field is required.');$('#error_manufacturer_brand').css('color','red');return;
            }else{
                $('#error_manufacturer_brand').html('');
                $('#error_brand_name').hide();
            }

            $.ajax({
            type: 'POST',
            async: false,
            url: '<?php echo base_url(); ?>products/add_brand',
            data: {name: add_brand, manufacturer: add_mfg},
            dataType: "text",
            success: function (data) {
                if(data!=0) {
                    $('#brandmessage').html('Brand added successfully.');
                    $('#brandmessage').css('color','green');
                    $('#brand_name').val('')
                    $("#manufacturer_brand").val('').trigger('change');
                    $('#myModalBrand').modal('toggle');                   
                    return false;
                }else{
                    $('#brandmessage').html('Brand already exists or having error to add.');
                    $('#brandmessage').css('color','red');
                    $('#brand_name').val('')
                    $("#manufacturer_brand").val('').trigger('change');
                    $('#myModalBrand').modal('toggle');
                    return false;
                }

            }
        });
    });


        // add category

        $('#add_category').click(function (e) {
            e.preventDefault();          

            var add_cat=$('#cat_name').val();
            if(add_cat=='')
            { 
                $('#error_cat_name').show();
                $('#error_cat_name').html('This field is required.');$('#error_cat_name').css('color','red');return;
                
            }else
            {
                $('#error_cat_name').html('');
                $('#error_cat_name').hide();
            }
            var add_parent_cat =$('#parent_category').val();

            $.ajax({
            type: 'POST',
            async: false,
            url: '<?php echo base_url(); ?>products/add_category',
            data: {name: add_cat, parent_cat: add_parent_cat},
            dataType: "text",
            success: function (data) {
                if(data!=0) {
                    $('#categorymessage').html('Category added successfully.');
                    $('#categorymessage').css('color','green');
                    $('#cat_name').val('')
                    $("#parent_category").val('').trigger('change');
                    $('#myModalCategory').modal('toggle');  

                     var html='<option value="'+data+'">'+add_cat+'</option>';
                    $('#category').append(html);
                                    
                    return false;
                }else{
                    $('#categorymessage').html('Category already exists or having error to add.');
                    $('#categorymessage').css('color','red');
                    $('#cat_name').val('')
                    $("#parent_category").val('').trigger('change');
                    $('#myModalCategory').modal('toggle');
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
    /*$("#mrp").live("change", function () {
        var append = '<option value="' + $('#mrp').val() + '">' + $('#mrp').val() + '</option>';
        $('#promo_mrp').append(append);
    })
    $("#mrp2").live("change", function () {
        var append = '<option value="' + $('#mrp2').val() + '">' + $('#mrp2').val() + '</option>';
        $('#promo_mrp').append(append);
    })
    $("#mrp3").live("change", function () {
        var append = '<option value="' + $('#mrp3').val() + '">' + $('#mrp3').val() + '</option>';
        $('#promo_mrp').append(append);
    })*/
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
                pp += formatDecimal(parseFloat($(this).find('.rprice').val())*parseFloat($(this).find('.rquantity').val()));
            });
            $('#price').val(pp);
            return true;
        }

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
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Manufacturer</h4>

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


<div class="modal fade" id="myModalBrand" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Brand</h4>

            </div>
           <form role="form"  method="post" id="addbrand" enctype="multipart/form-data">
                <div class="modal-body">

                    <div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>
                        <input type="text" name="brand_name" class="form-control" id="brand_name" required>
                        <span id="error_brand_name" style="display: none;"></span>

                    </div>
                    
                    <div class="form-group">
                        <label class="control-label" for="name">Manufacturer <span class="asterisk">*</span></label>
                            <select class="form-control" id="manufacturer_brand" name="manufacturer" required style="width:100%;border-radius: 4px;">
                                    <option value="">Select Manufacturer</option>
                                    <?php foreach ($manufacturer as $key){?>
                                    <option value=" <?php echo $key->id;?>"><?php echo $key->name;?></option>
                                   <?php }?>
                                </select>
                                <span id="error_manufacturer_brand"></span>


                    </div>


                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" id="add_brand">Add Brand</button>
                </div>
            </form>
        </div>

    </div>
</div>

<div class="modal fade" id="myModalCategory" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Category</h4>

            </div>
            <form role="form"  method="post" id="addcategory" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>
                        <input type="text" name="name" class="form-control" id="cat_name" required>
                        <span id="error_cat_name" style="display: none;"></span>
                    </div>
                    
                    <div class="form-group">
                        <label class="control-label" for="parent">Parent Category</label>
                        <select class="form-control" id="parent_category" name="category" required style="width:100%;border-radius: 4px;">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $key){?>
                            <option value=" <?php echo $key->id;?>"><?php echo $key->name;?></option>
                                    <?php }?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" id="add_category">Add Category</button>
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