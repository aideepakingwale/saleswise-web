<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<style type="text/css">
    .modal-header .close {
    margin-top: -29
px
;
}
table.datatable thead th, table.dataTable thead td {
  padding: 10px 18px;
  border-bottom: 1px solid #111;
}
ul#actlnk.dropdown-menu{
position: absolute; transform: translate3d(-80px, -127px, 0px); top: 0px; left: 0px; will-change: transform;
}




</style>
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('start_date')) {
    $v .= "&start_date=" . $this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v .= "&end_date=" . $this->input->post('end_date');
}
if ($this->input->post('customer')) {
    $v .= "&customer=" . $this->input->post('customer');
}
if ($this->input->post('salesperson')) {
    $v .= "&salesperson=" . $this->input->post('salesperson');
}
if ($this->input->post('beat')) {
    $v .= "&beat=" . $this->input->post('beat');
}
if ($this->input->post('company')) {
    $v .= "&company=" . $this->input->post('company');
}
?>
 <script>
    $(document).ready(function () {
       
    function checkbox(x) {
        return '<div class="text-center"><input class="checkbox multi-select" type="checkbox" name="val[]" value="' + x + '" /></div>';
    }

    function sale_status(x) {
        if(x=='0')
            return 'Pending';
        else if(x=='1')
            return 'Delivered';
        else if(x=='2')
            return 'Confirmed';
        else if(x=='3')
            return 'Dispatched';
        else if(x=='4')
            return 'Cancel';
    }

     

        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[2, "desc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('settings/getOrderlist/?v=1'.$v) ?>',
        'fnServerData': function (sSource, aoData, fnCallback) {
            aoData.push({
                "name": "<?= $this->security->get_csrf_token_name() ?>",
                "value": "<?= $this->security->get_csrf_hash() ?>"
            });
            $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            }, 
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                var oSettings = oTable.fnSettings();
                nRow.id = aData[0];
                nRow.className = "product_link";
                return nRow;
            },
            "aoColumns": [
                {"mRender":checkbox},null,null,null,null,{"mRender":sale_status},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},null,null,{"mRender": function (data, type, row) {
                    var sess = '<?php  echo $_SESSION['company_id'];?>';

                    action='<div class="btn-group" role="group" aria-label="Button group with nested dropdown"><div class="btn-group" role="group"><button class="btn btn-default btn-primary dropdown-toggle" id="btnGroupDrop1" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Actions</button><div class="dropdown-menu dropdown-menu-right"><a id="modalLink1" class="dropdown-item" href="#" data-toggle="modal" data-id="'+row[0]+'" data-target="#myModal1" title="View Payment"><i class="fa fa-money"></i>View Payments</a><a id="modalLink" class="dropdown-item" href="#" data-toggle="modal" data-id="'+row[0]+'" data-target="#myModal" title="Add Payment"><i class="fa fa-plus"></i>Add Payment</a><a id="edit" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;" ?>" class="dropdown-item" href="<?php echo base_url();?>settings/editsale/'+row[0]+'" title="Edit"><i class="fa fa-edit"></i>Edit Sale</a><a id="delete" class="dropdown-item" href="<?php echo base_url();?>settings/delete_order/'+row[0]+'?>" title="Delete" data-action="delete" onclick="return confirm("Are you sure  to Delete?")"><i class="fa fa-trash-o"></i>Delete Sale</a><a id="statusmodalLink" class="dropdown-item" href="" title="Status" data-toggle="modal" data-id="'+row[0]+'" data-target="#statusModal"><i class="fa fa-plus"></i>Delivery Status</a><a target="_blank" id="pdf" class="dropdown-item" href="<?php echo base_url();?>settings/createpdf/'+row[0]+'/'+row[2]+'"><i class="fa fa-edit"></i>Create PDF</a>';

                 action='<div class="btn-group"><a href="#" data-toggle="dropdown" class="btn btn-primary dropdown-toggle" aria-expanded="true">Actions<span class="caret"></span></a><ul id="actlnk" class="dropdown-menu" role="menu"><li><a id="modalLink1" class="dropdown-item" href="#" data-toggle="modal" data-id="'+row[0]+'" data-target="#myModal1" title="View Payment"><i class="fa fa-money"></i>View Payments</a></li><li><a id="modalLink" class="dropdown-item" href="#" data-toggle="modal" data-id="'+row[0]+'" data-target="#myModal" title="Add Payment"><i class="fa fa-plus"></i>Add Payment</a></li><li><a id="edit" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;" ?>" class="dropdown-item" href="<?php echo base_url();?>settings/editsale/'+row[0]+'" title="Edit"><i class="fa fa-edit"></i>Edit Sale</a></li><li class="delsale"><a id="delete1" class="dropdown-item" href="<?php echo base_url();?>settings/delete_order/'+row[0]+'" title="Delete" data-action="delete" ><i class="fa fa-trash-o"></i>Delete Sale</a></li><li><a id="statusmodalLink" class="dropdown-item" href="" title="Status" data-toggle="modal" data-id="'+row[0]+'" data-target="#statusModal"><i class="fa fa-plus"></i>Delivery Status</a></li><li><a target="_blank" id="pdf" class="dropdown-item" href="<?php echo base_url();?>settings/createpdf/'+row[0]+'/'+row[2]+'"><i class="fa fa-edit"></i>Create PDF</a></li>';
                   
                    if(row[11]!=null && row[12]!=null)
                    {
                       /* action+='<a id="modalLocation" class="dropdown-item" href="#" data-toggle="modal" data-id="'+row[0]+'" data-target="#myModalLocation" title="Order Location" ><i class="fa fa-map-marker"></i>Order Location</a>';*/

                       action+='<li>'+'<a id="modalLocation" class="dropdown-item" href="#" data-toggle="modal" data-id="'+row[0]+'" data-target="#myModalLocation" title="Order Location" ><i class="fa fa-map-marker"></i>Order Location</a>'+'</li>';
                    }
                   // action+='</div></div></div>';
                    action+='</ul></div>';
                    return action;
                }}
            ], 'columnDefs': [
                {
                    "targets": 3,
                    "className": "text-right",
                },
                {
                    "targets": 2,
                    "className": "text-right",
                },
                /*{
                    "targets": 5,
                    "className": "text-right",
                }*/],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                    var gtotal = 0, totalPrice= 0, totalQty = 0;
                for (var i = 0; i < aaData.length; i++) {
                    //totalPrice += parseFloat(aaData[aiDisplay[i]][2]);
                    //totalQty += parseFloat(aaData[aiDisplay[i]][3]);
                    //gtotal += parseFloat(aaData[aiDisplay[i]][5]);
                }
                var nCells = nRow.getElementsByTagName('th');
                //nCells[2].innerHTML = totalPrice.toFixedDown(2);
                //nCells[3].innerHTML = totalQty.toFixedDown(2);
                //nCells[5].innerHTML = gtotal.toFixedDown(2);
                
            }


        });

        
    });

</script> 
<script type="text/javascript">
    
      
</script>
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Placed order list</li>


                </ul>
                 <div class="panel panel-default"> 
    <?= form_open('settings/orderlist', 'id="action-form"') ?>
                <div class="col-md-12" style="margin-top:10px">
                <div class="btn-group pull-right">
                                                    <a href="#" data-toggle="dropdown" class="btn btn-primary dropdown-toggle" aria-expanded="true">Actions <span class="caret"></span></a>
                                                    <ul class="dropdown-menu" role="menu">
                                                        
                                                        <li> <a  href="#" id="xls" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export to Excel file
                    </a></li>

                    <li> <a  href="#" id="xlsdel" data-action="export_del_excel" target="_blank"><i class="fa fa-file-excel-o"></i> PDF Export Product List
                    </a></li>

                    <li> <a  href="#" id="xlssale" data-action="export_sale_excel" target="_blank"><i class="fa fa-file-excel-o"></i> PDF Export Sale List
                    </a></li>
                                                        <li> <a  href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i> Delete Sale
                    </a></li>
                                                                                                        
                                                    </ul>
                                                </div>
                                            </div>
<main class="app-content">
    
   
    <div class="panel-body">
        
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
        </div>
            
            <div class="col-md-3"  style="<?php if($_SESSION['usertype']=='customer admin') echo 'display:none;'?>">
                <label class="control-label" for="company">Company</label>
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
            
                <div class="col-md-3">
                    <label class="control-label" for="Customer">Customer</label>
                    <div class="form-group" id="customers">
                       <?php
                        $cum[''] = "";
                        if(!empty($customers)) {
                            foreach ($customers as $cust) {
                                $cum[$cust->id] = $cust->name;
                            }
                        }
                        echo form_dropdown('customer', $cum, (isset($_POST['customer']) ? $_POST['customer'] : ''), 'class="form-control select" id="customer" placeholder="select customer" style="width:100%"')
                        ?>
                    </div>
                </div> 
                <div class="col-md-3">
                    <label class="control-label" for="Customer">Salesperson</label>
                    <div class="form-group" id="customers">
                       <?php
                        $sp[''] = "";
                        if(!empty($salesperson)) {
                            foreach ($salesperson as $person) {
                                $sp[$person->id] = $person->fname.' '.$person->lname;
                            }
                        }
                        echo form_dropdown('salesperson', $sp, (isset($_POST['salesperson']) ? $_POST['salesperson'] : ''), 'class="form-control select" id="salesperson" placeholder="select salesperson" style="width:100%"')
                        ?>
                    </div>
                </div> 
                                
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="start_date">Start Date</label>
                            <?= form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ''), 'class="form-control" id="start_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="end_date">End Date</label>
                        <?= form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ''), 'class="form-control" id="end_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="control-label" for="Customer">Bit/Area</label>
                    <div class="form-group" id="customers">
                       <?php
                        $be[''] = "";
                        if(!empty($beats)) {
                            foreach ($beats as $area) {
                                $be[$area->id] = $area->bit.'('.$area->city.')';
                            }
                        }
                        echo form_dropdown('beat', $be, (isset($_POST['beat']) ? $_POST['beat'] : ''), 'class="form-control select" id="beat" placeholder="select bit" style="width:100%"')
                        ?>
                    </div>
                </div>                 
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;">Submit</button>
                    </div>
                </div>
                

                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>settings/orderlist"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
                    </div>
                </div>
            </div>
        
    </div>
    <div class="row panel-body">
        <div class="col-md-12">
            <div class="scroll3">
                <div class="table-responsive" style="padding-top:40px" >
                    <table style="width:100%" class="table datatable  table-bordered table-hover table-striped" id="dynamic-table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                                <th width="20%">Date</th>
                            <th>Invoice No</th>
                            <th width="20%">Customer Name</th>
                            <th>Sales Person</th>
                            <th>Sales Status</th>
                            <th>Grand Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th style="width:4%;">Payment Status</th>
                            <th>Bit</th>
                            <th style="text-align: center">Actions <!-- <a class="btn btn-primary" style="margin-left: 10px" href="<?php echo base_url();?>products/add" title="Add Product"><i class="fa fa-plus-circle"></i></a> --></th>                              
                                              
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                               <th></th>
                                <th width="20%">Date</th>
                            <th>Invoice No</th>
                            <th width="20%">Customer Name</th>
                            <th>Sales Person</th>
                            <th>Sales Status</th>
                            <th>Grand Total</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th style="width:4%;">Payment Status</th>
                            <th>Bit</th>
                            <th style="text-align: center">Actions <!-- <a class="btn btn-primary" style="margin-left: 10px" href="<?php echo base_url();?>products/add" title="Add Product"><i class="fa fa-plus-circle"></i></a> --></th>
                            </tr>
                        </tfoot>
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
</div>
</main>
<script type="text/javascript">
   
    $(function () {
         $('select').select2({placeholder: "<?='Select ';?>"});
    $('#start_date').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
     $(function () {
    $('#end_date').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
</script>
<script type="text/javascript">
    
    $('#xls').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

 $('#xlsdel').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

  $('#xlssale').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

    $('#delete').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

    
</script>

<script>
    $(document).ready(function() {

      /*  $('.delsale').click(function (e) {
           
            var v=confirm('Are you sure to delete?');
            console.log(v);
            e.preventDefault();
           
        });*/

         $(document).on('click', '.delsale', function(e) { 

                 var v=confirm('Are you sure to delete?');
            console.log(v);
            if(!v)
            {
                 e.preventDefault();
            }
           
          });

        $("#selectall").click(function () {
            $(".multi-select").prop('checked', $(this).prop('checked'));
        });


        $(document).on('click', '#modalLink', function() {  

            var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/add_payment11/"+id,cache:false,success:function(result){
                if(result=='false')
                {
                    alert("Sale already paid");
                    location.reload();
                }
                else
                $(".payment").html(result);
            }});
            $(".payment").empty();
        });

        $(document).on('click', '#modalLink1', function() {
            var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/payments/"+id,cache:false,success:function(result){
                $(".payment11").html(result);

            }});
            
        });

        $(document).on('click', '#statusmodalLink', function() {
            $(".deliverystatus").empty();
            var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/getStatus/"+id,cache:false,success:function(result){
                $(".deliverystatus").html(result);
            }});
        });

         $(document).on('click', '#modalLocation', function() {  

            var id=$(this).attr('data-id');

            $.ajax({
                type:"POST",
                url:"<?php echo base_url();?>settings/getorderlocation",
                data: 'sale_id=' + id,
                cache:false,
                success:function(data){
               var JSONObject = JSON.parse(data);
                    if(JSONObject!=null && (JSONObject["latitude"]!=null && JSONObject["longitude"]!=null)){
                    $('#us3-lat').val(JSONObject["latitude"]);
                    $('#us3-lon').val(JSONObject["longitude"]);
                    var myLatlng = new google.maps.LatLng(JSONObject["latitude"],JSONObject["longitude"]);
                    var mapOptions = {
                    zoom: 18,
                    center: myLatlng
                    }
                    var map = new google.maps.Map(document.getElementById("us3"), mapOptions);
                    
                    // Place a draggable marker on the map
                    var marker = new google.maps.Marker({
                    position: myLatlng,
                    map: map,
                    draggable:true,
                    title:"Drag me!"
                    });
                       
                    } else {alert("Location not found");}
            }});
            $(".location").empty();
        });
        
    });

</script>

<!-- add payments-->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content payment" style="margin-top: 150px;">


        </div>

    </div>
</div>

<div class="modal fade" id="myModal1" role="dialog">
    <div class="modal-dialog" style="max-width: 700px;">
        <div class="modal-content payment11" style="height:600px;margin-top: 150px;">


        </div>

    </div>
</div>
<!-- add status-->
<div class="modal fade" id="statusModal" role="dialog">
    <div class="modal-dialog" style="max-width: 400px;margin-top: 100px;">

        <!-- Modal content-->
        <div class="modal-content deliverystatus">


        </div>

    </div>
</div>

<div class="modal fade" id="myModalLocation" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content" style="width: 700px;margin-top:140px;">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
                <div class="modal-body">
                    
                    <div class="col-md-12">
                            <div class="form-group" >
                                <div id="us3" style="width: 100%; height: 400px;"></div>
                            </div>
                            
                            <script type="text/javascript" src='https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyCfaLjR2MOJOoSz6Wiel3aejSYBxqJBs7o'></script>
                        </div>
                    
                </div>
                <div class="modal-footer">
                    
                </div>
        </div>

    </div>
</div>


