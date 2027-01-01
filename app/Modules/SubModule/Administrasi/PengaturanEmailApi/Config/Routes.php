<?php 
if (!isset($routes)) { 
    $routes = \Config\Services::routes(true); 
} 

$routes->group('pengaturan-email-api', ['namespace' => 'PengaturanEmailApi\Controllers'], function ($subroutes) { 
    $subroutes->add('', 'PengaturanEmailApi::index'); 
    $subroutes->add('index', 'PengaturanEmailApi::index'); 
    $subroutes->add('update', 'PengaturanEmailApi::update'); 
    $subroutes->post('test-ai', 'PengaturanEmailApi::testAi');
});
