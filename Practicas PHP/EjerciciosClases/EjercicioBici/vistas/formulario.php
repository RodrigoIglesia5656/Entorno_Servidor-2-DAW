<!--
  APARTADO 4: convierte este formulario estático en dinámico.
  - Las opciones de tipo, extras y tarifa deben salir de las constantes de la clase Alquiler.
  - Si hay errores, muéstralos en el <div class="errores"> y conserva lo que escribió el usuario.
-->
<h2>Alquiler de bicicletas</h2>
<?php if(!empty($errores)): ?>
    <div class="errores">
    <ul>
        <?php foreach ($errores as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form action="index.php" method="post">

    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" value= "<?= htmlspecialchars($nombre) ?>" >

    <label for="fecha">Día del alquiler</label>
    <input type="date" name="fecha" id="fecha" value= "<?= htmlspecialchars($fecha) ?>">

    <label for="horas">Horas (máximo <?= Alquiler :: HORAS_MAXIMAS?>)</label>
    <input type="number" name="horas" id="horas" value= "<?= htmlspecialchars($horas) ?>">

    <label for="tipo">Tipo de bicicleta</label>
    <select name="tipo" id="tipo">
        <option value="" disabled <?= $tipo === '' ? 'selected' : '' ?>>Elige una opción</option>
        <?php foreach (Alquiler::PRECIOS_HORA as $nombreTipo => $precioHora): ?>
            <option value="<?= htmlspecialchars($nombreTipo) ?>" <?= $tipo === $nombreTipo ? 'selected' : '' ?>>
                <?= htmlspecialchars($nombreTipo) ?> (<?= euros($precioHora) ?>/hora)
            </option>
        <?php endforeach; ?>
    </select>

    <label>Extras (opcionales, precio por alquiler)</label>
    <?php foreach (Alquiler :: EXTRAS as $nombreExtra => $precioExtra): ?>
    <label class="opcion">
            <input type="checkbox" name="extras[]" value="<?= htmlspecialchars($nombreExtra) ?>"
                <?= in_array($nombreExtra, $extras, true) ? 'selected' : '' ?>>
            <?= $nombreExtra ?> (<?= euros($precioExtra) ?>)
    </label>
    <?php endforeach; ?>    
    

    <label>Tarifa</label>
    <?php foreach(Alquiler :: TARIFAS as $t): ?>
    <label class="opcion">
            <input type="radio" name="tarifa" value="<?= $t ?>"> <?= $t === $tarifa ? 'cheked' : ''?>
        <?= $t ?>
    </label>
    <?php endforeach; ?>

    <p class="botones">
        <input type="submit" value="Alquilar">
        <input type="reset" value="Borrar">
    </p>
</form>
