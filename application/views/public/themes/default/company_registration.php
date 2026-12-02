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
    
<div class="col-md-6 col-6" style="background: url(<?php echo base_url();?>assets/images/frontimg.jpg);
 -webkit-background-size: cover;
 -moz-background-size: cover;
 -o-background-size: cover;
 background-size: cover;min-height: 100%;max-width: 100%; height: auto;background-position: 38%">
     
    </div>

<section class="login-content col-md-6 col-6">
    <div class="logo">
        <!-- <h1>Lw Saleswise</h1> -->
        <img src="<?php echo base_url();?>assets/images/logo.png" alt="logo">
    </div>
    <div class="" style="width:100%">
        <div class="tile">
            <h3 class="tile-title" style="text-align: center">Company Registration</h3>
            <div class="tile-body">
                <form class="form-horizontal" method="post" action="<?php echo base_url();?>login/add_company" id="register_company">
                    <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Company Name <span class="asterisk">*</span></label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" name="cname" id="cname" value="<?= (isset($_POST['cname']) ? $_POST['cname'] :  '') ;?>" placeholder="Company Name" >
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">GST Number</label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" name="gstnumber" id="gstnumber" value="<?= (isset($_POST['gstnumber']) ? $_POST['gstnumber'] :  '') ;?>" placeholder="GST Number"  >
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Fssai Number</label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" name="fssainumber" id="fssainumber" value="<?= (isset($_POST['fssainumber']) ? $_POST['fssainumber'] :  '') ;?>" placeholder="Fssai Number">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">First Name <span class="asterisk">*</span></label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" name="fname" id="fname" value="<?= (isset($_POST['fname']) ? $_POST['fname'] :  '') ;?>" placeholder="First Name" >
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Last Name <span class="asterisk">*</span></label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" name="lname" id="lname" value="<?= (isset($_POST['lname']) ? $_POST['lname'] :  '') ;?>" placeholder="Last Name" >
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Password <span class="asterisk">*</span></label>
                        <div class="col-md-8">
                            <input class="form-control" type="password" name="password" id="password" placeholder="Password">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Confirmed Password</label>
                        <div class="col-md-8">
                            <input class="form-control" type="password" name="cfmpassword" id="confirmPassword" placeholder="Confirmed Password" autocomplete="off" >
                            <span id="message"></span>
                        </div>

                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Email <span class="asterisk">*</span></label>
                        <div class="col-md-8">
                            <input class="form-control" type="email" name="email" id="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :  '') ;?>" placeholder="Email" >
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Mobile <span class="asterisk">*</span></label>
                        <div class="col-md-8">
                            <input class="form-control" type="number" name="mobile" id="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :  '') ;?>" placeholder="Mobile">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Address<span class="asterisk">*</span></label>
                        <div class="col-md-8">
                            <textarea class="form-control" rows="4" name="address" id="address"  placeholder="Address" required><?= (isset($_POST['address']) ? $_POST['address'] :  '') ;?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="control-label col-md-3">city</label>
                        <div class="col-md-8">
                            <input class="form-control" type="text" name="city" id="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :  '') ;?>" placeholder="City">
                        </div>
                    </div>                    
                    <div class="form-group row">
                        <label class="control-label col-md-3" for="state" >State</label>
                        <div class="col-md-8">
                        <?php
                        $mf = array();
                        if(!empty($state)) {
                            foreach ($state as $manufacturer) {
                                $mf[$manufacturer->tinnumber] = $manufacturer->statename;
                            }
                        }
                        echo form_dropdown('state_id', $mf, (isset($_POST['state_id']) ? $_POST['state_id'] :  ''), 'class="form-control select" id="state" placeholder="' . lang("select") . " " . lang("manufacturer") . '"" required="required"  style="width:100%"')
                        ?>
                    </div>
                    </div>
                   <!-- <div class="form-group row">
                        <label class="control-label col-md-3" for="plan">Plan</label>
                        <div class="col-md-8">
                            <?php
                            $pf['']='';
                            if(!empty($plans)) {
                            foreach ($plans as $plan) {
                                $pf[$plan->id] = $plan->name.' (Price:'.$plan->cost.')';
                                }
                            }
                            echo form_dropdown('plan', $pf, (isset($_POST['plan']) ? $_POST['plan'] : ''), 'class="form-control select" id="plan" placeholder="select plan" style="width:100%" required')
                                    ?>
                        </div>
                    </div> -->
                    <div class="form-group row">
                        <div class="col-md-3">
                        </div>
                        <div class="col-md-8">
                            <p id="plandata"></p>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3" for="location">Location</label>
                        <div class="col-md-8">
                            <?= form_input('location', (isset($_POST['address']) ? $_POST['address'] : ''), 'class="form-control" id="us3-address" '); ?>
                        <div class="form-group" style="margin-top: 10px;">
                            <div id="us3" style="width: 100%; height: 200px;"></div>
                        </div>                    
                        <div class="form-group ">
                            <label for="exampleInputLatitude">Latitude <span class="asterisk">*</span>
                            </label>
                            <?= form_input('latitude', (isset($_POST['latitude']) ? $_POST['latitude'] : '18.616011'), 'class="form-control" id="us3-lat"'); ?>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputLongitude">Longitude <span class="asterisk">*</span></label>
                            <?= form_input('longitude', (isset($_POST['longitude']) ? $_POST['longitude'] : '73.764276'), 'class="form-control" id="us3-lon" '); ?>
                        </div>
                        </div>
                    </div>
                   <!-- <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-8">
                            <div class="g-recaptcha" data-sitekey="6LcraZwUAAAAAEPCmZqGrorLIaEU6Acasd9d8vpt"></div>
                           
                        </div>
                    </div> -->
                     <!-- server :6LcIc2oUAAAAADsVxyzotolGoBcv1ZVswF2N9YkK -->
                            <!-- local :6LeX6WgUAAAAAODCiAiURifxFQjtJAS8DxKxB6qu -->
                    <div class="tile-footer">
                        <div class="row">
                            <div class="col-md-8 col-md-offset-3">
                                <button class="btn btn-primary btn-default" type="submit" name="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Register</button>&nbsp;&nbsp;&nbsp;<a class="btn btn-secondary btn-default" href="<?php echo base_url();?>/login"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
    
</section>
</div>
<div class="text-left bottom">
        <div class="credits">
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
                          
                          gstnumber: {
                            required: false,
                            pattern: /^[0-9]{2}[A-Za-z]{3}[CPHFATBLJGcphfatblj]{1}[A-Za-z]{1}[0-9]{4}[A-Za-z]{1}[0-9A-Za-z]{1}(Z|z)[0-9A-Za-z]{1}$/

                          },
                          fssainumber: {
                            required: false,
                            pattern:/^[0-9]{14}$/
                          }  
                          ,
                          fname :{
                            required: true
                          }
                          ,
                          lname :{
                            required: true
                          }
                          ,
                          password:{
                            required: true
                           
                          },
                          cfmpassword:{
                            required: true,
                            equalTo: "#password"
                          },
                          email: {
                            required: true,
                            email: true

                          },
                          mobile: {
                            required: false,
                            digits:true,
                            maxlength:10,
                            minlength:10
                          }

                          ,
                          address: {
                            required: true
                          }                       

                        } ,
                        messages:{
                            cname: {
                           
                            required:'Please enter company name'
                          }
                          ,
                          fname: {
                           
                            required:'Please enter first name'
                          }
                          ,
                          lname: {
                           
                            required:'Please enter last name'
                          }
                          ,

                          fssainumber: {

                            pattern:'Please enter FSSAI No in proper format'
                          }
                          ,
                          gstnumber: {
                            
                            pattern:'Please enter GSTIN in proper format'
                          }
                          ,
                          mobile: {
                            
                            pattern:'Please enter mobile no in proper format'
                          },
                           password: {
                            
                            pattern:'Please enter password'
                          }
                          ,
                           cfmpassword: {
                            
                            equalTo:'password & confirm password not matched'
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

</body>
</html>