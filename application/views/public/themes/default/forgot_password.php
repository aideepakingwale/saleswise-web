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
    <title>Forgot Password</title>
  </head>
  <body>
    <section class="material-half-bg">
      <div class="cover"></div>
    </section>
    <section class="login-content">
      <div class="logo">
        <!-- <h1>Lw Saleswise</h1> -->
        <img src="<?php echo base_url();?>assets/images/logo.png" alt="logo">
      </div>
      <div class="login-box" style="min-height: 300px;">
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
        <form  role="form" method="post" class="form-validate login-form" action="<?php echo base_url();?>login/forgot_password">
           <h3 class="login-head"><i class="fa fa-lg fa-fw fa-lock"></i>Forgot Password ?</h3>
          <div class="form-group">
            <label class="control-label">EMAIL <span class="asterisk">*</span></label>
            <input class="form-control" type="email" name="for_email" id="for_email" placeholder="Email" required />
          </div>
          <div class="form-group btn-container">
            <button class="btn btn-primary btn-block"><i class="fa fa-unlock fa-lg fa-fw"></i>RESET</button>
          </div>
          <div class="form-group mt-3">
            <p class="semibold-text mb-0"><a href="<?php echo base_url();?>login"><i class="fa fa-angle-left fa-fw"></i> Back to Login</a></p>
          </div>
        </form>
      </div>
        <div class="text-left bottom">
            <div class="credits">

                <!--  <a href="https://bootstrapmade.com/">Free Bootstrap Templates</a> by <a href="https://bootstrapmade.com/">BootstrapMade</a>-->

                <footer class="main" style="text-align: center;margin: 10%">
                    <span style="">© <?php echo date('Y');?> Designed & Developed by <a target="_blank" href="http://www.logicowise.com/" class="btn-link" >LogicoWise Systems </a>  </span>
                </footer>
            </div>
        </div>
    </section>
   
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