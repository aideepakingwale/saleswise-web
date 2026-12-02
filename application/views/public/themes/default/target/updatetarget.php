 <?= form_open('target/viewtarget', 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="<?= base_url()?>">Home</a></li>                    
                    <li class="active">Update Target</li>
                   
                </ul> 

<main class="app-content">
   
    <div class="row panel-body">
        <div class="col-md-12">
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $_SESSION['error']; ?>.
                </div>
                <?php unset($_SESSION['error']);
            } ?>
            <div class="scroll">

                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>target/updatetarget">
                    <input type="hidden" name="id" value="<?= $target->id;?>" class="form-control" id="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="salesperson">Salesperson </label>
                                <?php
                                $bl[''] = '';
                                if(!empty($salesman)){
                                foreach ($salesman as $biller) {
                                    $bl[$biller->id] = $biller->fname.' '.$biller->lname;
                                }}
                                echo form_dropdown('salesman', $bl, (isset($_POST['salesman']) ? $_POST['salesman'] : $target ? $target->salesman_id : ''), 'class="form-control" id="salesman" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("salesman") . '" disabled');
                                ?>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="control-label" for="city">City </label>
                                <?php
                                $ct[''] = '';
                                if(!empty($cities)){
                                foreach ($cities as $row) {
                                    $ct[$row->id] = $row->city;
                                }}
                                echo form_dropdown('city', $ct, (isset($_POST['city']) ? $_POST['city'] : $target ? $target->city_id : ''), 'class="form-control" id="city" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("city") . '" disabled');
                                ?>
                            </div>
                        </div>

                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="month_year">Month & Year </label>
                                <?= form_input('month_year', (isset($_POST['month_year']) ? $_POST['month_year'] : $target ? $target->month_year : ''), 'class="form-control" id="month_year"  placeholder="mm-yyyy" disabled'); ?>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="kg_target">Target In Kg <span class="asterisk">*</span></label>
                                    <input type="text" name="kg_target" value="<?= (isset($_POST['kg_target']) ? $_POST['kg_target'] : $target ? $target->set_target_kg : '' ) ;?>" class="form-control" id="kg_target" required="required"> 
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="target_amount">Targeted Amount <span class="asterisk">*</span></label>
                                <input type="text" name="target_amount" value="<?= (isset($_POST['target_amount']) ? $_POST['target_amount'] : $target ? $target->set_target_amount : '' ) ;?>" class="form-control" id="target_amount" required="required">

                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="achieved_target_kg">Achieved Target In Kg</label>
                                    <input type="text" name="achieved_target_kg" value="<?= (isset($_POST['achieved_target_kg']) ? $_POST['achieved_target_kg'] : $target ? $target->achieved_target_kg : '' ) ;?>" class="form-control" id="achieved_target_kg"> 
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label class="control-label" for="achieved_target_amount">Achieved Amount </label>
                                <input type="text" name="achieved_target_amount" value="<?= (isset($_POST['achieved_target_amount']) ? $_POST['achieved_target_amount'] : $target ? $target->achieved_target_amount : '' ) ;?>" class="form-control" id="achieved_target_amount">

                            </div>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" name="submit" class="btn btn-default btn btn-primary" style="margin-top: 25px;">Update</button>
                        </div>					
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</main>

<script type="text/javascript">
    $(document).ready(function (argument) {
        // body...
        $('select').select2({placeholder: "<?='Select ';?>"});
    });
    
</script>

