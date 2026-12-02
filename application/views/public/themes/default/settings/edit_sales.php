<?= form_open('settings/edit_sale/'.$sales->sale_id, 'id="action-form"') ?>
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Edit Sale</li>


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
            <div class="panel-body">
            <div class="col-md-4">
                <div class="form-group">
                    <label class="control-label" for="name">Date <span class="asterisk">*</span></label>
                   <input type="text" name="date" class="form-control" id="sldate" required="required" value="<?= date('d-m-Y');?>" readonly style="background-color: white;">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="control-label" for="name">Customer <span class="asterisk">*</span></label>
                    <input type="hidden" name="slcustomer" class="form-control" id="slcustomer" value="<?= $sales->customer_id;?>" >
                    <input type="text" name="customers" class="form-control" id="customers" value="<?= $sales->customer;?>" required readonly style="background-color: white;">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label class="control-label" for="name">Salespersons<span class="asterisk">*</span></label>
                    <input type="hidden" name="slsalesman" class="form-control" id="slsalesman" value="<?= $sales->biller_id;?>" >
                  <input type="text" name="salesman" class="form-control" id="salesman" value="<?= $sales->fname;?>" required readonly style="background-color: white;">
                </div>
            </div>
        </div>
            <div class="clearfix"></div>
            <div class="panel-body scroll" style="height: 370px;overflow-x: auto;">
                <div class="table-responsive" >
                    <table class="table datatable  table-bordered table-hover table-striped" id="slTable" >
                        <thead>
                            <tr>
                                <th>Product (Code - Name)</th>
                                <th>Net Unit Price</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Discount</th>
                                <th>CGST%</th>
                                <th>CGST Amt</th>
                                <th>SGST%</th>
                                <th>SGST Amt</th>
                                <th>IGST%</th>
                                <th>IGST Amt</th>
                                <th>CESS%</th>
                                <th>CESS Amt</th>
                                <th>Subtotal (INR)</th>
                                <th style="text-align: left">Action <!-- <a class="btn btn-primary" style="margin-left: 5px" href="<?php echo base_url();?>products/add" title="Add Product"><i class="fa fa-plus-circle"></i></a> --></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($salelist){$i=1;foreach ($salelist as $key){?>
                            <tr id="row_<?= $key->product_id?>">
                                <input type="hidden" name="product_id[]" id="product_id_<?= $key->product_id?>" value="<?= $key->product_id?>">
                                <input type="hidden" name="case_size[]" id="case_size_<?= $key->product_id?>" value="<?= $key->case_size?>">
                                <input type="hidden" name="item_tax[]" id="item_tax_<?= $key->product_id?>" value="<?= round($key->item_tax,2);?>" >
                                <input type="hidden" name="tax[]" id="tax" value="<?= $key->tax;?>" >
                                <td><?= $key->product_code.' - '.$key->product_name;?></td>
                                <td id=""><input type="text" name="net_unit_price[]" id="uprice_<?= $key->product_id?>" value="<?= number_format((float)$key->net_unit_price, 2, '.', '')?>" style="width:70px;text-align:right;"></td>
                                <td><input type="text" name="quantity[]" id="qty_<?= $key->product_id?>" value="<?=number_format($key->quantity, 0, '.', '')?>" style="width:40px;text-align:right;"></td>
                                <td><input type="text" name="items_unit[]" id="items_unit_<?= $key->product_id?>" value="<?= $key->items_unit;?>" style="width:50px;background-color: #e9ecef;" readonly></td>
                                <td><input type="text" name="item_discount[]" id="item_discount_<?= $key->product_id?>" value="<?=  number_format((float)$key->item_discount, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;" readonly></td>
                                <td><input type="text" name="cgst_rate[]" id="cgst_rate_<?= $key->product_id?>" value="<?= number_format((float)$key->cgst_rate, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;" readonly></td>
                                <td><input type="text" name="cgst_amt[]" id="cgst_amt_<?= $key->product_id?>" value="<?= number_format((float)$key->cgst_amt, 2, '.', '') ?>" style="width:60px;background-color: #e9ecef;text-align:right;" readonly></td>
                                <td><input type="text" name="sgst_rate[]" id="sgst_rate_<?= $key->product_id?>" value="<?= number_format((float)$key->sgst_rate, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;" readonly></td>
                                <td><input type="text" name="sgst_amt[]" id="sgst_amt_<?= $key->product_id?>" value="<?= number_format((float)$key->sgst_amt, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;" readonly></td>
                                <td><input type="text" name="igst_rate[]" id="igst_rate_<?= $key->product_id?>" value="<?= number_format((float)$key->igst_rate, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;"  readonly></td>
                                <td><input type="text" name="igst_amt[]" id="igst_amt_<?= $key->product_id?>" value="<?= number_format((float)$key->igst_amt, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;"  readonly></td>
                                <td><input type="text" name="cess_rate[]" id="cess_rate_<?= $key->product_id?>" value="<?= number_format((float)$key->cess_rate, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;" readonly></td>
                                <td><input type="text" name="cess_amt[]" id="cess_amt_<?= $key->product_id?>" value="<?= number_format((float)$key->cess_amt, 2, '.', '')?>" style="width:60px;background-color: #e9ecef;text-align:right;" readonly></td>
                                <td><input type="text" name="subtotal[]" id="subtotal_<?= $key->product_id?>" value="<?= number_format((float)$key->subtotal, 2, '.', '')?>" style="width:60px;text-align:right;background-color: #e9ecef;"></td>
                                <td align="left">
                                &nbsp;<a class="btn btn-danger"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>settings/delete_saleitem/<?= $key->id;?>/<?=$key->sale_id ?>" title="Delete"><i class="fa fa-close"></i></a>
                                </td>
                            </tr>
                            <?php $i++;} }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Edit Sale</button>
        </div>
    </div>
    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('submit', 'submit', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
</main>
<script type="text/javascript" language="JavaScript" src="<?php echo base_url();?>assets/js/sales.js"></script>
<script language="javascript">
    $(document).ready(function () {

        $('#delete').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

        $('#excel').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

        $('#pdf').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
            $('#action-form-submit').trigger('click');
        });

    });

    $(document).ready(function () {
        $("#selectall").click(function () {
            $(".checkBoxClass").prop('checked', $(this).prop('checked'));
        });


        $("#add_item").autocomplete({

            source: function (request, response) {
                if (!$('#slcustomer').val()) {
                    $('#add_item').val('').removeClass('ui-autocomplete-loading');
                    alert('<?=lang('select_above');?>');
                    $('#add_item').focus();
                    return false;
                }

                $.ajax({
                    type: 'get',
                    url: "<?php echo base_url(); ?>settings/suggestions",
                    dataType: "json",
                    data: {
                        term: request.term,
                      //  warehouse_id: $("#slwarehouse").val(),
                        customer_id: $("#slcustomer").val()
                    },
                    success: function (data) {
                        $(this).removeClass('ui-autocomplete-loading');
                        response(data);
                       // alert();
                    }
                });
            },
            minLength: 1,
            autoFocus: false,
            delay: 250,
            response: function (event, ui) {
                console.log('hello');
                if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                    alert('<?= lang('no_match_found') ?>', function () {
                        $('#add_item').focus();
                    });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
                else if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
                else if (ui.content.length == 1 && ui.content[0].id == 0) {
                    alert('<?= lang('no_match_found') ?>', function () {
                        $('#add_item').focus();
                    });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');

                }
            },
            select: function (event, ui) {
                event.preventDefault();

                if (ui.item.id !== 0) {
                    var row = add_invoice_item(ui.item);
                    if (row)
                        $(this).val('');
                } else {
                    alert('<?= lang('no_match_found') ?>');
                }
            }
        });
    });
    
    Number.prototype.toFixedDown = function(digits) {
        var re = new RegExp("(\\d+\\.\\d{" + digits + "})(\\d)"),
        m = this.toString().match(re);
        return m ? parseFloat(m[1]) : this.valueOf();
    };

    $('input[type="text"]').change(function(){
     var id = $(this).attr('id');
     var customer_id=$('#slcustomer').val();
     var salesman_id=$('#slsalesman').val();
     var left_text = id.substring(id.indexOf("_")+1, id.length);
     var product_id=$('#product_id_'+left_text).val();
     var qty=$('#qty_'+left_text).val();
     var unit=$('#items_unit_'+left_text).val();
     var discount=$('#item_discount_'+left_text).val();
     var price=$('#uprice_'+left_text).val();
     if(unit == 'unit')
     {
        price = price * 1;
     }
     else if(unit == 'dozen')
     {
         price = price * 12 ;
     }
     else if(unit == 'case')
     {
         var case_size = $('#case_size_'+left_text).val();
         price = price * case_size ;
     }

     $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>settings/getGSTData',
        data: {customer_id : customer_id,salesman_id : salesman_id,product_id : product_id,qty:qty,unit:unit,discount:discount,price:price},
        dataType: "text",
        success: function (data) {
                var JSONObject = JSON.parse(data);
                $('#cgst_amt_'+left_text).val(JSONObject['cgst_amt'].toFixedDown(2));
                $('#sgst_amt_'+left_text).val(JSONObject['sgst_amt'].toFixedDown(2));
                $('#igst_amt_'+left_text).val(JSONObject['igst_amt'].toFixedDown(2));
                $('#cess_amt_'+left_text).val(JSONObject['cess_amt'].toFixedDown(2));
                $('#subtotal_'+left_text).val(JSONObject['subtotal'].toFixedDown(2));
            }
        });
     
    });   
</script>


