<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php 
    if(isset($monthly_sales) && $monthly_sales!='') {
        foreach ($monthly_sales as $month_sale) {
            $months[] = date('M-Y', strtotime($month_sale->month));
            $sales[] = number_format($month_sale->sales, 2, '.', '');
            $tax1[] = number_format($month_sale->tax1, 2, '.', '');
        }
    }
    ?>
    <style type="text/css" media="screen">
        .tooltip-inner {
            max-width: 500px;
        }
    </style>
    <script src="<?php echo base_url();?>assets/js/highcharts.js"></script>
    <script type="text/javascript">
        $(function () {
            Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function (color) {
                return {
                    radialGradient: {cx: 0.5, cy: 0.3, r: 0.7},
                    stops: [[0, color], [1, Highcharts.Color(color).brighten(-0.3).get('rgb')]]
                };
            });
            $('#chart').highcharts({
                chart: {},
                credits: {enabled: false},
                title: {text: ''},
                xAxis: {categories: <?= json_encode($months); ?>},
                yAxis: {min: 0, title: ""},
                tooltip: {
                    shared: true,
                    followPointer: true,
                    formatter: function () {
                        if (this.key) {
                            return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' +(this.y) + '</strong> (' + formatNumber(this.percentage) + '%)';
                        } else {
                            var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h6 style="margin-top:0;">' + this.x + '</h6><table class="table table-striped"  style="margin-bottom:0;">';
                            $.each(this.points, function () {
                                s += '<tr><td style="color:{series.color};padding:0">' + this.series.name + ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                (this.y) + ' &#8377;</b></td></tr>';
                            });
                            s += '</table></div>';
                            return s;
                        }
                    },
                    useHTML: true,
                    borderWidth: 0,
                    shadow: false,
                    valueDecimals: 2,
                    style: {
                        fontSize: '14px',
                        padding: '0',
                        color: '#000000'
                    }
                },
                series: [{
                    type: 'column',
                    name: 'Sold Product Tax',
                    data: [<?php
                    echo implode(', ', $tax1);
                    ?>]
                },
                    {
                        type: 'column',
                        name: 'Sales',
                        color:'#74db51',
                        data: [<?php
                    echo implode(', ', $sales);
                    ?>]
                    }]
            });
        });
    </script>
<?php ?>
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Overview Chart</li>
                </ul>
<main class="app-content">
    

    <div class="row" >
        <div class="col-md-12">
            

                    <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="panel-title-box">
                                      <h5 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i>Overview Chart</h5>
                                       
                                    </div>                                     
                                                                      
                                    
                                </div>
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="chart" style="width:100%; height:450px;"></div>
                                <p class="text-center"><?= lang("chart_lable_toggle"); ?></p>
                            </div>
                        </div>                           
                                </div>
                            </div>
        </div>
    </div>
</main>

