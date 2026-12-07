<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('mejor-freidora-de-aire', 'Pages::bestOf/mejor-freidora-de-aire');
$routes->get('mejor-freidora-de-aire-barata', 'Pages::bestOf/mejor-freidora-de-aire-barata');
$routes->get('mejor-freidora-de-aire-4-litros', 'Pages::bestOf/mejor-freidora-de-aire-4-litros');
$routes->get('mejor-freidora-de-aire-dos-cestas', 'Pages::bestOf/mejor-freidora-de-aire-dos-cestas');
$routes->get('test-layout', 'Pages::testLayout');
$routes->get('best-of/(:segment)', 'Pages::bestOf/$1');
$routes->get('review/(:segment)', 'Pages::review/$1');
$routes->get('vs/(:segment)', 'Pages::vs/$1');
$routes->get('sobre-nosotros', 'Home::sobreNosotros');
