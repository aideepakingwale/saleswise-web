<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Plans</li>
                </ul>
<main class="app-content">
    <?= form_open('customer/customer_actions', 'id="action-form"') ?>
    <!--<div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Plan Information</h1>
        </div>
    </div>-->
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
          
                <div class="table-responsive">
                    <table class="table datatable" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th>Name</th>
                            <th>Customer</th>
                            <th>Users</th>
                            <th>Products</th>
                            <th>Bits</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th style="text-align: center; width:10px;">Actions <a class="btn btn-xs btn-primary " style="margin-left: 10px;font-size: 14px;" href='<?php echo base_url();?>plan/add'><i class="fa fa-plus-circle"></i></a></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($plans){$i=1;foreach ($plans as $key){?>
                            <tr>
                                <td><?= $key->name;?></td>
                                <td align="right"><?= $key->no_of_customer;?></td>
                                <td align="right"><?= $key->no_of_users;?></td>
                                <td align="right"><?= $key->no_of_products;?></td>
                                <td align="right"><?= $key->no_of_areas;?></td>
                                <td><?= $key->status;?></td>
                                <td align="right"><?= $key->cost;?></td>
                                <td align="center">
                                    <a class="btn btn-xs btn-primary" style="font-size: 14px;"  id="modalLink" href="<?php echo base_url();?>plan/edit/<?= $key->id;?>"  title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger" style="padding:2px 8px;"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>plan/delete/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
                                </td>
                            </tr>
                            <?php $i++;} }?>
                        </tbody>
                    </table>
                </div>
           
        </div>
    </div>

    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('submit', 'submit', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
</main>


