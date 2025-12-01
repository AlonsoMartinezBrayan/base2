<?php

if (!isset($_GET['id'])) {
    exit();
}
$id = $_GET['id'];

include 'base_de_datos.php';

$sentencia = $base_de_datos->prepare("SELECT * FROM personas WHERE id = ?;");
$sentencia->execute([$id]);

$persona = $sentencia->fetch(PDO::FETCH_OBJ);

if ($persona === FALSE) {
    # No existe
    header("Location: lista_de_personas.php?status=404"); 
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Persona <?php echo $persona->nombre; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Editar Persona: <?php echo $persona->nombre . " " . $persona->apellidos; ?></h2>
        
        <form method="post" action="guardarDatosEditados.php" class="row g-3">
            
            <input type="hidden" name="id" value="<?php echo $persona->id; ?>">

            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre:</label>
                <input value="<?php echo $persona->nombre; ?>" name="nombre" required type="text" id="nombre" class="form-control" placeholder="Escribe tu nombre...">
            </div>

            <div class="col-md-6">
                <label for="apellidos" class="form-label">Apellidos:</label>
                <input value="<?php echo $persona->apellidos; ?>" name="apellidos" required type="text" id="apellidos" class="form-control" placeholder="Escribe tus apellidos...">
            </div>

            <div class="col-md-4">
                <label for="edad" class="form-label">Edad:</label>
                <input value="<?php echo $persona->edad; ?>" name="edad" required type="number" id="edad" class="form-control" placeholder="Escribe tu edad...">
            </div>

            <div class="col-md-4">
                <label for="sexo" class="form-label">Género:</label>
                <select name="sexo" required id="sexo" class="form-select">
                    <option value="">--Selecciona--</option>
                    <option value="M" <?php echo $persona->sexo === 'M' ? 'selected="selected"' : ''; ?>>Masculino</option>
                    <option value="F" <?php echo $persona->sexo === 'F' ? 'selected="selected"' : ''; ?>>Femenino</option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="telefono" class="form-label">Teléfono:</label>
                <input value="<?php echo $persona->telefono; ?>" name="telefono" required type="text" id="telefono" class="form-control" placeholder="Escribe tu teléfono...">
            </div>
            
            <div class="col-12 mt-4">
                <input type="submit" value="Guardar cambios" class="btn btn-success me-2">
                <a href="lista_de_personas.php" class="btn btn-secondary">
                    Regresar
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>