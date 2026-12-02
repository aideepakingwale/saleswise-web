<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Add Company</h1>
                <p>Please fill in the information below. The field labels marked with * are required input fields.</p>
        </div>
        <ul class="app-breadcrumb breadcrumb side">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
        </ul>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>company/add">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group ">
                                    <label class="control-label">Company Name<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="cname" id="cname" value="<?= (isset($_POST['cname']) ? $_POST['cname'] :  '') ;?>" placeholder="Company Name" required>
                                </div>
                                <div class="form-group ">
                                    <label class="control-label">GST Number<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="gstnumber" id="gstnumber" value="<?= (isset($_POST['gstnumber']) ? $_POST['gstnumber'] :  '') ;?>" placeholder="GST Number" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="email">Email</label>
                                        <input type="email" name="email" value="<?= (isset($_POST['email']) ? $_POST['email'] :  '') ;?>" class="form-control" id="email" >
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="mobile">Mobile <span class="asterisk">*</span></label>
                                        <input type="number" name="mobile" value="<?= (isset($_POST['mobile']) ? $_POST['mobile'] :  '') ;?>" class="form-control" id="mobile" required>
                                </div>
                                
                            </div>
                            <div class="col-md-5 col-md-offset-1">                      
                                <div class="form-group">
                                    <label class="control-label" for="address">Address <span class="asterisk">*</span></label>
                                        <textarea type="text" name="address" class="form-control" id="address" required ><?= (isset($_POST['address']) ? $_POST['address'] :  '') ;?></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="city">City </label>
                                        <input type="text" name="city" value="<?= (isset($_POST['city']) ? $_POST['city'] :  '') ;?>" class="form-control" id="city" >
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
                                    echo form_dropdown('state', $mf, (isset($_POST['state']) ? $_POST['state'] : ''), 'class="form-control select" id="state" placeholder="select state" style="width:100%"')
                                    ?>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="status">Status : </label>
                                        <input type="radio" value="inactive" name="status" class="radio-inline" checked> Inactive
                                        <input type="radio" value="active" name="status" class="radio-inline"> Active
                                </div>                                
                            </div>
			            </div>
                    </div>
                    <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Company</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script type="text/javascript">
    $('select').select2({placeholder: "<?='Select state';?>"});
 $(function () {
    $('#dob').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
</script>