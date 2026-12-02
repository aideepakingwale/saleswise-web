<ul class="breadcrumb">
                    <li><a href="<?= base_url()?>">Home</a></li>                    
                    <li class="active">Set Target</li>
                   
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
            <div class="panel-body">

                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>target/setTarget">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="salesperson">Salesperson <span class="asterisk">*</span></label>
                                <?php
                                $bl[''] = '';
                                if(!empty($salesman)){
                                foreach ($salesman as $biller) {
                                    $bl[$biller->id] = $biller->fname.' '.$biller->lname;
                                }}
                                echo form_dropdown('salesman', $bl, (isset($_POST['salesman']) ? $_POST['salesman'] : ""), 'class="form-control" id="salesman" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("salesman") . '" required="required"');
                                ?>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="city">City <span class="asterisk">*</span></label>
                                <?php
                                $ct[''] = '';
                                if(!empty($cities)){
                                foreach ($cities as $row) {
                                    $ct[$row->id] = $row->city;
                                }}
                                echo form_dropdown('city', $ct, (isset($_POST['city']) ? $_POST['city'] : ""), 'class="form-control" id="city" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("city") . '" required="required"');
                                ?>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="month_year">Month & Year <span class="asterisk">*</span></label>
                                <?= form_input('month_year', (isset($_POST['month_year']) ? $_POST['month_year'] : ''), 'class="form-control" id="month_year"  placeholder="mm-yyyy" required="required"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="kg_target">Target In Kg <span class="asterisk">*</span></label>
                                    <input type="number" name="kg_target" value="<?= (isset($_POST['kg_target']) ? $_POST['kg_target'] :  '') ;?>" class="form-control" id="kg_target" step="0.01" required> 
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="target_amount">Targeted Amount <span class="asterisk">*</span></label>
                                <input type="number" name="target_amount" value="<?= (isset($_POST['target_amount']) ? $_POST['target_amount'] :  '') ;?>" class="form-control" id="target_amount" step="0.01" required>

                            </div>
                        </div>
                        					
                    </div>
                    <div class="row col-sm-2 col-sm-offset-10 panel-body">
                            <button type="submit" name="submit" class="btn btn-default btn btn-primary">Set Target</button>
                        </div>
                </div>
            </form>
        </div>
    </div>
</div>

</main>

<script type="text/javascript">
   
    $(function () {
    $('select').select2({placeholder: "<?='Select ';?>"});
    $("#month_year").datepicker( {
        format: "mm-yyyy",
        viewMode: "months", 
        minViewMode: "months",
        autoclose: true,
        });
    });

    $('#month_year').on("changeDate", function() 
    {
        var month_year = $(this).val();
        var salesman_id = $('#salesman').val();
        var city_id = $('#city').val();
        if(salesman_id)
        {
            if(city_id)
            {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo base_url(); ?>target/getTargetByMonthYearAndId',
                    data: {salesman_id:salesman_id,month_year:month_year,city_id:city_id},
                    dataType: "text",
                    success: function (data) {
                        var JSONObject = JSON.parse(data);
                        if(JSONObject!=null)
                        {
                            $('#kg_target').val(JSONObject["set_target_kg"]);
                            $('#target_amount').val(JSONObject["set_target_amount"]);
                        }
                        else
                        {
                            $('#kg_target').val('');
                            $('#target_amount').val('');
                        }
                    }  
                });
            }else
            {
                alert('Please first select city.');
                $('#month_year').val('');
            }
        }
        else
        {
            alert('Please first select salesperson.');
            $('#month_year').val('');
        }                
});


</script>

