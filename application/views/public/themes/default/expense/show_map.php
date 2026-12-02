
<div class="modal-body">
    <div class="row">
        <div class="col-md-6">
            <label>Details :</label>
            <div class="table-responsive">
                <table class="table table-borderless table-striped dfTable table-right-left">
                    <tbody>
                    <tr>
                        <td>Date</td>
                        <td><?= $singleExpense['Sale_Date']; ?></td>
                    </tr>
                    <tr>
                        <td>Salesperson</td>
                        <td><?= $singleExpense['Salesman']; ?></td>
                    </tr>
                    <tr>
                        <td>Expense</td>
                        <td><?= $singleExpense['name']; ?></td>
                    </tr>
                    <tr>
                        <td>Amount</td>
                        <td><?= $singleExpense['amount']; ?></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td><?php if($singleExpense['status']=='0') echo 'Rejectd';
                            else if($singleExpense['status']=='1') echo 'Allow';
                            else echo 'Pending'; ?></td>
                    </tr>
                    <tr>
                        <td>Reason</td>
                        <td><?= $singleExpense['reason']; ?></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <label>Attachment :</label>
            <?php if($singleExpense['attchment']){?>
            <img src="<?php echo base_url();?><?php echo $singleExpense['attchment'];?>" height="300" width="450">
            <?php }else{?>
                <img src="<?php echo base_url();?>assets/expense_attach/expenseimg.jpg" height="300" width="100%">
            <?php }?>
        </div>
    </div>
    <div class="row" style="margin-top: 20px;">
        <div class="col-md-12">
            <label>Submitted Location :</label>
            <div class="form-group" >
                <div id="us3" style="width: 100%; height: 400px;"></div>
            </div>
            <script src="//code.jquery.com/jquery-1.10.2.js"></script>
            <script src="<?php echo base_url();?>assets/js/jquerynew.js"></script>
            <script src="<?php echo base_url();?>assets/js/jquery.js"></script>
        </div>
    </div>
                

    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        var lat='<?= $latLng['lat']; ?>';
        var lon='<?= $latLng['lng']; ?>';
        var myLatlng = new google.maps.LatLng(lat,lon);
        var map = new google.maps.Map(document.getElementById("us3"), {
            center: new google.maps.LatLng(lat, lon),
            zoom: 18,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        });
        var markerend = new google.maps.Marker({
            position: myLatlng,
            map: map,
        });
            
    });
</script>
