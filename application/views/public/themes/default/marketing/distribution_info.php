<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Distribution Information</li>


                </ul>
<main class="app-content">
    <?= form_open('customer/customer_actions', 'id="action-form"') ?>
    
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
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table datatable table-bordered table-hover table-striped" id="sampleTable" style="width:100%">
                        <thead>
                        <tr align="center">
                            <th>Date</th>
                            <th>Salesperson</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Customer</th> 
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($distribution){$i=1;foreach ($distribution as $key){?>
                            <tr>
                                <td><?= date('d-m-Y',strtotime($key->date));?></td>
                                <td><?= $key->fname.' '.$key->lname;?></td>
                                <td><?= $key->name;?></td>
                                <td align="right"><?= $key->quantity;?></td>
                                <td><?= $key->business_name;?></td>
                               
                            </tr>
                            <?php $i++;} }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('submit', 'submit', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
</main>



