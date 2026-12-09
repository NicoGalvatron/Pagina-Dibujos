<?= view('templates/header') ?>

<div class="row my-5">
    <div class="col text-center">
        <?php if (!session()->get('isLoggedIn')): ?>
        <?php endif; ?>
    </div>
</div>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías</title>
    <style>
        .btn-categoria {
            display: inline-block;
            padding: 18px 36px;      /* Aumenta el tamaño del botón (alto y ancho) */
            font-size: 20px;         /* Aumenta el tamaño del texto */
            font-weight: bold;       /* Hace la letra más visible */
            margin: 10px;            /* Da más separación entre botones */
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-family: Arial, sans-serif;
            transition: background-color 0.2s, transform 0.1s;
        }
        .btn-categoria:hover {
            background-color: #0056b3;
            transform: scale(1.03);  /* Ligero efecto al pasar el mouse */
        }
    </style>
</head>
<body>

    <h2>Selecciona una categoría</h2>

    <a href="<?= base_url('Dibujos') ?>" class="btn-categoria">Dibujos</a>
    <a href="<?= base_url('Ilustraciones') ?>" class="btn-categoria">Ilustraciones</a>
    <a href="<?= base_url('Bocetos') ?>" class="btn-categoria">Bocetos</a>
    <a href="<?= base_url('Comics') ?>" class="btn-categoria">Comics</a>

</body>
</html>

<?= view('templates/footer') ?>