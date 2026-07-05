<?php
require('config/conectar.php');
require('config/datos.php');

$registro = new Datos();
$pdo = $registro->conectar();
$monedas = $pdo->query("SELECT id_moneda,tipo_moneda FROM monedas")
                ->fetchAll(PDO::FETCH_ASSOC);
// $bodegas = $pdo->query("SELECT id_bodega,nombre_bodega FROM bodegas")
//                 ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulario</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
    
       <form id="formProducto" class="insert" action="" method="post">
        <div class="h1">
          <h1 class="titulo1">Formulario de producto</h1>
        </div>
           <div id="resultado" class="resultado "></div>
           <div class="grupo">
             <label for="codigo_producto" class="form-label">Código</label>
             <input type="text" name="codigo" class="codigo" id="codigo" maxlength="15">
           </div>
           <div class="grupo">
             <label for="nombre_producto" class="form-label-nombre">Nombre</label>
          <input type="text" name="nombre_producto" class="nombre_producto" id="nombre_producto" maxlength="50">
           </div>
         <div class="grupo">
          <label for="bodega_id" class="bodega">Bodega</label>
          <select name="bodega_id" id="bodega_id" class="select_bodega">
            <option value=""></option>
            <?php
            $bodegas = $registro->getDatos("SELECT id_bodega,nombre_bodega FROM bodegas ");
            foreach ($bodegas as $bodega) {
              echo "<option value='{$bodega['id_bodega']}'>{$bodega['nombre_bodega']}</option>";
            }
            ?>
          </select>
         </div>
          <div class="grupo">
            <label for="sucursal_id">Sucursal</label>
          <select name="sucursal_id" id="sucursal_id">
            <option value=""></option>
          </select>
          </div>
           <div class="grupo">
             <label for="moneda_id">Moneda</label>
          <select name="moneda_id" id="moneda_id">
            <option value=""></option>
            <?php
            $monedas = $registro->getDatos("SELECT id_moneda,tipo_moneda FROM monedas");
            foreach ($monedas as $moneda) {
              echo "<option value='{$moneda['id_moneda']}'>{$moneda['tipo_moneda']}</option>";
            }
            ?>
          </select>
           </div>
           <div class="grupo">
               <label for="precio">Precio</label>
          <input type="text" name="precio" id="precio">
           </div> 
        
      
        <div id="materiales" class="materiales">
          <label for="" class="material">Material del Producto</label>
          <input type="checkbox" name="materiales[]" id="" value="Plastico"> Plástico
          <input type="checkbox" name="materiales[]" id="" value="Metal"> Metal
          <input type="checkbox" name="materiales[]" id="" value="Madera"> Madera
          <input type="checkbox" name="materiales[]" id="" value="Vidrio"> Vidrio
          <input type="checkbox" name="materiales[]" id="" value="Textil"> Textil
        </div>
        <div class="descripcion">
           <label for="descripcion" class="label-descripcion">Descripción</label>
          <textarea name="descripcion" id="descripcion" class="input-descripcion" maxlength="1000"></textarea>
          <button type="submit" class="btn-guardar">Guardar Producto</button>
        </div>
        
       </form>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>  
 <script src="js/validar.js"></script>    
 <script src="js/sucursales.js"></script>
</body>
</html>