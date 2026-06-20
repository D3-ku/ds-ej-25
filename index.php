
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenido</h1>
    
</body>
</html>

<?php

require_once "modelo/cliente.php";
require_once "modelo/pedido.php";
require_once "modelo/producto.php";



$Cliente = new Cliente;
$Cliente->Nombre = $_POST;
$Cliente->Apellido = $_POST;

$Pedido1 = new Pedido;
$Pedido1->Numero = "1" ;
$Pedido1->Fecha = "20/10/2026";

$Pedido2 = new Pedido;
$Pedido2->Numero = "2";
$Pedido2->Fecha = "31/10/2002";

$Producto1 = new Producto;
$Producto1->Nombre = "Alfajor";
$Producto1->Precio = "$2000";
$Producto1->Stock = "5";

$Producto2 = new Producto;
$Producto2->Nombre = "Paragolpe";
$Producto2->Precio = "$200.000";
$Producto2->Stock = "1";

$Producto3 = new Producto;
$Producto3->Nombre = "pepsi";
$Producto3->Precio = "$4000";
$Producto3->Stock = "1000";

?>

