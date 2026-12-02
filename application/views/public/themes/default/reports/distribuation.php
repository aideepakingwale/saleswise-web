<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('salesman')) {
    $v.= "&salesman=".$this->input->post('salesman');
}

if ($this->input->post('product')) {
    $v.= "&product=".$this->input->post('product');
}
?>
 <script>
    $(document).ready(function () {
        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[2, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('reports/getDistribuationReport/?v=1'.$v) ?>',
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
            "aoColumns": [null,null,null,null,null], 'columnDefs': [{"targets": 2,"className": "text-right",},{"targets": 3,"className": "text-right",},{"targets": 4,"className": "text-right",}],
                    "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                }


        });
    });
</script>
 <?= form_open('reports/distribution', 'id="action-form"') ?> 
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Distribuation Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i></a></li>
                </ul> 
<main class="app-content">
    
    <div id="form panel-body">
       
            <div class="row panel-body">                    
                 <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="salesman">Salesperson</label>
                            <?php
                                $sp[''] = '';
                                if(!empty($salespersons)){
                                foreach ($salespersons as $salesmans) {
                                    $sp[$salesmans->id] = $salesmans->fname.' '.$salesmans->lname;
                                }}
                                echo form_dropdown('salesman', $sp, (isset($_POST['salesman']) ? $_POST['salesman'] : ""), 'class="form-control" id="salesman" ');
                                ?>
                                
                    </div>
                </div> 
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="customer">Sample Products</label>
                            <?php
                                $cu[''] = '';
                                if(!empty($products)){
                                foreach ($products as $sampleproducts) {
                                    $cu[$sampleproducts->id] = $sampleproducts->name;
                                }}
                                echo form_dropdown('product', $cu, (isset($_POST['product']) ? $_POST['product'] : ""), 'class="form-control" id="product" ');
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
                        <a href="<?php echo base_url();?>reports/distribution"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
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

                 <div class="table-responsive" >
                   <table class="display compact table table-bordered table-striped datatable" id="dynamic-table" style="width:100%">
                
                        <thead>
                            <tr>
                            <th>Salesperson</th>
                            <th>Product Name</th>
                            <th>Given Qty</th>
                            <th>Distributed Qty</th>   
                            <th>Remaining Qty</th>        
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>Salesperson</th>
                            <th>Product Name</th>
                            <th>Given Qty</th>
                            <th>Distributed Qty</th>   
                            <th>Remaining Qty</th>  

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
            window.location.href = "<?=base_url('reports/getDistribuationReport/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>


