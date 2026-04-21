
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>formulario en php</title>
    <link rel="stylesheet" href="peuqe.css">
</head>
<body>

<!-- Contenedor para css -->
<div class="div-box">
    <!-- formulario que utiliza php con method post -->
  <form id="formulario" action="recepcion.php" method="POST">
<!-- campos que lleva el formulario -->
  <label>Nombre:</label><br>
  <input id = "nombre" type="text" name="nombre"><br>

  <label>Apellido:</label><br>
  <input  id =  "apellido" type="text" name="apellido"><br>

  <label>Email:</label><br>
  <input id = "email" type="email" name="email"><br>

  <label>Contraseña:</label><br>
  <input id = "password" type="password" name="password"><br><br>
  
<label>Ingrese su monto: </label><br>
  <input id = "monto" type="number" name="monto"><br><br>
<!-- Botón que sube la información -->
  <input type="submit" value="Enviar información">
</form>
</div>



<script src="scrpits2.js"></script>
</body>
</html>