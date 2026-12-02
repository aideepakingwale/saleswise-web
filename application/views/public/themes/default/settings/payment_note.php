<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style type="text/css">
    @media print {
        #myModal .modal-content {
            display: none !important;
        }
    }
    
</style>
<script type="text/javascript">
    function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
 
 $(document).click(function(event) {
  
  if (!$(event.target).closest(".note").length) {
    
   location.reload();
  }
});
</script>
<!-- <div class="modal-dialog modal-lg no-modal-header">
    <div class="modal-content"> -->
        <div class="row">
             <div class="col-xs-8 col-xs-offset-1" >
                <?php if(!empty($biller)){?>
                <img src="<?php echo base_url();?>assets/company_logo/logo/<?php echo $biller->logo ?>" alt="logo">
                <?php }?>
             </div>
         <div class="col-xs-2" >
                <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-top:15px; margin-right:15px;" onclick="printDiv('mypaymentnotediv')">
                <i class="fa fa-print"></i> Print
            </button>
        </div>
    </div>
        <div class="modal-body print" id="mypaymentnotediv">
            <!--  <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i></button>  -->
            <div class="clearfix"></div>
            <div class="row padding10">
                <div class="col-xs-5">
                    <?php echo "To"; ?>:<br/>
                    <?php if(!empty($customer)){?>
                    <h4 class=""><?= $customer['business_name'] ? $customer['business_name'] : $customer['name']; ?></h4>
                    <?= $customer['business_name'] ? "" : "Attn: " . $customer['name'] ?>
                    <?php
                    echo $customer['address'] . "<br />" . $customer['city'] . " " . $customer['postal_code'] . " " . $state ;
                   
                    echo "<br/>Tel" . ": " . $customer['phone'] . "<br />" . "Email" . ": " . $customer['email'];
                    ?>
                    <?php }?>

                </div>
                <div class="col-xs-5">
                    <?php echo "From"; ?>:<br/>
                    <?php if(!empty($biller)){?>
                    <h4 class=""><?= $biller->company_name != '-' ? $biller->company_name : $biller->name; ?></h4>
                    <?= $biller->company_name ? "" : "Attn: " . $biller->name ?>
                    <?php
                    echo $biller->address . "<br />" . $biller->city . " " . $biller->state ;
                    echo "<br/>Tel" . ": " . $biller->mobile . "<br />" . "Email" . ": " . $biller->email;
                    ?>
                    <?php }?>
                    <div class="clearfix"></div>
                </div>
               

            </div>
            <hr>
            <div class="row">
                <div class="col-sm-12">
                    <p style="font-weight:bold;">Date: <?= $payment ? date('d-m-Y H:i',strtotime($payment->date)) : '' ?></p>
                    <p style="font-weight:bold;">Payment Refrence: <?= $payment ? $payment->reference_no : '' ?></p>
                    <p style="font-weight:bold;">Invoice Number: <?= $inv ? $inv->invoice_number :'' ?></p>
                </div>
            </div>
            <div class="well">
                <table class="table table-borderless" style="margin-bottom:0;">
                    <tbody>
                    <tr>
                        <td>
                            <strong><?= $payment->type == 'returned' ? "Payment returned" : "Payment received"; ?></strong>
                        </td>

                        <td class="text-right">
                            <strong class="text-right"><?php echo number_format($payment->amount, 2, '.', ''); ?></strong>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Paid By</strong></td>
                        <td class="text-right"><strong class="text-right"><?php echo $payment->paid_by;
                                if ($payment->paid_by == 'gift_card' || $payment->paid_by == 'Credit Card' || $payment->paid_by == 'ppp' || $payment->paid_by == 'stripe' || $payment->paid_by == 'authorize') {
                                    echo ' (' . substr($payment->cc_no, -4) . ')';
                                } elseif ($payment->paid_by == 'Cheque') {
                                    echo ' (' . $payment->cheque_no . ')';
                                }
                                ?></strong></td>
                    </tr>
                    <?php if ($payment->paid_by == 'Credit Card' || $payment->paid_by == 'ppp' || $payment->paid_by == 'stripe' || $payment->paid_by == 'authorize') { ?>
                    <tr>
                        <td>
                            <strong>Name</strong>
                        </td>
                        <td class="text-right">
                            <strong class="text-right"><?= $payment->cc_holder; ?></strong>
                        </td>
                    </tr>
                    <?php } ?>
                    <?php if ($payment->paid_by == 'ppp' || $payment->paid_by == 'stripe' || $payment->paid_by == 'authorize') { ?>
                    <tr>
                        <td>
                            <strong><?= lang("transaction_id"); ?></strong>
                        </td>
                        <td class="text-right">
                            <strong class="text-right"><?= $payment->transaction_id; ?></strong>
                        </td>
                    </tr>
                    <?php } ?>
                    <tr>
                        <td colspan="2"><?= html_entity_decode($payment->note); ?></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div style="clear: both;"></div>
            <div class="row">
                <div class="col-sm-4 pull-left">
                    <p>&nbsp;</p>

                    <p>&nbsp;</p>

                    <p>&nbsp;</p>

                    <p style="border-bottom: 1px solid #666;">&nbsp;</p>

                    <p>Stamp & Signature</p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <p style="font-weight:bold;"><?= (!empty($biller)) ? $biller->payment_footer : '' ?></p>
                    
                </div>
            </div>
            <div class="clearfix"></div>
        </div>

   <!--  </div>
</div> -->