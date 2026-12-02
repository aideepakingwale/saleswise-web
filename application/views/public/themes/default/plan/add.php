<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add Plan</li>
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
                <form role="form" class="form-horizontal" data-toggle="validator" method="post" action="<?php echo base_url();?>plan/add">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group ">
                                    <label class="control-label" for="name">Name<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="name" id="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :  '') ;?>" placeholder=" Name Of Plan" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="customer">Number Of Customer <span class="asterisk">*</span></label>
                                        <input type="number" name="customer" value="<?= (isset($_POST['customer']) ? $_POST['customer'] :  '') ;?>" class="form-control" id="customer" placeholder=" Number Of Customers" required>
                                </div>
                                <div class="form-group">
                                    <label class="control-label" for="users">Number Of Users <span class="asterisk">*</span></label>
                                        <input type="number" name="users" value="<?= (isset($_POST['users']) ? $_POST['users'] :  '') ;?>" class="form-control" id="users" required placeholder=" Number Of Users">
                                </div> 
                                <div class="form-group">
                                    <label class="control-label" for="products">Number Of Products <span class="asterisk">*</span></label>
                                        <input type="number" name="products" value="<?= (isset($_POST['products']) ? $_POST['products'] :  '') ;?>" class="form-control" id="products" required placeholder=" Number Of Products">
                                </div>                               
                            </div>
                            <div class="col-md-5 col-md-offset-1">
                                <div class="form-group">
                                    <label class="control-label" for="area">Number Of Bits/Areas <span class="asterisk">*</span></label>
                                        <input type="number" name="area" value="<?= (isset($_POST['area']) ? $_POST['area'] :  '') ;?>" class="form-control" id="area" required placeholder=" Number Of Areas">
                                </div>                    
                                <div class="form-group">
                                    <label class="control-label" for="cost">Price <span class="asterisk">*</span></label>
                                        <input type="text" name="cost" value="<?= (isset($_POST['cost']) ? $_POST['cost'] :  '') ;?>" class="form-control" id="cost" placeholder=" Price" required>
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
					   <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
