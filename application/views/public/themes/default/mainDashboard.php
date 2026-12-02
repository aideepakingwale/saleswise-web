<!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css"> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/select2new.min.js"></script>
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php 
if($company && $salesman)
{
    $company=$company->total_companies;
    $salesman=$salesman->total_salesman;
}
    ?>
    <style type="text/css" media="screen">
        .tooltip-inner {
            max-width: 500px;
        }
    </style>
<?php ?>
<!--<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i>Dashboard</h1>
        </div>
    </div>-->
 <ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Dashboard</li>
                </ul>
                <div class="page-content-wrap">
                      <!-- WIDGETS -->
                    <div class="row" >
                        <div class="col-md-3">

                            <div class="widget widget-warning">
                                <div class="widget-title">Total YTD Sale</div>
                                
                                <div class="widget-int">₹<span data-toggle="counter" data-to="<?=$salescnt['ytdsales']?>"><?=format_number_WR((((float)$salescnt['ytdsales'])/100000),5,2).' Lacs'?></span></div>
                               
                            </div>

                        </div>
                        <div class="col-md-3">

                            <div class="widget widget-warning">
                                <div class="widget-title">Total MTD Sale</div>
                                
                                <div class="widget-int">₹<span data-toggle="counter" data-to="<?=$salescnt['mtdsales']?>"><?=format_number_WR((((float)$salescnt['mtdsales'])/100000),5,2).' Lacs'?></span></div>
                               
                            </div>

                        </div>
                        <div class="col-md-3">

                            <div class="widget widget-primary widget-item-icon">
                                <div class="widget-item-left">
                                    <span class="fa fa-user"></span>
                                </div>
                                <div class="widget-data">
                                    <div class="widget-int num-count"><?= $company ?></div>
                                    <div class="widget-title">Registred companies</div>
                                    <div class="widget-subtitle">On our website and app</div>
                                </div>
                                                          
                            </div>

                        </div>


                        <div class="col-md-3">

                            <div class="widget widget-primary widget-item-icon">
                                <div class="widget-item-left">
                                    <span class="fa fa-user"></span>
                                </div>
                                <div class="widget-data">
                                    <div class="widget-int num-count"><?= $salesman ?></div>
                                    <div class="widget-title">Registred salesmans</div>
                                    <div class="widget-subtitle">On our website and app</div>
                                </div>
                                                          
                            </div>

                        </div>
                        

                    </div>         
    <div class="row">
        <div class="col-md-6 scroll">

              <!-- START SALES BLOCK -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="panel-title-box">
                                       <h4 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i></h4>
                                       
                                    </div>                                     
                                                                      
                                    
                                </div>
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="ov-chart" style="width:100%; height:450px;"></div>
                                <p class="text-center"><?= lang("chart_lable_toggle"); ?></p>
                            </div>
                        </div>                           
                                </div>
                            </div>
                        </div>
                            <!-- END SALES BLOCK -->

                             <div class="col-md-6 " style="margin-bottom: 15px;">
                <div class="col-md-12">

                     <!-- START SALES BLOCK -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="panel-title-box">
                                       <h4 class="blue"><i class="fa-fw fa fa-tasks"></i></h4>
                                       
                                    </div>                                     
                                                                      
                                    
                                </div>
                                <div class="panel-body">                                    
                                         <div class="row">
                                    <div class="col-md-12">
                                         <div class="col-md-8">
                                            <div class="form-group all" id="test">
                                            <?php
                                            $cf[''] = "";
                                            if(!empty($companies)) {
                                                foreach ($companies as $companies) {
                                                $cf[$companies->id] = $companies->company_name;
                                                }
                                            }
                                            echo form_dropdown('company', $cf, (isset($_POST['company']) ? $_POST['company'] : ''), 'class="form-control select" id="company" placeholder="select company" style="width:100%"')
                                            ?>
                                            </div>
                                        </div> 
                                       
                                        
                                    </div>
                                </div>  

                                 <div class="col-md-12 row">
                                            <div id = "container" style = " height: 450px; margin: 0 auto"></div>
                                        </div>            
                                </div>
                            </div>
                            <!-- END SALES BLOCK -->

                </div>
            </div>

            

          
          
            
            
            </div>
        </div>
    </div>
    </div>
<!-- </main> -->
<script src="<?php echo base_url();?>assets/js/highcharts.js"></script>
<script type="text/javascript">
        $(function () {
            Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function (color) {
                return {
                    radialGradient: {cx: 0.5, cy: 0.3, r: 0.7},
                    stops: [[0, color], [1, Highcharts.Color(color).brighten(-0.3).get('rgb')]]
                };
            });
            $('#ov-chart').highcharts({
                chart: {},
                credits: {enabled: false},
                title: {text: ''},
                xAxis: {categories: ''},
                yAxis: {min: 0, title: ""},
                tooltip: {
                    shared: true,
                    followPointer: true,
                    formatter: function () {
                        if (this.key) {
                            return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' + (this.y) + '</strong> (' + this.percentage + '%)';
                        } else {
                            var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h4 style="margin-top:0;"></h4><table class="table table-striped"  style="margin-bottom:0;">';
                            $.each(this.points, function () {
                                s += '<tr><td style="color:{series.color};padding:0">' + this.series.name + ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                               (this.y) + '</b></td></tr>';
                            });
                            s += '</table></div>';
                            return s;
                        }
                    },
                    useHTML: true, borderWidth: 0, shadow: false, valueDecimals: 2,
                    style: {fontSize: '14px', padding: '0', color: '#000000'}
                },
                series: [{
                    type: 'column',
                    name: 'Companies',
                    data: [<?php
                    echo $company;
                    ?>],
                    pointWidth: 70,pointPlacement: 0.1,
                },
                    {
                        type: 'column',
                        name: 'Salesperson',
                        color:'#74db51',
                        data: [<?php
                    echo $salesman;
                    ?>],
                    pointWidth: 70,pointPlacement: -0.1,
                    }]
            });
        });
    </script>

    <script type="text/javascript">
        $('#company').on('change', function () {
        var company_id = $(this).val();
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url();?>dashboard/getCompanyPiChartData',
                data: 'company_id=' + company_id,
                dataType: "text",
                success: function (data1) {
                    var JSONObject = JSON.parse(data1);
                    var Products=parseInt(JSONObject['products']['total_products']);
                    var Customers=parseInt(JSONObject['customers']['total_customers']);
                    var Users=parseInt(JSONObject['users']['total_users']);
                    var Invoices=parseInt(JSONObject['invoices']['total_invoices']);
                    var chart = {
               plotBackgroundColor: null,
               plotBorderWidth: null,
               plotShadow: false
            };
            var tooltip = {
               pointFormat: '{point.name}: <b>{point.percentage:.1f}%</b><br/>{point.name}: <b>{point.y:.0f}'
            };
            var plotOptions = {
               pie: {
                  allowPointSelect: true,
                  cursor: 'pointer',
                  
                  dataLabels: {
                     enabled: true,
                     format: '<b>{point.name}</b>: {point.y:.0f}',
                     style: {
                        color: (Highcharts.theme && Highcharts.theme.contrastTextColor)||
                        'black'
                     }
                  }
               }
            };
            var series = [{
               type: 'pie',
               name: '',
               data: [
                   ['Products', Products],
                  ['Customers', Customers],
                  ['Users',  Users  ],
                  ['Invoices',  Invoices  ],
                  
               ]
            }];
            //alert(data);
            var json = {};   
            json.chart = chart;    
            json.tooltip = tooltip;  
            json.series = series;
            json.plotOptions = plotOptions;
            $('#container').highcharts(json);
                    
                    }  
                    });
                
            });





    </script>
    <script type="text/javascript">
         $('.select').select2({placeholder: "<?='Select Company';?>"});
    </script>
    