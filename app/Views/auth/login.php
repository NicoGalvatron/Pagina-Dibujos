<?= view('templates/header') ?>

<div style="color: white;">
    <div>
        <div>
            <h3>Iniciar Sesión</h3>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('exito')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('exito') ?></div>
            <?php endif; ?>

            <!-- 1. Crear un formulario con método POST que envíe los datos a la ruta 'login' --> 
            <form action="<?= base_url('login') ?>" method="POST">
                <div class="campo-mail">
                <!-- 1.1 Insertar un campo para el mail --> <label for="email">Correo Electronico:</label>
                <input type="email" id="email" name="email" placeholder="tu@correo.com" required>
                </div>
                <div class="campo-contraseña">
                <!-- 1.2 Insertar un campo para la contraseña --> <label for="password">Contraseña:</label>
<input type="password" id="password" name="password" placeholder="TuContraseña" required>
                </div>
                <!-- 1.3 Añadir un botón para enviar el formulario --> <button type="submit">Enviar</button>
            </form>
            <div class="register-link">
            <!-- 2. Añadir un enlace para redirigir a 'register' si el usuario no tiene cuenta --> <p>¿No tenés una cuenta? <a href="<?= site_url('register') ?>">Registrate acá</a></p>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>