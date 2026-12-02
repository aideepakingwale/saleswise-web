<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active"> Edit Stock</li>


                </ul>
<main class="app-content">
   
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
            <div class="panel panel-default">
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>marketing/edit_stock" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">
                                <input type="hidden" name="id" value="<?= $stock['id'];?>" class="form-control" id="id">
                                <div class="form-group">
                                    <label class="control-label" for="date">Date <span class="asterisk">*</span></label>
                                      <?= form_input('date', (isset($_POST['date']) ? $_POST['date'] : date('d-m-Y',strtotime($stock['date']))), 'class="form-control" id="date"  placeholder="dd-mm-yyyy" required'); ?>
                                </div>                      
                                <div class="form-group">
                                    <label class="control-label">Salesperson <span class="asterisk">*</span></label>
                                        <?php
                                            $us=array();
                                            if(!empty($salesman)){
                                            foreach ($salesman as $salesperson) {
                                                $us[$salesperson->id] = $salesperson->fname.' '.$salesperson->lname;
                                            }}
                                            echo form_dropdown('salesman', $us, (isset($_POST['salesman']) ? $_POST['salesman'] : $stock ? $stock['salesman_id'] : ''), 'class="form-control" id="unit" required');
                                        ?>

                                </div>  
                            </div>
                            <div class="col-md-5 col-md-offset-1">
                                <div class="form-group">
                                    <label class="control-label">Product <span class="asterisk">*</span></label>
                                        <?php
                                            $us=array();
                                            if(!empty($products)){
                                            foreach ($products as $product) {
                                                $us[$product->id] = $product->name;
                                            }}
                                            echo form_dropdown('product', $us, (isset($_POST['product']) ? $_POST['product'] : $stock ? $stock['product_id'] : ''), 'class="form-control" id="product"');
                                        ?>

                                </div>  
                                <div class="form-group ">
                                <label class="control-label">Quantity</label>
                                <input type="number" class="form-control" value="<?= (isset($_POST['quantity']) ? $_POST['quantity'] :($stock ? $stock['quantity'] : '')) ;?>"  id="quantity" name="quantity">
                            </div> 
                            <div class="modal-footer">
                                <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Stock</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script type="text/javascript">
   
 $(function () {
     $('select').select2({placeholder: "<?='Select';?>"});
    $('#date').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
</script>