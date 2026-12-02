<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('product')) {
    $v .= "&product=" . $this->input->post('product');
}
if ($this->input->post('customer')) {
    $v .= "&customer=" . $this->input->post('customer');
}
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('start_date')) {
    $v .= "&start_date=" . $this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v .= "&end_date=" . $this->input->post('end_date');
}
?>
 <script>
    $(document).ready(function () {
        function pqFormat(x) {
    if (x != null) {
        var d = '', pqc = x.split("___");
        for (index = 0; index < pqc.length; ++index) {
            var pq = pqc[index];
            var v = pq.split("__");
            d += v[0]+' ('+Math.round((v[1]))+')<br>';
        }
        return d;
    } else {
        return '';
    }
}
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
        "aaSorting": [[0, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('reports/getSalesReport/?v=1'.$v) ?>',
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
            {"mRender":is_date},
            {"className":"align-right"},null,null,{"mRender": pqFormat},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},null
            ], 'columnDefs': [
                {
                    "targets": 0, // your case first column
                    "className": "text-left",
                    "width": "10%"
                },
                {
                    "targets": 5,
                    "className": "text-right",
                },{
                    "targets": 6,
                    "className": "text-right",
                },{
                    "targets": 7,
                    "className": "text-right",
                }],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var gtotal = 0, paid = 0, balance = 0;
                if(aiDisplay.length>0)
                {
                    for (var i = 0; i < aiDisplay.length; i++) {
                    gtotal += parseFloat(aaData[aiDisplay[i]][5]);
                    paid += parseFloat(aaData[aiDisplay[i]][6]);
                    balance += parseFloat(aaData[aiDisplay[i]][7]);
                }

                }
                
                var nCells = nRow.getElementsByTagName('th');
                nCells[5].innerHTML = gtotal.toFixed(2);
                nCells[6].innerHTML = paid.toFixed(2);
                nCells[7].innerHTML = balance.toFixed(2);
            }


        });
    });
</script> 
<script type="text/javascript">
    $(document).ready(function () {
       
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
    });
</script>
  <?= form_open('reports/sales', 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Sales Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i></a></li>
                </ul> 
<main class="app-content">
    
    <div id="form panel-body">
      
            <div class="row panel-body">
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label">Product</label>
                            <?php
                            $pr[""] = 'Select'.' '.'Product';
                            if($products){
                            foreach ($products as $products) {
                                $pr[$products->id] =  $products->name ;
                            }}
                            echo form_dropdown('product', $pr, (isset($_POST['product']) ? $_POST['product'] : ""), 'class="form-control" id="product" ');
                            ?>
                    </div>
                </div>
            
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="customer"><?= lang("customer"); ?>Customer</label>
                        <?php
                        $cu[""] = 'Select'.' '.'Customer';
                        if(!empty($customers)){
                        foreach ($customers as $customers) {
                            $cu[$customers->id] =  $customers->business_name ;
                        }}
                        echo form_dropdown('customer', $cu, (isset($_POST['customer']) ? $_POST['customer'] : ""), 'class="form-control" id="biller" ');
                                ?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="biller">Salesperson</label>
                            <?php
                             $bl[""] = lang('select').' '.lang('biller');
                             if(!empty($salespersons)){
                            foreach ($salespersons as $salespersons) {
                                $bl[$salespersons->id] =  $salespersons->fname .' '. $salespersons->lname;
                            }}
                            echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ""), 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
                                ?>
                    </div>
                </div>  
                </div>
                 <div class="row panel-body">                     
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="start_date">Start Date</label>
                            <?= form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ''), 'class="form-control" id="start_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="end_date">End Date</label>
                        <?= form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ''), 'class="form-control" id="end_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;" >Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>reports/sales"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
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
            <div class=" scroll3">
                <div class="table-responsive" >
                   <table class="table datatable table-bordered table-hover table-striped" id="dynamic-table">

               
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Invoice No</th>
                                <th>Salesperson</th>
                                <th>Customer</th>
                                <th>Product(Qty)</th>
                                <th>Grand Total</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>              
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Date</th>
                                <th>Reference No</th>
                                <th>Salesperson</th>
                                <th>Customer</th>
                                <th>Product(Qty)</th>
                                <th>Grand Total</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th>Status</th>                               
                                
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
            window.location.href = "<?=base_url('reports/getSalesReport/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>

