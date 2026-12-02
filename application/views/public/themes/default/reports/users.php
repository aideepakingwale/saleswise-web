 <?= form_open('customer/customer_actions', 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Users Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i></a></li>
                </ul> 
<main class="app-content">
   
    
    <div class="row panel-body">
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
                  <div class="table-responsive" >
                   <table class="table datatable table-bordered table-hover table-striped" id="sampleTable">
                        <thead>
                        <tr align="center">
                            <th>Name</th>
                            <th>Surname</th>
                            <th>Mobile</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Status</th>
                            <!-- <th>Action</th> -->
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($users){$i=1;foreach ($users as $key){?>
                            <tr>
                                <td><?= $key->fname;?></td>
                                <td><?= $key->lname;?></td>
                                <td><?= $key->mobile;?></td>
                                <td><?= $key->email;?></td>
                                <td><?= $key->usertype;?></td>
                                <td><?= $key->status;?></td>
                                <!-- <td align="center">
                                    <a class="btn btn-xs btn-primary" title="View Report"  href=" <?php echo base_url();?>reports/staff_report/<?= $key->id;?>"><span class='label label-primary'>View Report</span></a> -->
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
<script type="text/javascript">
    $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=base_url('reports/staffReportXls')?>";
            return false;
        });
</script>


