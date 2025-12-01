<?php

if(!isset($_GET["id"])) exit();

$id = $_GET["id"];

include_once "base_de_datos.php";

$sentencia = $base_de_datos->prepare("DELETE FROM personas WHERE id = ?;");

$resultado = $sentencia->execute([$id]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado de Eliminación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <h2 class="mb-4">Resultado de la Operación</h2>
                
                <?php if($resultado === TRUE) { ?>
                    <div class="alert alert-success" role="alert">
                         Eliminado correctamente.
                    </div>
                <?php } else { ?>
                    <div class="alert alert-danger" role="alert">
                        Algo salió mal.** No se pudo eliminar el registro.
                    </div>
                <?php } ?>

                <a href="lista_de_personas.php" class="btn btn-primary mt-3">
                    Volver a la Lista de Personas
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>