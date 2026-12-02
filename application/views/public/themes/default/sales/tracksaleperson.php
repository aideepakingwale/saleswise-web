<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Track Sales Person</li>


                </ul>
<main class="app-content">
   

    <div class="row">
        <div class="col-md-12">
            <!-- <div class="tile"> -->
                <div class="panel panel-default"> 

                  <div class="panel-body">  
                <div class="row">
                    <div class="col-lg-3" style="<?php if($_SESSION['usertype']=='customer admin') echo 'display:none;'?>">
                        <div class="form-group" id="test">
                        <label class="control-label" for="company">Company </label>
                        <?php
                        $cf[''] = "";
                        if(!empty($companies)) {
                            foreach ($companies as $companies) {
                                $cf[$companies->id] = $companies->company_name;
                            }
                        }
                        echo form_dropdown('company', $cf, (isset($_POST['company']) ? $_POST['company'] : ''), 'class="form-control select" id="company" placeholder="select company" style="width:100%"')
                        ?>
                        </div>
                    </div>
                       
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label class="control-label" for="salesmen">Salesperson </label>
                                <?php if($_SESSION['usertype']=='super admin'){?>
                                    <select class="form-control" id="salesmen" name="user">
                                        <option value="">Select Salesperson</option>
                                        <?php 
                                        if(isset($_POST['salesmen']))
                                        {
                                            foreach ($salesmen as $key){
                                                echo '<option value="'.$key->id.'" ';
                                                if($key->id==$_POST['salesmen']) echo 'selected';
                                                    echo '>'.$key->fname.' '.$key->lname.'</option>';
                                        }}?>
                                    </select>
                                    <?php }else{ ?>
                                        <?php
                                        $mf[''] = "";
                                        if(!empty($salesmen)) {
                                            foreach ($salesmen as $user1) {
                                                $mf[$user1->id] = $user1->fname.' '.$user1->lname;
                                            }
                                        }
                                        echo form_dropdown('salesmen', $mf, (isset($_POST['salesmen']) ? $_POST['salesmen'] : ''), 'class="form-control " id="salesmen" placeholder="select salesmen"  style="width:100%"')
                                        ?>
                                    <?php }?>
                        </div>
                    </div>
                        
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label class="control-label">From Date</label>     <?= form_input('from_date', (isset($_POST['from_date']) ? $_POST['from_date'] : ''), 'class="form-control" id="from_date"  placeholder="dd-mm-yyyy"'); ?>
                        </div>
                    </div>
                    
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label class="control-label">To Date</label>          
                            <?= form_input('to_date', (isset($_POST['to_date']) ? $_POST['to_date'] : ''), 'class="form-control" id="to_date"  placeholder="dd-mm-yyyy"'); ?>
                        </div>
                    </div>

                    <div class="col-lg-1 <?php if($_SESSION['usertype']=='super admin') echo "col-lg-offset-11"?> ">
                        <div class="form-group " style="<?php if($_SESSION['usertype']!='super admin') echo "margin-top: 30px;"?>">
                            <button class="btn btn-primary btn-default" type="submit" onclick="myFunction()" >Show</button>
                        </div>
                    </div>
                </div>
            </div>
         
            </div>
                   
                <div class="tile <?php if($_SESSION['usertype']=='super admin')echo "scroll3"; else echo "scroll1"; ?>"> 
                    <div class="tile-body" >
                        <table class="display compact table table-bordered table-striped" id="dynamic-table">
                            <thead>
                                <tr>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Start Address</th>
                                    <th>End Address</th>
                                    <th>Distance</th>
                                    <th style="min-width:65px; text-align:center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td colspan="11" class="dataTables_empty">No data available in table</td>
                            </tr>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Start Address</th>
                                <th>End Address</th>
                                <th>Distance</th>
                                <th style="min-width:65px; text-align:center;">Action</th>
                             </tr>
                        </tfoot>
                        </table>
                    </div>
                </div>
                       
                <!-- <div class="row" style="margin-top: 20px;">
                    <div class="col-md-12">
                        <div class="form-group" >
                            <div id="us3" style="width: 100%; height: 400px;"></div>
                        </div>
                        <script type="text/javascript" src='https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyCfaLjR2MOJOoSz6Wiel3aejSYBxqJBs7o'></script>
                    </div>
                </div> -->
            <!-- </div> -->
        </div>
    </div>
    </div>
</main>

<script type="text/javascript">
  
   $(function () {
     $('select').select2({placeholder: "<?='Select ';?>"});  
    $('#from_date').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
     $(function () {
    $('#to_date').datetimepicker({
        viewMode: 'days',
        format: 'DD-MM-YYYY'
    });
    });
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
     
        
    $('#company').on('change', function () {
        var company_id = $(this).val();
        if (company_id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>sales_person/getSalespersonById',
            data: 'company_id=' + company_id,
            dataType: "text",
            success: function (data) {
                $('#salesmen').html('<option value="">Select Company First</option>');
                    var JSONObject = JSON.parse(data);
                    if (JSONObject) {
                        for (var key in JSONObject) {
                            if (JSONObject.hasOwnProperty(key)) {
                                var option = $('<option />');
                                option.attr('value', JSONObject[key]["id"]).text(JSONObject[key]["fname"]+' '+JSONObject[key]["lname"]);
                                $('#salesmen').append(option);
                                }
                            }
                        } else {
                             $('#salesmen').html('<option value="">No Sales Person</option>');
                            }
                        }
                    });
                } else {
                    $('#salesmen').html('<option value="">Select company first</option>');

                }
            });

    $('#getdata').on('change', function () {
        
        var id = $(this).val();
        console.log("ID "+id);
        $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>sales_person/getXmldata',
        data: 'id=' + id,
        dataType: "text",
        success: function (data) {
            var JSONObject = JSON.parse(data);
            var map = new google.maps.Map(document.getElementById("us3"), {
            center: new google.maps.LatLng(JSONObject['startLat'], JSONObject['startLng']),
            zoom: 18,
            mapTypeId: google.maps.MapTypeId.ROADMAP
            });
            var count = Object.keys(JSONObject['ob']['trk']['trkseg']['trkpt']).length;
            var result=[];
            for (var i = 0, length = count; i < length; i++) {
                var lat=JSONObject['ob']['trk']['trkseg']['trkpt'][i]['@attributes']['lat'];
                var lon=JSONObject['ob']['trk']['trkseg']['trkpt'][i]['@attributes']['lon'];
            result.push({
                lat: parseFloat(lat),
                lng: parseFloat(lon),
            }); 
            }
           
        var flightPath = new google.maps.Polyline({
          path: result,
          geodesic: true,
          strokeColor: '#4988ed',
          strokeOpacity: 1.0,
          strokeWeight: 7
        });
        flightPath.setMap(map);
                      
                    }
                });

            });

   

function getMapData(id)
{
     
        console.log("ID "+id);
        $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>sales_person/getXmldata',
        data: 'id=' + id,
        dataType: "text",
        success: function (data) {
            var JSONObject = JSON.parse(data);
            var map = new google.maps.Map(document.getElementById("us3"), {
            center: new google.maps.LatLng(JSONObject['startLat'], JSONObject['startLng']),
            zoom: 18,
            mapTypeId: google.maps.MapTypeId.ROADMAP
            });
            var count = Object.keys(JSONObject['ob']['trk']['trkseg']['trkpt']).length;
            var result=[];
            for (var i = 0, length = count; i < length; i++) {
                var lat=JSONObject['ob']['trk']['trkseg']['trkpt'][i]['@attributes']['lat'];
                var lon=JSONObject['ob']['trk']['trkseg']['trkpt'][i]['@attributes']['lon'];
            result.push({
                lat: parseFloat(lat),
                lng: parseFloat(lon),
            }); 
            }
           
        var flightPath = new google.maps.Polyline({
          path: result,
          geodesic: true,
          strokeColor: '#4988ed',
          strokeOpacity: 1.0,
          strokeWeight: 7
        });
        flightPath.setMap(map);
                      
                    }
                });

           
}
function showRoute(id)
{
    $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>sales_person/getRouteInfo',
        data: 'id=' + id,
        dataType: "text",
        success: function (data) {
            var JSONObject = JSON.parse(data);
        }
    });
}

    function separateData(data) {
        var s= data.split(' ');
        var b = s[0].toString().substring(0, s[0].toString().indexOf(".") + 3);      
        return b+' '+s[1];        
    }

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
function myFunction()
    {
        var salesman_id= $('#salesmen').val(); 
        var from_date=$('#from_date').val();
        var to_date=$('#to_date').val();
        if(salesman_id && from_date && to_date)
        {
        var oTable = $('#dynamic-table').dataTable({
        "aaSorting": [[2, "asc"]],
        "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 10,
        "bDestroy": true,
        'bProcessing': true, 'bServerSide': false,
        'sAjaxSource': '<?= base_url('sales_person/getXmldatabetweendate/') ?>'+salesman_id+'/'+from_date+'/'+to_date,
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
           {"mRender": is_date},
            {"mRender": is_date},null,null,{"mRender": separateData},null
            ], 'columnDefs': [
               {
                    "targets": 4,
                    "className": "text-right",
                },
                ],"fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
               
            }


        });
    }else
        alert("Please select all fields");
        }


</script>
























