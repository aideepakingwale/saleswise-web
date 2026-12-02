<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('payment_ref')) {
    $v .= "&payment_ref=" . $this->input->post('payment_ref');
}
if ($this->input->post('paid_by')) {
    $v .= "&paid_by=" . $this->input->post('paid_by');
}
if ($this->input->post('biller')) {
    $v .= "&biller=" . $this->input->post('biller');
}
if ($this->input->post('customer')) {
    $v .= "&customer=" . $this->input->post('customer');
}
if ($this->input->post('user')) {
    $v .= "&user=" . $this->input->post('user');
}
if ($this->input->post('cheque')) {
    $v .= "&cheque=" . $this->input->post('cheque');
}
if ($this->input->post('tid')) {
    $v .= "&tid=" . $this->input->post('tid');
}
if ($this->input->post('card')) {
    $v .= "&card=" . $this->input->post('card');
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

    Number.prototype.toFixedDown = function(digits) {
        var re = new RegExp("(\\d+\\.\\d{" + digits + "})(\\d)"),
        m = this.toString().match(re);
        return m ? parseFloat(m[1]) : this.valueOf();
    };

        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[2, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('reports/getPaymentsReport/?v=1'.$v) ?>',
        'fnServerData': function (sSource, aoData, fnCallback) {
            aoData.push({
                "name": "<?= $this->security->get_csrf_token_name() ?>",
                "value": "<?= $this->security->get_csrf_hash() ?>"
            });
            $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            }, 
            "aoColumns": [
            {"mRender":is_date}, null, null, {"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}}, null,{"bVisible": false}
            ],'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.id = aData[5];
                nRow.className = "payment_link";
                if (aData[4] == 'sent') {
                    nRow.className = "payment_link2 warning";
                } else if (aData[4] == 'returned') {
                    nRow.className = "payment_link danger";
                }
                return nRow;
            },
            'createdRow': function(nRow, aData, iDisplayIndex) {
            $(nRow).attr('data-toggle', 'modal' );
            $(nRow).attr('data-target', '#myModalpaymentnote' );
        },
             'columnDefs': [{
                    "targets": 3,
                    "className": "text-right",
                },
                ],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                    var gtotal = 0, paid = 0, balance = 0;
                for (var i = 0; i < aaData.length; i++) {
                    gtotal += parseFloat(aaData[aiDisplay[i]][3]);
                }
                var nCells = nRow.getElementsByTagName('th');
                nCells[3].innerHTML = gtotal.toFixedDown(2);                
            }


        });
    });
    $('body').on('click', '.payment_link td', function() {
        $.ajax({type:"get",url:"<?php echo base_url();?>reports/payment_note/"+$(this).parent('.payment_link').attr('id'),cache:false,success:function(result){
                $(".paymentReportNote").html(result);
            }});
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
<?= form_open('reports/payments', 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Payments Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i></a></li>
                </ul> 

<main class="app-content">
    
    <div id="form panel-body">
        
            <div class="row panel-body">
                <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label">Payment Reference</label>
                                <?php echo form_input('payment_ref', (isset($_POST['payment_ref']) ? $_POST['payment_ref'] : ""), 'class="form-control tip" id="payment_ref"'); ?>

                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group">
                            <label class="control-label">Paid by</label>
                                <select name="paid_by" id="paid_by" class="form-control paid_by">
                                    <option value="">Select </option>
                                     <option value="Cash">Cash</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Other">Other</option>
                                    
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="rcustomer">Customer</label>
                                <?php
                                $cu[''] = '';
                                if(!empty($customers)){
                                foreach ($customers as $customer) {
                                    $cu[$customer->id] = $customer->business_name;
                                }}
                                echo form_dropdown('customer', $cu, (isset($_POST['customer']) ? $_POST['customer'] : ""), 'class="form-control" id="rcustomer" ');
                                ?>
                                
                            </div>
                        </div>
                       </div>
                        <div class="row panel-body"> 
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="rbiller">Salesperson</label>
                                <?php
                                $bl[''] = '';
                                if(!empty($billers)){
                                foreach ($billers as $biller) {
                                    $bl[$biller->id] = $biller->fname.' '.$biller->lname;
                                }}
                                echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ""), 'class="form-control" id="rbiller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label">Card Number (last 4 digit)</label>
                                <?php echo form_input('card', (isset($_POST['card']) ? $_POST['card'] : ""), 'class="form-control" id="card"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label">Cheque Number</label>
                                <?php echo form_input('cheque', (isset($_POST['cheque']) ? $_POST['cheque'] : ""), 'class="form-control" id="cheque"'); ?>
                            </div>
                        </div>
                        
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="user">Created by</label>
                                <?php
                                $us[""] = lang('select').' '.lang('user');
                                if(!empty($users)){
                                foreach ($users as $user) {
                                    $us[$user->id] = $user->fname . " " . $user->lname;
                                }}
                                echo form_dropdown('user', $us, (isset($_POST['user']) ? $_POST['user'] : ""), 'class="form-control" id="user" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("user") . '"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="start_date">Start Date</label>
                                <?php echo form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ""), 'class="form-control date" id="start_date"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="start_date">End Date</label>
                                <?php echo form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ""), 'class="form-control date" id="end_date"'); ?>
                            </div>
                        </div>                      
               
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary">Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>reports/payments"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary">RESET</button></a>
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
            <div class=" scroll4">
                <div class="table-responsive" >
                   <table class="display compact table table-bordered table-striped datatable" id="dynamic-table" style="width:100%">
   
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Payment Reference</th>
                                <th>Paid by</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>ID</th>
                                             
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Date</th>
                                <th>Payment Reference</th>
                                <th>Paid by</th>
                                <th>Amount</th>
                                <th>Type</th> 
                                <th>ID</th>                              
                                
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
            window.location.href = "<?=base_url('reports/getPaymentsReport/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>

<div class="modal fade" id="myModalpaymentnote" role="dialog">
    <div class="modal-dialog" style="max-width: 750px;margin-top: 250px;">
        <div class="modal-content paymentReportNote">


        </div>

    </div>
</div>