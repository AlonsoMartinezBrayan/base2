<?php

if(!isset($_POST["nombre"]) || !isset($_POST["apellidos"]) || !isset($_POST["sexo"])) exit();


include_once "base_de_datos.php"; 

$nombre = $_POST["nombre"];
$apellidos = $_POST["apellidos"];
$edad = $_POST["edad"];
$sexo = $_POST["sexo"];
$telefono = $_POST["telefono"];

$sentencia = $base_de_datos->prepare("INSERT INTO personas(nombre, apellidos, edad, sexo, telefono) VALUES(?, ?, ?, ?, ?);");
$resultado = $sentencia->execute([$nombre, $apellidos,  $edad, $sexo,  $telefono]);


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center; 
            justify-content: center; 
        }
        .result-box {
            max-width: 500px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: white;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="result-box">
        <?php
        
        if($resultado === TRUE) {
            echo '<h4 class="text-success mb-3"> Insertado correctamente</h4>';
            echo '<p>El usuario "' . htmlspecialchars($nombre) . ' ' . htmlspecialchars($apellidos) . '" ha sido registrado.</p>';
        } else {
            echo '<h4 class="text-danger mb-3">❌ Algo salió mal</h4>';
            echo '<p>Por favor verifica que la tabla exista y la configuración de la base de datos.</p>';
            echo '<p class="small text-muted">Error de la base de datos.</p>';
        }
        ?>

        <a href="formulario.html" class="btn btn-secondary mt-4">
            Regresar al Formulario
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcXh7aUj2YJ7GzP2M5t" crossorigin="anonymous"></script>
</body>
</html>

<?php // Cierre de PHP si hubiera más código después de este punto
// Nota: Aquí se asume que el archivo del formulario se llama index.html
// Si tu formulario tiene otro nombre (ej. formulario.html), cambia el 'href' en la etiqueta <a>.
