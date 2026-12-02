<!--<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css"
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>>-->
<main class="app-content">
    

    <ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active"> Change Password/Edit Company</li>
</ul>
    <div class="row">
        <div class="col-md-12">
            <?php if ($this->session->flashdata('msg_error')) { ?>
                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                     <?php echo $this->session->flashdata('msg_error');?>.
                </div>
                <?php unset($_SESSION['msg_error']);
            } ?>
            <?php if ($this->session->flashdata('msg_success')) { ?>
                <div class="alert alert-success alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $this->session->flashdata('msg_success');?>.
                </div>
                <?php unset($_SESSION['msg_success']);
            } ?>

            <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>

        </div>
        <div>
                            
            <div class="">
                <div class="">
                    <div class="">
                        <div class="">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="panel panel-default tabs">
                                    <ul id="dbTab" class="nav nav-tabs" role="tablist">
                                        <li class="nav <?php if($this->uri->segment(2)=="changePassword"){echo " active";}?>"><a data-toggle="tab" href="#changePassword">Change Password</a></li>
                                        <li class="nav <?php if($this->uri->segment(2)=="editCompanyProfile"){echo " active";}?>" style="<?php if($_SESSION['usertype']==='super admin') echo 'display:none';?>"><a data-toggle="tab" href="#edit">Edit Company</a></li>
                                     </ul>

                                    <div class="panel-body tab-content">
                                        
                                        <div id="edit" class="tab-pane a<?php if($this->uri->segment(2)=="editCompanyProfile"){echo " active";}?> in">
                                            <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>login/editCompanyProfile" class="form-horizontal">
                                               
                                                    <div class="panel-body">
                                                        <div class="col-md-5">
                                                            <input type="hidden" name="id" value="<?= $company['id'];?>" class="form-control" id="id">
                                                                <div class="form-group ">
                                                                    <label class="control-label">Company Name<span class="asterisk">*</span></label>
                                                                    <input class="form-control" type="text" name="cname" id="cname" value="<?= (isset($_POST['cname']) ? $_POST['cname'] :($company ? $company['company_name'] : '')) ;?>" placeholder="Company Name" required>
                                                                </div>
                                
                                                                <div class="form-group ">
                                                                    <label class="control-label">GST Number <span class="asterisk">*</span></label>
                                                                    <input class="form-control" type="text" name="gstnumber" id="gstnumber" value="<?= (isset($_POST['gstnumber']) ? $_POST['gstnumber'] :($company ? $company['gst_number'] : '')) ;?>" placeholder="GST Number" required>
                                                                </div>
                                                                
                                                                <div class="form-group">
                                                                    <label class="control-label">Fssai Number</label>
                                                                    <input class="form-control" type="text" name="fssainumber" id="fssainumber" value="<?= (isset($_POST['fssai_number']) ? $_POST['fssai_number'] :($company ? $company['fssai_number'] : '')) ;?>" placeholder="Fssai Number">
                                                                </div>
                            
                                                                <div class="form-group">
                                                                    <label class="control-label" for="email">Email <span class="asterisk">*</span></label>
                                                                    <input type="email" name="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :($company ? $company['email'] : '')) ;?>" class="form-control" id="email" required>
                                                                </div>
                                
                                                                <div class="form-group">
                                                                    <label class="control-label" for="mobile">Mobile <span class="asterisk">*</span></label>
                                                                    <input type="number" name="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :($company ? $company['mobile'] : '')) ;?>" class="form-control" id="mobile" required>
                                                                </div>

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
                                                        </div>
                                                        <div class="col-md-5 col-md-offset-1">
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
                                                            /*map: map,*/
                                                            draggable:true,
                                                            title:"Drag me!"
                                                            });
                                                            google.maps.event.addListener(marker, 'dragend', function (event) {
                                                                document.getElementById("us3-lat").value = marker.getPosition().lat();
                                                                document.getElementById("us3-lon").value = marker.getPosition().lng();
                                                            });
                                                            </script>
                                                            <div class="form-group ">
                                                                <label for="exampleInputLatitude">Latitude <span class="asterisk">*</span></label>
                                                                <?= form_input('latitude',(isset($_POST['latitude']) ? $_POST['latitude'] : ($company ? $company['latitude'] : '18.616011')) , 'class="form-control" id="us3-lat" required="required" '); ?>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="exampleInputLongitude">Longitude <span class="asterisk">*</span></label>
                                                                <?= form_input('longitude',(isset($_POST['longitude']) ? $_POST['longitude'] : ($company ? $company['longitude'] : '73.764276')) , 'class="form-control" id="us3-lon" required="required" '); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="panel-footer">
                                                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Company</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            
                                       

                                        <div id="changePassword" class="tab-pane fade <?php if($this->uri->segment(2)=="changePassword"){echo " active";}?> in">
                                            <div class="row">
                                                
                                                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>login/changePassword/<?php echo $_SESSION['user_id'];?>" class="form-horizontal">
                                                    <div class="col-md-3">
                                                    <div class="form-group ">
                                                        <label class="control-label">Old Password <span class="asterisk">*</span></label>
                                                        <input class="form-control" type="password" name="old_pass" id="old_pass" value="<?= (isset($_POST['old_pass']) ? $_POST['old_pass'] :  '') ;?>" required>
                                                    </div>
                                                    <div class="form-group ">
                                                        <label class="control-label">New Password <span class="asterisk">*</span></label>
                                                        <input class="form-control" type="password" name="new_pass" id="new_pass" value="<?= (isset($_POST['new_pass']) ? $_POST['new_pass'] :  '') ;?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="control-label">Confirm Password <span class="asterisk">*</span></label>
                                                        <input type="password" name="conf_pass" value="<?= (isset($_POST['conf_pass']) ? $_POST['conf_pass'] :  '') ;?>" class="form-control" id="conf_pass" required>
                                                        <span id="message"></span>
                                                    </div>   
                                                    <div class="modal-footer">
                                                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Change Password</button>
                                                    </div> 
                                                </form>  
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
            </div>
        </div>
    </div>                   
</main>
<script type="text/javascript">
    $('#new_pass, #conf_pass').on('keyup', function () {
        if ($('#new_pass').val() == $('#conf_pass').val()) {
            $('#message').html('Matching').css('color', 'green');
        } else {
            $('#message').html('Not Matching').css('color', 'red');
            return false;
        }
    });
</script>
