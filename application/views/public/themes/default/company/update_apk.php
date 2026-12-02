<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active"> Update APK Link</li>


                </ul>
<main class="app-content">
    
    <div class="row">
        <div class="col-md-12">
           <div class="panel panel-default"> 
                <form role="form" class="form-horizontal" data-toggle="validator" method="post" action="<?php echo base_url();?>company/update_apk">
                    <div class="panel-body">  
                        <div class="row">
                            <div class="col-md-12">
                                <?php if (isset($_SESSION['success'])) { ?>
                                <div class="alert alert-success alert-dismissable">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <?php echo $_SESSION['success']; ?>.
                                </div>
                                    <?php unset($_SESSION['success']);
                                    } ?>
                                    <?php if (isset($_SESSION['error'])) { ?>
                                <div class="alert alert-danger alert-dismissable">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <?php echo $_SESSION['error']; ?>.
                                </div>
                                <?php unset($_SESSION['error']);
                                    } ?>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group ">
                                    <label class="control-label">APK Link<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="apk_link" id="apk_link" value="<?= (isset($_POST['apk_link']) ? $_POST['apk_link'] :  $link ? $link->apk_link : '') ;?>" placeholder="" required>
                                </div>
                                
                            </div>
			            </div>
                    </div>
                    <div class="modal-footer">
					   <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
