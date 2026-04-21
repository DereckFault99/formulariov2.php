

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>revision</title>
    <script src="scrpits2.js"></script>
    <link rel="stylesheet" href="recep.css">
</head>
<body>
    <div class="caja2">
    <?php
// indica que se esta enviando informaciòn a una pagina web
if ($_SERVER["REQUEST_METHOD"] == "POST") {
//registra los datos y los almacena
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
//imprimir los datos ya recibidos y concatenar
    echo "<h2>Datos recibidos:</h2>";
    echo "Nombre: " . $nombre . "<br>";
    echo "Apellido: " . $apellido . "<br>";
    echo "Email: " . $email . "<br>";



if (isset($_POST['Monto'])) {

    $monto = floatval($_POST['Monto']);

    if ($monto > 0) {

        echo "Monto original: " . $monto . "<br>";

        // Lógica de descuentos
        if ($monto >= 30 && $monto < 80) {
            $total = $monto - ($monto * 0.10);
            echo "Total con descuento (10%): " . $total;

        } elseif ($monto >= 80 && $monto < 200) {
            $total = $monto - ($monto * 0.25);
            echo "Total con descuento (25%): " . $total;

        } elseif ($monto >= 200 && $monto < 500) {
            $total = $monto - ($monto * 0.42);
            echo "Total con descuento (42%): " . $total;

        } else {
            echo "No aplica a ningún rango de descuento.";
        }

    } else {
        echo "No hay monto válido a cobrar.";
    }

} else {
    echo "No se recibió el monto.";
}
}
?>







</div>
</body>
</html>