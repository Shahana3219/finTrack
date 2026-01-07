<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
 $routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('myController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('myController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

$routes->get('signup', 'myController::signup');

$routes->post('save_signup', 'myController::save_signup');

$routes->get('login', 'myController::login');
    
$routes->get('/save_login','myController::save_login');
$routes->post('/save_login','myController::save_login');

$routes->get('/home', 'myController::home');
$routes->post('/home', 'myController::home');

$routes->get('/add_transaction_list', 'myController::add_transaction_list');

$routes->get('/logout', 'myController::logout');

$routes->post('/save_transaction', 'myController::save_transaction');

$routes->post('/get_categories', 'myController::get_categories');
$routes->get('/get_modes', 'myController::get_modes');

$routes->post('/expense_list', 'myController::expense_list');
$routes->get('/expense_list', 'myController::expense_list');
$routes->get('/income_list', 'myController::income_list');
$routes->post('/income_list', 'myController::income_list');
$routes->get('/edit_transaction', 'myController::edit_transaction');
$routes->get('/edit_transactionlist/(:num)', 'myController::edit_transactionlist/$1');
$routes->post('/delete_transaction', 'myController::delete_transaction');

$routes->post('/save_edit_transaction', 'myController::save_edit_transaction');

$routes->get('/transaction_view/(:num)', 'myController::transaction_view/$1');

$routes->get('/soa', 'myController::soa');
$routes->get('soa/(:num)', 'myController::soa/$1');

$routes->get('soa_export_pdf', 'myController::soa_export_pdf');
$routes->get('soa_export_pdf/(:num)', 'myController::soa_export_pdf/$1');

$routes->get('/file_upload', 'myController::file_upload');
$routes->post('/save_file_upload', 'myController::save_file_upload');

$routes->get('/file_list', 'myController::file_list');

$routes->get('/delete_file/(:num)', 'myController::delete_file/$1');
$routes->get('/edit_file_upload/(:num)', 'myController::edit_file_upload/$1');
$routes->post('/edit_file_upload/(:num)', 'myController::edit_file_upload/$1');

$routes->post('/get_vouchers', 'MyController::get_vouchers');
$routes->get('/get_vouchers', 'MyController::get_vouchers');
$routes->get('admin_dashboard', 'myController::admin_dashboard');

$routes->post('/add_income_category', 'myController::add_income_category');
$routes->post('/add_expense_category', 'myController::add_expense_category');

$routes->post('/add_mop', 'myController::add_mop');
   
/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'myController::login');


 /* --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
