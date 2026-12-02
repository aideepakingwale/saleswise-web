<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active"> Assigned Invoices information</li>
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
            <div class="scroll">
                <div class="table-responsive">
                    <table class="table datatable table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th width="10px;">Sr</th>
                            <th>Assigned Date</th>
                            <th>Delivery Person</th>
                            <th>Invoice</th>
                           <th style="text-align: center;width:10px;">Actions <a class="btn btn-xs btn-primary " style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?>margin-left: 10px" href="<?php echo base_url();?>delivery_person/addInvoicesTO" ><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($invoices_data){$i=1;foreach ($invoices_data as $key){?>
                            <tr>
                                <td><?= $i;?></td>
                                <td><?= date('d-m-Y H:i:s',strtotime($key->date));?></td>
                                <td><?= $key->fname.' '.$key->lname;?></td>
                                <td><?= $key->invoice_number;?></td>
                                <td align="center">
                                    <a class="btn btn-danger" style="padding:2px 8px;"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>delivery_person/delete_assigned_invoice/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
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






