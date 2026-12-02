<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/bootstrap.min.css">
<ul class="breadcrumb">
                    <li><a href="<?php echo base_url();?>">Home</a></li>                    
                    <li class="active">Add Stock To Salesperson</li>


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
                <form role="form" data-toggle="validator" method="post" action="<?php echo base_url();?>marketing/addStock">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <?= validation_errors('<div class="alert alert-warning" style="display:block;">', '</div>'); ?>
                            </div>
                            <div class="col-md-4">                      
                               <div class="form-group">
                                    <label class="control-label" for="date">Date <span class="asterisk">*</span></label>
                                      <?= form_input('date', (isset($_POST['date']) ? $_POST['date'] : ''), 'class="form-control" id="date"  placeholder="dd-mm-yyyy" required'); ?>
                                </div>
                            </div>
                            
                            <div class="col-md-4">                      
                               <div class="form-group all">
                                    <label class="control-label" for="salesman">Salesperson <span class="asterisk">*</span></label>

                                    <?php
                                $us[""] = lang('select').' '.lang('user');
                                if(!empty($salesman)){
                                foreach ($salesman as $user) {
                                    $us[$user->id] = $user->fname . " " . $user->lname;
                                }}
                                echo form_dropdown('salesman', $us, (isset($_POST['salesman']) ? $_POST['salesman'] : ""), 'class="form-control" id="salesman" required');
                                ?>
                                </div>   
                            </div>
                            <div class="col-md-4"> 
                                <div class="form-group all">
                                    <label class="control-label" for="product">Products</label>
                                    <?php
                                    $pr[''] = '';
                                    if(!empty($products)) {
                                        foreach ($products as $product) {
                                            $pr[$product->id] = $product->name;
                                        }
                                    }
                                    echo form_dropdown('products', $pr, (isset($_POST['products']) ? $_POST['products'] : ''), 'class="form-control select" id="products" placeholder="select products" style="width:100%"')
                                    ?>
                                </div>                            
                            </div>
                        </div>
                        <div class="row panel-body">
                            <label class="control-label" for="product">Product List</label>
                        </div>
                        <div class="row panel-body">
                           
                            <table id="prTable" class="table table-bordered table-striped datatable">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th style="width:40%;">Quantity</th>
                        <th class="col-md-1 col-sm-1 col-xs-1 text-center">
                            <i class="fa fa-trash-o" style="opacity:0.8; filter:alpha(opacity=50);"></i>
                        </th>
                    </tr>
                    </thead>
                <tbody id="test">
            
                </tbody>
                </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                       <button type="submit" name="submit" class="btn btn-default btn btn-primary" >Add Stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<script type="text/javascript">
   
    $(function () {
    $('select').select2({placeholder: "<?='Select';?>"});
        $('#date').datetimepicker({
            viewMode: 'days',
            format: 'DD-MM-YYYY'
        });
    });
    function take_id(d) {
        var p= d.split(' ');
        return p[0];
    }
    function take_product_id(d) {
        var p= d.split(' ');
        return p[1];
    }
    $(document).on('click', '.delmed', function () {
        var id = $(this).attr('id');
        $(this).closest('#row_' + id).remove();
        marr = marr.filter(item => item !== id);
    });
    $(document).on('click', '.delmed1', function () {
        var id = take_id($(this).attr('id'));
        var product_id = take_product_id($(this).attr('id'));
        $(this).closest('#row_' + id).remove();
        marr = marr.filter(item => item !== product_id);
    });

    var marr=[];var darr=[];
    jQuery(document).on("change", "#products", function () {
        var id = $(this).val();
        var a=marr.indexOf(id);
        if(a==-1)
        {
            marr.push($(this).val());
            var name = $("#products").find("option:selected").text();
            var newTr = $('<tr id="row_' + id + '"></tr>');
            tr_html = '<td><input name="product1[]" id="product1" type="hidden" value="' + id + '"><input name="product_name[]" type="hidden" value="' + name + '">'+name+'</td>';
            tr_html += '<td><input class="form-control text-center rquantity" name="quantity[]" type="number" value="'+0+'"></td>';
            tr_html += '<td class="text-center"><i class="fa fa-times tip delmed" id="' + id + '" title="Remove" style="cursor:pointer;"></i></td>';
            newTr.html(tr_html);
            newTr.prependTo("#prTable");
        }
        else{
            alert("Allready product selected");
        }
    });

    jQuery(document).on("change", "#salesman", function () {
    var id = $(this).val();
    var date=$('#date').val();
    if(date)
    {
         $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>marketing/getStockDataByDateAndSalesman',
            data: {salesman_id:id,date:date},
            dataType: "text",
            success: function (data) {        
                var JSONObject = JSON.parse(data);
                if(JSONObject=='false')
                {
                    $('#test').empty();
                    marr=[];
                }else{
                    $('#test').empty();
                    marr=[];
                    $.each(JSONObject,function(index,item){
                    objcase = {
                        'id' : JSONObject[index]['id'],
                        'product_id': JSONObject[index]['product_id'],
                        'quantity': JSONObject[index]['quantity'],
                        'name': JSONObject[index]['product_name'],
                    };
                    addrowcase(objcase);              
                        });
                    }
                }
            });
        }
    });

    function addrowcase(item)
    {
        var id = item.id;
        var product_id = item.product_id;
        var a=marr.indexOf(product_id);
        if(a==-1)
        {
            marr.push(product_id);
            var product_id = item.product_id;
            var quantity = item.quantity;
            var name=item.name;
            var newTr = $('<tr id="row_' + id + '"></tr>');
            tr_html = '<td><input name="product1_id[]" id="product1_id" type="hidden" value="' +id + '"><input name="product1[]" id="product1" type="hidden" value="' +product_id + '"><input name="product_name[]" type="hidden" value="'+name+'">'+name+'</td>';
            tr_html += '<td><input class="form-control text-center rquantity" name="quantity[]" type="number" value="'+quantity+'"></td>';
            tr_html += '<td class="text-center"><i class="fa fa-times tip delmed1" id="' + id +' '+product_id+ '" title="Remove" style="cursor:pointer;"></i></td>';
            newTr.html(tr_html);
            newTr.prependTo("#prTable");
        }
    }
</script>
