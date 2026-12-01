<?= $this->include('templates/header') ?>
<div style="color: white;">
<div style=align-items: center>
    <h1>Hacé tu donación</h1>

    <!-- AQUÍ SE MUESTRAN LOS ERRORES OCULTOS -->
    <?php if (session()->getFlashdata('error')): ?>
        <p style="color: #ff6b6b; font-weight: bold;">
            <?= esc(session()->getFlashdata('error')) ?>
        </p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <ul style="color: #ff6b6b;">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <!-- FIN DEL BLOQUE DE ERRORES -->

    <p>Llevamos recaudado: <b>$<?= number_format($total, 2) ?></b>. ¡Gracias!</p>

    <form action="<?= site_url('donar') ?>" method="post">
        <?= csrf_field() ?>

        <p>Elegí un monto:</p>
        
        <?php foreach ($config->montosSugeridos as $m): ?>
            <label>
                <input type="radio" name="opcion" value="<?= $m ?>" <?= old('opcion') == $m ? 'checked' : '' ?>>
                $<?= number_format($m, 0) ?>
            </label><br>
        <?php endforeach; ?>

        <label>
            <input type="radio" name="opcion" value="otro" id="opcion_otro" <?= old('opcion') === 'otro' ? 'checked' : '' ?>>
            Otro monto:
        </label>
        <input type="number" name="monto_libre" id="monto_libre" step="0.01" min="<?= $config->minimo ?>" max="<?= $config->maximo ?>" placeholder="Entre <?= $config->minimo ?> y <?= $config->maximo ?>" value="<?= esc(old('monto_libre')) ?>" style="color: white; background-color: transparent; border: 1px solid white;">
        <br><br>

        <label>Tu nombre (opcional, si no aparece como Anónimo):</label><br>
        <input type="text" name="nombre" maxlength="100" value="<?= esc(old('nombre')) ?>" style="color: white; background-color: transparent; border: 1px solid white;">
        <br><br>

        <label>Email (opcional):</label><br>
        <input type="email" name="email" maxlength="150" value="<?= esc(old('email')) ?>" style="color: white; background-color: transparent; border: 1px solid white;">
        <br><br>

        <label>Mensaje (opcional):</label><br>
        <input type="text" name="mensaje" maxlength="200" value="<?= esc(old('mensaje')) ?>" style="color: white; background-color: transparent; border: 1px solid white;">
        <br><br>

        <button type="submit" style="color: white; background-color: transparent; border: 1px solid white; padding: 8px 16px; cursor: pointer;">Donar con Mercado Pago</button>
    </form>

    <h2>Últimas donaciones</h2>

    <?php foreach ($ultimas as $d): ?>
        <p>
            <b><?= esc($d['nombre'] ?: 'Anónimo') ?></b> donó $<?= number_format((float)$d['monto'], 2) ?>
            <?php if (!empty($d['mensaje'])): ?>
                - "<?= esc($d['mensaje']) ?>"
            <?php endif; ?>
        </p>
    <?php endforeach; ?>
</div>

<script>
    // Comodidad: si el usuario escribe un monto, se marca "Otro monto" solo
    document.getElementById('monto_libre').addEventListener('input', function() {
        document.getElementById('opcion_otro').checked = true;
    });
</script>
<?= $this->include('templates/footer') ?>