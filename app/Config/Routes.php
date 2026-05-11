<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('eggsheld', 'EggSheld::index');
$routes->get('about_us', 'About_Us::index');
