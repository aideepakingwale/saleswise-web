<!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css"> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php 
if($chatData){
    foreach ($chatData as $month_sale) {
     if(is_array($month_sale))
     {
         $months[] = date('M-Y', strtotime($month_sale['month']));
    $msales[] = number_format($month_sale['sales'], 2, '.', '');
    $mtax1[] = number_format($month_sale['tax1'], 2, '.', '');   

     } 
     else{
    $months[] = date('M-Y', strtotime($month_sale->month));
    $msales[] = number_format($month_sale->sales, 2, '.', '');
    $mtax1[] = number_format($month_sale->tax1, 2, '.', '');    
}
    }
}

if($chatDataDaily){
   //  echo " ".json_encode($chatDataDaily);die();
    foreach ($chatDataDaily as $daily_sale) {
   
     $dates[] = $daily_sale->saledate;//date('d-m-Y', strtotime($daily_sale->saledate));
    $dsales[] = number_format($daily_sale->sales, 2, '.', '');

     
    }
}



    ?>
    <style type="text/css" media="screen">
        .tooltip-inner {
            max-width: 500px;
        }

        #resize_wrapper {
                position: absolute;
                top: 5em;
                left: 1em;
                right: 1em;
                bottom: 1em;
            }

            .widget .widget-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 5
px
;
    line-height: 20px;
    text-transform: none;
}
        
    </style>
<?php ?>
 <ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Dashboard</li>
                </ul>
<main class="app-content">
    <div class="app-title">
        
    </div>
            <!-- WIDGETS -->
                    <div class="row" style="margin-left:1px">
                        <div class="col-md-3">

                            <div class="widget widget-warning">
                                <div class="widget-title">Total YTD Sale</div>
                                
                                <div class="widget-int">₹&nbsp;<span data-toggle="counter" data-to="<?=$salescnt['ytdsales']?>"><?=format_number_WR((((float)$salescnt['ytdsales'])/100000),5,2).' Lacs'?></span></div>
                               
                            </div>

                        </div>
                        <div class="col-md-3">

                            <div class="widget widget-warning">
                                <div class="widget-title">Total MTD Sale</div>
                                
                                <div class="widget-int">₹&nbsp;<span data-toggle="counter" data-to="<?=$salescnt['mtdsales']?>"><?=format_number_WR((((float)$salescnt['mtdsales'])/100000),5,2).' Lacs'?></span></div>
                               
                            </div>

                        </div>
                       
                        <div class="col-md-3">

                            <div class="widget widget-primary widget-item-icon">
                                <div class="widget-item-left">
                                    <span class="fa fa-user"></span>
                                </div>
                                <div class="widget-data">
                                     <div class="widget-title">Total salesmans</div>
                                    <div class="widget-int num-count"><?= !empty($salesman->total_salesman)?$salesman->total_salesman:'0' ?></div>
                                   
                                  </div>
                                                          
                            </div>

                        </div>

                         <div class="col-md-3">

                            <div class="widget widget-primary widget-item-icon">
                                <div class="widget-item-left">
                                    <span class="fa fa-map-marker"></span>
                                </div>
                                <div class="widget-data">
                                     <div class="widget-title">Total beats</div>
                                    <div class="widget-int num-count"><?= !empty($bitscnt['total_bits'])?$bitscnt['total_bits']:'0' ?></div>
                                   
                                  </div>
                                                          
                            </div>

                        </div>
                        

                    </div>   

    <div class="row">
        <div class="col-md-12 scroll">
            

             <div class="panel panel-default col-md-4">
                                <div class="panel-heading" style="background-color:palegreen">
                                    <div class="panel-title-box">
                                       <h4 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i> Daily/ Monthly Sale</h4>
                                       
                                    </div>                                     
                                                                      
                                    
                                </div>
                                <div class="panel-body"> 
                                    <form role="form" class="form-horizontal">
                                <div class="form-group">
                                            <label class="col-md-4">Select Type</label>
                                            <div class="col-md-8">                                        
                                                <select id="chart_type" class="form-control select">
                                                    <option value="0">Monthly</option>
                                                    <option value="1">Daily</option>
                                                    </select>
                                            </div>
                                        </div>    
                                        </form>                               
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="ov-chart" style="width:100%; height:415px;"></div>
                                <div id="ov-chart-daily" style="width:100%; height:415px;"></div>
                                <p class="text-center"><?= lang("chart_lable_toggle"); ?></p>
                            </div>
                        </div>                           
                                </div>
                            </div>

                          



                             <div class="panel panel-default col-md-4" >
                                <div class="panel-heading" style="background-color: mistyrose;">
                                    <div class="panel-title-box">
                                       <h4 class="blue"><i class="fa fa-bar-chart-o"></i>&nbsp;Target vs achievement</h4>
                                       
                                    </div>                                     
                                                                      
                                    
                                </div>
                                <div class="panel-body panel-body-table" style="height:500px">
                                    
                                    <div  class="table-responsive panel-body">
                                        <table   class="table datatable table-condensed table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th width="30%">Salesperson</th>
                                                    <th width="20%">Target</th>
                                                    <th width="30%">Achived</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if($salesmantarget) { 
                                                    foreach ($salesmantarget as $s) { ?>
                                                       
                                                   

                                                <tr>
                                                    <td><strong><?=$s['fname'].' '.$s['lname'] ?></strong></td>
                                                  
                                                    <td>
                                                        
                                                         <?=format_number_WR((((float)$s['set_target_amount'])/100000),5,2).' Lacs'?>
                                                    </td>
                                                     <td>                                                       
                                                         <?=format_number_WR((((float)$s['achieved_target_amount'])/100000),5,2).' Lacs'?>
                                                    </td>
                                                    
                                                </tr>

                                                <?php  }
                                            }
                                                    ?>
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>


<div class="panel panel-default col-md-4" >
                                <div class="panel-heading" style="background-color: gold;">
                                    <div class="panel-title-box">
                                       <h4 class="blue"><i class="fa fa-map-marker"></i>&nbsp;Beat wise sales</h4>
                                       
                                    </div>                                     
                                                                      
                                    
                                </div>
                                <div class="panel-body panel-body-table" style="height:500px">
                                    
                                    <div  class="table-responsive panel-body">
                                        <table   class="table datatable table-condensed table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th width="50%">Area</th>
                                                    <th width="20%">Sales</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if($allbitsale) { 

                                                    foreach ($allbitsale as $k => $v) { ?>
                                                       
                                                   

                                                <tr>  
                                                    <td><strong><?= $k ?></strong></td>
                                                    <td><?=format_number_WR((((float)$v)/100000),5,2).' Lacs'?></td>
                                                     
                                                     
                                                </tr>

                                                <?php  }
                                            }
                                                    ?>
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

  
                           
            <div class="row" style="margin-bottom: 15px;">
                 <div class="col-sm-6">
                 <div class="panel panel-default">
                                <div class="panel-heading" style="background-color: aliceblue;">
                                    <div class="panel-title-box">
                                       <h4 class="blue"><i
                            class="fa-fw fa fa-line-chart"></i>&nbsp;<?= '25 Best sellers sku', ' (' . date('M-Y', time()) . ')'; ?></h4>
                                       
                                    </div>                                     
                                                                      
                                    
                                </div>
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="bschart" style="width:100%; height:450px;"></div>
                                
                            </div>
                        </div>                           
                                </div>
                            </div>
                        </div>


                 <div class="col-sm-6">
                 <div class="panel panel-default">
                                <div class="panel-heading" style="background-color:seashell">
                                    <h4 class="blue"><i
                            class="fa-fw fa fa-line-chart"></i>&nbsp;<?= '25 Best sellers sku' . ' (' . date('M-Y', strtotime('-1 month')) . ')'; ?>
                            </h4>
                                       
                                    </div>                                     
                                                                      
                                    
                               
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="lmbschart" style="width:100%; height:450px;"></div>
                                
                            </div>
                        </div>                           
                                </div>
                            </div>
                             </div>
                       

                 
               
               
            </div>

            <div class="panel panel-default tabs">
                 <div class="panel-heading">
                                    <h4 class="blue"><i class="fa-fw fa fa-tasks"></i> Latest Five</h4>
                                </div>
                                <ul class="nav nav-tabs nav-justified">
                                    <li style="background-color:brown" class="active"><a style="background-color: palegreen;" href="#tab8" data-toggle="tab" aria-expanded="true">Sales</a></li>
                                    <li style="background-color:brown" class=""><a style="background-color: mistyrose;" href="#tab9" data-toggle="tab" aria-expanded="false">Customers</a></li>
                                    <li style="background-color:brown" class=""><a style="background-color: gold;" href="#tab10" data-toggle="tab" aria-expanded="false">Sales Persons</a></li>
                                    <li style="background-color:brown" class=""><a style="background-color: aliceblue;" href="#tab11" data-toggle="tab" aria-expanded="false">Top Products</a></li>
                                </ul>
                                <div class="panel-body tab-content">
                                    <div class="tab-pane active" id="tab8">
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
                                                            <td>' . date('d-m-Y H:m',strtotime($order->date)). '</td>
                                                            <td>' . $order->invoice_number . '</td>
                                                            <td>' . $order->customer . '</td>
                                                            <td>' . $order->sale_status . '</td>
                                                            <td class="text-right">' .bcdiv($order->grand_total,1,2) . '</td>
                                                            <td>' . $order->payment_status . '</td>
                                                            <td class="text-right">' .bcdiv($order->paid,1,2) . '</td>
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
                                    </div>
                                    <div class="tab-pane" id="tab9">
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
                                                        <td>' . $customer->business_name . '</td>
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
                                    </div>
                                    <div class="tab-pane" id="tab10">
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
                                    </div> 

                                     <div class="tab-pane" id="tab11">
                                        <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="table-responsive">
                                                            <table id="sales-tbl" cellpadding="0" cellspacing="0" border="0"
                                                            class="table table-bordered table-hover table-striped"
                                                            style="margin-bottom: 0;">
                                                            <thead>
                                                            <tr>
                                                            <th style="width:30px !important;">#</th>
                                                            <th>Item code</th>
                                                            <th>Name</th>
                                                            <th>Barcode</th>
                                                            <th>MRP</th>
                                                            <th>Quantity</th>
                                                            <th>Total</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php if (!empty($products)) {
                                                            $r = 1;
                                                            foreach ($products as $order) {
                                                            echo '<tr id="' . $order->id . '" ><td>' . $r . '</td>
                                                            <td class="text-right">' . $order->item_code. '</td>
                                                            <td>' . $order->name . '</td>
                                                            <td class="text-right">' . $order->code . '</td>
                                                            <td class="text-right">' . $order->mrp . '</td>
                                                            <td class="text-right">' .number_format((float)$order->quantity, 0, '.', '') . '</td>
                                                            <td class="text-right">' .number_format((float) $order->total_amount, 2, '.', '')  . '</td>
                                                           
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
                                    </div>                        
                                </div>
                            </div>

           
        </div>
    </div>
</main>
<script src="<?php echo base_url();?>assets/js/highcharts.js"></script>
<script type="text/javascript">
     var udsChart=null;
     var udsChart1=null;
        $(function () {
            Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function (color) {
                return {
                    radialGradient: {cx: 0.5, cy: 0.3, r: 0.7},
                    stops: [[0, color], [1, Highcharts.Color(color).brighten(-0.3).get('rgb')]]
                };
            });
            /*$('#ov-chart').*/

            udsChart= new Highcharts.Chart({
                chart: {
                renderTo: 'ov-chart',
                reflow: true
            },
                credits: {enabled: false},
                title: {text: ''},
                xAxis: {categories: <?= json_encode($months); ?>,type: 'category'},
                yAxis: {min: 0, title: ""},
                tooltip: {
                    shared: true,
                    followPointer: true,
                    formatter: function () {
                        if (this.key) {
                            return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' + (this.y) + '</strong> (' + this.percentage + '%)';
                        } else {
                            var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h4 style="margin-top:0;">' + this.x + '</h4><table class="table table-striped"  style="margin-bottom:0;">';
                            $.each(this.points, function () {
                                s += '<tr><td style="color:{series.color};padding:0">' + this.series.name + ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                               (this.y) + ' &#8377;</b></td></tr>';
                            });
                            s += '</table></div>';
                            return s;
                        }
                    },
                    useHTML: true, borderWidth: 0, shadow: false, valueDecimals: 2,
                    style: {fontSize: '14px', padding: '0', color: '#000000'}
                },
                series: [/*{
                    type: 'line',
                    name: 'Day Wise Sales',
                    data: [<?php
                    echo implode(', ', $dsales);
                    ?>]
                },*/
                    {
                        type: 'line',
                        name: 'Sales',
                        color:'#74db51',
                        data: [<?php
                    echo implode(', ', $msales);
                    ?>]
                    }]
            });


                     udsChart1= new Highcharts.Chart({
                chart: {
                renderTo: 'ov-chart-daily',
                reflow: true
            },
                credits: {enabled: false},
                title: {text: ''},
                xAxis: {categories: <?= json_encode($dates); ?>,type: 'category'},
                yAxis: {min: 0, title: ""},
                tooltip: {
                    shared: true,
                    followPointer: true,
                    formatter: function () {
                        if (this.key) {
                            return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' + (this.y) + '</strong> (' + this.percentage + '%)';
                        } else {
                            var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h4 style="margin-top:0;">' + this.x + '</h4><table class="table table-striped"  style="margin-bottom:0;">';
                            $.each(this.points, function () {
                                s += '<tr><td style="color:{series.color};padding:0">' + this.series.name + ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                               (this.y) + ' &#8377;</b></td></tr>';
                            });
                            s += '</table></div>';
                            return s;
                        }
                    },
                    useHTML: true, borderWidth: 0, shadow: false, valueDecimals: 2,
                    style: {fontSize: '14px', padding: '0', color: '#000000'}
                },
                series: [/*{
                    type: 'line',
                    name: 'Day Wise Sales',
                    data: [<?php
                    echo implode(', ', $dsales);
                    ?>]
                },*/
                    {
                        type: 'line',
                        name: 'Sales',
                        color:'#74db51',
                        data: [<?php
                    echo implode(', ', $dsales);
                    ?>]
                    }]
            });
           // udsChart.reflow();
        });
    </script>

    <script type="text/javascript">
        $(function () {
            <?php if ($lmbs) { ?>
            $('#lmbschart').highcharts({
                chart: {type: 'column'},
                title: {text: ''},
                credits: {enabled: false},
                xAxis: {type: 'category', labels: {rotation: -75, style: {fontSize: '8px',fontWeight: 'bold'}}},//13px
                yAxis: {min: 0, title: {text: ''}},
                legend: {enabled: false},
                series: [{
                    name: 'Sold',
                    data: [<?php
                    foreach ($lmbs as $r) {
                        if($r->quantity > 0) {
                            echo "['".$r->product_name."<br>(".$r->item_code.")', ".$r->quantity."],";
                        }
                    }
                    ?>],
                    dataLabels: {
                        enabled: true,
                        rotation: -90,
                        color: '#000',
                        align: 'right',
                        y: -25,
                        style: {fontSize: '12px'}
                    }
                }]
            });
            <?php }if ($bs) { ?>
            $('#bschart').highcharts({
                chart: {type: 'column'},
                title: {text: ''},
                credits: {enabled: false},
                xAxis: {type: 'category', labels: {rotation: -75, style: {fontSize: '8px',fontWeight: 'bold'}}},
                yAxis: {min: 0, title: {text: ''}},
                legend: {enabled: false},
                series: [{

                       
                    name: 'Sold',
                    data: [<?php
                foreach ($bs as $r) {
                    if($r->quantity > 0) {
                        echo "['".$r->product_name."<br>(".$r->item_code.")', ".$r->quantity."],";
                    }
                }
                ?>],
                    dataLabels: {
                        enabled: true,
                        rotation: -90,
                        color: '#000',
                        align: 'right',
                        y: -25,
                        style: {fontSize: '12px'}
                    }
                }]
            });
            <?php } ?>
        });

$(document).ready(function (argument) {
    // body...
    $('#ov-chart-daily').hide();
   $("#chart_type").change(function (argument) {
        // body...
        console.log($(this).val());
        if($(this).val()==0)
        {
            $('#ov-chart-daily').hide();
            $('#ov-chart').show();
/*var cats1=[];
            var datas1=[];
            <?php 
                foreach ($months as $m ) {?>
                    cats1.push('<?=$m?>');
                <?php }
            ?>

             <?php 
                foreach ($msales as $m ) {?>
                    datas1.push('<?=$m?>');
                <?php }
            ?>

             udsChart.xAxis[0].setCategories(cats1); //setting category
             udsChart.series[0].setData(datas1 , true); //setting data
             // udsChart.update();*/
        }
        else
        {

            $('#ov-chart-daily').show();
            $('#ov-chart').hide();
           /* var cats=[];
            var datas=[];
            <?php 
                foreach ($dates as $m ) {?>
                    cats.push('<?=$m?>');
                <?php }
            ?>

             <?php 
                foreach ($dsales as $m ) {?>
                    datas.push('<?=$m?>');
                <?php }
            ?>

           udsChart.xAxis[0].setCategories(cats); //setting category
             udsChart.series[0].setData(datas , true); //setting data*/
           // udsChart.update();
        }

    });
})
       
    </script>
    