   <script type="text/javascript">
   function searchproduct_namer(){ if($("#searchproduct_name").val()=='') { }else{ $("#searchproduct_namer").html(' ') } }
   function product_qtyr(){ if($('#product_qty').val()=='') {  }else{ $("#product_qtyr").html(" "); } }
   function add_to_cart_products(){
    
      var searchproduct_name=document.getElementById('searchproduct_name').value.trim();
      var product_qty=document.getElementById('product_qty').value.trim();
      var add_items_action=document.getElementById('add_items_action').value.trim();
     
      if(searchproduct_name==''){
       $("#searchproduct_namer").html('Please select product name');
       $("#searchproduct_namer").focus();
       return false;
      }
       if(product_qty==''){
       $("#product_qtyr").html('Please select product quantity');
       $("#product_qty").focus();
       return false;
      }

       var formData = new FormData($("#orders_details_items")[0]);
      $.ajax({   
        url:"<?php echo site_url(); ?>/sale_controller/product_add_into_cart",
        type: "POST",
        data : formData,
        async: true,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data){
          if(data==0){
            $("#errormessages").show();
           $("#errormessages").html("This Item already added on your cart");
           $(document).ready(function(e) { setTimeout(function(){ $("#errormessages").fadeOut('slow') }, 10000);  });
           return false;
           } else if(data==2){
            $("#errormessages").show();
           $("#errormessages").html("This Item out off stock");
           $(document).ready(function(e) { setTimeout(function(){ $("#errormessages").fadeOut('slow') }, 10000);  });
          }else if(data==3){
            $("#errormessages").show();
           $("#errormessages").html("please select valid product name");
           $(document).ready(function(e) { setTimeout(function(){ $("#errormessages").fadeOut('slow') }, 10000);  }); 
           }else{
           window.location='product-sale?add-new-sale='+add_items_action;
          }
         }
      });
    }
function delete_on_cart(id){
       con=confirm('are you sure to delete this items(s)?');
       if(con==true){
       $.ajax({   
        url:"<?php echo site_url(); ?>/sale_controller/delete_cart_product",
        type: "POST",
        data :{id:id},
        success: function(data){
        if(data==1){
          location.reload(); 
          }else{
          alert('not delete');
        }
      }
  });
  }else{
   return false;
  }
}

function update_quantity(id){
       con=confirm('are you sure to update quantity');
       var product_qty=$("#product_qty"+id).val();
       var product_id=$("#product_id"+id).val();
       if(con==true){
       $.ajax({   
        url:"<?php echo site_url(); ?>/sale_controller/update_product_success",
        type: "POST",
        data :{id:id,product_qty:product_qty,product_id:product_id},
        success: function(data){
        if(data==1){
          location.reload(); 
          }else{
           $("#errormessages").show();
           $("#errormessages").html("This Item out off stock");
           $(document).ready(function(e) { setTimeout(function(){ $("#errormessages").fadeOut('slow') }, 10000);  });
        }
      }
  });
  }else{
   return false;
  }
}

function customer_namer(){ if($('#customer_name').val()==''){}else{
          var id=$("#customer_hidden_id").val();
	           $.ajax({   
				url:"<?php echo site_url(); ?>/sale_controller/get_client_overall_client_details",
				type: "POST",
				data :{id:id},
				success: function(data){
				      var data = $.parseJSON(data);
					  $("#customer_name").val(data.Client_Name);
					  $("#customer_mobile").val(data.MobileNo);
					  $("#customer_address").val(data.Address);
	               }  
				});
 $("#customer_namer").html(' ');

 } }
function proceed_to_checkout(){
   var customer_name=document.getElementById('customer_name').value.trim();
   if(customer_name==''){
      $("#customer_namer").html("please enter customer name");
      $("#customer_name").focus();
      return false;
   }
   $(document).ready(function(e) { setTimeout(function(){ window.location='product-sale'; }, 2000);  });

}

 function printpage()
        {
		var report = document.getElementById('printpage1');
		var printWindow = window.open('','','width=2000,height=2000');
		printWindow.document.write(report.innerHTML);       
		printWindow.resizeTo(screen.width, screen.height);
		printWindow.document.close();
		printWindow.focus();
		
		printWindow.print();
		printWindow.close();  
      }
	
  $(document).ready(function(e) { setTimeout(function(){ $(".alert-success").fadeOut('slow') }, 10000);  });
   </script>
    <div class="content-wrapper">

      <div class="container-fluid">

        <!-- Breadcrumbs -->
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <a href="<?php echo site_url(); ?>/inventory-dashboard">Dashboard</a>
          </li>
          <li class="breadcrumb-item active">Sale</li>
        </ol>

        <!-- Icon Cards -->
      <?php if(isset($_GET['add-new-sale'])) { ?>
      <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6"> <div class="alert alert-danger" id="errormessages" style="display:none;"></div>
         <?php if(isset($_SESSION['success'])) { ?>
          <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
          <?php  unset($_SESSION['success']); } ?>
        </div>
        <div class="col-md-3"></div>

      </div>
       <form method="post" id="orders_details_items" action="#" target="_blank">
   <div class="row">

     
         
        <div class="col-md-2"><label>Product Name <b style="color:red"> *</b></label></div>
          <div class="col-md-3">
                <div class="form-group"> 
				<input  type="hidden" name="product_qty"  id="product_qty" onchange="product_qtyr()"   value="1" autocomplete="off" class="form-control">
                <input type="hidden" name="add_items_action" id="add_items_action" value="<?php echo $_GET['add-new-sale']; ?>">
                <input type="text" name="searchproduct_name"  id="searchproduct_name" onchange="searchproduct_namer()" onkeydown="if(event.keyCode == 13) { add_to_cart_products()}" autocomplete="off" class="form-control">
                <input type="hidden" name="hiddenproduct_id" id="hiddenproduct_id">
                <span id="searchproduct_namer" style="color:red;"></span>
                </div>
             </div>
             <!--<div class="col-md-2"><label>Product Quantity <b style="color:red"> *</b></label></div>-->
             <!--<div class="col-md-2">
                <div class="form-group"> 
                <?php $qtymaster=$this->db->query("select * from qty_master order by id asc")->result(); ?>
                
                  <span id="product_qtyr" style="color:red;"></span>
                </div>
             </div>-->
            <div class="col-md-3">
              <div class="form-group">
                  <input type="button" name="sub" Onclick="return add_to_cart_products()" class="btn btn-primary" value="Add Item">&nbsp;&nbsp;
                 <!-- <a href="<?php echo site_url(); ?>/inventory-dashboard" class="btn btn-danger"><i class="fa fa-right-arrow"></i> Back</a> -->
                </div>
              </div>
         
          </div>
        </form>
        <div class="row">
          <?php  $id=$_SESSION['ADMIN_LOGIN_ID'];  $cart_products=$this->db->query("select *from cart where cust_id='$id'")->result();
          if(count($cart_products)>=1){  
          ?>
		  <div class="col-md-12">
		  <div class="table-responsive">
          <table class="table table-bordered" width="100%" id="dataTable" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Product Name</th>
					<th>Product Unit</th>
                    <th>Product Qty</th>
					<th>GST Tax(%)</th>
                    <th>Product Price</th>
				    <th>GST Price</th>
                    <th>Price Subtotal</th>
					<th>GST Subtotal</th>
                    <th>Action</th>
                  </tr>

                </thead>
                <tbody>
                 <?php $i=1;
                    $subtotal='';
					$gst_sub_totals='';
					$total_gst_cost='';
					$total_product_cost='';
                    $updatesqty=$this->db->query("select * from qty_master order by id asc")->result();
                  foreach($cart_products as $Item){ ?>
                 <tr>
                  <td><?php echo $i++; ?></td>
                  <td><?php echo $Item->product_name; ?></td>
				    <td><?php echo $Item->product_unit; ?></td>
                  <td><?php //echo $Item->quantity; ?>
                    <select id="product_qty<?php echo $Item->cart_id; ?>" style="width:40px;">
                    <option value="<?php echo $Item->quantity; ?>"><?php echo $Item->quantity; ?></option>
                      <?php foreach ($updatesqty as $q) { if($Item->quantity!=$q->qty){
                           ?>
                  <option value="<?php echo $q->qty; ?>"><?php echo $q->qty; ?></option>
                  <?php } } ?>
                    </select>
                    <input type="hidden" id="product_id<?php echo $Item->cart_id; ?>" value="<?php echo $Item->product_id; ?>" name="product_id<?php echo $Item->cart_id; ?>">
                     <a href="#" class="btn btn-success btn-sm" onclick="update_quantity(<?php echo $Item->cart_id; ?>)"><i class="fa fa-pencil"></i> Update</a>
                  </td>
				  <td><?php echo $Item->gst_rate;  ?></td>
                  <td><?php echo $Item->product_cost; 
                   $subtotal=$Item->quantity*$Item->product_cost; 
				   $gst_sub_totals=$Item->quantity*$Item->product_gst_cost;
				   ?></td>
				   <td><?php echo $Item->product_gst_cost; ?></td>
                  <td><?php echo $subtotal;  $total_product_cost=$subtotal+$total_product_cost; $total_gst_cost=$gst_sub_totals+$total_gst_cost; ?></td>
				  <td><?php echo $gst_sub_totals; ?></td>
                  <td><a href="#" class="btn btn-danger btn-sm" onclick="delete_on_cart(<?php echo $Item->cart_id; ?>)"><i class="fa fa-trash"></i></a>
                     
                  </td>
                 </tr>
                 <?php } ?>    
				 <tr><td colspan="7"></td>
				 <td>Total Price: &nbsp;&nbsp;<strong><?php echo  $total_product_cost; $final_price=$total_product_cost+$total_gst_cost; ?></strong></td>
				 <td>Total GST Price: &nbsp;&nbsp;<strong><?php echo  $total_gst_cost; ?></strong></td><td>
				 </td>
				 </tr>
				 <tr><td colspan="8"></td><td><strong>Total Price&nbsp;&nbsp;</strong></td><td><?php echo $final_price; ?></td></tr>
                </tbody>
              </table></div>
              </div></div>
			   <form method="post" action="<?php echo site_url(); ?>/sale_controller/procced_to_checkout">
			  <div class="row">
			  <div class="col-md-3">
			  <div class="form-group">
          <label>Customer Name <b style="color:red;">*</b></label>
          <input type="text" name="customer_name" id="customer_name" malength="60"  onchange="customer_namer();" class="form-control">
		  <input type="hidden" id="customer_hidden_id" name="customer_hidden_id" />
          <span id="customer_namer" style="color:red;"></span>
        </div>
			  </div>
			  <div class="col-md-3">
			   <div class="form-group">
          <label>Customer Mobile</label>
          <input type="text" name="customer_mobile" id="customer_mobile"  pattern="[789][0-9]{9}" title="10 digit mobile number" malength="12" class="form-control">
        </div>  
			  </div>
			<div class="col-md-4">
			  <div class="form-group">
          <label>Customer Address</label>
          <input  name="customer_address" id="customer_address"  malength="200" class="form-control" style="resize:none;">
            </div>
			  </div>
			  <div class="col-md-2">
			  <br />
			   <input type="submit" name="sub" style="margin-top:5px;" value="Submit" onclick="return proceed_to_checkout();" class="btn btn-primary">&nbsp;&nbsp;
			  </div>
			  </div>
			  </form>
                <?php } ?>
        <?php }elseif(isset($_GET['update_category'])) {
          $id=$_GET['update_category'];
          $update_cat=$this->db->query("select cname from category where cid='$id'")->row();
         ?>      
               <div class="row">
        <div class="col-md-3"></div>
          <div class="col-md-6">
            <?php if(isset($_SESSION['error'])) { ?>
          <div class="alert alert-danger"><?php echo $_SESSION['error']; ?></div>
          <?php  unset($_SESSION['error']); } ?>
              <form method="post" id="add-new-category" action="<?php echo site_url(); ?>/category_controller/update_category">
                <div class="form-group"> 
                <label>Category Name <b style="color:red"> *</b></label>
                <input type="text" name="cname"  id="cname" onchange="cnamer();" value="<?php echo  $update_cat->cname; ?>" class="form-control">
                <span id="cnamer" style="color:red;"></span>
                </div>
                <div class="form-group">
                <input type="hidden" name="cid" value="<?php echo $id; ?>">
                <input type="hidden" name="update_category" value="<?php echo $_GET['update_category']; ?>">
                  <input type="submit" name="sub" Onclick="return add_new_category()" class="btn btn-primary" value="Update">&nbsp;&nbsp;
                  <a href="<?php echo site_url(); ?>/product-category" class="btn btn-danger"><i class="fa fa-right-arrow"></i> Back</a>
                </div>
              </form>
              </div>
            <div class="col-md-3"></div>
          </div>
          <?php }elseif(isset($_GET['view_sale_details'])) { ?>
		  <script>
		  $(document).ready(function(){
		   window.onload = function() {
       var report = document.getElementById('printpage1');
		var printWindow = window.open('','','width=2000,height=2000');
		printWindow.document.write(report.innerHTML);       
		printWindow.resizeTo(screen.width, screen.height);
		printWindow.document.close();
		printWindow.focus();
		
		printWindow.print();
		printWindow.close();  
  }
  });
		  </script>
             <?php $orders_id=$_GET['view_sale_details'];
			   $id=$_SESSION['ADMIN_LOGIN_ID'];
			    $company_details=$this->db->query("select *from userinfo where UserId='$id'")->row();
              $get_details=$this->db->query("select *from items_details where order_id='$orders_id'")->result();
              $orders_details=$this->db->query("select *from order_details where order_id='$orders_id'")->row();
			//   $orders_details12=$this->db->query("select *from order_details where order_id='$orders_id'")->row();\
			    $orders_details12=$this->db->query("select *from items_details where order_id='$orders_id'")->result();
              ?>
             <div class="row">
             <div class="col-md-1"></div>
              <div class="col-md-10">
           <?php if(isset($_SESSION['success'])) { ?>
          <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
          <?php  unset($_SESSION['success']); } ?>   
	<input type="button" class="btn btn-primary btn-sm"  value="Print"  onclick="printpage();"/>&nbsp;&nbsp;
	<?php if(isset($_GET['custom'])) { ?>
	<a href="<?php echo site_url(); ?>/product-sale?customer_id=<?php echo $_GET['custom']; ?>" class="btn btn-danger btn-sm">Back</a>
	<?php }else{ ?>
	<a href="<?php echo site_url(); ?>/product-sale" class="btn btn-danger btn-sm">Back</a>
	<?php } ?><br /><br />
	<div>
      <?php /*?><table style="border-collapse: collapse; width:100%;" border="1" width="100%" cellspacing="0">
                <thead>
                <tr><th colspan="5" style="text-align:center;"><h2>Invoice</h2></th></tr>
                 <tr><th>Customer Name</th><td><?php echo $orders_details->customer_name; ?></td><th colspan="2">Mobile No</th><td><?php echo $orders_details->customer_mobile; ?></td></tr>
                <tr><th>Order ID</th><td><?php echo $orders_details->Order_number; ?></td><th colspan="2">Order Date</th><td></td></tr>
                <tr><td colspan="5"></td></tr>
                  <tr>
                    <th>Sr No</th>
                    <th>Product Name</th>
                    <th>Product Qty</th>
                    <th>Product Price</th>
                    <th>Subtotal Price</th>
                  </tr>
                </thead>
                <tbody>

                <?php 
                 $i=1;  $subtotal=''; $totalprice=''; foreach ($get_details as $row) {?>
                  <tr>
                    <td><?php echo $i++; ?></td>
                     <td><?php echo $row->product_name; ?></td>
                    <td><?php echo $row->quantity; ?></td>
                    <td><b>&#x20b9;</b>&nbsp; <?php echo $row->product_cost; $subtotal=$row->quantity*$row->product_cost; ?></td>
                      <td><b>&#x20b9;</b>&nbsp;<?php echo $subtotal; $totalprice= $subtotal+$totalprice; ?></td>
        
                  </tr>
                    <?php 
                      }
                     ?>
                     <tr><td colspan="4"><strong>Total Price</strong></td><td><strong><b>&#x20b9;</b>&nbsp;<?php echo $totalprice; ?></strong></td></tr>
                  
                </tbody>
              </table><?php */?>
  </div>
  <div id="printpage1">
  <div style="border:1px solid #000000; padding: 10px;">
  <header style=" display: inline-block; width: 100%;">
			<h1 style="border-radius: 0.25em; color:#000000; margin: 0 0 0.1em; padding: 0.2em 0;font-size:35px;font-weight: 600;    letter-spacing: 2px;    text-align: center;">Invoice</h1>
			<address style="float: left; font-size: 75%; font-style: normal; line-height: 1.25; margin: 0 1em 1em 0; ">
				<p style="margin: 0 0 0.25em;"><?php echo $company_details->Fname.'&nbsp;'.$company_details->Lname; ?></p>
				<p style="margin: 0 0 0.25em;"><?php echo $company_details->Address; ?></p>
				<p style="margin: 0 0 0.25em;"><?php echo $company_details->MobileNo; ?></p>
			</address>
			<span style="margin: 0 0 1em 1em; max-height: 25%; max-width: 60%; position: relative;"><h2 style=" max-height: 100%; max-width: 100%;float:right;display: block"><?php echo $company_details->company_name; ?></h2></span>
		</header>
		<article style="    display: inline-block; width: 100%;   margin-bottom: 30px;">
			<table class="meta" style="float: right;font-size: 75%; table-layout: fixed; width: 36%;border-collapse: separate; border-spacing: 2px;    margin: 15px 0 30px 0; ">
				<tr>
					<th style="background: #EEE; border-color: #BBB; width: 40%;"><span>Order No:</span></th>
					<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;width: 60%;text-align:right;"><span><?php echo $orders_details->Order_number; ?></span></td>
				</tr>
				<tr>
					<th style="background: #EEE; border-color: #BBB; width: 40%;"><span>Date:</span></th>
					<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;width: 60%;text-align:right;"><span><?php echo $orders_details->order_date; ?></span></td>
				</tr>
			</table>
			<table class="inventory" style="font-size: 75%; table-layout: fixed; width: 100%;border-collapse: separate; border-spacing: 2px;margin: 15px 0;">
				<thead>
				<tr>
				<td colspan="2" style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;">
				<span><b>Customer Name</b></span></td>
				<td colspan="2" style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;">
				<span><?php echo $orders_details->customer_name; ?></span></td>
				<td colspan="2" style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;">
				<span><b>Customer Mobile No</b></span></td>
				<td colspan="3" style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;">
				<span><?php echo $orders_details->customer_mobile; ?></span></td>
				</tr>
					<tr>
					<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>Sr. No</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>Item Name</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>Item Unit</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>Quantity</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>GST Tax(%)</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>Product Price</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>GST Price</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>Subtotal Price</span></th>
						<th style="background: #EEE; border-color: #BBB;height: 28px;"><span>Subtotal GST Price</span></th>
					</tr>
				</thead>
				<tbody>
				
				<?php $i=1; $subtot=''; $all_total=''; $sub_total_gst=''; $all_gst_prices=''; foreach($orders_details12 as $rows){ ?>
					<tr>
						<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;"><span ><?php echo $i; ?></span></td>
						<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;"><span ><?php echo $rows->product_name; ?></span></td>
						<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;"><span ><?php echo $rows->product_unit; ?></span></td>
					<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;"><span ><?php echo $rows->quantity;?></span></td>
						<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;"><span ><?php echo $rows->gst_rate;?>&nbsp;(%)</span></td>
						
						
						<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;"><span data-prefix>Rs.</span><span ><?php echo $rows->product_cost; $subtot=$rows->product_cost*$rows->quantity; $all_total=$subtot+$all_total; ?></span></td>

<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;"><span data-prefix>Rs.</span><span ><?php echo $rows->product_gst_cost; $sub_total_gst=$rows->product_gst_cost*$rows->quantity; $all_gst_prices=$sub_total_gst+$all_gst_prices; ?></span></td>	
						
						<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;"><span data-prefix>Rs.</span><span><?php echo $subtot; ?></span></td>
						
							<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;"><span data-prefix>Rs.</span><span><?php echo $sub_total_gst; ?></span></td>
					</tr>
					<?php } ?>
				</tbody>
			</table>
			
			<table class="balance" style="float: right;width: 36%;font-size: 75%; table-layout: fixed; width: 36%;border-collapse: separate; border-spacing: 2px;margin: 15px 0;">
			<tr>
					<th style="background: #EEE; border-color: #BBB;width: 50%; "><span>Total Tax Price</span></th>
					<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;width: 50%; "><span data-prefix>Rs.</span><span><?php echo $all_gst_prices;  $totals= $all_gst_prices+$all_total;?></span></td>
				</tr>
				<tr>
					<th style="background: #EEE; border-color: #BBB; width: 50%; "><span>Total Product Price</span></th>
					<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;width: 50%; "><span data-prefix>Rs.</span><span><?php echo $all_total; ?></span></td>
				</tr>
				<tr>
					<th style="background: #EEE; border-color: #BBB; width: 50%; "><span>Total Price</span></th>
					<td style="border-color: #DDD;border-width: 1px; padding: 0.5em; position: relative; text-align: left;border-radius: 0.25em;   border-style: solid;text-align:right;width: 50%; "><span data-prefix>Rs.</span><span><?php echo $totals; ?></span></td>
				</tr>
			</table>
		</article>
		<aside>
			<h1 style=" border: none; border-width: 0 0 1px; margin: 0 0 1em; border-color: #000; border-bottom-style: solid;font: bold 100% sans-serif; letter-spacing: 0.5em; text-align: center;"><span>ADDITIONAL NOTES</span></h1>
			<div>
				<p style="font-size: 12px; margin-bottom: 5px;">_______________________________________________________________________</p>
				<p style="font-size: 12px; margin-bottom: 5px;">_______________________________________________________________________</p>
			</div>
		</aside>
	</div></div>
	<div>
  </div>
   <div class="col-md-1"></div>
  </div>
  <?php }elseif(isset($_GET['customer_id'])) { $customer_id=$_GET['customer_id']; ?>
  <div class="row">
  <div class="col-md-12">
  <div class="table-responsive">
              <table class="table table-bordered" width="100%" id="dataTable" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Customer Mobile No</th>
                    <th>Order Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php   $uid=$_SESSION['ADMIN_LOGIN_ID'];
                 $result=$this->db->query("select *from order_details where cust_id='$uid' and client_id='$customer_id' order by order_id desc")->result();
                 $i=1;  foreach ($result as $row) {?>
                  <tr>
                    <td><?php echo $i++; ?></td>
                     <td><?php echo $row->Order_number; ?></td>
                    <td><?php echo $row->customer_name; ?></td>
                    <td><?php echo $row->customer_mobile; ?></td>
                      <td><?php echo $row->order_date; ?></td>
                    <td>
                    <a href="<?php echo site_url(); ?>/product-sale?custom=<?php echo $customer_id; ?>&view_sale_details=<?php echo $row->order_id; ?>" class="btn-primary btn-sm" title="View"> <i class="fa fa-eye"></i></a>
<a href="<?php echo site_url(); ?>/download_invoice_pages?order_id=<?php echo $row->order_id; ?>&order_number=<?php echo $row->Order_number; ?>" class="btn-success btn-sm" title="Download Invoice"> <i class="fa fa-download"></i></a>
                    </td>
                  </tr>
                                    <?php 
                      }
                     ?>
                  
                </tbody>
              </table>
            </div>
  </div>
  </div>
           <?php }else{ ?>
        <div class="row">
          <div class="col-md-12">
          <a href="<?php echo site_url(); ?>/product-sale?add-new-sale=add-new-product" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add New Sale</a>
          <br>
          <br>
          <?php if(isset($_SESSION['success'])) { ?>
          <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
          <?php  unset($_SESSION['success']); } ?>
           <div class="table-responsive">
              <table class="table table-bordered" width="100%" id="dataTable" cellspacing="0">
                <thead>
                  <tr>
                    <th>Sr No</th>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Customer Mobile No</th>
                    <th>Order Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php   $uid=$_SESSION['ADMIN_LOGIN_ID'];
                 $result=$this->db->query("select *from order_details where cust_id='$uid' order by order_id desc")->result();
                 $i=1;  foreach ($result as $row) {?>
                  <tr>
                    <td><?php echo $i++; ?></td>
                     <td><?php echo $row->Order_number; ?></td>
                    <td><?php echo $row->customer_name; ?></td>
                    <td><?php echo $row->customer_mobile; ?></td>
                      <td><?php echo $row->order_date; ?></td>
                    <td>
                    <a href="<?php echo site_url(); ?>/product-sale?view_sale_details=<?php echo $row->order_id; ?>" class="btn-primary btn-sm" title="View"> <i class="fa fa-eye"></i></a>
<a href="<?php echo site_url(); ?>/download_invoice_pages?order_id=<?php echo $row->order_id; ?>&order_number=<?php echo $row->Order_number; ?>" class="btn-success btn-sm" title="Download Invoice"> <i class="fa fa-download"></i></a>
                    </td>
                  </tr>
                                    <?php 
                      }
                     ?>
                  
                </tbody>
              </table>
            </div>
            </div>
</div>
<?php } ?>
        <!-- Area Chart Example -->
      
        
        <!-- Example Tables Card -->
             </div>
      <!-- /.container-fluid -->

    </div>
    <!-- /.content-wrapper -->

   