<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Bits/Areas</li>


                </ul>
                 <?= form_open('settings/area_actions', 'id="action-form"') ?>
                 <div class="col-md-12" style="margin-top:10px">
                <div class="btn-group pull-right">
                                                    <a href="#" data-toggle="dropdown" class="btn btn-primary dropdown-toggle" aria-expanded="true">Actions <span class="caret"></span></a>
                                                    <ul class="dropdown-menu" role="menu">
                                                        
                                                        <li><a class="dropdown-item" href="#" data-toggle="modal" data-target="#myModal" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"><i class="fa fa-plus"></i>Add Area/Bit
                    </a></li>
                                                        <li><a class="dropdown-item" href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file
                    </a></li>
                    <li><a class="dropdown-item" href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i> Delete Area/Bit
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
            } ?><?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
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
                        <a href="<?php echo base_url();?>settings/area"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary">RESET</button></a>


                    </div>
                </div>
            </div>
            <div class="panel-body <?php if($_SESSION['usertype']=='super admin') echo 'scroll2';else echo 'scroll';?>">
                 <div class="table-responsive" >
                   <table class="table datatable table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr>
                            <th width="10px;"><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                            <th width="10px;">Sr</th>
                            <th>City</th>
                            <th>Bit/Area</th>
                            <th>Distributor Email</th>
                            <th style="text-align: center; width:10px;">Actions <a class="btn btn-xs btn-primary " style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($area){$i=1;foreach ($area as $key){?>
                            <tr>
                                <td><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="<?= $key->id;?>"></td>
                                <td><?= $i;?></td>
                                <td><?= $key->city;?></td>
                                <td><?= $key->bit;?></td> 
                                <td><?= $key->distributor_email;?></td>
                               <td align="center">

                                   <a style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" class="btn btn-xs btn-primary"  id="modalLink" href="" data-toggle="modal" data-id="<?= $key->id;?>" data-target="#myModalEdit" title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>settings/delete_area/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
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

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/getAreaById/"+id,cache:false,success:function(result){
                $(".edit").html(result);
            }});
        });
    });
</script>
<!--modal for add area-->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Bits/Area</h4>

            </div>
            <form id="add_bt" role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>settings/add_area">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label" for="name">City <span class="asterisk">*</span></label>
                        <input type="text" name="city" class="form-control" id="city" required="required">

                    </div>

                    <div class="form-group">
                        <label class="control-label" for="name">Bit/Area <span class="asterisk">*</span></label>
                        <input type="text" name="area" class="form-control" id="area" required="required">

                    </div>

                    <div class="form-group">
                        <label class="control-label" for="name">Distributor Email <span class="asterisk">*</span></label>
                        <input type="text" name="distributor_email" class="form-control" id="distributor_email" required="required">

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="day">Day </label>
                        <input type="text" name="day" class="form-control" id="day">
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Bit/Area</button>
                </div>
            </form>
        </div>

    </div>
</div>

<!-- modal for edit areas-->
<div class="modal fade" id="myModalEdit" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content edit">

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

        $( "#add_bt" ).validate(


                      {


                        rules: {
                           city: {
                            required: true
               
                          } ,
                           area: {
                            required: true
               
                          }  

                          ,
                           distributor_email: {
                            required: true,
                            email:true        
                          }                  

                        } ,
                        messages:{
                            city: {
                           
                            required:'Please enter city'
                          }
                          

                        },
                        errorPlacement: function (error, element) {

                          // removeServerValidation();
                         
                         
                           error.insertAfter(element); 
                         
                         
                        }

                      });
    });

      
</script>
