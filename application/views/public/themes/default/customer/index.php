<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Customers</li>


                </ul>
                 <?= form_open('customer/customer_actions', 'id="action-form"') ?>
                 <ul style="background-color:gray" class="x-navigation x-navigation-horizontal ">                
               
                 <li class="xn-icon-button pull-right last">
                        <a href="#"><span class="icon fa fa-tasks tip"></span></a>
                        <ul class="xn-drop-left animated zoomIn">
                            <li><a class="dropdown-item" href="<?php echo base_url();?>customer/add" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"><i class="fa fa-plus"></i>Add Customer
                    </a></li>
                            <li class="import_cust"><a class="dropdown-item" href="#" data-toggle="modal" data-target="#myModalImport" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"><i class="fa fa-plus"></i>Import Customer
                    </a></li>

                             <li> <a class="dropdown-item" href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i> Delete Customer
                    </a></li>
                        </ul>                        
                    </li>
              </ul>
<main class="app-content">
   
    <div class="app-title">
       
        <div class="box-icon">
            <ul class="btn-tasks app-breadcrumb breadcrumb side">
                <div class="box-icon">
            
        </div>
            </ul>
        </div>

    </div>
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
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" id="getdata" data-action="getdata" >Show</button>
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>customer"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" >RESET</button></a>


                    </div>
                </div>
            </div>
            <div class=" <?php if($_SESSION['usertype']=='super admin')echo "scroll2"; else echo "scroll"; ?>">
                <div class="table-responsive">
                    <table class="table datatable table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr>
                            <th width="10px;"><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                            <!-- <th>Sr</th> -->
                            <th>Business</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Customer Group</th>
                            <th>GSTIN No</th>
                            <th>Address</th>


                            <th style="text-align: center:width:10px;">Actions <a class="btn btn-xs btn-primary " style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>margin-left: 10px" href='<?php echo base_url();?>customer/add'><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($customer){$i=1;foreach ($customer as $key){?>
                            <tr>
                                <td><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="<?= $key->id;?>"></td>
                                <!-- <td><?= $i;?></td> -->
                                <td><?= $key->business_name;?></td>
                                <td><?= $key->name;?></td>
                                <td><?= $key->email;?></td>
                                <td><?= $key->phone;?></td>
                                <td><?= $key->customer_group_name;?></td>
                                <td><?= $key->vat_no;?></td>
                                <td><?= $key->address;?></td>
                                <td align="center">

                                    <a class="btn btn-xs btn-primary" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"  id="modalLink" href="<?php echo base_url();?>customer/edit/<?= $key->id;?>"  title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>customer/delete/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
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


<!-- modal for add brand -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Customer</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>

            </div>
            <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>customer/add_customer">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                    <div class="form-group ">
                        <label class="control-label" for="group_name">Customer Group</label>
                        <select class="form-control" id="group_name" name="group_name">

                            <?php   if(!empty($customer_group)) {
                                foreach ($customer_group as $group) {
                                    echo  '<option value="'.$group->id.'">'.$group->name.'</option>';

                                }
                            }?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="name">Name <span class="asterisk">*</span></label>
                        <input type="text" name="name" class="form-control" id="name" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="gst_no">GSTIN Number </label>
                        <input type="text" name="gst_no" class="form-control" id="gst_no">

                    </div>

                    <div class="form-group">
                        <label class="control-label" for="email">Email</label>
                        <input type="email" name="email" class="form-control" id="email" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="mobile">Mobile <span class="asterisk">*</span></label>
                        <input type="number" name="mobile" class="form-control" id="mobile" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="address">Address <span class="asterisk">*</span></label>
                        <textarea type="text" name="address" class="form-control" id="address" required ></textarea>

                    </div>

                    </div>

                        <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label" for="pin">Postal Code </label>
                        <input type="number" name="pin" class="form-control" id="pin" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="latitude">Latitude</label>
                        <input type="text" name="latitude" class="form-control" id="latitude" >

                    </div><div class="form-group">
                        <label class="control-label" for="longitude">Longitude</label>
                        <input type="text" name="longitude" class="form-control" id="longitude" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="city">City </label>
                        <input type="text" name="city" class="form-control" id="city" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="state">State</label>
                        <select type="text" name="state" class="form-control" id="state" >
                        <option value=""> Select State</option>
                            <?php   if(!empty($states)) {
                                foreach ($states as $state) {
                                    echo  '<option value="'.$state->id.'">'.$state->statename.'</option>';

                                }
                            }?>
                        </select>
                    </div>
                </div>
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Customer</button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    
    $(document).ready(function() {
    $('select').select2({placeholder: "<?='Select ';?>"});
        $(document).on('click', '#modalLink', function() {

            var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>customer/getcustomerById/"+id,cache:false,success:function(result){

                $(".edit").html(result);
            }});
        });
    });
</script>
<!-- modal for edit brand-->
<div class="modal fade" id="myModalEdit" role="dialog">
    <div class="modal-dialog modal-lg">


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
                <h4 class="modal-title">Import Customers</h4>

            </div>
            <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>customer/import_customer" enctype="multipart/form-data">
                <div class="modal-body">
                    <span>Please fill in the information below. The field labels marked with * are required input fields.</span>
                    <a href="<?php echo base_url(); ?>assets/csv/sample.csv" class="btn btn-primary pull-right">
                        <i class="fa fa-download"></i> Download Sample File
                    </a><br/><br/><br/>
                    <div class="well well-small">
                        <span class="text-warning">The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span><br/>
                        <span>The correct column order is <b>(Business_name,Name,GST_No,Email,Phone,Address,Area,City,Postal Code,State,Latitude,Longitude,Distributer Email)</b> & you must follow this.</span><br/>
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
        $(".import_cust").click(function (argument) {
            // body...
            $("#myModalImport").modal('show');
        });
    });
</script>