<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return "
    <h1>Actividad 2: Consultas SQL en Laravel</h1>
    <h2>Rutas disponibles:</h2>
    <ul>
        <li><a href='/insertar-datos'>/insertar-datos</a> - Insertar datos de prueba</li>
        <li><a href='/pedidos-usuario-2'>/pedidos-usuario-2</a> - Pedidos del usuario 2</li>
        <li><a href='/pedidos-con-usuarios'>/pedidos-con-usuarios</a> - Pedidos con info de usuarios</li>
        <li><a href='/pedidos-rango'>/pedidos-rango</a> - Pedidos entre $100-$250</li>
        <li><a href='/usuarios-nombre-R'>/usuarios-nombre-R</a> - Usuarios que empiezan con R</li>
        <li><a href='/total-pedidos-usuario-5'>/total-pedidos-usuario-5</a> - Total pedidos usuario 5</li>
        <li><a href='/pedidos-ordenados'>/pedidos-ordenados</a> - Pedidos ordenados por total</li>
        <li><a href='/suma-total-pedidos'>/suma-total-pedidos</a> - Suma total de pedidos</li>
        <li><a href='/pedido-mas-economico'>/pedido-mas-economico</a> - Pedido más económico</li>
        <li><a href='/pedidos-agrupados'>/pedidos-agrupados</a> - Pedidos agrupados por usuario</li>
        <li><a href='/probar-todas'>/probar-todas</a> - Probar todas las consultas</li>
    </ul>
    ";
});

// Rutas para las consultas
Route::get('/insertar-datos', [ConsultasController::class, 'insertarDatosPrueba']);
Route::get('/pedidos-usuario-2', [ConsultasController::class, 'pedidosUsuario2']);
Route::get('/pedidos-con-usuarios', [ConsultasController::class, 'pedidosConUsuarios']);
Route::get('/pedidos-rango', [ConsultasController::class, 'pedidosRango100a250']);
Route::get('/usuarios-nombre-R', [ConsultasController::class, 'usuariosNombreEmpiezaConR']);
Route::get('/total-pedidos-usuario-5', [ConsultasController::class, 'totalPedidosUsuario5']);
Route::get('/pedidos-ordenados', [ConsultasController::class, 'pedidosConUsuariosOrdenados']);
Route::get('/suma-total-pedidos', [ConsultasController::class, 'sumaTotalPedidos']);
Route::get('/pedido-mas-economico', [ConsultasController::class, 'pedidoMasEconomico']);
Route::get('/pedidos-agrupados', [ConsultasController::class, 'pedidosAgrupadosPorUsuario']);
Route::get('/probar-todas', [ConsultasController::class, 'probarTodasConsultas']);