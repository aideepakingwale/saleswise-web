<main class="app-content">
    <?= form_open('Expense/Expense_actions', 'id="action-form"') ?>
    <ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Marketing/Free Sample Material</li>


                </ul>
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
            <div class="panel-body scroll">
                 <div class="table-responsive" >
                    <table class="table datatable table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th width="10px;">Sr</th>
                            <th>Name</th>
                            <th>Unit</th>
                            <th>Category</th>
                            <th style="text-align: center; width:10px;">Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($products){$i=1;foreach ($products as $key){?>
                            <tr>
                                <td><?= $i;?></td>
                                <td><?= $key->name;?></td>
                                <td><?= $key->unit_name;?></td>
                                <td><?= $key->category;?></td>
                                <td align="center">
                                    <a class="btn btn-xs btn-primary" style="font-size: 14px;"  id="modalLink" href="<?php echo base_url();?>marketing/edit/<?= $key->id;?>"  title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger" style="padding:2px 8px;"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>marketing/delete/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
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


