<?php

/** @var \Laravel\Lumen\Routing\Router $router */


$router->group(['prefix' => 'servicios'], function () use ($router) {
    $router->post('/', 'ServicioController@store');
    $router->get('/', 'ServicioController@index');
    $router->get('/{id}', 'ServicioController@show');
    $router->put('/{id}', 'ServicioController@update');
    $router->delete('/{id}', 'ServicioController@destroy');
});

$router->group(['prefix' => 'paquetes'], function () use ($router) {
    $router->post('/', 'PaqueteController@store');
    $router->get('/', 'PaqueteController@index');
    $router->get('/{id}', 'PaqueteController@show');
    $router->put('/{id}', 'PaqueteController@update');
    $router->delete('/{id}', 'PaqueteController@destroy');

     
});