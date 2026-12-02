<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Edit Expense Category</li>


                </ul>
<main class="app-content">
    

    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>expense/edit">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">
                                <input type="hidden" name="id" value="<?= $category['id'];?>" class="form-control" id="id">

                                <div class="form-group ">
                                    <label class="control-label">Category Code<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="code" id="code" value="<?= (isset($_POST['code']) ? $_POST['code'] :($category ? $category['code'] : '')) ;?>" required>
                                </div> 
                            </div>
                            <div class="col-md-5 col-md-offset-1">
                                <div class="form-group ">
                                    <label class="control-label">Category Name<span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="name" id="name" value="<?= (isset($_POST['name']) ? $_POST['name'] :($category ? $category['name'] : '')) ;?>" required>
                                </div>
                        </div>
                        <div  class="col-md-6 form-group "  style="margin-top: 10px;">
					       <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Category</button>
                        </div>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
</main>


