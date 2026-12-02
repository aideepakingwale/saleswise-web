<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add Customer</li>
</ul>
<main class="app-content">
   
    <div class="row">
        <div class="col-md-12">
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $_SESSION['error']; ?>.
                </div>
                <?php unset($_SESSION['error']);
            } ?>
            <div class="panel panel-default">


                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>customer/add">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                        </div>
                        <div class="col-md-6">
                    <div class="form-group ">
                        <label class="control-label" for="group_name">Customer Group</label>
                         <?php
                        $cg[''] = "";
                        if(!empty($customer_group)) {
                            foreach ($customer_group as $group) {
                                $cg[$group->id] = $group->name;
                            }
                        }
                        echo form_dropdown('group_name', $cg, (isset($_POST['group_name']) ? $_POST['group_name'] : ''), 'class="form-control select" id="group_name" style="width:100%"')
                        ?>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="name">Business Name <span class="asterisk">*</span></label>
                          <input type="text" name="business" value="<?= (isset($_POST['business']) ? $_POST['business'] :  '') ;?>" class="form-control" id="business" required> 
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="name">Person Name <span class="asterisk">*</span></label>
                        <input type="text" name="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :  '') ;?>" class="form-control" id="name" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="gst_no">GSTIN Number </label>
                        <input type="text" name="gst_no" value="<?= (isset($_POST['gst_no']) ? $_POST['gst_no'] :  '') ;?>" class="form-control" id="gst_no">
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="fssai_no">FSSAI Number </label>
                        <input type="text" name="fssai_no" value="<?= (isset($_POST['fssai_no']) ? $_POST['fssai_no'] :  '') ;?>" class="form-control" id="fssai_no">
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="email">Email</label>
                        <input type="email" name="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :  '') ;?>" class="form-control" id="email" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="mobile">Mobile <span class="asterisk">*</span></label>
                        <input type="number" name="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :  '') ;?>" class="form-control" id="mobile" required>

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="address">Address <span class="asterisk">*</span></label>
                        <textarea type="text" name="address" class="form-control" id="address" required ><?= (isset($_POST['address']) ? $_POST['address'] :  '') ;?></textarea>

                    </div>
                     <div class="form-group">
                        <label class="control-label" for="area">Bit/Area <span class="asterisk">*</span><a class="btn btn-xs btn-primary " style="margin-left: 10px" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a></label>
                        <?php
                        $bf[''] = "";
                        if(!empty($area)) {
                            foreach ($area as $area1) {
                                $bf[$area1->id] = $area1->bit.' ('.$area1->city.')';
                            }
                        }
                        echo form_dropdown('area', $bf, (isset($_POST['area']) ? $_POST['area'] : ''), 'class="form-control select" id="area" placeholder="select area" required="required"  style="width:100%"')
                        ?>
                        <span id="beatmessage"></span>
                    </div>                   
                    <div class="form-group">
                        <label class="control-label" for="city">City </label>
                        <input type="text" name="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :  '') ;?>" class="form-control" id="city" >

                    </div>
                    <div class="form-group">
                        <label class="control-label" for="pin">Postal Code <span class="asterisk">*</span></label>
                        <input type="number" name="pin" value="<?= (isset($_POST['pin']) ? $_POST['pin'] :  '') ;?>" class="form-control" id="pin" required>

                    </div>
                    <div class="form-group all">
                        <label class="control-label" for="state">State <span class="asterisk">*</span></label>
                        <?php
                        $mf[''] = "";
                        if(!empty($states)) {
                            foreach ($states as $state) {
                                $mf[$state->tinnumber] = $state->statename;
                            }
                        }
                        echo form_dropdown('state', $mf, (isset($_POST['state']) ? $_POST['state'] : ''), 'class="form-control select" id="state" placeholder="select state" required="required"  style="width:100%"')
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
                            latitude: <?= isset($_POST['latitude']) ? $_POST['latitude'] : '18.616011' ?>,
                            longitude: <?= isset($_POST['longitude']) ? $_POST['longitude'] : '73.764276' ?>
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
                        // Place a draggable marker on the map
                        var marker = new google.maps.Marker({
                        draggable:true,
                        title:"Drag me!"
                        });
                        google.maps.event.addListener(marker, 'dragend', function (event) {
                        document.getElementById("us3-lat").value = marker.getPosition().lat();
                        document.getElementById("us3-lon").value = marker.getPosition().lng();
                        });
                    </script>
                    <div class="form-group ">
                        <label for="exampleInputEmail1">Latitude <span class="asterisk">*</span>
                        </label>
					       <?= form_input('latitude', (isset($_POST['latitude']) ? $_POST['latitude'] : '18.616011'), 'class="form-control" id="us3-lat" required="required" '); ?>
                    </div>
				    <div class="form-group">
                        <label for="exampleInputEmail1">Longitude <span class="asterisk">*</span></label>
					       <?= form_input('longitude', (isset($_POST['longitude']) ? $_POST['longitude'] : '73.764276'), 'class="form-control" id="us3-lon" required="required" '); ?>
                    </div>
                    </div>
                    </div>
                </div>
                <div class="modal-footer">
					<button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

</main>
<script type="text/javascript">
    
     // add beat
$(document).ready(function() {
    $('select').select2({placeholder: "<?='Select ';?>"});
        $('#add_beat').click(function (e) {
            e.preventDefault();
            var city=$('#city_beat').val();
            if(city=='')
            { 
                $('#cityerror').html('This field is required.');$('#cityerror').css('color','red');
                $('#cityerror').show();
            }
            else
            {
                $('#cityerror').html('');
                $('#cityerror').hide();
            }
            var area=$('#area_beat').val();
            if(area=='')
            {
                $('#areaerror').html('This field is required.');$('#areaerror').css('color','red');
                $('#areaerror').show();
            }
            else
            {
                $('#areaerror').html('');
                $('#areaerror').hide();
            }
            var dist_email=$('#distributor_email').val();
            if(dist_email=='')
            { 
                $('#distemailerror').html('This field is required.');$('#distemailerror').css('color','red');
                $('#distemailerror').show();
                return;
            }
            else
            {
                $('#distemailerror').html('');
                $('#distemailerror').hide();
            }
            var day = $('#day_beat').val();
            if(city!='' && area!=''&& dist_email!='')
            {
            $.ajax({
            type: 'POST',
            async: false,
            url: '<?php echo base_url(); ?>sales_person/add_beat',
            data: {city:city,area:area,dist_email:dist_email,day:day },
            dataType: "text",
            success: function (data) {
                if(data!=0) {
                    $('#beatmessage').html('Bit/Area added successfully.');
                    $('#beatmessage').css('color','green');
                    $('#city_beat').val('')
                    $('#area_beat').val('')
                    $('#distributor_email').val('')
                    $('#day_beat').val('')
                    $('#myModal').modal('toggle');
                    var html='<option value="'+data+'">'+area+' '+city+'</option>';
                    $('#area').append(html);                  
                    return false;
                }else{
                    $('#beatmessage').html('Bit/Area already exists or having error to add.');
                    $('#beatmessage').css('color','red');
                    $('#city_beat').val('')
                    $('#area_beat').val('')
                    $('#distributor_email').val('')
                    $('#day_beat').val('')
                    $('#myModal').modal('toggle');
                    return false;
                }

            }
        });
        }
    });
    });
</script>
<!--modal for add area-->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Bits/Area</h4>

            </div>
            <form role="form"  method="post" id="addbeat">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label" for="name">City <span class="asterisk">*</span></label>
                        <input type="text" name="city" class="form-control" id="city_beat" required="required">
                        <span id="cityerror" style="display: none"></span>
                    </div>

                    <div class="form-group">
                        <label class="control-label" for="name">Bit/Area <span class="asterisk">*</span></label>
                        <input type="text" name="area" class="form-control" id="area_beat" required="required">
                        <span id="areaerror" style="display: none"></span>
                    </div>

                    <div class="form-group">
                        <label class="control-label" for="name">Distributor Email <span class="asterisk">*</span></label>
                        <input type="text" name="distributor_email" class="form-control" id="distributor_email" required="required">
                        <span id="distemailerror" style="display: none"></span>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="day">Day </label>
                        <input type="text" name="day" class="form-control" id="day_beat">
                    </div>
                </div>
                <div class="modal-footer">

                    <button type="submit" name="submit" class="btn btn-default btn btn-primary" id="add_beat">Add Bit/Area</button>
                </div>
            </form>
        </div>

    </div>
</div>

