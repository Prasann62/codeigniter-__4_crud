<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'ManagerLogin::index');
$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/manager/login', 'ManagerLogin::index');
$routes->post('/manager/login_auth', 'ManagerLogin::loginAuth');
$routes->get('/enquiry/add', 'Enquiry::add');
$routes->get('/view/enquiry', 'Enquiry::index');
$routes->get('/bookings', 'Bookings::index');
$routes->get('/staff/view', 'Staff::view');
$routes->get('/staff/add', 'Staff::add');



$routes->get('/login', 'Auth::index', ['filter' => 'noauth']);         // admin login form
$routes->post('/login', 'Auth::login', ['filter' => 'noauth']);       // admin login handler


