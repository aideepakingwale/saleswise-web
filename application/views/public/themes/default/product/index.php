<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Products</li>


                </ul>
                <?= form_open('products/product_actions', 'id="action-form"') ?>
                 <ul style="background-color:gray" class="x-navigation x-navigation-horizontal ">                
                
                 <li class="xn-icon-button pull-right last">
                        <a href="#"><span class="icon fa fa-tasks tip"></span></a>
                        <ul class="xn-drop-left animated zoomIn">
                            <li><a class="dropdown-item" href="<?php echo base_url();?>products/add" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>"><i class="fa fa-plus"></i>Add Product</a></li>
                            <li><a class="dropdown-item" href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file</a></li>

                             <li><a class="dropdown-item" href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i> Delete Product</a></li>
                        </ul>                        
                    </li>
              </ul>
                
<main class="app-content">
   
    <div class="app-title">
       
        <div class="box-icon">
            <ul class="btn-tasks app-breadcrumb breadcrumb side">
        <div class="box-icon">
            
        </div>
                </li>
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
                        <a href="<?php echo base_url();?>products"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" >RESET</button></a>


                    </div>
                </div>
            </div>
    <div class="row">
        <div class="col-md-12">
            <div class=" <?php if($_SESSION['usertype']=='super admin')echo "scroll2"; else echo "scroll"; ?>">
                <div class="table-responsive">
                    <table class="table datatable table table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr>
                            <th><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                            <th>Sr</th>
                            <th>Item Code</th>
                            <th>Name</th>
                            <th>Barcode</th>
                            <th>Brand</th>
                            <th>MRP</th>
                            <th>Unit Price</th>
                            <th>Dozen Price</th>
                            <th>Case Price</th>
                            <th>Cost</th>
                            <th style="text-align: center;width:10px;">Actions <a class="btn btn-primary" style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" href="<?php echo base_url();?>products/add" title="Add Product"><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($products){$i=1;foreach ($products as $key){?>
                        <tr>
                            <td><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="<?= $key->id;?>"></td>
                            <td><?= $i;?></td>
                            <td align="right"><?= $key->item_code;?></td>
                            <td><?= $key->name;?></td>
                            <td><?= $key->code;?></td>
                            <?php if($key->brand){
                                $sql=$this->db->query("select name from ".$this->db->dbprefix."brands where id='$key->brand'")->row();
                           $brand=$sql->name;
                            }else{ $brand='';}?>
                            <td><?= $brand; ?></td>
                            <td align="right"><?= bcdiv($key->mrp,1,2);?></td>
                            <td align="right"><?= bcdiv($key->unit_price,1,2);?></td>
                            <td align="right"><?= bcdiv($key->dozen_price,1,2);?></td>
                            <td align="right"><?= bcdiv($key->case_price,1,2);?></td>
                            <td align="right"><?= bcdiv($key->cost, 1, 2);?></td>
                            <td align="center">

                                <a class="btn btn-xs btn-primary" style="<?php if($_SESSION['usertype']=='super admin') echo 'display:none;'?>" href="<?php echo base_url();?>products/edit_product/<?= $key->id; ?>" title="Edit"><i class="fa fa-edit"></i></a>
                                &nbsp;<a class="btn btn-danger"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>products/delete/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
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

<script language="javascript">
   
    $(document).ready(function () {
 $('select').select2({placeholder: "<?='Select ';?>"});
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
</script>