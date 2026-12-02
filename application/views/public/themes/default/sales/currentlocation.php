<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Sales Person Location</li>


                </ul>
<main class="app-content">
    

    <div class="row" >
        <div class="col-md-12">
           <div class="panel panel-default"> 
                <form role="form" class="form-validate" method="post" action="" data-toggle="validator" >
                    <div class="panel-body">  
                    <div class="row" >
                        <div class="col-lg-4" style="<?php if($_SESSION['usertype']=='customer admin') echo 'display:none;'?>">
                        <div class="form-group" id="test">
                            <label class="control-label" for="company">Company <span class="asterisk">*</span></label>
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
                        <div class="col-md-4">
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
                        <div class="col-lg-8">
                            <label id="ulabel" style="display:none;margin-top: 40px;">Updated on :</label><label id="time"></label>
                            <label id="slabel" style="display:none;margin-top: 40px;margin-left:10px;">Status :</label><label id="status"></label>
                        </div>
                    
                         <div class="col-md-12">
                            <div class="form-group" >
                                <div id="us3" style="width: 100%; height: 400px;"></div>
                                <label id="ulabel" style="display:none;">Updated on :</label><label id="time"></label>
                            </div>
                            <script type="text/javascript" src='https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyCfaLjR2MOJOoSz6Wiel3aejSYBxqJBs7o'></script>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script type="text/javascript">

    $(document).ready(function (argument) {
        // body...
         $('select').select2({placeholder: "<?='Select ';?>"});
    });
   
    function split_string(d)
    {
        var res = d.toString().split(" ");
        var q=res[4].split(':');
        return res[2]+'-'+res[1]+'-'+res[3]+' '+q[0]+':'+q[1]+':'+q[2];
    }
   

    $('#salesmen').on('change', function () {
        var salesman_id = $(this).val();
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>sales_person/getLatLong',
                data: 'salesman_id=' + salesman_id,
                dataType: "text",
                success: function (data) {
                    var JSONObject = JSON.parse(data);
                    if(JSONObject!=null){
                    var status=JSONObject["status"]=='1' ? 'Online' : 'Offline';
                    $('#us3-lat').val(JSONObject["latitude"]);
                    $('#us3-lon').val(JSONObject["longitude"]);
                    $('#ulabel').show();
                    $('#slabel').show();
                    var time = moment(JSONObject["date"]).add(750, 'm');
                    document.getElementById("time").innerHTML =split_string(time);
                    document.getElementById("status").innerHTML =status;
                    var myLatlng = new google.maps.LatLng(JSONObject["latitude"],JSONObject["longitude"]);
                    var mapOptions = {
                    zoom: 18,
                    center: myLatlng
                    }
                    var map = new google.maps.Map(document.getElementById("us3"), mapOptions);
                    var contentString = '<div id="content">'+
                    '<div id="siteNotice">'+
                    '</div>'+
                    '<div id="bodyContent">'+
                    '<p> Status : '+ status + 
                    '<br/>Signal Time :'+split_string(time)+
                    '</p>'+
                    '</div>'+
                    '</div>';
                    var infowindow = new google.maps.InfoWindow({
                        content: contentString
                    });
                    // Place a draggable marker on the map
                    var marker = new google.maps.Marker({
                    position: myLatlng,
                    map: map,
                    draggable:true,
                    title:"Drag me!"
                    });
                    marker.addListener('click', function() {
                        infowindow.open(map, marker);
                    });
                        
                        var interval = setInterval(function() { check(salesman_id); } ,300000);   
                    } else {alert("Location not found");}
                    }  
                    });
                
            });

    function check(salesman_id)
    {
         $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>sales_person/getLatLong',
                data: 'salesman_id=' + salesman_id,
                dataType: "text",
                success: function (data) {
                    var JSONObject = JSON.parse(data);
                    if(JSONObject!=null){
                    var status=JSONObject["status"]=='1' ? 'Online' : 'Offline';
                    $('#us3-lat').val(JSONObject["latitude"]);
                    $('#us3-lon').val(JSONObject["longitude"]);
                    $('#ulabel').show();
                    $('#slabel').show();
                    var time = moment(JSONObject["date"]).add(750, 'm');
                    document.getElementById("time").innerHTML =split_string(time);
                    document.getElementById("status").innerHTML =status;
                    var myLatlng = new google.maps.LatLng(JSONObject["latitude"],JSONObject["longitude"]);
                    var mapOptions = {
                    zoom: 18,
                    center: myLatlng
                    }
                    var map = new google.maps.Map(document.getElementById("us3"), mapOptions);
                    var contentString = '<div id="content">'+
                    '<div id="siteNotice">'+
                    '</div>'+
                    '<div id="bodyContent">'+
                    '<p> Status : '+ status +
                    '<br/>Signal Time :'+split_string(time)+
                    '</p>'+
                    '</div>'+
                    '</div>';
                    var infowindow = new google.maps.InfoWindow({
                        content: contentString
                    });
                    // Place a draggable marker on the map
                    var marker = new google.maps.Marker({
                    position: myLatlng,
                    map: map,
                    draggable:true,
                    title:"Drag me!"
                    });
                    marker.addListener('click', function() {
                        infowindow.open(map, marker);
                    }); 
                    } else {alert("Location not found");}
                    }  
                });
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
</script>



