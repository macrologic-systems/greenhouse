<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth Routes (No authentication required)
$routes->get('login', 'Auth::login', ['as' => 'auth.login']);
$routes->post('authenticate', 'Auth::authenticate', ['as' => 'auth.authenticate']);
$routes->get('forgot-password', 'Auth::forgot_password', ['as' => 'auth.forgot_password']);
$routes->post('confirm-user', 'Auth::confirm_user', ['as' => 'auth.confirm_user']);
$routes->get('verify-otp', 'Auth::verify_otp', ['as' => 'auth.verify_otp']);
$routes->post('check-otp', 'Auth::check_otp', ['as' => 'auth.check_otp']);
$routes->get('reset-password', 'Auth::reset_password', ['as' => 'auth.reset_password']);
$routes->post('save-password', 'Auth::save_password', ['as' => 'auth.save_password']);
$routes->get('logout', 'Auth::logout', ['as' => 'auth.logout']);

// Protected Routes (Require Authentication)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index', ['as' => 'dashboard']);

    // Customers Routes
    $routes->get('customers', 'Customers::index', ['as' => 'customers']);
    $routes->get('customers/create', 'Customers::create', ['as' => 'customers.create']);
    $routes->post('customers/store', 'Customers::store', ['as' => 'customers.store']);
    $routes->get('customers/edit/(:num)', 'Customers::edit/$1', ['as' => 'customers.edit']);
    $routes->put('customers/update/(:num)', 'Customers::update/$1', ['as' => 'customers.update']);
    $routes->delete('customers/delete/(:num)', 'Customers::delete/$1', ['as' => 'customers.delete']);

    // Inventory Routes
    $routes->get('inventory', 'Inventory::index', ['as' => 'inventory']);
    $routes->get('inventory/create', 'Inventory::create', ['as' => 'inventory.create']);
    $routes->post('inventory/store', 'Inventory::store', ['as' => 'inventory.store']);
    $routes->get('inventory/edit/(:num)', 'Inventory::edit/$1', ['as' => 'inventory.edit']);
    $routes->put('inventory/update/(:num)', 'Inventory::update/$1', ['as' => 'inventory.update']);
    $routes->delete('inventory/delete/(:num)', 'Inventory::delete/$1', ['as' => 'inventory.delete']);

    // Orders Routes
    $routes->get('orders', 'Orders::index', ['as' => 'orders']);
    $routes->get('orders/create', 'Orders::create', ['as' => 'orders.create']);
    $routes->post('orders/store', 'Orders::store', ['as' => 'orders.store']);
    $routes->get('orders/edit/(:num)', 'Orders::edit/$1', ['as' => 'orders.edit']);
    $routes->put('orders/update/(:num)', 'Orders::update/$1', ['as' => 'orders.update']);
    $routes->delete('orders/delete/(:num)', 'Orders::delete/$1', ['as' => 'orders.delete']);

    $routes->get('orders/(:num)/lpo/create',  'Orders::createLpo/$1',  ['as' => 'orders.lpo.create']);
    $routes->post('orders/(:num)/lpo/store',  'Orders::storeLpo/$1',   ['as' => 'orders.lpo.store']);
    $routes->get('orders/lpo/(:num)/edit',    'Orders::editLpo/$1',   ['as' => 'orders.lpo.edit']);
    $routes->post('orders/lpo/(:num)/update', 'Orders::updateLpo/$1', ['as' => 'orders.lpo.update']);

    // Greenhouses Routes
    $routes->get('greenhouses', 'Greenhouses::index', ['as' => 'greenhouses']);
    $routes->get('greenhouses/create', 'Greenhouses::create', ['as' => 'greenhouses.create']);
    $routes->post('greenhouses/store', 'Greenhouses::store', ['as' => 'greenhouses.store']);
    $routes->get('greenhouses/crops/(:num)', 'Greenhouses::crops/$1', ['as' => 'greenhouses.crops']);
    $routes->post('greenhouses/store', 'Greenhouses::store', ['as' => 'greenhouses.crops.store']);

    $routes->get('greenhouses/edit/(:num)', 'Greenhouses::edit/$1', ['as' => 'greenhouses.edit']);
    $routes->put('greenhouses/update/(:num)', 'Greenhouses::update/$1', ['as' => 'greenhouses.update']);
    $routes->delete('greenhouses/delete/(:num)', 'Greenhouses::delete/$1', ['as' => 'greenhouses.delete']);
    $routes->post('greenhouses/(:num)/crops/assign', 'Greenhouses::assignOrderItem/$1', ['as' => 'greenhouses.crops.assign']);
    $routes->get('greenhouses/(:num)/crops/(:num)/unassign', 'Greenhouses::unassignOrderItem/$1/$2', ['as' => 'greenhouses.crops.unassign']);
    $routes->get('greenhouses/(:num)', 'Greenhouses::show/$1', ['as' => 'greenhouses.show']);

    // Crops Routes
    $routes->get('crops', 'Crops::index', ['as' => 'crops']);
    $routes->get('crops/create', 'Crops::create', ['as' => 'crops.create']);
    $routes->post('crops/store', 'Crops::store', ['as' => 'crops.store']);
    $routes->get('crops/edit/(:num)', 'Crops::edit/$1', ['as' => 'crops.edit']);
    $routes->put('crops/update/(:num)', 'Crops::update/$1', ['as' => 'crops.update']);
    $routes->delete('crops/delete/(:num)', 'Crops::delete/$1', ['as' => 'crops.delete']);

    // Reports Routes
    $routes->get('reports', 'Reports::index', ['as' => 'reports']);

    // Tasks Routes
    $routes->get('tasks', 'Tasks::index', ['as' => 'tasks']);
    $routes->get('tasks/create', 'Tasks::create', ['as' => 'tasks.create']);
    $routes->post('tasks/store', 'Tasks::store', ['as' => 'tasks.store']);
    $routes->get('tasks/edit/(:num)', 'Tasks::edit/$1', ['as' => 'tasks.edit']);
    $routes->put('tasks/update/(:num)', 'Tasks::update/$1', ['as' => 'tasks.update']);
    $routes->delete('tasks/delete/(:num)', 'Tasks::delete/$1', ['as' => 'tasks.delete']);

    // Users Routes
    $routes->get('users', 'Users::index', ['as' => 'users']);
    $routes->get('users/create', 'Users::create', ['as' => 'users.create']);
    $routes->post('users/store', 'Users::store', ['as' => 'users.store']);
    $routes->get('users/edit/(:num)', 'Users::edit/$1', ['as' => 'users.edit']);
    $routes->post('users/update/(:num)', 'Users::update/$1', ['as' => 'users.update']);
    $routes->delete('users/delete/(:num)', 'Users::delete/$1', ['as' => 'users.delete']);

    // Activity Logs
    $routes->get('activity', 'Activity::index', ['as' => 'activity']);
});
