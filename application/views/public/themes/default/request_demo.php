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
    <style type="text/css">
        .text-black-50 {
    color: rgba(0,0,0,.5)!important;
    font-family: 'Open Sans',sans-serif;
    font-size: 17px;
}
.font-weight-light {
    font-weight: 300!important;
}
.pb-2, .py-2 {
    padding-bottom: 0.5
rem
!important;
}
.d-block {
    display: block!important;
}
.error{
color: red!important;
}
    </style>


<style>
    @media only screen and (max-width: 1024px) {    
        .abc .bcd{max-width:100%;height:auto;border:1px solid #ff0000;width:24%;display:inline-block;}
        .abc .bcd a img{width:100%;height:auto;}
    }

    @media only screen and (max-width: 640px) { 
        .abc .bcd{max-width:100%;height:auto;border:1px solid #ff0000;width:48%;display:inline-block;}
        .abc .bcd a img{width:100%;height:auto;}
    }
    </style>
    <title>Login - LwSaleswise Admin</title>
    
</head>
<body>
<section class="material-half-bg">
    <div class="cover"></div>
</section>
 <div class="row" style="width:100%">
<div class="col-md-6 col-6" style="background: url(<?php echo base_url();?>assets/images/frontimg.jpg);
 -webkit-background-size: cover;
 -moz-background-size: cover;
 -o-background-size: cover;
 background-size: cover;min-height: 100%;max-width: 100%; height: auto;background-position: 35%">
     
    </div>

    <div class="login-content col-md-6 col-6" >
      <div class="logo">
        <!-- <h1>Lw Saleswise</h1> -->
        <img src="<?php echo base_url();?>assets/images/logo.png" alt="logo">
      </div>
      <div class="login-box" style="width:100%!important;height:100%!important;padding:20px!important" >
          <?php if (isset($_SESSION['error'])) { ?>
              <div class="alert alert-danger alert-dismissable">
                  <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                  <?php echo $_SESSION['error']; ?>.
              </div>
              <?php  unset($_SESSION['error']);} ?>
          
                             
       <!--<form  role="form" method="post" class="form-validate login-form" action="<?php echo base_url();?>login/login_process">-->

            <form  method="post" class="" action="<?php echo base_url();?>login/request_demo" id="register_company">
          <h3 class="login-head"><i class="fa fa-lg fa-fw fa-check"></i>Request Demo</h3>
         
           <section>
                    <span class="d-block pb-2 font-weight-light text-black-50">
            We look forward to showing you how our platform can boost the productivity of your field force. Complete the form below to request a demo and one of our product specialists will get back to you within the next 24 hours.
        </span>
        </section>
        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                    
                    <div class="form-group col-md-12">
                        <label class="control-label">Company Name <span class="asterisk">*</span></label>
                        <div class="">
                            <input class="form-control" type="text" name="cname" id="cname" value="<?= (isset($_POST['cname']) ? $_POST['cname'] :  '') ;?>" placeholder="Company Name" >
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="control-label">Name <span class="asterisk">*</span></label>
                        <div class="">
                            <input class="form-control" type="text" name="name" id="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :  '') ;?>" placeholder=" Name" >
                        </div>
                    </div>
                                 
                    <div class="form-group col-md-12">
                        <label class="control-label">Email</label> 
                        <div class="">
                            <input class="form-control" type="email" name="email" id="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :  '') ;?>" placeholder="Email" >
                        </div>
                    </div>
                    <div class="form-group col-md-12">
                        <label class="control-label">Mobile <span class="asterisk">*</span></label>
                        <div class="">
                            <input class="form-control" type="number" name="mobile" id="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :  '') ;?>" placeholder="Mobile">
                        </div>
                    </div>
                   
                    <div class="form-group col-md-12">
                        <label class="control-label">City</label>
                        <div class="">
                            <input class="form-control" type="text" name="city" id="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :  '') ;?>" placeholder="City">
                        </div>
                    </div>  
          <div class="row">
                            <div class="col-md-8 col-md-offset-3">
                                <button class="btn btn-primary btn-default" type="submit" name="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Submit</button>&nbsp;&nbsp;&nbsp;<a class="btn btn-secondary btn-default" href="<?php echo base_url();?>/login"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                            </div>
                        </div>
         

           
        </form>
      </div>
        
    </div>

</div>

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
<script src="<?php echo base_url();?>assets/js/select2new.min.js"></script>
<script type="text/javascript" src='https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyCfaLjR2MOJOoSz6Wiel3aejSYBxqJBs7o'></script>
<script src="<?= base_url();?>assets/js/locationpicker.jquery.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<!-- The javascript plugin to display page loading on top-->
<script src="<?php echo base_url();?>assets/js/plugins/pace.min.js"></script>
<script type="text/javascript" src="<?=base_url()?>assets/js/jquery.validate.min.js"></script>
<script type="text/javascript">
    $('select').select2({placeholder: "<?='Select';?>"});
    // Login Page Flipbox control
    $('.login-content [data-toggle="flip"]').click(function() {
        $('.login-box').toggleClass('flipped');
        return false;
    });

    $().ready(function() {
        // validate the comment form when it is submitted
      //  $("form").validate();

         <?php if (isset($_SESSION['success'])) { ?>
               $('#success_modal').modal('show'); 
              <?php  unset($_SESSION['success']);} ?>   
     
    });
</script>
<script>
    $('#us3').locationpicker({
    location: {
        latitude: <?= isset($_POST['latitude']) ? $_POST['latitude'] : 18.616011 ?>,
        longitude:<?= isset($_POST['longitude']) ? $_POST['longitude'] : 73.764276 ?>,
    },
    zoom: 15,
    radius:0,
    inputBinding: {
        latitudeInput: $('#us3-lat'),
        longitudeInput: $('#us3-lon'),
        radiusInput: $('#us3-radius'),
        locationNameInput: $('#us3-address')
    },
    enableAutocomplete: true,
    onchanged: function (currentLocation,zoom,radius, isMarkerDropped) {
    $('#us3-lat').val(currentLocation.latitude);
    $('#us3-lon').val(currentLocation.longitude);
    }
    });
    var marker = new google.maps.Marker({
    draggable:true,
    title:"Drag me!"
    });
    google.maps.event.addListener(marker, 'dragend', function (event) {
    document.getElementById("us3-lat").value = marker.getPosition().lat();
    document.getElementById("us3-lon").value = marker.getPosition().lng();
    });
    </script>

<script>
    function validation() {
        if ($('#password').val() != $('#confirmPassword').val()) {
            return false;
        }
        return true;
    }
    /*$('#password, #confirmPassword').on('keyup', function () {
        if ($('#password').val() == $('#confirmPassword').val()) {
            $('#message').html('Matching').css('color', 'green');
        } else {
            $('#message').html('Not Matching').css('color', 'red');
            return false;
        }
    });*/

    $('#plan').on('change', function () {
        var plan = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>sales_person/getPlanData',
            data: 'plan=' + plan,
            dataType: "text",
            success: function (data) {
                var JSONObject = JSON.parse(data);
                document.getElementById("plandata").innerHTML ='Customers :'+JSONObject["no_of_customer"]+' '+'Users :'+JSONObject["no_of_users"]+' '+'Products :'+JSONObject["no_of_products"]+' '+'Bits :'+JSONObject["no_of_areas"];
            }
        });
    });

$(document).ready(function (argument) {
    // body...

   $( "#register_company" ).validate(


                      {


                        rules: {
                           cname: {
                            required: true
               
                          },
                          name: {
                            required: true
               
                          },
                         
                          email: {
                            required: false,
                            email: true

                          },
                          mobile: {
                            required: true,
                            digits:true,
                            maxlength:10,
                            minlength:10
                          }
                  

                        } ,
                        messages:{
                            cname: {
                           
                            required:'Please enter company name'
                          }
                          ,
                          name: {
                           
                            required:'Please enter name'
                          }
                          ,
                          email: {
                           
                            email:'Please enter proper email'
                          }
                          ,
                         
                         
                          mobile: {
                            
                            pattern:'Please enter mobile no in proper format'
                          }


                        },
                        errorPlacement: function (error, element) {

                          // removeServerValidation();
                         
                         
                           error.insertAfter(element); 
                         
                         
                        }

                      });
});
</script>
<script src="<?php echo base_url();?>assets/js/plugins/jqueryvalidation/jquery.validate.min.js"></script>
<script src="<?php echo base_url();?>assets/js/plugins/jqueryvalidation/additional-methods.min.js"></script>


<div class="modal" id="success_modal" tabindex="-1" role="dialog" aria-labelledby="defModalHead" aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="text-align:center;">
                         <i class="fa fa-check-circle" aria-hidden="true" style=" font-size: 90px; color: #0fa8e1;">
                                 <h1 class="modal-title" style="font-size: 50px;font-family: 'Open Sans', sans-serif;font-weight: 400;">Thank You</h1>
                           </i>
                        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
                       
                       
                    </div>
                    <div class="modal-body">
                        <p>We’ve received your request for a demo of SalesWise system. The team should be getting in touch with you shortly, typically within next 24 hours.</p>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
</body>
</html>