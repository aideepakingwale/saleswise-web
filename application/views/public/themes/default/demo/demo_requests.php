<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Demo Requests</li>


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
            <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
       
            <div class=" <?php if($_SESSION['usertype']=='super admin')echo "scroll2"; else echo "scroll"; ?>">
               <div class="table-responsive" >
                  <table class="table datatable" id="sampleTable">
                        <thead>
                        <tr>
                            
                            <th  width="10px;">Sr</th>
                            <th>Name</th>
                            <th>Company Name</th>
                            <th>Mobile No</th>
                            <th>Email</th>
                            <th>City</th>
                           
                        </tr>
                        </thead>
                        <tbody>
                        <?php if($demos){$i=1;foreach ($demos as $key){ ?>
                            <tr>
                               
                                <td><?= $i;?></td>
                                <td><?= $key->cname;?></td>
                                <td><?= $key->name;?></td>
                                <td><?= $key->mobile;?></td>
                                <td><?= $key->email;?></td>
                                <td><?= $key->city;?></td>
                                
                            </tr>
                            <?php $i++;} }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
  
</main>

