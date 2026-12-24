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
|    example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|    https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|    $route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|    $route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|    $route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:    my-controller/index    -> my_controller/index
|        my-controller/my-method    -> my_controller/my_method
 */
/*$route['default_controller'] = 'welcome';*/
$route['404_override'] = '';
$route['translate_uri_dashes'] = false;

// ---------------------------------------------------------------------------
// -------------------------  CUSTOME ROUTING  -------------------------------
// ---------------------------------------------------------------------------

//Front Panel Routing
$route['default_controller'] = 'Front';
$route['logout']='Front/logout_user';
//End Front Panel Routing

//Admin Panel Routing
$route['admin'] = 'admin/Login';
$route['admin-change-password'] = 'admin/Login/change_password';
$route['admin-reset-password'] = 'admin/Login/reset_password';

// Admin Dashboard
$route['dashboard'] = 'admin/Dashboard';

// Admin List
$route['admin-list'] = 'admin/Admin_list';
$route['add-new-admin'] = 'admin/Admin_list/add_new_admin';
$route['update-admin'] = 'admin/Admin_list/update_admin';
//$route['admin-permissions/(:num)'] = 'admin/Admin_list/admin_permission/$1';

// Admini Roles-permissions
$route['module-setting'] = 'admin/Module_setting';
$route['roles-permissions'] = 'admin/Roles_permissions';
$route['role-wise-permissions/(:num)'] = 'admin/Roles_permissions/role_wise_permission/$1';

// Settings
$route['settings'] = 'admin/settings';
$route['smtp-settings'] = 'admin/Settings/smtp_settings';
//$route['general-settings'] = 'admin/settings/general_settings';

// Users
$route['users'] = 'admin/users';
$route['users-list'] = 'admin/Users';
$route['add-new-user'] = 'admin/Users/add_new_user';

// city-master
$route['country-list'] = 'admin/Location';
$route['state-list'] = 'admin/Location/state_list';
$route['city-list'] = 'admin/Location/city_list';
$route['city-area-list']='admin/Location/city_area_list';

//$route['city-area-list']='admin/City_area/city_area_master';

//civic-service-master
$route['civic-service-list'] ='admin/Civic_service';
$route['civic-service-sub-list'] ='admin/Civic_service/civic_service_sub_master';
$route['civic-service-department-list']='admin/Civic_service/civic_service_department_master';
$route['civic-service-city-mapping']='admin/Civic_service/civic_service_city_mapping';

//End Fron Panel Routing
// ---------------------------------------------------------------------------
// ------------------------- END CUSTOME ROUTING  ----------------------------
// ---------------------------------------------------------------------------
