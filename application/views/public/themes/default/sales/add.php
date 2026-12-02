<!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css"> -->
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add User</li>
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

                <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>Sales_person/add" data-toggle="validator" >
                     <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                    </div>
                        <div class="col-lg-5">
                            <div class='row'>
                            <div class="col-lg-6">
                                <div class="form-group all">
                                    <label class="control-label" for="usertype">User Type <span class="asterisk">*</span></label>
                                    <?php
                                        $option=array(''=>'','customer admin'=>'Customer Admin','sales person'=>'Sales Person');
                                    
                                        echo form_dropdown('usertype', $option, (isset($_POST['usertype']) ? $_POST['usertype'] : ''), 'class="form-control select" id="usertype" placeholder="select usertype" style="width:100%" required')
                                        ?>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group" id='statuscheckbox'  style="<?php if(isset($_POST['usertype'])){
                                if($_POST['usertype']=='customer admin') echo 'display:none';}  ?>">
                                <label class="checkbox" for="as_delivery_person" style="margin-top:35px;">
                                    <input type="checkbox" name="as_delivery_person" value="1" id="as_delivery_person"  <?php if(isset($_POST['as_delivery_person'])) echo 'checked';?>/>
                                        Can act as delivery person 
                                </label>
                            </div>
                            </div>
                        </div>
                            <div class="form-group ">
                                <label for="first_name">First Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="fname" name="fname" placeholder="First Name" value="<?= (isset($_POST['fname']) ? $_POST['fname'] :  '') ;?>" required>
                            </div>
                            <div class="form-group ">
                                <label for="last_name">Last Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="lname" name="lname" placeholder="Last Name" value="<?= (isset($_POST['lname']) ? $_POST['lname'] :  '') ;?>" required>
                            </div>
                            <!-- <div class="form-group ">
                                <label for="dob">Date of Birth</label>
                                <?= form_input('dob', (isset($_POST['dob']) ? $_POST['dob'] : ''), 'class="form-control" id="dob"  placeholder="dd-mm-yyyy"'); ?>
                            </div> -->
                            <div class="form-group ">
                                <label for="mobile" >Mobile <span class="asterisk">*</span></label>
                                <input  type="number" class="form-control" id="mobile" name="mobile" pattern="[789][0-9]{9}" title="Please enter valid mobile no" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :  '') ;?>" placeholder="mobile" required>
                                <span id="mob"></span>
                            </div>

                            <div class="form-group ">
                                <label for="email" >Email <span class="asterisk">*</span></label>
                                <input  type="email" class="form-control" id="email" name="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :  '') ;?>" placeholder="Email" onkeyup="checkemail();" required>
                                <span id="email_status" style="color:red;"></span>
                            </div>
                            <div class="form-group">
                                <label class="control-label">Password <span class="asterisk">*</span></label>
                                <input class="form-control" type="password" name="password" id="password" placeholder="Password" pattern=".{4,}" title="Four or more characters" required>                              
                            </div>

                            <div class="form-group">
                                <label class="control-label">Confirmed Password <span class="asterisk">*</span></label>
                                    <input class="form-control" type="password" name="cfmpassword" id="confirmPassword" placeholder="Confirmed Password" pattern=".{4,}" title="Four or more characters" required>
                                    <span id="message"></span>
                            </div>

                            <div class="tile-footer">
                                <button class="btn btn-primary" type="submit" onclick="return validation();">Add</button>
                            </div>

                        </div>
                        <div class="col-lg-5 offset-lg-1">
                            <div class="form-group ">
                                <label for="address" >Address <span class="asterisk">*</span></label>
                                <textarea  class="form-control" id="address" name="address" placeholder="Address" required><?= (isset($_POST['address']) ? $_POST['address'] :  '') ;?></textarea>
                            </div>
                            <div class="form-group" id="bitdata" style="<?php if(isset($_POST['usertype'])){
                                if($_POST['usertype']=='customer admin') echo 'display:none';}else 'display:none' ?>">
                                <label class="control-label" for="area">Bit/Area<span class="asterisk">*</span><a class="btn btn-xs btn-primary " style="margin-left: 10px" href="" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus-circle"></i></a></label>
                                <?php
                                $af = array();
                                if(!empty($area)) {
                                    foreach ($area as $area1) {
                                        $af[$area1->id] = $area1->bit.' ('.$area1->city.')';
                                    }
                                }
                                echo form_dropdown('area[]', $af, (isset($_POST['area']) ? $_POST['area'] : ''), 'class="form-control select" multiple id="area" style="width:100%" required')
                                ?>
                                <span id="beatmessage"></span>
                            </div>

                    
                            <div class="form-group ">
                                <label for="city" >City</label>
                                <input  type="text" class="form-control" id="city" name="city" placeholder="City" value="<?= (isset($_POST['city']) ? $_POST['city'] :  '') ;?>">
                            </div>
                            <div class="form-group">
                            <label class="control-label" for="state">State</label>
                            <?php
                            $mf = array();
                            if(!empty($states)) {
                                foreach ($states as $state) {
                                 $mf[$state->tinnumber] = $state->statename;
                                }
                            }
                            echo form_dropdown('state', $mf, (isset($_POST['state']) ? $_POST['state'] : ''), 'class="form-control select" id="state" placeholder="' . lang("select") . " " . lang("manufacturer") . '"" required="required"  style="width:100%"')
                            ?>
                            </div>

                            <div class="form-group ">
                                <label for="aadhar_no" >Aadhar No </label>
                                <input  type="number" class="form-control" id="aadhar_no" name="aadhar_no" pattern="[0-9]{12}" title="Please Enter Valid Aadhar No." placeholder="AADHAR NO" onchange="aadhar();" value="<?= (isset($_POST['aadhar_no']) ? $_POST['aadhar_no'] :  '') ;?>">
                                <span id="aadhar"></span>
                            </div>

                            <div class="form-group ">
                                <label for="pan_no" >PAN No </label>
                                <input  type="text" class="form-control" id="pan_no" name="pan_no" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Please Enter Valid PAN No" placeholder="PAN NO" onchange="pan();" value="<?= (isset($_POST['pan_no']) ? $_POST['pan_no'] :  '') ;?>">
                                <span id="pan"></span>
                            </div>
                        </div>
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
   $('#usertype').on('change', function () {
        var usertype = $(this).val();
        if(usertype=='customer admin')
        {
            $('#bitdata').hide();
            $('#statuscheckbox').hide();            
        }
        else
        {
            $('#bitdata').show();
            $('#statuscheckbox').show();
        }
    });
   function checkemail()
    {
        var email=document.getElementById( "email" ).value;
        if(email)
        {
            $.ajax({
            type: 'post',
            url: '<?php echo base_url(); ?>sales_person/checkemailid',
            data: {user_email:email,},
            success: function (response) {
            $( '#email_status' ).html(response);
            if(response=="OK")   
                return true;    
            else
                return false;   
            }
            });
        }
        else
        {
            $( '#email_status' ).html("");
            return false;
        }
    }   

    function validation() {
        if ($('#password').val() != $('#confirmPassword').val()) {
            return false;
        }
        return true;
    }
    $('#password, #confirmPassword').on('keyup', function () {
        if ($('#password').val() == $('#confirmPassword').val()) {
            $('#message').html('Matching').css('color', 'green');
        } else {
            $('#message').html('Not Matching').css('color', 'red');
            return false;
        }
    });

    // add beat
$(document).ready(function() {
     $('select').select2({placeholder: "<?='Select';?>"});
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
                <h4 class="modal-title">Add Bits/Area</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>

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
