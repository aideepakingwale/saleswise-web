<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<script src="<?php echo base_url();?>assets/js/highcharts.js"></script>
<script type="text/javascript">
    $(function () {
        Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function (color) {
            return {
                radialGradient: {cx: 0.5, cy: 0.3, r: 0.7},
                stops: [[0, color], [1, Highcharts.Color(color).brighten(-0.3).get('rgb')]]
            };
        });
        <?php if ($m2bs) { ?>
        $('#m2bschart').highcharts({
            chart: {type: 'column'},
            title: {text: ''},
            credits: {enabled: false},
            xAxis: {type: 'category', labels: {rotation: -60, style: {fontSize: '13px'}}},
            yAxis: {min: 0, title: {text: ''}},
            legend: {enabled: false},
            series: [{
                name: 'Sold',
                data: [<?php
                foreach ($m2bs as $r) {
                    if($r->quantity > 0) {
                        echo "['".$r->product_name."<br>(".$r->product_code.")', ".$r->quantity."],";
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
        <?php } if ($m1bs) { ?>
        $('#m1bschart').highcharts({
            chart: {type: 'column'},
            title: {text: ''},
            credits: {enabled: false},
            xAxis: {type: 'category', labels: {rotation: -60, style: {fontSize: '13px'}}},
            yAxis: {min: 0, title: {text: ''}},
            legend: {enabled: false},
            series: [{
                name: 'Sold',
                data: [<?php
            foreach ($m1bs as $r) {
                if($r->quantity > 0) {
                    echo "['".$r->product_name."<br>(".$r->product_code.")', ".$r->quantity."],";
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
        <?php } if ($m3bs) { ?>
        $('#m3bschart').highcharts({
            chart: {type: 'column'},
            title: {text: ''},
            credits: {enabled: false},
            xAxis: {type: 'category', labels: {rotation: -60, style: {fontSize: '13px'}}},
            yAxis: {min: 0, title: {text: ''}},
            legend: {enabled: false},
            series: [{
                name: 'Sold',
                data: [<?php
            foreach ($m3bs as $r) {
                if($r->quantity > 0) {
                    echo "['".$r->product_name."<br>(".$r->product_code.")', ".$r->quantity."],";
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
        <?php } if ($m4bs) { ?>
        $('#m4bschart').highcharts({
            chart: {type: 'column'},
            title: {text: ''},
            credits: {enabled: false},
            xAxis: {type: 'category', labels: {rotation: -60, style: {fontSize: '13px'}}},
            yAxis: {min: 0, title: {text: ''}},
            legend: {enabled: false},
            series: [{
                name: 'Sold',
                data: [<?php
            foreach ($m4bs as $r) {
                if($r->quantity > 0) {
                    echo "['".$r->product_name."<br>(".$r->product_code.")', ".$r->quantity."],";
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
</script>


<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Best Sellers</li>
                </ul>
<main class="app-content">
    

    <div class="row" >
        <div class="col-md-12">
            <div class="tile scroll">
                    <div class="row" >
                        <div class="col-sm-6">
            

             <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="blue"><?= $m1; ?></h4>
                                       
                                    </div>                                     
                                                                      
                                    
                               
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="m1bschart" style="width:100%; height:450px;"></div>
                                
                            </div>
                        </div>                           
                                </div>
                            </div>
        </div>
        <div class="col-sm-6">

            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="blue"><?= $m2; ?></h4>
                                       
                                    </div>                                     
                                                                      
                                    
                               
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="m2bschart" style="width:100%; height:450px;"></div>
                                
                            </div>
                        </div>                           
                                </div>
                            </div>

           
        </div>
        </div>
        <div class="row">
        <div class="col-sm-6">

             <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="blue"><?= $m3; ?></h4>
                                       
                                    </div>                                     
                                                                      
                                    
                               
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="m3bschart" style="width:100%; height:450px;"></div>
                                
                            </div>
                        </div>                           
                                </div>
                            </div>

                    </div>
        <div class="col-sm-6">
            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="blue"><?= $m4; ?></h4>
                                       
                                    </div>                                     
                                                                      
                                    
                               
                                <div class="panel-body">                                    
                                           <div class="row">
                            <div class="col-md-12">
                                <p class="introtext"></p>
                                <div id="m4bschart" style="width:100%; height:450px;"></div>
                                
                            </div>
                        </div>                           
                                </div>
                            </div>

            
        </div>
    </div>
        </div>
        

            </div>

        </div>
    </div>

</main>

