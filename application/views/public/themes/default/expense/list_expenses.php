<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
 <script>
    $(document).ready(function () {
        /*function attachment(x) {
            return x == '' ? '' : '<div class="text-center"><a href="" data-toggle="modal" data-target="#showImage" id="show_Image" data-id="'+x+'"><i class="fa fa-picture-o"></i></a></div>';
        }*/
        function addAction() {
            /*return '<div class="btn-group" role="group" aria-label="Button group with nested dropdown"><button class="btn btn-primary btn-default" type="button">Actions</button><div class="btn-group" role="group"><button class="btn btn-default btn-primary dropdown-toggle" id="btnGroupDrop1" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></button><div class="dropdown-menu dropdown-menu-right"><a class="dropdown-item" href="#" data-toggle="modal" data-target="#deactive" id="allow"><i class="fa fa-check"></i>Allow</a><a class="dropdown-item" href="#" data-toggle="modal" data-target="#active" id="reject"><i class="fa fa-times"></i>Reject</a></div></div></div>';     */

            return '<div class="btn-group"> <a href="#" data-toggle="dropdown" class="btn btn-primary dropdown-toggle" aria-expanded="true">Actions<span class="caret"></span></a><ul  class="dropdown-menu" role="menu"><li><a class="dropdown-item" href="#" data-toggle="modal" data-target="#deactive" id="allow"><i class="fa fa-check"></i>Allow</a></li> <li><a class="dropdown-item" href="#" data-toggle="modal" data-target="#active" id="reject"><i class="fa fa-times"></i>Reject</a></li></ul> </div>';       
        }
        function expense_status(y) {
            if(y == 1)
            {
                return '<div class="text-center"><span class="label label-success"></i> Allow</span></a></div>';
            }
            else if(y == 0)
            {
                return '<div class="text-center"><span class="label label-danger"></i> Rejected</span></a></div>';
            }
            else
            {
                return '<div class="text-center"><span class="label label-warning" style="background:#ffc107;border-color:#ffc107;"></i> Pending</span></a></div>';
            }
        }
        function expense_reason(x) {
            var reason;var tooltipData;
            if(x===null)  reason=' ';else if(x.length > 5){ reason=x.substring(0,20)+'...';tooltipData=x;}else {reason=x;tooltipData=x;}
            return '<div class="tooltip">'+reason+' <span class="tooltiptext">'+tooltipData+'</span> </div></div>';

        }
        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[6, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('expense/getAllExpenses') ?>',
        'fnServerData': function (sSource, aoData, fnCallback) {
            aoData.push({
                "name": "<?= $this->security->get_csrf_token_name() ?>",
                "value": "<?= $this->security->get_csrf_hash() ?>"
            });
            $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            }, 
            "aoColumns": [{"bVisible": false},null,null,null,{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},null,{"mRender": expense_status},{"mRender": expense_reason},{"mRender": addAction}
            
            ],'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                 nRow.id = aData[0];
                nRow.className = "list_expenses";
                return nRow;
                
            },
            'createdRow': function(nRow, aData, iDisplayIndex) {
           /* $(nRow).attr('data-toggle', 'modal' );
            $(nRow).attr('data-target', '#myModalShowMap' );*/
        },
             'columnDefs': [{ "aTargets": [ 1 ], "bSortable": true },{"targets": 3,
        'createdCell':  function (td, cellData, rowData, row, col) {
           $(td).attr('data-toggle', 'modal' );
            $(td).attr('data-target', '#myModalShowMap' );
        }},{"targets": 1,
        'createdCell':  function (td, cellData, rowData, row, col) {
           $(td).attr('data-toggle', 'modal' );
            $(td).attr('data-target', '#myModalShowMap' );
        }},{"targets": 2,
        'createdCell':  function (td, cellData, rowData, row, col) {
           $(td).attr('data-toggle', 'modal' );
            $(td).attr('data-target', '#myModalShowMap' );
        }},{"targets": 4,
        'createdCell':  function (td, cellData, rowData, row, col) {
           $(td).attr('data-toggle', 'modal' );
            $(td).attr('data-target', '#myModalShowMap' );
        }}
                ],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {

            }


        });
    });
    $('body').on('click', '.list_expenses td:not(:last-child)', function() {
        $(".show_map").empty();
        $.ajax({type:"get",url:"<?php echo base_url();?>expense/show_map/"+$(this).parent('.list_expenses').attr('id'),cache:false,success:function(result){
           
                $(".show_map").html(result);
            }});
    });

    $(document).on('click', '#show_Image', function() {
        var id=$(this).closest('tr').attr('id');
            $.ajax({type:"get",url:"<?php echo base_url();?>expense/getImage/"+id,cache:false,success:function(result){
                $(".show_image").html(result);
            }});
    });

    $(document).on('click', '#allow', function() {
        var id=$(this).closest('tr').attr('id');
            $.ajax({type:"get",url:"<?php echo base_url();?>expense/allow/"+id,cache:false,success:function(result){
                $(".expstatus").html(result);
            }});
    });

    $(document).on('click', '#reject', function() {
        var id=$(this).closest('tr').attr('id');
            $.ajax({type:"get",url:"<?php echo base_url();?>expense/reject/"+id,cache:false,success:function(result){
                $(".expstatus").html(result);
            }});
    });

   
</script> 
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">List Expenses</li>


                </ul>
<main class="app-content">
    <?= form_open('expense/list_expenses', 'id="action-form"') ?>
   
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
            <div class=" scroll">
              

                <div class="panel-body" style="margin-bottom:1px">                                                            
                                    <span class="label label-success label-form">Allowed Expenses :<?php if(!empty($totalAllowed)){ foreach($totalAllowed as $value) echo $value;}?> </span>
                                    <span class="label label-danger label-form">Rejected Expenses : <?php if(!empty($totalRejected)){ foreach($totalRejected as $value) echo $value;}?></span>                                                              
                                                        <span class="label label-warning label-form">Pending Expenses : <?php if(!empty($totalPending)){ foreach($totalPending as $value) echo $value;}?></span>
                                                    </div>
                <div class="table-responsive" >
                    <table class="table datatable table-bordered table-hover table-striped" id="dynamic-table">
                   
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Salesperson</th>
                            <th>Expense</th>
                            <th style="min-width: 30px;">Amount</th>
                            <th>Note</th>
                            <!--<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>-->
                            <th style="min-width: 40px;">Status</th>
                            <th style="min-width: 100px;">Reason</th>
                            <th style="min-width:30px;">Action</th>
                            
                        </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Salesperson</th>
                                <th>Expense</th>
                                <th>Amount</th>
                                <th>Note</th>
                                <!--<th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>-->
                                <th>Status</th>
                                <th>Reason</th>
                                <th>Action</th>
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
</main>
<div class="modal fade" id="myModalShowMap" role="dialog">
    <script src="<?php echo base_url();?>assets/js/jquery.js"></script>
        <script type="text/javascript" src='https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyCfaLjR2MOJOoSz6Wiel3aejSYBxqJBs7o'></script>
    <div class="modal-dialog" style="width:auto;margin: 4% 20% 5%" >
        <div class="modal-content show_map" style="width:100%;">


        </div>

    </div>
</div> 

<div class="modal fade" id="showImage" role="dialog">
    <div class="modal-dialog" style="width: 750px;">
        <div class="modal-content show_image">
        
        </div>
    </div>
</div>

<div class="modal fade" id="deactive" role="dialog">
    <div class="modal-dialog" style="width: 750px;">
        <div class="modal-content expstatus">
        
        </div>
    </div>
</div>

<div class="modal fade" id="active" role="dialog">
    <div class="modal-dialog" style="width: 750px;">
        <div class="modal-content expstatus">
        
        </div>
    </div>
</div>