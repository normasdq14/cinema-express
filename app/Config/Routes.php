<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false); // Disable auto route for security

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');
$routes->get('movie/(:num)', 'Home::movieDetail/$1');

// Authentication Routes
$routes->group('', ['namespace' => 'App\Controllers\Customer', 'filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::processLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::processRegister');
    $routes->get('forgot-password', 'AuthController::forgotPassword');
    $routes->post('forgot-password', 'AuthController::processForgotPassword');
    $routes->get('reset-password/(:any)', 'AuthController::resetPassword/$1');
    $routes->post('reset-password', 'AuthController::processResetPassword');
});

$routes->get('logout', 'Customer\AuthController::logout', ['filter' => 'auth']);

// Admin Routes
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:super_admin,owner,branch_manager']], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // User Management
    $routes->get('users', 'UserController::index');
    $routes->get('users/create', 'UserController::create');
    $routes->post('users/store', 'UserController::store');
    $routes->get('users/show/(:num)', 'UserController::show/$1');
    $routes->get('users/edit/(:num)', 'UserController::edit/$1');
    $routes->post('users/update/(:num)', 'UserController::update/$1');
    $routes->get('users/delete/(:num)', 'UserController::delete/$1');
    $routes->get('users/ban/(:num)', 'UserController::ban/$1');
    $routes->get('users/unban/(:num)', 'UserController::unban/$1');

    // Movie Management
    $routes->get('movies', 'MovieController::index');
    $routes->get('movies/create', 'MovieController::create');
    $routes->post('movies/store', 'MovieController::store');
    $routes->get('movies/show/(:num)', 'MovieController::show/$1');
    $routes->get('movies/edit/(:num)', 'MovieController::edit/$1');
    $routes->post('movies/update/(:num)', 'MovieController::update/$1');
    $routes->get('movies/delete/(:num)', 'MovieController::delete/$1');

    // Cinema Management
    $routes->get('cinemas', 'CinemaController::index');
    $routes->get('cinemas/create', 'CinemaController::create');
    $routes->post('cinemas/store', 'CinemaController::store');
    $routes->get('cinemas/show/(:num)', 'CinemaController::show/$1');
    $routes->get('cinemas/edit/(:num)', 'CinemaController::edit/$1');
    $routes->post('cinemas/update/(:num)', 'CinemaController::update/$1');
    $routes->get('cinemas/delete/(:num)', 'CinemaController::delete/$1');

    // Studio Management
    $routes->get('studios', 'StudioController::index');
    $routes->get('studios/create', 'StudioController::create');
    $routes->post('studios/store', 'StudioController::store');
    $routes->get('studios/edit/(:num)', 'StudioController::edit/$1');
    $routes->post('studios/update/(:num)', 'StudioController::update/$1');
    $routes->get('studios/delete/(:num)', 'StudioController::delete/$1');

    // Seat Management
    $routes->get('seats', 'SeatController::index');
    $routes->get('seats/generate', 'SeatController::generate');
    $routes->post('seats/generate-process', 'SeatController::processGenerate');
    $routes->get('seats/toggle/(:num)', 'SeatController::toggle/$1');
    $routes->get('seats/delete/(:num)', 'SeatController::delete/$1');
    $routes->get('seats/api-studios/(:num)', 'SeatController::apiGetStudios/$1');

    // Schedule Management
    $routes->get('schedules', 'ScheduleController::index');
    $routes->get('schedules/create', 'ScheduleController::create');
    $routes->post('schedules/store', 'ScheduleController::store');
    $routes->get('schedules/edit/(:num)', 'ScheduleController::edit/$1');
    $routes->post('schedules/update/(:num)', 'ScheduleController::update/$1');
    $routes->get('schedules/delete/(:num)', 'ScheduleController::delete/$1');

    // Voucher Management
    $routes->get('vouchers', 'VoucherController::index');
    $routes->get('vouchers/create', 'VoucherController::create');
    $routes->post('vouchers/store', 'VoucherController::store');
    $routes->get('vouchers/edit/(:num)', 'VoucherController::edit/$1');
    $routes->post('vouchers/update/(:num)', 'VoucherController::update/$1');
    $routes->get('vouchers/delete/(:num)', 'VoucherController::delete/$1');

    // Promotion Management
    $routes->get('promotions', 'PromotionController::index');
    $routes->get('promotions/create', 'PromotionController::create');
    $routes->post('promotions/store', 'PromotionController::store');
    $routes->get('promotions/edit/(:num)', 'PromotionController::edit/$1');
    $routes->post('promotions/update/(:num)', 'PromotionController::update/$1');
    $routes->get('promotions/delete/(:num)', 'PromotionController::delete/$1');

    // Genre Management
    $routes->get('genres', 'GenreController::index');
    $routes->post('genres/store', 'GenreController::store');
    $routes->get('genres/delete/(:num)', 'GenreController::delete/$1');

    // Roles
    $routes->get('roles', 'RoleController::index');
    $routes->get('roles/create', 'RoleController::create');
    $routes->post('roles/store', 'RoleController::store');
    $routes->get('roles/edit/(:num)', 'RoleController::edit/$1');
    $routes->post('roles/update/(:num)', 'RoleController::update/$1');
    $routes->get('roles/delete/(:num)', 'RoleController::delete/$1');

    // Permissions
    $routes->get('permissions', 'PermissionController::index');
    $routes->post('permissions/store', 'PermissionController::store');
    $routes->get('permissions/delete/(:num)', 'PermissionController::delete/$1');

    // Audit Logs
    $routes->get('audit-logs', 'AuditLogController::index');
    $routes->get('audit-logs/(:num)', 'AuditLogController::show/$1');
});

// Cashier POS Routes
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:super_admin,owner,branch_manager,cashier']], static function ($routes) {
    $routes->get('cashier', 'CashierController::index');
    $routes->get('cashier/seat-selection/(:num)', 'CashierController::seatSelection/$1');
    $routes->post('cashier/process-payment', 'CashierController::processPayment');
    $routes->get('cashier/receipt/(:segment)', 'CashierController::receipt/$1');
});

// Webhook Routes
$routes->post('webhook/midtrans', 'WebhookController::midtrans');

// Authenticated Customer Routes
$routes->group('', ['namespace' => 'App\Controllers\Customer', 'filter' => 'auth'], static function ($routes) {
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');

    // Booking Routes
    $routes->get('customer/booking/seat-selection/(:num)', 'BookingController::seatSelection/$1');
    $routes->post('customer/booking/checkout', 'BookingController::checkout');
    $routes->post('customer/booking/process', 'BookingController::processCheckout');
    $routes->get('customer/booking/payment/(:segment)', 'BookingController::payment/$1');
    $routes->get('booking/payment/(:segment)', 'BookingController::payment/$1');
    $routes->get('booking/success/(:segment)', 'BookingController::success/$1');
    $routes->post('booking/api/check-voucher', 'BookingController::apiCheckVoucher');
    $routes->get('my-bookings', 'BookingController::history');
    $routes->get('customer/history', 'BookingController::history');
    $routes->get('customer/booking/invoice/(:segment)', 'BookingController::invoice/$1');
});

$routes->get('movies', 'Home::index');
$routes->get('cinemas', 'Home::index');
$routes->get('promotions', 'Home::index');

// REST API V1 Routes
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1'], static function ($routes) {
    // Movies API
    $routes->get('movies', 'MovieController::index');
    $routes->get('movies/(:num)', 'MovieController::show/$1');
    
    // Schedules API
    $routes->get('schedules', 'ScheduleController::index');
});

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
