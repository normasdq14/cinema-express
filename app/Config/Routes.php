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
$routes->get('api/movie/(:num)/reviews', 'Customer\ReviewController::apiGetReviews/$1');

// Authentication Routes
$routes->group('', ['namespace' => 'App\Controllers\Customer', 'filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::processLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::processRegister');
    $routes->get('owner/register', 'AuthController::ownerRegister');
    $routes->post('owner/register', 'AuthController::processOwnerRegister');
    $routes->get('forgot-password', 'AuthController::forgotPassword');
    $routes->post('forgot-password', 'AuthController::processForgotPassword');
    $routes->get('reset-password/(:any)', 'AuthController::resetPassword/$1');
    $routes->post('reset-password', 'AuthController::processResetPassword');
});

// Pending / Registration Wizard Routes
$routes->group('', ['namespace' => 'App\Controllers', 'filter' => 'auth'], static function ($routes) {
    $routes->get('owner/register-cinema', 'CinemaRegistrationController::wizard');
    $routes->post('owner/process-registration', 'CinemaRegistrationController::submit');
    $routes->get('pending-approval', 'CinemaRegistrationController::pendingApproval');
});

$routes->get('logout', 'Customer\AuthController::logout', ['filter' => 'auth']);

// Admin Routes
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:super_admin,owner,branch_manager']], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Cinema Registrations Approval (Super Admin)
    $routes->get('cinema-registrations', 'AdminCinemaRegistrationController::index');
    $routes->post('cinema-registrations/approve/(:num)', 'AdminCinemaRegistrationController::approve/$1');
    $routes->post('cinema-registrations/reject/(:num)', 'AdminCinemaRegistrationController::reject/$1');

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
    $routes->get('movies/search-tmdb', 'MovieController::searchTmdb');
    $routes->get('movies/tmdb-details', 'MovieController::getTmdbDetails');
    $routes->post('movies/import-tmdb', 'MovieController::importTmdb');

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
    $routes->get('studios/seats/(:num)', 'StudioController::seats/$1');
    $routes->post('studios/seats/(:num)/toggle', 'StudioController::toggleSeat/$1');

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

    // Vouchers
    $routes->get('vouchers', 'VoucherController::index');
    $routes->get('vouchers/create', 'VoucherController::create');
    $routes->post('vouchers/store', 'VoucherController::store');
    $routes->get('vouchers/(:num)', 'VoucherController::show/$1');
    $routes->get('vouchers/edit/(:num)', 'VoucherController::edit/$1');
    $routes->post('vouchers/update/(:num)', 'VoucherController::update/$1');
    $routes->post('vouchers/delete/(:num)', 'VoucherController::delete/$1');

    // Bookings Management
    $routes->get('bookings', 'BookingController::index');
    $routes->get('bookings/export-csv', 'BookingController::exportCsv');
    $routes->get('bookings/export-pdf', 'BookingController::exportPdf');
    $routes->get('bookings/(:num)', 'BookingController::show/$1');
    $routes->post('bookings/(:num)/status', 'BookingController::updateStatus/$1');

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

    // Food Categories
    $routes->get('food-categories', 'FoodCategoryController::index');
    $routes->get('food-categories/create', 'FoodCategoryController::create');
    $routes->post('food-categories/store', 'FoodCategoryController::store');
    $routes->get('food-categories/edit/(:num)', 'FoodCategoryController::edit/$1');
    $routes->post('food-categories/update/(:num)', 'FoodCategoryController::update/$1');
    $routes->get('food-categories/delete/(:num)', 'FoodCategoryController::delete/$1');

    // Food Items
    $routes->get('food-items', 'FoodItemController::index', ['filter' => 'permission:movies.view']);
    $routes->get('food-items/create', 'FoodItemController::create', ['filter' => 'permission:movies.create']);
    $routes->post('food-items/store', 'FoodItemController::store', ['filter' => 'permission:movies.create']);
    $routes->get('food-items/edit/(:num)', 'FoodItemController::edit/$1', ['filter' => 'permission:movies.edit']);
    $routes->post('food-items/update/(:num)', 'FoodItemController::update/$1', ['filter' => 'permission:movies.edit']);
    $routes->post('food-items/delete/(:num)', 'FoodItemController::delete/$1', ['filter' => 'permission:movies.delete']);
    $routes->post('food-items/toggle-status/(:num)', 'FoodItemController::toggleStatus/$1', ['filter' => 'permission:movies.edit']);
        
    $routes->get('food-inventory', 'FoodInventoryController::index', ['filter' => 'permission:movies.view']);
    $routes->get('food-inventory/(:num)', 'FoodInventoryController::show/$1', ['filter' => 'permission:movies.view']);
    $routes->get('food-inventory/(:num)/edit/(:num)', 'FoodInventoryController::edit/$1/$2', ['filter' => 'permission:movies.edit']);
    $routes->post('food-inventory/(:num)/update/(:num)', 'FoodInventoryController::update/$1/$2', ['filter' => 'permission:movies.edit']);

    $routes->get('food-inventory-summary', 'FoodInventorySummaryController::index', ['filter' => 'permission:movies.view']);
    
    // Food Orders (Admin Management)
    $routes->get('food-orders', 'FoodOrderController::index');
    $routes->get('food-orders/show/(:num)', 'FoodOrderController::show/$1');
    $routes->post('food-orders/update-status/(:num)', 'FoodOrderController::updateStatus/$1');
    $routes->post('food-orders/validate-qr', 'FoodOrderController::validateQr');

    // Audit Logs
    $routes->get('audit-logs', 'AuditLogController::index');
    $routes->get('audit-logs/(:num)', 'AuditLogController::show/$1');

    // Staff Approvals (Super Admin)
    $routes->get('staff', 'StaffController::index');
    $routes->post('staff/verify/(:num)', 'StaffController::verify/$1');
    $routes->post('staff/reject/(:num)', 'StaffController::reject/$1');
});

// Owner Portal (Scoped to their own cinema)
$routes->group('owner', ['namespace' => 'App\Controllers\Owner', 'filter' => ['auth', 'owner']], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');

    // Setup / Registration flow if no cinema yet
    $routes->get('setup', 'SetupController::index');

    // My Cinema Details
    $routes->get('cinema', 'CinemaController::index');
    $routes->post('cinema/update', 'CinemaController::update');

    // Studios
    $routes->get('studios', 'StudioController::index');
    $routes->get('studios/create', 'StudioController::create');
    $routes->post('studios', 'StudioController::store');
    $routes->get('studios/edit/(:num)', 'StudioController::edit/$1');
    $routes->post('studios/(:num)', 'StudioController::update/$1');
    $routes->get('studios/delete/(:num)', 'StudioController::delete/$1');

    // Schedules
    $routes->get('schedules', 'ScheduleController::index');
    $routes->get('schedules/create', 'ScheduleController::create');
    $routes->post('schedules', 'ScheduleController::store');
    $routes->get('schedules/edit/(:num)', 'ScheduleController::edit/$1');
    $routes->post('schedules/(:num)', 'ScheduleController::update/$1');
    $routes->get('schedules/delete/(:num)', 'ScheduleController::delete/$1');
    
    // AJAX API
    $routes->get('seats/api-studios/(:num)', '\App\Controllers\Admin\SeatController::apiGetStudios/$1');

    // Movies (Local to their cinema)
    $routes->get('movies', 'MovieController::index');
    $routes->get('movies/create', 'MovieController::create');
    $routes->post('movies', 'MovieController::store');
    $routes->get('movies/edit/(:num)', 'MovieController::edit/$1');
    $routes->post('movies/(:num)', 'MovieController::update/$1');
    $routes->get('movies/delete/(:num)', 'MovieController::delete/$1');
    $routes->get('movies/(:num)', 'MovieController::show/$1');

    // Vouchers (Local to their cinema)
    $routes->get('vouchers', 'VoucherController::index');
    $routes->get('vouchers/create', 'VoucherController::create');
    $routes->post('vouchers', 'VoucherController::store');
    $routes->get('vouchers/edit/(:num)', 'VoucherController::edit/$1');
    $routes->post('vouchers/(:num)', 'VoucherController::update/$1');
    $routes->get('vouchers/delete/(:num)', 'VoucherController::delete/$1');

    // Bookings & F&B (Read-only / Status updates)
    $routes->get('bookings', 'BookingController::index');
    $routes->get('bookings/(:num)', 'BookingController::show/$1');
    $routes->post('bookings/(:num)/status', 'BookingController::updateStatus/$1');

    $routes->get('food-orders', 'FoodOrderController::index');
    $routes->get('food-orders/(:num)', 'FoodOrderController::show/$1');
    $routes->post('food-orders/(:num)/status', 'FoodOrderController::updateStatus/$1');
    
    // Manage Staff (Enterprise Architecture)
    $routes->get('staff', 'StaffController::index');
    $routes->get('staff/create', 'StaffController::create');
    $routes->post('staff/store', 'StaffController::store');
    $routes->post('staff/suspend/(:num)', 'StaffController::suspend/$1');
    $routes->post('staff/activate/(:num)', 'StaffController::activate/$1');
    $routes->post('staff/archive/(:num)', 'StaffController::archive/$1');
    $routes->post('staff/reset-password/(:num)', 'StaffController::resetPassword/$1');
    
    // Audit Logs
    $routes->get('audit-logs', 'AuditLogController::index');
    $routes->get('audit-logs/(:num)', 'AuditLogController::show/$1');
});

$routes->get('test-pdf', function() {
    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml('<h1>Test</h1>');
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    return service('response')
        ->setContentType('application/pdf')
        ->setHeader('Content-Disposition', 'attachment; filename="test.pdf"')
        ->setBody($dompdf->output());
});

// Manager Portal (Scoped to their assigned cinema)
$routes->group('manager', ['namespace' => 'App\Controllers\Manager', 'filter' => ['auth', 'role:branch_manager,super_admin']], static function ($routes) {
    // Dashboard
    $routes->get('dashboard', 'DashboardController::index');
});

// Cashier POS Routes
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => ['auth', 'role:super_admin,owner,branch_manager,cashier']], static function ($routes) {
    $routes->get('cashier', 'CashierController::index'); // Dashboard
    $routes->get('cashier/pos', 'CashierController::pos'); // Unified POS UI
    $routes->get('cashier/reset-session', 'CashierController::resetSession');
    $routes->get('cashier/seat-selection/([0-9]+)', 'CashierController::seatSelection/$1');
    $routes->get('cashier/food-menu', 'CashierController::foodMenu');
    $routes->post('cashier/process-checkout', 'CashierController::processCheckout');
    $routes->get('cashier/receipt/([^/]+)', 'CashierController::receipt/$1');
    $routes->get('cashier/print-tickets/([^/]+)', 'CashierController::printTickets/$1');
});

// Webhook Routes
$routes->post('webhook/midtrans', 'WebhookController::midtrans');
$routes->post('api/webhook/midtrans', 'WebhookController::midtrans');

// Cinema Context Route
$routes->post('set-cinema', 'CinemaContextController::setCinema');
$routes->post('check-cinema-switch', 'CinemaContextController::checkSwitch');

$routes->get('fix-database', 'FixDatabaseController::index');

// Authenticated Customer Routes
$routes->group('', ['namespace' => 'App\Controllers\Customer', 'filter' => 'auth'], static function ($routes) {
    $routes->get('change-password', 'PasswordController::changePassword');
    $routes->post('process-change-password', 'PasswordController::processChangePassword');
    
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');

    // Vouchers (Wallet & Claim)
    $routes->get('customer/vouchers', 'VoucherController::index');
    $routes->post('customer/vouchers/claim', 'VoucherController::claim');


    // Booking Routes
    $routes->get('customer/booking/seat-selection/(:num)', 'BookingController::seatSelection/$1');
    $routes->match(['GET', 'POST'], 'customer/booking/checkout-process', 'BookingController::checkout');
    $routes->post('customer/booking/process', 'BookingController::processCheckout');
    $routes->get('customer/booking/payment/(:segment)', 'BookingController::payment/$1');
    $routes->get('booking/payment/(:segment)', 'BookingController::payment/$1');
    $routes->get('booking/success/(:segment)', 'BookingController::success/$1');
    $routes->post('booking/api/check-voucher', 'BookingController::apiCheckVoucher');
    $routes->post('customer/booking/api-check-voucher', 'BookingController::apiCheckVoucher');
    $routes->get('my-bookings', 'BookingController::history');
    $routes->get('customer/history', 'BookingController::history');
    $routes->get('customer/booking/invoice/(:segment)', 'BookingController::invoice/$1');
    $routes->get('customer/booking/print-tickets/(:segment)', 'BookingController::printTickets/$1');
    $routes->get('customer/booking/receipt/(:segment)', 'BookingController::success/$1');
    $routes->post('customer/booking/confirm-payment', 'BookingController::confirmPayment');
    $routes->post('customer/booking/mock-payment', 'BookingController::mockPayment');
    $routes->post('customer/booking/cancel/(:num)', 'BookingController::cancel/$1');

    // Watchlist Routes
    $routes->get('customer/watchlist', 'WatchlistController::index');
    $routes->post('customer/watchlist/toggle', 'WatchlistController::toggle');

    // Food & Beverage Routes
    $routes->get('food/menu', 'FoodController::index');
    $routes->get('food/cart', 'FoodController::cart');
    $routes->post('food/api/cart/add', 'FoodController::addToCart');
    $routes->post('food/api/cart/update', 'FoodController::updateCart');
    $routes->post('food/api/cart/remove', 'FoodController::removeCart');
    $routes->post('food/api/cart/clear', 'FoodController::clearCart');
    $routes->get('food/checkout', 'FoodController::checkout');
    $routes->post('food/checkout/process', 'FoodController::processCheckout');
    
    // Food Orders
    $routes->get('food-orders', 'FoodOrderController::index');
    $routes->get('food-orders/show/(:segment)', 'FoodOrderController::show/$1');
    $routes->get('food/payment/(:segment)', 'FoodOrderController::payment/$1');
    $routes->post('food/confirm-payment', 'FoodOrderController::confirmPayment');
    $routes->post('food/mock-payment', 'FoodOrderController::mockPayment');
    $routes->get('food/success/(:segment)', 'FoodOrderController::success/$1');

    // Staff Invitation Acceptance
    $routes->post('invitation/process', 'StaffInvitationController::processAccept');

    // Notifications
    $routes->post('notifications/mark-read/(:num)', 'NotificationController::markAsRead/$1');
    $routes->post('notifications/mark-all-read', 'NotificationController::markAllAsRead');

    // Reviews
    $routes->post('review/store', 'ReviewController::store');
});

// Public Staff Invitation Route
$routes->get('invitation/accept/(:any)', 'Customer\StaffInvitationController::accept/$1');

$routes->get('movies', 'Home::catalog');
$routes->get('movies/(:num)', 'Home::movieDetail/$1');
$routes->get('cinemas', 'Home::cinemas');
$routes->get('promotions', 'Home::promotions');
$routes->get('jadwal', 'Home::weeklySchedule');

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
