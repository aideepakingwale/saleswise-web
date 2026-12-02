<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add Expense Category</li>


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
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>expense/add">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">                      
                               <div class="form-group ">
                                    <label class="control-label">Category Code<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="code" id="code" value="<?= (isset($_POST['code']) ? $_POST['code'] :  '') ;?>" placeholder="Expense category code" required>
                                </div>                             
                            </div>
                            <div class="col-md-5 col-md-offset-1">                      
                               <div class="form-group ">
                                    <label class="control-label">Category Name<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="name" id="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :  '') ;?>" placeholder="Expense category name" required>
                                </div>   
                            </div>
			            </div>
                    </div>
                    <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
