<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Company Settings</li>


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
            <div class="panel panel-default">
                 <form role="form" class="form-validate" method="post" action="<?php echo base_url();?>company_settings/updateInvoicePrefix" data-toggle="validator" enctype="multipart/form-data"> 
                    <div class="row">
                        <div class="col-md-12">
                            <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group ">
                                <label for="exampleInputEmail1">Invoice Prefix<span class="asterisk">*</span></label>
                                <input type="text" class="form-control editor" id="invoice_prefix" name="invoice_prefix" placeholder="Invoice Prefix" value="<?= (isset($company['invoice_prefix']) ? $company['invoice_prefix'] :  '') ;?>" required="required">
                            </div>
                            <div class="form-group">
                                    <label class="control-label" for="payment_footer">Payment Receipt Footer <span class="asterisk">*</span></label>
                                        <textarea type="text" name="payment_footer" class="form-control editor" id="payment_footer" required="required"><?= (isset($company['payment_footer']) ? $company['payment_footer'] :  '') ;?></textarea>
                                </div>

                        </div>
                        <div class="col-md-5 col-md-offset-1">  
                        <div class="form-group">
                            <label class="control-label" for="logo">Company Logo <span style="color: #428BCA;">(Max. file size 1024KB.)</span></label>
                                <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >
                        </div>                    
                        <div class="form-group">
                            <label class="control-label" for="invoice_footer">Invoice Footer <span class="asterisk">*</span></label>
                                <textarea type="text" name="invoice_footer" class="form-control editor" id="invoice_footer" required ><?= (isset($company['invoice_footer']) ? $company['invoice_footer'] :  '') ;?></textarea>
                        </div>

                        

                         
                        </div>
                         
                    </div>

                    <div class="row" style="margin-top:9px;margin-left:-10px;">
                        <div class="col-md-6" >
                         <div class="form-group">
                                            
                                            <div class="col-md-4">
                                                <label class="control-label" for="log_out_time">Route Stop Time</label>
                                                <div class="input-group bootstrap-timepicker">

                                                    <input type="text" name="log_out_time" id="log_out_time" class="form-control"/>
                                                    <span class="input-group-addon"><span class="glyphicon glyphicon-time"></span></span>
                                                </div>
                                            </div>
                        </div>
                        </div>

                    </div>

                    
                       
                   

                    <div class="row" style="margin-top: 33px;margin-bottom: 30px;margin-left:10px;">
                        <button class="btn btn-primary" type="submit" onclick="return validation();">SAVE</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script type="text/javascript" src="<?php echo base_url(); ?>/assets/js/tinymce/jquery.tinymce.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>/assets/js/tinymce/tinymce.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>/assets/js/tinymce.min.js"></script>
<script type="text/javascript">
   
    tinymce.init({
        selector: "textarea.editor",
        plugins: ["image code advlist autolink lists link image charmap print preview anchor",
            "searchreplace visualblocks code fullscreen",
            "insertdatetime media table contextmenu paste"
        ],
        toolbar: 'undo redo | link image | code insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent',


        // enable title field in the Image dialog
        image_title: true,
        // enable automatic uploads of images represented by blob or data URIs
        automatic_uploads: true,
        // URL of our upload handler (for more details check: https://www.tinymce.com/docs/configure/file-image-upload/#images_upload_url)
        // images_upload_url: 'postAcceptor.php',
        // here we add custom filepicker only to Image dialog
        file_picker_types: 'image',
        // and here's our custom image picker
        file_picker_callback: function(cb, value, meta) {
            var input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');

            // Note: In modern browsers input[type="file"] is functional without
            // even adding it to the DOM, but that might not be the case in some older
            // or quirky browsers like IE, so you might want to add it to the DOM
            // just in case, and visually hide it. And do not forget do remove it
            // once you do not need it anymore.

            input.onchange = function() {
                var file = this.files[0];

                var reader = new FileReader();
                reader.onload = function () {
                    // Note: Now we need to register the blob in TinyMCEs image blob
                    // registry. In the next release this part hopefully won't be
                    // necessary, as we are looking to handle it internally.
                    var id = 'blobid' + (new Date()).getTime();
                    var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                    var base64 = reader.result.split(',')[1];
                    var blobInfo = blobCache.create(id, file, base64);
                    blobCache.add(blobInfo);

                    // call the callback and populate the Title field with the file name
                    cb(blobInfo.blobUri(), { title: file.name });
                };
                reader.readAsDataURL(file);
            };

            input.click();
        }
    });

   $(document).ready(function (argument) {
       // body...
        $('select').select2({placeholder: "<?='Select';?>"});

        
        $('#log_out_time').timepicker({defaultTime: '<?= (isset($company['log_out_time']) ? $company['log_out_time'] :  '11:00 PM') ;?>'});
   });
    </script>
