<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i> To download app copy the following link and send it to salesperson.</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb side">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>

        </ul>
    </div>
    <div class="row">
        <div class="col-md-12">
            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger alert-dismissable">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <?php echo $_SESSION['error']; ?>.
                </div>
                <?php unset($_SESSION['error']);
            } ?>
            <div class="tile scroll">
                <div class="row">
                    <div class="col-md-12">
                        <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                    </div>
                    <div class="col-lg-8">
                        <div class="form-group ">
                            <label for="link">APK Link </label>
                            <input type="text" class="form-control" id="apk_link" name="apk_link" value="<?= (isset($_POST['apk_link']) ? $_POST['apk_link'] :  $link ? $link->apk_link : '') ;?>" readonly="readonly">
                        </div>                           
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>








