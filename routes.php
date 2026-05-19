<?php

$router->get('/', 'HomeController@index');
$router->get('/listings', 'ListingController@index');
$router->get('/listing/create', 'ListingController@create', ['auth']);
$router->get('/post-job', 'ListingController@create');
$router->get('/listings/search', 'ListingController@search');
$router->post('/post-job', 'ListingController@store');

$router->post('/listings/create', 'ListingController@store', ['auth']);
$router->get('/listing/{id}', 'ListingController@show');

$router->get('/listing/{id}/edit', 'ListingController@edit', ['auth']);
$router->post('/listing/{id}/edit', 'ListingController@update', ['auth']);
$router->post('/listing/{id}/delete', 'ListingController@destroy', ['auth']); 

$router->get('/auth/register', 'UserController@create', ['guest']);
$router->get('/auth/login', 'UserController@login', ['guest']);

$router->post('/auth/register', 'UserController@store', ['guest']);
$router->post('/auth/logout', 'UserController@logout', ['auth']);
$router->post('/auth/login', 'UserController@authenticate', ['guest']);
