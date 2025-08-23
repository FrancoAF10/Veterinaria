<?=$header;?>
<div class="d-flex">
<?=$sidebar?>
<div class="container"> 
  <h1 class="text-center">Registrar Nueva Mascota</h1>
  <form action="<?= base_url('animales/guardar');?>" method="post" enctype="multipart/form-data">
    <div class="card">
      <div class="card-body">
    <div class="mb-3">
      <label for="nombre" class="form-label">Nombre</label>
      <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <div class="mb-3">
      <label for="tipo" class="form-label">Tipo</label>
      <input type="text" class="form-control" id="tipo" name="tipo" required>
    </div>

    <div class="mb-3">
      <label for="color" class="form-label">Color</label>
      <input type="text" class="form-control" id="color" name="color" required>
    </div>

    <div class="mb-3">
      <label for="genero" class="form-label">Género</label>
      <select class="form-select" id="genero" name="genero" required>
        <option value="" disabled selected>Seleccione un género</option>
        <option value="macho">Macho</option>
        <option value="hembra">Hembra</option>
      </select>
    <div class="mb-3">
      <label for="expediente" class="form-label">Expediente</label>
      <input type="file" class="form-control" id="expediente" name="expediente" accept="application/pdf" required>
    </div>
    </div>
    <div class="card-footer text-end">
      <button type="reset" class="btn btn-sm btn-outline-secondary">Cancelar</button>
      <button type="submit" class="btn btn-primary">Registrar</button>
    </div>

  </div>
</div>
<?=$footer;?>