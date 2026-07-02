<?php
require('config/conectar.php');
require('config/datos.php');

$registro = new Datos();
$pdo = $registro->conectar();
$monedas = $pdo->query("SELECT * FROM monedas")
                ->fetchAll(PDO::FETCH_ASSOC)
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
    <div class="h1">
      <h1 class="titulo1">Formulario de producto</h1>
    </div>
       <form id="formProducto" class="insert" action="" method="post">
           <div id="resultado" class="resultado "></div>
           
       </form>
</body>
</html>