<!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css"> -->
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Edit User</li>
</ul>
<main class="app-content">
    <div class="pull-right" style="margin-bottom:5px;margin-right:10px">
        
        <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>Sales_person/logout">
        <input type="hidden" class="form-control" id="id" name="id" value="<?= (isset($_POST['id']) ? $_POST['id'] :($sales ? $sales->id : '')) ;?>" required>
        <div style="<?php if($sales->usertype==='customer admin') echo "display: none"; else
            {
                if($sales->login_status==='0') echo "display: none";
            }
        ?>">
            <button class="btn btn-primary" type="submit" id="logout" onclick="return confirm('Are you sure to logout him from every devices ?')"><i class="fa fa-sign-out"></i>Logout</button>
            
        </div>
        </form>
    </div>
    <div class="row">
        <div class="col-md-12">
           <div class="panel panel-default">

                <form id="edit_user" role="form" class="form-validate" method="post" action="<?php echo base_url();?>Sales_person/edit" data-toggle="validator" >
                      <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                        <div class="col-lg-5">
                            <input type="hidden" class="form-control" id="id" name="id" value="<?= (isset($_POST['id']) ? $_POST['id'] :($sales ? $sales->id : '')) ;?>" required>
                            <div class='row'>
                            <div class="col-lg-12" style="margin-left:-10px">
                                <div class="form-group">
                                    <label class="control-label" for="usertype">User Type</label>
                                    <?php
                                    $option=array(''=>'','customer admin'=>'Customer Admin','sales person'=>'Sales Person');
                                    echo form_dropdown('usertype', $option, (isset($_POST['usertype']) ? $_POST['usertype'] : ($sales ? $sales->usertype : '')), 'class="form-control select" id="usertype" style="width:100%" required')                
                                    ?>
                                </div>
                            </div>
                             <div class="col-lg-6">
                                <div class="form-group" id='statuscheckbox' style="<?php if(isset($_POST['usertype'])){
                                if($_POST['usertype']=='customer admin') echo 'display:none';}elseif($sales->usertype=='customer admin')echo 'display:none';?>">
                                    <label class="checkbox" for="as_delivery_person" style="margin-top:35px;">
                                        <input type="checkbox" name="as_delivery_person" value="1" id="as_delivery_person" <?php if($sales->as_delivery_person==='1') echo 'checked'; elseif(isset($_POST['as_delivery_person'])) echo 'checked';?>/>
                                            Can act as delivery person 
                                    </label>
                                </div> 
                            </div>
                            </div>                           
                           
                            <div class="form-group ">
                                <label for="first_name">First Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="fname" name="fname" value="<?= (isset($_POST['fname']) ? $_POST['fname'] :($sales ? $sales->fname : '')) ;?>"  placeholder="First Name" required>
                            </div>
                            <div class="form-group ">
                                <label for="last_name">Last Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="lname" name="lname" value="<?= (isset($_POST['lname']) ? $_POST['lname'] :($sales ? $sales->lname : '')) ;?>" placeholder="Last Name" required>
                            </div>
                            <!-- <div class="form-group ">
                                <label for="dob">Date of Birth</label>
                                <?= form_input('dob', (isset($_POST['dob']) ? $_POST['dob'] : ($sales ? date('d-m-Y',strtotime($sales->dob)) : '')), 'class="form-control" id="dob"  placeholder="dd-mm-yyyy"'); ?>

                            </div> -->
                            <div class="form-group ">
                                <label for="mobile" >Mobile <span class="asterisk">*</span></label>
                                <input  type="number" class="form-control" id="mobile" name="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :($sales ? $sales->mobile : '')) ;?>"  placeholder="mobile" required>
                            </div>
                            <div class="form-group ">
                                <label for="aadhar_no" >Aadhar No </label>
                                <input  type="number" class="form-control" id="aadhar_no" name="aadhar_no" value="<?= (isset($_POST['aadhar_no']) ? $_POST['aadhar_no'] :($sales ? $sales->aadhar_no : '')) ;?>" placeholder="AADHAR NO" >
                            </div>
                            <div class="form-group">
                                                                 Change Password
                                <input style="margin-top:-13px;margin-left:-81px;" type="checkbox" class="checkbox" value="1" name="change_password" id="change_password" <?= $this->input->post('change_password') ? 'checked="checked"' : ''; ?> onclick="showFields()">
                               
                            </div>
                            <div id="changepass" style="display:none;">
                                <div class="well well-sm">
                                    <div class="form-group">
                                        <label class="control-label">Password <span class="asterisk">*</span></label>
                                        <input class="form-control" type="password" name="password" id="password" placeholder="Password" pattern=".{4,}" title="Four or more characters" required="required">
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label">Confirmed Password <span class="asterisk">*</span></label>
                                            <input class="form-control" type="password" name="cfmpassword" id="confirmPassword" placeholder="Confirmed Password" pattern=".{4,}" title="Four or more characters" required="required">
                                        <span id="message"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="tile-footer">
                                <button class="btn btn-primary" type="submit">Update</button>
                            </div>

                        </div>
                        <div class="col-lg-5 offset-lg-1">
                            <div class="form-group ">
                                <label for="address" >Address <span class="asterisk">*</span></label>
                                <textarea  class="form-control" id="address" name="address" placeholder="Address" required><?= (isset($_POST['address']) ? $_POST['address'] :($sales ? $sales->address : '')) ;?></textarea>
                            </div>

                            <div class="form-group ">
                                <label for="city" >City</label>
                                <input  type="text" class="form-control" id="city" name="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :($sales ? $sales->city : '')) ;?>" placeholder="City">
                            </div>
                            <div class="form-group" id="bitdata" style="<?php if(isset($_POST['usertype'])){
                                if($_POST['usertype']=='customer admin') echo 'display:none';}elseif($sales->usertype=='customer admin')echo 'display:none';?>">
                                <label class="control-label" for="area">Beat/Area <span class="asterisk">*</span></label>
                                    <?php
                                    $af = array();
                                    if(!empty($area)) {
                                        foreach ($area as $area1) {
                                            $af[$area1->id] = $area1->bit.' ('.$area1->city.')';
                                        }

                                        $sel = explode(',',$bits['bit']);
                                    }
                                    echo form_dropdown('area[]', $af, (isset($_POST['area']) ? $_POST['area'] : ($sel ? $sel : '')), 'class="form-control select" multiple id="area" style="width:100%" required')
                                    ?>
                            </div>

                            <div class="form-group all">
                                <label class="control-label" for="state">State</label>
                                <?php
                                $mf[''] = "";
                                if(!empty($states)) {
                                    foreach ($states as $state) {
                                        $mf[$state->tinnumber] = $state->statename;
                                    }
                                }
                                echo form_dropdown('state', $mf, (isset($_POST['state']) ? $_POST['state'] : ($sales ? $sales->state : '')), 'class="form-control select" id="state"  required="required"  style="width:100%"')
                                ?>
                            </div>
                            <div class="form-group ">
                                <label for="pan_no" >PAN No </label>
                                <input  type="text" class="form-control" id="pan_no" name="pan_no"  placeholder="PAN NO" value="<?= (isset($_POST['pan_no']) ? $_POST['pan_no'] :($sales ? $sales->pan_no : '')) ;?>">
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
         $('select').select2({placeholder: "<?='Select';?>"});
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
            $('#logout').hide();
            $('#statuscheckbox').hide();            
        }
        else
        {
            $('#bitdata').show();
            $('#logout').show();
            $('#statuscheckbox').show();
        }
    });

    function showFields() 
    {
        var checkBox = document.getElementById("change_password");
        if (checkBox.checked == true)
        {
            $('#changepass').slideDown();
        } else 
        {
            $('#changepass').slideUp();
        }
    }
    
    function validation() 
    {
        if ($('#password').val() != $('#confirmPassword').val()) 
        {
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

    var checkBox = '<?= $this->input->post('change_password')?>';
    if (checkBox == '1')
    {
        $('#changepass').slideDown();
    } else 
    {
        $('#changepass').slideUp();
    }



    $(document).ready(function (argument) {
    // body...
 
   $( "#edit_user" ).validate(


                      {


                        rules: {
                           fname: {
                            required: true
               
                          } 
                          ,
                          lname: {
                            required: true
               
                          }    
                          ,
                          mobile: {
                            required: true,
                            digits:true,
                            maxlength:10,
                            minlength:10
               
                          }  ,   
                          address: {
                            required: true
               
                          }            

                        } ,
                        errorPlacement: function (error, element) {

                          // removeServerValidation();
                         
                         
                           error.insertAfter(element); 
                         
                         
                        }

                      });
});
</script>

