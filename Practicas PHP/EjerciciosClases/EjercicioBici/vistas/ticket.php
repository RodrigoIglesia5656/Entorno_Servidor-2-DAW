<!--
  APARTADO 6: sustituye los datos de ejemplo por llamadas a los métodos
  del objeto $alquiler. Esta vista no calcula nada.
  La fila del descuento solo aparece si el cliente es estudiante.
-->
<div class="ticket">
    <h2>Resumen del alquiler</h2>
    <p><strong><?= htmlspecialchars($alquiler -> getNombre()) ?></strong>,<?= htmlspecialchars($alquiler -> getFechaFormateada())?> </p>

    <table>
        <tr>
            <td>Bicicleta <?= htmlspecialchars($alquiler -> getTipoBici()) ?>: <?= $alquiler -> getHoras() ?> h × <?= euros($alquiler -> getPrecioHora()) ?></td>
            <td><?= euros($alquiler -> calcularPrecioBici()) ?></td>
        </tr>
        <tr>
            <td>Extras: <?= empty($alquiler -> getExtras()) ? 'Ninguno' : htmlspecialchars(implode(', ', $alquiler -> getExtras()))?></td>
            <td><?= euros($alquiler -> calcularPrecioExtras()) ?></td>
        </tr>
        <tr>
            <td>Subtotal</td>
            <td><?= euros($alquiler -> calcularSubtotal()) ?></td>
        </tr>
        <?php if($alquiler ->esEstudiante()): ?>
        <tr>
            <td>Descuento estudiante (20 %)</td>
            <td><?= euros($alquiler -> calcularDescuento())?></td>
        </tr>
        <?php endif; ?>
        <tr class="total">
            <td>Total</td>
            <td><?= euros($alquiler -> calcularTotal()) ?></td>
        </tr>
    </table>
</div>
