<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/process_login', 'Auth::process_login');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('enquiry/view', 'Enquiry::view');
$routes->get('enquiry/add', 'Enquiry::add');
$routes->post('enquiry/store', 'Enquiry::store');
$routes->get('booking/view', 'Booking::view');
$routes->get('staff/view', 'Staff::view');
$routes->get('staff/add', 'Staff::add');
$routes->post('staff/store', 'Staff::store');
$routes->get('driver/view', 'Driver::index');
$routes->get('driver/add', 'Driver::add');
$routes->post('driver/store', 'Driver::store');
$routes->get('assign/view', 'AssignVehicle::index');
$routes->get('assign/add', 'AssignVehicle::create');
$routes->get('vehicle/view', 'Vehicle::index');
$routes->get('vehicle/add', 'Vehicle::create');
$routes->get('payment/view', 'Payment::view');
$routes->get('payment/add', 'Payment::add');

$routes->get('notes', 'Notes::index');




