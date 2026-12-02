<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('salesman')) {
    $v .= "&salesman=" . $this->input->post('salesman');
}
if ($this->input->post('start_month_year')) {
    $v .= "&start_month_year=" . $this->input->post('start_month_year');
}
if ($this->input->post('end_month_year')) {
    $v .= "&end_month_year=" . $this->input->post('end_month_year');
}
if ($this->input->post('city')) {
    $v .= "&city=" . $this->input->post('city');
}
?>
 <script>
    $(document).ready(function () {
        Number.prototype.toFixedDown = function(digits) {
        var re = new RegExp("(\\d+\\.\\d{" + digits + "})(\\d)"),
        m = this.toString().match(re);
        return m ? parseFloat(m[1]) : this.valueOf();
    };

        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[0, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('target/getSalesmanTarget/?v=1'.$v) ?>',
        'fnServerData': function (sSource, aoData, fnCallback) {
            aoData.push({
                "name": "<?= $this->security->get_csrf_token_name() ?>",
                "value": "<?= $this->security->get_csrf_hash() ?>"
            });
            $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            }, 

            "aoColumns": [null,null,
           null,{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},null,null
            ], 'columnDefs': [
                {
                    "targets": 5,
                    "className": "text-right",
                },
                {
                    "targets": 2,
                    "className": "text-right",
                },
                {
                    "targets": 4,
                    "className": "text-right",
                },{
                    "targets": 3,
                    "className": "text-right",
                },{
                    "targets": 6,
                    "className": "text-right",
                },
                {
                    "targets": 7,
                    "className": "text-right",
                },
                {
                    "targets": 8,
                    "className": "text-right",
                }],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                    var tarKg = 0, achTarKg = 0,remTarKg = 0,tarAmt = 0,achTarAmt =0,remTarAmt =0;
                for (var i = 0; i < aaData.length; i++) 
                {
                    tarKg += parseFloat(aaData[aiDisplay[i]][3]);
                    achTarKg += parseFloat(aaData[aiDisplay[i]][4]);
                    remTarKg += parseFloat(aaData[aiDisplay[i]][5]);
                    tarAmt += parseFloat(aaData[aiDisplay[i]][6]);
                    achTarAmt += parseFloat(aaData[aiDisplay[i]][7]);
                    remTarAmt += parseFloat(aaData[aiDisplay[i]][8]);
                }
                var nCells = nRow.getElementsByTagName('th');
                nCells[3].innerHTML = tarKg.toFixedDown(2);
                nCells[4].innerHTML = achTarKg.toFixedDown(2);
                nCells[5].innerHTML = remTarKg.toFixedDown(2);
                nCells[6].innerHTML = tarAmt.toFixedDown(2);
                nCells[7].innerHTML = achTarAmt.toFixedDown(2);
                nCells[8].innerHTML = remTarAmt.toFixedDown(2);

            }

        });
    });

</script> 
<script type="text/javascript">
    
      
</script>
 <?= form_open('target/viewtarget', 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="<?= base_url()?>">Home</a></li>                    
                    <li class="active">View Targets</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i>
                </a></li>
                </ul> 
<main class="app-content">
   
   
    <div id="form panel-body">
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
        <?= form_open('target/viewtarget', 'id="action-form"') ?>
            <div class="row panel-body">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="salesperson">Salesperson <span class="asterisk">*</span></label>
                        <?php
                        $bl[''] = '';
                        if(!empty($salesman)){
                        foreach ($salesman as $biller) {
                            $bl[$biller->id] = $biller->fname.' '.$biller->lname;
                        }}
                        echo form_dropdown('salesman', $bl, (isset($_POST['salesman']) ? $_POST['salesman'] : ""), 'class="form-control" id="salesman" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("salesman") . '" required="required"');
                                ?>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="city">City </label>
                        <?php
                        $ct[''] = '';
                        if(!empty($cities)){
                        foreach ($cities as $row) {
                            $ct[$row->id] = $row->city;
                        }}
                        echo form_dropdown('city', $ct, (isset($_POST['city']) ? $_POST['city'] : ""), 'class="form-control" id="city" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("city") . '" ');
                                ?>
                    </div>
                </div>
            
                <div class="col-sm-2">
                    <div class="form-group">
                        <label class="control-label" for="start_month_year">Start Month & Year <span class="asterisk">*</span></label>
                        <?= form_input('start_month_year', (isset($_POST['start_month_year']) ? $_POST['start_month_year'] : ''), 'class="form-control" id="start_month_year"  placeholder="mm-yyyy" required="required"'); ?>
                    </div>
                </div>
               <div class="col-sm-2">
                    <div class="form-group">
                        <label class="control-label" for="end_month_year">End Month & Year <span class="asterisk">*</span></label>
                        <?= form_input('end_month_year', (isset($_POST['end_month_year']) ? $_POST['end_month_year'] : ''), 'class="form-control" id="end_month_year"  placeholder="mm-yyyy" required="required"'); ?>
                    </div>
                </div>      
                
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;">Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>target/viewtarget"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
                    </div>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
    <div class="row panel-body">
        <div class="col-md-12">
            <div class="scroll1">
               

                        <div class="table-responsive" >
                   <table class="table datatable" id="dynamic-table">
                        <thead>
                            <tr>
                                <th>Salesman</th>
                                <th>City</th>
                                <th>Month Year</th>
                                <th>Target(Kg)</th>
                                <th>Achieved Target(Kg)</th>
                                <th>Remaining Target(Kg)</th>
                                <th>Target(Amt)</th>                                
                                <th>Achieved Target(Amt)</th>
                                <th>Remaining Target(Amt)</th>
                                <th>Action</th>
                                <!-- <th>Unit</th>
                                <th>Grand Total</th> -->
                                              
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Salesman</th>
                                <th>City</th>
                                <th>Month Year</th>
                                <th>Target(Kg)</th>
                                <th>Achieved Target(Kg)</th>
                                <th>Remaining Target(Kg)</th>
                                <th>Target(Amt)</th>                                
                                <th>Achieved Target(Amt)</th>
                                <th>Remaining Target(Amt)</th>
                                <th>Action</th>
                                <!-- <th>Unit</th>
                                <th>Grand Total</th> -->
                                                               
                                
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
    $("#start_month_year").datepicker( {
        format: "mm-yyyy",
        viewMode: "months", 
        minViewMode: "months",
        autoclose: true,
        });
    });
     $(function () {
    $("#end_month_year").datepicker( {
        format: "mm-yyyy",
        viewMode: "months", 
        minViewMode: "months",
        autoclose: true,
        });
    });
</script>

<script type="text/javascript">
    $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=base_url('target/getSalesmanTarget/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>


