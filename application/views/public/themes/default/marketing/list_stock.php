<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active"> List Stock</li>


                </ul>
<main class="app-content">
    <?= form_open('Expense/Expense_actions', 'id="action-form"') ?>
   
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
            <div class="scroll panel-body">
               <div class="table-responsive" >
                    <table class="table datatable table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th width="10px;">Sr</th>
                            <th>Date</th>
                            <th>Salesperson</th>
                            <th>Product</th>
                            <th style="width:15px;">Quantity</th>
                            <th style="text-align: center; width:10px;">Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($stock_data){$i=1;foreach ($stock_data as $key){?>
                            <tr>
                                <td><?= $i;?></td>
                                <td><?= date('d-m-Y',strtotime($key->date));?></td>
                                <td><?= $key->fname.' '.$key->lname;?></td>
                                <td><?= $key->product_name;?></td>
                                <td align="right"><?= $key->quantity;?></td>
                                <td align="center">
                                    <a class="btn btn-xs btn-primary" style="font-size: 14px;"  id="modalLink" href="<?php echo base_url();?>marketing/edit_stock/<?= $key->id;?>"  title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger" style="padding:2px 8px;"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>marketing/delete_stock/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
                                </td>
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


