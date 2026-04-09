<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes): void {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attempt');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::store');
    $routes->get('forgot-password', 'AuthController::forgotPassword');
    $routes->post('forgot-password', 'AuthController::sendReset');
    $routes->get('reset-password/(:segment)', 'AuthController::resetPassword/$1');
    $routes->post('reset-password/(:segment)', 'AuthController::performReset/$1');
});

$routes->get('logout', 'AuthController::logout', ['filter' => 'auth']);
$routes->get('payments/(:num)/proof', 'PaymentProofController::show/$1', ['filter' => 'auth']);

$routes->post('payment/callback', 'PaymentController::callback');
$routes->post('payment/callback/(:segment)', 'PaymentController::callback/$1');

$routes->group('admin', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('', 'AdminDashboardController::index', ['filter' => 'role:super_admin,admin']);
    $routes->get('/', 'AdminDashboardController::index', ['filter' => 'role:super_admin,admin']);
    $routes->get('members', 'AdminMemberController::index', ['filter' => 'role:super_admin,admin']);
    $routes->get('members/(:num)', 'AdminMemberController::show/$1', ['filter' => 'role:super_admin,admin']);
    $routes->post('members/(:num)/status', 'AdminMemberController::updateStatus/$1', ['filter' => 'role:super_admin,admin']);
    $routes->get('packages', 'AdminPackageController::index', ['filter' => 'role:super_admin,admin']);
    $routes->post('packages', 'AdminPackageController::save', ['filter' => 'role:super_admin,admin']);
    $routes->post('packages/(:num)', 'AdminPackageController::update/$1', ['filter' => 'role:super_admin,admin']);
    $routes->get('payments', 'AdminPaymentController::index', ['filter' => 'role:super_admin,admin']);
    $routes->post('payments/(:num)/approve', 'AdminPaymentController::approve/$1', ['filter' => 'role:super_admin,admin']);
    $routes->post('payments/(:num)/reject', 'AdminPaymentController::reject/$1', ['filter' => 'role:super_admin,admin']);
    $routes->post('payments/(:num)/notes', 'AdminPaymentController::notes/$1', ['filter' => 'role:super_admin,admin']);
    $routes->get('withdrawals', 'AdminWithdrawalController::index', ['filter' => 'role:super_admin,admin']);
    $routes->post('withdrawals/(:num)/process', 'AdminWithdrawalController::process/$1', ['filter' => 'role:super_admin,admin']);
    $routes->get('products', 'AdminProductController::index', ['filter' => 'role:super_admin,admin']);
    $routes->post('products', 'AdminProductController::save', ['filter' => 'role:super_admin,admin']);
    $routes->post('products/(:num)', 'AdminProductController::update/$1', ['filter' => 'role:super_admin,admin']);
    $routes->get('orders', 'AdminOrderController::index', ['filter' => 'role:super_admin,admin']);
    $routes->post('orders/(:num)/mark-paid', 'AdminOrderController::markPaid/$1', ['filter' => 'role:super_admin,admin']);
    $routes->get('settings', 'AdminSettingController::index', ['filter' => 'role:super_admin,admin']);
    $routes->post('settings', 'AdminSettingController::save', ['filter' => 'role:super_admin,admin']);
    $routes->get('reports', 'AdminReportController::index', ['filter' => 'role:super_admin,admin']);
    $routes->get('users', 'AdminUserController::index', ['filter' => 'role:super_admin']);
    $routes->post('users', 'AdminUserController::save', ['filter' => 'role:super_admin']);
    $routes->post('users/(:num)/toggle', 'AdminUserController::toggle/$1', ['filter' => 'role:super_admin']);
});

$routes->group('member', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('', 'MemberDashboardController::index', ['filter' => 'role:member,super_admin,admin']);
    $routes->get('/', 'MemberDashboardController::index', ['filter' => 'role:member,super_admin,admin']);
    $routes->get('profile', 'MemberProfileController::index', ['filter' => 'role:member,super_admin,admin']);
    $routes->post('profile', 'MemberProfileController::save', ['filter' => 'role:member,super_admin,admin']);
    $routes->get('network', 'MemberNetworkController::index', ['filter' => 'role:member,super_admin,admin']);
    $routes->get('wallet', 'MemberWalletController::index', ['filter' => 'role:member,super_admin,admin']);
    $routes->post('withdrawals', 'MemberWalletController::withdraw', ['filter' => 'role:member,super_admin,admin']);
    $routes->get('products', 'MemberOrderController::products', ['filter' => 'role:member,super_admin,admin']);
    $routes->post('orders', 'MemberOrderController::store', ['filter' => 'role:member,super_admin,admin']);
    $routes->get('payments', 'MemberPaymentController::index', ['filter' => 'role:member,super_admin,admin']);
    $routes->post('payments/(:num)/proof', 'MemberPaymentController::uploadProof/$1', ['filter' => 'role:member,super_admin,admin']);
});
