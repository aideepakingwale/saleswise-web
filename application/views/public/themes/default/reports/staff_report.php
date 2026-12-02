<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
<style>
    .table th {
        text-align: center;
    }

    .ctable td {
        text-align: center;
    }

    .table a:hover {
        text-decoration: none;
    }

    .cl_wday {
        text-align: center;
        font-weight: bold;
    }

    .cl_equal {
        width: 14%;
    }

    td.day {
        width: 14%;
        padding: 0 !important;
        vertical-align: top !important;
    }

    .day_num {
        width: 100%;
        text-align: left;
        cursor: pointer;
        margin: 0;
        padding: 8px;
    }

    .day_num:hover {
        background: #F5F5F5;
    }

    .content {
        width: 100%;
        text-align: left;
        color: #428bca;
        padding: 8px;
    }

    .highlight {
        color: #0088CC;
        font-weight: bold;
    }
</style>
<main class="app-content scroll">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Staff Report </h1>
        </div>
       
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <div class="box">
                    <div class="box-header">
                        <h4 class="blue"><i class="fa-fw fa fa-tasks"></i> Staff Report</h4>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-md-12">
                                <ul id="dbTab" class="nav nav-tabs">
                                    <li class="nav active"><a data-toggle="tab" href="#daily-con">Daily Sales</a></li>
                                    <li class="nav"><a data-toggle="tab" href="#monthly-con">Monthly Sales</a></li>
                                    <li class="nav"><a data-toggle="tab" href="#sales-con">Staff Sales Report</a></li>
                                    <li class="nav"><a data-toggle="tab" href="#logins-con">Staff Logins Report</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div id="daily-con" class="tab-pane active in">
        <div class="box">
            <div class="box-header">
                <h4 class="blue"><i class="fa-fw fa fa-calendar nb"></i> Daily Sales</h4>

                <!-- <div class="box-icon">
                    <ul class="btn-tasks">
                        <li class="dropdown"><a href="#" id="image" class="tip image" title="<?= lang('save_image') ?>"><i class="icon fa fa-file-picture-o"></i></a></li>
                    </ul>
                </div> -->
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">

                        <p class="introtext"><?= lang("reports_calendar_text") ?></p>

                        <div>
                            <?= $calender; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div id="monthly-con" class="tab-pane fade in">
        <div class="box">
            <div class="box-header">
                <h4 class="blue"><i class="fa-fw fa fa-calendar nb"></i> Monthly Sales</h4>

                <!-- <div class="box-icon">
                    <ul class="btn-tasks">
                        <li class="dropdown"><a href="#" id="pdf1" class="tip" title="<?= lang('download_pdf') ?>"><i
                                    class="icon fa fa-file-pdf-o"></i></a></li>
                        <li class="dropdown"><a href="#" id="image1" class="tip image"
                                                title="<?= lang('save_image') ?>"><i
                                    class="icon fa fa-file-picture-o"></i></a></li>
                    </ul>
                </div> -->
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">
                        <p class="introtext"><?= lang("reports_calendar_text") ?></p>

                        <div class="table-responsive">
                            <table class="table table-bordered dfTable reports-table">
                                <tr class="year_roller">
                                    <th>
                                        <div class="text-center"><a href="<?php echo base_url();?>reports/staff_report/<?= $user_id; ?>/<?= $year - 1; ?>/#monthly-con">&lt;&lt;</a>
                                        </div>
                                    </th>
                                    <th colspan="10">
                                        <div class="text-center"> <?= $year; ?> </div>
                                    </td>
                                    <th>
                                        <div class="text-center"><a href="<?php echo base_url();?>reports/staff_report/<?= $user_id; ?>/<?= $year + 1; ?>/#monthly-con">&gt;&gt;</a>
                                        </div>
                                    </th>
                                    </th>
                                </tr>
                                <tr>
                                    <td>January</td>
                                    <td>February</td>
                                    <td>March</td>
                                    <td>April</td>
                                    <td>May</td>
                                    <td>June</td>
                                    <td>July</td>
                                    <td>August</td>
                                    <td>September</td>
                                    <td>October</td>
                                    <td>Ovember</td>
                                    <td>December</td>
                                
                                </tr>
                                <tr>

                                    <?php
                                    if (!empty($msales)) {

                                        foreach ($msales as $value) {
                                            $array[$value->date] = "<table class='table table-bordered table-hover table-striped table-condensed reports-table data' style='margin:0;'><tr><td>Product Tax  </td></tr><tr><td>" . $value->tax1 . "</td></tr><tr><td>Total</td></tr><tr><td>" . $value->total . "</td></tr></table>";
                                        }

                                        for ($i = 1; $i <= 12; $i++) {
                                            echo "<td>";
                                            if (isset($array[$i])) {
                                                echo $array[$i];
                                            } else {
                                                echo '<strong>&nbsp;</strong>';
                                            }
                                            echo "</td>";
                                        }
                                    } else {
                                        for ($i = 1; $i <= 12; $i++) {
                                            echo "<td><strong>0</strong></td>";
                                        }
                                    }
                                    ?>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div id="sales-con" class="tab-pane fade in">

        <?php
        $v = "&user=" . $user_id;
        if ($this->input->post('submit_sale_report')) {
            if ($this->input->post('biller')) {
                $v .= "&biller=" . $this->input->post('biller');
            }
            if ($this->input->post('csutomer')) {
                $v .= "&customer=" . $this->input->post('customer');
            }
            if ($this->input->post('start_date')) {
                $v .= "&start_date=" . $this->input->post('start_date');
            }
            if ($this->input->post('end_date')) {
                $v .= "&end_date=" . $this->input->post('end_date');
            }
        }
        ?>
        <script>
            $(document).ready(function () {
                oTable = $('#SlRData').dataTable({
                    "aaSorting": [[0, "desc"]],
                    "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
                    'bProcessing': true, 'bServerSide': true,
                    'sAjaxSource': '<?= base_url('reports/getSalesReport/?v=1' . $v) ?>',
                    'fnServerData': function (sSource, aoData, fnCallback) {
                        aoData.push({
                            "name": "<?= $this->security->get_csrf_token_name() ?>",
                            "value": "<?= $this->security->get_csrf_hash() ?>"
                        });
                        $.ajax({ 'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback });
                    },
                    'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                        nRow.id = aData[9];
                        nRow.className = (aData[5] > 0) ? "invoice_link2" : "invoice_link2 warning";
                        return nRow;
                    },
                    "aoColumns": [null, null, null, null,null, null, null, null, null],
                    "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                        var gtotal = 0, paid = 0, balance = 0;
                        for (var i = 0; i < aaData.length; i++) {
                            gtotal += parseFloat(aaData[aiDisplay[i]][5]);
                            paid += parseFloat(aaData[aiDisplay[i]][6]);
                            balance += parseFloat(aaData[aiDisplay[i]][7]);
                        }
                        var nCells = nRow.getElementsByTagName('th');
                        nCells[5].innerHTML = parseFloat(gtotal);
                        nCells[6].innerHTML = parseFloat(paid);
                        nCells[7].innerHTML =parseFloat(balance);
                    }
                })/*.fnSetFilteringDelay().dtFilter([
                    {column_number: 0, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
                    {column_number: 1, filter_default_label: "[<?=lang('reference_no');?>]", filter_type: "text", data: []},
                    {column_number: 2, filter_default_label: "[<?=lang('biller');?>]", filter_type: "text", data: []},
                    {column_number: 3, filter_default_label: "[<?=lang('customer');?>]", filter_type: "text", data: []},
                    {column_number: 8, filter_default_label: "[<?=lang('payment_status');?>]", filter_type: "text", data: []},
                ], "footer")*/;
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('#form').hide();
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

        <div class="box">
            <div class="box-header">
                <h4 class="blue"><i class="fa-fw fa fa-heart nb"></i> Staff Sales Report <?php
                    if ($this->input->post('start_date')) {
                        echo "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
                    }
                    ?></h4>

                 <div class="box-icon">
                    <ul class="btn-tasks">
                        <li class="dropdown"><a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>"><i
                                    class="icon fa fa-toggle-up"></i></a></li>
                        <li class="dropdown"><a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>"><i
                                    class="icon fa fa-toggle-down"></i></a></li>
                    </ul>
                </div>
                <!-- <div class="box-icon">
                    <ul class="btn-tasks">
                        <li class="dropdown"><a href="#" id="pdf2" class="tip" title="<?= lang('download_pdf') ?>"><i
                                    class="icon fa fa-file-pdf-o"></i></a></li>
                        <li class="dropdown"><a href="#" id="xls2" class="tip" title="<?= lang('download_xls') ?>"><i
                                    class="icon fa fa-file-excel-o"></i></a></li>
                        <li class="dropdown"><a href="#" id="image2" class="tip image"
                                                title="<?= lang('save_image') ?>"><i
                                    class="icon fa fa-file-picture-o"></i></a></li>
                    </ul>
                </div>  -->
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">

                        <p class="introtext"></p>

                        <div id="form">
                            <?= form_open("reports/staff_report/" . $user_id . '#sales-con','id="action-form"'); ?>
                            <div class="row">

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="control-label" for="customer"><?= lang("customer"); ?>Customer</label>
                        <?php
                        $cu[""] = 'Select'.' '.'Customer';
                        foreach ($customers as $customers) {
                            $cu[$customers->id] =  $customers->name ;
                        }
                        echo form_dropdown('customer', $cu, (isset($_POST['customer']) ? $_POST['customer'] : ""), 'class="form-control" id="biller" ');
                                ?>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="control-label" for="biller">Salesperson</label>
                            <?php
                             $bl[""] = lang('select').' '.lang('biller');
                            foreach ($salespersons as $salespersons) {
                                $bl[$salespersons->id] =  $salespersons->fname .' '. $salespersons->lname;
                            }
                            echo form_dropdown('biller', $bl, (isset($_POST['biller']) ? $_POST['biller'] : ""), 'class="form-control" id="biller" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("biller") . '"');
                                ?>
                                    </div>
                                </div>
        
                                <div class="col-sm-4">
                                    <div class="form-group">
                                         <label class="control-label" for="start_date">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= (isset($_POST['start_date']) ? $_POST['start_date'] :  '') ;?>">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="control-label" for="end_date">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?= (isset($_POST['end_date']) ? $_POST['end_date'] :  '') ;?>">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                 <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;" >Submit</button>
                            </div>
                            <?= form_close(); ?>

                        </div>
                        <div class="clearfix"></div>


                        <div class="table-responsive">
                            <table id="SlRData"
                                   class="table table-bordered table-hover table-striped table-condensed reports-table">
                                <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Refrence No</th>
                                    <th>Salesperson</th>
                                    <th>Customers</th>
                                    <th>PRoduct Qty</th>
                                    <th>Total</th>
                                    <th>Paid</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td colspan="9"
                                        class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                                </tr>

                                </tbody>
                                <tfoot class="dtFilter">
                                <tr class="active">
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th><?= lang("product_qty"); ?></th>
                                    <th><?= lang("grand_total"); ?></th>
                                    <th><?= lang("paid"); ?></th>
                                    <th><?= lang("balance"); ?></th>
                                    <th></th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
                                    <!-- <div id="sales" class="tab-pane active in">
                                        <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="table-responsive">
                                                            <table id="sales-tbl" cellpadding="0" cellspacing="0" border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                            <tr>
                                                            <th style="width:30px !important;">#</th>
                                                            <th>Date</th>
                                                            <th>Refrence No</th>
                                                            <th>Customer</th>
                                                            <th>Status</th>
                                                            <th>Total</th>
                                                            <th>Payment Status</th>
                                                            <th>Paid</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php if (!empty($sales)) {
                                                            $r = 1;
                                                            foreach ($sales as $order) {
                                                            echo '<tr id="' . $order->id . '" ><td>' . $r . '</td>
                                                            <td>' . $order->date. '</td>
                                                            <td>' . $order->reference_no . '</td>
                                                            <td>' . $order->customer . '</td>
                                                            <td>' . $order->sale_status . '</td>
                                                            <td class="text-right">' .$order->grand_total . '</td>
                                                            <td>' . $order->payment_status . '</td>
                                                            <td class="text-right">' .$order->paid . '</td>
                                                            </tr>';
                                                            $r++;
                                                            }
                                                            } else { ?>
                                                            <tr>
                                                            <td colspan="7"
                                                            class="dataTables_empty"> No data available</td>
                                                            </tr>
                                                            <?php } ?>
                                                            </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> -->

                                           <!--  <div id="customers" class="tab-pane fade in">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table id="customers-tbl" cellpadding="0" cellspacing="0" border="0"
                                                        class="table table-bordered table-hover table-striped"
                                                        style="margin-bottom: 0;">
                                                        <thead>
                                                        <tr>
                                                        <th style="width:30px !important;">#</th>
                                                        <th>Company</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Phone</th>
                                                        <th>Address</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php if (!empty($customers)) {
                                                        $r = 1;
                                                        foreach ($customers as $customer) {
                                                        echo '<tr id="' . $customer->id . '" class="customer_link pointer"><td>' . $r . '</td>
                                                        <td>' . $customer->company . '</td>
                                                        <td>' . $customer->name . '</td>
                                                        <td>' . $customer->email . '</td>
                                                        <td>' . $customer->phone . '</td>
                                                        <td>' . $customer->address . '</td>
                                                        </tr>';
                                                        $r++;
                                                        }
                                                        } else { ?>
                                                        <tr>
                                                        <td colspan="6"
                                                            class="dataTables_empty"><?= lang('no_data_available') ?></td>
                                                        </tr>
                                                        <?php } ?>
                                                        </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->

                                        <!-- <div id="suppliers" class="tab-pane fade">
                                        <div class="row">
                                            <div class="col-sm-12">
                                            <div class="table-responsive">
                                            <table id="suppliers-tbl" cellpadding="0" cellspacing="0" border="0"
                                                   class="table table-bordered table-hover table-striped"
                                                   style="margin-bottom: 0;">
                                                <thead>
                                                <tr>
                                                    <th style="width:30px !important;">#</th>
                                                    <th>Name</th>
                                                    <th>Surname</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Address</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php if (!empty($suppliers)) {
                                                    $r = 1;
                                                    foreach ($suppliers as $supplier) {
                                                        echo '<tr id="' . $supplier->id . '" class="supplier_link pointer"><td>' . $r . '</td>
                                                <td>' . $supplier->fname . '</td>
                                                <td>' . $supplier->lname . '</td>
                                                <td>' . $supplier->email . '</td>
                                                <td>' . $supplier->mobile . '</td>
                                                <td>' . $supplier->address . '</td>
                                                </tr>';
                                                        $r++;
                                                    }
                                                } else { ?>
                                                    <tr>
                                                        <td colspan="6"
                                                            class="dataTables_empty"><?= lang('no_data_available') ?></td>
                                                    </tr>
                                                <?php } ?>
                                                </tbody>
                                                </table>
                                                </div>
                                            </div>
                                        </div>
                                        </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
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

