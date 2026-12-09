<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', 'Home::index');
$routes->get('drawingindex', 'drawingindex::index'); 
$routes->get('Dibujos', 'Dibujos::index');
$routes->get('Ilustraciones', 'Ilustraciones::index');
$routes->get('Bocetos', 'Bocetos::index');
$routes->get('Comics', 'Comics::index');
$routes->get('login', 'Auth::login'); 
$routes->post('login', 'Auth::processLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('register', 'Auth::register'); 
$routes->post('register', 'Auth::processRegister');
$routes->get('subir', 'Subir::formulario'); 
$routes->post('subir', 'Subir::index');     
$routes->get('Donacionindex', 'Donaciones::index');
$routes->get('donar', 'Donaciones::index');              
$routes->post('donar', 'Donaciones::crear');             
$routes->get('donar/exito', 'Donaciones::exito');        
$routes->get('donar/fallo', 'Donaciones::fallo');
$routes->get('donar/pendiente', 'Donaciones::pendiente');
$routes->post('donaciones/webhook', 'Donaciones::webhook');  
$routes->get('feed', 'Feed::index');
$routes->post('feed/comentar', 'Feed::comentar');


// 1. RUTAS DE AUTENTICACIÓN DE USUARIO
    // 1.1 Definí la ruta para mostrar el formulario de registro
    // 1.2 Definí la ruta para procesar el formulario de registro
    // 1.3 Definí la ruta para mostrar el formulario de inicio de sesión
    // 1.4 Definí la ruta para procesar el formulario de inicio de sesión
    // 1.5 Definí la ruta para cerrar sesión