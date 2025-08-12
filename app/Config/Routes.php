<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// Tambahkan route untuk rate card
$routes->get('/workflow', 'Home::workflow');
$routes->get('/about', 'Home::about');
$routes->get('/contact', 'Home::contact');
$routes->get('/layanan', 'Home::layanan');
$routes->get('/detail_layanan', 'Home::detail');