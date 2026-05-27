<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */


$routes->post('auth/register', 'Api\Auth::register');
$routes->post('auth/login',    'Api\Auth::login');


$routes->group('auth', ['filter' => 'jwt'], function ($routes) {
    $routes->get('profile', 'Api\Auth::profile');
});


$routes->group('books', ['filter' => 'jwt'], function ($routes) {
    $routes->get('','Api\Books::index');
    $routes->get('(:num)','Api\Books::show/$1');
    $routes->post('',  'Api\Books::create');
    $routes->put('(:num)','Api\Books::update/$1');
    $routes->delete('(:num)','Api\Books::delete/$1');
});

