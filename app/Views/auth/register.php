<?= view('templates/header') ?>

<div style="color: white; font-size: 20px; max-width: 500px; margin: 0 auto;">
    <div>
        
        <div>
            <h3 style="font-size: 28px; margin-bottom: 20px;">Registro de Usuario</h3>

            <?php if (session()->getFlashdata('errores')): ?>
                <div class="alert alert-danger" style="font-size: 16px;">
                    <ul>
                    <?php foreach (session()->getFlashdata('errores') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- 1. Formulario POST que envía los datos a la ruta 'register' -->
            <form action="<?= base_url('register') ?>" method="POST">
                <div style="margin-bottom: 15px;">
                    <label for="name" style="display: block; margin-bottom: 5px;">Nombre:</label>
                    <input type="text" id="name" name="name" placeholder="tunombre" value="<?= old('name') ?>" required style="font-size: 18px; padding: 10px; width: 100%;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label for="email" style="display: block; margin-bottom: 5px;">Correo Electronico:</label>
                    <input type="email" id="email" name="email" placeholder="tu@correo.com" value="<?= old('email') ?>" required style="font-size: 18px; padding: 10px; width: 100%;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label for="password" style="display: block; margin-bottom: 5px;">Contraseña:</label>
                    <input type="password" id="password" name="password" placeholder="TuContraseña" required style="font-size: 18px; padding: 10px; width: 100%;">
                </div>
                <!-- 1.3 Botón para enviar el formulario --> 
                <button type="submit" style="font-size: 20px; padding: 10px 25px; cursor: pointer;">Enviar</button>
            </form>
            <div style="margin-top: 20px;">
                <!-- 2. Enlace para redirigir a 'login' --> 
                <p>Ya tienes cuenta? <a href="<?= site_url('login') ?>" style="color: #4da6ff;">Ingresa aqui</a></p>
            </div>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>