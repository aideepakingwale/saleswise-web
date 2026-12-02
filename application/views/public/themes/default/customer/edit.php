<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Edit Customer</li>
</ul>
<main class="app-content">
    

    <div class="row">
        <div class="col-md-12">
           <div class="panel panel-default">
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>customer/edit">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                        <div class="col-md-6">
                            <input type="hidden" name="id" value="<?= $customer['id'];?>" class="form-control" id="id">
                    <div class="form-group ">
                        <label class="control-label" for="group_name">Customer Group</label>
                        <select class="form-control" id="group_name" name="group_name">
                             <?php if ($customer_group): ?>
                                        <?php foreach ($customer_group as $group): ?>
                                            <option value="<?= $group->id ?>" <?= ($group->id == $customer['customer_group_name']) ? 'selected' : '' ?>><?= $group->name; ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="businss_name">Business Name <span class="asterisk">*</span></label>
                        <input type="text" name="business" value="<?= (isset($_POST['business']) ? $_POST['business'] :($customer ? $customer['business_name'] : '')) ;?>" class="form-control" id="business" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="name">Person Name <span class="asterisk">*</span></label>
                        <input type="text" name="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :($customer ? $customer['name'] : '')) ;?>" class="form-control" id="name" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="gst_no">GSTIN Number </label>
                        <input type="text" name="gst_no" value="<?= (isset($_POST['gst_no']) ? $_POST['gst_no'] :($customer ? $customer['vat_no'] : '')) ;?>" class="form-control" id="gst_no">

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="fssai_no">FSSAI Number </label>
                        <input type="text" name="fssai_no" value="<?= (isset($_POST['fssai_no']) ? $_POST['fssai_no'] :($customer ? $customer['fssai_no'] : '')) ;?>" class="form-control" id="fssai_no">
                    </div>

                    <div class="form-group">
                        <label class="control-label" for="email">Email</label>
                        <input type="email" name="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :($customer ? $customer['email'] : '')) ;?>" class="form-control" id="email" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="mobile">Mobile <span class="asterisk">*</span></label>
                        <input type="number" name="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :($customer ? $customer['phone'] : '')) ;?>" class="form-control" id="mobile" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="address">Address <span class="asterisk">*</span></label>
                        <textarea type="text" name="address" class="form-control" id="address" required ><?= (isset($_POST['address']) ? $_POST['address'] :($customer ? $customer['address'] : ''));?></textarea>

                    </div>   
                     
                    <div class="form-group">
                        <label for="area">Bit/Area <span class="asterisk">*</span></label>
                        <?php
                        $mf[''] = "";
                        if(!empty($area)) {
                            foreach ($area as $area1) {
                                $mf[$area1->id] = $area1->bit.' ('.$area1->city.')';
                            }
                        }
                        echo form_dropdown('area', $mf, (isset($_POST['area']) ? $_POST['area'] : ($customer ? $customer['bit_id'] : '')), 'class="form-control select" id="area" required="required"  style="width:100%"')
                        ?>
                    </div>               
                    <div class="form-group">
                        <label class="control-label" for="city">City </label>
                        <input type="text" name="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :($customer ? $customer['city'] : '')) ;?>" class="form-control" id="city" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="pin">Postal Code <span class="asterisk">*</span></label>
                        <input type="number" name="pin" value="<?= (isset($_POST['pin']) ? $_POST['pin'] :($customer ? $customer['postal_code'] : '')) ;?>" class="form-control" id="pin" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="state">State <span class="asterisk">*</span></label>
                        <?php
                        $sf[''] = "";
                        if(!empty($states)) {
                            foreach ($states as $state) {
                                $sf[$state->tinnumber] = $state->statename;
                            }
                        }
                        echo form_dropdown('state', $sf, (isset($_POST['state']) ? $_POST['state'] : ($customer ? $customer['state'] : '')), 'class="form-control select" id="state" style="width:100%"')
                        ?>
                    </div>

                    </div>
					<div class="col-md-6">
                        <div class="form-group all">
                        <label class="control-label" for="location">Location</label>
                        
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
                            latitude: <?= isset($_POST['latitude']) ? $_POST['latitude'] : ($customer['latitude'] ? $customer['latitude'] : '18.616011') ?>,
                            longitude: <?= isset($_POST['longitude']) ? $_POST['longitude'] : ($customer['longitude'] ? $customer['longitude'] : '73.764276') ?>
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
    					//map: map,
    					draggable:true,
    					title:"Drag me!"
						});
						google.maps.event.addListener(marker, 'dragend', function (event) {
						document.getElementById("us3-lat").value = marker.getPosition().lat();
    					document.getElementById("us3-lon").value = marker.getPosition().lng();
						});
                </script>
                <div class="form-group ">
                    <label for="latitude">Latitude <span class="asterisk">*</span>
                    </label>
					<?= form_input('latitude',(isset($_POST['latitude']) ? $_POST['latitude'] : ($customer ? $customer['latitude'] : '18.616011')) , 'class="form-control" id="us3-lat" required="required" '); ?>
                </div>
                <div class="form-group">
                    <label for="longitude">Longitude <span class="asterisk">*</span></label>
                    <?= form_input('longitude',(isset($_POST['longitude']) ? $_POST['longitude'] : ($customer ? $customer['longitude'] : '73.764276')) , 'class="form-control" id="us3-lon" required="required" '); ?>
                </div>
            </div>
       </div>
    </div>
                <div class="modal-footer">
					<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Customer</button>
                </div>
            </form>

            </div>

        </div>
    </div>

</main>
<script type="text/javascript">
    $('select').select2({placeholder: "<?='Select';?>"});
</script>

