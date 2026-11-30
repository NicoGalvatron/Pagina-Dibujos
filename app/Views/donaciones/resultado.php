<?= $this->extend('layout') ?>
<?= $this->section('contenido') ?>

<?php $monto = '$ ' . number_format((float) $donacion['monto'], 2, ',', '.'); ?>

<?php if ($donacion['estado'] === 'approved'): ?>
    <h1>¡Gracias por tu donación!</h1>
    <p>Recibimos <?= $monto ?>.</p>
<?php elseif (in_array($donacion['estado'], ['pending', 'in_process'], true)): ?>
    <h1>Donación pendiente</h1>
    <p>Tu donación de <?= $monto ?> se va a confirmar cuando se acredite el pago.</p>
<?php else: ?>
    <h1>La donación no se completó</h1>
    <p>No se cobró nada. Podés intentarlo de nuevo.</p>
<?php endif ?>

<a href="<?= site_url('donar') ?>">Volver</a>

<?= $this->endSection() ?>
