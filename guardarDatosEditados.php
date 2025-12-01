<?php

if (
    !isset($_POST["nombre"]) ||
    !isset($_POST["apellidos"]) ||
    !isset($_POST["edad"]) ||
    !isset($_POST["sexo"]) ||
    !isset($_POST["telefono"]) ||
    !isset($_POST["id"])
) {
    
    exit("Error: Faltan datos para la edición.");
}


$id = $_POST["id"];


include_once "base_de_datos.php";

$nombre = $_POST["nombre"];
$apellidos = $_POST["apellidos"];
$edad = $_POST["edad"];
$sexo = $_POST["sexo"];
$telefono = $_POST["telefono"];

$sentencia = $base_de_datos->prepare("UPDATE personas SET nombre = ?, apellidos = ?,  edad = ?, sexo = ?,  telefono = ? WHERE id = ?;");

$resultado = $sentencia->execute([$nombre, $apellidos, $edad, $sexo, $telefono, $id]);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado de la Edición</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <h2 class="mb-4 text-center">Cabio hecho</h2>
                
                <?php if ($resultado === TRUE) { ?>
                   
                    <div class="alert alert-success" role="alert">
                        Cambios aplicados
                    </div>
                <?php } else { ?>
                   
                    <div class="alert alert-danger" role="alert">
                        **Error:** Algo salió mal al actualizar el registro.
                    </div>
                <?php } ?>

                
                <div class="mt-4 text-center">
                    
                    <a href="editar.php?id=<?php echo $id; ?>" class="btn btn-warning me-3">
                        Volver a Editar
                    </a>
                   
                    </a>
                </div>
            </div>
        </div>
    </div>

  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>