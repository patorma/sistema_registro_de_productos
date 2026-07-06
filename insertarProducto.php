<?php
require('config/conectar.php');
require('config/datos.php');

header("Content-Type: application/json");


try {
    $registro = new Datos();
   
    if(!isset($_POST['codigo'])){
        throw new Exception("Codigo no enviado.");
    }

    $codigo_producto = trim($_POST['codigo']);
    $nombre_producto = $_POST['nombre_producto'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];
    $materiales = $_POST['materiales'] ?? [];
    $moneda_id = $_POST['moneda_id'];
    $bodega_id = $_POST['bodega_id'];
    $sucursal_id = $_POST['sucursal_id'];

    if(strlen($codigo_producto) < 5 || strlen($nombre_producto) <2 || $precio <= 0 ||  strlen($descripcion) < 10 ||  count($materiales) < 2 || !$moneda_id || !$bodega_id || !$sucursal_id){
        throw new Exception("Huno un error en los datos ingresados.");
    }

    // primero se inserta en la tabla productos
    $sql = "INSERT INTO productos(codigo_producto,nombre_producto,precio,descripcion,materiales_de_producto,moneda_id ) VALUES(?,?,?,?,?,?)";

    $params=[ $codigo_producto,$nombre_producto,$precio,  $descripcion,
     '{' . implode(',', array_map(function($m){return '"' . $m . '"';}, $materiales)) . '}',
     $moneda_id
     ];

    // Luego se obtiene el id del  último registro insertado
     $idProducto = $registro->setDato($sql,$params);
     
      // con el id del producto más el id de la sucursal, id obtenida
    //en la linea de código anterior, se inserta esos datos en la tabla
    //intermedia de producto_sucrsal
    $sql2 = "INSERT INTO producto_sucursal (sucursal_id ,producto_id)
             VALUES(?,?)";
    $registro->setDato($sql2,[$sucursal_id,$idProducto]);
      echo json_encode([
        "estado" => "ok",
        "mensaje" => "Ptroducto registrado correctamente"
    ]);


}catch(Exception $e){

    echo json_encode([
        "estado" => "error",
        "mensaje" => $e->getMessage()
    ]);
}