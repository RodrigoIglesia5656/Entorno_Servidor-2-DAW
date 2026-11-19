 <!--
  Formulario de alta. Se incluye desde index.php, así que puede usar todas
  sus variables ($nombre, $errores, $categorias...) y la función error().
-->
<h2>Alta de jugadores</h2>

<!-- enctype="multipart/form-data" es obligatorio para subir archivos.
     Sin él, $_FILES llega vacío. -->
<form action="index.php" method="post" enctype="multipart/form-data">

    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($nombre) ?>">
    <?php error($errores, 'nombre'); ?>

    <label for="apellidos">Apellidos</label>
    <input type="text" name="apellidos" id="apellidos" value="<?= htmlspecialchars($apellidos) ?>">
    <?php error($errores, 'apellidos'); ?>

    <label for="dni">DNI</label>
    <input type="text" name="dni" id="dni" value="<?= htmlspecialchars($dni) ?>" placeholder="12345678Z">
    <?php error($errores, 'dni'); ?>

    <label for="fecha_nacimiento">Fecha de nacimiento</label>
    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="<?= htmlspecialchars($fechaNacimiento) ?>">
    <?php error($errores, 'fecha_nacimiento'); ?>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>">
    <?php error($errores, 'email'); ?>

    <label for="telefono">Teléfono</label>
    <input type="text" name="telefono" id="telefono" value="<?= htmlspecialchars($telefono) ?>">
    <?php error($errores, 'telefono'); ?>

    <label for="categoria">Categoría</label>
    <select name="categoria" id="categoria">
        <option value="">-- Elige --</option>
        <?php foreach ($categorias as $cat): ?>
            <option value="<?= $cat ?>" <?= $cat === $categoria ? 'selected' : '' ?>><?= $cat ?></option>
        <?php endforeach; ?>
    </select>
    <?php error($errores, 'categoria'); ?>

    <!-- Checkbox múltiple: los corchetes de posiciones[] hacen que PHP
         reciba un array con todos los valores marcados -->
    <label>Posiciones (1 o 2)</label>
    <?php foreach ($posicionesPosibles as $pos): ?>
        <label class="opcion">
            <input type="checkbox" name="posiciones[]" value="<?= $pos ?>"
                <?= in_array($pos, $posiciones, true) ? 'checked' : '' ?>>
            <?= $pos ?>
        </label>
    <?php endforeach; ?>
    <?php error($errores, 'posiciones'); ?>

    <label>Pie dominante</label>
    <?php foreach ($piesPosibles as $p): ?>
        <label class="opcion">
            <input type="radio" name="pie" value="<?= $p ?>" <?= $p === $pie ? 'checked' : '' ?>>
            <?= $p ?>
        </label>
    <?php endforeach; ?>
    <?php error($errores, 'pie'); ?>

    <!-- select multiple: también necesita los corchetes en el name -->
    <label for="dias">Días que puede entrenar (mínimo 2, Ctrl + clic para elegir varios)</label>
    <select name="dias[]" id="dias" multiple size="5">
        <?php foreach ($diasPosibles as $dia): ?>
            <option value="<?= $dia ?>" <?= in_array($dia, $dias, true) ? 'selected' : '' ?>><?= $dia ?></option>
        <?php endforeach; ?>
    </select>
    <?php error($errores, 'dias'); ?>

    <!-- Un input file nunca se puede rellenar desde el servidor: el navegador
         no lo permite por seguridad (si no, una web podría poner la ruta de
         cualquier archivo del usuario y llevárselo). Hay que volver a elegirlo. -->
    <label for="justificante">Justificante de pago (PDF, JPG o PNG, máx. 2 MB)</label>
    <input type="file" name="justificante" id="justificante" accept=".pdf,.jpg,.jpeg,.png">
    <?php error($errores, 'justificante'); ?>

    <p>
        <label class="opcion">
            <input type="checkbox" name="normas" <?= $normas ? 'checked' : '' ?>>
            Acepto las normas del club
        </label>
    </p>
    <?php error($errores, 'normas'); ?>

    <p>
        <input type="submit" value="Dar de alta">
        <input type="reset" value="Borrar">
    </p>
</form>
