<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

$route['default_controller'] = 'login';
$route['dashboard']='dashboard';
$route['company_register']='login/add_company';
$route['request_demo_form']='login/request_demo_form';
$route['demos']='login/demos';
$route['add_product']='products/add';
$route['import_product']='products/import';
$route['productList']='products';
$route['manufacturers']='settings/manufacturers';
$route['brands']='settings/brands';
$route['categories']='settings/categories';
$route['units']='settings/units';
$route['area']='settings/area';
$route['product_group']='settings/product_group';


//api routes
$route['login_api']='rest_api/login_api/login_process';
$route['home_menu']='rest_api/home_api/home_menu';
$route['store_saleman_route']='rest_api/login_api/store_saleman_route';
$route['get_profile']='rest_api/profile_api/getProfile';
$route['update_profile']='rest_api/profile_api/updateProfile';
$route['getProducts']='rest_api/place_order_api/getProducts';
$route['place_order']='rest_api/place_order_api/place_order';
$route['place_order']='rest_api/sales_api/getAllSalesRecordsBySalesmanID';
$route['update_salesman_location']='rest_api/salesmanCurrentLocation_api/updateSalesmanLocation';
$route['getBits']='rest_api/bit_api/getBits';
$route['updateSalesmanStatus']='rest_api/salesmanCurrentLocation_api/updateSalesmanStatus';
$route['getInvoiceDetailsByInvoiceId']='rest_api/sales_api/getInvoiceDetailsByInvoiceId';


$route['sales']='sales_person/index';
$route['currentlocation']='sales_person/currentlocation';
$route['tracksaleperson']='sales_person/tracksaleperson';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['company_settings']='company_settings/company_settings';
$route['log_out_api']='rest_api/login_api/updateLoginStatus';
$route['getCompanyDetails']='rest_api/company_api/getCompanyDetails';
$route['getSalesmanRoutes']='rest_api/salesmanRoute_api/getSalesmanRoutes';
$route['addDailyExpenses']='rest_api/daily_Expenses_api/addDailyExpenses';
$route['getAllExpenseCategories']='rest_api/daily_Expenses_api/getAllExpenseCategories';
$route['getMaterialsData']='rest_api/adv_Material_api/getMaterialsData';
$route['addDistributionMaterials']='rest_api/adv_Material_api/addDistributionMaterials';
$route['getProductsSyncedsData']='rest_api/products_api/getProductsSyncedsData';
$route['getAllExpenseBySalesman']='rest_api/daily_Expenses_api/getAllExpenseBySalesman';
$route['forgot_pasword']='rest_api/login_api/forgot_pasword';
$route['resetPassword']='rest_api/profile_api/resetPassword';
$route['addCustomer']='rest_api/customer_api/addCustomer';
$route['addCustomer']='rest_api/customer_api/addCustomerJSONArray';

//admins webservices
$route['getSalesmansData']='rest_api/salesman_api/getSalesmansData';
$route['getSalesmansCurrentLocation']='rest_api/salesman_api/getSalesmansCurrentLocation';
$route['getAllSalesRecordsByCompanyID']='rest_api/sales_api/getAllSalesRecordsByCompanyID';
$route['UpdateInvoiceDeliveryStatus']='rest_api/sales_api/UpdateInvoiceDeliveryStatus';
$route['addPayment']='rest_api/payment_api/addPayment';
$route['getPaymentsAgainstInvoice']='rest_api/payment_api/getPaymentsAgainstInvoice';
$route['getCustomersByCompanyId']='rest_api/customer_api/getCustomersByCompanyId';
$route['getAllSalesRecordsByCustomerID']='rest_api/sales_api/getAllSalesRecordsByCustomerID';
$route['getTotalSaleAndSaleTaxAmount']='rest_api/sales_api/getTotalSaleAndSaleTaxAmount';

//delivery person apis
$route['getTotalSaleAndSaleTaxAmount']='rest_api/deliveryPerson_api/getAssignedSaleOrdersByPerson';
$route['UpdateMultipleInvoiceDeliveryStatus']='rest_api/sales_api/UpdateMultipleInvoiceDeliveryStatus';
$route['addMultiplePayment']='rest_api/payment_api/addMultiplePayment';



