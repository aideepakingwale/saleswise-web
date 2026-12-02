<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add Plan</li>
                </ul>
<main class="app-content">
    

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <form role="form" class="form-horizontal" data-toggle="validator" method="post" action="<?php echo base_url();?>plan/edit">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">
                                <input type="hidden" name="id" value="<?= $plan['id'];?>" class="form-control" id="id">

                                <div class="form-group ">
                                    <label class="control-label">Name<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="name" id="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :($plan ? $plan['name'] : '')) ;?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="customer">Number Of Customer <span class="asterisk">*</span></label>
                                        <input type="number" name="customer" value="<?= (isset($_POST['customer']) ? $_POST['customer'] :($plan ? $plan['no_of_customer'] : '')) ;?>" class="form-control" id="customer" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="users">Number Of Users <span class="asterisk">*</span></label>
                                        <input type="number" name="users" value="<?= (isset($_POST['users']) ? $_POST['users'] :($plan ? $plan['no_of_users'] : '')) ;?>" class="form-control" id="users" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="products">Number Of Products <span class="asterisk">*</span></label>
                                        <input type="number" name="products" value="<?= (isset($_POST['products']) ? $_POST['products'] :($plan ? $plan['no_of_products'] : '')) ;?>" class="form-control" id="products" required>
                                </div> 
                            </div>
                            <div class="col-md-5 col-md-offset-1">
                                <div class="form-group">
                                    <label class="control-label" for="area">Number Of Bits/Areas <span class="asterisk">*</span></label>
                                        <input type="number" name="area" value="<?= (isset($_POST['area']) ? $_POST['area'] :($plan ? $plan['no_of_areas'] : '')) ;?>" class="form-control" id="area" required>
                                </div>                       
                                <div class="form-group">
                                    <label class="control-label" for="cost">Price <span class="asterisk">*</span></label>
                                        <input type="text" name="cost" value="<?= (isset($_POST['cost']) ? $_POST['cost'] :($plan ? $plan['cost'] : '')) ;?>" class="form-control" id="cost" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label" for="status">Status : </label>
                                        <input type="radio" value="inactive" name="status" class="radio-inline" <?php if($plan['status']=='inactive'){ echo 'checked';}?>> Inactive
                                        <input type="radio" value="active" name="status" class="radio-inline" <?php if($plan['status']=='active'){ echo 'checked';}?>> Active
                                </div>                  
                            </div>
                        </div>
                        <div class="modal-footer">
					       <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Plan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>


