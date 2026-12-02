
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Edit Company</li>
                </ul>
<main class="app-content">
   

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <form role="form" class="form-horizontal"  method="post" action="<?php echo base_url();?>company/edit" id="register_company">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">
                                <input type="hidden" name="id" value="<?= $company['id'];?>" class="form-control" id="id">
                                
                                <div class="form-group ">
                                    <label class="control-label">Company Name<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="cname" id="cname" value="<?= (isset($_POST['cname']) ? $_POST['cname'] :($company ? $company['company_name'] : '')) ;?>" placeholder="Company Name">
                                </div>
                                
                                <div class="form-group ">
                                    <label class="control-label">GST Number </label>
                                        <input class="form-control" type="text" name="gstnumber" id="gstnumber" value="<?= (isset($_POST['gstnumber']) ? $_POST['gstnumber'] :($company ? $company['gst_number'] : '')) ;?>" placeholder="GST Number" >
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Fssai Number</label>
                                    
                                        <input class="form-control" type="text" name="fssainumber" id="fssainumber" value="<?= (isset($_POST['fssai_number']) ? $_POST['fssai_number'] :($company ? $company['fssai_number'] : '')) ;?>" placeholder="Fssai Number">
                                    
                                </div>
                            
                                <div class="form-group">
                                    <label class="control-label" for="email">Email <span class="asterisk">*</span></label>
                                        <input type="email" name="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :($company ? $company['email'] : '')) ;?>" class="form-control" id="email" >
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label" for="mobile">Mobile <span class="asterisk">*</span></label>
                                        <input type="number" name="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :($company ? $company['mobile'] : '')) ;?>" class="form-control" id="mobile">
                                </div>
                                <!-- <div class="form-group">
                                    <label class="control-label" for="state">Plan</label>
                                    <?php
                                    $pf[''] = "";
                                    if(!empty($plans)) {
                                    foreach ($plans as $plan) {
                                        $pf[$plan->id] = $plan->name;
                                    }
                                    }
                                    echo form_dropdown('plan', $pf, (isset($_POST['plan']) ? $_POST['plan'] : ($company ? $company['plan'] : '')), 'class="form-control select" id="plan" placeholder="select plan" style="width:100%" required')
                                    ?>
                                </div> --> 
                                <div class="form-group">
                                    <label class="control-label" for="address">Address <span class="asterisk">*</span></label>
                                        <textarea type="text" name="address" class="form-control" id="address" required ><?= (isset($_POST['address']) ? $_POST['address'] :($company ? $company['address'] : ''));?></textarea>
                                </div>   
                                
                                <div class="form-group">
                                    <label class="control-label" for="city">City </label>
                                        <input type="text" name="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :($company ? $company['city'] : '')) ;?>" class="form-control" id="city" >
                                </div>
                    
                                <div class="form-group">
                                    <label class="control-label" for="state">State</label>
                                    <?php
                                    $mf[''] = "";
                                    if(!empty($states)) {
                                    foreach ($states as $manufacturer) {
                                        $mf[$manufacturer->tinnumber] = $manufacturer->statename;
                                        }
                                    }
                                    echo form_dropdown('state', $mf, (isset($_POST['state']) ? $_POST['state'] : ($company ? $company['state_id'] : '')), 'class="form-control select" id="state" style="width:100%"')
                                    ?>
                                </div>

                                <div class="form-group">
                                    <label class="control-label" for="customer">Number Of Customer <span class="asterisk">*</span></label>
                                        <input type="number" name="customer" value="<?= (isset($_POST['customer']) ? $_POST['customer'] : $company ? $company['no_of_customer'] : '')  ;?>" class="form-control" id="customer" placeholder=" Number Of Customers" >
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="users">Number Of Users <span class="asterisk">*</span></label>
                                        <input type="number" name="users" value="<?= (isset($_POST['users']) ? $_POST['users'] :  $company ? $company['no_of_users'] : '') ;?>" class="form-control" id="users" required placeholder=" Number Of Users">
                                </div> 
                                <div class="form-group">
                                    <label class="control-label" for="products">Number Of Products <span class="asterisk">*</span></label>
                                        <input type="number" name="products" value="<?= (isset($_POST['products']) ? $_POST['products'] :  $company ? $company['no_of_products'] : '') ;?>" class="form-control" id="products" required placeholder=" Number Of Products">
                                </div> 
                                <div class="form-group">
                                    <label class="control-label" for="area">Number Of Bits/Areas <span class="asterisk">*</span></label>
                                        <input type="number" name="area" value="<?= (isset($_POST['area']) ? $_POST['area'] :  $company ? $company['no_of_areas'] : '') ?>" class="form-control" id="area" required placeholder=" Number Of Areas">
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label" for="status">Status : </label>
                                        <input type="radio" value="inactive" name="status" class="radio-inline" <?php if($company['status']=='inactive'){ echo 'checked';}?>> Inactive
                                        <input type="radio" value="active" name="status" class="radio-inline" <?php if($company['status']=='active'){ echo 'checked';}?>> Active
                                </div>  
                            </div>
                            <div class="col-md-6 col-md-offset-1">
                                
                                    
                        <div class="form-group all">
                        <label class="control-label" for="state">Location</label>
                        
                        <?= form_input('location', (isset($_POST['location']) ? $_POST['location'] : ''), 'class="form-control" id="us3-address" required="required" '); ?>
                        
                    </div>
                    <div class="form-group" >
                    <div id="us3" style="width: 460px; height: 400px;"></div>
                    </div>
                    <script type="text/javascript" src='https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyCfaLjR2MOJOoSz6Wiel3aejSYBxqJBs7o'></script>
                    <script src="<?= base_url();?>assets/js/locationpicker.jquery.js"></script>
                    <script> 
                    $('#us3').locationpicker({
                        location: {
                            latitude: <?= isset($_POST['latitude']) ? $_POST['latitude'] : ($company['latitude'] ? $company['latitude'] : '18.616011') ?>,
                            longitude: <?= isset($_POST['longitude']) ? $_POST['longitude'] : ($company['longitude'] ? $company['longitude'] : '73.764276') ?>
                        },
                        zoom:15,
                        radius:0,
                        inputBinding: {
                            latitudeInput: $('#us3-lat'),
                            longitudeInput: $('#us3-lon'),
                            radiusInput: $('#us3-radius'),
                            locationNameInput: $('#us3-address')
                        },
                        enableAutocomplete: true,
                        onchanged: function (currentLocation, zoom,radius, isMarkerDropped) {
                            $('#us3-lat').val(currentLocation.latitude);
                            $('#us3-lon').val(currentLocation.longitude);
                        }

                    });
                    
                        var marker = new google.maps.Marker({
                        //position: myLatlng,
                       // map: map,
                        draggable:true,
                        title:"Drag me!"
                        });
                        google.maps.event.addListener(marker, 'dragend', function (event) {
                        document.getElementById("us3-lat").value = marker.getPosition().lat();
                        document.getElementById("us3-lon").value = marker.getPosition().lng();
                        });
                </script>
                <div class="form-group ">
                    <label for="exampleInputLatitude">Latitude <span class="asterisk">*</span>
                    </label>
                    <?= form_input('latitude',(isset($_POST['latitude']) ? $_POST['latitude'] : ($company ? $company['latitude'] : '18.616011')) , 'class="form-control" id="us3-lat" required="required" '); ?>
                </div>
                <div class="form-group">
                    <label for="exampleInputLongitude">Longitude <span class="asterisk">*</span></label>
                    <?= form_input('longitude',(isset($_POST['longitude']) ? $_POST['longitude'] : ($company ? $company['longitude'] : '73.764276')) , 'class="form-control" id="us3-lon" required="required" '); ?>
                </div>
            
                                               
                            </div>
                        </div>
                        <div class="modal-footer">
					       <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Company</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script type="text/javascript">
   
     $(function () {
    $('#dob').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });


     $(document).ready(function (argument) {
    // body...
 $('select').select2({placeholder: "<?='Select ';?>"});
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
                            required: true,
                            digits:true,
                            maxlength:10,
                            minlength:10
                          }

                          ,
                          address: {
                            required: true

                          } 

                          ,
                          customer: {
                            required: true
                          } 

                          ,
                          users: {
                            required: true
                          } 

                          ,
                          products: {
                            required: true
                          } 

                          ,
                          area: {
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



