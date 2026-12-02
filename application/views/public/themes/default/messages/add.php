<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add Message</li>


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
            <div class="scroll">
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>messages/add" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                            <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label" for="msg_to">Send To : <span class="asterisk">*</span></label>
                                    <?php if($_SESSION['usertype']=='customer admin'){
                                        $option=array('ALL'=>'ALL','INDIVIDUAL'=>'INDIVIDUAL'
                                        ) ;
                                    }else if($_SESSION['usertype']=='super admin'){
                                        $option=array('ALL'=>'ALL','INDIVIDUAL'=>'INDIVIDUAL'
                                        ) ;
                                    }
                                    echo form_dropdown('msg_to', $option, (isset($_POST['msg_to']) ? $_POST['msg_to'] : ''), 'class="form-control select" id="msg_to" placeholder="Please select" required="required"  style="width:100%"');
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group" >
                                    <label for="receiver">Receivers :</label>
                                        <select class="form-control" id="receivers" name="receivers[]" multiple="multiple" disabled="disabled">

                                        </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" for="msg_subject">Subject :<span class="asterisk">*</span></label>
                                    <input type="text" name="msg_subject" value="<?= (isset($_POST['msg_subject']) ? $_POST['msg_subject'] :  '') ;?>" class="form-control" id="msg_subject" placeholder="Message Subject" required>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="control-label" for="msg_text">Message :<span class="asterisk">*</span></label>
                                    <textarea type="text" name="msg_text" class="form-control" id="msg_text" rows="7" required placeholder="Message Body"><?= (isset($_POST['msg_text']) ? $_POST['msg_text'] :  '') ;?></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label" for="attach_file">Attach File :</label>
                                    <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >
                                </div>
                            </div>
                        </div>                    
                    </div>
                
                <div class="modal-footer">
                    <div class="col-sm-1">
                        <div class="form-group">
                            <a href="<?php echo base_url();?>messages"><button type="button" name="cancel" id="cancel" class="btn btn-default btn btn-primary">Cancel</button></a>
                        </div>
                    </div>
                    <div class="col-sm-1">
                        <div class="form-group">
                            <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Send</button>
                        </div>
                    </div>
                </div>
                </form>
            </div>             
        </div>
    </div>
</div>

</main>
<script type="text/javascript">
    
    $(document).ready(function() {
    $('select').select2({placeholder: "<?='Select ';?>"});    
    });
    /* Populate data to receiver dropdown */
    $('#msg_to').on('change', function () 
    {
        var option = $(this).val();
        if (option=='INDIVIDUAL') 
        {
            $.ajax({
                 type: 'POST',
                url: '<?php echo base_url(); ?>messages/getAllUsers',
                success: function (data) 
                {
                    $( "#receivers" ).prop( "disabled", false );
                    $('#receivers').attr('required', 'required');
                    $('#receivers').html('<option value="">Select receivers</option>');
                    var JSONObject = JSON.parse(data);
                    if (JSONObject) 
                    {
                        for (var key in JSONObject) 
                        {
                            if (JSONObject.hasOwnProperty(key)) 
                            {
                                var option = $('<option />');
                                option.attr('value', JSONObject[key]["id"]).text(JSONObject[key]["text"]);
                                $('#receivers').append(option);
                            }
                        }
                    } 
                    else 
                    {
                        $('#receivers').html('<option value="">No Receivers Found</option>');
                    }
                }
            });
        }
        else
        {
            $("#receivers" ).prop( "disabled", true );
            $('#receivers').removeAttr('required');
            $('#receivers').html('<option value="">Select Send To First</option>');

        }
    });
</script>

