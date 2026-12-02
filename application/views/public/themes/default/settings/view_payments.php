<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
 <!-- <div class="modal-dialog modal-lg" style="max-width: 850px;">
    <div class="modal-content">  -->
        <div class="modal-header">
          
            <!-- <?= lang('view_payments').' ('.lang('sale').' '.lang('reference').': '.$inv->reference_no.')'; ?> -->
             <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px; margin-left: 55%;" onclick="printDiv('mypaymentdiv')">
                <i class="fa fa-print"></i> Print
            </button> 
              <h4 class="modal-title" id="myModalLabel">View Payments</h4>
           <!--  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">
                <i class="fa fa-2x">&times;</i>
            </button> -->
        </div>
        <div class="modal-body" id="mypaymentdiv">
            <div class="table-responsive">
                <table id="CompTable" cellpadding="0" cellspacing="0" border="0"
                       class="table table-bordered table-hover table-striped">
                    <thead>
                    <tr>
                        <th style="width:25%;">Date</th>
                        <th style="width:25%;">Reference Number</th>
                        <th style="width:15%;">Amount</th>
                        <th style="width:15%;">Paid By</th>
                        <th style="width:15%;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($payments)) {
                        foreach ($payments as $payment) { ?>
                            <tr class="row<?= $payment->id ?>">
                                <td><?= date('d-m-y H:i',strtotime($payment->date)); ?></td>
                                <td><?= $payment->reference_no; ?></td>
                                <td><?= number_format($payment->amount, 2, '.', '') . ' ' . (($payment->attachment) ? '<a href="' . base_url('welcome/download/' . $payment->attachment) . '"><i class="fa fa-chain"></i></a>' : ''); ?></td>
                                <td><?= $payment->paid_by; ?></td>
                                <td>
                                    <div class="text-center">
                                        <!-- <a href="<?= base_url('sales/payment_note/' . $payment->id) ?>"
                                           data-toggle="modal" data-target="#myModal2"><i class="fa fa-file-text-o"></i></a> -->
                                           <a id="modalLinkNote"  href="#" data-toggle="modal" data-id="<?= $payment->id;?>" data-target="#myModalnote" title="Payment Note"><i class="fa fa-file-text-o"></i></a>
                                        <?php if ($payment->paid_by != 'gift_card') { ?>
                                            <!-- <a href="<?= base_url('sales/email_payment/' . $payment->id) ?>" class="email_payment"><i class="fa fa-envelope"></i></a> -->
                                            <!-- <a href="<?= base_url('settings/edit_payment/' . $payment->id) ?>"
                                               data-toggle="modal" data-target="#myModal2"><i
                                                    class="fa fa-edit"></i></a> -->
                                            <a id="modaledit"  href="#" data-toggle="modal" data-id="<?= $payment->id;?>" data-target="#myModaledit" title="Edit Payment"><i class="fa fa-edit"></i></a>
                                            <a class="btn btn-danger"  onclick="return confirm('Are you sure  to Delete?')" href="<?php echo base_url();?>settings/delete_payment/<?= $payment->id;?>" title="Delete"><i class="fa fa-close"></i></a>

                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php }
                    } else {
                        echo "<tr><td colspan='5'>" . 'No data available' . "</td></tr>";
                    } ?>
                    </tbody>
                </table>
            </div>
        </div>
     <!-- </div>
</div>  -->
<script type="text/javascript" charset="UTF-8">
    $(document).ready(function () {
        

        $(document).on('click', '#modalLinkNote', function() {
          var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/payment_note/"+id,cache:false,success:function(result){
                $(".note").html(result);
            }});
        });


        $(document).on('click', '.po-delete', function () {
            var id = $(this).attr('id');
            $(this).closest('tr').remove();
        });
        $(document).on('click', '.email_payment', function (e) {
            e.preventDefault();
            var link = $(this).attr('href');
            $.get(link, function(data) {
                bootbox.alert(data.msg);
            });
            return false;
        });
    });
     $(document).on('click', '#modaledit', function() {
          var id=$(this).attr('data-id');

            $.ajax({type:"get",url:"<?php echo base_url();?>settings/edit_payment/"+id,cache:false,success:function(result){
                $(".paymentedit").html(result);
            }});
            
        });
     $(document).click(function(event) {
  
  if (!$(event.target).closest(".payment11").length) {
    
    location.reload();
  }
});

      function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>
<div class="modal fade in" id="myModaledit" style="z-index: 1040px;">
    <div class="modal-dialog" style="max-width: 650px;">
        <div class="modal-content paymentedit">


        </div>

    </div>
</div>
<div class="modal fade" id="myModalnote" role="dialog">
    <div class="modal-dialog" style="max-width: 600px;margin-top: 180px;">
        <div class="modal-content note">


        </div>

    </div>
</div>
