
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- <div class="modal-dialog">
    <div class="modal-content"> -->
        <div class="modal-header">
             <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Add Payment</h4>
           
            
        </div>
        
        <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>settings/add_payment11/<?php echo $inv->id?>" enctype="multipart/form-data">
        <div class="modal-body">
            <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="control-label" for="date">Date </label>
                            <?= form_input('date', (isset($_POST['date']) ? $_POST['date'] : date("d-m-Y H:i")), 'class="form-control datetime" id="date" required="required"'); ?>
                        </div>
                    </div>
               
                <div class="col-sm-6">
                    <div class="form-group">
                        <label class="control-label" for="reference_no">Reference No </label>
                        <?= form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : ''), 'class="form-control tip" id="reference_no"'); ?>
                    </div>
                </div>

                <input type="hidden" value="<?php echo $inv->id; ?>" name="sale_id"/>
            </div>
            <div class="clearfix"></div>
            <div id="payments">

                <div class="well well-sm well_1">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="payment">
                                    <div class="form-group">
                                        <label class="control-label" for="amount">Amount </label>
                                        <input name="amount-paid" type="text" id="amount_1"

                                               value="<?= (number_format((float)$inv->grand_total - $inv->paid, 2, '.', '')); ?>"
                                               class="pa form-control kb-pad amount" required="required"/>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label" for="paid_by">Paying By</label>
                                    <select name="paid_by" id="paid_by_1" class="form-control paid_by" required="required">
                                        <option value="Cash">Cash</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Other">Other</option>
                                        
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="clearfix"></div>
                        <div class="form-group gc" style="display: none;">
                            <label class="control-label" for="gift_card_no">Gift Card No </label>
                            <input name="gift_card_no" type="text" id="gift_card_no" class="pa form-control kb-pad"/>

                            <div id="gc_details"></div>
                        </div>
                        <div class="pcc_1" style="display:none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input name="pcc_no" type="text" id="pcc_no_1" class="form-control"
                                               placeholder="Credit Card No"/>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">

                                        <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control"
                                               placeholder="Holder Name"/>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <select name="pcc_type" id="pcc_type_1" class="form-control pcc_type"
                                                placeholder="card type">
                                            <option value="Visa">Visa</option>
                                            <option value="MasterCard">MasterCard</option>
                                            <option value="Amex">Amex</option>
                                            <option value="Discover">Discover</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input name="pcc_month" type="text" id="pcc_month_1" class="form-control"
                                               placeholder="month"/>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">

                                        <input name="pcc_year" type="text" id="pcc_year_1" class="form-control"
                                               placeholder="Year"/>
                                    </div>
                                </div>
                
                            </div>
                        </div>
                        <div class="pcheque_1" style="display:none;">
                            <div class="form-group">
                                 <label class="control-label" for="cheque_no_1">Cheque No </label>
                                <input name="cheque_no" type="text" id="cheque_no_1" class="form-control cheque_no"/>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>

            </div>

            <div class="form-group">
                <label class="control-label" for="name">Attachment </label>
                        <input type="file" name="userfile" id="userfile" data-show-upload="false" data-show-preview="false" class="form-control file" >
            </div>

            <div class="form-group">
                <label class="control-label" for="note">Note </label>
                <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'class="form-control" id="note" style="height:70px;"'); ?>
            </div>

        </div>
        <div class="modal-footer">
            <?php echo form_submit('add_payment', "Add Payment", 'class="btn btn-primary"'); ?>
       <!--  </div>
    </div> -->
    <?php echo form_close(); ?>
</div>

<script type="text/javascript" charset="UTF-8">
    $(document).ready(function () {          
        $(document).on('change', '.paid_by', function () {
            var p_val = $(this).val();
            $('#rpaidby').val(p_val);
            if (p_val == 'Cash') {
                $('.pcheque_1').hide();
                $('.pcc_1').hide();
                $('.pcash_1').show();
                $('#amount_1').focus();
            } else if (p_val == 'Credit Card') {
                $('.pcheque_1').hide();
                $('.pcash_1').hide();
                $('.pcc_1').show();
                $('#pcc_no_1').focus();
            } else if (p_val == 'Cheque') {
                $('.pcc_1').hide();
                $('.pcash_1').hide();
                $('.pcheque_1').show();
                $('#cheque_no_1').focus();
            } else {
                $('.pcheque_1').hide();
                $('.pcc_1').hide();
                $('.pcash_1').hide();
            }
            if (p_val == 'gift_card') {
                $('.gc').show();
                $('#gift_card_no').focus();
            } else {
                $('.gc').hide();
            }
        });
        $('#pcc_no_1').change(function (e) {
            var pcc_no = $(this).val();
            localStorage.setItem('pcc_no_1', pcc_no);
            var CardType = null;
            var ccn1 = pcc_no.charAt(0);
            if (ccn1 == 4)
                CardType = 'Visa';
            else if (ccn1 == 5)
                CardType = 'MasterCard';
            else if (ccn1 == 3)
                CardType = 'Amex';
            else if (ccn1 == 6)
                CardType = 'Discover';
            else
                CardType = 'Visa';

            $('#pcc_type_1').select2("val", CardType);
        });

    });
</script>
