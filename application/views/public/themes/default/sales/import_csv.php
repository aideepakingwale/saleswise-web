<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i>Add Sales Person by CSV</h1>
        </div>

    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <?php
                $attrib = array('class' => 'form-horizontal', 'data-toggle' => 'validator', 'role' => 'form');
                echo form_open_multipart("sales_person/import_csv", $attrib)
                ?>
                <div class="row">
                    <div class="col-md-12">

                        <div class="well well-small">

                            <span class="text-warning">The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span><br/>
                            <span>The correct column order is The first line in downloaded csv file should remain as it is. Please do not change the order of columns.</span><br/><a href="<?php echo base_url(); ?>assets/csv/sample_sales_person.csv"
                                                                                                                                                                                     class="btn btn-primary pull-right"><i
                                    class="fa fa-download"></i> Download Sample File</a>
                            <span>The correct column order is <b>(FIRST NAME, LAST NAME, MOBILE, EMAIL, ADDRESS, CITY, STATE, AADHAR NO, PAN NO)</b> & you must follow this.</span><br/>
                            <span>Please make sure the csv file is UTF-8 encoded and not saved with byte order mark (BOM).</span><br/>
                            <span>The images should be uploaded in <b>uploads</b> folder.</span><br/>



                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="csv_file">Upload File<span class="asterisk"> *</span></label>
                                <input type="file" data-browse-label="Browse" name="userfile" class="form-control file" data-show-upload="false" data-show-preview="false" id="csv_file" required="required"/>
                            </div>

                            <div class="form-group">
                                <?php echo form_submit('import', 'Import', 'class="btn btn-primary"'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?= form_close(); ?>
            </div>
        </div>
    </div>

</main>