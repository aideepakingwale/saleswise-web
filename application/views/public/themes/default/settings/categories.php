<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Categories</li>


                </ul>
                <?= form_open('settings/category_actions', 'id="action-form"') ?>
                 <div class="col-md-12" style="margin-top:10px">
                <div class="btn-group pull-right">
                                                    <a href="#" data-toggle="dropdown" class="btn btn-primary dropdown-toggle" aria-expanded="true">Actions <span class="caret"></span></a>
                                                    <ul class="dropdown-menu" role="menu">
                                                        
                                                        <li><a class="dropdown-item" href="#" data-toggle="modal" data-target="#myModal" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"><i class="fa fa-plus"></i>Add Category
                    </a></li>
                                                        <li><a class="dropdown-item" href="#" data-toggle="modal" data-target="#myModalImport" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"><i class="fa fa-plus"></i>Import Categories
                    </a></li>
                    <li> <a class="dropdown-item" href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file
                    </a></li>

                    <li><a class="dropdown-item" href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i> Delete Categories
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
                        <a href="<?php echo base_url();?>settings/categories"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary">RESET</button></a>


                    </div>
                </div>
            </div>
            <div class="panel-body <?php if($_SESSION['usertype']=='super admin')echo "scroll2"; else echo "scroll"; ?>">
                <div class="table-responsive" >
                    <table class="table datatable table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr><th width="10px;"><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                            <th width="10px;">Sr</th>
                            <th>Category Name</th>
                            <th>Parent Category</th>

                            <th style="text-align: center;width:10px;">Actions <a class="btn btn-xs btn-primary " style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($categories){$i=1;foreach ($categories as $key){

                           if($key->parent_id==NULL || $key->parent_id==0){
                               $parent='';
                           }else {
                               $q = $this->db->get_where('categories', array('id' => $key->parent_id))->row();
                               $parent= $q->name;
                           }
                            ?>
                            <tr>
                                <td><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="<?= $key->id;?>"></td>
                                <td><?= $i;?></td>
                               <td><?= $key->name;?></td>

                                <td><?= $parent;?></td>

                                <td align="center">
                                    <a style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" class="btn btn-xs btn-primary"  id="modalLink" href="" data-toggle="modal" data-id="<?= $key->id;?>" data-target="#myModalEdit" title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>settings/delete_category/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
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
        $('select').select2({placeholder: "<?='Select company';?>"});
        $(document).on('click', '#modalLink', function() {

            var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/getCategoryById/"+id,cache:false,success:function(result){
                $(".edit").html(result);
            }});
        });
    });
</script>
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Category</h4>

            </div>
            <form role="form" id="add_cat" data-toggle="validator" method="post" action="<?php echo base_url();?>settings/add_category" enctype="multipart/form-data">
                <div class="modal-body">

                    <div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>
                        <input type="text" name="name" class="form-control" id="name" required>

                    </div>
                    <!-- <div class="form-group">
                        <label class="control-label" for="userfile">Image </label>
                        <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >

                    </div> -->
                    <div class="form-group">
                        <label class="control-label" for="parent">Parent Category</label>
                        <select class="form-control" style="width:100%" id="parent" name="parent">
                            <option value="">Select Parent Category</option>
                            <?php   if(!empty($category)) {
                                foreach ($category as $category) {
                                    echo  '<option value="'.$category->id.'">'.$category->name.'</option>';

                                }
                            }?>


                        </select>


                    </div>


                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Category</button>
                </div>
            </form>
        </div>

    </div>
</div>



<!-- modal for edit category-->
<div class="modal fade" id="myModalEdit" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content edit">

        </div>

    </div>
</div>

<!-- modal for import brand-->
<div class="modal fade" id="myModalImport" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Import Categories</h4>

            </div>
            <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>settings/import_categories" enctype="multipart/form-data">
                <div class="modal-body">
                    <span>Please fill in the information below. The field labels marked with * are required input fields.</span>
                    <a href="<?php echo base_url(); ?>assets/csv/sample_categories.csv" class="btn btn-primary pull-right">
                        <i class="fa fa-download"></i> Download Sample File
                    </a><br/><br/><br/>
                    <div class="well well-small">
                        <span class="text-warning">The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span><br/>
                        <span>The correct column order is <b>(Name, Parent Category Code)</b> & you must follow this.</span><br/>
                        <span class="text-info">
                    Please make sure the csv file is UTF-8 encoded and not saved with byte order mark (BOM).
                </span><br/>
                        <span>If your csv file has subcategories (child categories - categories with parent category code) then parent categories will be imported first. You will need to import the same file again for subcategories (child categories).
Image and parent category code are optionals.</span>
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
 
   $( "#add_cat" ).validate(


                      {


                        rules: {
                           name: {
                            required: true
               
                          } 
                                     

                        } ,
                        messages:{
                            name: {
                           
                            required:'Please enter category name'
                          }
                          

                        },
                        errorPlacement: function (error, element) {

                          // removeServerValidation();
                         
                         
                           error.insertAfter(element); 
                         
                         
                        }

                      });
});
</script>