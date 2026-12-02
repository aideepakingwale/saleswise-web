<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Main CSS-->
    <link rel="icon" href="<?php echo base_url();?>assets/images/icon.png">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/main.css">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Login - LwSaleswise Admin</title>
  </head>
  <body>
    <section class="material-half-bg">
      <div class="cover"></div>
    </section>

    <div class="row" style="width:100%">
    <div class="col-md-6 col-xs-6" style="background: url(<?php echo base_url();?>assets/images/frontimg.jpg);
 -webkit-background-size: cover;
 -moz-background-size: cover;
 -o-background-size: cover;
 background-size: cover;min-height: 100%;max-width: 50%; height: auto;background-position: left;">
     
    </div>
    <div class="login-content col-md-6 col-xs-6" >
      <div class="logo">
        <!-- <h1>Lw Saleswise</h1> -->
        <img src="<?php echo base_url();?>assets/images/logo.png" alt="logo">
      </div>
      <div class="login-box" style="min-height:433px">
          <?php if (isset($_SESSION['error'])) { ?>
              <div class="alert alert-danger alert-dismissable">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <?php echo $_SESSION['error']; ?>.
              </div>
              <?php  unset($_SESSION['error']);} ?>
          <?php if (isset($_SESSION['success'])) { ?>
              <div class="alert alert-success alert-dismissable">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <?php echo $_SESSION['success']; ?>.
              </div>
              <?php  unset($_SESSION['success']);} ?>    
              <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>                        
        <form  role="form" method="post" class="form-validate login-form" action="<?php echo base_url();?>login/login_process">
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-user"></i>Sign In</h3>
          <div class="form-group">
            <label class="control-label">Email ID</label>
            <input  type="email" class="form-control" id="email" name="email" placeholder="Email ID" required>
          </div>
          <div class="form-group">
            <label class="control-label">Password</label>
            <input class="form-control" type="password" name="password" id="password" placeholder="Password" required>
          </div>
          <div class="form-group">
            <div class="utility">
              <div class="animated-checkbox">
                <label>
                  <input type="checkbox"><span class="label-text">Stay Signed in</span>
                </label>
              </div>
              <p class="semibold-text mb-2"><a href="<?php echo base_url();?>login/forgot_password">Forgot Password ?</a></p>
            </div>
          </div>
          <div class="form-group btn-container">
            <button class="btn btn-primary btn-block btn-default"><i class="fa fa-sign-in fa-lg fa-fw"></i>Sign In</button>
          </div>
          <div class="" style="margin-top:5px">
            <div class="pull-left"> <p><a class="btn btn-xs" style="background: #428BCA;color: white;border-color: #428BCA;font-size: 0.8rem;" href="<?php echo base_url();?>company_register">New User Register Here </a></p>

            </div>
            <div class="pull-right"><p><a class="btn btn-xs" style="background: #428BCA;color: white;border-color: #428BCA;font-size: 0.8rem;" href="<?php echo base_url();?>request_demo_form">Request for demo </a></p> </div>
          </div>

            <div style="text-align:center;">
              <a href="" class="text-decoration-none">
                     <img src="<?php echo base_url();?>assets/images/gp.png">
                     </a>

            </div>
        </form>
      </div>

    </div>
  </div>
   
         <!-- features-->
         <div class="row" >
  <h1 style="text-align: center!important;color: #000000;width:100%;margin-top:40px;margin-bottom:50px">Why to use?</h1>
 </div>

   <div class="row" >
  <div class="col-md-6 col-6">

             <div class="panel panel-colorful" style="padding:10px">
                                <div class="panel-heading">
                                    <h3 class="panel-title" style="color:">Dashboard</h3>
                                </div>
                                <div class="panel-body">
                                    
<p>High margin products sale.</p>
<p>Schemes management</p>
<p>Geotag all your customers on google map</p>
<p>Check customer wise sales</p>
<p>Improve profitability</p>
<p>AI base order management system</p>
<p>sales analysis</p>
                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->

                            
                        </div>
 <div class="col-md-6 col-6">

                           
                            <!-- END PRIMARY PANEL -->

                            <!-- START COLORFUL PANEL -->
                            <div class="panel panel-colorful">
                                
                                <div class="panel-body">
                                    <img style="width:80%;height:80%" src="<?php echo base_url();?>assets/images/featurefour.jpg" alt="">
                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->


                        </div>
 </div> 
          <div class="row" >
  <div class="col-md-6 col-6">

             <div class="panel panel-colorful" style="padding:10px">
                                <div class="panel-heading">
                                    <h3 class="panel-title" style="color:">Manage</h3>
                                </div>
                                <div class="panel-body">
                                    <p>Salesman wise target</p>
<p>Sales by area</p>
<p>Target Vs. Achievement</p>
<p>Improve salesman beat coverage ( sales improvement by 25%)</p>
<p>More number of stores coverage</p>
                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->

                            
                        </div>
 <div class="col-md-6 col-6">

                           
                            <!-- END PRIMARY PANEL -->

                            <!-- START COLORFUL PANEL -->
                            <div class="panel panel-colorful">
                                
                                <div class="panel-body">
                                    <img style="width:80%;height:80%" src="<?php echo base_url();?>assets/images/featureone.png" alt="">
                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->


                        </div>
 </div> 

           <div class="row" >
  <div class="col-md-6 col-6">

             <div class="panel panel-colorful" style="padding:10px">
                                <div class="panel-heading">
                                    <h3 class="panel-title" style="color:">Offline Mode</h3>
                                </div>
                                <div class="panel-body">
                                    <p>Offline mode lets your salesteam to work seamlessly without an Internet connection.</p>

                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->

                            
                        </div>
 <div class="col-md-6 col-6">

                           
                            <!-- END PRIMARY PANEL -->

                            <!-- START COLORFUL PANEL -->
                            <div class="panel panel-colorful">
                                
                                <div class="panel-body">
                                    <img style="width:80%;height:80%" src="<?php echo base_url();?>assets/images/offlinemode.jpg" alt="">
                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->


                        </div>
 </div> 

<div class="row" >
  <div class="col-md-6 col-6">

             <div class="panel panel-colorful" style="padding:10px">
                                <div class="panel-heading">
                                    <h3 class="panel-title" style="color:">Expenses</h3>
                                </div>
                                <div class="panel-body">
                                    <p>Digitize your expense processing</p>
                                    <p>All Expense in one place</p>
                                    <p>Full expense management system</p>


                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->

                            
                        </div>
 <div class="col-md-6 col-6">

                           
                            <!-- END PRIMARY PANEL -->

                            <!-- START COLORFUL PANEL -->
                            <div class="panel panel-colorful">
                                
                                <div class="panel-body">
                                    <img style="width:80%;height:80%" src="<?php echo base_url();?>assets/images/featurethreee.jpg" alt="">
                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->


                        </div>
 </div> 


    <div class="row" >
  <div class="col-md-6 col-6">

             <div class="panel panel-colorful" style="padding:10px">
                                <div class="panel-heading">
                                    <h3 class="panel-title" style="color:">Marketing material</h3>
                                </div>
                                <div class="panel-body">
                                    <p>Manage all marketing material at one place</p>
<p>Capture retail store display</p>
                               </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->

                            
                        </div>
 <div class="col-md-6 col-6">

                           
                            <!-- END PRIMARY PANEL -->

                            <!-- START COLORFUL PANEL -->
                            <div class="panel panel-colorful">
                                
                                <div class="panel-body">
                                    <img style="width:80%;height:80%" src="<?php echo base_url();?>assets/images/featuretwo.jpg" alt="">
                                </div>
                                                        
                            </div>
                            <!-- END COLORFUL PANEL -->


                        </div>
 </div> 

      <!-- features-->
        <div class="text-left bottom">
            <div class="credits">

                <!--  <a href="https://bootstrapmade.com/">Free Bootstrap Templates</a> by <a href="https://bootstrapmade.com/">BootstrapMade</a>-->

                <footer class="main" style="text-align: center;margin: 1%">
                    <span style="">© <?php echo date('Y');?> Designed & Developed by <a target="_blank" href="http://www.logicowise.com/" class="btn-link" >LogicoWise Systems </a>  </span>
                </footer>
            </div>
        </div>
    <!-- Essential javascripts for application to work-->
    <script src="<?php echo base_url();?>assets/js/jquery-3.2.1.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/popper.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/main.js"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="<?php echo base_url();?>assets/js/plugins/pace.min.js"></script>
    <script type="text/javascript" src="<?=base_url()?>assets/js/jquery.validate.min.js"></script>

    <script type="text/javascript">
      // Login Page Flipbox control
      $('.login-content [data-toggle="flip"]').click(function() {
      	$('.login-box').toggleClass('flipped');
      	return false;
      });
      $().ready(function() {
          // validate the comment form when it is submitted
          $("form").validate();
      });

      var timeout = 3000; // in miliseconds (3*1000)
      $('.alert').delay(timeout).fadeOut(400);
    </script>
  </body>
</html>