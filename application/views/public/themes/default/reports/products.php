<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('product')) {
    $v .= "&product=" . $this->input->post('product');
}
if ($this->input->post('category')) {
    $v .= "&category=" . $this->input->post('category');
}
if ($this->input->post('brand')) {
    $v .= "&brand=" . $this->input->post('brand');
}
if ($this->input->post('subcategory')) {
    $v .= "&subcategory=" . $this->input->post('subcategory');
}
if ($this->input->post('start_date')) {
    $v .= "&start_date=" . $this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v .= "&end_date=" . $this->input->post('end_date');
}
?>
 <script>
    $(document).ready(function () {
        function is_date(d) {
        if (d == '0000-00-00 00:00:00') {
            return '<div class="text-center"><span class="row_status ">---</span></div>';
        } else{
            var s= d.split(' ');
            var p=s[0].split('-');
            var q=s[1].split(':');
            return '<div class="text-left"><span class="row_status ">'+p[2]+'-'+p[1]+'-'+p[0]+' '+q[0]+':'+q[1]+':'+q[2]+'</span></div>';
        }
    }

     Number.prototype.toFixedDown = function(digits) {
        var re = new RegExp("(\\d+\\.\\d{" + digits + "})(\\d)"),
        m = this.toString().match(re);
        return m ? parseFloat(m[1]) : this.valueOf();
    };

        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[2, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('reports/getProductsReport/?v=1'.$v) ?>',
        'fnServerData': function (sSource, aoData, fnCallback) {
            aoData.push({
                "name": "<?= $this->security->get_csrf_token_name() ?>",
                "value": "<?= $this->security->get_csrf_hash() ?>"
            });
            $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            }, 
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                var oSettings = oTable.fnSettings();
                nRow.id = aData[0];
                nRow.className = "product_link";
                return nRow;
            },
            "aoColumns": [
           null,null,{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}},{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}}/*,null,{"mRender":function (data, type, full) {return data.toString().match(/\d+(\.\d{1,2})?/g)[0];}}*/
            ], 'columnDefs': [
                {
                    "targets": 3,
                    "className": "text-right",
                },
                {
                    "targets": 2,
                    "className": "text-right",
                },
                /*{
                    "targets": 5,
                    "className": "text-right",
                }*/],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                    var gtotal = 0, totalPrice= 0, totalQty = 0;
                 if(aiDisplay.length>0)
                 {
                     for (var i = 0; i < aiDisplay.length; i++) {
                    totalPrice += parseFloat(aaData[aiDisplay[i]][2]);
                    totalQty += parseFloat(aaData[aiDisplay[i]][3]);
                    //gtotal += parseFloat(aaData[aiDisplay[i]][5]);
                }

                 }   
               
                var nCells = nRow.getElementsByTagName('th');
                nCells[2].innerHTML = totalPrice.toFixedDown(2);
                nCells[3].innerHTML = totalQty.toFixedDown(2);
                //nCells[5].innerHTML = gtotal.toFixedDown(2);
                
            }


        });

        $('#category').on('change', function () {
                var category_id = $(this).val();
                if (category_id) {
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo base_url(); ?>products/getSubCategories',
                       data: 'category_id=' + category_id,
                        dataType: "text",
                        success: function (data) {

                            $('#subcategory').html('<option value="">Select Category</option>');

                            var JSONObject = JSON.parse(data);
                            if (JSONObject) {
                                for (var key in JSONObject) {
                                    if (JSONObject.hasOwnProperty(key)) {
                                        var option = $('<option />');
                                        option.attr('value', JSONObject[key]["id"]).text(JSONObject[key]["text"]);
                                        $('#subcategory').append(option);
                                    }
                                }
                            } else {
                                $('#subcategory').html('<option value="">No Subcategory</option>');
                            }
                        }
                    });
                } else {
                    $('#subcategory').html('<option value="">Select Category first</option>');

                }
            });
    });

</script> 
<script type="text/javascript">
    
      
</script>
<?= form_open('reports/products', 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="#">Home</a></li>                    
                    <li class="active">Product Sale Report</li>
                    <li class="pull-right"><a href="#" id="xls" class="tip" title="Download as XLS">
                    <i class="icon fa fa-file-excel-o"></i></a></li>
                </ul> 
<main class="app-content">
    
   
    <div id="form">
       
            <div class="row panel-body">
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label">Product</label>
                            <?php
                            $pr[""] = 'Select'.' '.'Product';
                            if(!empty($products)){
                            foreach ($products as $products) {
                                $pr[$products->id] =  $products->name ;
                            }}
                            echo form_dropdown('product', $pr, (isset($_POST['product']) ? $_POST['product'] : ""), 'class="form-control" id="product" ');
                            ?>
                    </div>
                </div>
            
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="category">Category</label>
                        <?php
                        $cat[''] = 'select'.' '.'category';
                        if(!empty($categories)){
                                foreach ($categories as $category) {
                                    $cat[$category->id] = $category->name;
                                }}
                                echo form_dropdown('category', $cat, (isset($_POST['category']) ? $_POST['category'] : ''), 'class="form-control select" id="category"  style="width:100%"')
                                ?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="subcategory">Subcategory</label>
                             <select class="form-control" id="subcategory" name="subcategory">

                                </select>
                    </div>
                </div>       
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="brand">Brand</label>
                <?php 
                                $bt[''] = 'select'.' '.'brand';
                                if(!empty($brands)){
                                foreach ($brands as $brand) {
                                    $bt[$brand->id] = $brand->name;
                                }}
                                echo form_dropdown('brand', $bt, (isset($_POST['brand']) ? $_POST['brand'] : ''), 'class="form-control select" id="brand"  style="width:100%"')
                                ?> 
                                </div>
                    </div>
                                     
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="start_date">Start Date</label>
                            <?= form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ''), 'class="form-control" id="start_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label class="control-label" for="end_date">End Date</label>
                        <?= form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ''), 'class="form-control" id="end_date"  placeholder="dd-mm-yyyy"'); ?>
                    </div>
                </div>

            </div>
            <div class="row panel-body">
                <div class="col-sm-1">
                    <div class="form-group">
                        <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Submit</button>
                    </div>
                </div>
                <div class="col-sm-1">
                    <div class="form-group">
                        <a href="<?php echo base_url();?>reports/products"><button type="button" name="reset" id="reset" class="btn btn-default btn btn-primary">RESET</button></a>
                    </div>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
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
            <div class=" scroll5">
                <div class="table-responsive" >
                   <table class="display compact table table-bordered table-striped datatable" id="dynamic-table">
               
                   
                        <thead>
                            <tr>
                                <th>Item Code</th>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>TOtal(Qty)</th>
                                <!-- <th>Unit</th>
                                <th>Grand Total</th> -->
                                              
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                               <th>Item Code</th>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>TOtal(Qty)</th>
                                <!-- <th>Unit</th>
                                <th>Grand Total</th> -->
                                                               
                                
                            </tr>
                        </tfoot>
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
   
    $(function () {
    $('select').select2({placeholder: "<?='Select ';?>"});
    $('#start_date').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
     $(function () {
    $('#end_date').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
</script>
<script type="text/javascript">
    $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=base_url('reports/getProductsReport/0/xls/?v=1'.$v)?>";
            return false;
        });
</script>


