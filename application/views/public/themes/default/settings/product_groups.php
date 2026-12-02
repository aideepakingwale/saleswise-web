<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Products Group</li>


                </ul>
                 <?= form_open('settings/productgroup_actions', 'id="action-form"') ?>
                   <div class="col-md-12" style="margin-top:10px">
                <div class="btn-group pull-right">
                                                    <a href="#" data-toggle="dropdown" class="btn btn-primary dropdown-toggle" aria-expanded="true">Actions <span class="caret"></span></a>
                                                    <ul class="dropdown-menu" role="menu">
                                                        
                                                        <li> <a class="dropdown-item" href="#" data-toggle="modal" data-target="#myModal" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"><i class="fa fa-plus"></i>Add Product Group
                    </a></li>
                                                        <li> <a class="dropdown-item" href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file
                    </a></li>
                    <li> <a class="dropdown-item" href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i> Delete Product Group
                    </a></li>

                                                                                                        
                                                    </ul>
                                                </div>
                                            </div>

<main class="app-content">
   
  
    <div class="row">
        <div class="col-md-12">
            <?php if (isset($_SESSION['success'])) { ?>
                <div class="alert alert-success alert-dismissable">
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
            <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
            <div class="row" style="<?php if($_SESSION['usertype']=='customer admin') echo 'display:none;'?>">
            <div class="col-md-4">
                    <div class="form-group all" id="test">
                       <?php
                        $cf[''] = "";
                        if(!empty($companies)) {
                            foreach ($companies as $companies) {
                                $cf[$companies->id] = $companies->company_name;
                            }
                        }
                        echo form_dropdown('company', $cf, (isset($_POST['company']) ? $_POST['company'] : ''), 'class="form-control select" id="company" placeholder="select company" style="width:100%"')
                        ?>
                    </div>
                </div>
            <div class="col-md-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" id="getdata" data-action="getdata">Show</button>
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>settings/product_group"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary">RESET</button></a>


                    </div>
                </div>
            </div>
            <div class="panel-body <?php if($_SESSION['usertype']=='super admin')echo "scroll2"; else echo "scroll"; ?>">
               <div class="table-responsive" >
                  <table class="table datatable table-bordered table-hover table-striped" id="sampleTable" style="width:100%">
                        <thead>
                        <tr>
                            <th width="10px;"><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                            <th  width="10px;">Sr</th>
                            <th>Group Name</th>
                            <th>Category Name</th>
                            <th>Sub Category Name</th>
                            <th style="text-align: center; width:10px;">Actions <a class="btn btn-xs btn-primary " style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($product_groups){$i=1;foreach ($product_groups as $key){ ?>
                            <tr>
                                <td><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="<?= $key->id;?>"></td>
                                <td><?= $i;?></td>
                                <td><?= $key->group_name;?></td>
                                <td><?= $key->name;?></td>
                                <td><?= $key->subcategory;?></td>
                                <td align="center">

                                    <a style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" class="btn btn-xs btn-primary"  id="modalLink" href="" data-toggle="modal" data-id="<?= $key->id;?>" data-target="#myModalEdit" title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>settings/delete_product_groups/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
                                </td>
                            </tr>
                            <?php $i++;} }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('submit', 'submit', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
</main>

<script>
   
    $(document).ready(function() {
    $('select').select2({placeholder: "<?='Select ';?>"});
        $(document).on('click', '#modalLink', function() {

            var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/getGroupById/"+id,cache:false,success:function(result){
                $(".edit").html(result);
            }});
        });
    });
</script>
<!--modal for add product group-->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Product Group</h4>

            </div>
            <form id="add_pg" role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>settings/add_product_group">
                <div class="modal-body">

                   <div class="form-group">
                        <label class="control-label" for="base_unit">Category <span class="asterisk"> *</span></label>
                        <select style="width:100%" class="form-control" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <?php   if(!empty($categories)) {
                                foreach ($categories as $categories) {
                                    echo  '<option value="'.$categories->id.'">'.$categories->name.'</option>';

                                }
                            }?>


                        </select>


                    </div>

                    <div class="form-group">
                        <label class="control-label" for="base_unit">Sub Category </label>
                        <select style="width:100%" class="form-control" id="subcategory" name="subcategory" >
                        </select>


                     </div>
                    <div class="form-group">
                        <label class="control-label" for="name">Group Name <span class="asterisk">*</span></label>
                        <input type="text" name="group_name" class="form-control" id="group_name" required>

                    </div>

                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Product Group</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        /* Populate data to state dropdown */
        $('#category').on('change', function () {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url(); ?>products/getSubCategories/',
                    data: 'category_id=' + id,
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


    });
</script>

<!-- modal for edit brand-->
<div class="modal fade" id="myModalEdit" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content edit">

        </div>

    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {

       $(document).on('change', '#category1',function () {
         //   $('#category1').on('change', function () {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url(); ?>products/getSubCategories/',
                    data: 'category_id=' + id,
                    dataType: "text",
                    success: function (data) {
//alert(data);
                        //  $('#psc').html(data);
                        if(data.trim() !== ''){

                            if(data=='null'){
                                $('#psc').html('<option value="">No Subcategory</option>');
                            }else{
                            var JSONObject1 = JSON.parse(data);

                            if (JSONObject1.length > 0) {
                                $('#psc').html('');
                                for (var key in JSONObject1) {

                                    if (JSONObject1.hasOwnProperty(key)) {

                                         var option1 = $('<option />');
                                           option1.attr('value', JSONObject1[key]["id"]).text(JSONObject1[key]["text"]);


                                        $('#psc').append(option1);
                                    }
                                }

                            } else {
                                $('#psc').html('<option value="">No Subcategory</option>');
                            }

                            }
                        }else if(data.trim()==''){
                            $('#psc').html('<option value="">No Subcategory</option>');
                        }
                    }
                });
            } else {
                $('#psc').html('<option value="">Select Category first</option>');

            }
        });
    });
</script>


<!-- modal for import brand-->
<div class="modal fade" id="myModalImport" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">IMPORT PRODCUCT GROUP</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>

            </div>
            <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>settings/import_product_group" enctype="multipart/form-data">
                <div class="modal-body">
                    <span>Please fill in the information below. The field labels marked with * are required input fields.</span>
                    <a href="<?php echo base_url(); ?>assets/csv/sample_product_group.csv" class="btn btn-primary pull-right">
                        <i class="fa fa-download"></i> Download Sample File
                    </a><br/><br/><br/>
                    <div class="well well-small">
                        <span class="text-warning">The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span><br/>
                        <span>The correct column order is <b>(Name, Category, Sub Category)</b> & you must follow this.</span><br/>
                        <span class="text-info">
                    Please make sure the csv file is UTF-8 encoded and not saved with byte order mark (BOM).
                </span>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="userfile">Upload File <span class="asterisk">*</span></label>
                        <input type="file" data-browse-label="browse" name="userfile" class="form-control file" data-show-upload="false" data-show-preview="false" id="csv_file" required />

                    </div>


                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Import</button>
                </div>
            </form>
        </div>

    </div>
</div>


<script language="javascript">
    $(document).ready(function () {

        $('#delete').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

        $('#excel').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

        $('#pdf').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

        $('#getdata').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

    });

    $(document).ready(function () {
        $("#selectall").click(function () {
            $(".checkBoxClass").prop('checked', $(this).prop('checked'));
        });
    });

    $(document).ready(function (argument) {
    // body...
 
   $( "#add_pg" ).validate(


                      {


                        rules: {
                           group_name: {
                            required: true
               
                          } 
                          ,
                          category: {
                            required: true
               
                          }                

                        } ,
                        messages:{
                            name: {
                           
                            required:'Please enter group name'
                          },
                          category: {
                           
                            required:'Please select category'
                          }
                          

                        },
                        errorPlacement: function (error, element) {

                          // removeServerValidation();
                         
                         
                           error.insertAfter(element); 
                         
                         
                        }

                      });





      $( "#edit_grp" ).validate(


                      {


                        rules: {
                           group_name: {
                            required: true
               
                          } 
                          ,
                          category1: {
                            required: true
               
                          }                

                        } ,
                        messages:{
                            name: {
                           
                            required:'Please enter group name'
                          },
                          category: {
                           
                            required:'Please select category'
                          }
                          

                        },
                        errorPlacement: function (error, element) {

                          // removeServerValidation();
                         
                         
                           error.insertAfter(element); 
                         
                         
                        }

                      });
});
</script>