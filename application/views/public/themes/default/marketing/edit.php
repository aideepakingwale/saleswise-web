<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active"> Edit Marketing/Free Sample Prroduct</li>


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
           <div class="panel panel-default">
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>marketing/edit" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning">', '</div>'); ?>
                            </div>
                            <div class="col-md-5">
                                <input type="hidden" name="id" value="<?= $product['id'];?>" class="form-control" id="id">
                                <div class="form-group ">
                                    <label class="control-label">Product Name <span class="asterisk">*</span></label>
                                        <input class="form-control" type="text" name="name" id="name" value="<?= (isset($_POST['name']) ? $_POST['name'] : $product ? $product['name'] : '') ;?>" placeholder="Product name" required>
                                </div>                      
                                <div class="form-group">
                                    <label class="control-label">Unit <span class="asterisk">*</span></label>
                                        <?php
                                            $us=array();
                                            if(!empty($unit)){
                                            foreach ($unit as $unit1) {
                                                $us[$unit1->id] = $unit1->name;
                                            }}
                                            echo form_dropdown('unit', $us, (isset($_POST['unit']) ? $_POST['unit'] : $product ? $product['unit_id'] : ''), 'class="form-control" id="unit" required');
                                        ?>

                                </div>  
                                <div class="form-group">
                                    <label class="control-label">Category <span class="asterisk">*</span></label>
                                        <?php
                                            $cr=array('Marketing'=>'Marketing','Free Sample'=>'Free Sample'); 
                                             echo form_dropdown('category', $cr, (isset($_POST['category']) ? $_POST['category'] : $product ? $product['category'] : ''), 'class="form-control" id="category" required');
                                        ?>

                                </div>  
                                <div class="form-group">
                                    <label class="control-label">Product Image</label>
                                        <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >
                                </div> 
                            </div>
                            <div class="col-md-5 col-md-offset-1">
                                <div class="form-group">
                                    <label class="control-label">Product Details</label>
                                        <textarea name="details" id="details" class="form-control editor" ><?= (isset($product['description']) ? $product['description'] :  '') ;?></textarea>
                                </div> 
                        </div>
                        <div class="modal-footer">
                             <div class="col-md-1">
					       <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Product</button>
                       </div>
                        </div>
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
    });

    </script>


