 <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$v = "";
if ($this->input->post('customer')) {
    $v .= "&customer=" . $this->input->post('customer');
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
    function is_date(d) 
    {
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
        "aaSorting": [[1, "desc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('delivery_person/gatSalesData/?v=1'.$v) ?>',
        'fnServerData': function (sSource, aoData, fnCallback) {
            aoData.push({
                "name": "<?= $this->security->get_csrf_token_name() ?>",
                "value": "<?= $this->security->get_csrf_hash() ?>"
            });
            $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            }, 
            "aoColumns": [{
                "bSortable": false,
                "mRender": checkbox
            },
            {"mRender":is_date}, null, null, {"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}}
            ],'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                
            },
            'createdRow': function(nRow, aData, iDisplayIndex) {
            },
             'columnDefs': [{
                    "targets": 4,
                    "className": "text-right",
                }
                ],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {                                   
            }
        });
    });

    function checkbox(x) {
        return '<div class="text-center"><input type="checkbox" id="select" name="val[]" class="animated-checkbox checkBoxClass" value="' + x + '"></div>';
    }
    
</script> 
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active"> Add Invoices To delivery Person</li>
</ul>
<main class="app-content">
   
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

            <div class="panel panel-default">
            <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>delivery_person/addInvoicesTO" data-toggle="validator"  name="test" >
             <div class="panel-body">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="rcustomer">Customer</label>
                            <?php
                            $cu[''] = '';
                            if(!empty($customers)){
                            foreach ($customers as $customer) {
                                $cu[$customer->id] = $customer->business_name;
                            }}
                            echo form_dropdown('customer', $cu, (isset($_POST['customer']) ? $_POST['customer'] : ""), 'class="form-control" id="rcustomer"');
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
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;">Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>delivery_person/addInvoicesTO"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary" style="margin-top: 25px;">RESET</button></a>
                    </div>
                </div>
            </div>
            </div>
        </form>
    </div>
     <div class="panel panel-default">
        <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>delivery_person/add_invoices_actions" data-toggle="validator" id="action-form" name="testdata" >
        <div class="panel-body">
        <div class="row">
            <div class="col-md-3">                      
                <div class="form-group all">
                    <label class="control-label" for="delivery_person">Delivery Person<span class="asterisk">*</span></label>
                        <?php
                        $dp[""] = lang('select').' '.lang('user');
                        if(!empty($deliveryPerson)){
                        foreach ($deliveryPerson as $user) {
                            $dp[$user->id] = $user->fname . " " . $user->lname;
                        }}
                        echo form_dropdown('delivery_person', $dp, (isset($_POST['delivery_person']) ? $_POST['delivery_person'] : ""), 'class="form-control" id="delivery_person" required');
                        ?>
                </div>   
            </div>
            <div class="col-sm-2">
            <div class="form-group">
                <button type="submit" name="add" class="btn btn-default btn btn-primary" id="getdata" data-action="getdata" style="margin-top: 25px;">Add</button>
            </div>
        </div>
        </div>
      
        <div class="scroll3">
                 <div class="table-responsive">
                    <table class="table datatable table-bordered table-hover table-striped" id="dynamic-table">
                    <thead>
                        <tr>
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input type="checkbox" id="selectall" class="animated-checkbox"></th>
                                <th>Date</th>
                                <th>Invoice Number</th>
                                <th>Customer</th>
                                <th>Grand Total</th>                                             
                            </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input type="checkbox" id="selectall" class="animated-checkbox"></th>
                                <th>Date</th>
                                <th>Invoice Number</th>
                                <th>Customer</th>
                                <th>Grand Total</th>                          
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
    </div>
    </form>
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

<script language="javascript">
    $(document).ready(function () {
        $("#action-form").validate();
        $('#getdata').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

    });

    $(document).ready(function () {
        $("#selectall").click(function () {
            $(".checkBoxClass").prop('checked', $(this).prop('checked'));
        });
    });


</script>


