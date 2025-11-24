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
$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
$route['image-upload'] = 'ImageUpload';
$route['image-upload/post']['get'] = "ImageUpload/create";
$route['image-upload/post']['post'] = "ImageUpload/store";
$route['dashboard'] = 'Dashboard/index';
$route['dashboard'] = 'Dashboard/index';

// Route for dashboard login page
$route['ikrisdashboard'] = 'login';
$route['login/Login_Auth'] = 'Login/Login_Auth';
$route['dashboard/Dashboard'] = 'Dashboard/Dashboard';
//new
$route['contact/submit'] = 'contact/submit';
$route['Contact'] = 'contact';
$route['contact'] = 'Contact';
$route['contact/sendMail'] = 'contact/sendMail';
$route['contact/bulk_delete'] = 'Contact/bulk_delete';




$route['about-us'] = 'pages/about_us';
$route['adverse-event-reporting'] = 'pages/adverse_event_reporting';
$route['service-named-patient-management'] = 'pages/service_named_patient_management';
$route['service-clinical-trial-sourcing'] = 'pages/service_clinical_trial_sourcing';
$route['service-indian-generic-medicines'] = 'pages/service_indian_generic_medicines';
$route['service-real-world-data'] = 'pages/service_real_world_data';
$route['our-products/triokris'] = 'pages/our_product_triokris';
$route['contact-us'] = 'pages/contact_us';
$route['privacy-policy'] = 'pages/privacy';
$route['disclaimer'] = 'pages/disclaimer';
$route['career'] = 'pages/career';
$route['partners'] = 'pages/partners';
$route['resources'] = 'pages/resources';
$route['news-and-updates'] = 'news/index';
// $route['news-details'] = 'news/details';
$route['ikris-health'] = 'pages/ikris_health';
$route['news-data'] = 'pages/newsdata';
$route['newsletter'] = 'pages/newsletter';
$route['home'] = 'pages/home';
$route['thanku'] = 'pages/thanku';


//admin_panel routes

// $route['admin_panel/category'] = 'Category/index';
$route['admin_panel/News'] = 'News/adminIndex';
$route['admin_panel/news/insert'] = 'news/insert';
$route['admin_panel/news/update'] = 'news/update';

// category/add
$route['admin_panel/category/add'] = 'Category/add';
// $route['admin_panel/category/edit'] = 'Category/edit';
$route['admin_panel/category/edit/(:num)'] = 'Category/edit/$1';
$route['admin_panel/category/delete/(:num)'] = 'Category/delete/$1';


// Latest routes
// Latest routes
$route['admin_panel/latest'] = 'latest/index';
$route['admin_panel/latest/add'] = 'latest/add';
$route['admin_panel/latest/edit/(:num)'] = 'latest/edit/$1';
$route['admin_panel/latest/delete/(:num)'] = 'latest/delete/$1';



//$route['news/(:any)'] = 'news/details/$1'; // SEO-friendly slug

$route['newsletter'] = 'pages/newsletter';
$route['news-data'] = 'pages/newsdata';
$route['service-named-patient-medicines'] = 'pages/service_named_patient_medicines';
$route['ikris-health-plus'] = 'pages/ikris_health_plus';

$route['news'] = 'news/index';
$route['news/index'] = 'news/index';
$route['news/index/(:num)'] = 'news/index/$1';


$route['news/category/(:any)'] = 'news/category/$1';
$route['news/category/(:any)/(:num)'] = 'news/category/$1/$2';
// // SEO-friendly: category + slug
// $route['(:any)/(:any)'] = 'news/details/$1/$2';
// SEO-friendly: category + slug
$route['(:any)/(:any)'] = 'news/details/$1/$2';


$route['admin_panel/latest_news'] = 'Latest_news/adminIndex';
$route['admin_panel/latest_news/add'] = 'Latest_news/add';
$route['admin_panel/latest_news/insert'] = 'Latest_news/insert';
$route['admin_panel/latest_news/edit/(:num)'] = 'Latest_news/edit/$1';
$route['admin_panel/latest_news/update'] = 'Latest_news/update';
$route['admin_panel/latest_news/delete/(:num)'] = 'Latest_news/delete/$1';




// THIS MUST COME BEFORE THE NEXT LINE!
// $route['news/details/(:any)'] = 'news/details/$1';


// $route['(:any)/(:any)'] = 'news/details/$1/$2'; // category/title-slug

$route['admin_panel/news/delete/(:num)'] = 'news/delete/$1';

$route['Login/logout'] = 'Login/logout';
$route['login/logout'] = 'Login/logout';
$route['logout'] = 'Login/logout';
$route['logout'] = 'login/logout';

// Add this route for news articles (should be placed above catch-all routes)
//new comment
// $route['news/(:any)'] = 'news/details/$1';

// Add this catch-all route for individual news articles (place it carefully)
//new comment
// $route['([a-zA-Z0-9\-]+)'] = 'news/details/$1';
$route['med_category'] = 'Patent_Medicines/adminIndex';
$route['med_category/insert'] = 'Patent_Medicines/insert';
$route['med_category/update'] = 'Patent_Medicines/update';
$route['med_category/delete/(:num)'] = 'Patent_Medicines/delete/$1';



