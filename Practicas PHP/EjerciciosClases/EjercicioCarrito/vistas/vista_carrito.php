<?php

function euros(float $cantidad): string
{
    return number_format($cantidad, 2, ',', '.') . ' €';
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de la compra</title>
    <link rel="stylesheet" href="vistas/estilo.css">
    <link rel="icon" type="image/png" href="img/carrito.png">
</head>
<body>
    <h1><img src="img/carrito.png" alt="Icono carrito" width="32"> Carrito de la compra</h1>

    <?php if (empty($productos)): ?>
        <p class="vacio">No hay productos en el carrito.</p>
    <?php else: ?>
        <p><?= $numProductos ?> productos del carrito: </p>

            <?php foreach ($productos as $producto): ?>
                <div class="producto">
                    <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">   
                    <span><?= htmlspecialchars($producto['nombre']) ?></span>
                    <span class="precio"><?= euros($producto['precio']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <table class="resumen">
            <tbody>
                <tr>
                    <td>Subtotal</td>
                    <td><?= euros($subtotal) ?></td>
                </tr>

                <tr>
                    <td>IVA (21%)</td>
                    <td><?= euros($iva) ?></td>
                </tr>
                
                <tr class="total">
                    <td>Total</td>
                    <td><?= euros($total) ?></td>
                </tr>
            </tbody>
        </table>
    <?php endif; ?>
</body>

</html>