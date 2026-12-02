
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Forward Message</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $_SESSION['error']; ?>.
                </div>
                <?php unset($_SESSION['error']);
            } ?>
            <div class="tile scroll">
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>messages/forwardmessage" enctype="multipart/form-data">
                    <input type="hidden" name="old_msg_id" value="<?php echo $msg_detail->id;?>">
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
                                    <?php $option=array('ALL'=>'ALL','ALLSALESMANAGER'=>'ALL SALESMANAGER','ALLSALESMAN'=>'ALL SALESMAN','INDIVIDUAL'=>'INDIVIDUAL'
                                    ) ;
                                    echo form_dropdown('msg_to', $option, (isset($_POST['msg_to']) ? $_POST['msg_to'] : $msg_detail ? $msg_detail->msg_to : ''), 'class="form-control select" id="msg_to" placeholder="Please select" required="required"  style="width:100%"');
                                    ?>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                <label for="receiver">Receivers :</label>
                                    <?php
                                    $af = array();
                                    if(!empty($receivers)) {
                                        foreach ($receivers as $user) {
                                            $af[$user->id] = $user->text;
                                        }
                                        if($msg_detail)
                                        $rece = explode(',',$msg_detail->receiver_id);
                                    }
                                    echo form_dropdown('receivers[]', $af, (isset($_POST['receivers']) ? $_POST['receivers'] : ($rece ? $rece : '')), 'class="form-control select" multiple id="receivers" style="width:100%" disabled="disabled"')
                                    ?>
                            </div>
                            </div>
                            
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label" for="msg_subject">Subject :<span class="asterisk">*</span></label>
                                    <input type="text" name="msg_subject" value="<?= (isset($_POST['msg_subject']) ? $_POST['msg_subject'] :  $msg_detail ? $msg_detail->msg_subject : '') ;?>" class="form-control" id="msg_subject" placeholder="Message Subject" required>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="control-label" for="msg_text">Message :<span class="asterisk">*</span></label>
                                    <textarea type="text" name="msg_text" class="form-control" id="msg_text" rows="7" required placeholder="Message Body"><?= (isset($_POST['msg_text']) ? $_POST['msg_text'] :  $msg_detail ? $msg_detail->msg_text : '') ;?></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label" for="attach_file">Attach File :</label>
                                    <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >
                                    <?php if($msg_detail->attachment){?>
                                    <div>
                                        <a href="<?php echo base_url();?>messages/download/<?php echo $msg_detail->attachment?>"><?=basename($msg_detail->attachment)?></a>
                                    </div>
                                    <?php }?>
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
                            <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Forward</button>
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
    $('select').select2({placeholder: "<?='Select ';?>"});
    $(document).ready(function() {
        if('<?php echo $msg_detail->msg_to;?>'=="INDIVIDUAL")
        {
            $("#receivers" ).prop( "disabled", false );
        }
        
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

