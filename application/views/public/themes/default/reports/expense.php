<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('salesman')) {
    $v.= "&salesman=".$this->input->post('salesman');
}
if ($this->input->post('expenses')) {
    $v.= "&expenses=".$this->input->post('expenses');
}
if ($this->input->post('start_date')) {
    $v.= "&start_date=".$this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v.= "&end_date=".$this->input->post('end_date');
}
?>
 <script>
    function user_status(x) {
            if(x == 1)
            {
                return 'Allow';
            }
            else if(x == 0)
            {
                return 'Rejected';
            }else
            {
                return 'Pending';
            }
        }
    $(document).ready(function () {
        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[2, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('reports/getExpenseReport/?v=1'.$v) ?>',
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
            "aoColumns": [null,null,null,{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender": user_status}], 'columnDefs': [{"targets": 3,"className": "text-right",}],
                    "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                            var gtotal = 0;
                if(aiDisplay.length>0){
                    for (var i = 0; i < aiDisplay.length; i++) {
                    gtotal += parseFloat(aaData[aiDisplay[i]][3]);
                }
                }            
                
                var nCells = nRow.getElementsByTagName('th');
                    nCells[3].innerHTML = gtotal;
                }


        });
    });
</script> 
 <?= form_open('reports/expense', 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Expense Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i></a></li>
                </ul> 

<main class="app-content">
    
    <div id="form panel-body" >
       
            <div class="row panel-body">                   
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="start_date">Start Date</label>
                            <?= form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] :  ''), 'class="form-control" id="start_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="end_date">End Date</label>
                        <?= form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] :  ''), 'class="form-control" id="end_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div> 
                 <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="salesman">Salesperson</label>
                            <?php
                                $cu[''] = '';
                                if(!empty($salesmans)){
                                foreach ($salesmans as $salesmans) {
                                    $cu[$salesmans->id] = $salesmans->fname.' '.$salesmans->lname;
                                }}
                                echo form_dropdown('salesman', $cu, (isset($_POST['salesman']) ? $_POST['salesman'] : ""), 'class="form-control" id="salesman" ');
                                ?>
                                
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="expense">Expenses</label>
                            <?php
                                $ex[''] = '';
                                if(!empty($expenses)){
                                foreach ($expenses as $expenses_cat) {
                                    $ex[$expenses_cat->id] = $expenses_cat->name;
                                }}
                                echo form_dropdown('expenses', $ex, (isset($_POST['expenses']) ? $_POST['expenses'] : ""), 'class="form-control" id="expenses" ');
                                ?>
                                
                    </div>
                </div>      
                </div>      
                 <div class="row panel-body">         
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary">Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>reports/expense"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary">RESET</button></a>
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
            <div class="scroll3">
                <div class="table-responsive" >
                   <table class="display compact table table-bordered table-striped datatable" id="dynamic-table" style="width:100%">

               
                        <thead>
                            <tr>
                            <th>Date</th>
                            <th>Salesperson</th>
                            <th>Expense</th>
                            <th>Amount</th>
                            <th>Status</th>           
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                            <th>Date</th>
                            <th>Salesperson</th>
                            <th>Customer</th>
                            <th>Amount</th> 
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
            window.location.href = "<?=base_url('reports/getExpenseReport/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>


