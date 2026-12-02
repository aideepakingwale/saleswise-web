<!-- <main class="app-content">
    <?= form_open('customer/customer_actions', 'id="action-form"') ?>
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Messages</h1>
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
            <div class="tile scroll">
                <div class="tile-body">
                    <table class="table table-hover table-bordered" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th style="width: 4px;"><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                            <th>Send To</th>
                            <th>Subject</th>
                            <th>Send Date</th>
                            <th>Send By</th>
                            <th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
                            <th style="text-align: center; width:10px;">Actions <a class="btn btn-xs btn-primary " style="margin-left: 10px;font-size: 14px;" href='<?php echo base_url();?>messages/add'><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($messages){foreach ($messages as $key){?>
                            <tr>
                                <td><input type="hidden" value="<?= $key->id;?>"><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="<?= $key->id;?>"></td>
                                <td style="word-break: break-all;">
                                    <?= $key->msg_to;?></td>
                                <td><?= $key->msg_subject;?></td>
                                <td><?= date('d-m-Y H:i:s',strtotime($key->msg_sent_time));?></td>
                                <td><?= $key->sender;?></td>
                                <?php if($key->attachment){?>
                                <td><div class="text-center"><a href="<?php echo base_url();?>messages/download/<?php echo $key->attachment ?>" class="tip" title="download"><i class="fa fa-file"></i></a></div></td>
                                <?php }else{?>
                                <td></td>
                                <?php }?>
                                
                                
                                <td align="center">
                                    <a class="btn btn-xs btn-primary" style="font-size: 14px;"  id="modalLink" href="#"  data-id="<?= $key->id;?>" data-target="#modalView" data-toggle="modal" title="View"><i class="fa fa-eye"></i></a>
                                    &nbsp;<a class="btn btn-danger" style="padding:2px 8px;"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>messages/delete/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
                                </td>
                            </tr>
                            <?php } }?>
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
-->



 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
 <style type="text/css">
    .scroll{
        height: calc(100vh - 400px);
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
?>
 <script>
    $(document).ready(function () {
        function is_date(d) {
        if (d == '0000-00-00 00:00:00') {
            return '<div class="text-center"><span class="row_status ">---</span></div>';
        } else{
            var s= d.split(' ');
            var p=s[0].split('-');
            var q=s[1].split(':');
            return '<div class="text-left"><span class="row_status ">'+p[2]+'-'+p[1]+'-'+p[0]+' '+q[0]+':'+q[1]+':'+q[2]+'</span></div>';
        }
    }

    function checkbox(d) 
    {
        return '<input type="hidden" value="'+d+'"><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="'+d+'">';
    }

    function download(d) 
    {
        if(d)
        {
            return '<div class="text-center"><a href="<?php echo base_url();?>messages/download/'+d+'" class="tip" title="download"><i class="fa fa-file"></i></a></div>';
        }
        else
        {
            return '';
        }
    }

    

        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[3, "desc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('messages/getAllReceivedMessages/?v=1'.$v) ?>',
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
            {"mRender": checkbox},
            null,null,{"mRender": is_date},null,{"mRender": download},{"bVisible": false},null
            ], 'columnDefs': [
               {
                    "targets": 1,
                    "className": "text-left",
                },
                {
                    "targets": 2,
                    "className": "text-left",
                },{
                    "targets": 3,
                    "className": "text-left",
                },{
                    "targets": 4,
                    "className": "text-left",
                }],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                
            }


        });
    });
</script> 
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Received Messages</li>


                </ul>
<main class="app-content">
    

    <div id="form">
         <?= form_open('messages/receivemessages', 'id="action-form"') ?> 
         <!-- <?php echo $this->session->flashdata('success');?> -->
         <?php if($success) $_SESSION['success'] =$success;?>
                <?php if($error) $_SESSION['error'] =$error;?>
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
            <div class="row panel-body">
                <div class="col-sm-2">
                    <div class="form-group">
                        <label class="control-label" for="start_date">Start Date</label>
                            <?= form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ''), 'class="form-control" id="start_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label class="control-label" for="end_date">End Date</label>
                        <?= form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ''), 'class="form-control" id="end_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
               
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;">Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>messages/receivemessages"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
                    </div>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
    <div class="row panel-body">
        <div class="col-md-12">
            
            <div class="scroll1">
                <div class="table-responsive" >
                    <table class="display compact table table-bordered table-striped" id="dynamic-table">
                        <thead>
                            <tr>
                                <th style="width: 4px;"><input type="checkbox" id="selectall" class="animated-checkbox"></th>
                                <th>Sent By</th>
                                <th>Subject</th>
                                <th>Received Date</th>
                                <th>Status</th>
                                <th style="min-width:30px; width: 30px; text-align: center;"><i class="fa fa-chain"></i></th>
                                <th></th>
                                <th style="text-align: center; width:80px;">Actions <!-- <a class="btn btn-xs btn-primary " style="margin-left: 10px;font-size: 14px;" href='<?php echo base_url();?>messages/add'><i class="fa fa-plus-circle"></i></a> --></th>                                           
                            </tr>
                        </thead>                        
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
<script type="text/javascript">
 
    $(function () {
    $('select').select2({placeholder: "<?='Select Area ';?>"});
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


<!-- modal for view message-->
<div class="modal fade" id="modalView" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content view_msg" style="width:850px;margin-top: 100px;">

        </div>

    </div>
</div>
<script>
   
    $(document).ready(function() {
         $('select').select2({placeholder: "<?='Select company';?>"});
        $(document).on('click', '#modalLink', function() {

            var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>messages/getReceivedMessageById/"+id,cache:false,success:function(result){
                $(".view_msg").html(result);
            }});
        });
    });
</script>


 