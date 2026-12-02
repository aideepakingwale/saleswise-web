<!-- <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css"> -->
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Edit Delivery Person</li>
</ul>
<main class="app-content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">

                <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>delivery_person/edit" data-toggle="validator" >
                     <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                        <div class="col-lg-5">
                            <input type="hidden" class="form-control" id="id" name="id" value="<?= (isset($_POST['id']) ? $_POST['id'] :($person ? $person->id : '')) ;?>" required>                        
                           <div class="form-group ">
                                <label for="first_name">First Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="fname" name="fname" value="<?= (isset($_POST['fname']) ? $_POST['fname'] :($person ? $person->fname : '')) ;?>"  placeholder="First Name" required >
                            </div>
                            <div class="form-group ">
                                <label for="last_name">Last Name <span class="asterisk">*</span></label>
                                <input type="text" class="form-control" id="lname" name="lname" value="<?= (isset($_POST['lname']) ? $_POST['lname'] :($person ? $person->lname : '')) ;?>" placeholder="Last Name" required>
                            </div>
                            <!-- <div class="form-group ">
                                <label for="dob">Date of Birth</label>
                                <?= form_input('dob', (isset($_POST['dob']) ? $_POST['dob'] : ($person ? date('d-m-Y',strtotime($person->dob)) : '')), 'class="form-control" id="dob"  placeholder="dd-mm-yyyy"'); ?>

                            </div> -->
                            <div class="form-group ">
                                <label for="mobile" >Mobile <span class="asterisk">*</span></label>
                                <input  type="number" class="form-control" id="mobile" name="mobile" pattern="[789][0-9]{9}" title="Please enter valid mobile no"  value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :($person ? $person->mobile : '')) ;?>"  placeholder="mobile" required>
                            </div>
                            <div class="form-group ">
                                <label for="aadhar_no" >Aadhar No </label>
                                <input  type="number" class="form-control" id="aadhar_no" name="aadhar_no" pattern="[0-9]{12}" title="Please Enter Valid Aadhar No." value="<?= (isset($_POST['aadhar_no']) ? $_POST['aadhar_no'] :($person ? $person->aadhar_no : '')) ;?>" placeholder="AADHAR NO">
                            </div>
                            <div class="form-group ">
                                <label for="pan_no" >PAN No </label>
                                <input  type="text" class="form-control" id="pan_no" name="pan_no"  placeholder="PAN NO" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="Please Enter Valid PAN No" value="<?= (isset($_POST['pan_no']) ? $_POST['pan_no'] :($person ? $person->pan_no : '')) ;?>">
                            </div>
                            <div class="tile-footer">
                                <button class="btn btn-primary" type="submit">Update</button>
                            </div>

                        </div>
                        <div class="col-lg-5 offset-lg-1">
                            <div class="form-group ">
                                <label for="address" >Address <span class="asterisk">*</span></label>
                                <textarea  class="form-control" id="address" name="address" placeholder="Address" required><?= (isset($_POST['address']) ? $_POST['address'] :($person ? $person->address : '')) ;?></textarea>
                            </div>

                            <div class="form-group ">
                                <label for="city" >City</label>
                                <input  type="text" class="form-control" id="city" name="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :($person ? $person->city : '')) ;?>" placeholder="City">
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
                                echo form_dropdown('state', $mf, (isset($_POST['state']) ? $_POST['state'] : ($person ? $person->state : '')), 'class="form-control select" id="state"  required="required"  style="width:100%"')
                                ?>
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
</script>

