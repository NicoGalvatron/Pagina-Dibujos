<?= view('templates/header') ?>

<div style="color: white; font-size: 20px; max-width: 500px; margin: 0 auto;">
    <div>
        <div>
            <h3 style="font-size: 28px; margin-bottom: 20px;">Iniciar Sesión</h3>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" style="font-size: 16px;"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('exito')): ?>
                <div class="alert alert-success" style="font-size: 16px;"><?= session()->getFlashdata('exito') ?></div>
            <?php endif; ?>

            <!-- 1. Crear un formulario con método POST que envíe los datos a la ruta 'login' --> 
            <form action="<?= base_url('login') ?>" method="POST">
                <div class="campo-mail" style="margin-bottom: 15px;">
                    <!-- 1.1 Insertar un campo para el mail --> 
                    <label for="email" style="display: block; margin-bottom: 5px;">Correo Electronico:</label>
                    <input type="email" id="email" name="email" placeholder="tu@correo.com" required style="font-size: 18px; padding: 10px; width: 100%;">
                </div>
                <div class="campo-contraseña" style="margin-bottom: 20px;">
                    <!-- 1.2 Insertar un campo para la contraseña --> 
                    <label for="password" style="display: block; margin-bottom: 5px;">Contraseña:</label>
                    <input type="password" id="password" name="password" placeholder="TuContraseña" required style="font-size: 18px; padding: 10px; width: 100%;">
                </div>
                <!-- 1.3 Añadir un botón para enviar el formulario --> 
                <button type="submit" style="font-size: 20px; padding: 10px 25px; cursor: pointer;">Enviar</button>
            </form>
            <div class="register-link" style="margin-top: 20px;">
                <!-- 2. Añadir un enlace para redirigir a 'register' si el usuario no tiene cuenta --> 
                <p>¿No tenés una cuenta? <a href="<?= site_url('register') ?>" style="color: #4da6ff;">Registrate acá</a></p>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>