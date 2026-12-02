<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Companies</li>
                </ul>
<main class="app-content">
    <?= form_open('customer/customer_actions', 'id="action-form"') ?>
    <div class="app-title">
        
    </div>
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
                    <table style="width:100%" class="table datatable" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th>Company Name</th>
                            <th>GST Number</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>state</th>
                            <th>Status</th>
                            <th style="text-align: center">Actions </th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($company){$i=1;foreach ($company as $key){?>
                            <tr>
                                <td style="word-break: break-all;"
><?= $key->company_name;?></td>
                                <td><?= $key->gst_number;?></td>
                                <td><?= $key->email;?></td>
                                <td><?= $key->mobile;?></td>
                                <td style="word-break: break-all;"><?= $key->address;?></td>
                                <td><?= $key->state;?></td>
                                <td><?= $key->status;?></td>
                                <td align="center">
                                    <a class="btn btn-xs btn-primary" style="font-size: 14px;"  id="modalLink" href="<?php echo base_url();?>company/edit/<?= $key->id;?>"  title="Edit"><i class="fa fa-edit"></i></a>
                                    &nbsp;<a class="btn btn-danger" style="padding:2px 8px;"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>company/delete/<?= $key->id;?>" title="Delete"><i class="fa fa-close"></i></a>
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


