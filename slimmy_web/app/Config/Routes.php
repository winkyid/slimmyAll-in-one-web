<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('layanan', 'Home::layanan');
$routes->get('kontak', 'Home::kontak');
$routes->get('product/(:segment)', 'Home::product/$1');

// Client Dashboard
$routes->get('dashboard', 'Dashboard::index');
$routes->get('dashboard/orders', 'Dashboard::orders');
$routes->post('dashboard/orders/cancel/(:num)', 'Dashboard::cancelOrder/$1');

// Auth Routes
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register', 'Auth::register');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/otp', 'Auth::otp');
$routes->post('auth/otp', 'Auth::otp');
$routes->get('auth/mockInbox', 'Auth::mockInbox');
$routes->get('auth/logout', 'Auth::logout');

// Cart Routes
$routes->get('cart/list', 'Cart::list');
$routes->post('cart/add/(:num)', 'Cart::add/$1');
$routes->post('cart/remove/(:num)', 'Cart::remove/$1');
$routes->post('cart/checkout-item/(:num)', 'Cart::checkoutItem/$1');
$routes->post('cart/checkout', 'Cart::checkout');

// Admin Routes
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin::index');

    $routes->post('products/store', 'Admin::storeProduct');
    $routes->post('products/update/(:num)', 'Admin::updateProduct/$1');
    $routes->post('products/delete/(:num)', 'Admin::deleteProduct/$1');

    $routes->post('categories/store', 'Admin::storeCategory');
    $routes->post('categories/delete/(:num)', 'Admin::deleteCategory/$1');

    $routes->post('orders/status/(:num)', 'Admin::updateOrderStatus/$1');
    $routes->get('orders/list', 'Admin::ordersList');
});

// Checkout (single product)
$routes->post('checkout/(:num)', 'Home::checkout/$1');
