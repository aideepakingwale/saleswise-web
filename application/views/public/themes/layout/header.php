<?php  if (!isset($_SESSION['user_name'])) {
   redirect(base_url());
} ?>
<?php $data=$this->db->get_where('company',array('id'=>$_SESSION['company_id']))->result_array();?>
<?php if($_SESSION['usertype']!='super admin')
//$plan=$this->db->get_where('plan',array('id'=>$data[0]['plan']))->result_array();
?>
<!-- Navbar-->
<header class="app-header"><a class="app-header__logo" href="<?php echo base_url();?>dashboard" style="background-color: #000;"><img src="<?php echo base_url();?>assets/images/logo.png" alt="logo" width="175px" height="45px" style="margin-bottom: 5px;"></a>
    <!-- Sidebar toggle button--><a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
    <!-- <a class="app-menu__item" style="<?php if($_SESSION['usertype']=='super admin') echo "display:none;"?> color:#fff;"><?php if($_SESSION['usertype']!='super admin'){?>Plan :<?php echo $plan[0]['name']?> , Customers :<?php echo $plan[0]['no_of_customer']?> , Users :<?php echo $plan[0]['no_of_users']?> , Products :<?php echo $plan[0]['no_of_products']?> , Areas :<?php echo $plan[0]['no_of_areas']?> <?php }?></a> -->
    <!-- Navbar Right Menu-->
    <ul class="app-nav">
        <!-- User Menu-->
        <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i> <?=$_SESSION['user_name'];?></a>
            <ul class="dropdown-menu settings-menu dropdown-menu-right" style="width: 180px;">
                <!-- <li><a class="dropdown-item" href="<?php echo base_url();?>login/changePassword"><i class="fa fa-key fa-lg"></i> Change Password</a></li>  -->
                <li style="<?php if($_SESSION['usertype']==='super admin') echo 'display:none';?>"><a class="dropdown-item" href="<?php echo base_url();?>login/editCompanyProfile/<?php echo $_SESSION['company_id'] ?>"><i class="fa fa-edit fa-lg"></i> Edit Company</a>
                            </li>
                <li><a class="dropdown-item" href="<?php echo base_url();?>login/changePassword/<?php echo $_SESSION['user_id'] ?>"><i class="fa fa-key fa-lg"></i> Change Password</a></li> 
                <li>
                    
                                </a>
                            </li>
                <li><a class="dropdown-item" href="<?php echo base_url();?>login/logout"><i class="fa fa-sign-out fa-lg"></i> Logout</a></li>
            </ul>
        </li>

    </ul>
</header>
<!-- Sidebar menu-->
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <div class="app-sidebar__user"><img class="app-sidebar__user-avatar" src="
        <?php if($_SESSION['usertype']=='super admin') 
            echo base_url('assets/company_logo/one.png');
            else
            if($data[0]['attachment'])
                echo base_url('assets/company_logo/'.$data[0]['attachment']);
            else
                echo base_url('assets/company_logo/one.png');
           ?>" alt="User Image">
        <div>
            <p class="app-sidebar__user-name" style=" word-break: break-all;
;"><?=$data ? $data[0]['company_name'] : 'LWSALESWISE';?></p>
            <!-- <p class="app-sidebar__user-designation">Frontend Developer</p> -->
        </div>
    </div>
    <?php if($_SESSION['usertype']=='super admin'){?>
    <ul class="app-menu">
        <li><a class="app-menu__item <?php if($this->uri->segment(1)=="dashboard"){echo " active";}?>" href="<?php echo base_url();?>dashboard"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>
        <li><a class="app-menu__item <?php if($this->uri->segment(1)=="plan"){echo " active";}?>" href="<?php echo base_url();?>plan"><i class="app-menu__icon fa fa-bars"></i><span class="app-menu__label">Plan Management</span></a></li>
        <li><a class="app-menu__item <?php if($this->uri->segment(1)=="company"){echo " active";}?>" href="<?php echo base_url();?>company"><i class="app-menu__icon fa fa-users"></i><span class="app-menu__label">Company Management</span></a></li>
        <li class="treeview <?php if($this->uri->segment(1)=="productList" || $this->uri->segment(2)=="product_actions"){echo " is-expanded";}elseif($this->uri->segment(1)=="import_product"){echo "is-expanded";}?>"><a class="app-menu__item <?php if($this->uri->segment(1)=="productList" || $this->uri->segment(2)=="product_actions"){echo " active";}elseif($this->uri->segment(1)=="import_product"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cube"></i><span class="app-menu__label">Products</span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
                <li><a class="treeview-item <?php if($this->uri->segment(1)=="productList" || $this->uri->segment(2)=="product_actions"){echo " active";}?>" href="<?php echo base_url();?>productList"><i class="icon fa fa-list"></i> List  Products</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(1)=="import_product"){echo " active";}?>" href="<?php echo base_url();?>import_product"  rel="noopener"><i class="icon fa fa-file-text"></i>Import Product</a></li>
            </ul>
        </li>

        <li class="treeview <?php if($this->uri->segment(1)=="customer"){echo " is-expanded";}elseif($this->uri->segment(1)=="sales" || $this->uri->segment(2)=="sales_person_actions"){echo "is-expanded";}elseif($this->uri->segment(2)=="listDeliveryPerson" || $this->uri->segment(2)=="delivery_person_actions"){echo "is-expanded";}?>"><a class="app-menu__item <?php if($this->uri->segment(1)=="customer"){echo " active";}elseif($this->uri->segment(1)=="sales" || $this->uri->segment(2)=="sales_person_actions"){echo " active";}elseif($this->uri->segment(2)=="listDeliveryPerson" || $this->uri->segment(2)=="delivery_person_actions"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-laptop"></i><span class="app-menu__label">Persons Management</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                <ul class="treeview-menu">
                    <li><a class="treeview-item <?php if($this->uri->segment(1)=="customer"){echo " active";}?>" href="<?php echo base_url();?>customer"><i class="app-menu__icon fa fa-user-circle"></i>Customer Management</a></li>
                    <li><a class="treeview-item <?php if($this->uri->segment(1)=="sales" || $this->uri->segment(2)=="sales_person_actions"){echo " active";}?>" href="<?php echo base_url();?>sales"><i class="app-menu__icon fa fa-user"></i>User Management</a></li>
                    <li><a class="treeview-item <?php if($this->uri->segment(2)=="listDeliveryPerson" || $this->uri->segment(2)=="delivery_person_actions"){echo " active";}?>" href="<?php echo base_url();?>delivery_person/listDeliveryPerson"><i class="icon fa fa-truck"></i>Delivery Person Management</a></li>
                </ul>
            </li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="orderlist" || $this->uri->segment(2)=="order_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/orderlist"><i class="app-menu__icon fa fa-first-order"></i><span class="app-menu__label">Placed Order List</span></a></li>
        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="manufacturers" || $this->uri->segment(2)=="manufacturer_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/manufacturers"><i class="app-menu__icon fa fa-industry"></i><span class="app-menu__label">Manufacturers</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="brands" || $this->uri->segment(2)=="brand_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/brands"><i class="app-menu__icon fa fa-th-list"></i><span class="app-menu__label">Brands</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="categories" || $this->uri->segment(2)=="category_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/categories"><i class="app-menu__icon fa fa-folder-open"></i><span class="app-menu__label">Categories</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="product_group" || $this->uri->segment(2)=="productgroup_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/product_group"><i class="app-menu__icon fa fa-cubes"></i><span class="app-menu__label">Products Groups</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="units" || $this->uri->segment(2)=="unit_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/units"><i class="app-menu__icon fa fa-wrench"></i><span class="app-menu__label">Units</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="customer_group" || $this->uri->segment(2)=="customergroup_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/customer_group"><i class="app-menu__icon fa fa-chain"></i><span class="app-menu__label">Customer Group</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="area" || $this->uri->segment(2)=="area_actions"){echo " active";}?>" href="<?php echo base_url();?>settings/area"><i class="app-menu__icon fa fa-globe"></i><span class="app-menu__label">Bits/Area</span></a></li>
        <li><a class="app-menu__item <?php if($this->uri->segment(1)=="tracksaleperson"){echo " active";}?>" href="<?php echo base_url();?>tracksaleperson"><i class="app-menu__icon fa fa-map-marker"></i><span class="app-menu__label">Track Salesperson</span></a></li>
        <li><a class="app-menu__item app-menu__item <?php if($this->uri->segment(1)=="currentlocation"){echo " active";}?>" href="<?php echo base_url();?>currentlocation"><i class="app-menu__icon fa fa-map-marker"></i><span class="app-menu__label">Salesperson Location</span></a></li>
        <li><a class="app-menu__item app-menu__item <?php if($this->uri->segment(2)=="update_apk"){echo " active";}?>" href="<?php echo base_url();?>company/update_apk"><i class="app-menu__icon fa fa-mobile"></i><span class="app-menu__label">Manage APK Link </span></a></li>
    </ul>
    <?php }else{?>
        <ul class="app-menu">
        <li><a class="app-menu__item <?php if($this->uri->segment(1)=="dashboard"){echo " active";}?>" href="<?php echo base_url();?>dashboard"><i class="app-menu__icon fa fa-dashboard"></i><span class="app-menu__label">Dashboard</span></a></li>

        <li class="treeview <?php if($this->uri->segment(1)=="productList"){echo " is-expanded";}elseif($this->uri->segment(1)=="add_product"){echo "is-expanded";}elseif($this->uri->segment(1)=="import_product"){echo "is-expanded";}?>"><a class="app-menu__item <?php if($this->uri->segment(1)=="productList"){echo " active";}elseif($this->uri->segment(1)=="add_product"){echo " active";}elseif($this->uri->segment(1)=="import_product"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cube"></i><span class="app-menu__label">Products</span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu is-expanded">
                <li><a class="treeview-item  <?php if($this->uri->segment(1)=="productList"){echo " active";}?>" href="<?php echo base_url();?>productList"><i class="icon fa fa-list"></i> List  Products</a></li>
                <li><a class="treeview-item  <?php if($this->uri->segment(1)=="add_product"){echo " active";}?>" href="<?php echo base_url();?>add_product"  rel="noopener"><i class="icon fa fa-plus-circle"></i>Add Product</a></li>
                <li><a class="treeview-item  <?php if($this->uri->segment(1)=="import_product"){echo " active";}?>" href="<?php echo base_url();?>import_product"  rel="noopener"><i class="icon fa fa-file-text"></i>Import Product</a></li>
            </ul>
        </li>

            <li class="treeview <?php if($this->uri->segment(1)=="customer"){echo " is-expanded";}elseif($this->uri->segment(1)=="sales"){echo "is-expanded";}elseif($this->uri->segment(2)=="listDeliveryPerson"){echo "is-expanded";}?>"><a class="app-menu__item <?php if($this->uri->segment(1)=="customer"){echo " active";}elseif($this->uri->segment(1)=="sales"){echo " active";}elseif($this->uri->segment(2)=="listDeliveryPerson"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-laptop"></i><span class="app-menu__label">Persons Management</span><i class="treeview-indicator fa fa-angle-right"></i></a>
                <ul class="treeview-menu">
                    <li><a class="treeview-item <?php if($this->uri->segment(1)=="customer"){echo " active";}?>" href="<?php echo base_url();?>customer"><i class="icon fa fa-user-circle"></i>Customer Management</a></li>
                    <li><a class="treeview-item <?php if($this->uri->segment(1)=="sales"){echo " active";}?>" href="<?php echo base_url();?>sales/"><i class="icon fa fa-user"></i>User Management</a></li>
                    <li><a class="treeview-item <?php if($this->uri->segment(2)=="listDeliveryPerson"){echo " active";}?>" href="<?php echo base_url();?>delivery_person/listDeliveryPerson"><i class="icon fa fa-truck"></i>Delivery Person Mgmt</a></li>
                </ul>
            </li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="orderlist"){echo " active";}?>" href="<?php echo base_url();?>settings/orderlist"><i class="app-menu__icon fa fa-first-order"></i><span class="app-menu__label">Placed Order List</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="assignedInvoices"){echo " active";}?>" href="<?php echo base_url();?>delivery_person/assignedInvoices"><i class="app-menu__icon fa fa-clipboard"></i><span class="app-menu__label">Assigned Invoices Info</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="manufacturers"){echo " active";}?>" href="<?php echo base_url();?>settings/manufacturers"><i class="app-menu__icon fa fa-industry"></i><span class="app-menu__label">Manufacturers</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="brands"){echo " active";}?>" href="<?php echo base_url();?>settings/brands"><i class="app-menu__icon fa fa-th-list"></i><span class="app-menu__label">Brands</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="categories"){echo " active";}?>" href="<?php echo base_url();?>settings/categories"><i class="app-menu__icon fa fa-folder-open"></i><span class="app-menu__label">Categories</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="product_group"){echo " active";}?>" href="<?php echo base_url();?>settings/product_group"><i class="app-menu__icon fa fa-cubes"></i><span class="app-menu__label">Products Groups</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="units"){echo " active";}?>" href="<?php echo base_url();?>settings/units"><i class="app-menu__icon fa fa-wrench"></i><span class="app-menu__label">Units</span></a></li>
       
        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="customer_group"){echo " active";}?>" href="<?php echo base_url();?>settings/customer_group"><i class="app-menu__icon fa fa-chain"></i><span class="app-menu__label">Customer Group</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="area"){echo " active";}?>" href="<?php echo base_url();?>settings/area"><i class="app-menu__icon fa fa-globe"></i><span class="app-menu__label">Bits/Area</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="category"){echo " active";}?>" href="<?php echo base_url();?>expense/category"><i class="app-menu__icon fa fa-folder-open"></i><span class="app-menu__label">Expense Categories</span></a></li>

        <li><a class="app-menu__item <?php if($this->uri->segment(2)=="list_expenses"){echo " active";}?>" href="<?php echo base_url();?>expense/list_expenses"><i class="app-menu__icon fa fa-inr"></i><span class="app-menu__label">List Expenses</span></a></li>
        
        <li class="treeview <?php if($this->uri->segment(2)=="addProductDetails"){echo " is-expanded";}elseif($this->uri->segment(2)=="getlist"){echo "is-expanded";}elseif($this->uri->segment(2)=="addstock"){echo "is-expanded";}elseif($this->uri->segment(2)=="list_stock"){echo "is-expanded";}elseif($this->uri->segment(2)=="distribution_info"){echo "is-expanded";}?>"><a class="app-menu__item <?php if($this->uri->segment(2)=="addProductDetails"){echo " active";}elseif($this->uri->segment(2)=="getlist"){echo " active";}elseif($this->uri->segment(2)=="addstock"){echo " active";}elseif($this->uri->segment(2)=="list_stock"){echo " active";}elseif($this->uri->segment(2)=="distribution_info"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-shopping-bag"></i><span class="app-menu__label">Marketing Material</span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="getlist"){echo " active";}?>" href="<?php echo base_url();?>marketing/getlist"><i class="icon fa fa-list"></i>List Adv Material</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="addProductDetails"){echo " active";}?>" href="<?php echo base_url();?>marketing/addProductDetails"><i class="icon fa fa-plus-circle"></i>Add Adv Product</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="list_stock"){echo " active";}?>" href="<?php echo base_url();?>marketing/list_stock"><i class="icon fa fa-list"></i>List Stock</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="addstock"){echo " active";}?>" href="<?php echo base_url();?>marketing/addstock"><i class="icon fa fa-plus-circle"></i>Add Adv Stock</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="distribution_info"){echo " active";}?>" href="<?php echo base_url();?>marketing/distribution_info"><i class="icon fa fa-shopping-cart"></i>Distribution Information</a></li>
               
                </ul>
            </li>




        <li><a class="app-menu__item <?php if($this->uri->segment(1)=="tracksaleperson"){echo " active";}?>" href="<?php echo base_url();?>tracksaleperson"><i class="app-menu__icon fa fa-map-marker"></i><span class="app-menu__label">Track Salesperson</span></a></li>
        <li><a class="app-menu__item app-menu__item <?php if($this->uri->segment(1)=="currentlocation"){echo " active";}?>" href="<?php echo base_url();?>currentlocation"><i class="app-menu__icon fa fa-map-marker"></i><span class="app-menu__label">Salesperson Location</span></a></li>
        <li class="treeview <?php if($this->uri->segment(2)=="best_sellers"){echo " is-expanded";}elseif($this->uri->segment(2)=="customers"){echo "is-expanded";}elseif($this->uri->segment(2)=="salesman"){echo "is-expanded";}elseif($this->uri->segment(2)=="overview_chart"){echo "is-expanded";}elseif($this->uri->segment(2)=="sales"){echo "is-expanded";}elseif($this->uri->segment(2)=="users"){echo "is-expanded";}elseif($this->uri->segment(2)=="daily_sales"){echo "is-expanded";}elseif($this->uri->segment(2)=="monthly_sales"){echo "is-expanded";}elseif($this->uri->segment(2)=="gst"){echo "is-expanded";}elseif($this->uri->segment(2)=="products"){echo "is-expanded";}elseif($this->uri->segment(2)=="payments"){echo "is-expanded";}elseif($this->uri->segment(2)=="gstr1"){echo "is-expanded";}elseif($this->uri->segment(2)=="distribution"){echo "is-expanded";}elseif($this->uri->segment(2)=="expense"){echo "is-expanded";}?>"><a class="app-menu__item <?php if($this->uri->segment(2)=="best_sellers"){echo " active";}elseif($this->uri->segment(2)=="customers"){echo " active";}elseif($this->uri->segment(2)=="salesman"){echo " active";}elseif($this->uri->segment(2)=="overview_chart"){echo " active";}elseif($this->uri->segment(2)=="sales"){echo " active";}elseif($this->uri->segment(2)=="users"){echo " active";}elseif($this->uri->segment(2)=="daily_sales"){echo " active";}elseif($this->uri->segment(2)=="monthly_sales"){echo " active";}elseif($this->uri->segment(2)=="products"){echo " active";}elseif($this->uri->segment(2)=="payments"){echo " active";}elseif($this->uri->segment(2)=="gst"){echo " active";}elseif($this->uri->segment(2)=="gstr1"){echo " active";}elseif($this->uri->segment(2)=="distribution"){echo " active";}elseif($this->uri->segment(2)=="expense"){echo " active";}?>" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-bar-chart-o"></i><span class="app-menu__label">Reports</span><i class="treeview-indicator fa fa-angle-right"></i></a>
            <ul class="treeview-menu">
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="overview_chart"){echo " active";}?>" href="<?php echo base_url();?>reports/overview_chart"><i class="icon fa fa-bars"></i> Overview Chart</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="best_sellers"){echo " active";}?>" href="<?php echo base_url();?>reports/best_sellers"><i class="icon fa fa-line-chart"></i> Best Sellers</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="customers"){echo " active";}?>" href="<?php echo base_url();?>reports/customers"><i class="icon fa fa-users"></i> Customer Report</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="salesman"){echo " active";}?>" href="<?php echo base_url();?>reports/salesman"><i class="icon fa fa-users"></i>Salesman Report</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="users"){echo " active";}?>" href="<?php echo base_url();?>reports/users"><i class="icon fa fa-users"></i> Staff Report</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="sales"){echo " active";}?>" href="<?php echo base_url();?>reports/sales"><i class="icon fa fa-inr"></i> Sales Report</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="daily_sales"){echo " active";}?>" href="<?php echo base_url();?>reports/daily_sales"><i class="icon fa fa-calendar"></i> Daily Sales</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="monthly_sales"){echo " active";}?>" href="<?php echo base_url();?>reports/monthly_sales"><i class="icon fa fa-calendar"></i> Monthly Sales</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="gst"){echo " active";}?>" href="<?php echo base_url();?>reports/gst"><i class="icon fa fa-inr"></i> GST Report</a></li> 
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="products"){echo " active";}?>" href="<?php echo base_url();?>reports/products"><i class="icon fa fa-barcode"></i> Product Sale Report</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="payments"){echo " active";}?>" href="<?php echo base_url();?>reports/payments"><i class="icon fa fa-money"></i> Payments Report</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="gstr1"){echo " active";}?>" href="<?php echo base_url();?>reports/gstr1"><i class="icon fa fa-inr"></i> GSTR 1 Report</a></li>
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="distribution"){echo " active";}?>" href="<?php echo base_url();?>reports/distribution"><i class="icon fa fa-shopping-cart"></i> Distribuation Report</a></li>   
                <li><a class="treeview-item <?php if($this->uri->segment(2)=="expense"){echo " active";}?>" href="<?php echo base_url();?>reports/expense"><i class="icon fa fa-inr"></i> Expense Report</a></li>             
            </ul>
        </li>
        <li><a class="app-menu__item app-menu__item <?php if($this->uri->segment(1)=="company_settings"){echo " active";}?>" href="<?php echo base_url();?>company_settings"><i class="app-menu__icon fa fa-safari"></i><span class="app-menu__label">Settings</span></a></li>
        <li><a class="app-menu__item app-menu__item <?php if($this->uri->segment(2)=="view_link"){echo " active";}?>" href="<?php echo base_url();?>settings/view_link"><i class="app-menu__icon fa fa-download"></i><span class="app-menu__label">APK Link</span></a></li>
    </ul>
    <?php } ?>
</aside>
