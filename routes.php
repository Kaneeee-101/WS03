<?php

$router->get('/', 'HomeController@index');
$router->get('/listings', 'ListingController@index');
$router->get('/listing/create', 'ListingController@create'); // FIX: must be BEFORE /listing/{id}
$router->get('/listing/{id}', 'ListingController@show');