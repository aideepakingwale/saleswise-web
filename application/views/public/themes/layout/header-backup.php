<div class="header-top">
	
	   <div class="wrap"> 
			  <div class="header-top-left">
              	   <div class="pull-left"><i class="fa fa-globe" style="color:#ffffff;padding: 8px;"></i></div>
			  	   <div class="box">                   	  
   				      <select tabindex="4" class="dropdown">
							<option value=""  value="">Language</option>
							<option value="1">English</option>
							<option value="2">French</option>
							<option value="3">German</option>
					  </select>
   				    </div>
   				    <div class="col-md-9 col-sm-8 col-xs-12">
   				        <!--<select tabindex="4" class="dropdown">
							<option value="" value="">Currency :</option>
							<option value="1">$ Dollar</option>
							<option value="2">€ Euro</option>
						</select>--> 
                        
                        <ul class="exo-menu">
                        	<li class="mega-drop-down"><a href="#"><i class="fa fa-phone"></i> 24/7 Support</a>
								<div class="animated fadeIn mega-menu">
									<div class="mega-menu-wrap">
										<div class="row">
											<div class="col-md-12">											
												<div class="col-md-6 col-sm-12 col-xs-12 callus">
													<h4 class="row mega-title">Call Us</h4>		
													<p class="tit-megamenu">Call Our Award Winning Support 24/7</p>
													<p class="number"><a>+91-1234567890</a></p>
													<p class="tit-megamenu1">Global Directory</p>
													<p class="number">Phone numbers and hours</p>
												</div>
												<div class="col-md-6 col-sm-12 col-xs-12 mailus">
													<h4 class="row mega-title">Mail Us</h4>		
													<p class="tit-megamenu">Call Our Award Winning Support 24/7</p>
													<p class="number"><a>hr@abellelectrosoft.com</a></p>													
												</div>																				
											</div>
										</div>	
									</div>
								</div>
							</li>
                        </ul>                                                              
   				    </div>
                    
   				    <div class="clear"></div>
   			 </div>
			 <div class="cssmenu">
				<ul>					
					<li class="active" data-toggle="modal" data-target="#login-modal"><a>Log In</a></li> |
					<li data-toggle="modal" data-target="#login-modal-1"><a>Sign Up</a></li>
				</ul>
				<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel" id="login-modal">
				  <div class="modal-dialog" role="document">
					<div class="modal-content modal-sm">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove"></span></button>
							<h4 class="modal-title" id="Login">Customer login</h4>
						</div>
						<div class="modal-body">
                          <div class="alert alert-danger" id="errormessages" style="display:none;"></div>
							<form id="customer_login" method="post">
								<div class="form-group">
									<input type="text" class="form-control" name="customer_email" id="customer_email1" onchange="customer_email1r();" placeholder="email">
                                    <span id="customer_email1r" style="color:red;"></span>
								</div>
								<div class="form-group">
									<input type="password" class="form-control" id="customer_password1" onchange="customer_password1r();" name="customer_password" placeholder="password">
                                      <span id="customer_password1r" style="color:red;"></span>
								</div>

								<p class="text-center">
									<button class="btn btn-primary" type="button" onclick="return customer_logins();"><i class="fa fa-sign-in"></i> Log in</button>
								</p>

							</form>

							<p class="text-center text-muted">Not registered yet?</p>
							<p class="text-center text-muted"><a href="#"><strong>Register now</strong></a>! It is easy and done in 1&nbsp;minute and gives you access to special discounts and much more!</p>

						</div>				
					  </div>					  
					</div><!-- /.modal-content -->
				  </div><!-- /.modal-dialog -->
				</div><!-- /.modal -->
				
                <script>
          function customer_logins(){
			//  alert();
			//  return false;
	  var customer_email=$("#customer_email1").val();
	  var customer_password=$("#customer_password1").val();
		var emailpattern = /^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/;
		 if(customer_email==""){
		 $("#customer_email1r").html("please enter email address");
		 $("#customer_email1").focus();
		 return false;  
		}
		var customer_email = customer_email.toLowerCase();
		if (emailpattern.test(customer_email) == false){
		$("#customer_email1r").html("Please enter valid email address");					       
		return false;
		}
		
		 if(customer_password==""){
		 $("#customer_password1r").html("Please enter password");
		 $("#customer_password1").focus();
		 return false;  
		}
	   var formData = new FormData($("#customer_login")[0]);
			$.ajax({   
				url:"<?php echo site_url(); ?>Audit_Master_Controller/login_customer123",
				type: "POST",
				data : formData,
				async: true,
				cache: false,
				contentType: false,
				processData: false,
				success: function(data){
					if(data==0){
						$("#errormessages").show();
					 $("#errormessages").html("Email ID Or Password Incorrect");
					 $(document).ready(function(e) { setTimeout(function(){ $("#errormessages").fadeOut('slow') }, 10000);  });
					 return false;
					 } else{
						
						//var userid='<?php echo $_SESSION['user_id'];?>';
						//var login_user_id='<?php echo $_SESSION['login_user_id'];?>';
						//var useremails='<?php echo $_SESSION['CUSTOMER_EMAIL'];?>';
						//var usermobile='<?php echo $_SESSION['customer_mobile_no'];?>';
						//var userstype='<?php echo $_SESSION['UserTypeName'];?>';
						//var new_database='<?php echo $_SESSION['DATABASE_NAME'];?>';
						//var new_database_users='<?php echo $_SESSION['DATABASE_USERNAME'];?>';
						//var new_database_passwrod='<?php $_SESSION['DATABASE_PASSWORD'];?>'; 
			     // 	window.location='http://localhost/audit/login.php?userid='+userid+'&users_login='+login_user_id+'&useremails='+useremails+'&usermobile='+usermobile+'&userstype='+userstype+'&new_database='+new_database+'&new_database_users='+new_database_users+'&new_database_passwrod='+new_database_passwrod;
				
					return false;
					}
					
				   }
			  });
	}
	
                </script>
                
                
				<div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="gridSystemModalLabel" id= "login-modal-1">
				  <div class="modal-dialog" role="document">
					<div class="modal-content modal-sm">
						<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove"></span></button>							
							<h4 class="modal-title" id="Login">Register Here</h4>
						</div>
						<div class="modal-body">
                        <div class="alert alert-danger" id="duplicationemails" style="display:none;"></div>
							<form action="#" method="post" id="registration_customers" enctype="multipart/form-data">
								<div class="form-group">
									<input type="text" class="form-control"name="customer_name" id="customer_name" onChange="customer_namer()" placeholder="Full Name">                           <span  id="customer_namer" style="color:red;"></span>
				           				</div>								
								<div class="form-group">
									<input type="email" class="form-control" name="customer_email" id="customer_email"  onChange="customer_emailr()" placeholder="Email-Id">
                                    <span  id="customer_emailr" style="color:red;"></span>
								</div>
								<div class="form-group">
							<input type="text" class="form-control" name="customer_mobile_no" id="customer_mobile_no" onChange="customer_mobile_nor()" placeholder="Contact No."><span  id="customer_mobile_nor" style="color:red;"></span>
								</div>	
								<div class="form-group">
									<input type="password" class="form-control" name="customer_password" id="customer_password" onChange="customer_passwordr()" placeholder="Password"> <span  id="customer_passwordr" style="color:red;"></span>
								</div>
								<div class="form-group">
									<input type="password" class="form-control" id="confirm_passord" name="confirm_passord" onchange="confirm_passordr()" placeholder="Confirm password">
                                  <span  id="confirm_passordr" style="color:red;"></span>
								</div>
								<p class="text-center">
									<button class="btn btn-primary" type="button" onclick="return registration_customers();"><i class="fa fa-sign-in"></i> Register</button>
								</p>

							</form>

							<p class="text-center text-muted">Already member? <a href="#"><strong>Login now</strong></a>!</p>
							

						</div>				
					  </div>	<!-- /.modal-content -->
				  </div><!-- /.modal-dialog -->
				</div><!-- /.modal -->
			</div>
			<div class="clear"></div>
 		</div>
        <div class="header-bottom">
	    <div class="wrap">
			<div class="header-bottom-left">
				<div class="logo">
					<a href="index.html"><img src="<?php echo base_url(); ?>assets/images/logo.png" alt="" class="logimg"/></a>
				</div>
				<div class="menu">
	            <ul class="megamenu skyblue">
                    <li class="active grid"><a href="index.html">Home</a></li>
                    <li><a class="color4" href="#">Plans</a>
                        <div class="megapanel">
                            <div class="row">
                                <div class="col1">
                                    <div class="h_nav">
                                        <h4>Audit Plans</h4>
                                        <p class="menu-p">Plans Lorel epsum Plans Lorel epsum Plans Lorel epsum Plans Lorel epsum</p>
										<p class="menu-p"><a href="#" class="btn btn-info"> Read More..</a></p>
                                    </div>							
                                </div>
                                <div class="col1">
                                    <div class="h_nav">
                                        <h4>Plans List</h4>
                                        <ul>
                                            <li><a href="#">Basic Plan</a></li>
                                            <li><a href="#">Silver Plan</a></li>
                                            <li><a href="#">Gold Plan</a></li>
                                            <li><a href="#">Platinum Plan</a></li>
                                        </ul>	
                                    </div>							
                                </div>                                
                              </div>
                            </div>
                        </li>				
                        <li><a class="color5" href="#">Product</a>
							<div class="megapanel">
								<div class="col1">
                                    <div class="h_nav">
                                        <h4>Product Details</h4>
                                        <p class="menu-p">Plans Lorel epsum Plans Lorel epsum Plans Lorel epsum Plans Lorel epsum</p>
										<p class="menu-p"><a href="#" class="btn btn-info"> Read More..</a></p>
                                    </div>							
                                </div>
                                <div class="col1">
                                    <div class="h_nav">
                                        <h4>List Of Products</h4>
                                        <ul>
                                            <li><a href="#">Heart-Shaped</a></li>
                                            <li><a href="#">Square-Shaped</a></li>
                                            <li><a href="#">Round-Shaped</a></li>
                                            <li><a href="#">Oval-Shaped</a></li>
                                        </ul>	
                                    </div>							
                                </div>                                
                            </div>
                        </li>
                        <li><a class="color6">Offers</a>
							<div class="megapanel">
								<div class="row">
									<div class="col1">
										<div class="h_nav">
											<h4>Offers</h4>
											<p class="menu-p">Plans Lorel epsum Plans Lorel epsum Plans Lorel epsum Plans Lorel epsum</p>
											<p class="menu-p"><a href="#" class="btn btn-info"> Read More..</a></p>
										</div>							
									</div>
									<div class="col1">
										<div class="h_nav">
											<h4>Plans List</h4>
											<ul>
												<li><a href="#">Offer 1</a></li>
												<li><a href="#">Offer 1 Plan</a></li>
												<li><a href="#">Offer 1 Plan</a></li>
												<li><a href="#">Offer 1 Plan</a></li>
											</ul>	
										</div>							
									</div>                                
								 </div>                            
                            </div>
						</li>
                        <li><a class="color7" href="other.html">FAQ</a></li>
                 </ul>
			</div>
		</div>
	   <div class="header-bottom-right">
         <div class="search">	  
				<input type="text" name="s" class="textbox" value="Search" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Search';}">
				<input type="submit" value="Subscribe" id="submit" name="submit">
				<div id="response"> </div>
		 </div>
	  <div class="tag-list">
	    <!-- <ul class="icon1 sub-icon1 profile_img">
			<li><a class="active-icon c1" href="#"> </a>
				<ul class="sub-icon1 list">
					<li><h3>sed diam nonummy</h3><a href=""></a></li>
					<li><p>Lorem ipsum dolor sit amet, consectetuer  <a href="">adipiscing elit, sed diam</a></p></li>					
				</ul>
			</li>
		</ul> -->
		<ul class="icon1 sub-icon1 profile_img">
			<li><a class="active-icon c2" href="#"> </a>
				<ul class="sub-icon1 list">
					<li><h3>No Products</h3><a href=""></a></li>
					<li><p>Lorem ipsum dolor sit amet, consectetuer  <a href="">adipiscing elit, sed diam</a></p></li>
				</ul>
			</li>
		</ul>
        <?php $system_id= $_SERVER['SERVER_ADDR'];  $cart_count=$this->db->query("select *from cart where system_session_id='$system_id'")->result();	 ?>
	    <ul class="last"><li><a href="#"><span id="cart_id"> Cart(<?php echo count($cart_count); ?>)</span></a></li></ul>
	  </div>
    </div>
     <div class="clear"></div>
     </div>
	</div>
    <div class="alert alert-success success-message" id="success-message" style="display:none;"></div>
    <div class="alert alert-danger success-dangers" id="error_message" style="display:none;"></div>
    