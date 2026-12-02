<?php  if (!isset($_SESSION['user_name'])) {
   redirect(base_url());
} ?>
<?php $data=$this->db->get_where('company',array('id'=>$_SESSION['company_id']))->result_array();?>
<div class="page-container">
<!-- START PAGE SIDEBAR -->
            <div class="page-sidebar">
                <!-- START X-NAVIGATION -->
                <ul class="x-navigation">
                    <li class="xn-logo">
                        <a href="<?php echo base_url();?>dashboard">LW SalesWise</a>
                        <a href="#" class="x-navigation-control"></a>
                    </li>


                    <li class="xn-profile">
                        
                        <div class="profile">
                            <div class="profile-image">
                                <img src="
        <?php if($_SESSION['usertype']=='super admin') 
            echo base_url('assets/company_logo/one.png');
            else
            if($data[0]['attachment'])
                echo base_url('assets/company_logo/'.$data[0]['attachment']);
            else
                echo base_url('assets/company_logo/one.png');
           ?>" alt="John Doe"/>
                            </div>
                            <div class="profile-data">
                                <div class="profile-data-name"><?=$data ? $data[0]['company_name'] : 'LWSALESWISE';?></div>
                               
                            </div>
                            
                        </div>                                                                        
                    </li>
                  
                    <?php if($_SESSION['usertype']=='super admin'){?>
                            <li title="overview of your business" class="xn-openable <?php if($this->uri->segment(1)=="dashboard"){echo " active";}?>"><a class="xn-openable <?php if($this->uri->segment(1)=="dashboard"){echo " active";}?>" href="<?php echo base_url();?>dashboard"><i class="app-menu__icon fa fa-dashboard"></i><span class="xn-text">Dashboard</span></a></li>

                            <li  title="requests for product demos" class="treeview-item <?php if($this->uri->segment(1)=="demos"){echo " active";}?>"><a class="treeview-item xn-openable <?php if($this->uri->segment(1)=="demos"){echo " active";}?>" href="<?php echo base_url();?>demos"><i class="app-menu__icon fa fa-check"></i><span class="xn-text">Demo requests</span></a></li>

                             <li title="view sent messages" class="treeview-item <?php if($this->uri->segment(2)=="sentmessages"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="sentmessages"){echo " active";}?>"  href="<?php echo base_url();?>messages/sentmessages"><i class="app-menu__icon fa fa-list"></i><span class="xn-text">Sent Messages</span></a></li>

        <li title="view received messages" class="treeview-item <?php if($this->uri->segment(2)=="receivemessages"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="receivemessages"){echo " active";}?>"   href="<?php echo base_url();?>messages/receivemessages"><i class="app-menu__icon fa fa-list"></i><span class="xn-text">Received Messages</span></a></li>

        <li title="plans for customer" class="xn-openable <?php if($this->uri->segment(1)=="plan"){echo " active";}?>" ><a class="xn-openable <?php if($this->uri->segment(1)=="plan"){echo " active";}?>" href="<?php echo base_url();?>plan"><i class="app-menu__icon fa fa-bars"></i><span class="xn-text">Plan Management</span></a></li>
        <li title="manage companies" class="xn-openable <?php if($this->uri->segment(1)=="company"){echo " active";}?>"><a class="xn-openable <?php if($this->uri->segment(1)=="company"){echo " active";}?>" href="<?php echo base_url();?>company"><i class="app-menu__icon fa fa-users"></i><span class="xn-text">Company Management</span></a></li>
        <li title="manage products" class="xn-openable <?php if($this->uri->segment(1)=="productList" || $this->uri->segment(2)=="product_actions"){echo " is-expanded active";}elseif($this->uri->segment(1)=="import_product"){echo "is-expanded active";}?>"><a  href="#" ><i class="app-menu__icon fa fa-cube"></i><span class="xn-text">Products</span><i class="xn-text treeview-indicator"></i></a>
            <ul class="treeview-menu">
                <li title="view products" class=" <?php if($this->uri->segment(1)=="productList" || $this->uri->segment(2)=="product_actions"){echo " active";}?>"><a class=" treeview-item <?php if($this->uri->segment(1)=="productList" || $this->uri->segment(2)=="product_actions"){echo " active";}?>" href="<?php echo base_url();?>productList"><i class="icon fa fa-list"></i> List  Products</a></li>
                <li title="import products" class="treeview-item <?php if($this->uri->segment(1)=="import_product"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(1)=="import_product"){echo " active";}?>" href="<?php echo base_url();?>import_product"  rel="noopener"><i class="icon fa fa-file-text"></i>Import Product</a></li>
            </ul>
        </li>

        <li title="manage customers,sales persons,delivery persons and company admins" class="treeview xn-openable <?php if($this->uri->segment(1)=="customer"){echo "active is-expanded";}elseif($this->uri->segment(1)=="sales" || $this->uri->segment(2)=="sales_person_actions"){echo "is-expanded active";}elseif($this->uri->segment(2)=="listDeliveryPerson" || $this->uri->segment(2)=="delivery_person_actions"){echo "is-expanded active";}?>"><a class="xn-openable <?php if($this->uri->segment(1)=="customer"){echo " active";}elseif($this->uri->segment(1)=="sales" || $this->uri->segment(2)=="sales_person_actions"){echo " active";}elseif($this->uri->segment(2)=="listDeliveryPerson" || $this->uri->segment(2)=="delivery_person_actions"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-laptop"></i><span class="xn-text">Persons Management</span><i class="treeview-indicator"></i></a>
                <ul class="treeview-menu">
                    <li title="manage customers" class="treeview-item <?php if($this->uri->segment(1)=="customer"){echo " active";}?>" ><a class="treeview-item <?php if($this->uri->segment(1)=="customer"){echo " active";}?>" href="<?php echo base_url();?>customer"><i class="app-menu__icon fa fa-user-circle"></i>Customer Management</a></li>
                    <li title="manage comapny admins ,sales persons" class="treeview-item <?php if($this->uri->segment(1)=="sales" || $this->uri->segment(2)=="sales_person_actions"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(1)=="sales" || $this->uri->segment(2)=="sales_person_actions"){echo " active";}?>"  href="<?php echo base_url();?>sales"><i class="app-menu__icon fa fa-user"></i>User Management</a></li>
                    <li title="manage delivery persons" class="treeview-item <?php if($this->uri->segment(2)=="listDeliveryPerson" || $this->uri->segment(2)=="delivery_person_actions"){echo " active";}?>"><a   class="treeview-item <?php if($this->uri->segment(2)=="listDeliveryPerson" || $this->uri->segment(2)=="delivery_person_actions"){echo " active";}?>" href="<?php echo base_url();?>delivery_person/listDeliveryPerson"><i class="icon fa fa-truck"></i>Delivery Person Management</a></li>
                </ul>
            </li>

        <li title="view placed orders" class="singlemenu treeview-item <?php if($this->uri->segment(2)=="orderlist" || $this->uri->segment(2)=="order_actions"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="orderlist" || $this->uri->segment(2)=="order_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/orderlist"><i class="app-menu__icon fa fa-first-order"></i><span class="xn-text">Placed Order List</span></a></li>
        <li title="manufacturers management" class="singlemenu <?php if($this->uri->segment(2)=="manufacturers" || $this->uri->segment(2)=="manufacturer_actions"){echo " active";}?>"><a  href="<?php echo base_url();?>settings/manufacturers"><i class="app-menu__icon fa fa-industry"></i><span class="xn-text">Manufacturers</span></a></li>

        <li title="brands management"  class="singlemenu <?php if($this->uri->segment(2)=="brands" || $this->uri->segment(2)=="brand_actions"){echo " active";}?>"><a href="<?php echo base_url();?>settings/brands"><i class="app-menu__icon fa fa-th-list"></i><span class="xn-text">Brands</span></a></li>

        <li title="categories management" class="singlemenu <?php if($this->uri->segment(2)=="categories" || $this->uri->segment(2)=="category_actions"){echo " active";}?>"><a  href="<?php echo base_url();?>settings/categories"><i class="app-menu__icon fa fa-folder-open"></i><span class="xn-text">Categories</span></a></li>

        <li title="product groups management" class="singlemenu <?php if($this->uri->segment(2)=="product_group" || $this->uri->segment(2)=="productgroup_actions"){echo " active";}?>"><a  href="<?php echo base_url();?>settings/product_group"><i class="app-menu__icon fa fa-cubes"></i><span class="xn-text">Products Groups</span></a></li>

        <li title="units management" class="singlemenu <?php if($this->uri->segment(2)=="units" || $this->uri->segment(2)=="unit_actions"){echo " active";}?>"><a  href="<?php echo base_url();?>settings/units"><i class="app-menu__icon fa fa-wrench"></i><span class="xn-text">Units</span></a></li>

        <li title="customer groups management" class="singlemenu <?php if($this->uri->segment(2)=="customer_group" || $this->uri->segment(2)=="customergroup_actions"){echo " active";}?>"><a  href="<?php echo base_url();?>settings/customer_group"><i class="app-menu__icon fa fa-chain"></i><span class="xn-text">Customer Group</span></a></li>

        <li title="bits/area management for salesperson" class="singlemenu <?php if($this->uri->segment(2)=="area" || $this->uri->segment(2)=="area_actions"){echo " active";}?>"><a  href="<?php echo base_url();?>settings/area"><i class="app-menu__icon fa fa-globe"></i><span class="xn-text">Bits/Area</span></a></li>
        <li title="salesperson location track" class="singlemenu <?php if($this->uri->segment(1)=="tracksaleperson"){echo " active";}?>"><a  href="<?php echo base_url();?>tracksaleperson"><i class="app-menu__icon fa fa-map-marker"></i><span class="xn-text">Track Salesperson</span></a></li>

        <li title="salesperson routes" class="singlemenu <?php if($this->uri->segment(1)=="currentlocation"){echo " active";}?>"><a  href="<?php echo base_url();?>currentlocation"><i class="app-menu__icon fa fa-map-marker"></i><span class="xn-text">Salesperson Location</span></a></li>
       <!-- <li><a class="xn-openable xn-openable <?php if($this->uri->segment(2)=="update_apk"){echo " active";}?>" href="<?php echo base_url();?>company/update_apk"><i class="app-menu__icon fa fa-mobile"></i><span class="xn-text">Manage APK Link </span></a></li>-->
       <!-- for others-->
        <?php }else { ?>


        <ul class="app-menu">
        <li  title="overview of your business" class="singlemenu treeview-item <?php if($this->uri->segment(1)=="dashboard"){echo "active";}?>" ><a class="treeview-item xn-openable <?php if($this->uri->segment(1)=="dashboard"){echo "active";}?>" href="<?php echo base_url();?>dashboard"><i class="app-menu__icon fa fa-dashboard"></i><span class="xn-text">Dashboard</span></a></li>

              <li title="Reports for sales,customers,users" class=" xn-openable treeview <?php if($this->uri->segment(2)=="best_sellers"){echo "active is-expanded";}elseif($this->uri->segment(2)=="customers"){echo "is-expanded active";}elseif($this->uri->segment(2)=="salesman"){echo "active is-expanded";}elseif($this->uri->segment(2)=="overview_chart"){echo "is-expanded active";}elseif($this->uri->segment(2)=="sales"){echo "active is-expanded";}elseif($this->uri->segment(2)=="users"){echo "is-expanded active";}elseif($this->uri->segment(2)=="daily_sales"){echo "is-expanded active";}elseif($this->uri->segment(2)=="monthly_sales"){echo "is-expanded active";}elseif($this->uri->segment(2)=="gst"){echo "active is-expanded";}elseif($this->uri->segment(2)=="products"){echo "is-expanded active";}elseif($this->uri->segment(2)=="payments"){echo "active is-expanded";}elseif($this->uri->segment(2)=="gstr1"){echo "is-expanded active";}elseif($this->uri->segment(2)=="distribution"){echo "active is-expanded";}elseif($this->uri->segment(2)=="expense"){echo "is-expanded active";}?>"><a class="xn-openable <?php if($this->uri->segment(2)=="best_sellers"){echo "active";}elseif($this->uri->segment(2)=="customers"){echo " active";}elseif($this->uri->segment(2)=="salesman"){echo " active";}elseif($this->uri->segment(2)=="overview_chart"){echo "active";}elseif($this->uri->segment(2)=="sales"){echo "active";}elseif($this->uri->segment(2)=="users"){echo "active";}elseif($this->uri->segment(2)=="daily_sales"){echo "active";}elseif($this->uri->segment(2)=="monthly_sales"){echo "active";}elseif($this->uri->segment(2)=="products"){echo "active";}elseif($this->uri->segment(2)=="payments"){echo "active";}elseif($this->uri->segment(2)=="gst"){echo "active";}elseif($this->uri->segment(2)=="gstr1"){echo "active";}elseif($this->uri->segment(2)=="distribution"){echo "active";}elseif($this->uri->segment(2)=="expense"){echo " active";}elseif($this->uri->segment(2)=="salesman"){echo "active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-bar-chart-o"></i><span class="xn-text">Reports</span><i class="treeview-indicator"></i></a>
            <ul class="xn-openable">
                <li class="<?php if($this->uri->segment(2)=="overview_chart"){echo " active";}?>"  title="overview chart of companies and sales persons" ><a class="treeview-item <?php if($this->uri->segment(2)=="overview_chart"){echo " active";}?>" href="<?php echo base_url();?>reports/overview_chart"><i class="icon fa fa-bars"></i> Overview Chart</a></li>
                <li title="report for best seller products" class="<?php if($this->uri->segment(2)=="best_sellers"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="best_sellers"){echo " active";}?>" href="<?php echo base_url();?>reports/best_sellers"><i class="icon fa fa-line-chart"></i> Best Sellers</a></li>
                <li title="customer report" class="treeview-item <?php if($this->uri->segment(2)=="customers"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="customers"){echo " active";}?>" href="<?php echo base_url();?>reports/customers"><i class="icon fa fa-users"></i> Customer Report</a></li>
                <li title="salesman report" class="treeview-item <?php if($this->uri->segment(2)=="salesman"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="salesman"){echo " active";}?>" href="<?php echo base_url();?>reports/salesman"><i class="icon fa fa-users"></i>Salesman Report</a></li>
                <li title="staff report" class="treeview-item <?php if($this->uri->segment(2)=="users"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="users"){echo " active";}?>" href="<?php echo base_url();?>reports/users"><i class="icon fa fa-users"></i> Staff Report</a></li>
                <li title="sales report" class="treeview-item <?php if($this->uri->segment(2)=="sales"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="sales"){echo " active";}?>"  href="<?php echo base_url();?>reports/sales"><i class="icon fa fa-inr"></i> Sales Report</a></li>
                <li title="daily sales report" class="treeview-item <?php if($this->uri->segment(2)=="daily_sales"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="daily_sales"){echo " active";}?>" href="<?php echo base_url();?>reports/daily_sales"><i class="icon fa fa-calendar"></i> Daily Sales</a></li>
                <li title="monthly sales report" class="treeview-item <?php if($this->uri->segment(2)=="monthly_sales"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="monthly_sales"){echo " active";}?>" href="<?php echo base_url();?>reports/monthly_sales"><i class="icon fa fa-calendar"></i> Monthly Sales</a></li>
                <li title="Product sales report" class="treeview-item <?php if($this->uri->segment(2)=="gst"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="gst"){echo " active";}?>" href="<?php echo base_url();?>reports/gst"><i class="icon fa fa-inr"></i> Product sale report</a></li> 
                <li title="staff report" class="treeview-item <?php if($this->uri->segment(2)=="products"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="products"){echo " active";}?>" href="<?php echo base_url();?>reports/products"><i class="icon fa fa-barcode"></i> Product Sale Report</a></li>
                <li title="payments report" class="treeview-item <?php if($this->uri->segment(2)=="payments"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="payments"){echo " active";}?>"  href="<?php echo base_url();?>reports/payments"><i class="icon fa fa-money"></i> Payments Report</a></li>
                <li title="GSTR1 report" class="treeview-item <?php if($this->uri->segment(2)=="gstr1"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="gstr1"){echo " active";}?>" href="<?php echo base_url();?>reports/gstr1"><i class="icon fa fa-inr"></i> GSTR 1 Report</a></li>
                <li title="distribuation report" class="treeview-item <?php if($this->uri->segment(2)=="distribution"){echo "active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="distribution"){echo "active";}?>"  href="<?php echo base_url();?>reports/distribution"><i class="icon fa fa-shopping-cart"></i> Distribuation Report</a></li>   
                <li title="expenses report" class="treeview-item <?php if($this->uri->segment(2)=="expense"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="expense"){echo " active";}?>" href="<?php echo base_url();?>reports/expense"><i class="icon fa fa-inr"></i> Expense Report</a></li>             
            </ul>
        </li>

        <li title="manage products" class="xn-openable treeview <?php if($this->uri->segment(1)=="productList"){echo "active is-expanded";}elseif($this->uri->segment(1)=="add_product"){echo "is-expanded active";}elseif($this->uri->segment(1)=="import_product"){echo "active is-expanded";}
            elseif($this->uri->segment(2)=="manufacturers"){echo "active is-expanded";}
            elseif($this->uri->segment(2)=="brands"){echo "active is-expanded";}
            elseif($this->uri->segment(2)=="categories"){echo "active is-expanded";}
            elseif($this->uri->segment(2)=="product_group"){echo "active is-expanded";}
            elseif($this->uri->segment(2)=="product_group"){echo "active is-expanded";}
            elseif($this->uri->segment(2)=="units"){echo "active is-expanded";}

        ?>"><a class="xn-openable <?php if($this->uri->segment(1)=="productList"){echo " active";}elseif($this->uri->segment(1)=="add_product"){echo " active";}elseif($this->uri->segment(1)=="import_product"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cube"></i><span class="xn-text">Products</span><i class="treeview-indicator"></i></a>
            <ul class="xn-openable is-expanded">
                <li title="view products" class="treeview-item  <?php if($this->uri->segment(1)=="productList"){echo " active";}?>" ><a class="treeview-item  <?php if($this->uri->segment(1)=="productList"){echo " active";}?>"  href="<?php echo base_url();?>productList"><i class="icon fa fa-list"></i> List  Products</a></li>
                <li title="add product" class="treeview-item  <?php if($this->uri->segment(1)=="add_product"){echo " active";}?>" ><a class="treeview-item  <?php if($this->uri->segment(1)=="add_product"){echo " active";}?>"  href="<?php echo base_url();?>add_product"  rel="noopener"><i class="icon fa fa-plus-circle"></i>Add Product</a></li>
                <li title="import products CSV" class="treeview-item  <?php if($this->uri->segment(1)=="import_product"){echo " active";}?>" ><a class="treeview-item  <?php if($this->uri->segment(1)=="import_product"){echo " active";}?>" href="<?php echo base_url();?>import_product"  rel="noopener"><i class="icon fa fa-file-text"></i>Import Product</a></li>

                    <li title="manage manufacturers" class="treeview-item <?php if($this->uri->segment(2)=="manufacturers"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="manufacturers"){echo " active";}?>" href="<?php echo base_url();?>settings/manufacturers"><i class="app-menu__icon fa fa-industry"></i><span class="xn-text">Manufacturers</span></a></li>

        <li title="manage brands" class="treeview-item <?php if($this->uri->segment(2)=="brands"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="brands"){echo " active";}?>"  href="<?php echo base_url();?>settings/brands"><i class="app-menu__icon fa fa-th-list"></i><span class="xn-text">Brands</span></a></li>

        <li title="manage categories" class="treeview-item <?php if($this->uri->segment(2)=="categories"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="categories"){echo " active";}?>" href="<?php echo base_url();?>settings/categories"><i class="app-menu__icon fa fa-folder-open"></i><span class="xn-text">Categories</span></a></li>

        <li title="manage product groups" class="treeview-item <?php if($this->uri->segment(2)=="product_group"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="product_group"){echo " active";}?>" href="<?php echo base_url();?>settings/product_group"><i class="app-menu__icon fa fa-cubes"></i><span class="xn-text">Products Groups</span></a></li>

        <li title="manage units" class="treeview-item <?php if($this->uri->segment(2)=="units"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="units"){echo " active";}?>" href="<?php echo base_url();?>settings/units"><i class="app-menu__icon fa fa-wrench"></i><span class="xn-text">Units</span></a></li>
            </ul>
        </li>

            <li title="manage persons"  class="treeview xn-openable <?php if($this->uri->segment(1)=="customer"){echo "active is-expanded";}elseif($this->uri->segment(1)=="sales"){echo "is-expanded active";}elseif($this->uri->segment(2)=="listDeliveryPerson"){echo "is-expanded active";}
            elseif($this->uri->segment(2)=="area"){echo "active";}
            elseif($this->uri->segment(2)=="city"){echo "active";}
            elseif($this->uri->segment(2)=="viewtarget"){echo "active";}
            elseif($this->uri->segment(2)=="setTarget"){echo "active";}
            elseif($this->uri->segment(2)=="customer_group"){echo "active";}

            ?>">


                <a class="treeview-item <?php if($this->uri->segment(1)=="customer"){echo " active";}elseif($this->uri->segment(1)=="sales"){echo " active";}
            elseif($this->uri->segment(2)=="listDeliveryPerson"){echo " active";}
            

            ?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-laptop"></i><span class="xn-text">Persons Management</span><i class="treeview-indicator"></i></a>
                <ul class="xn-openable">
                    <li title="manage customers" class="treeview-item <?php if($this->uri->segment(1)=="customer"){echo " active";}?>"><a   class="treeview-item <?php if($this->uri->segment(1)=="customer"){echo " active";}?>" href="<?php echo base_url();?>customer"><i class="icon fa fa-user-circle"></i>Customer Management</a></li>
                    <li title="manage sales persons" class="treeview-item <?php if($this->uri->segment(1)=="sales"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(1)=="sales"){echo " active";}?>"  href="<?php echo base_url();?>sales/"><i class="icon fa fa-user"></i>User Management</a></li>
                    <li title="manage delivery persons" class="treeview-item <?php if($this->uri->segment(2)=="listDeliveryPerson"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="listDeliveryPerson"){echo " active";}?>" href="<?php echo base_url();?>delivery_person/listDeliveryPerson"><i class="icon fa fa-truck"></i>Delivery Person Mgmt</a></li>


                     <li title="manage bits/area" class="treeview-item <?php if($this->uri->segment(2)=="area"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="area"){echo " active";}?>"  href="<?php echo base_url();?>settings/area"><i class="app-menu__icon fa fa-globe"></i><span class="xn-text">Bits/Area</span></a></li>

                      <li title="manage city" class="treeview-item <?php if($this->uri->segment(2)=="city"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="city"){echo " active";}?>"  href="<?php echo base_url();?>settings/city"><i class="app-menu__icon fa fa-globe"></i><span class="xn-text">City</span></a></li>

                     <li title="manage targets for salesperson" class="treeview-item <?php if($this->uri->segment(2)=="viewtarget"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="viewtarget"){echo " active";}?>"  href="<?php echo base_url();?>target/viewtarget"><i class="icon fa fa-list"></i><span class="xn-text">View Targets</span></a></li>

                         <li title="set targets for salesperson" class="treeview-item <?php if($this->uri->segment(2)=="setTarget"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="setTarget"){echo " active";}?>"  href="<?php echo base_url();?>target/setTarget"><i class="icon fa fa-plus-circle"></i><span class="xn-text">Set Target</span></a></li>

       
        <li title="manage customer groups" class="treeview-item <?php if($this->uri->segment(2)=="customer_group"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="customer_group"){echo " active";}?>"  href="<?php echo base_url();?>settings/customer_group"><i class="app-menu__icon fa fa-chain"></i><span class="xn-text">Customer Group</span></a></li>

                </ul>
            </li>

        <li title="view placed orders" class="singlemenu treeview-item <?php if($this->uri->segment(2)=="orderlist"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="orderlist"){echo " active";}?>" href="<?php echo base_url();?>settings/orderlist"><i class="app-menu__icon fa fa-first-order"></i><span class="xn-text">Placed Order List</span></a></li>

          <li title="assgin invoices to delivery persons" class="singlemenu treeview-item  <?php if($this->uri->segment(2)=="assignedInvoices"){echo " active";}?>"><a class="treeview-item  <?php if($this->uri->segment(2)=="assignedInvoices"){echo " active";}?>" href="<?php echo base_url();?>delivery_person/assignedInvoices"><i class="app-menu__icon fa fa-clipboard"></i><span class="xn-text">Assigned Invoices Info</span></a></li>    

        <li title="view sent messages" class="singlemenu treeview-item <?php if($this->uri->segment(2)=="sentmessages"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="sentmessages"){echo " active";}?>" href="<?php echo base_url();?>messages/sentmessages"><i class="app-menu__icon fa fa-list"></i><span class="xn-text">Sent Messages</span></a></li>

        <li title="view received messages" class="singlemenu treeview-item <?php if($this->uri->segment(2)=="receivemessages"){echo " active";}?>"><a  class="treeview-item  <?php if($this->uri->segment(2)=="receivemessages"){echo " active";}?>" href="<?php echo base_url();?>messages/receivemessages"><i class="app-menu__icon fa fa-list"></i><span class="xn-text">Received Messages</span></a></li>

       

       

        <li title="manage expense categories" class="singlemenu treeview-item  <?php if($this->uri->segment(1)=="expense" && $this->uri->segment(2)=="category"){echo " active";}?>"><a class="treeview-item  <?php if($this->uri->segment(1)=="expense" && $this->uri->segment(2)=="category"){echo " active";}?>"  href="<?php echo base_url();?>expense/category"><i class="app-menu__icon fa fa-folder-open"></i><span class="xn-text">Expense Categories</span></a></li>

        <li title="manage expenses" class="singlemenu treeview-item <?php if($this->uri->segment(1)=="expense" && $this->uri->segment(2)=="list_expenses"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(1)=="expense" && $this->uri->segment(2)=="list_expenses"){echo " active";}?>" href="<?php echo base_url();?>expense/list_expenses"><i class="app-menu__icon fa fa-inr"></i><span class="xn-text">List Expenses</span></a></li>
        
        <li title="manage marketing material" class="xn-openable <?php if($this->uri->segment(2)=="addProductDetails"){echo "active is-expanded";}elseif($this->uri->segment(2)=="getlist"){echo "is-expanded active";}elseif($this->uri->segment(1)=="StoreDisplay"){echo "is-expanded active";}elseif($this->uri->segment(2)=="addstock"){echo " active is-expanded";}elseif($this->uri->segment(2)=="list_stock"){echo "active is-expanded";}elseif($this->uri->segment(2)=="distribution_info"){echo "active is-expanded";}?>"><a class="xn-openable <?php if($this->uri->segment(2)=="addProductDetails"){echo " active";}elseif($this->uri->segment(2)=="getlist"){echo " active";}elseif($this->uri->segment(2)=="addstock"){echo " active";}elseif($this->uri->segment(2)=="list_stock"){echo " active";}elseif($this->uri->segment(2)=="distribution_info"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-shopping-bag"></i><span class="xn-text">Marketing Material</span><i class="treeview-indicator"></i></a>
            <ul class="xn-openable">
                <li title="view advertising material" class="treeview-item <?php if($this->uri->segment(2)=="getlist"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="getlist"){echo " active";}?>"   href="<?php echo base_url();?>marketing/getlist"><i class="icon fa fa-list"></i>List Adv Material</a></li>
                <li title="add marketing material" class="treeview-item <?php if($this->uri->segment(2)=="addProductDetails"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="addProductDetails"){echo " active";}?>"  href="<?php echo base_url();?>marketing/addProductDetails"><i class="icon fa fa-plus-circle"></i>Add Adv Product</a></li>
                <li title="view marketing material stock" class="treeview-item <?php if($this->uri->segment(2)=="list_stock"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="list_stock"){echo " active";}?>"  href="<?php echo base_url();?>marketing/list_stock"><i class="icon fa fa-list"></i>List Stock</a></li>
                <li title="add advertising  stock" class="treeview-item <?php if($this->uri->segment(2)=="addstock"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(2)=="addstock"){echo " active";}?>"  href="<?php echo base_url();?>marketing/addstock"><i class="icon fa fa-plus-circle"></i>Add Adv Stock</a></li>
                <li title="distribute advertising  stock" class="treeview-item <?php if($this->uri->segment(2)=="distribution_info"){echo " active";}?>"><a  class="treeview-item <?php if($this->uri->segment(2)=="distribution_info"){echo " active";}?>" href="<?php echo base_url();?>marketing/distribution_info"><i class="icon fa fa-shopping-cart"></i>Distribution Information</a></li>
                <li title="store display management" class="treeview-item <?php if($this->uri->segment(1)=="StoreDisplay"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(1)=="StoreDisplay"){echo " active";}?>"  href="<?php echo base_url();?>StoreDisplay"><i class="icon fa fa-shopping-cart"></i>Store Display</a></li>
               
                </ul>
            </li>




        <li title="sales person routes" class="singlemenu treeview-item <?php if($this->uri->segment(1)=="tracksaleperson"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(1)=="tracksaleperson"){echo " active";}?>"  href="<?php echo base_url();?>tracksaleperson"><i class="app-menu__icon fa fa-map-marker"></i><span class="xn-text">Track Salesperson</span></a></li>
        <li title="track sales person location" class="singlemenu treeview-item <?php if($this->uri->segment(1)=="currentlocation"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(1)=="currentlocation"){echo " active";}?>"  href="<?php echo base_url();?>currentlocation"><i class="app-menu__icon fa fa-map-marker"></i><span class="xn-text">Salesperson Location</span></a></li>
  
        <li title="system settings" class="singlemenu treeview-item <?php if($this->uri->segment(1)=="company_settings"){echo " active";}?>"><a class="treeview-item <?php if($this->uri->segment(1)=="company_settings"){echo " active";}?>" href="<?php echo base_url();?>company_settings"><i class="app-menu__icon fa fa-safari"></i><span class="xn-text">Settings</span></a></li>
       
    </ul>
    <?php } ?>
                    
                </ul>
                <!-- END X-NAVIGATION -->


            </div>
            <!-- END PAGE SIDEBAR -->

             <!-- PAGE CONTENT -->
            <div class="page-content">

                 <!-- START X-NAVIGATION VERTICAL -->
                <ul class="x-navigation x-navigation-horizontal x-navigation-panel">
                    <!-- TOGGLE NAVIGATION -->
                    <li class="xn-icon-button">
                        <a href="#" class="x-navigation-minimize"><span class="fa fa-dedent"></span></a>
                    </li>
                    <!-- END TOGGLE NAVIGATION -->
                    <!-- SEARCH 
                    <li class="xn-search">
                        <form role="form">
                            <input type="text" name="search" placeholder="Search..."/>
                        </form>
                    </li>   
                    END SEARCH -->                    
                    <!-- POWER OFF -->
                    <li class="xn-icon-button pull-right last">
                        <a href="#"><span class="fa fa-power-off"></span></a>
                        <ul class="xn-drop-left animated zoomIn">
                            <li><a href="<?php echo base_url();?>login/changePassword/<?php echo $_SESSION['user_id'] ?>"><span class="fa fa-lock"></span> Change Password</a></li>
                            <li><a href="<?php echo base_url();?>login/logout" ><span class="fa fa-sign-out"></span> Logout</a></li>
                        </ul>                        
                    </li> 
                    <!-- END POWER OFF -->                    
                    <!-- MESSAGES 
                    <li class="xn-icon-button pull-right">
                        <a href="#"><span class="fa fa-comments"></span></a>
                        <div class="informer informer-danger">4</div>
                        <div class="panel panel-primary animated zoomIn xn-drop-left xn-panel-dragging">
                            <div class="panel-heading">
                                <h3 class="panel-title"><span class="fa fa-comments"></span> Messages</h3>                                
                                <div class="pull-right">
                                    <span class="label label-danger">4 new</span>
                                </div>
                            </div>
                            <div class="panel-body list-group list-group-contacts scroll" style="height: 200px;">
                                <a href="#" class="list-group-item">
                                    <div class="list-group-status status-online"></div>
                                    <img src="assets/images/users/user2.jpg" class="pull-left" alt="John Doe"/>
                                    <span class="contacts-title">John Doe</span>
                                    <p>Praesent placerat tellus id augue condimentum</p>
                                </a>
                                <a href="#" class="list-group-item">
                                    <div class="list-group-status status-away"></div>
                                    <img src="assets/images/users/user.jpg" class="pull-left" alt="Dmitry Ivaniuk"/>
                                    <span class="contacts-title">Dmitry Ivaniuk</span>
                                    <p>Donec risus sapien, sagittis et magna quis</p>
                                </a>
                                <a href="#" class="list-group-item">
                                    <div class="list-group-status status-away"></div>
                                    <img src="assets/images/users/user3.jpg" class="pull-left" alt="Nadia Ali"/>
                                    <span class="contacts-title">Nadia Ali</span>
                                    <p>Mauris vel eros ut nunc rhoncus cursus sed</p>
                                </a>
                                <a href="#" class="list-group-item">
                                    <div class="list-group-status status-offline"></div>
                                    <img src="assets/images/users/user6.jpg" class="pull-left" alt="Darth Vader"/>
                                    <span class="contacts-title">Darth Vader</span>
                                    <p>I want my money back!</p>
                                </a>
                            </div>     
                            <div class="panel-footer text-center">
                                <a href="pages-messages.html">Show all messages</a>
                            </div>                            
                        </div>                        
                    </li>
                    END MESSAGES -->
                    <!-- TASKS 
                    <li class="xn-icon-button pull-right">
                        <a href="#"><span class="fa fa-tasks"></span></a>
                        <div class="informer informer-warning">3</div>
                        <div class="panel panel-primary animated zoomIn xn-drop-left xn-panel-dragging">
                            <div class="panel-heading">
                                <h3 class="panel-title"><span class="fa fa-tasks"></span> Tasks</h3>                                
                                <div class="pull-right">
                                    <span class="label label-warning">3 active</span>
                                </div>
                            </div>
                            <div class="panel-body list-group scroll" style="height: 200px;">                                
                                <a class="list-group-item" href="#">
                                    <strong>Phasellus augue arcu, elementum</strong>
                                    <div class="progress progress-small progress-striped active">
                                        <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100" style="width: 50%;">50%</div>
                                    </div>
                                    <small class="text-muted">John Doe, 25 Sep 2015 / 50%</small>
                                </a>
                                <a class="list-group-item" href="#">
                                    <strong>Aenean ac cursus</strong>
                                    <div class="progress progress-small progress-striped active">
                                        <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 80%;">80%</div>
                                    </div>
                                    <small class="text-muted">Dmitry Ivaniuk, 24 Sep 2015 / 80%</small>
                                </a>
                                <a class="list-group-item" href="#">
                                    <strong>Lorem ipsum dolor</strong>
                                    <div class="progress progress-small progress-striped active">
                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100" style="width: 95%;">95%</div>
                                    </div>
                                    <small class="text-muted">John Doe, 23 Sep 2015 / 95%</small>
                                </a>
                                <a class="list-group-item" href="#">
                                    <strong>Cras suscipit ac quam at tincidunt.</strong>
                                    <div class="progress progress-small">
                                        <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%;">100%</div>
                                    </div>
                                    <small class="text-muted">John Doe, 21 Sep 2015 /</small><small class="text-success"> Done</small>
                                </a>                                
                            </div>     
                            <div class="panel-footer text-center">
                                <a href="pages-tasks.html">Show all tasks</a>
                            </div>                            
                        </div>                        
                    </li>
                    END TASKS -->
                    <!-- LANG BAR 
                    <li class="xn-icon-button pull-right">
                        <a href="#"><span class="flag flag-gb"></span></a>
                        <ul class="xn-drop-left xn-drop-white animated zoomIn">
                            <li><a href="#"><span class="flag flag-gb"></span> English</a></li>
                            <li><a href="#"><span class="flag flag-de"></span> Deutsch</a></li>
                            <li><a href="#"><span class="flag flag-cn"></span> Chinese</a></li>
                        </ul>                        
                    </li> 
                   END LANG BAR -->
                </ul>
                <!-- END X-NAVIGATION VERTICAL -->   
               

                    <!-- main content -->
                
                    