<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('customer')) {
    $v.= "&customer=".$this->input->post('customer');
}
if ($this->input->post('start_date')) {
    $v.= "&start_date=".$this->input->post('start_date');
}
else 
$v.= "&start_date=".date('Y-m-d 00:00');
if ($this->input->post('end_date')) {
    $v.= "&end_date=".$this->input->post('end_date');
}
else
$v.= "&end_date=".date('Y-m-d H:i');
//echo $v;die;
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

        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[2, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('reports/getGSTReport/?v=1'.$v) ?>',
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
            "aoColumns": [null,null,null,null,null,{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},null,null,null,null,null,null,null,null], 'columnDefs': [{"targets": 3,"className": "text-right",},{"targets": 4,"className": "text-right",},{"targets": 5,"className": "text-right",},{"targets": 6,"className": "text-right",},{"targets": 7,
                "className": "text-right",},{"targets": 8,"className": "text-right",},{
                "targets": 9,"className": "text-right",},{"targets": 10,"className": "text-right",},{"targets": 11,"className": "text-right",},{"targets":12,"className": "text-right",},{ "targets": 13,"className": "text-right",},{"targets": 14,"className": "text-right",},{
                    "targets": 15,"className": "text-right",}],
                    "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                }


        });
    });
</script> 
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">GST Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i></a></li>
                </ul> 
<main class="app-content">
    
    <div id="form panel-body">
        <?= form_open('reports/gst', 'id="action-form"') ?>
            <div class="row panel-body">                   
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="start_date">Start Date</label>
                            <?= form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] :  date("d-m-Y ")), 'class="form-control" id="start_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="end_date">End Date</label>
                        <?= form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] :  date("d-m-Y")), 'class="form-control" id="end_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                 <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="customer">Customer</label>
                            <?php
                                $cu[''] = '';
                                if(!empty($customers)){
                                foreach ($customers as $customer) {
                                    $cu[$customer->id] = $customer->business_name;
                                }}
                                echo form_dropdown('customer', $cu, (isset($_POST['customer']) ? $_POST['customer'] : ""), 'class="form-control" id="customer" ');
                                ?>
                                
                    </div>
                </div>    
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;" >Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>reports/gst"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
                    </div>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
    <div class="row panel-body">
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
            <div class="scroll1">
                <div class="table-responsive" style="overflow-x: auto;">
                    <table class="display datatable compact table table-bordered table-hover table-striped" id="dynamic-table">
                        <thead>
                            <tr>
                            <th>Sale Date</th>
                            <th>Customer</th>
                            <th>Product Name</th>
                            <th>GST Rate</th>
                            <th>HSN Code</th>
                            <th>Unit Qty</th>
                            <th>Rate</th>
                            <th>Value</th>
                            <th>CGST Rate</th>
                            <th>SGST Rate</th>
                            <th>IGST Rate</th>
                            <th>CGST Amt</th>
                            <th>SGST Amt</th>
                            <th>IGST Amt</th>
                            <th>CESS Amt</th>
                            <th>CESS Rate</th>            
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>Sale Date</th>
                            <th>Customer</th>
                            <th>Product Name</th>
                            <th>GST Rate</th>
                            <th>HSN Code</th>
                            <th>Unit Qty</th>
                            <th>Rate</th>
                            <th>Value</th>
                            <th>CGST Rate</th>
                            <th>SGST Rate</th>
                            <th>IGST Rate</th>
                            <th>CGST Amt</th>
                            <th>SGST Amt</th>
                            <th>IGST Amt</th>
                            <th>CESS Amt</th>
                            <th>CESS Rate</th>                   
                                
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
    $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=base_url('reports/getGSTReport/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>


