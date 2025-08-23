<?=$header;?>
<div class="d-flex">
<?=$sidebar?>
<div class="container"> 
  <h1 class="text-center">Editar Datos de la Mascota</h1>
  <form action="<?= base_url('animales/actualizar');?>" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=$animal['id']?>">
    <div class="card">
      <div class="card-body">
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input type="text" class="form-control" id="nombre" name="nombre" value="<?=$animal['nombre']?>" required>
    </div>
    <div class="mb-3">
      <label for="tipo" class="form-label">Tipo</label>
      <input type="text" class="form-control" id="tipo" name="tipo"  value="<?=$animal['tipo']?>"required>
    </div>

    <div class="mb-3">
      <label for="color" class="form-label">Color</label>
      <input type="text" class="form-control" id="color" name="color" value="<?=$animal['color']?>" required>
    </div>

    <div class="mb-3">
      <label for="genero" class="form-label">Género</label>
      <select class="form-select" id="genero" name="genero" required>
        <option value="" disabled <?=empty($animal['genero'])? 'selected' : ''?>>Seleccione un género</option>
        <option value="macho" <?=$animal['genero']=='macho' ? 'selected' : '' ?>>Macho</option>
        <option value="hembra" <?=$animal['genero']=='hembra' ? 'selected' : '' ?>>Hembra</option>
      </select>
      </div>
    <div class="my-3">
        <p class="mb-2 fw-bold">pdf actual</p>
        <embed src="<?= base_url("uploads/")?><?=$animal['expediente']?>" alt="PDF" class="img-fluid"  style="max-width: 480px;" required>
    </div>
    <div class="mb-3">
      <label for="expediente" class="form-label">Expediente</label>
      <input type="file" class="form-control" id="expediente" name="expediente" accept="application/pdf" required>
    </div>
    </div>
    <div class="card-footer text-end">
      <a href="<?=base_url('animales')?>" class="btn btn-sm btn-outline-secondary">Cancelar</a>
      <button type="submit" class="btn btn-primary">Actualizar</button>
    </div>

  </div>
</div>
<?=$footer;?>