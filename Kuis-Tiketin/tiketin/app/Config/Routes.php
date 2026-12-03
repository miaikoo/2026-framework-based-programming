<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');

// Diganti AuthController pada sprint Authentication.
$routes->get('login', 'HomeController::comingSoon');
$routes->get('register', 'HomeController::comingSoon');
