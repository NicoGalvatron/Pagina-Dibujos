<?= view('templates/header') ?>

<div class="container py-4">
    <!-- Encabezado con botón de regresar y botón rápido para subir dibujo -->
    <div class="d-flex justify-content-between align-items-center mx-auto mb-4" style="max-width: 550px;">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-dark btn-sm px-2 shadow-sm">
                &larr; Volver
            </a>
            <h2 class="fw-bold text-dark m-0 fs-4">Explorar Dibujos</h2>
        </div>

        <?php if (session()->get('isLoggedIn')): ?>
            <a href="<?= site_url('drawingindex') ?>" class="btn btn-dark btn-sm px-3 shadow-sm">
                + Subir dibujo
            </a>
        <?php endif; ?>
    </div>

    <!-- Contenedor tipo Feed de Instagram -->
    <div class="mx-auto" style="max-width: 550px;">
        
        <?php if (empty($drawings)): ?>
            <div class="card border-0 shadow-sm text-center p-5">
                <p class="text-secondary fs-5 mb-3">Todavía no hay dibujos publicados en la comunidad.</p>
                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="<?= site_url('drawingindex') ?>" class="btn btn-dark">¡Sé el primero en subir uno!</a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-dark">Iniciá sesión para publicar</a>
                <?php endif; ?>
            </div>
        <?php else: ?>

            <?php foreach ($drawings as $drawing): ?>
                <div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden">
                    
                    <!-- 1. Cabecera del post -->
                    <div class="card-header bg-white border-0 d-flex align-items-center py-3">
                        <div class="rounded-circle bg-dark text-white d-flex justify-content-center align-items-center fw-bold me-2" style="width: 38px; height: 38px; font-size: 16px;">
                            <?= strtoupper(substr(esc($drawing['user_name'] ?? 'U'), 0, 1)) ?>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark"><?= esc($drawing['user_name'] ?? 'Artista') ?></h6>
                            <?php if (!empty($drawing['fecha_publicacion'])): ?>
                                <small class="text-muted" style="font-size: 12px;">
                                    <?= date('d/m/Y H:i', strtotime($drawing['fecha_publicacion'])) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 2. Imagen principal del dibujo -->
                    <div class="bg-light text-center">
                        <?php
                        $carpetas = [
                            1 => 'Dibujos',
                            2 => 'Comics',
                            3 => 'Bocetos',
                            4 => 'Ilustraciones',
                        ];
                        $carpetaCategoria = $carpetas[$drawing['categoria_id']] ?? 'Dibujos';
                        ?>
                        <img src="<?= base_url('uploads/' . $carpetaCategoria . '/' . esc($drawing['nombre_archivo'])) ?>" 
                             alt="Dibujo de <?= esc($drawing['user_name'] ?? 'Artista') ?>" 
                             loading="lazy"
                             class="img-fluid w-100" 
                             style="max-height: 600px; object-fit: contain;">
                    </div>

                    <!-- 3. Pie del post: Descripción y Comentarios -->
                    <div class="card-body bg-white pb-2">
                        <?php if (!empty($drawing['texto'])): ?>
                            <p class="card-text text-dark mb-3">
                                <span class="fw-bold me-1"><?= esc($drawing['user_name'] ?? 'Artista') ?></span>
                                <?= nl2br(esc($drawing['texto'])) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Lista de comentarios -->
                        <?php if (!empty($drawing['comentarios'])): ?>
                            <div class="border-top pt-2 mt-2">
                                <small class="text-muted fw-semibold d-block mb-2">
                                    Comentarios (<?= count($drawing['comentarios']) ?>)
                                </small>
                                <div style="max-height: 180px; overflow-y: auto;">
                                    <?php foreach ($drawing['comentarios'] as $comentario): ?>
                                        <div class="mb-1" style="font-size: 14px;">
                                            <span class="fw-bold text-dark"><?= esc($comentario['user_name']) ?>:</span>
                                            <span class="text-secondary"><?= esc($comentario['comentario']) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- 4. Formulario para agregar nuevo comentario -->
                    <div class="card-footer bg-white border-top py-2">
                        <?php if (session()->get('isLoggedIn')): ?>
                            <form action="<?= site_url('feed/comentar') ?>" method="POST" class="d-flex gap-2">
                                <?= csrf_field() ?>
                                <input type="hidden" name="publicacion_id" value="<?= esc($drawing['id']) ?>">
                                <input type="text" 
                                       name="comentario" 
                                       class="form-control form-control-sm border-0 bg-light" 
                                       placeholder="Agregá un comentario..." 
                                       required>
                                <button type="submit" class="btn btn-link btn-sm text-decoration-none fw-bold px-2">
                                    Publicar
                                </button>
                            </form>
                        <?php else: ?>
                            <small class="text-muted">
                                <a href="<?= site_url('login') ?>" class="text-decoration-none fw-semibold">Iniciá sesión</a> para comentar.
                            </small>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</div>

<?= view('templates/footer') ?>