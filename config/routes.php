<?php
// Sistema de rutas
$router->add('GET', '/', 'HomeController@index');
$router->add('GET', '/test-db', 'HomeController@testDB');
$router->add('GET', '/login', 'AuthController@showLogin');
$router->add('POST', '/login', 'AuthController@login');
$router->add('GET', '/register', 'AuthController@showRegister');
$router->add('POST', '/register', 'AuthController@register');
$router->add('POST', '/logout', 'AuthController@logout');

// Rutas de autor
$router->add('GET', '/author/dashboard', 'AuthorController@dashboard');
$router->add('GET', '/author/books', 'AuthorController@books');
$router->add('GET', '/author/books/create', 'AuthorController@create');
$router->add('POST', '/author/books/store', 'AuthorController@store');
$router->add('GET', '/author/books/edit/{id}', 'AuthorController@edit');
$router->add('POST', '/author/books/update/{id}', 'AuthorController@update');
$router->add('POST', '/author/books/delete/{id}', 'AuthorController@delete');
$router->add('GET', '/author/stats', 'AuthorController@stats');

// Rutas de lector  
$router->add('GET', '/reader/dashboard', 'ReaderController@dashboard');
$router->add('GET', '/reader/books', 'ReaderController@books');
$router->add('GET', '/reader/loans', 'ReaderController@loans');
$router->add('POST', '/reader/loans/request', 'ReaderController@requestLoan');
$router->add('POST', '/reader/loans/return/{id}', 'ReaderController@returnLoan');
$router->add('POST', '/reader/loans/renew/{id}', 'ReaderController@renewLoan');
$router->add('GET', '/reader/history', 'ReaderController@history');