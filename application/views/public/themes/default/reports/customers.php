<!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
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
<main class="app-content">
    <?= form_open('customer/customer_actions', 'id="action-form"') ?>
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Customers Report</h1>
        </div>
        <div class="box-icon">
        <ul class="btn-tasks">
            <li class="dropdown">
                <a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i>
                </a>
            </li>
        </ul>
    </div>
    </div>
    <div id="form">
         <?= form_open('reports/salesman', 'id="action-form"') ?> 
            <div class="row">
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
                        <a href="<?php echo base_url();?>reports/salesman"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
                    </div>
                </div>
            </div>
        <?php echo form_close(); ?>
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
            <div class="tile scroll1">
                <div class="tile-body">
                    <table class="table table-hover table-bordered" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th>Company</th>
                            <th>Contact Person</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Total Orders</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Balance</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($customers){$i=1;foreach ($customers as $key){?>
                            <tr>
                                <td><?= $key->business_name;?></td>
                                <td><?= $key->name;?></td>
                                <td><?= $key->phone;?></td>
                                <td><?= $key->email;?></td>
                                <td align="right"><?= $key->total;?></td>
                                <td align="right"><?= bcdiv($key->total_amount,1,2);?></td>
                                <td align="right"><?= bcdiv($key->paid,1,2);?></td>
                                <td align="right"><?= bcdiv($key->balance,1,2);?></td>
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
<script type="text/javascript">
    $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=base_url('reports/customerReportXls')?>";
            return false;
        });
</script>


 -->

 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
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
        'sAjaxSource': '<?= base_url('reports/getCustomerReport/?v=1'.$v) ?>',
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
            null,
            {"className":"align-right"},null,null,null,null,{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}}
            ], 'columnDefs': [
               {
                    "targets": 5,
                    "className": "text-right",
                },
                {
                    "targets": 6,
                    "className": "text-right",
                },{
                    "targets": 7,
                    "className": "text-right",
                },{
                    "targets": 8,
                    "className": "text-right",
                }],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                     var api = this.api();
                var totalOrders = 0, totalAmount=0,totalPaid=0,totalBalance=0 ;

                if(aiDisplay.length>0)
                 {   
                for (var i = 0; i < aiDisplay.length; i++) {
                    totalOrders += parseFloat(aaData[aiDisplay[i]][5]);//aiDisplay[i]
                    totalAmount += parseFloat(aaData[aiDisplay[i]][6]);
                    totalPaid += parseFloat(aaData[aiDisplay[i]][7]);
                    totalBalance += parseFloat(aaData[aiDisplay[i]][8]);
                }
            }
                var nCells = nRow.getElementsByTagName('th');
                nCells[5].innerHTML = totalOrders.toFixedDown(2);
                nCells[6].innerHTML = totalAmount.toFixedDown(2);
                nCells[7].innerHTML = totalPaid.toFixedDown(2);
                nCells[8].innerHTML = totalBalance.toFixedDown(2);
            }


        });
    });
</script>
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Customers Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i>
                </a></li>
                </ul> 

                
<main class="app-content">
    
    <div id="form" class="panel-body" >
         <?= form_open('reports/customers', 'id="action-form"') ?> 
            <div class="row">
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
                        <a href="<?php echo base_url();?>reports/customers"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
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
                   <table class="datatable table table-bordered table-hover table-striped" id="dynamic-table">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Bit/Area</th>
                                <th>Total Orders</th>
                                <th>Total Amount</th>
                                <th>Paid</th>
                                <th>Balance</th>                                            
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Bit/Area</th>
                                <th>Total Orders</th>
                                <th>Total Amount</th>
                                <th>Paid</th>
                                <th>Balance</th>                                                      
                                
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
<script type="text/javascript">
    $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=base_url('reports/getCustomerReport/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>





