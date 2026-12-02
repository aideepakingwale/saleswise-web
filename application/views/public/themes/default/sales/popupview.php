<div class="row" style="margin-top: 20px;">
    <div class="col-md-12">
        <div class="form-group" >
            <div id="us3" style="width: 100%; height: 100%;"></div>
        </div>
        <script src="//code.jquery.com/jquery-1.10.2.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquerynew.js"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.js"></script>
        <script type="text/javascript" src='https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyCfaLjR2MOJOoSz6Wiel3aejSYBxqJBs7o'></script>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        function is_date(d) {
        if (d == '0000-00-00 00:00:00') {
            return '<div class="text-center"><span class="row_status ">---</span></div>';
        } else{
            var s= d.split(' ');
            var p=s[0].split('-');
            var q=s[1].split(':');
            return p[2]+'-'+p[1]+'-'+p[0]+' '+q[0]+':'+q[1]+':'+q[2];
        }
    }
        var JSONObject = JSON.parse('<?= $xml_data?>');
        if(JSONObject['ob']['tr']['trs']['trpt'].length)
        {
            var firstlat=JSONObject['ob']['tr']['trs']['trpt'][0]['@attributes']['lat'];
            var firstlon=JSONObject['ob']['tr']['trs']['trpt'][0]['@attributes']['lon'];
            var map = new google.maps.Map(document.getElementById("us3"), {
                center: new google.maps.LatLng(firstlat, firstlon),
                zoom: 18,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });
            var count = Object.keys(JSONObject['ob']['tr']['trs']['trpt']).length;
            var result=[];
            var locations=[];
            for (var i = 0, length = count; i < length; i++) {
                var lat=JSONObject['ob']['tr']['trs']['trpt'][i]['@attributes']['lat'];
                var lon=JSONObject['ob']['tr']['trs']['trpt'][i]['@attributes']['lon'];
                if(i==0 || i==(length-1))
                {
                  var myLatlng = new google.maps.LatLng(lat,lon);
                  if(i==0){
                    var contentStringStart = '<div id="content" style="width:250px;">'+
                        '<div id="siteNotice">'+
                        '</div>'+
                        '<div id="bodyContent">'+
                        '<p>Start Address : '+JSONObject["start_address"]+
                        '</br>Salesman : '+JSONObject["fname"]+' '+JSONObject["lname"]+
                        '</br>Company : '+JSONObject["company_name"]+
                        '</br>Time : '+is_date(JSONObject["start_time"])+
                        '</p>'+
                        '</div>'+
                        '</div>';
                    var infowindowstart = new google.maps.InfoWindow({
                        content: contentStringStart
                    });
                    var marker = new google.maps.Marker({
                        position: myLatlng,
                        map: map,
                        icon:'http://maps.google.com/mapfiles/ms/icons/green-dot.png',
                    });  
                    
                        marker.addListener('click', function() {
                        infowindowstart.open(map, marker);
                        });
                    
                    }else{
                        var contentStringEnd = '<div id="content" style="width:250px;">'+
                        '<div id="siteNotice">'+
                        '</div>'+
                        '<div id="bodyContent">'+
                        '<p>End Address : '+JSONObject["end_address"]+
                        '</br>Salesman : '+JSONObject["fname"]+' '+JSONObject["lname"]+
                        '</br>Company : '+JSONObject["company_name"]+
                        '</br>Time : '+is_date(JSONObject["route_date"])+
                        '</br>Distance : '+JSONObject["distance"]+' Km'
                        '</p>'+
                        '</div>'+
                        '</div>';
                        var infowindow = new google.maps.InfoWindow({
                            content: contentStringEnd
                        });
                        var markerend = new google.maps.Marker({
                            position: myLatlng,
                            map: map,
                        });  
                        
                            markerend.addListener('click', function() {
                            infowindow.open(map, markerend);
                            });
                        
                    }
             
                }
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
        else
        {
            var firstlat=JSONObject['ob']['tr']['trs']['trpt']['@attributes']['lat'];
            var firstlon=JSONObject['ob']['tr']['trs']['trpt']['@attributes']['lon'];
            var map = new google.maps.Map(document.getElementById("us3"), {
                center: new google.maps.LatLng(firstlat, firstlon),
                zoom: 18,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            });
            var contentString = '<div id="content" style="width:250px;">'+
                '<div id="siteNotice">'+
                '</div>'+
                '<div id="bodyContent">'+
                '<p>Address : '+JSONObject["start_address"]+
                '</br>Salesman : '+JSONObject["fname"]+''+JSONObject["lname"]+
                '</br>Company : '+JSONObject["company_name"]+
                '</br>Time : '+is_date(JSONObject["start_time"])+
                '</br>Distance : '+JSONObject["distance"]+' Km'
                '</p>'+
                '</div>'+
                '</div>';
            var infowindow = new google.maps.InfoWindow({
                content: contentString
            });
            var myLatlng = new google.maps.LatLng(firstlat,firstlon);
            var marker = new google.maps.Marker({
                    position: myLatlng,
                    map: map,
            });  
            marker.addListener('click', function() {
             infowindow.open(map, marker);
        });
        }
    });
</script>
