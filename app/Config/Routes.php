<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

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
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// Core App Route Mappings
$routes->get('/', 'Home::index');

$routes->get('eggsheld', 'EggSheld::index');
$routes->get('about_us', 'About_Us::index');

$routes->get('forums', 'Forums::index');
$routes->post('forums/post', 'Forums::post');
$routes->post('forums/reply', 'Forums::reply');
$routes->get('forums/like/(:num)', 'Forums::like/$1');
$routes->post('/forums/report/(:num)', 'Forums::report/$1'); // 🔥 INTEGRATED REPORT ENVELOPE ROUTE ROUTING PATH
$routes->post('forums/delete/(:num)', 'Forums::delete/$1');

// This fixes your current 404 by explicitly mapping the URL in your screenshot:
$routes->get('my_account_management', 'My_Account_Management::index');

// Keep this one too if your navbar link points to '/my-account':
$routes->get('my-account', 'My_Account_Management::index');

// POST action endpoints for your form confirmation buttons
$routes->post('my-account/update-username', 'My_Account_Management::updateUsername');
$routes->post('my-account/update-email', 'My_Account_Management::updateEmail');
$routes->post('my-account/update-password', 'My_Account_Management::updatePassword');
// Avatar updates mapping
$routes->post('my-account/update-avatar', 'My_Account_Management::updateAvatar');

// Account deletion mapping
$routes->post('my-account/delete-account', 'My_Account_Management::deleteAccount');

$routes->get('contact_us', 'Contact_Us::index');

$routes->get('admin_panel', 'Admin_Panel::index');
$routes->post('admin_panel/executeUserAction', 'Admin_Panel::executeUserAction');
$routes->post('admin_panel/executePostAction', 'Admin_Panel::executePostAction'); // 🔥 FIXED: Added missing routing bridge endpoint map

$routes->get('privacy_policy', 'Privacy_Policy::index');

$routes->get('login', 'Login::index');
$routes->post('login', 'Login::submit');
$routes->get('logout', 'Logout::index');
$routes->get('sign_up', 'Sign_Up::index');
$routes->post('sign_up', 'Sign_Up::submit');
$routes->get('forgot_pass', 'Forgot_Pass::index');

$routes->get('forgot-password', 'Forgot_Pass::index');
$routes->post('forgot-password/change', 'Forgot_Pass::changePassword');