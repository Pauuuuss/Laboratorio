<html>
<head>
</head>
<body>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $monto = floatval($_POST['monto']);

    echo "<h2>Resumen del Registro</h2>";
    echo "Nombre: " . htmlspecialchars($nombre) . "<br>";
    echo "Correo: " . htmlspecialchars($correo) . "<br>";
    echo "Monto original: $" . $monto . "<br>";

    $descuento = 0;

    if ($monto > 300 && $monto < 500) {
        $descuento = 0.42;
    } elseif ($monto > 80 && $monto <= 200) {
        $descuento = 0.25;
    } elseif ($monto > 30) {
        $descuento = 0.10;
    }

    if ($descuento > 0) {
        $total = $monto - ($monto * $descuento);
        echo "<strong>Descuento aplicado: " . ($descuento * 100) . "%</strong><br>";
        echo "<strong>Total a pagar: $" . $total . "</strong>";
    } else {
        echo "<strong>No aplica descuento</strong><br>";
        echo "Total a pagar: $" . $monto;
    }

} else {
    echo "No se ha enviado información.";
}

?>
</body>
</html>