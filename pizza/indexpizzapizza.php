<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stilos.css">
</head>
<head>
    
    <h1>Little Caesars - curso de php - 5to laboratoerio</h1>

</head>
<body>
    <div>
       <!-- Formulario de datos -->
       <form action="index3.php" method="post">
         <label for="nombre">Nombre: </label>
         <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre" requerid><br><br>

         <label for="apellido">Apellido:</label>
         <input type="text" id="apellido" name="apellido" placeholder="Ingrese su apellido" requerid><br><br>

         <label for="correo electrónico">Correo Electrónico </label>
         <input type="text" id="correo electrónico" placeholder="Ingrese su apellido" requerid><br><br>

         <label for="contraseña">Contraseña: </label>
         <input type="text" id="contraseña" placeholcer="Ingrese su contraseña" requerid><br><br>
          <label>Monto de la compra (Q):</label>
         <input type="number" name="monto" step="0.01" placeholder="Ej: 35.00" required>
         <input type="submit" value="Enviar">
        </form>
</div>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Check for empty fields (Added missing || operators and fixed name keys)
    if (empty($_POST['nombre']) || empty($_POST['apellido']) || empty($_POST['correo']) || empty($_POST['contraseña'])) {
        echo "<script>alert('Por favor, completa todos los campos');</script>";
    } else {
        // Fixed concatenation and variable casing ($_POST is case sensitive)
        echo "<script>alert('Bienvenido, " . $_POST['nombre'] . " " . $_POST['apellido'] . "');</script>";
    }

    // 2. Logic for Amount (Monto)
    if (isset($_POST['monto'])){
        $monto = $_POST['monto'];
        
        if ($monto >= 30){
            $descuento = $monto * 0.90; // Calculate 10% off
            echo "<p>El monto total a pagar con descuento es: Q" . number_format($descuento, 2) . "</p>";
        } else { 
            echo "<p>No aplica descuento del 10%. Total: Q" . number_format($monto, 2) . "</p>";
        }
    }
}
?>

<script src="script.js"></script>
</body>
</html>