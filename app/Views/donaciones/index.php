<?= $this->extend('layout') ?>
<?= $this->section('contenido') ?>

<h1>Hacé tu donación</h1>
<p>Llevamos recaudado <b>$ <?= number_format($total, 2, ',', '.') ?></b>. ¡Gracias!</p>

<form action="<?= site_url('donar') ?>" method="post">
    <?= csrf_field() ?>

    <p>Elegí un monto:</p>
    <?php foreach ($config->montosSugeridos as $m): ?>
        <label>
            <input type="radio" name="opcion" value="<?= $m ?>"
                   <?= old('opcion') == $m ? 'checked' : '' ?>>
            $ <?= number_format($m, 0, ',', '.') ?>
        </label>
    <?php endforeach ?>

    <label>
        <input type="radio" name="opcion" value="otro" id="opcion-otro"
               <?= old('opcion') === 'otro' ? 'checked' : '' ?>>
        Otro monto
    </label>

    <input type="number" name="monto_libre" id="monto-libre" step="0.01"
           min="<?= $config->minimo ?>" max="<?= $config->maximo ?>"
           placeholder="Entre $<?= $config->minimo ?> y $<?= $config->maximo ?>"
           value="<?= esc(old('monto_libre')) ?>">

    <label>Tu nombre (opcional, si no aparece como "Anónimo")</label>
    <input type="text" name="nombre" maxlength="100" value="<?= esc(old('nombre')) ?>">

    <label>Email (opcional)</label>
    <input type="email" name="email" maxlength="150" value="<?= esc(old('email')) ?>">

    <label>Mensaje (opcional)</label>
    <input type="text" name="mensaje" maxlength="200" value="<?= esc(old('mensaje')) ?>">

    <button type="submit">Donar con Mercado Pago</button>
</form>

<h2>Últimas donaciones</h2>
<?php foreach ($ultimas as $d): ?>
    <p>
        <b><?= esc($d['nombre'] ?: 'Anónimo') ?></b> donó
        $ <?= number_format((float) $d['monto'], 2, ',', '.') ?>
        <?php if ($d['mensaje']): ?> · "<?= esc($d['mensaje']) ?>"<?php endif ?>
    </p>
<?php endforeach ?>

<script>
    // Comodidad: si el usuario escribe un monto, se marca "Otro monto" solo
    document.getElementById('monto-libre').addEventListener('input', function () {
        document.getElementById('opcion-otro').checked = true;
    });
</script>

<?= $this->endSection() ?>
