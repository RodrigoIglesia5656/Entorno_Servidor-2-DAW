<form method = "post" action="">
                    <?php if($error !== ''): ?>
                        <div class="error"><?= $error ?></div>
                    <?php endif; ?>

                <form method="post" action="">
                    <input type="text" name="uname" placeholder="Usuario" value="<?= $uname ?>"
                    <?= $code == 1 ? 'autofocus' : '' ?>>

                    <input type="text" name="dni" placeholder="DNI" value="<?= $dni ?>"
                    <?= $code == 2 ? 'autofocus' : '' ?>>

                    <input type="text" name="email" placeholder="Email" value="<?= $email ?>"
                    <?= $code == 3 ? 'autofocus' : '' ?>>

                    <input type="text" name="tlf" placeholder="Teléfono" value="<?= $tlf ?>"
                    <?= $code == 4 ? 'autofocus' : '' ?>>

                    <input type="text" name="pass" placeholder="Contraseña"
                    <?= $code == 5 ? 'autofocus' : '' ?>>
                    <button type = "submit">Registrarse</button>
                </form>