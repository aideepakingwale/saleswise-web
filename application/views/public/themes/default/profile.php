
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> Profile</h1>
            <p>Please fill in the information below. The field labels marked with * are required input fields.</p>
        </div>
        <ul class="app-breadcrumb breadcrumb side">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>

        </ul>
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
            <div class="tile">
                <form class=" form-validate form-horizontal" method="post" action="<?php echo base_url();?>profile/update">
                    <div class="form-group row">
                        <label class="control-label col-md-3">Company Name</label>
                        <div class="col-md-4">
                            <input class="form-control" type="text" name="cname" id="cname" value="<?=$profile->company_name;?>" placeholder="Company Name" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">First Name</label>
                        <div class="col-md-4">
                            <input class="form-control" type="text" name="fname" id="fname"  value="<?=$profile->fname;?>" placeholder="First Name" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Last Name</label>
                        <div class="col-md-4">
                            <input class="form-control" type="text" name="lname" id="lname"  value="<?=$profile->lname;?>" placeholder="Last Name" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">User Name</label>
                        <div class="col-md-4">
                            <input class="form-control" type="text" name="username" id="username"  value="<?=$profile->username;?>" placeholder="User Name" required readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="control-label col-md-3">Email</label>
                        <div class="col-md-4">
                            <input class="form-control " type="email" name="email" id="email"  value="<?=$profile->email;?>" placeholder="Email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Mobile</label>
                        <div class="col-md-4">
                            <input class="form-control" type="number" name="mobile" id="mobile"  value="<?=$profile->mobile;?>" placeholder="Mobile">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">Address</label>
                        <div class="col-md-4">
                            <textarea class="form-control" rows="4" name="address" id="address" placeholder="Address" required><?=$profile->address;?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="control-label col-md-3">city</label>
                        <div class="col-md-4">
                            <input class="form-control" type="text" name="city" id="city"  value="<?=$profile->city;?>" placeholder="City">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="control-label col-md-3">State</label>
                        <div class="col-md-4">
                            <input class="form-control" type="text" name="state" id="state"  value="<?=$profile->state;?>" placeholder="State">
                        </div>
                    </div>

                    <div class="tile-footer">
                        <div class="row">
                            <div class="col-md-8 col-md-offset-3">
                                <button class="btn btn-primary" type="submit" name="submit" ><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>&nbsp;&nbsp;
                            </div>
                        </div>
                    </div>
                </form>

            </div>

        </div>
    </div>

</main>

