<?php
require ('../config/conectar.php');
require ('../config/datos.php');

$sucursal = new Datos();

$bodega_id = $_GET['bodega_id'] ?? 0;
$sucursales = $sucursal->getDatos("SELECT id_sucursal,nombre_sucursal FROM sucursales WHERE bodega_id = ?",[$bodega_id]);
header('Content-Type: application/json');
echo json_encode($sucursales);