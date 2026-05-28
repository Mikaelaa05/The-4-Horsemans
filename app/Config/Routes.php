<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('eggsheld', 'EggSheld::index');
$routes->get('about_us', 'About_Us::index');
$routes->get('forums', 'Forums::index');
$routes->post('forums/post', 'Forums::post');
$routes->post('forums/reply', 'Forums::reply');
$routes->get('forums/like/(:num)', 'Forums::like/$1');
$routes->get('my_account_management', 'My_Account_Management::index');
$routes->get('contact_us', 'Contact_Us::index');
$routes->get('admin_panel', 'Admin_Panel::index');
$routes->get('privacy_policy', 'Privacy_Policy::index');
$routes->get('login', 'Login::index');
$routes->post('login', 'Login::submit');
$routes->get('logout', 'Logout::index');
$routes->get('sign_up', 'Sign_Up::index');
$routes->post('sign_up', 'Sign_Up::submit');
$routes->get('forgot_pass', 'Forgot_Pass::index');