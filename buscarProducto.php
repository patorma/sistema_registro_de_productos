<?php

require('config/conectar.php');
require('config/datos.php');

$registro = new Datos();
// se valida que venga el codigo del producto y no este vacio
if(isset($_POST['codigo'])&& !empty($_POST['codigo'])){
    $codigo_producto = $_POST['codigo'];
    // SE BUSCA EN LA BD QUE ESTE EL CODIGO MOSTRANDO EL ID DE ESTE
    $buscarCodigoProudcto = $registro->getDato("SELECT id_producto FROM productos WHERE codigo_producto =?",[$codigo_producto]);

  if($buscarCodigoProudcto){
     echo "<span style='color:red;'>El código del producto<strong>$codigo_producto</strong> ya existe.</span>";
  }else {
      echo "<span style='color:green;'>El código está disponible.</span>";
  }
} else {
    echo "<span style='color:orange;'>Código no recibido.</span>";
}