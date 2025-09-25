<?php
defined('BASEPATH') or exit('No direct script access allowed');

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
|	https://codeigniter.com/userguide3/general/routing.html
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
$route['default_controller'] = 'indexC';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
//home
$route['danh-muc/(:any)']['GET'] = 'indexC/danhmuc/$1';
$route['thuong-hieu/(:any)']['GET'] = 'indexC/brand/$1';
$route['san-pham/(:any)']['GET'] = 'indexC/sanpham/$1';
$route['gio-hang']['GET'] = 'indexC/giohang';
$route['add-gio-hang']['POST'] = 'indexC/addcart';
$route['update-cart-item']['POST'] = 'indexC/updatecartitem';

$route['delete-all-cart']['GET'] = 'indexC/deletecart';
$route['delete-item/(:any)']['GET'] = 'indexC/deleteitem/$1';
$route['dang-nhap']['GET'] = 'indexC/login';
$route['checkout']['GET'] = 'indexC/checkout';
$route['confirm-checkout']['POST'] = 'indexC/confirm_checkout';
$route['dang-xuat']['GET'] = 'indexC/dang_xuat';
$route['thanks']['GET'] = 'indexC/thanks';
$route['tim-kiem']['GET'] = 'indexC/tim_kiem';



//pagination
$route['pagination/index/(:num)'] = 'indexC/index/$1';


//login
$route['login']['GET'] = 'loginC/index';
$route['login-user']['POST'] = 'loginC/login';
$route['login-customer']['POST'] = 'indexC/login_customer';
$route['dang-ky']['POST'] = 'indexC/dang_ky';



//dashboard
$route['dashboard']['GET'] = 'dashboardC/index';
$route['logout']['GET'] = 'dashboardC/logout';

//thuonghieu
$route['brand/create']['GET'] = 'brandC/create';
$route['brand/list']['GET'] = 'brandC/index';
$route['brand/delete/(:any)']['GET'] = 'brandC/delete/$1';
$route['brand/edit/(:any)']['GET'] = 'brandC/edit/$1';
$route['brand/update/(:any)']['POST'] = 'brandC/update/$1';
$route['brand/store']['POST'] = 'brandC/store';

//danhmuc
$route['danhmuc/create']['GET'] = 'danhmucC/create';
$route['danhmuc/list']['GET'] = 'danhmucC/index';
$route['danhmuc/delete/(:any)']['GET'] = 'danhmucC/delete/$1';
$route['danhmuc/edit/(:any)']['GET'] = 'danhmucC/edit/$1';
$route['danhmuc/update/(:any)']['POST'] = 'danhmucC/update/$1';
$route['danhmuc/store']['POST'] = 'danhmucC/store';

//sanpham
$route['sanpham/create']['GET'] = 'sanphamC/create';
$route['sanpham/list']['GET'] = 'sanphamC/index';
$route['sanpham/delete/(:any)']['GET'] = 'sanphamC/delete/$1';
$route['sanpham/edit/(:any)']['GET'] = 'sanphamC/edit/$1';
$route['sanpham/update/(:any)']['POST'] = 'sanphamC/update/$1';
$route['sanpham/store']['POST'] = 'sanphamC/store';

//order
$route['order/list']['GET'] = 'orderC/index';
$route['order/process']['POST'] = 'orderC/process';

$route['order/view/(:any)']['GET'] = 'orderC/view/$1';
$route['order/delete/(:any)']['GET'] = 'orderC/delete_order/$1';
