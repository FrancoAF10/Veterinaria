<?= $header ?>
<div class="d-flex">
    <?= $sidebar ?>

    <div class="container p-3" style="flex-grow:1;">
        <div class="row">
            <?php foreach ($animales as $animal): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100" style="width: 18rem;">
                     <embed src="<?= base_url("uploads/")?><?=$animal['expediente']?>" type="application/pdf" style="max-width: 100%;height:250px; object-fit: cover;" >
                        <div class="card-body">
                            <h5 class="card-title"><?= $animal['expediente'] ?></h5>
                            <p class="card-text">
                                Nombre:<?= $animal['nombre'] ?><br>
                                Tipo:<?= $animal['tipo'] ?><br>
                                Color:<?= $animal['color'] ?><br>
                                Genero:<?= $animal['genero'] ?>
                            </p>
                            <a href="<?= base_url("uploads/")?><?=$animal['expediente']?>" target="_blank" class="btn btn-primary">Ver Completo</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
         </div>
    </div>
</div>
<?= $footer ?>