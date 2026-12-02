<div class="modal fade in" id="myModalview" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade in" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true"></div>
<div class="modal fade in" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2" aria-hidden="true"></div>
<div id="modal-loading" style="display: none;">
    <div class="blackbg"></div>
    <div class="loader"></div>
</div>
<!-- <div id="ajaxCall"><i class="fa fa-spinner fa-pulse"></i></div> -->
<div class="text-left bottom">
    <div class="credits">

        <!--  <a href="https://bootstrapmade.com/">Free Bootstrap Templates</a> by <a href="https://bootstrapmade.com/">BootstrapMade</a>-->

        <footer class="main fixedfooter" style="text-align: center;">
            <!-- <span style="">© <?php echo date('Y');?> Designed & Developed by <a target="_blank" href="http://www.logicowise.com/" class="btn-link" >LogicoWise Systems </a>  </span> -->
             <span style="text-align:center;">&copy;<?= date('Y') ?> <a href="http://www.logicowise.com" target="_blank">LogicoWise Systems</a>  Contact: +91 7448080044 logicowise@gmail.com <br> Address: B-208 Laxmitara Market,Near Sonigara Park Dange Chowk, Pune-411033. </span>
        </footer>
    </div>
</div>
</div>
</div>
            <!--  <a href="https://bootstrapmade.com/">Free Bootstrap Templates</a> by <a href="https://bootstrapmade.com/">BootstrapMade</a>-->



<!-- javascripts -->

 <!-- Essential javascripts for application to work
<script src="<?php echo base_url();?>assets/js/jquery-3.2.1.min.js"></script>-->



<script type="text/javascript">
    $().ready(function() {
        // validate the comment form when it is submitted
        $("form").validate();
    });

   var timeout = 700; // in miliseconds (3*1000)
   $('.alert').delay(timeout).fadeOut(400);
    /*var data = {
        labels: ["January", "February", "March", "April", "May"],
        datasets: [
            {
                label: "My First dataset",
                fillColor: "rgba(220,220,220,0.2)",
                strokeColor: "rgba(220,220,220,1)",
                pointColor: "rgba(220,220,220,1)",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(220,220,220,1)",
                data: [65, 59, 80, 81, 56]
            },
            {
                label: "My Second dataset",
                fillColor: "rgba(151,187,205,0.2)",
                strokeColor: "rgba(151,187,205,1)",
                pointColor: "rgba(151,187,205,1)",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(151,187,205,1)",
                data: [28, 48, 40, 19, 86]
            }
        ]
    };
    var pdata = [
        {
            value: 300,
            color: "#46BFBD",
            highlight: "#5AD3D1",
            label: "Complete"
        },
        {
            value: 50,
            color:"#F7464A",
            highlight: "#FF5A5E",
            label: "In-Progress"
        }
    ]

    var ctxl = $("#lineChartDemo").get(0).getContext("2d");
    var lineChart = new Chart(ctxl).Line(data);

    var ctxp = $("#pieChartDemo").get(0).getContext("2d");
    var pieChart = new Chart(ctxp).Pie(pdata);*/
</script>
<!-- Google analytics script-->




<!-- START PLUGINS
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/jquery/jquery.min.js"></script> -->
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/jquery/jquery-ui.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/bootstrap/bootstrap.min.js"></script>     
        <script type="text/javascript" src="<?=base_url()?>assets/js/jquery.validate.min.js"></script>   
        <!-- END PLUGINS -->

        <!-- START THIS PAGE PLUGINS-->        
        <script type='text/javascript' src='<?php echo base_url();?>assets/newtheme/js/plugins/icheck/icheck.min.js'></script>        
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/mcustomscrollbar/jquery.mCustomScrollbar.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/scrolltotop/scrolltopcontrol.js"></script>
        
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/morris/raphael-min.js"></script>
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/morris/morris.min.js"></script>       
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/rickshaw/d3.v3.js"></script>
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/rickshaw/rickshaw.min.js"></script>
        <script type='text/javascript' src='<?php echo base_url();?>assets/newtheme/js/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js'></script>
        <script type='text/javascript' src='<?php echo base_url();?>assets/newtheme/js/plugins/jvectormap/jquery-jvectormap-world-mill-en.js'></script>                
        <script type='text/javascript' src='<?php echo base_url();?>assets/newtheme/js/plugins/bootstrap/bootstrap-datepicker.js'></script>                
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/owl/owl.carousel.min.js"></script>                 
        
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/moment.min.js"></script>
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/daterangepicker/daterangepicker.js"></script>
         <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/datatables/jquery.dataTables.min.js"></script>
        <!-- END THIS PAGE PLUGINS-->    

        <!-- START TEMPLATE -->
        <script type="text/javascript">
            var this_site_url="<?=base_url();?>";
        </script>
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/settings.js"></script>
        
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins.js"></script>
           
        <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/actions.js"></script>

 <script type="text/javascript" src="<?php echo base_url();?>assets/newtheme/js/plugins/select2/js/select2.full.min.js"></script>

<script type="text/javascript">
    $(document).ready(function (argument) {
        // body...
        $('.theme-settings').hide();
        /*var sel=document.querySelector("#mCSB_1_container > ul > ul > li.active");
        console.log(sel);
        
        $(".page-sidebar").mCustomScrollbar("scrollTo",sel);*/
    });
</script>
        <script src="<?php echo base_url();?>assets/js/plugins/jqueryvalidation/additional-methods.min.js"></script>
       
        <!-- END TEMPLATE -->
        <script type="text/javascript" src="<?php echo base_url();?>assets/js/plugins/bootstrap/bootstrap-timepicker.min.js"></script>


</body>

</html>
